<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests\Fixtures;

use EugeneErg\AssertCountries\Attributes;

final readonly class Numbers
{
    public function __construct(
        #[Attributes\Brazil\Cnh]
        public string $cnh,
        #[Attributes\Brazil\Cnpj]
        public string $cnpj,
        #[Attributes\Brazil\Cpf]
        public string $cpf,
        #[Attributes\Brazil\NfeAccessKey]
        public string $nfeAccessKey,
        #[Attributes\Brazil\Pis]
        public string $pis,
        #[Attributes\Finland\Hetu]
        public string $hetu,
        #[Attributes\Netherlands\Bsn]
        public string $bsn,
        #[Attributes\Poland\IdCard]
        public string $idCard,
        #[Attributes\Poland\Nip]
        public string $nip,
        #[Attributes\Poland\Pesel]
        public string $pesel,
        #[Attributes\Portugal\Nif]
        public string $portuguese,
        #[Attributes\Spain\Nif]
        public string $spanish,
    ) {}
}
