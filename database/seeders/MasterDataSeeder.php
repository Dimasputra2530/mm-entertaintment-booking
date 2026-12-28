<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\BookingScheme;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Models\ScheduleBlock;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('TRUNCATE TABLE reviews, payments, booking_details, bookings, customers, schedule_blocks, facility_room, galleries, rooms, packages, facilities, room_categories RESTART IDENTITY CASCADE;');
        } else {
            Schema::disableForeignKeyConstraints();
            Review::truncate();
            Payment::truncate();
            DB::table('booking_details')->truncate();
            Booking::truncate();
            Customer::truncate();
            ScheduleBlock::truncate();
            DB::table('facility_room')->truncate();
            Gallery::truncate();
            Room::truncate();
            Package::truncate();
            Facility::truncate();
            RoomCategory::truncate();
            Schema::enableForeignKeyConstraints();
        }
        $catGuestHouse = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'description' => 'Kamar menginap nyaman dan privat dengan fasilitas standar hotel berbintang',
            'icon' => 'house',
            'is_active' => true,
        ]);

        $catMeetingRoom = RoomCategory::create([
            'name' => 'Meeting Room',
            'slug' => 'meeting-room',
            'scheme' => BookingScheme::PER_HOUR_BLOCK,
            'description' => 'Ruang rapat modern berkonsep profesional dengan teknologi audio visual terkini',
            'icon' => 'briefcase',
            'is_active' => true,
        ]);

        $catEventHall = RoomCategory::create([
            'name' => 'Event Hall',
            'slug' => 'event-hall',
            'scheme' => BookingScheme::PER_EVENT,
            'description' => 'Function Hall megah multifungsi untuk resepsi pernikahan, konser musik, wisuda dan seminar akbar',
            'icon' => 'calendar-event',
            'is_active' => true,
        ]);
        $facilityList = [
            'ac' => Facility::create(['name' => 'AC (Air Conditioner)', 'icon' => 'snowflake', 'category' => 'climate']),
            'wifi' => Facility::create(['name' => 'Wi-Fi Berkecepatan Tinggi', 'icon' => 'wifi', 'category' => 'digital']),
            'bed_queen' => Facility::create(['name' => 'Queen Size Bed', 'icon' => 'bed', 'category' => 'bedroom']),
            'bed_king' => Facility::create(['name' => 'King Size Bed + Extra Bed', 'icon' => 'bed', 'category' => 'bedroom']),
            'hot_shower' => Facility::create(['name' => 'Kamar Mandi Dalam (Water Heater)', 'icon' => 'shower', 'category' => 'bathroom']),
            'smart_tv' => Facility::create(['name' => 'Smart TV 43"', 'icon' => 'tv', 'category' => 'digital']),
            'breakfast' => Facility::create(['name' => 'Sarapan Gratis (Complimentary)', 'icon' => 'utensils', 'category' => 'food']),
            'pantry' => Facility::create(['name' => 'Mini Pantry & Kulkas', 'icon' => 'kitchen-set', 'category' => 'bedroom']),
            'sofa' => Facility::create(['name' => 'Ruang Santai & Sofa', 'icon' => 'couch', 'category' => 'bedroom']),
            'parking' => Facility::create(['name' => 'Area Parkir Kendaraan', 'icon' => 'square-parking', 'category' => 'parking']),
            'projector' => Facility::create(['name' => 'Proyektor Laser & Screen', 'icon' => 'video', 'category' => 'visual']),
            'sound_mic' => Facility::create(['name' => 'Sound System & Mic Wireless', 'icon' => 'volume-high', 'category' => 'audio']),
            'whiteboard' => Facility::create(['name' => 'Whiteboard & Spidol', 'icon' => 'chalkboard-user', 'category' => 'office']),
            'meeting_table' => Facility::create(['name' => 'Meja & Kursi Rapat Ergonomis', 'icon' => 'chair', 'category' => 'office']),
            'coffee_break' => Facility::create(['name' => 'Free Flow Kopi, Teh & Air Mineral', 'icon' => 'mug-hot', 'category' => 'food']),
            'concert_sound' => Facility::create(['name' => 'Sound System Konser 20.000 Watt', 'icon' => 'volume-high', 'category' => 'audio']),
            'stage' => Facility::create(['name' => 'Panggung Utama Rigging & Lighting', 'icon' => 'person-booth', 'category' => 'visual']),
            'led_screen' => Facility::create(['name' => 'Giant LED Screen Display', 'icon' => 'tv', 'category' => 'visual']),
            'vip_lounge' => Facility::create(['name' => 'Ruang Rias & VIP Lounge Pengantin', 'icon' => 'user-tie', 'category' => 'general']),
            'genset' => Facility::create(['name' => 'Genset Cadangan 150 KVA', 'icon' => 'bolt-lightning', 'category' => 'power']),
            'central_ac' => Facility::create(['name' => 'Full AC Central Kapasitas Besar', 'icon' => 'snowflake', 'category' => 'climate']),
        ];
        Package::create([
            'room_category_id' => $catGuestHouse->id,
            'name' => 'Sewa Per Malam (Standard)',
            'type' => 'base',
            'unit' => 'night',
            'price' => 500000,
            'description' => 'Menginap semalam termasuk sarapan untuk 2 orang, check-in 14:00, check-out 12:00',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catGuestHouse->id,
            'name' => 'Sewa Per Malam (Family Suite)',
            'type' => 'base',
            'unit' => 'night',
            'price' => 750000,
            'description' => 'Menginap semalam kapasitas hingga 5 orang termasuk sarapan keluarga',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catMeetingRoom->id,
            'name' => 'Sewa Per Jam',
            'type' => 'base',
            'unit' => 'hour',
            'price' => 200000,
            'description' => 'Sewa ruang meeting per jam (minimal 2 jam)',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catMeetingRoom->id,
            'name' => 'Half Day (4 Jam)',
            'type' => 'base',
            'unit' => 'half_day',
            'price' => 750000,
            'description' => 'Paket meeting 4 jam hemat dengan fasilitas standar lengkap',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catMeetingRoom->id,
            'name' => 'Full Day (8 Jam)',
            'type' => 'base',
            'unit' => 'full_day',
            'price' => 1400000,
            'description' => 'Paket sewa sehari penuh (08:00 - 17:00)',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catMeetingRoom->id,
            'name' => 'Paket Coffee Break & Snack Box',
            'type' => 'addon',
            'unit' => 'event',
            'price' => 150000,
            'description' => 'Kopi, teh, dan aneka kue basah premium untuk peserta rapat',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catMeetingRoom->id,
            'name' => 'Paket Lunch Box Prasmanan',
            'type' => 'addon',
            'unit' => 'event',
            'price' => 350000,
            'description' => 'Makan siang lengkap higienis per paket 10 pax',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catEventHall->id,
            'name' => 'Sesi Pagi (08:00 - 12:00)',
            'type' => 'base',
            'unit' => 'event',
            'price' => 3500000,
            'description' => 'Sesi pagi untuk seminar, wisuda, atau akad nikah',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catEventHall->id,
            'name' => 'Sesi Siang (13:00 - 17:00)',
            'type' => 'base',
            'unit' => 'event',
            'price' => 4000000,
            'description' => 'Sesi siang untuk resepsi pernikahan dan pameran',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catEventHall->id,
            'name' => 'Sesi Malam (18:30 - 22:30)',
            'type' => 'base',
            'unit' => 'event',
            'price' => 4500000,
            'description' => 'Sesi malam prime time untuk resepsi mewah atau konser musik',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catEventHall->id,
            'name' => 'Full Day (08:00 - 22:30)',
            'type' => 'base',
            'unit' => 'event',
            'price' => 7500000,
            'description' => 'Sewa sepanjang hari penuh tanpa batas sesi',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catEventHall->id,
            'name' => 'Multimedia Giant LED Screen 4x3 Meter',
            'type' => 'addon',
            'unit' => 'event',
            'price' => 1500000,
            'description' => 'Layar LED videotron indoor P2.9 jernih beserta operator profesional',
            'is_active' => true,
        ]);
        Package::create([
            'room_category_id' => $catEventHall->id,
            'name' => 'Lighting Konser & Moving Beam 16 Channel',
            'type' => 'addon',
            'unit' => 'event',
            'price' => 1000000,
            'description' => 'Paket tata lampu panggung spektakuler untuk konser & resepsi',
            'is_active' => true,
        ]);
        $roomGhDeluxe = Room::create([
            'room_category_id' => $catGuestHouse->id,
            'name' => 'Guest House Deluxe Room',
            'code' => 'GH-DELUXE',
            'capacity_min' => 1,
            'capacity_max' => 2,
            'base_price' => 500000,
            'size_sqm' => 32.0,
            'description' => 'Kamar tidur mewah tipe deluxe dengan kasur Queen Size, AC dingin, Smart TV, kamar mandi dalam dengan water heater, dan suasana tenang untuk istirahat keluarga maupun transit dinas.',
            'thumbnail' => null,
            'is_active' => true,
        ]);
        $roomGhDeluxe->facilities()->attach([
            $facilityList['bed_queen']->id,
            $facilityList['ac']->id,
            $facilityList['hot_shower']->id,
            $facilityList['smart_tv']->id,
            $facilityList['wifi']->id,
            $facilityList['breakfast']->id,
            $facilityList['parking']->id,
        ]);
        $roomGhFamily = Room::create([
            'room_category_id' => $catGuestHouse->id,
            'name' => 'Guest House Family Suite',
            'code' => 'GH-FAMILY',
            'capacity_min' => 3,
            'capacity_max' => 5,
            'base_price' => 750000,
            'size_sqm' => 54.0,
            'description' => 'Kamar keluarga luas dengan kasur King Size ditambah extra bed, ruang santai dan sofa, mini pantry kulkas, kamar mandi dalam water heater, serta sarapan gratis untuk seluruh keluarga.',
            'thumbnail' => null,
            'is_active' => true,
        ]);
        $roomGhFamily->facilities()->attach([
            $facilityList['bed_king']->id,
            $facilityList['sofa']->id,
            $facilityList['ac']->id,
            $facilityList['hot_shower']->id,
            $facilityList['smart_tv']->id,
            $facilityList['pantry']->id,
            $facilityList['wifi']->id,
            $facilityList['breakfast']->id,
            $facilityList['parking']->id,
        ]);
        $roomMrVip = Room::create([
            'room_category_id' => $catMeetingRoom->id,
            'name' => 'Meeting Room VIP Executive',
            'code' => 'MR-VIP',
            'capacity_min' => 10,
            'capacity_max' => 35,
            'base_price' => 750000,
            'size_sqm' => 85.0,
            'description' => 'Ruang rapat VIP berstandar korporat dengan meja ergonomis, proyektor laser resolusi tinggi, sound system & mic wireless, whiteboard magnetik, serta koneksi Wi-Fi dedicated cepat.',
            'thumbnail' => null,
            'is_active' => true,
        ]);
        $roomMrVip->facilities()->attach([
            $facilityList['ac']->id,
            $facilityList['projector']->id,
            $facilityList['sound_mic']->id,
            $facilityList['whiteboard']->id,
            $facilityList['meeting_table']->id,
            $facilityList['wifi']->id,
            $facilityList['coffee_break']->id,
            $facilityList['parking']->id,
        ]);
        $roomHall = Room::create([
            'room_category_id' => $catEventHall->id,
            'name' => 'Grand Function & Event Hall',
            'code' => 'HALL-GRAND',
            'capacity_min' => 100,
            'capacity_max' => 1200,
            'base_price' => 4000000,
            'size_sqm' => 1200.0,
            'description' => 'Ballroom utama MM Entertainment dengan ceiling tinggi mewah, panggung rigging konser, audio 20.000W, ruang rias pengantin ber-AC, genset cadangan otomatis, dan parkir luas.',
            'thumbnail' => null,
            'is_active' => true,
        ]);
        $roomHall->facilities()->attach([
            $facilityList['central_ac']->id,
            $facilityList['concert_sound']->id,
            $facilityList['stage']->id,
            $facilityList['vip_lounge']->id,
            $facilityList['led_screen']->id,
            $facilityList['genset']->id,
            $facilityList['parking']->id,
            $facilityList['wifi']->id,
        ]);

        foreach ([$roomGhDeluxe, $roomGhFamily, $roomMrVip, $roomHall] as $room) {
            foreach ($room->galleryImageUrls() as $order => $imageUrl) {
                Gallery::create([
                    'room_id' => $room->id,
                    'image_url' => $imageUrl,
                    'caption' => $room->name . ' - Foto ' . ($order + 1),
                    'order_no' => $order + 1,
                ]);
            }
        }
        $adminUser = User::first();
        ScheduleBlock::create([
            'room_id' => $roomHall->id,
            'start_at' => now()->addDays(5)->setTime(8, 0),
            'end_at' => now()->addDays(5)->setTime(12, 0),
            'reason' => 'Perawatan AC Central & Sound System',
            'blocked_by_user_id' => $adminUser->id ?? 1,
        ]);
        $c1 = Customer::create([
            'user_id' => null,
            'name' => 'Budi Pratama Santoso',
            'email' => 'budi.santoso@gmail.com',
            'phone' => '081234567890',
            'identity_no' => '3212011504900001',
            'city' => 'Indramayu',
        ]);

        $c2 = Customer::create([
            'user_id' => null,
            'name' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@yahoo.com',
            'phone' => '081398765432',
            'identity_no' => '3212012808940002',
            'city' => 'Cirebon',
        ]);

        $c3 = Customer::create([
            'user_id' => null,
            'name' => 'Dr. Hendra Wijaya',
            'email' => 'hendra.wijaya@rsud-indramayu.go.id',
            'phone' => '082155443322',
            'identity_no' => '3212010101850003',
            'city' => 'Indramayu',
        ]);
        $b1 = Booking::create([
            'booking_code' => 'MM-' . now()->format('Ymd') . '-WDD01',
            'customer_id' => $c2->id,
            'room_id' => $roomHall->id,
            'status' => BookingStatus::CONFIRMED,
            'total_amount' => 5500000,
            'notes' => json_encode([
                'event_name' => 'Resepsi Pernikahan Siti & Fajar',
                'event_type' => 'wedding',
                'guest_count' => 600,
                'layout' => 'banquet',
                'special_notes' => 'Vendor dekorasi dari luar mulai loading jam 08:00 pagi.',
            ]),
            'check_in_at' => now()->addDays(3)->setTime(13, 0),
            'check_out_at' => now()->addDays(3)->setTime(17, 0),
            'expires_at' => now()->addDays(1),
        ]);
        Payment::create([
            'booking_id' => $b1->id,
            'order_id' => 'ORD-MM-' . strtoupper(Str::random(6)),
            'amount' => 5500000,
            'payment_type' => 'midtrans',
            'payment_status' => PaymentStatus::PAID,
            'snap_token' => 'MOCK-SNAP-' . $b1->booking_code,
            'paid_at' => now()->subHours(2),
        ]);
        $b2 = Booking::create([
            'booking_code' => 'MM-' . now()->format('Ymd') . '-MTG02',
            'customer_id' => $c3->id,
            'room_id' => $roomMrVip->id,
            'status' => BookingStatus::PENDING_PAYMENT,
            'total_amount' => 900000,
            'notes' => json_encode([
                'event_name' => 'Rapat Koordinasi IDI Cabang Indramayu',
                'event_type' => 'corporate',
                'guest_count' => 20,
                'layout' => 'u_shape',
                'special_notes' => 'Mohon siapkan koneksi zoom dan 2 mic wireless.',
            ]),
            'check_in_at' => now()->addDays(2)->setTime(9, 0),
            'check_out_at' => now()->addDays(2)->setTime(13, 0),
            'expires_at' => now()->addMinutes(30),
        ]);
        Payment::create([
            'booking_id' => $b2->id,
            'order_id' => 'ORD-MM-' . strtoupper(Str::random(6)),
            'amount' => 900000,
            'payment_type' => 'midtrans',
            'payment_status' => PaymentStatus::UNPAID,
            'snap_token' => 'MOCK-SNAP-' . $b2->booking_code,
        ]);
        $b3 = Booking::create([
            'booking_code' => 'MM-' . now()->subDays(5)->format('Ymd') . '-GHD03',
            'customer_id' => $c1->id,
            'room_id' => $roomGhDeluxe->id,
            'status' => BookingStatus::COMPLETED,
            'total_amount' => 500000,
            'notes' => json_encode([
                'event_name' => 'Perjalanan Dinas Tim Audit',
                'event_type' => 'guesthouse_stay',
                'guest_count' => 2,
                'layout' => 'standard_bedroom',
                'special_notes' => 'Minta kamar non-smoking.',
            ]),
            'check_in_at' => now()->subDays(5)->setTime(14, 0),
            'check_out_at' => now()->subDays(4)->setTime(12, 0),
            'expires_at' => now()->subDays(5),
            'created_at' => now()->subDays(5),
        ]);
        Payment::create([
            'booking_id' => $b3->id,
            'order_id' => 'ORD-MM-' . strtoupper(Str::random(6)),
            'amount' => 500000,
            'payment_type' => 'midtrans',
            'payment_status' => PaymentStatus::PAID,
            'snap_token' => 'MOCK-SNAP-' . $b3->booking_code,
            'paid_at' => now()->subDays(5)->addMinutes(10),
            'created_at' => now()->subDays(5),
        ]);
        Review::create([
            'booking_id' => $b3->id,
            'customer_id' => $c1->id,
            'rating' => 5,
            'comment' => 'Kamar Guest House sangat bersih, AC dingin, air hangat lancar, dan sarapannya enak! Sangat direkomendasikan untuk yang butuh penginapan nyaman di Indramayu.',
            'is_published' => true,
        ]);

        Review::create([
            'booking_id' => $b1->id,
            'customer_id' => $c2->id,
            'rating' => 5,
            'comment' => 'Grand Hall-nya megah sekali! Sound system-nya mantap, AC tetap dingin walaupun ada 600 tamu undangan. Tim MM sangat kooperatif.',
            'is_published' => true,
        ]);
    }
}
