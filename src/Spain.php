<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Spain\Numbers;

/**
 * Numbers of Spain, by their check digits: that one is given to somebody only its register tells.
 *
 *     Spain::nif(Assert::ref('nif'))
 */
final class Spain
{
    private function __construct() {}

    /**
     * A NIF, the number of a taxpayer: of a person, "12345678Z", or by an NIE, "X1234567L"; of an entity (once a CIF),
     * "A58818501".
     */
    public static function nif(mixed $subject): Predicate
    {
        return NumberRule::of('nif', $subject, Numbers::isNif(...), 'be a Spanish NIF', ['country' => 'ES']);
    }
}
