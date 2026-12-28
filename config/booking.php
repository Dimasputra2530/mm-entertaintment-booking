<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Durasi Penahanan Slot Sementara (Temporary Slot Hold)
    |--------------------------------------------------------------------------
    | Berapa menit slot ditahan setelah booking dibuat dengan status
    | "Menunggu Pembayaran". Jika tidak dibayar dalam waktu ini, booking
    | otomatis menjadi "Kedaluwarsa" dan slot kembali tersedia.
    |
    | Nilai perlu divalidasi bersama pengelola MM Entertainment.
    | Default: 15 menit (usulan).
    */
    'hold_duration_minutes' => env('BOOKING_HOLD_MINUTES', 15),

    /*
    |--------------------------------------------------------------------------
    | Jam Operasional Venue
    |--------------------------------------------------------------------------
    */
    'operational_hours' => [
        'open'  => '08:00',
        'close' => '22:00',
    ],

    /*
    |--------------------------------------------------------------------------
    | Skema Guest House (Per Malam)
    |--------------------------------------------------------------------------
    */
    'guest_house' => [
        'check_in_time'  => '14:00',
        'check_out_time' => '12:00',
    ],

    /*
    |--------------------------------------------------------------------------
    | Skema Event Hall - Sesi Waktu (Per Acara)
    |--------------------------------------------------------------------------
    */
    'event_hall_sessions' => [
        'pagi'     => ['start' => '08:00', 'end' => '12:00', 'label' => 'Sesi Pagi (08:00 - 12:00)'],
        'siang'    => ['start' => '13:00', 'end' => '17:00', 'label' => 'Sesi Siang (13:00 - 17:00)'],
        'malam'    => ['start' => '18:30', 'end' => '22:30', 'label' => 'Sesi Malam (18:30 - 22:30)'],
        'full_day' => ['start' => '08:00', 'end' => '22:30', 'label' => 'Full Day (08:00 - 22:30)'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Skema Meeting Room - Blok Waktu (Per Jam)
    |--------------------------------------------------------------------------
    */
    'meeting_room_blocks' => [
        'hourly'   => ['duration_hours' => 1,  'label' => 'Per Jam'],
        'half_day' => ['duration_hours' => 4,  'label' => 'Half Day (4 Jam)'],
        'full_day' => ['duration_hours' => 8,  'label' => 'Full Day (8 Jam)'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Gambar
    |--------------------------------------------------------------------------
    */
    /*
    |--------------------------------------------------------------------------
    | Tata Letak Meja & Kursi (Table Arrangements)
    |--------------------------------------------------------------------------
    */
    'table_arrangements' => [
        'classroom' => [
            'label' => 'Meja menghadap depan',
            'description' => 'Peserta menghadap ke depan, ideal untuk presentasi',
            'capacity_factor' => 0.8,
            'icon' => 'chalkboard-user',
        ],
        'banquet' => [
            'label' => 'Meja bundar',
            'description' => 'Meja bundar untuk acara formal, interaksi sosial',
            'capacity_factor' => 0.6,
            'icon' => 'utensils',
        ],
        'theater' => [
            'label' => 'Kursi menghadap panggung',
            'description' => 'Kursi berjajar menghadap panggung, kapasitas maksimal',
            'capacity_factor' => 1.0,
            'icon' => 'chair',
        ],
        'boardroom' => [
            'label' => 'Meja panjang',
            'description' => 'Meja panjang melingkar, cocok untuk rapat eksekutif',
            'capacity_factor' => 0.5,
            'icon' => 'table',
        ],
        'cocktail' => [
            'label' => 'Berdiri',
            'description' => 'Standing reception, kapasitas paling tinggi',
            'capacity_factor' => 1.2,
            'icon' => 'people-arrows',
        ],
        'u_shape' => [
            'label' => 'Bentuk U',
            'description' => 'Meja berbentuk U, ideal untuk workshop dan diskusi',
            'capacity_factor' => 0.7,
            'icon' => 'users-rectangle',
        ],
    ],

    'image' => [
        'max_size_kb'  => 2048,
        'allowed_mime' => ['image/jpeg', 'image/png', 'image/webp'],
        'disk'         => 'public',
        'path'         => 'rooms',
    ],
];

