<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@mmentertainment.id'],
            [
                'name'              => 'Super Admin MM',
                'password'          => Hash::make('password123'),
                'role'              => UserRole::SUPER_ADMIN,
                'phone'             => '081234567890',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'admin@mmentertainment.id'],
            [
                'name'              => 'Admin Operasional',
                'password'          => Hash::make('password123'),
                'role'              => UserRole::ADMIN,
                'phone'             => '081234567891',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'management@mmentertainment.id'],
            [
                'name'              => 'Executive Management',
                'password'          => Hash::make('password123'),
                'role'              => UserRole::MANAGEMENT,
                'phone'             => '081234567892',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'              => 'User Biasa',
                'password'          => Hash::make('password123'),
                'role'              => UserRole::CUSTOMER,
                'phone'             => '081233445566',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
