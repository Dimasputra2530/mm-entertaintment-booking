<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use App\Models\SiteGallery;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            'tentang' => [
                'title' => 'Lebih dari Sekadar Penyedia Tempat Acara',
                'description' => 'Kami menghadirkan lebih dari sekadar perlengkapan panggung. Kami merancang pengalaman acara yang berkesan, dipadukan dengan manajemen venue representatif, sound system mutakhir, dan eksekusi event presisi tinggi di Indramayu.',
                'image_path' => null,
                'data' => [
                    'image' => 'assets/hero.jpeg',
                    'hero_title' => 'Ruang Eksklusif untuk Momen Spesial Anda',
                    'hero_description' => 'Tempat persewaan event space serbaguna di Indramayu untuk pernikahan, acara profesional, meeting, hingga penginapan eksklusif dengan fasilitas lengkap.',
                    'hero_badge' => 'Dipercaya untuk Berbagai Jenis Acara',
                    'catalog_title' => 'Pilih Jenis Ruangan',
                    'catalog_description' => 'Function Hall, Meeting Room, & Guest House resmi MM Entertainment Indramayu',
                    'features' => [
                        ['title' => 'Berlokasi Strategis', 'description' => 'Mudah diakses di pusat kota Indramayu (Jl. Pasarean No. 38-36, Karangmalang).', 'icon' => 'fa-house-circle-check'],
                        ['title' => 'Aman & Terjaga', 'description' => 'Keamanan area venue 24 jam untuk kenyamanan acara Anda', 'icon' => 'fa-shield-halved'],
                        ['title' => 'Dukungan 24/7', 'description' => 'Tim kami siap membantu persiapan acara Anda.', 'icon' => 'fa-headset'],
                        ['title' => 'Harga Terjangkau', 'description' => 'Penawaran paket sewa fleksibel dan kompetitif', 'icon' => 'fa-wand-magic-sparkles'],
                    ],
                    'highlights' => [
                        'Pengalaman bertahun-tahun menangani berbagai skala acara di Indramayu',
                        'Dekorasi & tata lampu modern yang siap disesuaikan dengan tema acara',
                        'Dukungan sistem suara (sound system) & peralatan audiovisual profesional.',
                        'Pelayanan ramah, responsif, dan fleksibel sesuai kebutuhan klien',
                    ],
                    'address_overlay' => 'Jl. Pasarean No.38-36, Karangmalang, Kec. Indramayu, Kabupaten Indramayu, Jawa Barat 45213',
                ],
            ],
            'layanan' => [
                'title' => '3 Kategori Venue & Fasilitas',
                'description' => 'Disesuaikan dengan ragam kebutuhan dan skala prioritas event Anda',
                'image_path' => null,
                'data' => [
                    'consultation_label' => 'Konsultasikan Kebutuhan',
                    'cards' => [
                        [
                            'image' => 'assets/kategori/hall.png', 'category' => 'Kategori 01',
                            'eyebrow' => 'PER ACARA / SESI WAKTU', 'title' => 'Grand Event & Function Hall',
                            'description' => 'Gedung megah berkapasitas hingga 500 orang, ber-AC sentral, dilengkapi sound system, tata lampu, dan stage rigging untuk resepsi pernikahan, wisuda, atau seminar.',
                            'items' => ['Kapasitas 100 - 500 Tamu Undangan', 'Sesi Pagi, Siang, Malam, atau Full Day', 'AC Sentral, Panggung & Sound Lengkap'],
                            'category_slug' => 'event-hall', 'period' => '/ sesi', 'icon' => 'fa-building-columns',
                        ],
                        [
                            'image' => 'assets/kategori/meetingroom.png', 'category' => 'Kategori 02',
                            'eyebrow' => 'PER JAM / BLOK WAKTU', 'title' => 'Meeting Room',
                            'description' => 'Ruang pertemuan privat dan representatif dengan proyektor, whiteboard, high-speed Wi-Fi, dan tata meja fleksibel untuk rapat bisnis, presentasi, atau pelatihan.',
                            'items' => ['Kapasitas 10 - 50 Peserta Rapat', 'Sewa Per Jam, Half Day (4 Jam), Full Day (8 Jam)', 'Proyektor HD, Flipchart & Coffee Break Option'],
                            'category_slug' => 'meeting-room', 'period' => '/ jam', 'icon' => 'fa-users',
                        ],
                        [
                            'image' => 'assets/kategori/guesthouse.png', 'category' => 'Kategori 03',
                            'eyebrow' => 'PER MALAM (CHECK-IN 14.00)', 'title' => 'Guest House',
                            'description' => 'Kamar penginapan nyaman berdesain modern minimalis, kasur spring bed premium, smart TV, kamar mandi dalam air panas, cocok untuk keluarga atau rombongan acara.',
                            'items' => ['Tipe Deluxe & Family Suite', 'Check-in 14:00, Check-out 12:00', 'Water Heater, Smart TV & Free Wi-Fi'],
                            'category_slug' => 'guest-house', 'period' => '/ malam', 'icon' => 'fa-bed',
                        ],
                    ],
                ],
            ],
            'galeri' => [
                'title' => 'Galeri Acara & Venue Terbaru',
                'description' => 'Dokumentasi berbagai momen spesial dan event sukses yang telah diselenggarakan di MM Entertainment.',
                'image_path' => null,
                'data' => [],
            ],
            'kontak' => [
                'title' => 'Siap Memulai Acara Anda?',
                'description' => 'Konsultasikan ide acara dan jadwal Anda sekarang secara bebas biaya. Tim MM Entertainment selalu siap merespons kebutuhan Anda.',
                'image_path' => null,
                'data' => [
                    'phone' => '+62 859-4357-8622',
                    'email' => 'info@mmentertainment.id',
                    'whatsapp' => '+62 859-4357-8622',
                    'address' => 'Jl. Raya Indramayu No. 88, Indramayu, Jawa Barat',
                ],
            ],
        ];

        foreach ($sections as $section => $values) {
            SiteContent::updateOrCreate(['section' => $section], $values);
        }

        if (! SiteGallery::exists()) {
            foreach ([
                ['assets/galeri/moment1.png', 'Event Hall'],
                ['assets/galeri/moment2.png', 'Meeting Room'],
                ['assets/galeri/moment3.png', 'Guest House'],
                ['assets/galeri/moment4.png', 'Stage Lighting'],
            ] as $order => [$image, $caption]) {
                SiteGallery::create([
                    'image_path' => $image,
                    'caption' => $caption,
                    'sort_order' => $order,
                    'is_active' => true,
                ]);
            }
        }
    }
}
