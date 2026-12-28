<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebPushSubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subscription' => 'required|json',
        ]);

        try {
            $user = auth()->user();
            $user->update([
                'webpush_subscriptions' => $validated['subscription'],
            ]);

            Log::info("[WebPush] Subscription stored for user {$user->id}");

            return response()->json(['message' => 'Subscription saved'], 200);
        } catch (\Throwable $e) {
            Log::error("[WebPush] Failed to store subscription: " . $e->getMessage());
            return response()->json(['error' => 'Failed to save subscription'], 500);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $user = auth()->user();
            $user->update([
                'webpush_subscriptions' => null,
            ]);

            Log::info("[WebPush] Subscription removed for user {$user->id}");

            return response()->json(['message' => 'Subscription removed'], 200);
        } catch (\Throwable $e) {
            Log::error("[WebPush] Failed to remove subscription: " . $e->getMessage());
            return response()->json(['error' => 'Failed to remove subscription'], 500);
        }
    }

    public function getPublicKey()
    {
        $publicKey = config('services.webpush.public_key');

        if (!$publicKey) {
            return response()->json(['error' => 'WebPush not configured'], 404);
        }

        return response()->json(['publicKey' => $publicKey], 200);
    }
}