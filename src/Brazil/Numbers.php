<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Brazil;

use EugeneErg\AssertCountries\Digits;

/**
 * Numbers of Brazil by their check digits.
 *
 * @internal
 */
final class Numbers
{
    /** from the check digit to the left: 2, 3 and on */
    private const array CPF = [11, 10, 9, 8, 7, 6, 5, 4, 3, 2];

    /** the same, from 2 again after 9 */
    private const array OTHERS = [
        4, 3, 2,
        9, 8, 7, 6, 5, 4, 3, 2,
        9, 8, 7, 6, 5, 4, 3, 2,
        9, 8, 7, 6, 5, 4, 3, 2,
        9, 8, 7, 6, 5, 4, 3, 2,
        9, 8, 7, 6, 5, 4, 3, 2,
    ];

    private function __construct() {}

    /**
     * 11 digits, "111.444.777-35" or in a row, the last two their check.
     */
    public static function isCpf(string $cpf): bool
    {
        $digits = Digits::of($cpf, '\d{11}|\d{3}\.\d{3}\.\d{3}-\d{2}');

        return $digits !== null
            && !self::areSame($digits)
            && self::isCheck($digits, 9, self::CPF)
            && self::isCheck($digits, 10, self::CPF);
    }

    /**
     * 12 characters and two check digits, "11.222.333/0001-81" or in a row. Since July 2026 letters may be among the 12.
     */
    public static function isCnpj(string $cnpj): bool
    {
        $characters = Digits::of($cnpj, '[\dA-Z]{12}\d{2}|[\dA-Z]{2}\.[\dA-Z]{3}\.[\dA-Z]{3}/[\dA-Z]{4}-\d{2}');

        return $characters !== null
            && !self::areSame($characters)
            && self::isCheck($characters, 12, self::OTHERS)
            && self::isCheck($characters, 13, self::OTHERS);
    }

    /**
     * 11 digits, "120.64521.80-3" or in a row, the last the check of the others.
     */
    public static function isPis(string $pis): bool
    {
        $digits = Digits::of($pis, '\d{11}|\d{3}\.\d{5}\.\d{2}-\d');

        return $digits !== null && !self::areSame($digits) && self::isCheck($digits, 10, self::OTHERS);
    }

    /**
     * 11 digits, the last two their check.
     *
     * How they are made is not published; this is what the libraries of Brazil agree on. They differ in one case, where
     * the first rest is 10 and so is the second: there either answer passes, a right number must not be refused.
     */
    public static function isCnh(string $cnh): bool
    {
        $digits = Digits::of($cnh, '\d{11}');

        if ($digits === null || self::areSame($digits)) {
            return false;
        }

        $first = Digits::sum($digits, [9, 8, 7, 6, 5, 4, 3, 2, 1]) % 11;
        $second = Digits::sum($digits, [1, 2, 3, 4, 5, 6, 7, 8, 9]) % 11;
        $checks = match (true) {
            $first < 10 => [$first . $second % 10],
            $second === 10 => ['08', '00'],
            default => ['0' . ($second + 9) % 11 % 10],
        };

        return \in_array(substr($digits, 9), $checks, true);
    }

    /**
     * 44 characters: the state, the year and the month, the CNPJ of who issued it, the rest of the invoice and the
     * check digit.
     */
    public static function isNfeAccessKey(string $key): bool
    {
        $characters = Digits::of($key, '\d{4}(?:0[1-9]|1[0-2])[\dA-Z]{12}\d{26}');

        return $characters !== null && self::isCheck($characters, 43, self::OTHERS);
    }

    /**
     * Whether the digit at the place is the check of those before it.
     *
     * @param list<int> $weights the last is of the digit just before
     */
    private static function isCheck(string $characters, int $place, array $weights): bool
    {
        $rest = Digits::sum($characters, \array_slice($weights, -$place)) % 11;

        return ($rest < 2 ? 0 : 11 - $rest) === (int) ($characters[$place] ?? '');
    }

    /**
     * Whether it is one digit all along, "11111111111": the checks of some such are right, but nobody is given one.
     */
    private static function areSame(string $digits): bool
    {
        return preg_match('/^(.)\1*$/', $digits) === 1;
    }
}
