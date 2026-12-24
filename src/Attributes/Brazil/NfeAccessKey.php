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
 * The access key of an electronic invoice (NF-e, NFC-e, CT-e): {@see Brazil::nfeAccessKey()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class NfeAccessKey extends Constraint
{
    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Brazil::nfeAccessKey($subject);
    }
}
