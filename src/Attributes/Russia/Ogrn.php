<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes\Russia;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Russia;
use EugeneErg\AssertCountries\Russia\Holder;
use Override;

/**
 * An OGRN (ОГРН) or an OGRNIP (ОГРНИП): {@see Russia::ogrn()}.
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Ogrn extends Constraint
{
    public function __construct(private ?Holder $holder = null) {}

    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Russia::ogrn($subject, $this->holder);
    }
}
