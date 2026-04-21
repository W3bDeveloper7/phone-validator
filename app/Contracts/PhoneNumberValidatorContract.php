<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Enums\Country;

interface PhoneNumberValidatorContract
{
    public function isValid(string $rawPhone, Country $country): bool;
}
