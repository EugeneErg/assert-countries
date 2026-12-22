<?php

declare(strict_types=1);

namespace EugeneErg\AssertCountries\Russia;

/**
 * Whose number it is: they differ in length.
 */
enum Holder
{
    /** a person; for an OGRN, a sole trader (ОГРНИП) */
    case Person;

    case Organization;
}
