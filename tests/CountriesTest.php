<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests;

use EugeneErg\AssertCountries\Attributes\Russia\Snils;
use EugeneErg\AssertCountries\Attributes\Russia\Ogrn;
use EugeneErg\AssertCountries\Attributes\Russia\Inn;
use ReflectionException;
use ReflectionFunction;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Assert;
use EugeneErg\Assert\ValidationException;
use EugeneErg\Assert\Violation;
use EugeneErg\AssertCountries\Attributes\Phone;
use EugeneErg\AssertCountries\Attributes\PostalCode;
use EugeneErg\AssertCountries\Countries;
use EugeneErg\AssertCountries\Phone\Numbers;
use EugeneErg\AssertCountries\Postal\Codes;
use EugeneErg\AssertCountries\Postal\Patterns;
use EugeneErg\AssertCountries\Subject;
use EugeneErg\AssertCountries\Tests\Fixtures\Address;
use InvalidArgumentException;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(Countries::class)]
#[CoversClass(Phone::class)]
#[CoversClass(PostalCode::class)]
#[CoversClass(Numbers::class)]
#[CoversClass(Codes::class)]
#[CoversClass(Subject::class)]
#[UsesClass(Inn::class)]
#[UsesClass(Ogrn::class)]
#[UsesClass(Snils::class)]
final class CountriesTest extends TestCase
{
    #[DataProvider('providePhoneCases')]
    public function testPhone(string $phone, ?string $country, bool $valid, bool $mobile): void
    {
        self::assertSame($valid, Countries::phone(Assert::value(), $country)->validate($phone));
        self::assertSame($mobile, Countries::phone(Assert::value(), $country, mobile: true)->validate($phone));
    }

    /**
     * @return iterable<string, array{string, ?string, bool, bool}>
     */
    public static function providePhoneCases(): iterable
    {
        yield 'as at home' => ['8 912 345-67-89', 'RU', true, true];

        yield 'with the code' => ['+79123456789', 'RU', true, true];

        yield 'of any country' => ['+7 (912) 345-67-89', null, true, true];

        yield 'of any country, with no code' => ['8 912 345-67-89', null, false, false];

        yield 'in brackets' => ['(495) 123-45-67', 'RU', true, false];

        yield 'with dots' => ['030.123456', 'DE', true, false];

        yield 'with a slash' => ['030/123456', 'DE', true, false];

        yield 'of another country' => ['+49 30 123456', 'RU', false, false];

        // both have the code 7
        yield 'of a neighbour' => ['+7 701 123 45 67', 'RU', false, false];

        yield 'of the neighbour itself' => ['+7 701 123 45 67', 'KZ', true, true];

        yield 'either of the two' => ['+1 202 555 0143', 'US', true, true];

        yield 'too short' => ['123', 'RU', false, false];

        yield 'one digit' => ['1', 'RU', false, false];

        yield 'of no operator' => ['+7 100 000-00-00', 'RU', false, false];

        yield 'in a text' => ['tel. +79123456789', 'RU', false, false];

        yield 'text after' => ['+79123456789 Ann', 'RU', false, false];

        yield 'an extension' => ['+7 495 123-45-67 ext. 5', 'RU', false, false];

        yield 'letters' => ['1-800-FLOWERS', 'US', false, false];

        yield 'a line after' => ["+79123456789\n", 'RU', false, false];

        yield 'nothing' => ['', 'RU', false, false];

        yield 'a country with no phones' => ['+79123456789', 'AQ', false, false];
    }

    /**
     * An example of each country the library has one for, both ways it is written.
     */
    public function testTheExampleOfEachCountry(): void
    {
        $util = PhoneNumberUtil::getInstance();
        $countries = 0;

        foreach ($util->getSupportedRegions() as $country) {
            $number = $util->getExampleNumber($country);

            if ($number !== null) {
                ++$countries;
                self::assertTrue(Countries::phone($util->format($number, PhoneNumberFormat::NATIONAL), $country)->validate(), $country);
                self::assertTrue(Countries::phone($util->format($number, PhoneNumberFormat::INTERNATIONAL))->validate(), $country);
            }
        }

        self::assertGreaterThan(200, $countries);
    }

    #[DataProvider('providePostalCodeCases')]
    public function testPostalCode(string $code, string $country, bool $valid): void
    {
        self::assertSame($valid, Countries::postalCode(Assert::value(), $country)->validate($code));
    }

    /**
     * @return iterable<string, array{string, string, bool}>
     */
    public static function providePostalCodeCases(): iterable
    {
        yield 'Russia' => ['101000', 'RU', true];

        yield 'Russia, short' => ['10100', 'RU', false];

        yield 'Russia, long' => ['1010000', 'RU', false];

        yield 'Germany' => ['10115', 'DE', true];

        yield 'Great Britain' => ['SW1A 1AA', 'GB', true];

        yield 'Great Britain, small letters' => ['sw1a1aa', 'GB', true];

        yield 'Great Britain, no such area' => ['QQ1 1AA', 'GB', false];

        yield 'the USA' => ['90291', 'US', true];

        yield 'the USA, with four more' => ['90291-1234', 'US', true];

        yield 'one of several patterns' => ['050000', 'KZ', true];

        yield 'another of several patterns' => ['A15E3H4', 'KZ', true];

        yield 'one of several patterns and more' => ['050000x', 'KZ', false];

        yield 'Kosovo, no country of ISO' => ['10000', 'XK', true];

        yield 'a line after' => ["101000\n", 'RU', false];

        yield 'a country with no codes' => ['any', 'AE', true];
    }

    public function testEachPatternIsOne(): void
    {
        foreach (array_keys(Patterns::COUNTRIES) as $country) {
            self::assertFalse(Codes::isValid('!', $country), $country);
        }
    }

    public function testMessages(): void
    {
        $data = ['country' => 'DE', 'zip' => '1', 'phone' => '1'];

        self::assertSame(
            [
                'phone must be a phone number of country',
                'phone must be a mobile phone number of "RU"',
                'phone must be a phone number with the code of its country',
                'phone must be a mobile phone number with the code of its country',
                'zip must be a postal code of country',
            ],
            self::messages(Assert::all(
                Countries::phone(Assert::ref('phone'), Assert::ref('country')),
                Countries::phone(Assert::ref('phone'), 'RU', mobile: true),
                Countries::phone(Assert::ref('phone')),
                Countries::phone(Assert::ref('phone'), mobile: true),
                Countries::postalCode(Assert::ref('zip'), Assert::ref('country')),
            )->violations($data)),
        );
    }

    public function testViolation(): void
    {
        self::assertEquals(
            [new Violation(
                'phone',
                ['phone'],
                'phone must be a phone number of country',
                ['value' => '1', 'country' => 'DE', 'mobile' => false],
                template: '{subject} must be a phone number of {country}',
                arguments: ['subject' => 'phone', 'value' => 'phone', 'country' => 'country'],
                paths: ['value' => ['phone'], 'country' => ['country']],
            )],
            Countries::phone(Assert::ref('phone'), Assert::ref('country'))->violations(['phone' => '1', 'country' => 'DE']),
        );
        self::assertSame('postalCode', Countries::postalCode(Assert::value(), 'DE')->code);
    }

    public function testWhatIsNoStringOrNoCountry(): void
    {
        self::assertSame(
            [
                'phone must be of type string, int given',
                'country must be a country code (ISO 3166-1 alpha-2)',
                'zip must be of type string, null given',
                'country must be a country code (ISO 3166-1 alpha-2)',
            ],
            self::messages(Assert::all(
                Countries::phone(Assert::ref('phone'), Assert::ref('country')),
                Countries::postalCode(Assert::ref('zip'), Assert::ref('country')),
            )->violations(['phone' => 1, 'country' => 'ru'])),
        );
        self::assertSame(
            ['country must be a country code (ISO 3166-1 alpha-2)'],
            self::messages(Countries::phone(Assert::ref('phone'), Assert::ref('country'))->violations(['phone' => '+79123456789'])),
        );
    }

    #[DataProvider('provideACodeOfNoCountryCases')]
    public function testACodeOfNoCountry(mixed $country, string $message): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message . ' is no code of a country (ISO 3166-1 alpha-2, "RU").');

        Countries::postalCode(Assert::value(), $country);
    }

    /**
     * @return iterable<string, array{mixed, string}>
     */
    public static function provideACodeOfNoCountryCases(): iterable
    {
        yield 'a name' => ['Russia', "'Russia'"];

        yield 'null' => [null, 'NULL'];
    }

    public function testACodeOfNoCountryForAPhone(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Countries::phone(Assert::value(), 'ZZ');
    }

    /**
     * @throws ValidationException
     */
    public function testAttributes(): void
    {
        $data = ['country' => 'RU', 'zip' => '101000', 'phone' => '8 495 123-45-67', 'international' => '+49 30 123456', 'mobile' => '8 912 345-67-89', 'office' => '10115'];

        self::assertEquals(new Address(...$data), Assert::hydrate(Address::class, $data));
        self::assertSame(
            ['zip must be a postal code of country', 'phone must be a phone number of country', 'international must be a phone number with the code of its country', 'mobile must be a mobile phone number of "RU"', 'office must be a postal code of "DE"'],
            self::messages(Assert::attributes(Address::class)->violations(['country' => 'DE', 'zip' => '101000', 'phone' => '+7 912 345-67-89', 'international' => '030 123456', 'mobile' => '8 495 123-45-67', 'office' => '101000'])),
        );
    }

    /**
     * @param list<Violation> $violations
     *
     * @return list<string>
     */
    private static function messages(array $violations): array
    {
        return array_map(static fn(Violation $violation): string => $violation->message, $violations);
    }

    /**
     * A plain parameter, of a constructor or of a method that reads a value, has rules too.
     *
     * @throws ReflectionException
     */
    public function testTheAttributesOnAParameter(): void
    {
        $function = new ReflectionFunction(static fn(#[Phone] string $phone, #[PostalCode('DE')] string $code, #[Inn] string $inn, #[Ogrn] string $ogrn, #[Snils] string $snils): bool => true);

        foreach ($function->getParameters() as $parameter) {
            foreach ($parameter->getAttributes() as $attribute) {
                self::assertInstanceOf(Constraint::class, $attribute->newInstance());
            }
        }
    }
}
