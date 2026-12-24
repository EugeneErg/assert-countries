<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Portugal;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Portugal;
use Override;

/**
 * A NIF, the number of a taxpayer, or NIPC of a legal entity: {@see Portugal::nif()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Nif extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Portugal::nif($subject);
    }
}
