<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Brazil;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Brazil;
use Override;

/**
 * The number in the register of drivers, of a CNH: {@see Brazil::cnh()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Cnh extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Brazil::cnh($subject);
    }
}
