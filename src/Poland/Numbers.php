<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Poland;

use EugeneErg\AssertCountries\Digits;

/**
 * Numbers of Poland by their check digits.
 *
 * @internal
 */
final class Numbers
{
    private function __construct() {}

    /**
     * 11 digits: the year, the month and the day of birth, a number, the check digit.
     */
    public static function isPesel(string $pesel): bool
    {
        if (preg_match('/^(\d{2})(\d{2})(\d{2})\d{5}$/D', $pesel, $parts) !== 1) {
            return false;
        }

        [, $year, $month, $day] = $parts;

        // to the month are added 80 of 18xx, 20 of 20xx, 40 of 21xx, 60 of 22xx; but 2000, all the years that end the
        // centuries are alike here: there is no February 29 in them
        $century = str_contains('23', substr($month, 0, 1)) ? '20' : '19';

        return checkdate((int) $month % 20, (int) $day, (int) ($century . $year))
            && Digits::sum($pesel, [1, 3, 7, 9, 1, 3, 7, 9, 1, 3, 1]) % 10 === 0;
    }

    /**
     * 10 digits, in a row or as "526-10-40-828" and "526-104-08-28", the last the check of the others.
     */
    public static function isNip(string $nip): bool
    {
        $digits = Digits::of($nip, '\d{10}|\d{3}-\d{2}-\d{2}-\d{3}|\d{3}-\d{3}-\d{2}-\d{2}');

        // a rest of 10 is of no digit: such numbers are not given
        return $digits !== null
            && $digits !== '0000000000'
            && Digits::sum($digits, [6, 5, 7, 2, 3, 4, 5, 6, 7]) % 11 === (int) substr($digits, 9);
    }

    /**
     * Three letters and six digits, "ABS123456" or "ABS 123456"; the first digit is the check.
     */
    public static function isIdCard(string $number): bool
    {
        if (preg_match('/^([A-Z])([A-Z])([A-Z]) ?(\d{6})$/D', $number, $parts) !== 1) {
            return false;
        }

        [, $first, $second, $third, $digits] = $parts;
        // "A" is 10, "B" is 11 and on
        $letters = 7 * \intval($first, 36) + 3 * \intval($second, 36) + \intval($third, 36);

        return ($letters + Digits::sum($digits, [9, 7, 3, 1, 7, 3])) % 10 === 0;
    }
}
