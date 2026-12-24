<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Russia\Holder;
use EugeneErg\AssertCountries\Russia\Numbers;

/**
 * Numbers of Russia, by their check digits: that one is given to somebody only its register tells.
 *
 *     Russia::inn(Assert::ref('inn'), Holder::Organization)
 */
final class Russia
{
    private function __construct() {}

    /**
     * An INN (ИНН), the number of a taxpayer: 10 digits of an organization or 12 of a person.
     *
     * @param null|Holder $holder null for either
     */
    public static function inn(mixed $subject, ?Holder $holder = null): Predicate
    {
        return NumberRule::of('inn', $subject, static fn(string $value): bool => Numbers::isInn($value, $holder), match ($holder) {
            null => 'be an INN',
            Holder::Person => 'be an INN of a person',
            Holder::Organization => 'be an INN of an organization',
        }, ['holder' => $holder?->name]);
    }

    /**
     * A SNILS (СНИЛС), the number of a pension account: "112-233-445 95" or 11 digits in a row.
     */
    public static function snils(mixed $subject): Predicate
    {
        return NumberRule::of('snils', $subject, Numbers::isSnils(...), 'be a SNILS');
    }

    /**
     * An OGRN (ОГРН), the number in the register: 13 digits of an organization or 15 of a sole trader (ОГРНИП).
     *
     * @param null|Holder $holder null for either
     */
    public static function ogrn(mixed $subject, ?Holder $holder = null): Predicate
    {
        return NumberRule::of('ogrn', $subject, static fn(string $value): bool => Numbers::isOgrn($value, $holder), match ($holder) {
            null => 'be an OGRN',
            Holder::Person => 'be an OGRN of a sole trader',
            Holder::Organization => 'be an OGRN of an organization',
        }, ['holder' => $holder?->name]);
    }
}
