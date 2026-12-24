<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Spain;

/**
 * Numbers of Spain by their control characters.
 *
 * @internal
 */
final class Numbers
{
    private function __construct() {}

    private const string PERSON = 'TRWAGMYFPDXBNJZSQVHLCKE';

    private const string ENTITY = 'JABCDEFGHI';

    /** the digits of twice a digit, added: of 7 it is 14, and 5 */
    private const string DOUBLED = '0246813579';

    /**
     * Of a person: 8 digits of a DNI, or a letter and 7, and a letter. Of an entity: the letter of its form, 7 digits
     * and a control digit, or a letter in its place.
     */
    public static function isNif(string $nif): bool
    {
        if (preg_match('/^([\dK-MX-Z])(\d{7})([A-Z])$/D', $nif, $parts) === 1) {
            [, $first, $digits, $control] = $parts;

            // an NIE: X, Y and Z are 0, 1 and 2; K, L and M are no part of the number
            $first = strtr($first, 'XYZKLM', '012000');

            return self::PERSON[(int) ($first . $digits) % 23] === $control;
        }

        if (preg_match('/^([A-HJNP-SUVW])(\d{7})([\dA-J])$/D', $nif, $parts) !== 1) {
            return false;
        }

        [, $form, $digits, $control] = $parts;
        $check = self::check($digits);

        return match (true) {
            str_contains('ABEH', $form) => $control === (string) $check,
            str_contains('NPQRSW', $form) => $control === self::ENTITY[$check],
            // a digit; of an entity that came from abroad before 2008, a letter
            default => $control === (string) $check || $control === self::ENTITY[$check],
        };
    }

    /**
     * As of a card of a bank: every other digit from the first is doubled, and the digits of what comes are added.
     *
     * @return int<0, 9>
     */
    private static function check(string $digits): int
    {
        $sum = 0;

        foreach (str_split($digits) as $place => $digit) {
            $sum += $place % 2 === 1 ? (int) $digit : (int) self::DOUBLED[(int) $digit];
        }

        return (10 - $sum % 10) % 10;
    }
}
