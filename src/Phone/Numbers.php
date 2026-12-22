<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Phone;

use EugeneErg\Assert\Assert;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberType;
use libphonenumber\PhoneNumberUtil;

/**
 * Phone numbers by libphonenumber.
 *
 * @internal
 */
final class Numbers
{
    /** digits and what people put between them: the library itself finds a number inside a text, and reads letters as digits */
    private const string WRITTEN = '/^\+?[0-9(][0-9 ().\/-]*[0-9]$/D';

    public static function isValid(string $number, ?string $country, bool $mobile): bool
    {
        if (preg_match(self::WRITTEN, $number) !== 1) {
            return false;
        }

        $util = PhoneNumberUtil::getInstance();

        try {
            $parsed = $util->parse($number, $country);
        } catch (NumberParseException) {
            return false;
        }

        $valid = $country === null ? $util->isValidNumber($parsed) : $util->isValidNumberForRegion($parsed, $country);

        return $valid && (!$mobile || \in_array($util->getNumberType($parsed), [PhoneNumberType::MOBILE, PhoneNumberType::FIXED_LINE_OR_MOBILE], true));
    }

    public static function hasCountry(string $country): bool
    {
        return \in_array($country, PhoneNumberUtil::getInstance()->getSupportedRegions(), true) || Assert::countryCode($country)->validate();
    }
}
