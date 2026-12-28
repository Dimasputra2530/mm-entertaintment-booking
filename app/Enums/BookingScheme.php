<?php

namespace App\Enums;

enum BookingScheme: string
{
    case PER_NIGHT      = 'per_night';
    case PER_HOUR_BLOCK = 'per_hour_block';
    case PER_EVENT      = 'per_event';

    public function label(): string
    {
        return match($this) {
            self::PER_NIGHT      => 'Per Malam',
            self::PER_HOUR_BLOCK => 'Per Jam / Blok Waktu',
            self::PER_EVENT      => 'Per Acara / Sesi',
        };
    }

    public function categoryLabel(): string
    {
        return match($this) {
            self::PER_NIGHT      => 'Guest House',
            self::PER_HOUR_BLOCK => 'Meeting Room',
            self::PER_EVENT      => 'Event Hall',
        };
    }

    public function priceSuffix(): string
    {
        return match($this) {
            self::PER_NIGHT      => '/ malam',
            self::PER_HOUR_BLOCK => '/ jam',
            self::PER_EVENT      => '/ sesi acara',
        };
    }
}


