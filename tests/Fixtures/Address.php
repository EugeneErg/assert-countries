<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests\Fixtures;

use EugeneErg\Assert\Attributes as A;
use EugeneErg\AssertCountries\Attributes\Phone;
use EugeneErg\AssertCountries\Attributes\PostalCode;

final readonly class Address
{
    public function __construct(
        #[A\CountryCode]
        public string $country,
        #[PostalCode(new A\Field('country'))]
        public string $zip,
        #[Phone(new A\Field('country'))]
        public string $phone,
        #[Phone]
        public ?string $international = null,
        #[Phone('RU', mobile: true)]
        public ?string $mobile = null,
        #[PostalCode('DE')]
        public ?string $office = null,
    ) {}
}
