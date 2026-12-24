<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Netherlands\Numbers;

/**
 * Numbers of the Netherlands, by their check digits: that one is given to somebody only its register tells.
 *
 *     Netherlands::bsn(Assert::ref('bsn'))
 */
final class Netherlands
{
    private function __construct() {}

    /**
     * A BSN (burgerservicenummer), the number of a citizen: 9 digits.
     */
    public static function bsn(mixed $subject): Predicate
    {
        return NumberRule::of('bsn', $subject, Numbers::isBsn(...), 'be a BSN');
    }
}
