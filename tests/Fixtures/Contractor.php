<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests\Fixtures;

use EugeneErg\AssertCountries\Attributes\Russia\Inn;
use EugeneErg\AssertCountries\Attributes\Russia\Ogrn;
use EugeneErg\AssertCountries\Attributes\Russia\Snils;
use EugeneErg\AssertCountries\Russia\Holder;

final readonly class Contractor
{
    public function __construct(
        #[Inn]
        public string $inn,
        #[Ogrn]
        public string $ogrn,
        #[Inn(Holder::Person)]
        public string $director,
        #[Snils]
        public string $snils,
        #[Ogrn(Holder::Person)]
        public ?string $trader = null,
    ) {}
}
