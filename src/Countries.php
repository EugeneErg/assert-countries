<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use Closure;
use EugeneErg\Assert\Assert;
use EugeneErg\Assert\Expressions\Literal;
use EugeneErg\Assert\Expressions\Operands;
use EugeneErg\Assert\Message;
use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Phone\Numbers;
use EugeneErg\AssertCountries\Postal\Codes;
use EugeneErg\AssertCountries\Vat\Numbers as VatNumbers;
use InvalidArgumentException;

/**
 * Rules that depend on a country, for eugene-erg/assert. The country is a code of ISO 3166-1, "RU", or a reference to
 * one in the data:
 *
 *     Assert::all(
 *         Assert::countryCode(Assert::ref('country')),
 *         Countries::phone(Assert::ref('phone'), Assert::ref('country')),
 *     )
 */
final class Countries
{
    private function __construct() {}

    /**
     * A phone number that may exist, by libphonenumber: of the country, written as people there do or with its code;
     * without a country, of any, with the code: "+7 912 345-67-89".
     *
     * @param mixed $country a code or a reference to one; null for a number of any country
     * @param bool  $mobile  only a number that may be of a mobile phone; of some countries, the USA among them, it is
     *                       not told from that of another
     *
     * @throws InvalidArgumentException for a code of no country
     */
    public static function phone(mixed $subject, mixed $country = null, bool $mobile = false): Predicate
    {
        $kind = $mobile ? 'be a mobile phone number' : 'be a phone number';

        return self::rule(
            'phone',
            $subject,
            $country,
            Numbers::hasCountry(...),
            static fn(string $value, ?string $country): bool => Numbers::isValid($value, $country, $mobile),
            $country === null ? $kind . ' with the code of its country' : $kind . ' of {country}',
            ['mobile' => $mobile],
        );
    }

    /**
     * A postal code as the country writes it, in letters of any case. Of a country with no codes, or none known here,
     * any string passes.
     *
     * @param mixed $country a code or a reference to one
     *
     * @throws InvalidArgumentException for a code of no country
     */
    public static function postalCode(mixed $subject, mixed $country): Predicate
    {
        return self::rule(
            'postalCode',
            $subject,
            $country ?? new Literal(null),
            Codes::hasCountry(...),
            static fn(string $value, ?string $country): bool => Codes::isValid($value, (string) $country),
            'be a postal code of {country}',
        );
    }

    /**
     * A VAT number of the European Union, or of Northern Ireland ("XI"), by its check digits: whether it is in use only
     * VIES tells. Without a country, with the prefix, "DE136695976"; with one, with the prefix or without. Spaces, dots
     * and hyphens may stand between the characters.
     *
     * Of a country outside of the Union any string passes: its numbers are not known here.
     *
     * @param mixed $country a code or a reference to one; null for a number of any country of the Union
     *
     * @throws InvalidArgumentException for a code of no country
     */
    public static function vatNumber(mixed $subject, mixed $country = null): Predicate
    {
        return self::rule(
            'vatNumber',
            $subject,
            $country,
            VatNumbers::hasCountry(...),
            VatNumbers::isValid(...),
            $country === null ? 'be a VAT number with the prefix of its country' : 'be a VAT number of {country}',
        );
    }

    /**
     * @param Closure(string): bool          $hasCountry whether the code is one of a country
     * @param Closure(string, ?string): bool $test       of the value, for the country
     * @param array<string, mixed>           $options
     *
     * @throws InvalidArgumentException
     */
    private static function rule(string $code, mixed $subject, mixed $country, Closure $hasCountry, Closure $test, string $expectation, array $options = []): Predicate
    {
        $guards = ['value' => Subject::isString()];
        $operands = ['value' => Subject::expression($subject)];

        if ($country !== null) {
            $operands['country'] = Subject::expression($country);
            $isCountry = static fn(mixed $country): bool => \is_string($country) && $hasCountry($country);
            $guards['country'] = static fn(mixed $country): ?Message => $isCountry($country) ? null : new Message('be a country code (ISO 3166-1 alpha-2)');

            // a mistake of the programmer, not of the data
            if ($operands['country'] instanceof Literal && !$isCountry($operands['country']->value)) {
                throw new InvalidArgumentException(\sprintf('%s is no code of a country (ISO 3166-1 alpha-2, "RU").', var_export($operands['country']->value, true)));
            }
        }

        return new Predicate(
            $code,
            $operands,
            static fn(Operands $operands): bool => $test($operands->string('value'), $country === null ? null : $operands->string('country')),
            $expectation,
            $guards,
            $options,
        );
    }
}
