<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Attributes;

use Attribute;
use EugeneErg\Assert\Attributes\Constraint;
use EugeneErg\Assert\Attributes\Field;
use EugeneErg\Assert\Expressions\Expression;
use EugeneErg\Assert\Rule;
use EugeneErg\AssertCountries\Countries;
use Override;

/**
 * A phone number: {@see Countries::phone()}.
 *
 *     #[Phone]                                  // of any country, with its code: "+7 912 345-67-89"
 *     #[Phone('RU', mobile: true)]              // "8 912 345-67-89" too
 *     #[Phone(new A\Field('country'))]          // of the country in $country
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class Phone extends Constraint
{
    public function __construct(private Field|string|null $country = null, private bool $mobile = false) {}

    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Countries::phone($subject, self::operand($this->country), $this->mobile);
    }
}
