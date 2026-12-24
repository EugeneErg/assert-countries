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
 * A PESEL, the number of a person: {@see Poland::pesel()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Pesel extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Poland::pesel($subject);
    }
}
