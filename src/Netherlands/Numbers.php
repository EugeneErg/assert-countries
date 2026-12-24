<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Netherlands;

use EugeneErg\AssertCountries\Digits;

/**
 * Numbers of the Netherlands by their check digits.
 *
 * @internal
 */
final class Numbers
{
    private function __construct() {}

    /**
     * 9 digits that pass the "elfproef".
     */
    public static function isBsn(string $bsn): bool
    {
        $digits = Digits::of($bsn, '\d{9}');

        return $digits !== null
            && $digits !== '000000000'
            && Digits::sum($digits, [9, 8, 7, 6, 5, 4, 3, 2, -1]) % 11 === 0;
    }
}
