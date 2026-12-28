<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING_PAYMENT = 'Menunggu Pembayaran';
    case CONFIRMED       = 'Dikonfirmasi';
    case COMPLETED       = 'Selesai';
    case CANCELLED       = 'Dibatalkan';
    case EXPIRED         = 'Kedaluwarsa';

    public function label(): string
    {
        return $this->value;
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING_PAYMENT => 'bg-amber-100 text-amber-700',
            self::CONFIRMED       => 'bg-blue-100 text-blue-700',
            self::COMPLETED       => 'bg-green-100 text-green-700',
            self::CANCELLED       => 'bg-red-100 text-red-700',
            self::EXPIRED         => 'bg-slate-100 text-slate-500',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [self::PENDING_PAYMENT, self::CONFIRMED]);
    }

    public function holdsSlot(): bool
    {
        return in_array($this, [self::PENDING_PAYMENT, self::CONFIRMED]);
    }
}

