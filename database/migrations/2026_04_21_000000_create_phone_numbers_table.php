<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phone_numbers', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->string('raw');
            $table->string('country')->nullable()->index();
            $table->string('country_code', 8)->nullable();
            $table->string('number')->nullable();
            $table->boolean('is_valid')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_numbers');
    }
};

