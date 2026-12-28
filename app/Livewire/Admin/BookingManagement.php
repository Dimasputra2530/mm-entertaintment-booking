<?php

namespace App\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Services\AvailabilityService;
use App\Services\InvoiceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class BookingManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $categoryFilter = '';
    public string $pendingStatusFilter = '';
    public string $pendingCategoryFilter = '';
    public int $perPage = 15;
    public ?Booking $selectedBooking = null;
    public bool $showDetailModal = false;
    public bool $showCancelModal = false;
    public ?int $cancelingBookingId = null;
    public string $cancelReason = 'Dibatalkan oleh admin atas permintaan pemesan.';

    // Create / Edit modal state
    public bool $showFormModal = false;
    public ?int $editingBookingId = null;
    public string $selectedCustomerId = '';
    public string $custName = '';
    public string $custPhone = '';
    public string $custEmail = '';
    public string $custCompany = '';
    public string $custNik = '';
    public string $custCity = 'Indramayu';

    public ?int $roomId = null;
    public string $startDate = '';
    public string $endDate = '';
    public int $numberOfDays = 1;
    public string $selectedSession = '';
    public int $hourCount = 1;
    public string $checkInTime = '09:00';
    public array $selectedAddons = [];

    public int $totalAmount = 0;
    public ?int $downPayment = null;
    public ?int $remainingAmount = null;
    public bool $autoCalculateTotal = true;
    public string $bookingStatus = 'Menunggu Pembayaran';
    public string $paymentStatus = 'Belum Bayar';

    // Category-specific booking_details fields matching BookingForm backend
    public ?int $guestCount = 1;
    public string $stayPurpose = '';
    public string $bedPreference = '';
    public string $checkInEstimate = '';
    public string $eventName = '';
    public string $eventType = '';
    public string $tableArrangement = '';
    public array $itRequirements = [];
    public string $vendorNotes = '';
    public string $specialNotes = '';

    protected $queryString = ['search', 'statusFilter', 'categoryFilter', 'page'];

    public function mount(): void
    {
        if (request()->boolean('create') && auth()->user()?->canManageBookings()) {
            $this->create();
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function applyFilters(): void
    {
        $this->statusFilter = $this->pendingStatusFilter;
        $this->categoryFilter = $this->pendingCategoryFilter;
        $this->resetPage();
    }

    public function openDetail(int $bookingId): void
    {
        $this->selectedBooking = Booking::with(['customer', 'room.category', 'details.package', 'payment'])->findOrFail($bookingId);
        $this->showDetailModal = true;
    }

    public function closeDetail(): void
    {
        $this->selectedBooking = null;
        $this->showDetailModal = false;
    }

    protected function authorizeManagement(): void
    {
        if (! auth()->user()?->canManageBookings()) {
            abort(403, 'Akses ditolak: Role Management hanya memiliki izin read-only untuk data reservasi.');
        }
    }

    /**
     * Open the create reservation modal with default values.
     */
    #[On('open-create-booking')]
    public function create(): void
    {
        $this->authorizeManagement();
        $this->resetForm();
        $this->showFormModal = true;
    }

    /**
     * Load an existing reservation into the edit modal.
     */
    public function edit(int $bookingId): void
    {
        $this->authorizeManagement();
        $this->resetValidation();

        $booking = Booking::with(['customer', 'room.category', 'details', 'payment'])->findOrFail($bookingId);
        $this->showDetailModal = false;
        $this->editingBookingId = $booking->id;

        $customer = $booking->customer;
        $this->selectedCustomerId = (string) ($customer->id ?? '');
        $this->custName = $customer->name ?? '';
        $this->custPhone = $customer->phone ?? '';
        $this->custEmail = $customer->email ?? '';
        $this->custCity = $customer->city ?? 'Indramayu';

        $details = $this->extractBookingDetails($booking);
        $this->custNik = $details['nik'] ?? ($customer->identity_no ?? '');
        $this->custCompany = $details['company_name'] ?? '';

        $this->roomId = $booking->room_id;
        $room = $booking->room;

        $this->startDate = $booking->start_date?->format('Y-m-d')
            ?? $booking->check_in_at?->format('Y-m-d')
            ?? Carbon::tomorrow()->format('Y-m-d');
        $this->endDate = $booking->end_date?->format('Y-m-d')
            ?? $booking->check_out_at?->format('Y-m-d')
            ?? $this->startDate;
        $this->numberOfDays = max(1, (int) ($booking->number_of_days ?? 1));
        $this->selectedSession = $booking->session_type ?: $this->defaultSessionForRoom($room);
        $this->hourCount = max(1, (int) ($booking->duration_hours ?? 1));
        $this->checkInTime = $booking->check_in_at?->format('H:i') ?? '09:00';

        $this->selectedAddons = $booking->details
            ->where('item_type', 'addon')
            ->pluck('package_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $this->totalAmount = (int) $booking->total_amount;
        $this->downPayment = $booking->down_payment;
        $this->remainingAmount = $booking->remaining_amount;
        $this->autoCalculateTotal = false;
        $this->bookingStatus = $booking->status->value;
        $this->paymentStatus = $booking->payment?->payment_status?->value ?? PaymentStatus::UNPAID->value;

        $this->guestCount = (int) ($details['guest_count'] ?? $details['participant_count'] ?? 1);
        $this->stayPurpose = $details['stay_purpose'] ?? '';
        $this->bedPreference = $details['bed_preference'] ?? '';
        $this->checkInEstimate = $details['check_in_estimate'] ?? '';
        $this->eventName = $details['event_name'] ?? ($details['meeting_title'] ?? '');
        $this->eventType = $details['event_type'] ?? ($details['meeting_type'] ?? '');
        $this->tableArrangement = $booking->table_arrangement ?? ($details['table_arrangement'] ?? '');
        $this->itRequirements = is_array($details['it_requirements'] ?? null) ? $details['it_requirements'] : [];
        $this->vendorNotes = $details['vendor_notes'] ?? '';
        $this->specialNotes = $details['special_notes'] ?? (! is_array($booking->notes) && ! json_validate((string) $booking->notes) ? (string) ($booking->notes ?? '') : '');

        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function updatedSelectedCustomerId(string $value): void
    {
        if (empty($value)) {
            return;
        }

        $customer = Customer::find($value);
        if (! $customer) {
            return;
        }

        $this->custName = $customer->name ?? '';
        $this->custEmail = $customer->email ?? '';
        $this->custPhone = $customer->phone ?? '';
        $this->custNik = $customer->identity_no ?? '';
        $this->custCity = $customer->city ?? 'Indramayu';
    }

    public function updatedRoomId(): void
    {
        $room = $this->selectedRoom();
        if (! $room) {
            return;
        }

        $this->selectedAddons = [];
        $this->itRequirements = [];
        $this->syncRoomDefaults($room);
        $this->recalculateTotals();
    }

    public function updatedStartDate(): void
    {
        $room = $this->selectedRoom();
        if ($room && $room->isGuestHouse()) {
            if (empty($this->endDate) || $this->endDate <= $this->startDate) {
                $this->endDate = Carbon::parse($this->startDate)->addDay()->format('Y-m-d');
            }
        } else {
            $this->endDate = $this->startDate;
        }

        $this->recalculateDaysAndTotals();
    }

    public function updatedEndDate(): void
    {
        $this->recalculateDaysAndTotals();
    }

    public function updatedSelectedSession(): void
    {
        $this->recalculateTotals();
    }

    public function updatedHourCount(): void
    {
        $this->hourCount = max(1, min(14, (int) $this->hourCount));
        $this->recalculateTotals();
    }

    public function updatedSelectedAddons(): void
    {
        $this->recalculateTotals();
    }

    public function updatedBookingStatus(string $value): void
    {
        if (! $this->editingBookingId && in_array($value, [BookingStatus::CONFIRMED->value, BookingStatus::COMPLETED->value], true)) {
            $this->paymentStatus = PaymentStatus::PAID->value;
        }
    }

    public function updatedTotalAmount(): void
    {
        $this->autoCalculateTotal = false;
        $this->syncRemainingAmount();
    }

    public function updatedDownPayment(): void
    {
        $this->syncRemainingAmount();
    }

    public function recalculateNow(): void
    {
        $this->autoCalculateTotal = true;
        $this->recalculateDaysAndTotals();
    }

    /**
     * Validate and save a new or edited reservation using backend schema and services.
     */
    public function save(): void
    {
        $this->authorizeManagement();
        $room = $this->selectedRoom();

        if (! $room) {
            $this->addError('roomId', 'Silakan pilih ruangan terlebih dahulu.');
            return;
        }

        $this->validate($this->formRules($room), $this->formMessages($room));

        [$startAt, $endAt, $durationHours, $numberOfDays] = $this->resolveTimeWindow($room);

        $statusEnum = BookingStatus::from($this->bookingStatus);
        if ($statusEnum->holdsSlot()) {
            $available = app(AvailabilityService::class)->isAvailable(
                $room->id,
                $startAt,
                $endAt,
                $this->editingBookingId
            );
            if (! $available) {
                $this->addError('startDate', 'Jadwal pada ruangan ini bertabrakan dengan reservasi aktif atau blokir jadwal.');
                $this->dispatch('notify', type: 'error', message: 'Slot jadwal ruangan tidak tersedia pada tanggal/sesi tersebut.');
                return;
            }
        }

        [$typeData, $formattedNotes, $tableArrangement] = $this->buildTypeDataAndNotes($room, $durationHours);
        $packageRows = $this->buildPackageRows($room, $numberOfDays, $durationHours);
        $this->syncRemainingAmount();

        $booking = DB::transaction(function () use ($room, $startAt, $endAt, $durationHours, $numberOfDays, $typeData, $formattedNotes, $tableArrangement, $packageRows, $statusEnum) {
            $customer = $this->persistCustomer();

            $payload = [
                'customer_id' => $customer->id,
                'room_id' => $room->id,
                'status' => $statusEnum,
                'total_amount' => (int) $this->totalAmount,
                'down_payment' => $this->downPayment !== null ? (int) $this->downPayment : null,
                'remaining_amount' => $this->remainingAmount !== null ? (int) $this->remainingAmount : null,
                'notes' => $formattedNotes,
                'check_in_at' => $startAt,
                'check_out_at' => $endAt,
                'start_date' => $this->startDate,
                'end_date' => $room->isGuestHouse() ? $this->endDate : $this->startDate,
                'session_type' => $this->selectedSession,
                'duration_hours' => $durationHours,
                'table_arrangement' => $tableArrangement,
                'number_of_days' => $numberOfDays,
                'booking_details' => $typeData,
            ];

            if ($this->editingBookingId) {
                $booking = Booking::findOrFail($this->editingBookingId);
                if ($statusEnum === BookingStatus::PENDING_PAYMENT && (! $booking->expires_at || $booking->expires_at->isPast())) {
                    $payload['expires_at'] = now()->addMinutes((int) config('booking.hold_duration_minutes', 15));
                }
                $booking->update($payload);
                $booking->details()->delete();
            } else {
                $payload['booking_code'] = 'MM-' . date('Ymd') . '-' . strtoupper(Str::random(5));
                $payload['expires_at'] = now()->addMinutes((int) config('booking.hold_duration_minutes', 15));
                $booking = Booking::create($payload);
            }

            foreach ($packageRows as $pkg) {
                $booking->details()->create($pkg);
            }

            $paymentStatusEnum = PaymentStatus::from($this->paymentStatus);
            $payment = $booking->payment;
            $paidAt = $paymentStatusEnum === PaymentStatus::PAID ? ($payment?->paid_at ?? now()) : null;

            if ($payment) {
                $payment->update([
                    'amount' => (int) $this->totalAmount,
                    'payment_status' => $paymentStatusEnum,
                    'paid_at' => $paidAt,
                ]);
            } else {
                Payment::create([
                    'booking_id' => $booking->id,
                    'order_id' => 'ORD-' . strtoupper(Str::random(8)),
                    'amount' => (int) $this->totalAmount,
                    'payment_type' => 'manual_admin',
                    'payment_status' => $paymentStatusEnum,
                    'paid_at' => $paidAt,
                ]);
            }

            return $booking;
        });

        if ($statusEnum === BookingStatus::CONFIRMED && $this->paymentStatus === PaymentStatus::PAID->value) {
            app(InvoiceService::class)->ensureForBooking($booking);
        }

        $actionMsg = $this->editingBookingId
            ? "Reservasi {$booking->booking_code} berhasil diperbarui."
            : "Reservasi {$booking->booking_code} berhasil ditambahkan.";

        $this->closeFormModal();
        $this->dispatch('notify', type: 'success', message: $actionMsg);
    }

    public function confirmCancel(int $bookingId): void
    {
        $this->authorizeManagement();
        $this->cancelingBookingId = $bookingId;
        $this->showCancelModal = true;
    }

    public function closeCancel(): void
    {
        $this->cancelingBookingId = null;
        $this->showCancelModal = false;
    }

    public function cancelBooking(): void
    {
        $this->authorizeManagement();
        if (! $this->cancelingBookingId) {
            return;
        }

        $booking = Booking::findOrFail($this->cancelingBookingId);
        $booking->update(['status' => BookingStatus::CANCELLED]);

        if ($booking->payment) {
            $nextPaymentStatus = $booking->payment->payment_status === PaymentStatus::PAID
                ? PaymentStatus::REFUNDED
                : PaymentStatus::EXPIRED;
            $booking->payment->update(['payment_status' => $nextPaymentStatus]);
        }

        $this->dispatch('notify', type: 'success', message: "Booking {$booking->booking_code} berhasil dibatalkan dan slot dilepas.");
        $this->closeCancel();

        if ($this->selectedBooking && $this->selectedBooking->id === $booking->id) {
            $this->openDetail($booking->id);
        }
    }

    public function markAsConfirmed(int $bookingId): void
    {
        $this->authorizeManagement();
        $booking = Booking::findOrFail($bookingId);
        $booking->update(['status' => BookingStatus::CONFIRMED]);

        if ($booking->payment) {
            $booking->payment->update([
                'payment_status' => PaymentStatus::PAID,
                'paid_at' => now(),
            ]);
            app(InvoiceService::class)->ensureForBooking($booking);
        }

        $this->dispatch('notify', type: 'success', message: "Booking {$booking->booking_code} berhasil dikonfirmasi lunas.");

        if ($this->selectedBooking && $this->selectedBooking->id === $booking->id) {
            $this->openDetail($booking->id);
        }
    }

    public function markAsCompleted(int $bookingId): void
    {
        $this->authorizeManagement();
        $booking = Booking::findOrFail($bookingId);
        $booking->update(['status' => BookingStatus::COMPLETED]);

        $this->dispatch('notify', type: 'success', message: "Booking {$booking->booking_code} ditandai selesai.");

        if ($this->selectedBooking && $this->selectedBooking->id === $booking->id) {
            $this->openDetail($booking->id);
        }
    }

    public function getTableArrangementLabel(string $key): string
    {
        $arrangements = [
            'u_shape' => 'U-Shape (Bentuk U)',
            'boardroom' => 'Boardroom (Meja Rapat Tengah)',
            'classroom' => 'Classroom (Meja Berjejer + Catatan)',
            'theatre' => 'Theatre (Kursi Berjejer)',
            'banquet' => 'Banquet Round (Meja Bulat Formal)',
            'standing' => 'Standing / Cocktail (Berdiri)',
            'standard_bedroom' => 'Standard Setup Kamar Tidur',
        ];

        return $arrangements[$key] ?? ucfirst(str_replace('_', ' ', $key));
    }

    protected function resetForm(): void
    {
        $this->resetValidation();
        $this->editingBookingId = null;
        $this->selectedCustomerId = '';
        $this->custName = '';
        $this->custPhone = '';
        $this->custEmail = '';
        $this->custCompany = '';
        $this->custNik = '';
        $this->custCity = 'Indramayu';

        $defaultRoom = Room::with('category')->where('is_active', true)->first() ?? Room::with('category')->first();
        $this->roomId = $defaultRoom?->id;
        $this->selectedAddons = [];
        $this->downPayment = null;
        $this->remainingAmount = null;
        $this->autoCalculateTotal = true;
        $this->bookingStatus = BookingStatus::PENDING_PAYMENT->value;
        $this->paymentStatus = PaymentStatus::UNPAID->value;

        $this->guestCount = 1;
        $this->stayPurpose = '';
        $this->bedPreference = '';
        $this->checkInEstimate = '';
        $this->eventName = '';
        $this->eventType = '';
        $this->tableArrangement = '';
        $this->itRequirements = [];
        $this->vendorNotes = '';
        $this->specialNotes = '';

        if ($defaultRoom) {
            $this->syncRoomDefaults($defaultRoom);
            $this->recalculateTotals();
        } else {
            $this->startDate = Carbon::tomorrow()->format('Y-m-d');
            $this->endDate = $this->startDate;
            $this->numberOfDays = 1;
            $this->totalAmount = 0;
        }
    }

    protected function selectedRoom(): ?Room
    {
        if (! $this->roomId) {
            return null;
        }

        return Room::with(['category'])->find($this->roomId);
    }

    protected function defaultSessionForRoom(?Room $room): string
    {
        if (! $room) {
            return '';
        }

        if ($room->isGuestHouse()) {
            return 'per_malam';
        }

        if ($room->isMeetingRoom()) {
            return 'half_day';
        }

        return 'siang';
    }

    protected function syncRoomDefaults(Room $room): void
    {
        $tomorrow = Carbon::tomorrow()->format('Y-m-d');
        $this->startDate = $this->startDate ?: $tomorrow;
        $this->selectedSession = $this->defaultSessionForRoom($room);

        if ($room->isGuestHouse()) {
            if (empty($this->endDate) || $this->endDate <= $this->startDate) {
                $this->endDate = Carbon::parse($this->startDate)->addDay()->format('Y-m-d');
            }
            $this->tableArrangement = '';
        } else {
            $this->endDate = $this->startDate;
            if ($room->isMeetingRoom()) {
                $this->hourCount = 4;
                $this->checkInTime = $this->checkInTime ?: '09:00';
                $this->tableArrangement = in_array($this->tableArrangement, ['u_shape', 'boardroom', 'classroom', 'theatre'], true)
                    ? $this->tableArrangement
                    : 'u_shape';
            } else {
                $this->tableArrangement = in_array($this->tableArrangement, ['banquet', 'theatre', 'classroom', 'standing'], true)
                    ? $this->tableArrangement
                    : 'banquet';
            }
        }

        $this->numberOfDays = $this->calculateNumberOfDays($room);
        $this->guestCount = min(max(1, (int) ($this->guestCount ?? 1)), max(1, (int) $room->capacity_max));
    }

    protected function calculateNumberOfDays(Room $room): int
    {
        if (empty($this->startDate)) {
            return 1;
        }

        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate ?: $this->startDate);

        if ($room->isGuestHouse()) {
            return max(1, (int) $start->diffInDays($end));
        }

        return 1;
    }

    protected function recalculateDaysAndTotals(): void
    {
        $room = $this->selectedRoom();
        if (! $room) {
            return;
        }

        $this->numberOfDays = $this->calculateNumberOfDays($room);
        $this->recalculateTotals();
    }

    protected function recalculateTotals(): void
    {
        $room = $this->selectedRoom();
        if (! $room) {
            return;
        }

        if (! $this->autoCalculateTotal) {
            $this->syncRemainingAmount();
            return;
        }

        $basePrice = (int) $room->base_price;
        $days = max(1, (int) $this->numberOfDays);
        $sessionExtra = 0;

        if ($room->isGuestHouse() || $room->isEventHall()) {
            $baseSubtotal = $basePrice * $days;
            if ($room->isEventHall()) {
                $sessions = config('booking.event_hall_sessions', []);
                $sessionExtra = (int) ($sessions[$this->selectedSession]['extra_price'] ?? 0);
            }
        } elseif ($room->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            $duration = $this->selectedSession === 'hourly'
                ? max(1, (int) $this->hourCount)
                : (int) ($blocks[$this->selectedSession]['duration_hours'] ?? 4);
            $baseSubtotal = $basePrice * $duration * $days;
        } else {
            $baseSubtotal = $basePrice * $days;
        }

        $addonIds = array_filter(array_map('intval', $this->selectedAddons));
        $addonTotal = ! empty($addonIds) ? (int) Package::whereIn('id', $addonIds)->sum('price') : 0;

        $this->totalAmount = $baseSubtotal + $sessionExtra + $addonTotal;
        $this->syncRemainingAmount();
    }

    protected function syncRemainingAmount(): void
    {
        if ($this->downPayment !== null && $this->downPayment > 0) {
            $this->remainingAmount = max(0, (int) $this->totalAmount - (int) $this->downPayment);
        } else {
            $this->remainingAmount = null;
        }
    }

    protected function formRules(Room $room): array
    {
        $rules = [
            'roomId' => 'required|exists:rooms,id',
            'startDate' => 'required|date',
            'custName' => 'required|string|min:3|max:100',
            'custPhone' => 'required|string|min:9|max:20',
            'custEmail' => 'required|email|max:100',
            'custCity' => 'nullable|string|max:100',
            'guestCount' => 'required|integer|min:1|max:' . max(1, (int) ($room->capacity_max ?? 1000)),
            'totalAmount' => 'required|integer|min:0',
            'downPayment' => 'nullable|integer|min:0',
            'bookingStatus' => ['required', Rule::in(array_column(BookingStatus::cases(), 'value'))],
            'paymentStatus' => ['required', Rule::in(array_column(PaymentStatus::cases(), 'value'))],
            'specialNotes' => 'nullable|string|max:500',
        ];

        if ($room->isGuestHouse()) {
            $rules['endDate'] = 'required|date|after:startDate';
            $rules['custNik'] = 'required|string|min:16|max:20';
            $rules['custCompany'] = 'nullable|string|max:100';
            $rules['stayPurpose'] = 'required|string';
            $rules['bedPreference'] = 'required|string';
            $rules['checkInEstimate'] = 'required|string';
        } elseif ($room->isMeetingRoom()) {
            $rules['selectedSession'] = ['required', Rule::in(array_keys(config('booking.meeting_room_blocks', [])))];
            $rules['hourCount'] = $this->selectedSession === 'hourly' ? 'required|integer|min:1|max:14' : 'nullable|integer';
            $rules['checkInTime'] = 'required|date_format:H:i';
            $rules['custCompany'] = 'required|string|min:2|max:100';
            $rules['custNik'] = 'nullable|string|max:20';
            $rules['eventName'] = 'required|string|min:3|max:150';
            $rules['eventType'] = 'required|string';
            $rules['tableArrangement'] = 'required|string';
        } else {
            $rules['selectedSession'] = ['required', Rule::in(array_keys(config('booking.event_hall_sessions', [])))];
            $rules['custNik'] = 'required|string|min:16|max:20';
            $rules['custCompany'] = 'nullable|string|max:100';
            $rules['eventName'] = 'required|string|min:3|max:150';
            $rules['eventType'] = 'required|string';
            $rules['tableArrangement'] = 'required|string';
            $rules['vendorNotes'] = 'nullable|string|max:500';
        }

        return $rules;
    }

    protected function formMessages(Room $room): array
    {
        return [
            'roomId.required' => 'Ruangan wajib dipilih.',
            'startDate.required' => 'Tanggal mulai / check-in wajib diisi.',
            'endDate.required' => 'Tanggal check-out wajib diisi.',
            'endDate.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'custName.required' => 'Nama lengkap wajib diisi.',
            'custName.min' => 'Nama lengkap minimal 3 karakter.',
            'custPhone.required' => 'Nomor WhatsApp / HP aktif wajib diisi.',
            'custPhone.min' => 'Nomor WhatsApp minimal 9 digit.',
            'custEmail.required' => 'Alamat email wajib diisi.',
            'custEmail.email' => 'Format alamat email tidak valid.',
            'custNik.required' => 'Nomor NIK KTP wajib diisi untuk kategori ruangan ini.',
            'custNik.min' => 'Nomor NIK KTP minimal 16 digit.',
            'custCompany.required' => 'Nama Perusahaan / Instansi wajib diisi untuk Meeting Room.',
            'guestCount.required' => 'Jumlah tamu / peserta wajib diisi.',
            'guestCount.max' => 'Jumlah tamu melebihi kapasitas maksimal ruangan (' . ($room->capacity_max ?? 0) . ' orang).',
            'eventName.required' => $room->isMeetingRoom() ? 'Agenda / Nama rapat wajib diisi.' : 'Nama atau tema acara wajib diisi.',
            'eventType.required' => 'Jenis pertemuan / acara wajib dipilih.',
            'tableArrangement.required' => 'Konfigurasi tata letak wajib dipilih.',
            'stayPurpose.required' => 'Tujuan menginap wajib dipilih.',
            'bedPreference.required' => 'Preferensi ranjang wajib dipilih.',
            'checkInEstimate.required' => 'Perkiraan jam check-in wajib dipilih.',
        ];
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: int, 3: int}
     */
    protected function resolveTimeWindow(Room $room): array
    {
        if ($room->isGuestHouse()) {
            $startAt = Carbon::parse($this->startDate)->setTime(14, 0, 0);
            $endAt = Carbon::parse($this->endDate)->setTime(12, 0, 0);
            $days = max(1, (int) Carbon::parse($this->startDate)->diffInDays(Carbon::parse($this->endDate)));

            return [$startAt, $endAt, $days * 24, $days];
        }

        if ($room->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            $duration = $this->selectedSession === 'hourly'
                ? max(1, (int) $this->hourCount)
                : (int) ($blocks[$this->selectedSession]['duration_hours'] ?? 4);
            $timeParts = explode(':', $this->checkInTime ?: '09:00');
            $startAt = Carbon::parse($this->startDate)->setTime((int) $timeParts[0], (int) ($timeParts[1] ?? 0), 0);
            $endAt = $startAt->copy()->addHours($duration);

            return [$startAt, $endAt, $duration, 1];
        }

        $sessions = config('booking.event_hall_sessions', []);
        $sessionInfo = $sessions[$this->selectedSession] ?? ['start' => '13:00', 'end' => '17:00'];
        $startParts = explode(':', $sessionInfo['start']);
        $endParts = explode(':', $sessionInfo['end']);
        $startAt = Carbon::parse($this->startDate)->setTime((int) $startParts[0], (int) $startParts[1], 0);
        $endAt = Carbon::parse($this->startDate)->setTime((int) $endParts[0], (int) $endParts[1], 0);
        $duration = $this->selectedSession === 'full_day' ? 14 : 4;

        return [$startAt, $endAt, $duration, 1];
    }

    /**
     * @return array{0: array<string, mixed>, 1: string, 2: ?string}
     */
    protected function buildTypeDataAndNotes(Room $room, int $durationHours): array
    {
        if ($room->isGuestHouse()) {
            $typeData = [
                'booking_type' => 'guest_house',
                'type_label' => 'Guest House (Penginapan)',
                'nik' => trim($this->custNik),
                'stay_purpose' => $this->stayPurpose,
                'bed_preference' => $this->bedPreference,
                'check_in_estimate' => $this->checkInEstimate,
                'guest_count' => (int) $this->guestCount,
                'special_notes' => trim($this->specialNotes),
            ];
            $formattedNotes = "GUEST HOUSE: {$this->stayPurpose} | {$this->guestCount} Tamu | Setup: {$this->bedPreference} | Est. Tiba: {$this->checkInEstimate} | NIK: {$this->custNik}";
            if (! empty($this->specialNotes)) {
                $formattedNotes .= " | Catatan: {$this->specialNotes}";
            }

            return [$typeData, $formattedNotes, null];
        }

        if ($room->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            $sessionLabel = $blocks[$this->selectedSession]['label'] ?? $this->selectedSession;
            $typeData = [
                'booking_type' => 'meeting_room',
                'type_label' => 'Meeting Room (Ruang Rapat)',
                'company_name' => trim($this->custCompany),
                'meeting_title' => trim($this->eventName),
                'meeting_type' => $this->eventType,
                'participant_count' => (int) $this->guestCount,
                'table_arrangement' => $this->tableArrangement,
                'table_arrangement_label' => $this->getTableArrangementLabel($this->tableArrangement),
                'duration_hours' => $durationHours,
                'session_label' => $sessionLabel,
                'it_requirements' => array_values($this->itRequirements),
                'special_notes' => trim($this->specialNotes),
            ];
            $formattedNotes = "MEETING ROOM: {$this->custCompany} - {$this->eventName} | {$this->guestCount} Peserta | Layout: {$this->getTableArrangementLabel($this->tableArrangement)} | Durasi: {$durationHours} Jam";
            if (! empty($this->specialNotes)) {
                $formattedNotes .= " | Catatan: {$this->specialNotes}";
            }

            return [$typeData, $formattedNotes, $this->tableArrangement];
        }

        $sessions = config('booking.event_hall_sessions', []);
        $sessionLabel = $sessions[$this->selectedSession]['label'] ?? $this->selectedSession;
        $typeData = [
            'booking_type' => 'event_hall',
            'type_label' => 'Event Hall (Gedung Serbaguna)',
            'nik' => trim($this->custNik),
            'event_name' => trim($this->eventName),
            'event_type' => $this->eventType,
            'guest_count' => (int) $this->guestCount,
            'table_arrangement' => $this->tableArrangement,
            'table_arrangement_label' => $this->getTableArrangementLabel($this->tableArrangement),
            'session_type' => $this->selectedSession,
            'session_label' => $sessionLabel,
            'vendor_notes' => trim($this->vendorNotes),
            'special_notes' => trim($this->specialNotes),
        ];
        $formattedNotes = "EVENT HALL: {$this->eventName} ({$this->eventType}) | {$this->guestCount} Hadirin | Layout: {$this->getTableArrangementLabel($this->tableArrangement)} | Sesi: {$sessionLabel}";
        if (! empty($this->vendorNotes)) {
            $formattedNotes .= " | Vendor: {$this->vendorNotes}";
        }
        if (! empty($this->specialNotes)) {
            $formattedNotes .= " | Catatan: {$this->specialNotes}";
        }

        return [$typeData, $formattedNotes, $this->tableArrangement];
    }

    protected function buildPackageRows(Room $room, int $numberOfDays, int $durationHours): array
    {
        $rows = [];
        $basePkg = Package::where('room_category_id', $room->room_category_id)->where('type', 'base')->first();

        if ($basePkg) {
            $qty = $room->isMeetingRoom() ? $durationHours : $numberOfDays;
            $basePrice = (int) $room->base_price;
            $sessionExtra = 0;

            if ($room->isEventHall()) {
                $sessions = config('booking.event_hall_sessions', []);
                $sessionExtra = (int) ($sessions[$this->selectedSession]['extra_price'] ?? 0);
            }

            $rows[] = [
                'package_id' => $basePkg->id,
                'item_type' => 'base',
                'unit_price' => $basePrice + $sessionExtra,
                'quantity' => $qty,
                'subtotal' => ($basePrice * $qty) + $sessionExtra,
                'time_slot_label' => $this->selectedSession ?: 'Sewa Pokok',
            ];
        }

        $addonIds = array_filter(array_map('intval', $this->selectedAddons));
        if (! empty($addonIds)) {
            foreach (Package::whereIn('id', $addonIds)->get() as $addon) {
                $rows[] = [
                    'package_id' => $addon->id,
                    'item_type' => 'addon',
                    'unit_price' => (int) $addon->price,
                    'quantity' => 1,
                    'subtotal' => (int) $addon->price,
                    'time_slot_label' => $addon->name,
                ];
            }
        }

        return $rows;
    }

    protected function persistCustomer(): Customer
    {
        $email = trim($this->custEmail);
        $attributes = [
            'name' => trim($this->custName),
            'phone' => trim($this->custPhone),
            'email' => $email,
            'city' => trim($this->custCity) ?: 'Indramayu',
        ];

        if (! empty(trim($this->custNik))) {
            $attributes['identity_no'] = trim($this->custNik);
        }

        if ($this->editingBookingId) {
            $existing = Booking::findOrFail($this->editingBookingId)->customer;
            if ($existing) {
                $existing->update($attributes);
                return $existing;
            }
        }

        return Customer::updateOrCreate(['email' => $email], $attributes);
    }

    protected function extractBookingDetails(Booking $booking): array
    {
        if (is_array($booking->booking_details) && ! empty($booking->booking_details)) {
            return $booking->booking_details;
        }

        if (is_string($booking->notes) && json_validate($booking->notes)) {
            return json_decode($booking->notes, true) ?: [];
        }

        return [];
    }

    public function render()
    {
        $bookings = Booking::with(['customer', 'room.category', 'payment'])
            ->when($this->search, function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('booking_code', 'like', "%{$term}%")
                        ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
                });
            })
            ->when(! empty($this->statusFilter), fn ($q) => $q->where('status', $this->statusFilter))
            ->when(! empty($this->categoryFilter), fn ($q) => $q->whereHas('room.category', fn ($cq) => $cq->where('slug', $this->categoryFilter)))
            ->latest()
            ->paginate($this->perPage);

        $categories = RoomCategory::where('is_active', true)->get();
        $rooms = Room::with('category')
            ->where(fn ($q) => $q->where('is_active', true)->when($this->roomId, fn ($rq) => $rq->orWhere('id', $this->roomId)))
            ->orderBy('name')
            ->get();
        $customers = Customer::orderBy('name')->get(['id', 'name', 'email', 'phone']);

        $activeRoom = $this->selectedRoom();
        $addonPackages = $activeRoom
            ? Package::where('room_category_id', $activeRoom->room_category_id)
                ->where('type', '!=', 'base')
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
            : collect();

        return view('livewire.admin.booking-management', [
            'bookings' => $bookings,
            'categories' => $categories,
            'rooms' => $rooms,
            'customers' => $customers,
            'activeRoom' => $activeRoom,
            'addonPackages' => $addonPackages,
            'canManage' => (bool) auth()->user()?->canManageBookings(),
            'bookingStatuses' => BookingStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
        ]);
    }
}
