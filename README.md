# eugene-erg/assert-countries

Rules of [eugene-erg/assert](https://github.com/EugeneErg/Assert) that depend on a country: phone numbers, by Google's libphonenumber, and postal codes of 181 countries and territories.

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

## Development

`composer check` runs the code style, PHPStan (max, strict), the tests and the mutation testing (100%). `composer data` writes the patterns of postal codes anew, after `composer update commerceguys/addressing`.

## License

[MIT](LICENSE)
