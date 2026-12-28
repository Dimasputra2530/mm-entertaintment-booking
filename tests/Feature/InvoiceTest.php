<?php

namespace Tests\Feature;

use App\Enums\BookingScheme;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Livewire\Admin\BookingManagement;
use App\Livewire\User\CustomerProfile;
use App\Livewire\User\PaymentStatus as PaymentStatusPage;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Models\User;
use App\Services\BookingService;
use App\Services\InvoiceService;
use App\Services\PushService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_booking_gets_one_private_invoice_on_duplicate_payment_confirmation(): void
    {
        Storage::fake('local');
        Notification::fake();

        $user = User::factory()->create(['role' => UserRole::CUSTOMER]);
        $booking = $this->createBooking($user);

        $pushService = Mockery::mock(PushService::class);
        $pushService->shouldReceive('sendPaymentConfirmation')->once();
        $this->instance(PushService::class, $pushService);

        $bookingService = app(BookingService::class);
        $bookingService->confirmPayment($booking->payment->order_id, ['transaction_status' => 'settlement']);
        $bookingService->confirmPayment($booking->payment->order_id, ['transaction_status' => 'settlement']);

        $invoice = Invoice::where('booking_id', $booking->id)->firstOrFail();

        $this->assertSame(1, Invoice::where('booking_id', $booking->id)->count());
        $this->assertSame($booking->payment->id, $invoice->payment_id);
        $this->assertSame('invoices/' . $invoice->invoice_number . '.pdf', $invoice->pdf_path);
        Storage::disk('local')->assertExists($invoice->pdf_path);
        $this->assertStringStartsWith('%PDF-', Storage::disk('local')->get($invoice->pdf_path));
    }

    public function test_unpaid_booking_does_not_get_an_invoice(): void
    {
        Storage::fake('local');
        $booking = $this->createBooking(User::factory()->create(['role' => UserRole::CUSTOMER]));

        $this->assertNull(app(InvoiceService::class)->ensureForBooking($booking));
        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_missing_pdf_is_regenerated_without_creating_another_invoice(): void
    {
        Storage::fake('local');
        $booking = $this->createBooking(
            User::factory()->create(['role' => UserRole::CUSTOMER]),
            PaymentStatus::PAID,
        );
        $service = app(InvoiceService::class);
        $invoice = $service->ensureForBooking($booking);

        Storage::disk('local')->delete($invoice->pdf_path);
        $regeneratedInvoice = $service->ensureForBooking($booking);

        $this->assertSame($invoice->id, $regeneratedInvoice->id);
        $this->assertDatabaseCount('invoices', 1);
        Storage::disk('local')->assertExists($regeneratedInvoice->pdf_path);
    }

    public function test_admin_manual_payment_confirmation_issues_an_invoice(): void
    {
        Storage::fake('local');
        $booking = $this->createBooking(User::factory()->create(['role' => UserRole::CUSTOMER]));
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        Livewire::actingAs($admin)
            ->test(BookingManagement::class)
            ->call('markAsConfirmed', $booking->id);

        $this->assertDatabaseHas('invoices', ['booking_id' => $booking->id]);
    }

    public function test_only_booking_owner_can_view_or_download_private_invoice(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['role' => UserRole::CUSTOMER]);
        $booking = $this->createBooking($owner, PaymentStatus::PAID);
        $invoice = app(InvoiceService::class)->ensureForBooking($booking);

        $this->actingAs($owner)
            ->get(route('invoice.view', $booking))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="' . $invoice->invoice_number . '.pdf"');

        $this->actingAs($owner)
            ->get(route('invoice.download', $booking))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename=' . $invoice->invoice_number . '.pdf');

        $otherUser = User::factory()->create(['role' => UserRole::CUSTOMER]);
        $this->actingAs($otherUser)
            ->get(route('invoice.view', $booking))
            ->assertForbidden();
    }

    public function test_legacy_customer_can_access_invoice_with_matching_account_email(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['role' => UserRole::CUSTOMER]);
        $booking = $this->createBooking($owner, PaymentStatus::PAID, linkCustomer: false);
        app(InvoiceService::class)->ensureForBooking($booking);

        $this->actingAs($owner)
            ->get(route('invoice.view', $booking))
            ->assertOk();
    }

    public function test_paid_invoice_actions_appear_on_success_and_profile_pages(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['role' => UserRole::CUSTOMER]);
        $paidBooking = $this->createBooking($owner, PaymentStatus::PAID);
        $unpaidBooking = $this->createBooking($owner);

        $this->actingAs($owner)
            ->get(route('customer.profile'))
            ->assertOk()
            ->assertSee(route('invoice.view', $paidBooking))
            ->assertSee(route('invoice.download', $paidBooking))
            ->assertDontSee(route('invoice.view', $unpaidBooking));

        Livewire::actingAs($owner)
            ->test(PaymentStatusPage::class, ['code' => $paidBooking->booking_code])
            ->assertSee(route('invoice.view', $paidBooking))
            ->assertSee(route('invoice.download', $paidBooking));

        Livewire::actingAs($owner)
            ->test(CustomerProfile::class)
            ->assertSee('Lihat Invoice')
            ->assertSee('Download');
    }

    private function createBooking(
        User $user,
        PaymentStatus $paymentStatus = PaymentStatus::UNPAID,
        bool $linkCustomer = true,
    ): Booking {
        $category = RoomCategory::create([
            'name' => 'Invoice Category',
            'slug' => 'invoice-' . Str::lower(Str::random(8)),
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Invoice Room',
            'code' => 'INV-' . Str::upper(Str::random(8)),
            'capacity_max' => 10,
            'base_price' => 250000,
            'is_active' => true,
        ]);
        $customer = Customer::firstOrCreate(
            ['email' => $user->email],
            [
                'name' => $user->name,
                'phone' => '08123456789',
                'user_id' => $linkCustomer ? $user->id : null,
            ],
        );
        $booking = Booking::create([
            'booking_code' => 'MM-INV-' . Str::upper(Str::random(8)),
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'status' => $paymentStatus === PaymentStatus::PAID
                ? BookingStatus::CONFIRMED
                : BookingStatus::PENDING_PAYMENT,
            'total_amount' => 250000,
            'expires_at' => now()->addMinutes(15),
            'check_in_at' => now()->addDays(3)->setTime(14, 0),
            'check_out_at' => now()->addDays(4)->setTime(12, 0),
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
            'number_of_days' => 1,
        ]);

        $package = Package::create([
            'room_category_id' => $category->id,
            'name' => 'Sewa Ruangan',
            'type' => 'base',
            'unit' => 'malam',
            'price' => 250000,
            'is_active' => true,
        ]);
        BookingDetail::create([
            'booking_id' => $booking->id,
            'package_id' => $package->id,
            'item_type' => 'base',
            'unit_price' => 250000,
            'quantity' => 1,
            'subtotal' => 250000,
            'time_slot_label' => 'Sewa Ruangan',
        ]);
        $booking->payment()->create([
            'order_id' => 'ORD-' . Str::upper(Str::random(8)),
            'amount' => 250000,
            'payment_type' => 'midtrans',
            'payment_status' => $paymentStatus,
            'paid_at' => $paymentStatus === PaymentStatus::PAID ? now() : null,
        ]);

        return $booking->load(['customer', 'room', 'details.package', 'payment']);
    }
}
