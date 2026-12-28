<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'midtrans' => [
        'server_key'          => env('MIDTRANS_SERVER_KEY'),
        'client_key'          => env('MIDTRANS_CLIENT_KEY'),
        'is_production'       => env('MIDTRANS_IS_PRODUCTION', false),
        // Override webhook URL — isi dengan ngrok URL saat dev lokal
        // Midtrans akan kirim notif ke URL ini alih-alih yang di-set di dashboard
        'override_notif_url'  => env('MIDTRANS_OVERRIDE_NOTIF_URL'),
        // Path ke CA bundle untuk fix SSL di Windows
        'ca_bundle'           => env('MIDTRANS_CA_BUNDLE', ini_get('curl.cainfo') ?: null),
    ],

    'webpush' => [
        'enabled' => env('WEBPUSH_ENABLED', false),
        'public_key' => env('VAPID_PUBLIC_KEY'),
        'private_key' => env('VAPID_PRIVATE_KEY'),
    ],

];
