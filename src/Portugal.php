<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Portugal\Numbers;

/**
 * Numbers of Portugal, by their check digits: that one is given to somebody only its register tells.
 *
 *     Portugal::nif(Assert::ref('nif'))
 */
final class Portugal
{
    private function __construct() {}

    /**
     * A NIF, the number of a taxpayer, or NIPC of a legal entity: 9 digits.
     */
    public static function nif(mixed $subject): Predicate
    {
        return NumberRule::of('nif', $subject, Numbers::isNif(...), 'be a Portuguese NIF', ['country' => 'PT']);
    }
}
