<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\PhoneNumberValidatorContract;
use App\Services\Phone\RegexPhoneNumberValidator;
use Illuminate\Support\ServiceProvider;

final class DomainServiceProvider extends ServiceProvider
{
    public array $bindings = [
        PhoneNumberValidatorContract::class => RegexPhoneNumberValidator::class,
    ];
}

