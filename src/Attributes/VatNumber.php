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
 * A VAT number of the European Union: {@see Countries::vatNumber()}.
 *
 *     #[VatNumber]                              // of any country of the Union, with the prefix: "DE136695976"
 *     #[VatNumber('DE')]                        // "136695976" too
 *     #[VatNumber(new A\Field('country'))]      // of the country in $country
 */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final readonly class VatNumber extends Constraint
{
    public function __construct(private Field|string|null $country = null) {}

    #[Override]
    public function rule(Expression $subject): Rule
    {
        return Countries::vatNumber($subject, self::operand($this->country));
    }
}
