<?php

namespace App\Livewire\User;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus as PaymentStatusEnum;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PaymentStatus extends Component
{
    public ?Booking $booking = null;
    public ?Payment $payment = null;
    public string $paymentStatus = 'pending';
    public bool $showSuccessSection = false;
    public bool $isExpired = false;
    public string $paymentMethod = '';
    public ?array $chargeDetails = null;
    public ?string $paymentError = null;
    public bool $showResetModal = false;

    public function mount(string $code): void
    {
        $this->booking = Booking::with(['customer', 'room.category', 'details.package', 'payment'])
            ->where('booking_code', $code)
            ->firstOrFail();
        
        $this->payment = $this->booking->payment;
        
        if (! $this->payment) {
            $this->dispatch('notify', type: 'error', message: 'Data pembayaran tidak ditemukan');
            $this->redirectRoute('booking.catalog');
            return;
        }

        $this->paymentStatus = $this->payment->payment_status->value;
        $this->chargeDetails = $this->payment->payment_details_json;

        if ($this->chargeDetails['is_mock'] ?? false) {
            $this->chargeDetails = null;
            $this->payment->update(['payment_details_json' => null]);
        }

        if ($this->payment->payment_status === PaymentStatusEnum::PAID) {
            $this->showSuccessSection = true;
        } elseif (! $this->checkAndMarkExpired() && isset($this->chargeDetails['selected_method'])) {
            $this->paymentMethod = $this->chargeDetails['selected_method'];
        }
    }

    public function expireBooking(): void
    {
        if (! $this->booking || ! $this->payment) {
            return;
        }

        if ($this->booking->exists) {
            $this->booking->refresh();
            $this->payment->refresh();
        }

        if ($this->payment->payment_status === PaymentStatusEnum::PAID
            || $this->booking->status === BookingStatus::CONFIRMED) {
            $this->showSuccessSection = true;
            $this->isExpired = false;
            return;
        }

        if (! $this->booking->isExpired() && $this->payment->payment_status !== PaymentStatusEnum::EXPIRED) {
            return;
        }

        if ($this->booking->exists) {
            if ($this->booking->status === BookingStatus::PENDING_PAYMENT) {
                $this->booking->update(['status' => BookingStatus::EXPIRED]);
                $this->booking->statusHistories()->create([
                    'from_status' => BookingStatus::PENDING_PAYMENT->value,
                    'to_status' => BookingStatus::EXPIRED->value,
                    'reason' => 'Payment timeout - slot automatically released',
                ]);
            }

            if ($this->payment->payment_status === PaymentStatusEnum::UNPAID) {
                $this->payment->update(['payment_status' => PaymentStatusEnum::EXPIRED]);
            }
        }

        $this->paymentStatus = PaymentStatusEnum::EXPIRED->value;
        $this->chargeDetails = null;
        $this->showResetModal = false;
        $this->isExpired = true;
    }

    private function checkAndMarkExpired(): bool
    {
        if (! $this->booking || ! $this->payment) {
            return false;
        }

        if ($this->payment->payment_status === PaymentStatusEnum::PAID
            || $this->booking->status === BookingStatus::CONFIRMED) {
            return false;
        }

        if ($this->booking->isExpired() || $this->payment->payment_status === PaymentStatusEnum::EXPIRED) {
            $this->expireBooking();
            return true;
        }

        return false;
    }

    private function getRemainingSeconds(): int
    {
        if (! $this->booking || ! $this->booking->expires_at) {
            return 0;
        }

        return max(0, $this->booking->expires_at->getTimestamp() - now()->getTimestamp());
    }

    public function startPayment(?string $cardToken = null): void
    {
        if (! $this->payment || $this->payment->payment_status === PaymentStatusEnum::PAID) {
            return;
        }
        if ($this->checkAndMarkExpired()) {
            $this->paymentError = 'Batas waktu pembayaran telah habis. Silakan ulangi pemesanan dari awal.';
            return;
        }
        if ($this->chargeDetails) {
            return;
        }
        if (blank($this->paymentMethod)) {
            $this->paymentError = 'Pilih metode pembayaran terlebih dahulu.';
            return;
        }

        try {
            $this->paymentError = null;
            $this->chargeDetails = app(PaymentService::class)->createCharge(
                $this->payment,
                $this->paymentMethod,
                $cardToken
            );
        } catch (\Throwable $e) {
            report($e);
            $this->paymentError = 'Metode ini belum dapat diproses. Pastikan aktif di akun Midtrans Sandbox dan coba lagi.';
        }
    }

    public function openResetModal(): void
    {
        if ($this->checkAndMarkExpired()) {
            return;
        }
        $this->showResetModal = true;
    }

    public function closeResetModal(): void
    {
        $this->showResetModal = false;
    }

    public function resetPayment(): void
    {
        if (! $this->payment || $this->payment->payment_status === PaymentStatusEnum::PAID) {
            return;
        }
        if ($this->checkAndMarkExpired()) {
            return;
        }

        // Midtrans requires a new order ID after a charge attempt.
        $newOrderId = 'ORD-' . strtoupper(\Illuminate\Support\Str::random(8));

        $this->payment->update([
            'order_id'            => $newOrderId,
            'payment_details_json' => null,
        ]);

        $this->payment->refresh();

        $this->chargeDetails  = null;
        $this->paymentMethod  = '';
        $this->paymentError   = null;
        $this->showResetModal = false;

        $this->dispatch('notify', type: 'info', message: 'Metode pembayaran direset. Silakan pilih metode baru.');
    }

    public function selectPaymentMethod(string $method): void
    {
        if ($this->checkAndMarkExpired()) {
            return;
        }
        if (array_key_exists($method, PaymentService::availableMethods())) {
            $this->paymentMethod = $method;
        }
    }

    public function refreshPaymentStatus(): void
    {
        $this->syncPaymentStatus(true);
    }

    public function pollPaymentStatus(): void
    {
        $this->syncPaymentStatus(false);
    }

    private function syncPaymentStatus(bool $notify): void
    {
        if (! $this->payment) {
            return;
        }

        $wasPaid = $this->showSuccessSection;
        $this->payment->refresh();

        if ($this->payment->payment_status === PaymentStatusEnum::UNPAID) {
            $result = app(PaymentService::class)->checkStatusFromMidtrans($this->payment);

            if ($result['status'] === 'ok' && $result['is_paid']) {
                app(\App\Services\BookingService::class)->confirmPayment(
                    $this->payment->order_id,
                    $result['midtrans_data']
                );
            } elseif (
                $result['status'] === 'ok'
                && ($result['payment_status'] ?? null) instanceof PaymentStatusEnum
            ) {
                $this->payment->update(['payment_status' => $result['payment_status']]);
            }
        }

        $this->payment->refresh();
        $this->booking?->refresh();

        $this->paymentStatus      = $this->payment->payment_status->value;
        $this->chargeDetails      = $this->payment->payment_details_json ?? $this->chargeDetails;
        $this->showSuccessSection = $this->payment->payment_status === PaymentStatusEnum::PAID;

        if (! $this->showSuccessSection && $this->checkAndMarkExpired()) {
            return;
        }

        if ($notify && $this->showSuccessSection && ! $wasPaid) {
            $this->dispatch('notify', type: 'success', message: 'Pembayaran berhasil dikonfirmasi! 🎉');
        } elseif ($notify && ! $this->showSuccessSection) {
            $this->dispatch('notify', type: 'info', message: 'Status diperbarui: ' . $this->payment->payment_status->label());
        }
    }

    public function render()
    {
        $basePrice = $this->booking->total_amount;
        $addonTotal = $this->booking->details->where('item_type', 'addon')->sum('subtotal');
        $grandTotal = $basePrice;

        return view('livewire.user.payment-custom', [
            'booking' => $this->booking,
            'payment' => $this->payment,
            'grandTotal' => $grandTotal,
            'remainingSeconds' => $this->getRemainingSeconds(),
            'paymentMethods' => PaymentService::availableMethods(),
            'clientKey' => config('services.midtrans.client_key'),
            'isProduction' => (bool) config('services.midtrans.is_production', false),
        ]);
    }
}