<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests\Fixtures;

use EugeneErg\Assert\Attributes\CountryCode;
use EugeneErg\Assert\Attributes\Field;
use EugeneErg\AssertCountries\Attributes\VatNumber;

final readonly class Buyer
{
    public function __construct(
        #[CountryCode]
        public string $country,
        #[VatNumber(new Field('country'))]
        public string $number,
        #[VatNumber]
        public ?string $agent = null,
    ) {}
}
