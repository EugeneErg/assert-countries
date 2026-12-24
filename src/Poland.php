<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Poland\Numbers;

/**
 * Numbers of Poland, by their check digits: that one is given to somebody only its register tells.
 *
 *     Poland::pesel(Assert::ref('pesel'))
 */
final class Poland
{
    private function __construct() {}

    /**
     * A PESEL, the number of a person: 11 digits, with the date of birth.
     */
    public static function pesel(mixed $subject): Predicate
    {
        return NumberRule::of('pesel', $subject, Numbers::isPesel(...), 'be a PESEL');
    }

    /**
     * A NIP, the number of a taxpayer: 10 digits, in a row or as "526-10-40-828" and "526-104-08-28".
     */
    public static function nip(mixed $subject): Predicate
    {
        return NumberRule::of('nip', $subject, Numbers::isNip(...), 'be a NIP');
    }

    /**
     * The number of an identity card (dowód osobisty): "ABS123456" or "ABS 123456".
     */
    public static function idCard(mixed $subject): Predicate
    {
        return NumberRule::of('polishIdCard', $subject, Numbers::isIdCard(...), 'be a number of a Polish identity card');
    }
}
