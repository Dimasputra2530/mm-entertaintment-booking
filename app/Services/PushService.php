<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\AdminBookingNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use NotificationChannels\WebPush\WebPushChannel;

class PushService
{
    protected bool $enabled;
    protected string $vapidPublic;
    protected string $vapidPrivate;

    public function __construct()
    {
        $this->enabled = config('services.webpush.enabled', false);
        $this->vapidPublic = config('services.webpush.public_key', '');
        $this->vapidPrivate = config('services.webpush.private_key', '');
    }

    public function sendNewBookingNotification(string $bookingCode, string $customerName, string $roomName): void
    {
        $admins = User::whereIn('role', ['super_admin', 'admin', 'management'])->get();
        Notification::send($admins, new AdminBookingNotification(
            'booking_created',
            "Booking baru: {$bookingCode}",
            "{$customerName} memesan {$roomName}.",
            $bookingCode,
        ));

        if (!$this->enabled || !$this->vapidPublic) {
            Log::info("[WebPush Stub] New booking notification: {$bookingCode} - {$customerName} - {$roomName}");
            return;
        }

        try {
            foreach ($admins as $admin) {
                if ($admin->webpush_subscriptions) {
                    $this->sendToSubscription($admin->webpush_subscriptions, [
                        'title' => 'Booking Baru: ' . $roomName,
                        'body' => "{$customerName} telah melakukan booking",
                        'icon' => asset('assets/logo.png'),
                        'badge' => asset('assets/logo.png'),
                        'data' => [
                            'booking_code' => $bookingCode,
                            'url' => route('admin.bookings'),
                        ],
                    ]);
                }
            }
            
            Log::info("[WebPush] Sent new booking notification for {$bookingCode} to admins");
        } catch (\Throwable $e) {
            Log::error("[WebPush] Failed to send notification: " . $e->getMessage());
        }
    }

    public function sendPaymentConfirmation(string $bookingCode, string $customerName): void
    {
        $admins = User::whereIn('role', ['super_admin', 'admin'])->get();
        Notification::send($admins, new AdminBookingNotification(
            'payment_confirmed',
            "Pembayaran terkonfirmasi: {$bookingCode}",
            "Pembayaran dari {$customerName} telah dikonfirmasi.",
            $bookingCode,
        ));

        if (!$this->enabled || !$this->vapidPublic) {
            Log::info("[WebPush Stub] Payment confirmation: {$bookingCode} - {$customerName}");
            return;
        }

        try {
            foreach ($admins as $admin) {
                if ($admin->webpush_subscriptions) {
                    $this->sendToSubscription($admin->webpush_subscriptions, [
                        'title' => 'Pembayaran Terima: ' . $bookingCode,
                        'body' => "Pembayaran dari {$customerName} telah dikonfirmasi",
                        'icon' => asset('assets/logo.png'),
                        'data' => [
                            'booking_code' => $bookingCode,
                            'url' => route('admin.bookings'),
                        ],
                    ]);
                }
            }
            
            Log::info("[WebPush] Sent payment confirmation for {$bookingCode}");
        } catch (\Throwable $e) {
            Log::error("[WebPush] Failed to send payment confirmation: " . $e->getMessage());
        }
    }

    public function sendToAdmins(string $title, string $body, array $data = []): void
    {
        if (!$this->enabled || !$this->vapidPublic) {
            Log::info("[WebPush Stub] Admin notification: {$title} - {$body}");
            return;
        }

        try {
            $admins = User::whereIn('role', ['super_admin', 'admin'])->get();
            
            foreach ($admins as $admin) {
                if ($admin->webpush_subscriptions) {
                    $this->sendToSubscription($admin->webpush_subscriptions, [
                        'title' => $title,
                        'body' => $body,
                        'icon' => asset('assets/logo.png'),
                        'data' => $data,
                    ]);
                }
            }
            
            Log::info("[WebPush] Sent admin notification: {$title}");
        } catch (\Throwable $e) {
            Log::error("[WebPush] Failed to send admin notification: " . $e->getMessage());
        }
    }

    protected function sendToSubscription(string $subscription, array $payload): void
    {
        try {
            $subscriptionJson = json_decode($subscription, true);
            
            if (!isset($subscriptionJson['endpoint'])) {
                Log::warning("[WebPush] Invalid subscription format");
                return;
            }

            $webpush = new \Minishlink\WebPush\WebPush([
                'VAPID' => [
                    'subject' => config('app.url'),
                    'publicKey' => $this->vapidPublic,
                    'privateKey' => $this->vapidPrivate,
                ],
            ]);

            $webpush->sendOneNotification(
                $subscriptionJson,
                json_encode($payload)
            );

            if ($webpush->isSuccess()) {
                Log::debug("[WebPush] Notification sent successfully");
            } else {
                foreach ($webpush->getFailedSubscriptions() as $subscription) {
                    Log::error("[WebPush] Failed to send: " . $subscription);
                }
            }
        } catch (\Throwable $e) {
            Log::error("[WebPush] Error sending notification: " . $e->getMessage());
        }
    }

    public function getVapidPublicKey(): ?string
    {
        return $this->enabled ? $this->vapidPublic : null;
    }
}