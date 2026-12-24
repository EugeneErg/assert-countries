<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Spain;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Spain;
use Override;

/**
 * A NIF, the number of a taxpayer: {@see Spain::nif()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Nif extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Spain::nif($subject);
    }
}
