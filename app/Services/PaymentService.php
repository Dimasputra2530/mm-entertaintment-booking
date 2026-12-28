<?php

namespace App\Services;

use App\Models\Payment;
use App\Enums\PaymentStatus;
use Midtrans\Config;
use Midtrans\CoreApi;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$clientKey    = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        // Use the configured CA bundle when available, including local Windows setups.
        $caBundle = config('services.midtrans.ca_bundle', ini_get('curl.cainfo'));
        if ($caBundle && file_exists($caBundle)) {
            Config::$curlOptions[CURLOPT_CAINFO] = $caBundle;
        }

        // Override the webhook URL for local development when configured.
        $overrideNotif = config('services.midtrans.override_notif_url');
        if ($overrideNotif) {
            Config::$overrideNotifUrl = $overrideNotif;
        }
    }

    public static function availableMethods(): array
    {
        return [
            'credit_card'  => ['label' => 'Kartu Kredit/Debit', 'group' => 'Kartu', 'type' => 'credit_card', 'icon' => 'card'],
            'qris'         => ['label' => 'QRIS', 'group' => 'QRIS & E-Wallet', 'type' => 'qris', 'payload' => ['qris' => ['acquirer' => 'gopay']], 'icon' => 'qr'],
            'gopay'        => ['label' => 'GoPay', 'group' => 'QRIS & E-Wallet', 'type' => 'gopay', 'payload' => ['gopay' => []], 'icon' => 'wallet'],
            'shopeepay'    => ['label' => 'ShopeePay', 'group' => 'QRIS & E-Wallet', 'type' => 'shopeepay', 'payload' => ['shopeepay' => ['callback_url' => null]], 'icon' => 'wallet'],
            'bca_va'       => ['label' => 'BCA Virtual Account', 'group' => 'Transfer Bank', 'type' => 'bank_transfer', 'payload' => ['bank_transfer' => ['bank' => 'bca']], 'bank' => 'BCA', 'icon' => 'bank'],
            'bni_va'       => ['label' => 'BNI Virtual Account', 'group' => 'Transfer Bank', 'type' => 'bank_transfer', 'payload' => ['bank_transfer' => ['bank' => 'bni']], 'bank' => 'BNI', 'icon' => 'bank'],
            'bri_va'       => ['label' => 'BRI Virtual Account', 'group' => 'Transfer Bank', 'type' => 'bank_transfer', 'payload' => ['bank_transfer' => ['bank' => 'bri']], 'bank' => 'BRI', 'icon' => 'bank'],
            'cimb_va'      => ['label' => 'CIMB Virtual Account', 'group' => 'Transfer Bank', 'type' => 'bank_transfer', 'payload' => ['bank_transfer' => ['bank' => 'cimb']], 'bank' => 'CIMB', 'icon' => 'bank'],
            'permata_va'   => ['label' => 'Permata Virtual Account', 'group' => 'Transfer Bank', 'type' => 'permata', 'bank' => 'Permata', 'icon' => 'bank'],
            'mandiri_bill' => ['label' => 'Mandiri Bill Payment', 'group' => 'Transfer Bank', 'type' => 'echannel', 'payload' => ['echannel' => ['bill_info1' => 'Pembayaran', 'bill_info2' => 'MM Entertainment']], 'bank' => 'Mandiri', 'icon' => 'bank'],
            'alfamart'     => ['label' => 'Alfamart Group', 'group' => 'Gerai Retail', 'type' => 'cstore', 'payload' => ['cstore' => ['store' => 'alfamart', 'message' => 'MM Entertainment']], 'store' => 'Alfamart, Alfamidi, DAN+DAN', 'icon' => 'store'],
            'indomaret'    => ['label' => 'Indomaret', 'group' => 'Gerai Retail', 'type' => 'cstore', 'payload' => ['cstore' => ['store' => 'indomaret', 'message' => 'MM Entertainment']], 'store' => 'Indomaret', 'icon' => 'store'],
            'akulaku'      => ['label' => 'Akulaku PayLater', 'group' => 'PayLater', 'type' => 'akulaku', 'icon' => 'wallet'],
            'kredivo'      => ['label' => 'Kredivo', 'group' => 'PayLater', 'type' => 'kredivo', 'icon' => 'wallet'],
        ];
    }

    public function createCharge(Payment $payment, string $method, ?string $cardToken = null): array
    {
        $methods = self::availableMethods();
        if (! isset($methods[$method])) {
            throw new \InvalidArgumentException('Metode pembayaran tidak didukung.');
        }

        $definition = $methods[$method];
        $booking = $payment->booking()->with('customer')->firstOrFail();

        if (blank(config('services.midtrans.server_key'))) {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $params = [
            'payment_type'        => $definition['type'],
            'transaction_details' => [
                'order_id'     => $payment->order_id,
                'gross_amount' => (int) $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $booking->customer->name,
                'email'      => $booking->customer->email,
                'phone'      => $booking->customer->phone,
            ],
        ];

        if ($method === 'credit_card') {
            if (! $cardToken) {
                throw new \InvalidArgumentException('Token kartu tidak tersedia.');
            }
            $params['credit_card'] = [
                'token_id'       => $cardToken,
                'authentication' => true,
            ];
        }

        if (isset($definition['payload'])) {
            $params = array_replace_recursive($params, $definition['payload']);
        }

        if ($method === 'shopeepay') {
            $params['shopeepay']['callback_url'] = route('payment.status', $booking->booking_code);
        }

        Log::info("[Midtrans] Creating charge for order {$payment->order_id} via {$method}");

        $response = CoreApi::charge($params);
        $details  = json_decode(json_encode($response), true, flags: JSON_THROW_ON_ERROR);
        $details['selected_method'] = $method;
        $details['method_label']    = $definition['label'];

        if (isset($definition['bank'])) {
            $details['bank'] = $definition['bank'];
        }
        if (isset($definition['store'])) {
            $details['store_label'] = $definition['store'];
        }

        $payment->update(['payment_details_json' => $details]);

        Log::info("[Midtrans] Charge created for order {$payment->order_id}, transaction_status: " . ($details['transaction_status'] ?? 'unknown'));

        return $details;
    }

    public function handleWebhook(array $payload): array
    {
        Log::info('[Midtrans Webhook] Received', ['order_id' => $payload['order_id'] ?? null, 'status' => $payload['transaction_status'] ?? null]);

        $orderId      = $payload['order_id'] ?? null;
        $statusCode   = $payload['status_code'] ?? null;
        $grossAmount  = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (! $orderId || ! $statusCode || ! $grossAmount || ! $signatureKey) {
            Log::warning('[Midtrans Webhook] Missing required fields', $payload);
            return ['status' => 'error', 'message' => 'Invalid payload'];
        }

        $serverKey         = config('services.midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (! hash_equals($expectedSignature, $signatureKey)) {
            Log::warning("[Midtrans Webhook] Invalid signature for order {$orderId}");
            return ['status' => 'error', 'message' => 'Invalid signature'];
        }

        $payment = Payment::where('order_id', $orderId)->first();
        if (! $payment) {
            Log::warning("[Midtrans Webhook] Payment not found for order {$orderId}");
            return ['status' => 'error', 'message' => 'Payment not found'];
        }

        // A paid transaction may be delivered more than once.
        if ($payment->payment_status === PaymentStatus::PAID) {
            Log::info("[Midtrans Webhook] Already processed for order {$orderId}");
            return ['status' => 'ok', 'message' => 'Already processed'];
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $newStatus = $this->mapTransactionStatus($transactionStatus);

        if ($newStatus) {
            $payment->update([
                'payment_status'       => $newStatus,
                'payment_type'         => $payload['payment_type'] ?? $payment->payment_type,
                'payment_details_json' => array_merge($payment->payment_details_json ?? [], $payload),
                'paid_at'              => ($newStatus === PaymentStatus::PAID) ? now() : null,
            ]);

            Log::info("[Midtrans Webhook] Order {$orderId} → {$newStatus->value}");
        }

        return ['status' => 'ok', 'payment_status' => $newStatus?->value ?? 'unchanged'];
    }

    private function mapTransactionStatus(string $transactionStatus): ?PaymentStatus
    {
        return match ($transactionStatus) {
            'settlement', 'capture' => PaymentStatus::PAID,
            'deny', 'failure', 'cancel' => PaymentStatus::FAILED,
            'expire'                => PaymentStatus::EXPIRED,
            default                 => null,
        };
    }

    /** Check the transaction directly when webhook delivery is delayed. */
    public function checkStatusFromMidtrans(Payment $payment): array
    {
        try {
            $url = sprintf(
                '%s/v2/%s/status',
                Config::$isProduction
                    ? 'https://api.midtrans.com'
                    : 'https://api.sandbox.midtrans.com',
                $payment->order_id
            );

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 10,
                CURLOPT_USERPWD        => Config::$serverKey . ':',
                CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            ]);
            if (isset(Config::$curlOptions[CURLOPT_CAINFO])) {
                curl_setopt($ch, CURLOPT_CAINFO, Config::$curlOptions[CURLOPT_CAINFO]);
            }

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr  = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                Log::error("[Midtrans] checkStatus CURL error: $curlErr");
                return ['status' => 'error', 'message' => $curlErr];
            }

            $data = json_decode($response, true);
            $transactionStatus = $data['transaction_status'] ?? 'unknown';
            $newStatus = $this->mapTransactionStatus($transactionStatus);

            Log::info("[Midtrans] checkStatus for {$payment->order_id}: $transactionStatus (HTTP $httpCode)");

            return [
                'status'             => 'ok',
                'transaction_status' => $transactionStatus,
                'is_paid'            => $newStatus === PaymentStatus::PAID,
                'midtrans_data'      => $data,
                'payment_status'     => $newStatus,
            ];
        } catch (\Throwable $e) {
            Log::error("[Midtrans] checkStatus exception: " . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
