<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_admin_page_renders_matching_header_title_breadcrumb_and_action_buttons(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::ADMIN,
        ]);

        $pages = [
            ['/admin/dashboard', 'Dashboard Ringkasan', 'Overview', null],
            ['/admin/bookings', 'Data Reservasi', 'Data Reservasi', 'Tambah Reservasi'],
            ['/admin/schedule', 'Jadwal & Blokir Slot', 'Jadwal & Blokir Slot', 'Tambah Blokir'],
            ['/admin/rooms', 'Kelola Ruangan', 'Kelola Ruangan', 'Tambah Ruangan'],
            ['/admin/customers', 'Data Pelanggan', 'Data Pelanggan', 'Ekspor CSV'],
            ['/admin/packages', 'Harga & Paket', 'Harga & Paket', 'Tambah Paket'],
            ['/admin/reports', 'Rekap & Laporan', 'Rekap & Laporan', null],
            ['/admin/reviews', 'Ulasan Pelanggan', 'Ulasan Pelanggan', null],
            ['/admin/settings', 'Pengaturan Sistem', 'Pengaturan Sistem', null],
            ['/admin/content', 'Manajemen Konten', 'Manajemen Konten', null],
        ];

        foreach ($pages as [$url, $expectedTitle, $expectedBreadcrumb, $expectedActionButton]) {
            $response = $this->actingAs($admin)->get($url);

            $response->assertStatus(200);
            $html = $response->getContent();

            $this->assertMatchesRegularExpression(
                '/<h1[^>]*id="pageTitle"[^>]*>\s*' . preg_quote(e($expectedTitle), '/') . '\s*<\/h1>/u',
                $html,
                "Expected pageTitle '{$expectedTitle}' on {$url}"
            );

            $this->assertMatchesRegularExpression(
                '/<span[^>]*id="pageBreadcrumb"[^>]*>\s*' . preg_quote(e($expectedBreadcrumb), '/') . '\s*<\/span>/u',
                $html,
                "Expected pageBreadcrumb '{$expectedBreadcrumb}' on {$url}"
            );

            $response->assertDontSee('<h2', false);

            if ($expectedActionButton !== null) {
                $response->assertSee($expectedActionButton);
            }

            if ($url !== '/admin/dashboard') {
                $response->assertDontSee('Dashboard Ringkasan');
            }

            $response->assertSee('Booking Baru');
            $response->assertSee('wire:id');
            $response->assertSee('fa-bell', false);
        }
    }
}
