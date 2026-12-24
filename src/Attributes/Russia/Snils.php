<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Russia;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Russia;
use Override;

/**
 * A SNILS (СНИЛС): {@see Russia::snils()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Snils extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Russia::snils($subject);
    }
}
