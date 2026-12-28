<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\BookingScheme;
use App\Enums\BookingStatus;
use App\Livewire\Admin\PackageManager;
use App\Livewire\Admin\ReviewManager;
use App\Livewire\Admin\RoomManager;
use App\Livewire\Admin\ScheduleBlocker;
use App\Livewire\User\BookingConfirm;
use App\Livewire\User\BookingForm;
use App\Livewire\User\PaymentStatus;
use App\Livewire\User\SubmitReview;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun Anda');
        $response->assertSee('Daftar Akun Baru');
        $response->assertSee('ENTERTAINMENT');
    }

    public function test_customer_registration_creates_customer_role_and_redirects_to_home(): void
    {
        Customer::create([
            'name' => 'Data Pemesan Lama',
            'email' => 'pelanggan.baru@example.com',
            'phone' => '0800000000',
        ]);

        $response = $this->post('/register', [
            'name'     => 'Pelanggan Baru',
            'email'    => 'pelanggan.baru@example.com',
            'phone'    => '081234567899',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan.baru@example.com',
            'role'  => UserRole::CUSTOMER->value,
        ]);

        $user = User::where('email', 'pelanggan.baru@example.com')->first();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->isCustomer());
        $this->assertFalse($user->canAccessAdmin());

        $customer = Customer::where('email', $user->email)->firstOrFail();
        $this->assertSame($user->id, $customer->user_id);
        $this->assertSame($user->name, $customer->name);
        $this->assertSame($user->phone, $customer->phone);

        $this->post('/logout');
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $this->get(route('customer.profile'))
            ->assertOk()
            ->assertSeeText('Pelanggan Baru')
            ->assertDontSeeText('Data Pemesan Lama');
    }

    public function test_registration_redirects_to_booking_form_when_intended(): void
    {
        $formUrl = route('booking.form', 123);

        $this->withSession(['url.intended' => $formUrl])
            ->post('/register', [
                'name'     => 'Pelanggan Booking',
                'email'    => 'booking.register@example.com',
                'phone'    => '081234567890',
                'password' => 'password123',
            ])
            ->assertRedirect($formUrl);
    }

    public function test_login_redirects_to_booking_form_when_intended(): void
    {
        $customer = User::factory()->create([
            'email'    => 'booking.login@example.com',
            'password' => bcrypt('password123'),
            'role'     => UserRole::CUSTOMER,
        ]);
        $formUrl = route('booking.form', 123);

        $this->withSession(['url.intended' => $formUrl])
            ->post('/login', [
                'email'    => $customer->email,
                'password' => 'password123',
            ])
            ->assertRedirect($formUrl);
    }

    public function test_guest_booking_routes_require_authentication(): void
    {
        $category = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Guest House Test',
            'code' => 'GH-CONFIRM',
            'capacity_max' => 2,
            'base_price' => 500000,
            'is_active' => true,
        ]);
        $formUrl = route('booking.form', $room);
        $confirmUrl = route('booking.confirm', $room);

        $this->get($formUrl)
            ->assertRedirect(route('login'))
            ->assertSessionHas('url.intended', $formUrl);

        $this->get($confirmUrl)
            ->assertRedirect(route('login'))
            ->assertSessionHas('url.intended', $confirmUrl);

        $paymentUrl = route('payment.status', 'MM-GUEST-TEST');
        $this->get($paymentUrl)
            ->assertRedirect(route('login'))
            ->assertSessionHas('url.intended', $paymentUrl);

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_authenticated_customer_can_open_booking_form(): void
    {
        $category = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Guest House Test',
            'code' => 'GH-AUTH-FORM',
            'capacity_max' => 2,
            'base_price' => 500000,
            'is_active' => true,
        ]);

        $this->actingAs(User::factory()->create(['role' => UserRole::CUSTOMER]))
            ->get(route('booking.form', $room))
            ->assertOk();
    }

    public function test_guest_payment_action_does_not_create_booking(): void
    {
        $category = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Guest House Test',
            'code' => 'GH-CONFIRM',
            'capacity_max' => 2,
            'base_price' => 500000,
            'is_active' => true,
        ]);

        session(['mmBookingComplete' => ['room_id' => $room->id]]);

        Livewire::test(BookingConfirm::class, ['room' => $room])
            ->set('agreeTerms', true)
            ->call('goToPayment')
            ->assertRedirect(route('login'));

        $this->assertSame(route('booking.form', $room), session('url.intended'));
        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_customer_login_redirects_to_home_not_admin_dashboard(): void
    {
        $customer = User::factory()->create([
            'email'    => 'pelanggan@example.com',
            'password' => bcrypt('password123'),
            'role'     => UserRole::CUSTOMER,
        ]);

        $response = $this->post('/login', [
            'email'    => 'pelanggan@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($customer);
    }

    public function test_customer_cannot_access_admin_dashboard_and_redirects_to_home(): void
    {
        $customer = User::factory()->create([
            'role' => UserRole::CUSTOMER,
        ]);

        $response = $this->actingAs($customer)->get('/admin/dashboard');

        $response->assertRedirect('/');
        $response->assertSessionHas('error');
    }

    public function test_customer_profile_lists_bookings_linked_by_email(): void
    {
        $customerUser = User::factory()->create([
            'name' => 'Nama Akun Resmi',
            'email' => 'booking.owner@example.com',
            'role' => UserRole::CUSTOMER,
        ]);
        $category = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Guest House Test',
            'code' => 'GH-TEST',
            'capacity_max' => 2,
            'base_price' => 500000,
            'is_active' => true,
        ]);
        $customer = Customer::create([
            'name' => 'Nama Customer Lama',
            'email' => $customerUser->email,
            'phone' => '0800000000',
            'user_id' => null,
        ]);
        $booking = Booking::create([
            'booking_code' => 'MM-PROFILE-TEST',
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'status' => BookingStatus::CONFIRMED,
            'total_amount' => 500000,
            'expires_at' => now()->addMinutes(15),
            'check_in_at' => now()->addDays(2)->setTime(14, 0),
            'check_out_at' => now()->addDays(3)->setTime(12, 0),
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'number_of_days' => 1,
        ]);
        Review::create([
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'rating' => 4,
            'comment' => 'Profil menampilkan ulasan saya',
            'is_published' => true,
        ]);

        $response = $this->actingAs($customerUser)->get(route('customer.profile'));

        $response->assertOk();
        $response->assertSeeText('Nama Akun Resmi');
        $response->assertDontSeeText('Nama Customer Lama');
        $response->assertSee('MM-PROFILE-TEST');
        $response->assertSee('Guest House Test');
        $response->assertSeeText('Rp 500.000');
        $response->assertSee('Profil menampilkan ulasan saya');
        $response->assertSee('Ulasan dipublikasikan');
    }

    public function test_published_room_reviews_are_shown_in_catalog_and_detail(): void
    {
        $category = RoomCategory::create([
            'name' => 'Meeting Room',
            'slug' => 'meeting-room',
            'scheme' => BookingScheme::PER_HOUR_BLOCK,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Meeting Room Ulasan',
            'code' => 'MR-REVIEW',
            'capacity_max' => 20,
            'base_price' => 500000,
            'is_active' => true,
        ]);
        $customer = Customer::create([
            'name' => 'Pelanggan Ulasan',
            'email' => 'reviewer@example.com',
        ]);
        $booking = Booking::create([
            'booking_code' => 'MM-ROOM-REVIEW',
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'status' => BookingStatus::CONFIRMED,
            'total_amount' => 500000,
            'expires_at' => now()->addMinutes(15),
        ]);
        Review::create([
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'rating' => 5,
            'comment' => 'Meeting room nyaman dan bersih',
            'is_published' => true,
        ]);

        $this->get('/booking?category=meeting-room')
            ->assertOk()
            ->assertSee('Meeting Room Ulasan')
            ->assertSee('5.0')
            ->assertSee('1 ulasan');

        $this->get(route('room.detail', $room))
            ->assertOk()
            ->assertSee('Ulasan Pelanggan')
            ->assertSee('Meeting room nyaman dan bersih');
    }

    public function test_review_rating_selection_updates_the_star_state(): void
    {
        Livewire::test(SubmitReview::class)
            ->set('showModal', true)
            ->assertDontSeeHtml('disabled="false"')
            ->call('setRating', 4)
            ->assertSet('rating', 4)
            ->assertSee('4 / 5')
            ->call('setRating', 6)
            ->assertSet('rating', 4);
    }

    public function test_review_modal_opens_when_it_receives_the_open_event(): void
    {
        Livewire::test(SubmitReview::class)
            ->dispatch('open-review-modal', bookingId: 123, roomId: 456)
            ->assertSet('showModal', true)
            ->assertSet('bookingId', 123)
            ->assertSet('roomId', 456);
    }

    public function test_approving_review_shows_it_in_the_published_list(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::ADMIN]));

        $category = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Guest House Test',
            'code' => 'GH-TEST',
            'capacity_max' => 2,
            'base_price' => 500000,
            'is_active' => true,
        ]);
        $customer = Customer::create([
            'name' => 'Pelanggan Test',
            'email' => 'customer@example.com',
        ]);
        $booking = Booking::create([
            'booking_code' => 'MM-REVIEW-TEST',
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'status' => BookingStatus::CONFIRMED,
            'total_amount' => 500000,
            'expires_at' => now()->addMinutes(15),
        ]);
        $review = Review::create([
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'rating' => 5,
            'comment' => 'Pelayanan sangat baik',
        ]);

        Livewire::test(ReviewManager::class)
            ->call('approve', $review->id)
            ->assertSet('statusFilter', 'published')
            ->assertSee('MM-REVIEW-TEST')
            ->assertSee('Pelayanan sangat baik');

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'is_published' => true,
        ]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_booking_details_start_empty_for_all_room_categories(): void
    {
        $categories = [
            ['name' => 'Guest House', 'slug' => 'guest-house', 'scheme' => BookingScheme::PER_NIGHT, 'code' => 'GH-EMPTY', 'placeholders' => ['Pilih tujuan menginap', 'Pilih preferensi ranjang', 'Pilih perkiraan jam check-in']],
            ['name' => 'Meeting Room', 'slug' => 'meeting-room', 'scheme' => BookingScheme::PER_HOUR_BLOCK, 'code' => 'MR-EMPTY', 'placeholders' => ['Pilih jenis pertemuan']],
            ['name' => 'Event Hall', 'slug' => 'event-hall', 'scheme' => BookingScheme::PER_EVENT, 'code' => 'EH-EMPTY', 'placeholders' => ['Pilih jenis acara']],
        ];

        foreach ($categories as $attributes) {
            $category = RoomCategory::create([
                'name' => $attributes['name'],
                'slug' => $attributes['slug'],
                'scheme' => $attributes['scheme'],
                'is_active' => true,
            ]);
            $room = Room::create([
                'room_category_id' => $category->id,
                'name' => $attributes['name'] . ' Test',
                'code' => $attributes['code'],
                'capacity_max' => 100,
                'base_price' => 500000,
                'is_active' => true,
            ]);

            $component = Livewire::test(BookingForm::class, ['room' => $room])
                ->assertSet('stayPurpose', '')
                ->assertSet('bedPreference', '')
                ->assertSet('checkInEstimate', '')
                ->assertSet('eventName', '')
                ->assertSet('eventType', '')
                ->assertSet('guestCount', null)
                ->assertSet('tableArrangement', '')
                ->assertSet('roomLayout', '');

            foreach ($attributes['placeholders'] as $placeholder) {
                $component->assertSee($placeholder);
            }
        }
    }

    public function test_super_admin_can_login_and_redirect_to_dashboard(): void
    {
        $user = User::factory()->create([
            'email'    => 'superadmin@mmentertainment.id',
            'password' => bcrypt('password123'),
            'role'     => UserRole::SUPER_ADMIN,
        ]);

        $response = $this->post('/login', [
            'email'    => 'superadmin@mmentertainment.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->canAccessAdmin());
    }

    public function test_admin_user_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::ADMIN,
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Ringkasan');
        $response->assertSee('Total Pendapatan');
    }

    public function test_management_role_gets_read_only_menu_and_cannot_open_admin_only_pages(): void
    {
        $management = User::factory()->create(['role' => UserRole::MANAGEMENT]);
        $this->actingAs($management);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Monitoring & akses baca')
            ->assertSee(route('admin.bookings'))
            ->assertSee(route('admin.reports'))
            ->assertDontSee(route('admin.customers'))
            ->assertDontSee(route('admin.reviews'))
            ->assertDontSee(route('admin.settings'))
            ->assertDontSee(route('admin.content'));

        foreach (['admin.bookings', 'admin.schedule', 'admin.rooms', 'admin.packages', 'admin.reports'] as $route) {
            $this->get(route($route))->assertOk();
        }

        foreach (['admin.customers', 'admin.reviews', 'admin.settings', 'admin.content'] as $route) {
            $this->get(route($route))->assertForbidden();
        }

        Livewire::test(RoomManager::class)
            ->assertDontSee('Tambah Ruangan')
            ->assertDontSee('Edit');
        Livewire::test(ScheduleBlocker::class)
            ->assertDontSee('Tambah Blokir')
            ->assertDontSee('Edit');
        Livewire::test(PackageManager::class)
            ->assertDontSee('Tambah Paket')
            ->assertDontSee('Edit');
    }

    public function test_admin_and_super_admin_have_separate_settings_access(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertForbidden();

        $superAdmin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
        $this->actingAs($superAdmin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Pengaturan Sistem');
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->create([
            'email'    => 'admin@mmentertainment.id',
            'password' => bcrypt('password123'),
            'role'     => UserRole::ADMIN,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'admin@mmentertainment.id',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_payment_method_selection_updates_only_to_available_methods(): void
    {
        $component = new PaymentStatus();

        $this->assertSame('', $component->paymentMethod);

        $component->selectPaymentMethod('bca_va');
        $this->assertSame('bca_va', $component->paymentMethod);

        $component->selectPaymentMethod('unsupported');
        $this->assertSame('bca_va', $component->paymentMethod);
    }
}
