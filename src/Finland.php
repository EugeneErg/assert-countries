<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Finland\Numbers;

/**
 * Numbers of Finland, by their check digits: that one is given to somebody only its register tells.
 *
 *     Finland::hetu(Assert::ref('hetu'))
 */
final class Finland
{
    private function __construct() {}

    /**
     * A personal identity code (henkilötunnus): "131052-308T", with the signs of the centuries added in 2023 too.
     */
    public static function hetu(mixed $subject): Predicate
    {
        return NumberRule::of('hetu', $subject, Numbers::isHetu(...), 'be a Finnish personal identity code');
    }
}
