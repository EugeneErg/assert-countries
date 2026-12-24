<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Portugal;

use EugeneErg\AssertCountries\Digits;

/**
 * Numbers of Portugal by their check digits.
 *
 * @internal
 */
final class Numbers
{
    private function __construct() {}

    /**
     * 9 digits, the first not a zero, the last the check of the others.
     */
    public static function isNif(string $nif): bool
    {
        $digits = Digits::of($nif, '[1-9]\d{8}');

        return $digits !== null
            // a rest of 1 would take a check of 10: it is written 0
            && (11 - Digits::sum($digits, [9, 8, 7, 6, 5, 4, 3, 2]) % 11) % 11 % 10 === (int) substr($digits, 8);
    }
}
