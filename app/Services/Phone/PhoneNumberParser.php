<?php

declare(strict_types=1);

namespace App\Services\Phone;

use App\Contracts\PhoneNumberValidatorContract;
use App\DataTransferObjects\PhoneNumberData;
use App\Enums\Country;

final class PhoneNumberParser
{
    public function __construct(
        private readonly PhoneNumberValidatorContract $validator,
    ) {}

    public function parse(?string $rawPhone): PhoneNumberData
    {
        $raw = trim((string) $rawPhone);

        if (preg_match('/^\((\d{1,4})\)\s*(.+)$/', $raw, $matches) !== 1) {
            return new PhoneNumberData($raw, null, null, null, false);
        }

        [$_, $dial, $subscriber] = $matches;
        $number = preg_replace('/\D+/', '', $subscriber) ?: null;

        $country = Country::tryFromDialCode($dial);

        if ($country === null) {
            return new PhoneNumberData($raw, null, '+' . $dial, $number, false);
        }

        return new PhoneNumberData(
            raw: $raw,
            country: $country,
            countryCode: $country->dialCode(),
            number: $number,
            isValid: $this->validator->isValid($raw, $country),
        );
    }
}

