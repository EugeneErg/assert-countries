<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use Closure;
use EugeneErg\Assert\Expressions\Operands;
use EugeneErg\Assert\Rules\Predicate;

/**
 * The rule of a national number: a string that passes a test.
 *
 * @internal
 */
final class NumberRule
{
    private function __construct() {}

    /**
     * @param Closure(string): bool $test
     * @param array<string, mixed>  $options
     */
    public static function of(string $code, mixed $subject, Closure $test, string $expectation, array $options = []): Predicate
    {
        return new Predicate(
            $code,
            ['value' => Subject::expression($subject)],
            static fn(Operands $operands): bool => $test($operands->string('value')),
            $expectation,
            ['value' => Subject::isString()],
            $options,
        );
    }
}
