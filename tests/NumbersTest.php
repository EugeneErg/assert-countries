<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests;

use EugeneErg\Assert\Assert;
use EugeneErg\Assert\Rules\Predicate;
use EugeneErg\Assert\ValidationException;
use EugeneErg\Assert\Violation;
use EugeneErg\AssertCountries\Attributes;
use EugeneErg\AssertCountries\Brazil;
use EugeneErg\AssertCountries\Digits;
use EugeneErg\AssertCountries\Finland;
use EugeneErg\AssertCountries\Netherlands;
use EugeneErg\AssertCountries\NumberRule;
use EugeneErg\AssertCountries\Poland;
use EugeneErg\AssertCountries\Portugal;
use EugeneErg\AssertCountries\Spain;
use EugeneErg\AssertCountries\Subject;
use EugeneErg\AssertCountries\Tests\Fixtures\Numbers;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * The numbers of the countries but Russia. The right ones are examples of those who give the numbers where there are
 * any; the arithmetic was compared with python-stdnum on 688 000 numbers.
 *
 * @internal
 */
#[CoversClass(Attributes\Brazil\Cnh::class)]
#[CoversClass(Attributes\Brazil\Cnpj::class)]
#[CoversClass(Attributes\Brazil\Cpf::class)]
#[CoversClass(Attributes\Brazil\NfeAccessKey::class)]
#[CoversClass(Attributes\Brazil\Pis::class)]
#[CoversClass(Attributes\Finland\Hetu::class)]
#[CoversClass(Attributes\Netherlands\Bsn::class)]
#[CoversClass(Attributes\Poland\IdCard::class)]
#[CoversClass(Attributes\Poland\Nip::class)]
#[CoversClass(Attributes\Poland\Pesel::class)]
#[CoversClass(Attributes\Portugal\Nif::class)]
#[CoversClass(Attributes\Spain\Nif::class)]
#[CoversClass(Brazil::class)]
#[CoversClass(Brazil\Numbers::class)]
#[CoversClass(Digits::class)]
#[CoversClass(Finland::class)]
#[CoversClass(Finland\Numbers::class)]
#[CoversClass(Netherlands::class)]
#[CoversClass(Netherlands\Numbers::class)]
#[CoversClass(NumberRule::class)]
#[CoversClass(Poland::class)]
#[CoversClass(Poland\Numbers::class)]
#[CoversClass(Portugal::class)]
#[CoversClass(Portugal\Numbers::class)]
#[CoversClass(Spain::class)]
#[CoversClass(Spain\Numbers::class)]
#[UsesClass(Subject::class)]
final class NumbersTest extends TestCase
{
    /**
     * @param list<string> $right
     * @param list<string> $wrong
     */
    #[DataProvider('provideNumbersCases')]
    public function testNumbers(Predicate $rule, array $right, array $wrong): void
    {
        self::assertSame($right, array_values(array_filter($right, $rule->validate(...))));
        self::assertSame([], array_values(array_filter($wrong, $rule->validate(...))));

        foreach ($right as $number) {
            self::assertFalse($rule->validate("{$number}\n"));
            self::assertFalse($rule->validate("x{$number}"));
            self::assertFalse($rule->validate("{$number}0"));
            self::assertFalse($rule->validate(substr($number, 1)));
            self::assertFalse($rule->validate("0{$number}"));
        }
    }

    /**
     * @return iterable<string, array{Predicate, list<string>, list<string>}>
     */
    public static function provideNumbersCases(): iterable
    {
        $value = Assert::value();

        yield 'CPF' => [
            Brazil::cpf($value),
            ['111.444.777-35', '11144477735', '52998224725', '11144470307', '11144475600', '11144476500'],
            ['111.444.777-36', '11144477744', '11144477751', '111.444.77735', '111444777-35', '11111111111', '00000000000', ''],
        ];

        yield 'CNPJ' => [
            Brazil::cnpj($value),
            ['11.222.333/0001-81', '11222333000181', '00.000.000/0001-91', '12.ABC.345/01DE-35', '12ABC34501DE35'],
            ['11.222.333/0001-82', '11222333000157', '12.abc.345/01de-35', '12ABC34501DE3A', '11.222.333/000181', '11222333/0001-81', '00000000000000'],
        ];

        yield 'PIS' => [
            Brazil::pis($value),
            ['120.64521.80-3', '12064521803', '12064521820', '12064521870'],
            ['120.64521.80-1', '12064521821', '12064521871', '120.64521.803', '12064521-803', '00000000000'],
        ];

        yield 'CNH' => [
            Brazil::cnh($value),
            ['12780035530', '24475771099', '33036148104', '92947822209', '58059171800', '73662585100', '89430185203', '54187955200', '54187955208'],
            ['12780035531', '12780035520', '24475771098', '92947822200', '92947822219', '58059171809', '73662585109', '89430185205', '54187955207', '12780035550', '00000000000', '11111111111'],
        ];

        yield 'an access key of an NF-e' => [
            Brazil::nfeAccessKey($value),
            ['35261212ABC34501DE55001000000123112345678903', '35261211222333000155001000000123112345678909'],
            [
                '35261212ABC34501DE55001000000123112345678904',
                // the checks of these are right: months 00 and 13, and a letter out of the CNPJ
                self::withCheck('3526001122233300015500100000012311234567890'),
                self::withCheck('3526131122233300015500100000012311234567890'),
                self::withCheck('3526121122233300015500100000012311234567A90'),
            ],
        ];

        yield 'HETU' => [
            Finland::hetu($value),
            ['131052-308T', '010203+0023', '010203-0023', '010203Y0023', '010203U0023', '010203A0023', '010203F0023', '290200A002C', '020202V904K', '290204-002D', '290296A0025'],
            [
                '131052-308U', '131052-308t', '131052G308T', '131052T308T', '131052Z308T', '131052308T',
                // no such day in 1900 and in 1800, no such month, the number 001
                '290200-002C', '290200+002C', '011301A0022', '010203A0012',
                // the control characters of these are right, but there is no such February 29
                '290201-002M', '290201A002M', '290219A0029', '290202-002W',
            ],
        ];

        yield 'BSN' => [Netherlands::bsn($value), ['111222333', '123456782'], ['111222334', '000000000', '11122233A', '111.222.333']];

        yield 'PESEL' => [
            Poland::pesel($value),
            ['44051401359', '02070803628', '10051401453', '04012512342', '04122512346', '04212512348', '04322512342', '04412512344', '04522512348', '04612512340', '04722512344', '04812512346', '04922512340', '00222912349', '04022912341', '96222912342'],
            // the checks of the rest are right: months 00, 13, 20 and 33, February 29 of years that have none
            [
                '44051401358',
                ...array_map(self::pesel(...), ['0400251234', '0413251234', '0420251234', '0433251234', '0002291234', '0082291234', '0042291234', '0062291234', '0102291234', '1922291234', '2102291234', '0122291234']),
            ],
        ];

        yield 'NIP' => [
            Poland::nip($value),
            ['5261040828', '526-10-40-828', '526-104-08-28', '2234567895'],
            ['5261040829', '526-1040828', '52-610-40-828', '0000000000', '1234567890'],
        ];

        yield 'a Polish identity card' => [
            Poland::idCard($value),
            ['ABS123456', 'ABS 123456', 'ZZC108201', 'ABZ823456'],
            ['ABS223456', 'BAS123456', 'ABT123456', 'abs123456', 'AB1123456', 'ABS  123456', 'ABS-123456'],
        ];

        yield 'NIF of Portugal' => [
            Portugal::nif($value),
            ['501964843', '501964860', '501964800', '123456789', '100000010', '100000045', '299999998', '100000053'],
            ['501964842', '000000000', '012345678', '501964861', '501964801', '50196484A', '501 964 843'],
        ];

        yield 'NIF of Spain' => [
            Spain::nif($value),
            [
                '12345678Z', '00000000T', 'X1234567L', 'K0000100P', 'L0000100P', 'M0000100P', 'X0000100P', 'Y0000100E', 'Z0000100J',
                'A58818501', 'A00000000', 'B28309409', 'E28309409', 'H28309409', 'N1081152I', 'P2830940I', 'Q2830940I', 'R2830940I', 'S2830940I', 'W2830940I',
                'C28309409', 'C2830940I', 'D2830940I', 'F2830940I', 'G2830940I', 'J2830940I', 'U2830940I', 'V28309409',
            ],
            [
                '12345678A', '12345678z', '123456782', 'Y1234567L', 'Z1234567L', 'K0000100E', '1234567Z',
                'A58818502', 'A5881850A', 'B2830940I', 'E2830940I', 'H2830940I', 'N28309409', 'P28309409', 'Q28309409', 'R28309409', 'S28309409', 'W28309409',
                'C28309408', 'C2830940H', 'I28309409', 'O28309409', 'T28309409', 'Ñ2830940I',
            ],
        ];
    }

    public function testMessages(): void
    {
        $rules = [
            [Brazil::cpf(...), 'cpf', 'be a CPF'],
            [Brazil::cnpj(...), 'cnpj', 'be a CNPJ'],
            [Brazil::cnh(...), 'cnh', 'be a CNH'],
            [Brazil::pis(...), 'pis', 'be a PIS'],
            [Brazil::nfeAccessKey(...), 'nfeAccessKey', 'be an access key of an NF-e'],
            [Finland::hetu(...), 'hetu', 'be a Finnish personal identity code'],
            [Netherlands::bsn(...), 'bsn', 'be a BSN'],
            [Poland::pesel(...), 'pesel', 'be a PESEL'],
            [Poland::nip(...), 'nip', 'be a NIP'],
            [Poland::idCard(...), 'polishIdCard', 'be a number of a Polish identity card'],
            [Portugal::nif(...), 'nif', 'be a Portuguese NIF'],
            [Spain::nif(...), 'nif', 'be a Spanish NIF'],
        ];

        foreach ($rules as [$make, $code, $expectation]) {
            $rule = $make(Assert::ref('n'));
            self::assertSame([["n must {$expectation}", $code]], array_map(
                static fn(Violation $violation): array => [$violation->message, $violation->code],
                $rule->violations(['n' => '1']),
            ));
            self::assertSame(['n must be of type string, int given'], array_column($rule->violations(['n' => 1]), 'message'));
        }

        self::assertSame([['country' => 'ES'], ['country' => 'PT'], []], [Spain::nif(1)->options, Portugal::nif(1)->options, Poland::nip(1)->options]);
    }

    /**
     * @throws ValidationException
     */
    public function testAttributes(): void
    {
        $data = [
            'cnh' => '12780035530',
            'cnpj' => '12.ABC.345/01DE-35',
            'cpf' => '111.444.777-35',
            'nfeAccessKey' => '35261212ABC34501DE55001000000123112345678903',
            'pis' => '120.64521.80-3',
            'hetu' => '131052-308T',
            'bsn' => '111222333',
            'idCard' => 'ABS123456',
            'nip' => '5261040828',
            'pesel' => '44051401359',
            'portuguese' => '501964843',
            'spanish' => '12345678Z',
        ];

        self::assertEquals(new Numbers(...$data), Assert::hydrate(Numbers::class, $data));
        self::assertSame(
            ['cnh', 'cnpj', 'cpf', 'nfeAccessKey', 'pis', 'hetu', 'bsn', 'polishIdCard', 'nip', 'pesel', 'nif', 'nif'],
            array_column(Assert::attributes(Numbers::class)->violations(array_map(static fn(): string => '1', $data)), 'code'),
        );
    }

    private static function withCheck(string $characters): string
    {
        $weights = [4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $rest = Digits::sum($characters, $weights) % 11;

        return $characters . ($rest < 2 ? 0 : 11 - $rest);
    }

    private static function pesel(string $digits): string
    {
        return $digits . (10 - Digits::sum($digits, [1, 3, 7, 9, 1, 3, 7, 9, 1, 3]) % 10) % 10;
    }
}
