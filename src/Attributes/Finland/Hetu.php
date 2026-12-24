<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Finland;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Finland;
use Override;

/**
 * A personal identity code (henkilötunnus): {@see Finland::hetu()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Hetu extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Finland::hetu($subject);
    }
}
