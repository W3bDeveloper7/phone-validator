<?php

declare(strict_types=1);

use App\Http\Controllers\Api\PhoneNumberController;
use Illuminate\Support\Facades\Route;

Route::get('/phone-numbers', [PhoneNumberController::class, 'index'])
    ->name('api.phone-numbers.index');

