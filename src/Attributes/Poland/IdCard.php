<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Poland;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Poland;
use Override;

/**
 * The number of an identity card (dowód osobisty): {@see Poland::idCard()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class IdCard extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Poland::idCard($subject);
    }
}
