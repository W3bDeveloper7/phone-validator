<?php

declare(strict_types=1);

namespace App\DataTransferObjects;

use App\Enums\Country;

final readonly class PhoneNumberData
{
    public function __construct(
        public string $raw,
        public ?Country $country,
        public ?string $countryCode,
        public ?string $number,
        public bool $isValid,
    ) {}

    public function toArray(): array
    {
        return [
            'raw' => $this->raw,
            'country' => $this->country?->value,
            'country_code' => $this->countryCode,
            'number' => $this->number,
            'is_valid' => $this->isValid,
        ];
    }
}
