<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

/**
 * The arithmetic check digits are made of.
 *
 * @internal
 */
final class Digits
{
    /** the digits of twice a digit, added: of 7 it is 14, and 5 */
    private const string DOUBLED = '0246813579';

    private function __construct() {}

    /**
     * The characters of a number written in one of the forms, without what stands between them; null in no form.
     *
     * @param string $forms a pattern, of the whole number
     */
    public static function of(string $number, string $forms): ?string
    {
        return preg_match("~^(?:{$forms})$~D", $number) === 1 ? str_replace(['.', '-', '/', ' '], '', $number) : null;
    }

    /**
     * The first characters, each by its weight. A digit is itself, a letter what Brazil counts it for: "A" is 17.
     *
     * @param list<int> $weights no more of them than there are characters
     */
    public static function sum(string $characters, array $weights): int
    {
        $sum = 0;

        foreach ($weights as $index => $weight) {
            $sum += $weight * (\ord($characters[$index] ?? '0') - 48);
        }

        return $sum;
    }

    /**
     * The sum of Luhn: from the right every other digit is doubled, the second first, and the digits of what comes are
     * added.
     */
    public static function luhn(string $digits): int
    {
        $sum = 0;

        foreach (str_split(strrev($digits)) as $place => $digit) {
            $sum += (int) ($place % 2 === 0 ? $digit : self::DOUBLED[(int) $digit]);
        }

        return $sum;
    }
}
