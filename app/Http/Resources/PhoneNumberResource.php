<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PhoneNumber */
final class PhoneNumberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'country' => $this->country?->value,
            'country_code' => $this->country_code,
            'number' => $this->number,
            'state' => $this->is_valid ? 'valid' : 'invalid',
            'raw' => $this->raw,
        ];
    }
}

