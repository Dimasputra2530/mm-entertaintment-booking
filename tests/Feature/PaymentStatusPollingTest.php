<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus as PaymentStatusEnum;
use App\Livewire\User\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\PaymentService;
use Mockery;
use Tests\TestCase;

class PaymentStatusPollingTest extends TestCase
{
    public function test_polling_leaves_pending_payment_on_the_payment_screen(): void
    {
        $payment = new Payment([
            'order_id' => 'ORD-TEST1234',
            'payment_status' => PaymentStatusEnum::UNPAID,
        ]);
        $booking = new Booking(['booking_code' => 'MM-TEST1234']);

        $paymentService = Mockery::mock(PaymentService::class);
        $paymentService->shouldReceive('checkStatusFromMidtrans')
            ->once()
            ->with($payment)
            ->andReturn([
                'status' => 'ok',
                'is_paid' => false,
                'payment_status' => null,
                'midtrans_data' => ['transaction_status' => 'pending'],
            ]);

        $bookingService = Mockery::mock(BookingService::class);
        $bookingService->shouldNotReceive('confirmPayment');

        $this->instance(PaymentService::class, $paymentService);
        $this->instance(BookingService::class, $bookingService);

        $component = new PaymentStatus;
        $component->booking = $booking;
        $component->payment = $payment;
        $component->paymentStatus = PaymentStatusEnum::UNPAID->value;
        $component->chargeDetails = ['selected_method' => 'qris'];

        $component->pollPaymentStatus();

        $this->assertFalse($component->showSuccessSection);
        $this->assertSame(PaymentStatusEnum::UNPAID->value, $component->paymentStatus);
    }

    public function test_polling_shows_the_success_screen_after_midtrans_confirms_payment(): void
    {
        $payment = new Payment([
            'order_id' => 'ORD-TEST1234',
            'payment_status' => PaymentStatusEnum::UNPAID,
        ]);
        $booking = new Booking(['booking_code' => 'MM-TEST1234']);

        $paymentService = Mockery::mock(PaymentService::class);
        $paymentService->shouldReceive('checkStatusFromMidtrans')
            ->once()
            ->with($payment)
            ->andReturn([
                'status' => 'ok',
                'is_paid' => true,
                'payment_status' => PaymentStatusEnum::PAID,
                'midtrans_data' => ['transaction_status' => 'settlement'],
            ]);

        $bookingService = Mockery::mock(BookingService::class);
        $bookingService->shouldReceive('confirmPayment')
            ->once()
            ->with($payment->order_id, ['transaction_status' => 'settlement'])
            ->andReturnUsing(function () use ($payment, $booking) {
                $payment->payment_status = PaymentStatusEnum::PAID;

                return $booking;
            });

        $this->instance(PaymentService::class, $paymentService);
        $this->instance(BookingService::class, $bookingService);

        $component = new PaymentStatus;
        $component->booking = $booking;
        $component->payment = $payment;
        $component->paymentStatus = PaymentStatusEnum::UNPAID->value;
        $component->chargeDetails = ['selected_method' => 'qris'];

        $component->pollPaymentStatus();

        $this->assertTrue($component->showSuccessSection);
        $this->assertSame(PaymentStatusEnum::PAID->value, $component->paymentStatus);
    }
}
