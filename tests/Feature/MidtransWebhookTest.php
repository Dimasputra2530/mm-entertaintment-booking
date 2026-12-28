<?php

namespace Tests\Feature;

use App\Services\BookingService;
use App\Services\PaymentService;
use Mockery;
use Tests\TestCase;

class MidtransWebhookTest extends TestCase
{
    public function test_successful_payment_webhook_returns_http_200(): void
    {
        $payload = [
            'order_id' => 'ORD-TEST1234',
            'transaction_status' => 'settlement',
        ];

        $paymentService = Mockery::mock(PaymentService::class);
        $paymentService->shouldReceive('handleWebhook')
            ->once()
            ->with($payload)
            ->andReturn(['status' => 'ok']);

        $bookingService = Mockery::mock(BookingService::class);
        $bookingService->shouldReceive('confirmPayment')
            ->once()
            ->with($payload['order_id'], $payload);

        $this->instance(PaymentService::class, $paymentService);
        $this->instance(BookingService::class, $bookingService);

        $this->postJson('/midtrans/webhook', $payload)
            ->assertOk()
            ->assertJson(['message' => 'Webhook processed']);
    }
}
