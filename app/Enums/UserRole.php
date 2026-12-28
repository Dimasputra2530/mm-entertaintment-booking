<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN  = 'super_admin';
    case ADMIN        = 'admin';
    case MANAGEMENT   = 'management';
    case CUSTOMER     = 'customer';

    public function label(): string
    {
        return match($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN       => 'Admin',
            self::MANAGEMENT  => 'Management',
            self::CUSTOMER    => 'Pelanggan',
        };
    }

    public function isStaff(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN, self::MANAGEMENT]);
    }

    public function canManageUsers(): bool
    {
        return $this === self::SUPER_ADMIN;
    }

    public function canManagePricing(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN]);
    }

    public function canManageRooms(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN]);
    }

    public function canManageBookings(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN]);
    }

    public function canManageReviews(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN]);
    }

    public function canViewReports(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN, self::MANAGEMENT]);
    }

    public function canAccessAdmin(): bool
    {
        return $this->isStaff();
    }
}
