<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\PhoneNumber;
use App\Services\Phone\PhoneNumberParser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class PhoneNumberSeeder extends Seeder
{
    public function __construct(private readonly PhoneNumberParser $parser) {}

    public function run(): void
    {
        $rows = DB::connection('axon_sample')
            ->table('customer')
            ->select(['id', 'name', 'phone'])
            ->orderBy('id')
            ->get();

        PhoneNumber::query()->delete();

        $now = now();

        $payload = $rows->map(function ($row) use ($now): array {
            $parsed = $this->parser->parse($row->phone);

            return [
                'name' => $row->name,
                'raw' => $parsed->raw,
                'country' => $parsed->country?->value,
                'country_code' => $parsed->countryCode,
                'number' => $parsed->number,
                'is_valid' => $parsed->isValid,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->all();

        if ($payload !== []) {
            PhoneNumber::query()->insert($payload);
        }
    }
}

