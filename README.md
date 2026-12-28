# MM Entertainment Booking

Aplikasi reservasi venue berbasis Laravel untuk mengelola pemesanan Function Hall, Meeting Room, dan Guest House milik MM Entertainment. Aplikasi mencakup katalog ruangan, booking, pembayaran Midtrans, dashboard admin, laporan, review, invoice, notifikasi web push, serta pengelolaan konten situs.

Dokumentasi UML: [uml.md](./uml.md).

## Teknologi

- PHP 8.3+
- Laravel 13
- Livewire 4
- MySQL/MariaDB
- Tailwind CSS 4 dan Vite
- Midtrans Core API
- Laravel Web Push
- DOMPDF
- PHPUnit

## Fitur Utama

- Registrasi, login email atau WhatsApp, logout, dan pembatasan login.
- Pembagian peran customer, admin, management, dan super admin.
- Katalog ruangan beserta kategori, kapasitas, fasilitas, paket, dan harga.
- Booking tiga skema:
  - Guest House per malam.
  - Meeting Room per jam atau blok waktu.
  - Function Hall berdasarkan sesi atau full day.
- Cek ketersediaan slot dan penahanan booking sementara.
- Pembayaran Midtrans dengan banyak metode pembayaran.
- Verifikasi webhook Midtrans dan pembaruan status otomatis.
- Halaman status pembayaran dan redirect ke halaman sukses.
- Invoice dalam bentuk tampilan dan file PDF.
- Dashboard admin, booking management, jadwal, ruangan, paket, pelanggan, laporan, review, dan konten.
- Notifikasi admin untuk booking dan pembayaran.
- Web push untuk pengguna yang mengaktifkannya.
- Galeri dan konten section publik yang dikelola dari admin.

## Persyaratan Sistem

- PHP 8.3 atau lebih baru.
- Composer 2.
- Node.js 20 atau lebih baru beserta npm.
- MySQL/MariaDB 10.6 atau lebih baru.
- Ekstensi PHP yang umum dibutuhkan Laravel, termasuk:
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `curl`
  - `fileinfo`
  - `intl`
  - `gd` atau ekstensi image lainnya

## Instalasi

1. Masuk ke folder proyek.

```powershell
cd "d:\Project Magang\mmentertainment\mm-entertainment-v2\mm-entertainment-booking"
```

2. Instal dependency PHP.

```powershell
composer install
```

3. Instal dependency frontend.

```powershell
npm install
```

4. Buat file environment.

```powershell
Copy-Item .env.example .env
```

5. Generate application key.

```powershell
php artisan key:generate
```

6. Buat database MySQL, misalnya:

```sql
CREATE DATABASE mm_entertainment_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

7. Sesuaikan konfigurasi database pada `.env`.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mm_entertainment_db
DB_USERNAME=root
DB_PASSWORD=
```

8. Jalankan migrasi dan seeder.

```powershell
php artisan migrate
php artisan db:seed
```

Untuk reset database beserta seluruh data contoh:

```powershell
php artisan migrate:fresh --seed
```

9. Buat symbolic link storage.

```powershell
php artisan storage:link
```

10. Build aset frontend.

```powershell
npm run build
```

11. Jalankan server Laravel.

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk development dengan hot reload, jalankan Vite pada terminal kedua:

```powershell
npm run dev
```

## Setup Cepat dengan Script Composer

Setelah database dan `.env` disiapkan:

```powershell
composer run setup
```

Script ini menjalankan instalasi Composer, pembuatan `.env`, key generator, migrasi, instalasi npm, dan build aset.

## Konfigurasi Aplikasi

### Midtrans

Salin kredensial sandbox atau production ke `.env`:

```dotenv
MIDTRANS_SERVER_KEY=Mid-server-...
MIDTRANS_CLIENT_KEY=Mid-client-...
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_OVERRIDE_NOTIF_URL=
MIDTRANS_CA_BUNDLE=
```

Gunakan sandbox saat pengujian. Jangan mencantumkan Server Key pada frontend atau source publik.

Endpoint webhook aplikasi:

```text
POST /midtrans/webhook
```

Pastikan Midtrans dapat menjangkau endpoint tersebut. Untuk perangkat lokal, gunakan ngrok.

### Ngrok untuk Midtrans Webhook

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
ngrok http 8000
```

Salin URL HTTPS yang diberikan ngrok ke Midtrans Payment Notification URL, misalnya:

```text
https://xxxxx.ngrok-free.app/midtrans/webhook
```

Pilihan untuk local override dapat diset pada `.env`:

```dotenv
MIDTRANS_OVERRIDE_NOTIF_URL=https://xxxxx.ngrok-free.app/midtrans/webhook
```

Setelah mengubah `.env`, jalankan:

```powershell
php artisan config:clear
php artisan optimize:clear
```

Catatan: URL ngrok gratis dapat berubah setiap kali tunnel baru dijalankan.

### Web Push

Aktifkan web push melalui VAPID:

```dotenv
WEBPUSH_ENABLED=true
VAPID_PUBLIC_KEY=...
VAPID_PRIVATE_KEY=...
VAPID_SUBJECT=mailto:admin@mmentertainment.id
```

VAPID key dapat dibuat dengan package yang sudah terpasang atau utilitas OpenSSL sesuai kebutuhan deployment.

Jika web push belum dikonfigurasi, fitur tetap dapat dijalankan tetapi pengiriman push tidak aktif.

### Email

Konfigurasi mail dapat menggunakan SMTP atau mail server lain:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=noreply@mmentertainment.id
MAIL_FROM_NAME="MM Entertainment"
```

Untuk development, `MAIL_MAILER=log` menulis email ke log Laravel.

### Durasi Hold Booking

Ubah durasi penahanan slot melalui `.env`:

```dotenv
BOOKING_HOLD_MINUTES=15
```

## Akun Seeder

Password default akun hasil seeder adalah `password123`. Ganti segera di lingkungan production.

| Peran | Email |
|---|---|
| Super Admin | `superadmin@mmentertainment.id` |
| Admin | `admin@mmentertainment.id` |
| Management | `management@mmentertainment.id` |
| Customer | `user@example.com` |

## Struktur Proyek Penting

```text
app/
  Http/Controllers/       Controller HTTP, webhook, invoice, dan autentikasi
  Livewire/Admin/         Modul administrasi
  Livewire/User/          Modul katalog, booking, profil, dan pembayaran
  Models/                 Model Eloquent
  Services/              Logika booking, pembayaran, invoice, dan notifikasi
database/
  migrations/             Schema database
  seeders/                Data awal dan akun
resources/
  views/                  Blade dan komponen Livewire
routes/web.php            Routing aplikasi
tests/Feature/            Pengujian fitur Laravel
public/assets/            Asset statis dan logo pembayaran
```

## Perintah Pengembangan

```powershell
# Jalankan server Laravel
php artisan serve

# Jalankan Vite
npm run dev

# Jalankan migrasi
php artisan migrate

# Jalankan seeder
php artisan db:seed

# Reset dan isi ulang database
php artisan migrate:fresh --seed

# Jalankan seluruh test
php artisan test

# Jalankan test tertentu
php artisan test --filter=RoomDetailTest

# Format kode PHP
vendor\bin\pint

# Bersihkan cache
php artisan optimize:clear
```

## Pengujian

Pastikan konfigurasi test dapat berjalan, terutama database dan environment test:

```powershell
php artisan test
```

Pengujian menggunakan SQLite secara default melalui `phpunit.xml` atau dapat disesuaikan pada environment pengujian. Periksa bahwa seluruh migration kompatibel dengan database test sebelum menjalankan suite penuh.

## Deployment Singkat

1. Gunakan PHP 8.3+ dan database MySQL.
2. Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` ke domain production.
3. Generate dan simpan `APP_KEY` secara aman.
4. Set konfigurasi database dan Midtrans production.
5. Jalankan:

```powershell
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

6. Pastikan folder berikut dapat ditulis oleh web server:

```text
storage/
bootstrap/cache/
public/storage/
```

7. Konfigurasikan Payment Notification URL Midtrans menuju `/midtrans/webhook`.
8. Aktifkan HTTPS agar session, Midtrans, dan web push berfungsi dengan aman.
9. Batasi akses admin melalui role middleware dan kredensial production.

## Troubleshooting

### Error tabel tidak ditemukan

```powershell
php artisan migrate
```

Untuk development yang dapat direset:

```powershell
php artisan migrate:fresh --seed
```

### Perubahan `.env` tidak terbaca

```powershell
php artisan optimize:clear
```

### Aset tidak diperbarui

```powershell
npm run build
php artisan view:clear
```

### Storage gambar tidak tampil

```powershell
php artisan storage:link
```

### Midtrans webhook tidak masuk

- Pastikan ngrok aktif dan URL HTTPS masih sama.
- Pastikan server Laravel aktif pada port 8000.
- Pastikan `MIDTRANS_SERVER_KEY` benar.
- Periksa log pada `storage/logs/laravel.log`.
- Periksa bahwa webhook mengirim `order_id`, `status_code`, `gross_amount`, dan `signature_key`.
