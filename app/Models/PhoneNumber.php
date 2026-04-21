<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Country;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class PhoneNumber extends Model
{
    protected $fillable = [
        'name',
        'raw',
        'country',
        'country_code',
        'number',
        'is_valid',
    ];

    protected $casts = [
        'is_valid' => 'boolean',
        'country' => Country::class,
    ];

    public function scopeFilterByCountry(Builder $query, ?string $country): Builder
    {
        return $country ? $query->where('country', $country) : $query;
    }

    public function scopeFilterByState(Builder $query, ?string $state): Builder
    {
        return match ($state) {
            'valid' => $query->where('is_valid', true),
            'invalid' => $query->where('is_valid', false),
            default => $query,
        };
    }
}

