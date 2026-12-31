<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests;

use EugeneErg\Assert\Assert;
use EugeneErg\Assert\ValidationException;
use EugeneErg\AssertCountries\Attributes\VatNumber;
use EugeneErg\AssertCountries\Countries;
use EugeneErg\AssertCountries\Digits;
use EugeneErg\AssertCountries\Tests\Fixtures\Buyer;
use EugeneErg\AssertCountries\Tests\Fixtures\VatNumbers;
use EugeneErg\AssertCountries\Vat\Numbers;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesNamespace;
use PHPUnit\Framework\TestCase;

/**
 * The numbers were compared with python-stdnum on 560 000 of them.
 *
 * @internal
 */
#[CoversClass(Countries::class)]
#[CoversClass(Digits::class)]
#[CoversClass(Numbers::class)]
#[CoversClass(VatNumber::class)]
#[UsesNamespace('EugeneErg\AssertCountries')]
final class VatTest extends TestCase
{
    /**
     * @param list<string> $right
     * @param list<string> $wrong
     */
    #[DataProvider('provideNumbersCases')]
    public function testNumbers(string $prefix, array $right, array $wrong): void
    {
        $country = $prefix === 'EL' ? 'GR' : $prefix;
        $any = Countries::vatNumber(Assert::value());
        $one = Countries::vatNumber(Assert::value(), $country);

        self::assertSame([], self::failed($any->validate(...), array_map(static fn(string $number): string => $prefix . $number, $right)));
        self::assertSame([], self::failed($one->validate(...), [...$right, ...array_map(static fn(string $number): string => $prefix . $number, $right)]));
        self::assertSame($wrong, self::failed($one->validate(...), $wrong));

        foreach ($right as $number) {
            self::assertFalse($any->validate($number), $number);
            self::assertFalse($any->validate("{$prefix}{$number}\n"), $number);
            self::assertFalse($any->validate("{$prefix}x{$number}"), $number);
            self::assertFalse($one->validate("{$prefix}{$prefix}{$number}"), $number);
        }

        self::assertFalse($one->validate(''));
        self::assertFalse($one->validate($prefix));
        self::assertFalse($one->validate('0'));

        foreach ([8, 9, 10, 11, 12] as $length) {
            self::assertFalse($one->validate(str_repeat('0', $length)), "{$length} zeros");
        }
    }

    /**
     * @return iterable<string, array{string, list<string>, list<string>}>
     */
    public static function provideNumbersCases(): iterable
    {
        foreach (VatNumbers::all() as $prefix => [$right, $wrong]) {
            yield $prefix => [$prefix, $right, $wrong];
        }
    }

    #[DataProvider('provideFormsCases')]
    public function testForms(string $number, ?string $country, bool $valid): void
    {
        self::assertSame($valid, Countries::vatNumber(Assert::value(), $country)->validate($number));
    }

    /**
     * @return iterable<string, array{string, ?string, bool}>
     */
    public static function provideFormsCases(): iterable
    {
        yield 'with spaces' => ['DE 111 111 125', null, true];

        yield 'with dots' => ['BE0776.091.951', null, true];

        yield 'with hyphens' => ['111-111-125', 'DE', true];

        yield 'two spaces' => ['DE  111111125', null, false];

        yield 'a space before' => [' DE111111125', null, false];

        yield 'a space after' => ['DE111111125 ', null, false];

        yield 'small letters' => ['de111111125', null, false];

        yield 'another sign' => ['DE/111111125', null, false];

        yield 'of another country' => ['DE111111125', 'AT', false];

        yield 'Greece by its code of ISO' => ['GR094259216', 'GR', false];

        yield 'Greece by its prefix' => ['EL094259216', 'GR', true];

        yield 'no country of the Union' => ['US111111125', null, false];

        yield 'of a country outside of the Union' => ['12-3456789', 'US', true];

        yield 'of a country outside of the Union, a line after' => ["12-3456789\n", 'US', false];

        yield 'the United Kingdom' => ['434031494', 'GB', true];

        yield 'a key of the letters of the prefix' => ['FR356000000', 'FR', false];
    }

    #[DataProvider('provideEdgesCases')]
    public function testEdges(string $number, bool $valid): void
    {
        self::assertSame($valid, Countries::vatNumber(Assert::value())->validate($number));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function provideEdgesCases(): iterable
    {
        yield 'France, no SIREN' => ['FR05123456780', false];

        yield 'the Czech Republic, a woman, January' => ['CZ8051291237', true];

        yield 'Bulgaria, a digit more' => ['BG35623012310', false];

        yield 'Ireland, the last letter I' => ['IE3628739AI', true];

        yield 'Ireland, the last letter J' => ['IE3628739JJ', false];

        yield 'Italy, province 100' => ['IT12345671007', true];

        yield 'Italy, province 001' => ['IT12345670017', true];

        yield 'Italy, province 120' => ['IT12345671205', true];

        yield 'Italy, province 121' => ['IT12345671213', true];

        yield 'Italy, province 888' => ['IT12345678887', true];

        yield 'Italy, province 999' => ['IT12345679992', true];

        yield 'Italy, province 000' => ['IT12345670009', false];

        yield 'Italy, province 101' => ['IT12345671015', false];

        yield 'Italy, no taxpayer' => ['IT00000000018', false];

        yield 'Sweden, 94' => ['SE556188840494', true];

        yield 'Sweden, 00' => ['SE556188840400', false];

        yield 'Sweden, 95' => ['SE556188840495', false];

        yield 'Denmark, a zero first' => ['DK01234501', false];

        yield 'Malta, a zero first' => ['MT01234005', false];

        yield 'Germany, a zero first' => ['DE012345679', false];

        yield 'Estonia, not from 10' => ['EE110207418', false];

        yield 'Slovakia, the third is 5' => ['SK4050000009', false];

        yield 'Slovakia, a zero first' => ['SK0130000002', false];

        yield 'Slovenia, a zero first' => ['SI01234579', false];

        yield 'Slovenia, a rest of 0' => ['SI12345831', false];

        yield 'Slovenia, a rest of 1' => ['SI12345750', true];

        yield 'the Netherlands, 00 last' => ['NL010000446B00', false];

        yield 'Northern Ireland, the government' => ['XIGD499', true];

        yield 'Northern Ireland, the government, more' => ['XIGD500', false];

        yield 'Northern Ireland, the health service' => ['XIHA500', true];

        yield 'Northern Ireland, the health service, less' => ['XIHA499', false];

        yield 'Northern Ireland, a branch' => ['XI434031494001', true];

        yield 'Northern Ireland, of ten digits' => ['XI4340314940', false];

        yield 'Latvia, from 32' => ['LV32000012345', true];

        yield 'Latvia, from 31' => ['LV31130012345', false];

        yield 'Latvia, a day' => ['LV28020012345', true];

        yield 'Latvia, no such day' => ['LV30020012345', false];

        yield 'Latvia, no such century' => ['LV29020031234', false];

        yield 'Belgium, the check is 97' => ['BE0000009797', true];

        yield 'Belgium, 00 in its place' => ['BE0000009700', false];

        yield 'Belgium, from 2' => ['BE2123456791', false];

        yield 'France, Monaco' => ['FR34000123456', true];

        yield 'the Czech Republic, a man' => ['CZ8002291231', true];

        yield 'the Czech Republic, a woman' => ['CZ8052291236', true];

        yield 'the Czech Republic, more in a day' => ['CZ8022291233', true];

        yield 'the Czech Republic, a woman, more in a day' => ['CZ8072291238', true];

        yield 'the Czech Republic, no such day' => ['CZ8002301230', false];

        yield 'the Czech Republic, no such month' => ['CZ8013291231', false];

        yield 'the Czech Republic, a wrong check' => ['CZ8002291232', false];

        yield 'the Czech Republic, 1953' => ['CZ530228123', true];

        yield 'the Czech Republic, 1954 with 9 digits' => ['CZ540229123', false];

        yield 'the Czech Republic, 1920' => ['CZ205229123', true];

        yield 'the Czech Republic, from 9' => ['CZ91234565', false];

        yield 'the Czech Republic, a rest of 0' => ['CZ12345831', true];

        yield 'the Czech Republic, a rest of 1' => ['CZ12345750', true];

        yield 'Bulgaria, a citizen, month 02' => ['BG8002290006', true];

        yield 'Bulgaria, a citizen, month 22' => ['BG8022290000', true];

        yield 'Bulgaria, a citizen, month 42' => ['BG8042290010', true];

        yield 'Bulgaria, a citizen, month 13' => ['BG8013290008', false];

        yield 'Bulgaria, a citizen, month 33' => ['BG8033290002', false];

        yield 'Bulgaria, no such day' => ['BG8002300001', false];

        yield 'Bulgaria, a citizen, month 01' => ['BG8001150000', true];

        yield 'Bulgaria, a citizen, month 12' => ['BG8012150001', true];

        yield 'Bulgaria, a citizen, month 21' => ['BG8021150004', true];

        yield 'Bulgaria, a citizen, month 32' => ['BG8032150006', true];

        yield 'Bulgaria, a citizen, month 41' => ['BG8041150009', true];

        yield 'Bulgaria, a citizen, month 52' => ['BG8052150000', true];

        yield 'the Czech Republic, month 21' => ['CZ8021150016', true];

        yield 'the Czech Republic, month 32' => ['CZ8032150016', true];

        yield 'the Czech Republic, month 51' => ['CZ8051150019', true];

        yield 'the Czech Republic, month 62' => ['CZ8062150019', true];

        yield 'the Czech Republic, month 71' => ['CZ8071150010', true];

        yield 'the Czech Republic, month 82' => ['CZ8082150010', true];

        yield 'Bulgaria, February 29 of 2000' => ['BG0042290000', true];

        yield 'Bulgaria, February 29 of 1900' => ['BG0002290001', false];

        yield 'Bulgaria, February 29 of 1800' => ['BG0022290006', false];

        yield 'Bulgaria, a citizen, month 62' => ['BG8062290000', false];

        yield 'the Czech Republic, February 29 of 2000' => ['CZ0002290013', true];

        yield 'the Czech Republic, February 29 of 1900' => ['CZ000229123', false];

        yield 'the Czech Republic, month 42' => ['CZ8042290014', false];

        yield 'the Czech Republic, month 92' => ['CZ8092290019', false];

        yield 'Latvia, February 29 of 2000' => ['LV29020020012', true];

        yield 'Latvia, February 29 of 1904' => ['LV29020410012', true];

        yield 'Latvia, February 29 of 1905' => ['LV29020510012', false];

        yield 'Latvia, February 29 of 1900' => ['LV29020010012', false];

        yield 'Latvia, February 29 of 1800' => ['LV29020000012', false];
    }

    public function testMessages(): void
    {
        self::assertSame(
            [['n must be a VAT number with the prefix of its country', 'vatNumber'], ['n must be a VAT number of "DE"', 'vatNumber']],
            array_map(static fn($violation): array => [$violation->message, $violation->code], Assert::all(
                Countries::vatNumber(Assert::ref('n')),
                Countries::vatNumber(Assert::ref('n'), 'DE'),
            )->violations(['n' => '1'])),
        );
        self::assertSame(['country must be a country code (ISO 3166-1 alpha-2)'], array_column(
            Countries::vatNumber(Assert::ref('n'), Assert::ref('country'))->violations(['n' => '1', 'country' => 'Germany']),
            'message',
        ));
    }

    public function testNoSuchCountry(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("'EU' is no code of a country");
        Countries::vatNumber(Assert::value(), 'EU');
    }

    /**
     * @throws ValidationException
     */
    public function testAttributes(): void
    {
        $data = ['country' => 'AT', 'number' => 'U10223006', 'agent' => 'DE111111125'];

        self::assertEquals(new Buyer(...$data), Assert::hydrate(Buyer::class, $data));
        self::assertSame(
            ['number must be a VAT number of country', 'agent must be a VAT number with the prefix of its country'],
            array_column(Assert::attributes(Buyer::class)->violations(['country' => 'DE', 'number' => 'U10223006', 'agent' => '111111125']), 'message'),
        );
    }

    /**
     * @param callable(string): bool $passes
     * @param list<string>           $numbers
     *
     * @return list<string>
     */
    private static function failed(callable $passes, array $numbers): array
    {
        return array_values(array_filter($numbers, static fn(string $number): bool => !$passes($number)));
    }
}
