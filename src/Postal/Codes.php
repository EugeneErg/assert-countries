<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Postal;

use EugeneErg\Assert\Assert;

/**
 * Postal codes by the patterns of their countries.
 *
 * @internal
 */
final class Codes
{
    public static function isValid(string $code, string $country): bool
    {
        $pattern = Patterns::COUNTRIES[$country] ?? null;

        // no codes there, or none known: a code that is right must not be refused
        return $pattern === null || preg_match('/^(?:' . $pattern . ')$/Di', $code) === 1;
    }

    public static function hasCountry(string $country): bool
    {
        // the data have places with codes of their own that are no country of ISO: Kosovo is "XK"
        return isset(Patterns::COUNTRIES[$country]) || Assert::countryCode($country)->validate();
    }
}
