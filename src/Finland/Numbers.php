<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Finland;

/**
 * Numbers of Finland by their control characters.
 *
 * @internal
 */
final class Numbers
{
    private function __construct() {}

    private const string CONTROL = '0123456789ABCDEFHJKLMNPRSTUVWXY';

    /**
     * "131052-308T": the day, the month and the year of birth, the sign of the century, a number, the control character.
     */
    public static function isHetu(string $hetu): bool
    {
        if (preg_match('/^(\d{2})(\d{2})(\d{2})([-+A-FU-Y])(\d{3})([0-9A-Y])$/D', $hetu, $parts) !== 1) {
            return false;
        }

        [, $day, $month, $year, $sign, $number, $control] = $parts;
        // 1800 and 1900 are alike here: February 29 was in neither
        $century = str_contains('ABCDEF', $sign) ? '20' : '19';

        return checkdate((int) $month, (int) $day, (int) ($century . $year))
            // the first two are not given; from 900 they are of tests and of patients with none yet
            && $number > '001'
            && self::CONTROL[(int) ($day . $month . $year . $number) % 31] === $control;
    }
}
