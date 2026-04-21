<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\Country;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ListPhoneNumbersRequest;
use App\Http\Resources\PhoneNumberResource;
use App\Models\PhoneNumber;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class PhoneNumberController extends Controller
{
    public function index(ListPhoneNumbersRequest $request): AnonymousResourceCollection
    {
        $paginator = PhoneNumber::query()
            ->filterByCountry($request->validated('country'))
            ->filterByState($request->validated('state'))
            ->orderBy('id')
            ->paginate(perPage: $request->integer('per_page', 10))
            ->withQueryString();

        return PhoneNumberResource::collection($paginator)->additional([
            'meta' => [
                'countries' => array_map(
                    static fn (Country $c): array => [
                        'value' => $c->value,
                        'label' => $c->value,
                        'dial' => $c->dialCode(),
                    ],
                    Country::cases(),
                ),
            ],
        ]);
    }
}

