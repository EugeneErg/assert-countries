# eugene-erg/assert-countries

Rules of [eugene-erg/assert](https://github.com/EugeneErg/Assert) that depend on a country: phone numbers, by Google's libphonenumber, postal codes of 181 countries and territories, VAT numbers of the European Union, and national numbers of Brazil, Finland, the Netherlands, Poland, Portugal, Russia and Spain.

```bash
composer require eugene-erg/assert-countries
```

## On a class

```php
use EugeneErg\Assert\Attributes as A;
use EugeneErg\AssertCountries\Attributes\{Phone, PostalCode};

final readonly class Address
{
    public function __construct(
        #[A\CountryCode] public string $country,
        #[PostalCode(new A\Field('country'))] public string $zip,      // of the country in $country
        #[Phone(new A\Field('country'))] public string $phone,
        #[Phone] public ?string $international = null,                 // of any country, with its code
        #[Phone('RU', mobile: true)] public ?string $mobile = null,
    ) {}
}

Assert::hydrate(Address::class, $data);   // zip must be a postal code of country
```

## As a rule

```php
use EugeneErg\AssertCountries\Countries;

Countries::phone(Assert::ref('phone'), 'RU');
Countries::phone(Assert::ref('phone'), Assert::ref('country'), mobile: true);
Countries::postalCode(Assert::ref('zip'), Assert::ref('country'));
```

The codes of the violations are `phone` and `postalCode`. A country that is a mistake in the code (`'Russia'`) is an `InvalidArgumentException`; one in the data is a violation of the country.

## Phone numbers

- With a country, a number as people there write it, `8 912 345-67-89`, or with the code, `+7 912 345-67-89`; one of another country is refused, though the code may be the same (Russia and Kazakhstan). With no country, only with the code.
- The number may exist: its length and its prefix are those of an operator. Whether somebody has it, only a call tells.
- Digits, spaces, brackets, dots, hyphens and slashes. No letters, no extension, no text around.
- `mobile: true` takes a number that may be of a mobile phone. In the USA and Canada it cannot be told from a landline: both pass.
- The value stays as it was sent. To keep numbers in one form, format them with libphonenumber, which this package installs.

## Postal codes

- The form of the code, not whether it is in use. Letters of any case.
- A country that has no postal codes, or whose codes are not known here, takes any string: a code that is right must not be refused.
- The patterns are the [address data of Google](https://github.com/google/libaddressinput) (CC BY 4.0), as [commerceguys/addressing](https://github.com/commerceguys/addressing) keeps them.

## VAT numbers

```php
use EugeneErg\AssertCountries\Attributes\VatNumber;

#[VatNumber] public string $vat,                               // of any country of the EU, with the prefix: "DE136695976"
#[VatNumber(new A\Field('country'))] public string $vat,        // of the country in $country: "136695976" too

Countries::vatNumber(Assert::ref('vat'), 'AT');                // and as a rule; the code of the violation is `vatNumber`
```

- The 27 countries of the European Union and Northern Ireland (`XI`), by the form and the check digits, with no request to anybody. Whether the number is in use only [VIES](https://ec.europa.eu/taxation_customs/vies/) tells: ask it before an invoice with no VAT.
- Spaces, dots and hyphens may stand between the characters, `BE 0776.091.951`; letters are capital. The value stays as it was sent: VIES wants it without them.
- The country is a code of ISO, `GR` for Greece, while its numbers begin with `EL`.
- Of a country outside of the Union any string passes, so one form takes buyers from everywhere.
- Most rules are those published by the [ministry of finance of Austria](https://www.bmf.gv.at/) with the consent of the countries. Bulgaria, Croatia, Cyprus, the Czech Republic, France, Greece, Latvia, Malta, Romania and Spain gave none: theirs are the rules in common use. For a person of Latvia the check digit is not checked, as nobody confirms how it is made.

## National numbers

By their check digits: a slip of the hand is caught; whether the number is given to somebody only its register tells.

### Russia

```php
use EugeneErg\AssertCountries\Attributes\Russia\{Inn, Ogrn, Snils};
use EugeneErg\AssertCountries\Russia;
use EugeneErg\AssertCountries\Russia\Holder;

#[Inn] public string $inn,                               // ИНН: 10 digits of an organization or 12 of a person
#[Inn(Holder::Organization)] public string $supplier,    // only an organization
#[Ogrn] public string $ogrn,                             // ОГРН, 13 digits, or ОГРНИП, 15
#[Snils] public string $snils,                           // СНИЛС: "112-233-445 95" or 11 digits

Russia::inn(Assert::ref('inn'), Holder::Person);         // and as rules
```

The codes of the violations are `inn`, `ogrn` and `snils`. The numbers are strings: an INN may begin with a zero.

### Other countries

A class of each country has the rules, and `Attributes\<Country>` the attributes: `Brazil::cpf(Assert::ref('cpf'))`, `#[Brazil\Cpf]`.

| Country | Number | Rule | Written |
|---|---|---|---|
| Brazil | CPF, of a person | `Brazil::cpf()` | `111.444.777-35` or 11 digits |
| | CNPJ, of a legal entity | `Brazil::cnpj()` | `11.222.333/0001-81` or 14 characters, with the letters given since July 2026: `12.ABC.345/01DE-35` |
| | CNH, of a driver | `Brazil::cnh()` | 11 digits |
| | PIS, PASEP, NIT, of a worker | `Brazil::pis()` | `120.64521.80-3` or 11 digits |
| | the access key of an NF-e, an electronic invoice | `Brazil::nfeAccessKey()` | 44 characters, with letters where the CNPJ has them |
| Finland | HETU, of a person | `Finland::hetu()` | `131052-308T`, with the signs of the centuries added in 2023 |
| Netherlands | BSN, of a person | `Netherlands::bsn()` | 9 digits |
| Poland | PESEL, of a person | `Poland::pesel()` | 11 digits |
| | NIP, of a taxpayer | `Poland::nip()` | 10 digits, `526-10-40-828` or `526-104-08-28` |
| | of an identity card | `Poland::idCard()` | `ABS123456` or `ABS 123456` |
| Portugal | NIF, NIPC, of a taxpayer | `Portugal::nif()` | 9 digits |
| Spain | NIF, of a person (DNI, NIE) or an entity (once CIF) | `Spain::nif()` | `12345678Z`, `X1234567L`, `A58818501` |

The code of a violation is the name of the method, but `polishIdCard` for `Poland::idCard()`; both NIF have `nif` and the country in `options`. The date in a HETU and a PESEL has to be a day of the calendar.

Brazil does not publish how the check digits of a CNH are made: they are checked as its libraries do, and where those differ, either answer passes. The rules of PIS and of the Polish identity card are those in common use too: we found no official text of them. A HETU with a number from 900 passes: it is not of the register, but of tests and of patients who have none yet.

A country you need is welcome as an issue, with a link to how its number is checked.

## Development

`composer check` runs the code style, PHPStan (max, strict), the tests and the mutation testing (100%). `composer data` writes the patterns of postal codes anew, after `composer update commerceguys/addressing`.

## License

[MIT](LICENSE)
