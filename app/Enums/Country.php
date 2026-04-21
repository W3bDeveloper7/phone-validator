<?php

declare(strict_types=1);

namespace App\Enums;

enum Country: string
{
    case CAMEROON = 'Cameroon';
    case ETHIOPIA = 'Ethiopia';
    case MOROCCO = 'Morocco';
    case MOZAMBIQUE = 'Mozambique';
    case UGANDA = 'Uganda';

    public function dialCode(): string
    {
        return match ($this) {
            self::CAMEROON   => '+237',
            self::ETHIOPIA   => '+251',
            self::MOROCCO    => '+212',
            self::MOZAMBIQUE => '+258',
            self::UGANDA     => '+256',
        };
    }

    public function regex(): string
    {
        return match ($this) {
            self::CAMEROON   => '/^\(237\) ?[2368]\d{7,8}$/',
            self::ETHIOPIA   => '/^\(251\) ?[1-59]\d{8}$/',
            self::MOROCCO    => '/^\(212\) ?[5-9]\d{8}$/',
            self::MOZAMBIQUE => '/^\(258\) ?[28]\d{7,8}$/',
            self::UGANDA     => '/^\(256\) ?\d{9}$/',
        };
    }

    public static function tryFromDialCode(string $rawDial): ?self
    {
        return match ($rawDial) {
            '237' => self::CAMEROON,
            '251' => self::ETHIOPIA,
            '212' => self::MOROCCO,
            '258' => self::MOZAMBIQUE,
            '256' => self::UGANDA,
            default => null,
        };
    }
}
