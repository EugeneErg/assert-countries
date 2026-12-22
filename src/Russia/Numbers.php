<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Russia;

/**
 * Numbers of Russia by their check digits.
 *
 * @internal
 */
final class Numbers
{
    /** the weights of the digits of an INN, the last of them before the check digit */
    private const array INN = [3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8];

    private const array SNILS = [9, 8, 7, 6, 5, 4, 3, 2, 1];

    /** the last SNILS given with no check digits */
    private const string UNCHECKED = '001001998';

    /**
     * 10 digits of an organization, the last a check digit; 12 of a person, the last two.
     */
    public static function isInn(string $inn, ?Holder $holder): bool
    {
        // no tax office is "00"
        return ctype_digit($inn) && !str_starts_with($inn, '00') && match (\strlen($inn)) {
            10 => $holder !== Holder::Person && self::isInnDigit($inn, 9),
            12 => $holder !== Holder::Organization && self::isInnDigit($inn, 10) && self::isInnDigit($inn, 11),
            default => false,
        };
    }

    /**
     * 11 digits, "112-233-445 95" or in a row, the last two their check.
     */
    public static function isSnils(string $snils): bool
    {
        if (preg_match('/^(?:\d{11}|\d{3}-\d{3}-\d{3} \d{2})$/D', $snils) !== 1) {
            return false;
        }

        $digits = str_replace(['-', ' '], '', $snils);
        $number = substr($digits, 0, 9);

        return strcmp($number, self::UNCHECKED) > 0
            ? self::sum($number, self::SNILS) % 101 % 100 === (int) substr($digits, 9)
            : $number !== '000000000';
    }

    /**
     * 13 digits of an organization, 15 of a sole trader; the last is that of the rest of a division.
     */
    public static function isOgrn(string $ogrn, ?Holder $holder): bool
    {
        // the first digit tells what the record is: 1 and 5 an organization, 3 a sole trader; others are no OGRN
        return match ([\strlen($ogrn), $ogrn[0] ?? '']) {
            [13, '1'], [13, '5'] => $holder !== Holder::Person && self::isRest($ogrn, 11),
            [15, '3'] => $holder !== Holder::Organization && self::isRest($ogrn, 13),
            default => false,
        };
    }

    /**
     * Whether the last digit is that of the rest of a division of those before it.
     */
    private static function isRest(string $digits, int $divisor): bool
    {
        return ctype_digit($digits) && (int) substr($digits, 0, -1) % $divisor % 10 === (int) substr($digits, -1);
    }

    /**
     * Whether the digit at the place is the check of those before it.
     */
    private static function isInnDigit(string $inn, int $place): bool
    {
        return self::sum($inn, \array_slice(self::INN, -$place)) % 11 % 10 === (int) ($inn[$place] ?? '');
    }

    /**
     * The first digits, each by its weight.
     *
     * @param list<int> $weights
     */
    private static function sum(string $digits, array $weights): int
    {
        $sum = 0;

        foreach ($weights as $index => $weight) {
            $sum += $weight * (int) ($digits[$index] ?? '');
        }

        return $sum;
    }
}
