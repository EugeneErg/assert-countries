<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use Closure;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Expressions\Literal;
use EugeneErg\Assert\Message;

/**
 * What every rule here is about: a string.
 *
 * @internal
 */
final class Subject
{
    public static function expression(mixed $value): Expression
    {
        return $value instanceof Expression ? $value : new Literal($value);
    }

    /**
     * @return Closure(mixed): ?Message
     */
    public static function isString(): Closure
    {
        return static fn(mixed $value): ?Message => \is_string($value)
            ? null
            : new Message('be of type {expected}, {given} given', ['expected' => 'string', 'given' => get_debug_type($value)]);
    }
}
