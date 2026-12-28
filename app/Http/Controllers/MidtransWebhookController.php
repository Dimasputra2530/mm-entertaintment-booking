<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    protected PaymentService $paymentService;
    protected BookingService $bookingService;

    public function __construct(PaymentService $paymentService, BookingService $bookingService)
    {
        $this->paymentService = $paymentService;
        $this->bookingService = $bookingService;
    }

    public function __invoke(Request $request): JsonResponse
    {
        // Midtrans may send a raw JSON body that Request::all() does not parse.
        $payload = $request->all();
        if (empty($payload)) {
            $payload = json_decode($request->getContent(), true) ?? [];
        }

        Log::info('[Webhook] Received', [
            'order_id' => $payload['order_id'] ?? null,
            'status'   => $payload['transaction_status'] ?? null,
            'fields'   => count($payload),
        ]);

        $result = $this->paymentService->handleWebhook($payload);

        if ($result['status'] === 'ok') {
            if (isset($payload['transaction_status']) && in_array($payload['transaction_status'], ['settlement', 'capture'])) {
                $this->bookingService->confirmPayment($payload['order_id'], $payload);
            }
            return response()->json(['message' => 'Webhook processed']);
        }

        return response()->json(['error' => $result['message'] ?? 'Webhook error'], 400);
    }
}
