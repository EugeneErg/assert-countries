<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Tests;

use EugeneErg\Assert\Assert;
use EugeneErg\Assert\ValidationException;
use EugeneErg\Assert\Violation;
use EugeneErg\AssertCountries\Attributes\Russia\Inn;
use EugeneErg\AssertCountries\Attributes\Russia\Ogrn;
use EugeneErg\AssertCountries\Attributes\Russia\Snils;
use EugeneErg\AssertCountries\Digits;
use EugeneErg\AssertCountries\NumberRule;
use EugeneErg\AssertCountries\Russia;
use EugeneErg\AssertCountries\Russia\Holder;
use EugeneErg\AssertCountries\Russia\Numbers;
use EugeneErg\AssertCountries\Subject;
use EugeneErg\AssertCountries\Tests\Fixtures\Contractor;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(Russia::class)]
#[CoversClass(Numbers::class)]
#[CoversClass(Subject::class)]
#[CoversClass(Inn::class)]
#[CoversClass(Ogrn::class)]
#[CoversClass(Snils::class)]
#[UsesClass(Digits::class)]
#[UsesClass(NumberRule::class)]
final class RussiaTest extends TestCase
{
    #[DataProvider('provideInnCases')]
    public function testInn(string $inn, bool $organization, bool $person): void
    {
        self::assertSame($organization, Russia::inn(Assert::value(), Holder::Organization)->validate($inn));
        self::assertSame($person, Russia::inn(Assert::value(), Holder::Person)->validate($inn));
        self::assertSame($organization || $person, Russia::inn(Assert::value())->validate($inn));
    }

    /**
     * @return iterable<string, array{string, bool, bool}>
     */
    public static function provideInnCases(): iterable
    {
        yield 'an organization' => ['7707083893', true, false];

        yield 'another' => ['7736050003', true, false];

        yield 'an organization, the rest is 10' => ['7707000030', true, false];

        yield 'a person' => ['500100732259', false, true];

        yield 'an organization, the check digit wrong' => ['7707083894', false, false];

        yield 'an organization, two digits swapped' => ['7770083893', false, false];

        yield 'a person, the first check digit wrong' => ['500100732266', false, false];

        yield 'a person, the second check digit wrong' => ['500100732258', false, false];

        yield 'of 11 digits' => ['77070838930', false, false];

        yield 'zeros' => ['0000000000', false, false];

        yield 'a letter' => ['770708389O', false, false];

        yield 'a line after' => ["7707083893\n", false, false];

        yield 'more before' => ['x7707083893', false, false];
    }

    #[DataProvider('provideSnilsCases')]
    public function testSnils(string $snils, bool $valid): void
    {
        self::assertSame($valid, Russia::snils(Assert::value())->validate($snils));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function provideSnilsCases(): iterable
    {
        yield 'written' => ['112-233-445 95', true];

        yield 'in a row' => ['11223344595', true];

        yield 'the sum is 100, the check 00' => ['001-326-679 00', true];

        yield 'the sum is 101, the check 00' => ['001-508-816 00', true];

        yield 'the check wrong' => ['112-233-445 96', false];

        yield 'the first with a check' => ['001-001-999 65', true];

        yield 'the first with a check, wrong' => ['001-001-999 00', false];

        yield 'the last with none' => ['001-001-998 00', true];

        yield 'the first of all' => ['000-000-001 00', true];

        yield 'zeros' => ['000-000-000 00', false];

        yield 'hyphens in part' => ['112-233445 95', false];

        yield 'short' => ['1122334459', false];

        yield 'a line after' => ["11223344595\n", false];

        yield 'more before' => ['x11223344595', false];

        yield 'a digit more' => ['112233445095', false];

        yield 'a digit after' => ['112-233-445 950', false];
    }

    #[DataProvider('provideOgrnCases')]
    public function testOgrn(string $ogrn, bool $organization, bool $trader): void
    {
        self::assertSame($organization, Russia::ogrn(Assert::value(), Holder::Organization)->validate($ogrn));
        self::assertSame($trader, Russia::ogrn(Assert::value(), Holder::Person)->validate($ogrn));
        self::assertSame($organization || $trader, Russia::ogrn(Assert::value())->validate($ogrn));
    }

    /**
     * @return iterable<string, array{string, bool, bool}>
     */
    public static function provideOgrnCases(): iterable
    {
        yield 'an organization' => ['1027700132195', true, false];

        yield 'another' => ['1037727038315', true, false];

        yield 'a sole trader' => ['304500116000157', false, true];

        yield 'an organization, the rest is 9' => ['1027700000019', true, false];

        yield 'an organization, the rest is 10' => ['1027700000020', true, false];

        yield 'a sole trader, the rest is 12' => ['304500110000052', false, true];

        yield 'an organization, the check digit wrong' => ['1027700132196', false, false];

        yield 'a sole trader, the check digit wrong' => ['304500116000158', false, false];

        // the check digit is right, but it is the number of another record
        yield 'a change in the register' => ['2027700132194', false, false];

        yield 'an organization by the other first digit' => ['5027700132191', true, false];

        yield 'a letter' => ['102770013219x', false, false];

        yield 'nothing' => ['', false, false];

        yield 'of 14 digits' => ['10277001321950', false, false];

        yield 'a line after' => ["1027700132195\n", false, false];

        yield 'more before' => ['x1027700132195', false, false];
    }

    public function testMessages(): void
    {
        self::assertSame(
            [
                'n must be an INN',
                'n must be an INN of a person',
                'n must be an INN of an organization',
                'n must be a SNILS',
                'n must be an OGRN',
                'n must be an OGRN of a sole trader',
                'n must be an OGRN of an organization',
            ],
            self::messages(Assert::all(
                Russia::inn(Assert::ref('n')),
                Russia::inn(Assert::ref('n'), Holder::Person),
                Russia::inn(Assert::ref('n'), Holder::Organization),
                Russia::snils(Assert::ref('n')),
                Russia::ogrn(Assert::ref('n')),
                Russia::ogrn(Assert::ref('n'), Holder::Person),
                Russia::ogrn(Assert::ref('n'), Holder::Organization),
            )->violations(['n' => '1'])),
        );
        self::assertSame(['value must be of type string, int given'], self::messages(Russia::inn(Assert::value())->violations(7707083893)));
        self::assertSame(['inn', ['holder' => 'Person']], [Russia::inn(1, Holder::Person)->code, Russia::inn(1, Holder::Person)->options]);
        self::assertSame(['ogrn', ['holder' => null]], [Russia::ogrn(1)->code, Russia::ogrn(1)->options]);
        self::assertSame(['inn', 'snils', 'ogrn'], [Russia::inn(1)->code, Russia::snils(1)->code, Russia::ogrn(1)->code]);
        self::assertSame([null, 'Organization'], [Russia::inn(1)->options['holder'] ?? null, Russia::ogrn(1, Holder::Organization)->options['holder'] ?? null]);
    }

    /**
     * @throws ValidationException
     */
    public function testAttributes(): void
    {
        $data = ['inn' => '7707083893', 'ogrn' => '1027700132195', 'director' => '500100732259', 'snils' => '112-233-445 95', 'trader' => '304500116000157'];

        self::assertEquals(new Contractor(...$data), Assert::hydrate(Contractor::class, $data));
        self::assertSame(
            ['inn must be an INN', 'ogrn must be an OGRN', 'director must be an INN of a person', 'snils must be a SNILS', 'trader must be an OGRN of a sole trader'],
            self::messages(Assert::attributes(Contractor::class)->violations(['inn' => '1', 'ogrn' => '1', 'director' => '7707083893', 'snils' => '1', 'trader' => '1027700132195'])),
        );
    }

    /**
     * @param list<Violation> $violations
     *
     * @return list<string>
     */
    private static function messages(array $violations): array
    {
        return array_map(static fn(Violation $violation): string => $violation->message, $violations);
    }
}
