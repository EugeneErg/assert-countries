<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Netherlands;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Netherlands;
use Override;

/**
 * A BSN (burgerservicenummer), the number of a citizen: {@see Netherlands::bsn()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Bsn extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Netherlands::bsn($subject);
    }
}
