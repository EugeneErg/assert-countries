<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Vat;

use EugeneErg\Assert\Assert;
use EugeneErg\AssertCountries\Digits;
use EugeneErg\AssertCountries\Poland;
use EugeneErg\AssertCountries\Portugal;
use EugeneErg\AssertCountries\Spain;

/**
 * VAT numbers of the European Union and of Northern Ireland by their check digits.
 *
 * Most rules are those the countries let the ministry of finance of Austria publish ("UID-Konstruktionsregeln", 2020).
 * Bulgaria, Croatia, Cyprus, the Czech Republic, France, Greece, Latvia, Malta, Romania and Spain did not: theirs are
 * the rules in common use, and where nobody confirms one, only the form is checked.
 *
 * @internal
 */
final class Numbers
{
    /** the form, the weights of all the digits, and what their sum divides by */
    private const array WEIGHTED = [
        'DK' => ['[1-9]\d{7}', [2, 7, 6, 5, 4, 3, 2, 1], 11],
        'EE' => ['10\d{7}', [3, 7, 1, 3, 7, 1, 3, 7, 1], 10],
        'FI' => ['\d{8}', [7, 9, 10, 5, 8, 4, 2, 1], 11],
        'HU' => ['\d{8}', [9, 7, 3, 1, 9, 7, 3, 1], 10],
        'MT' => ['[1-9]\d{7}', [3, 4, 6, 7, 8, 9, 10, 1], 37],
    ];

    /** the rest of a division by 23 */
    private const string IRISH = 'WABCDEFGHIJKLMNOPQRSTUV';

    /** the digits of a French key: no "I" and no "O" */
    private const string FRENCH = '0123456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    /** what a digit at an odd place is counted for: "A" is 0, "B" is 1 and on */
    private const string CYPRIOT = 'BAFHJNPRTV';

    private function __construct() {}

    /**
     * @param null|string $country a code of ISO 3166-1, or "XI"; null for any, by the prefix
     */
    public static function isValid(string $number, ?string $country): bool
    {
        // between the characters, not around them
        if (preg_match('/^[\dA-Z+*]+(?:[ .-][\dA-Z+*]+)*$/D', $number) !== 1) {
            return false;
        }

        $number = str_replace([' ', '.', '-'], '', $number);

        if ($country === null) {
            return self::isOf(substr($number, 0, 2), substr($number, 2)) === true;
        }

        $prefix = $country === 'GR' ? 'EL' : $country;

        return self::isOf($prefix, $number) !== false
            || (str_starts_with($number, $prefix) && self::isOf($prefix, substr($number, 2)) === true);
    }

    public static function hasCountry(string $country): bool
    {
        return $country === 'XI' || Assert::countryCode($country)->validate();
    }

    /**
     * @return null|bool null for a prefix of no country of the Union
     */
    private static function isOf(string $prefix, string $number): ?bool
    {
        // the check digits of zeros are right in some countries, but nobody is given them
        $isGiven = trim($number, '0') !== '';

        return match ($prefix) {
            'AT' => self::isAustrian($number),
            'BE' => self::isBelgian($number),
            'BG' => $isGiven && self::isBulgarian($number),
            'CY' => self::isCypriot($number),
            'CZ' => self::isCzech($number),
            'DE' => self::has('[1-9]\d{8}', $number) && self::isIso7064($number),
            'DK', 'EE', 'FI', 'HU', 'MT' => $isGiven && self::isWeighted($number, ...self::WEIGHTED[$prefix]),
            'EL' => $isGiven && self::isGreek($number),
            'ES' => Spain\Numbers::isNif($number),
            'FR' => self::isFrench($number),
            'HR' => self::has('\d{11}', $number) && self::isIso7064($number),
            'IE' => self::isIrish($number),
            'IT' => self::has('(?!0{7})\d{7}(?:0(?!00)\d\d|100|12[01]|888|999)\d', $number) && Digits::luhn($number) % 10 === 0,
            'LT' => self::isLithuanian($number),
            'LU' => $isGiven && self::has('\d{8}', $number) && (int) substr($number, 0, 6) % 89 === (int) substr($number, 6),
            'LV' => self::isLatvian($number),
            'NL' => self::isDutch($number),
            'PL' => Poland\Numbers::isNip($number),
            'PT' => Portugal\Numbers::isNif($number),
            'RO' => self::isRomanian($number),
            // the last two are the number of the registration of the person
            'SE' => self::has('\d{10}(?:0[1-9]|[1-8]\d|9[0-4])', $number) && Digits::luhn(substr($number, 0, 10)) % 10 === 0,
            'SI' => self::isSlovenian($number),
            'SK' => self::has('[1-9]\d[2-47-9]\d{7}', $number) && (int) $number % 11 === 0,
            'XI' => self::isNorthernIrish($number),
            default => null,
        };
    }

    private static function has(string $form, string $number): bool
    {
        return Digits::of($number, $form) !== null;
    }

    /**
     * @param list<int>    $weights
     * @param positive-int $divisor
     */
    private static function isWeighted(string $number, string $form, array $weights, int $divisor): bool
    {
        return self::has($form, $number) && Digits::sum($number, $weights) % $divisor === 0;
    }

    /**
     * ISO 7064, MOD 11,10.
     */
    private static function isIso7064(string $number): bool
    {
        $product = 10;

        foreach (str_split(substr($number, 0, -1)) as $digit) {
            $sum = ($product + (int) $digit) % 10;
            $product = 2 * ($sum === 0 ? 10 : $sum) % 11;
        }

        // of the number itself only its last digit is left by the division
        return ($product + (int) $number) % 10 === 1;
    }

    /**
     * "U" and 8 digits.
     */
    private static function isAustrian(string $number): bool
    {
        return self::has('U\d{8}', $number)
            && (96 - Digits::luhn(substr($number, 1, 7))) % 10 === (int) substr($number, 8);
    }

    /**
     * 10 digits, the last two their check.
     */
    private static function isBelgian(string $number): bool
    {
        return self::has('[01]\d{9}', $number)
            && 97 - (int) substr($number, 0, 8) % 97 === (int) substr($number, 8);
    }

    /**
     * 9 digits of a legal entity; 10 of a person, of a foreigner or of others.
     */
    private static function isBulgarian(string $number): bool
    {
        if (self::has('\d{9}', $number)) {
            $rest = Digits::sum($number, [1, 2, 3, 4, 5, 6, 7, 8]) % 11;
            $rest = $rest === 10 ? Digits::sum($number, [3, 4, 5, 6, 7, 8, 9, 10]) % 11 : $rest;

            return $rest % 10 === (int) substr($number, 8);
        }

        return self::has('\d{10}', $number) && \in_array((int) substr($number, 9), self::bulgarianChecks($number), true);
    }

    /**
     * What the last digit of 10 may be: who the number is of is not seen in it.
     *
     * @return list<int>
     */
    private static function bulgarianChecks(string $number): array
    {
        $checks = [
            Digits::sum($number, [21, 19, 17, 13, 11, 9, 7, 3, 1]) % 10,
            (11 - Digits::sum($number, [4, 3, 2, 7, 6, 5, 4, 3, 2]) % 11) % 11,
        ];

        // of a citizen: to the month 20 is added in 18xx and 40 in 20xx
        if (self::isBirth($number, [0 => '19', 20 => '18', 40 => '20'])) {
            $checks[] = Digits::sum($number, [2, 4, 8, 5, 10, 9, 7, 3, 6]) % 11 % 10;
        }

        return $checks;
    }

    /**
     * 8 digits and a letter.
     */
    private static function isCypriot(string $number): bool
    {
        $sum = Digits::sum($number, [0, 1, 0, 1, 0, 1, 0, 1]);

        foreach ([0, 2, 4, 6] as $place) {
            // "A" is 65; four times that is divided by 26 with no rest
            $sum += \ord(self::CYPRIOT[(int) substr($number, $place, 1)]);
        }

        return self::has('\d{8}[A-Z]', $number) && \chr(65 + $sum % 26) === substr($number, 8);
    }

    /**
     * 8 digits of a legal entity; of a person the number of birth, 9 or 10 digits, or 9 from a 6.
     */
    private static function isCzech(string $number): bool
    {
        $check = (int) substr($number, -1);

        if (self::has('[0-8]\d{7}', $number)) {
            // rests of 0 and 1 are written 1 and 0
            return (11 - Digits::sum($number, [8, 7, 6, 5, 4, 3, 2]) % 11) % 10 === $check;
        }

        if (self::has('6\d{8}', $number) && (Digits::sum(substr($number, 1), [8, 7, 6, 5, 4, 3, 2]) % 11 + 8) % 10 === $check) {
            return true;
        }

        // to the month 50 is added for a woman, and 20 when the numbers of a day are over
        return self::has('\d{10}|(?:[0-4]\d|5[0-3])\d{7}', $number)
            // 1980 is as 2080: only 1900 and 2000 differ, and those of 1900 have 9 digits
            && self::isBirth($number, array_fill_keys([0, 20, 50, 70], \strlen($number) === 9 ? '19' : '20'))
            // those of before 1954 have 9 digits and no check
            && (\strlen($number) === 9 || (int) substr($number, 0, 9) % 11 % 10 === $check);
    }

    /**
     * 9 digits, the last their check.
     */
    private static function isGreek(string $number): bool
    {
        return self::has('\d{9}', $number)
            && Digits::sum($number, [256, 128, 64, 32, 16, 8, 4, 2]) % 11 % 10 === (int) substr($number, 8);
    }

    /**
     * A key of two characters and the 9 digits of the SIREN.
     */
    private static function isFrench(string $number): bool
    {
        if (!self::has('[\dA-HJ-NP-Z]{2}\d{9}', $number)) {
            return false;
        }

        // those of Monaco begin with 000 and are no SIREN
        if (substr($number, 2, 3) !== '000' && Digits::luhn(substr($number, 2)) % 10 !== 0) {
            return false;
        }

        $siren = (int) substr($number, 2);
        $key = substr($number, 0, 2);

        if (ctype_digit($key)) {
            return (100 * $siren + 12) % 97 === (int) $key;
        }

        $first = (int) strpos(self::FRENCH, $key[0]);
        $value = (int) strpos(self::FRENCH, substr($key, 1)) + ($first < 10 ? 24 * $first - 10 : 34 * $first - 100);

        return ($siren + 1 + intdiv($value, 11)) % 11 === $value % 11;
    }

    /**
     * 7 digits, a check letter and, of those since 2013, one more letter. Of the old ones the second is a letter or a
     * sign, and the first digit is counted last.
     */
    private static function isIrish(string $number): bool
    {
        $old = self::has('\d[A-Z+*]\d{5}[A-W]', $number);

        // only the first 7 are counted
        $digits = $old ? '0' . substr($number, 2, 5) . $number : $number;
        $sum = Digits::sum($digits, [8, 7, 6, 5, 4, 3, 2]) + 9 * (int) strpos(self::IRISH, substr($number, 8));

        return ($old || self::has('\d{7}[A-W][A-IW]?', $number)) && self::IRISH[$sum % 23] === substr($number, 7, 1);
    }

    /**
     * 9 digits of a legal entity or 12 of others.
     */
    private static function isLithuanian(string $number): bool
    {
        if (!self::has('\d{7}1\d|\d{10}1\d', $number)) {
            return false;
        }

        $digits = \strlen($number) - 1;
        $rest = Digits::sum($number, \array_slice([1, 2, 3, 4, 5, 6, 7, 8, 9, 1, 2], 0, $digits)) % 11;
        $rest = $rest === 10 ? Digits::sum($number, \array_slice([3, 4, 5, 6, 7, 8, 9, 1, 2, 3, 4], 0, $digits)) % 11 : $rest;

        return $rest % 10 === (int) substr($number, -1);
    }

    /**
     * 11 digits: of a legal entity; of a person, by the date of birth or, since 2017, from 32. How the check digit of
     * a person is made nobody confirms: it is not checked.
     */
    private static function isLatvian(string $number): bool
    {
        return match (true) {
            self::has('[4-9]\d{10}', $number) => Digits::sum($number, [9, 1, 4, 8, 3, 10, 2, 5, 7, 6, 1]) % 11 === 3,
            self::has('3[2-9]\d{9}', $number) => true,
            // of the day, the month, the year and the century
            default => self::has('[0-3]\d{5}[0-2]\d{4}', $number)
                && checkdate((int) substr($number, 2, 2), (int) substr($number, 0, 2), (int) (match ($number[6]) {
                    '0' => '18',
                    '1' => '19',
                    default => '20',
                } . substr($number, 4, 2))),
        };
    }

    /**
     * 9 digits, "B" and two more. Since 2020 those of a person are not the BSN: the whole is checked by ISO 7064.
     */
    private static function isDutch(string $number): bool
    {
        if (!self::has('(?!0{9})\d{9}B(?!00)\d\d', $number)) {
            return false;
        }

        return Digits::sum($number, [9, 8, 7, 6, 5, 4, 3, 2, -1]) % 11 === 0
            // "N", "L" and "B" are 23, 21 and 11
            || (int) ('2321' . str_replace('B', '11', $number)) % 97 === 1;
    }

    /**
     * From 2 to 10 digits.
     */
    private static function isRomanian(string $number): bool
    {
        return self::has('[1-9]\d{1,9}', $number)
            && 10 * Digits::sum(str_pad($number, 10, '0', STR_PAD_LEFT), [7, 5, 3, 2, 1, 7, 5, 3, 2]) % 11 % 10 === (int) substr($number, -1);
    }

    /**
     * 8 digits, the last their check; a rest of 0 has none.
     */
    private static function isSlovenian(string $number): bool
    {
        $rest = Digits::sum($number, [8, 7, 6, 5, 4, 3, 2]) % 11;

        return self::has('[1-9]\d{7}', $number) && $rest !== 0 && (11 - $rest) % 10 === (int) substr($number, 7);
    }

    /**
     * As of the United Kingdom: 9 digits, 12 with a branch, or a part of the government or of the health service.
     */
    private static function isNorthernIrish(string $number): bool
    {
        return self::has('GD[0-4]\d\d|HA[5-9]\d\d', $number) || (
            self::has('(?!0{9})\d{9}(?:\d{3})?', $number)
            // the first numbers divide by 97, the later by 97 with 55 added
            && \in_array(Digits::sum($number, [8, 7, 6, 5, 4, 3, 2, 10, 1]) % 97, [0, 42], true)
        );
    }

    /**
     * Whether the number begins with a day of the calendar: the year, the month and the day, two digits each.
     *
     * @param array<int, string> $centuries what may be added to the month, and the first two digits of the year it tells
     */
    private static function isBirth(string $number, array $centuries): bool
    {
        foreach ($centuries as $added => $century) {
            if (checkdate((int) substr($number, 2, 2) - $added, (int) substr($number, 4, 2), (int) ($century . substr($number, 0, 2)))) {
                return true;
            }
        }

        return false;
    }
}
