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
 * A postal code of a country: {@see Countries::postalCode()}.
 *
 *     #[PostalCode('RU')]
 *     #[PostalCode(new A\Field('country'))]     // of the country in $country
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class PostalCode extends Constraint
{
    public function __construct(private Field|string $country) {}

    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Countries::postalCode($subject, self::operand($this->country));
    }
}
