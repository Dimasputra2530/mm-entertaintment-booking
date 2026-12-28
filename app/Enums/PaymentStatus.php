<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case UNPAID     = 'Belum Bayar';
    case PAID       = 'Lunas';
    case FAILED     = 'Gagal';
    case EXPIRED    = 'Kedaluwarsa';
    case REFUNDED   = 'Dikembalikan';

    public function label(): string
    {
        return $this->value;
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::UNPAID   => 'bg-amber-100 text-amber-700',
            self::PAID     => 'bg-green-100 text-green-700',
            self::FAILED   => 'bg-red-100 text-red-700',
            self::EXPIRED  => 'bg-slate-100 text-slate-500',
            self::REFUNDED => 'bg-purple-100 text-purple-700',
        };
    }
}

