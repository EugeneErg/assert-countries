<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries;

use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\AssertCountries\Brazil\Numbers;

/**
 * Numbers of Brazil, by their check digits: that one is given to somebody only its register tells.
 *
 *     Brazil::cpf(Assert::ref('cpf'))
 */
final class Brazil
{
    private function __construct() {}

    /**
     * A CPF, the number of a taxpayer who is a person: "111.444.777-35" or 11 digits in a row.
     */
    public static function cpf(mixed $subject): Predicate
    {
        return NumberRule::of('cpf', $subject, Numbers::isCpf(...), 'be a CPF');
    }

    /**
     * A CNPJ, the number of a legal entity: "11.222.333/0001-81" or 14 characters in a row; with letters too, as those
     * given since July 2026: "12.ABC.345/01DE-35".
     */
    public static function cnpj(mixed $subject): Predicate
    {
        return NumberRule::of('cnpj', $subject, Numbers::isCnpj(...), 'be a CNPJ');
    }

    /**
     * The number in the register of drivers, of a CNH: 11 digits. How its check digits are made is not published: they are
     * checked as the libraries of Brazil do.
     */
    public static function cnh(mixed $subject): Predicate
    {
        return NumberRule::of('cnh', $subject, Numbers::isCnh(...), 'be a CNH');
    }

    /**
     * A PIS, PASEP or NIT, the number of a worker: "120.64521.80-3" or 11 digits in a row.
     */
    public static function pis(mixed $subject): Predicate
    {
        return NumberRule::of('pis', $subject, Numbers::isPis(...), 'be a PIS');
    }

    /**
     * The access key of an electronic invoice (NF-e, NFC-e, CT-e): 44 characters, with letters where the CNPJ has them.
     */
    public static function nfeAccessKey(mixed $subject): Predicate
    {
        return NumberRule::of('nfeAccessKey', $subject, Numbers::isNfeAccessKey(...), 'be an access key of an NF-e');
    }
}
