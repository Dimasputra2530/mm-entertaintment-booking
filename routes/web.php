<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/profile', \App\Livewire\User\CustomerProfile::class)
    ->middleware(['auth', 'role:customer'])
    ->name('customer.profile');

Route::get('/', function () {
    $content = \App\Models\SiteContent::whereIn('section', ['tentang', 'layanan', 'galeri', 'kontak'])
        ->get()
        ->keyBy('section');
    $galleries = \App\Models\SiteGallery::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    $minPrices = [
        'event-hall' => \App\Models\Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['event-hall', 'hall']))
            ->where('is_active', true)->min('base_price') ?? 3000000,
        'meeting-room' => \App\Models\Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['meeting-room', 'meeting']))
            ->where('is_active', true)->min('base_price') ?? 500000,
        'guest-house' => \App\Models\Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['guest-house', 'guesthouse']))
            ->where('is_active', true)->min('base_price') ?? 350000,
    ];

    return view('pages.home', [
        'title' => 'MM Entertainment - Venue, Function Hall, Meeting & Guest House Indramayu',
        'minPrices' => $minPrices,
        'siteContent' => $content,
        'siteGalleries' => $galleries,
    ]);
})->name('home');

Route::get('/booking', \App\Livewire\User\RoomCatalog::class)->name('booking.catalog');
Route::get('/booking/{room}', \App\Livewire\User\RoomDetail::class)->name('room.detail');
Route::middleware('auth')->group(function () {
    Route::get('/booking/{room}/form', \App\Livewire\User\BookingForm::class)->name('booking.form');
    Route::get('/booking/{room}/confirm', \App\Livewire\User\BookingConfirm::class)->name('booking.confirm');
    Route::get('/payment/{code}', \App\Livewire\User\PaymentStatus::class)->name('payment.status');
    Route::get('/invoices/{booking}/view', [InvoiceController::class, 'show'])->name('invoice.view');
    Route::get('/invoices/{booking}/download', [InvoiceController::class, 'download'])->name('invoice.download');
});

Route::post('/midtrans/webhook', MidtransWebhookController::class);

Route::middleware('auth')->group(function () {
    Route::post('/api/webpush/subscribe', [App\Http\Controllers\WebPushSubscriptionController::class, 'store']);
    Route::post('/api/webpush/unsubscribe', [App\Http\Controllers\WebPushSubscriptionController::class, 'destroy']);
    Route::get('/api/webpush/public-key', [App\Http\Controllers\WebPushSubscriptionController::class, 'getPublicKey']);
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth', 'role:super_admin,admin,management'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', \App\Livewire\Admin\DashboardOverview::class)->name('admin.dashboard');
    Route::get('/bookings', \App\Livewire\Admin\BookingManagement::class)->name('admin.bookings');
    Route::get('/schedule', \App\Livewire\Admin\ScheduleBlocker::class)->name('admin.schedule');
    Route::get('/rooms', \App\Livewire\Admin\RoomManager::class)->name('admin.rooms');
    Route::get('/packages', \App\Livewire\Admin\PackageManager::class)->name('admin.packages');
    Route::get('/reports', \App\Livewire\Admin\ReportManager::class)->name('admin.reports');

    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('/customers', \App\Livewire\Admin\CustomerManager::class)->name('admin.customers');
        Route::get('/reviews', \App\Livewire\Admin\ReviewManager::class)->name('admin.reviews');
        Route::get('/content', \App\Livewire\Admin\ContentManager::class)->name('admin.content');
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::get('/settings', \App\Livewire\Admin\SettingsManager::class)->name('admin.settings');
    });
});


