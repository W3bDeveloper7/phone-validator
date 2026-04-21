<?php

declare(strict_types=1);

namespace App\Services\Phone;

use App\Contracts\PhoneNumberValidatorContract;
use App\Enums\Country;

final class RegexPhoneNumberValidator implements PhoneNumberValidatorContract
{
    public function isValid(string $rawPhone, Country $country): bool
    {
        return preg_match($country->regex(), trim($rawPhone)) === 1;
    }
}

