<?php

namespace App\Livewire\User;

use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class BookingForm extends Component
{
    public ?Room $room = null;

    public string $custName = '';
    public string $custPhone = '';
    public string $custEmail = '';
    public string $custCompany = '';
    public string $custNik = '';

    public string $stayPurpose = '';
    public string $bedPreference = '';
    public string $checkInEstimate = '';

    public string $eventName = '';
    public string $eventType = '';
    public ?int $guestCount = null;
    public string $tableArrangement = '';
    public string $roomLayout = '';
    public array $itRequirements = [];
    public string $vendorNotes = '';
    public string $specialNotes = '';

    public string $selectedDate = '';
    public string $startDate = '';
    public string $endDate = '';
    public int $numberOfDays = 1;
    public string $selectedSession = '';
    public int $hourCount = 1;
    public array $selectedAddons = [];
    public int $grandTotal = 0;
    public int $addonTotal = 0;
    public int $sessionExtra = 0;

    public array $bookingDraft = [];

    public function isGuestHouse(): bool
    {
        return $this->room ? $this->room->isGuestHouse() : false;
    }

    public function isMeetingRoom(): bool
    {
        return $this->room ? $this->room->isMeetingRoom() : false;
    }

    public function isEventHall(): bool
    {
        return $this->room ? $this->room->isEventHall() : false;
    }

    public function mount(Room $room): void
    {
        $this->room = $room->load(['category', 'packages']);

        if (auth()->check()) {
            $user = auth()->user();
            $this->custName = $user->name ?? '';
            $this->custEmail = $user->email ?? '';
            $this->custPhone = $user->phone ?? '';
        }

        $draft = Session::get('booking_draft', []);

        if (empty($draft) || ($draft['room_id'] ?? null) !== $this->room->id) {
            $defaultDate = Carbon::tomorrow()->format('Y-m-d');
            $scheme = $this->room->getSchemeValue();

            if ($this->isGuestHouse()) {
                $session = 'per_malam';
                $sessionLabel = 'Per Malam (Check-in 14:00, Check-out 12:00)';
                $endDate = Carbon::tomorrow()->addDay()->format('Y-m-d');
                $numDays = 1;
                $startAt = Carbon::tomorrow()->setTime(14, 0, 0)->format('Y-m-d H:i:s');
                $endAt = Carbon::tomorrow()->addDay()->setTime(12, 0, 0)->format('Y-m-d H:i:s');
            } elseif ($this->isMeetingRoom()) {
                $session = 'half_day';
                $sessionLabel = 'Half Day (4 Jam)';
                $endDate = $defaultDate;
                $numDays = 1;
                $startAt = Carbon::tomorrow()->setTime(9, 0, 0)->format('Y-m-d H:i:s');
                $endAt = Carbon::tomorrow()->setTime(13, 0, 0)->format('Y-m-d H:i:s');
            } else {
                $session = 'siang';
                $sessionLabel = 'Sesi Siang (13:00 - 17:00)';
                $endDate = $defaultDate;
                $numDays = 1;
                $startAt = Carbon::tomorrow()->setTime(13, 0, 0)->format('Y-m-d H:i:s');
                $endAt = Carbon::tomorrow()->setTime(17, 0, 0)->format('Y-m-d H:i:s');
            }

            $draft = [
                'room_id' => $this->room->id,
                'room_name' => $this->room->name,
                'category' => $this->room->category->name,
                'category_scheme' => $scheme,
                'start_date' => $defaultDate,
                'end_date' => $endDate,
                'number_of_days' => $numDays,
                'date' => $defaultDate,
                'session' => $session,
                'session_label' => $sessionLabel,
                'base_price' => $this->room->base_price,
                'session_extra' => 0,
                'selected_addons' => [],
                'addon_total' => 0,
                'grand_total' => $this->room->base_price,
                'start_at' => $startAt,
                'end_at' => $endAt,
            ];
            Session::put('booking_draft', $draft);
        }

        $this->bookingDraft = $draft;
        $this->selectedDate = $draft['date'] ?? Carbon::tomorrow()->format('Y-m-d');
        $this->startDate = $draft['start_date'] ?? Carbon::tomorrow()->format('Y-m-d');
        $this->endDate = $draft['end_date'] ?? Carbon::tomorrow()->format('Y-m-d');
        $this->numberOfDays = $draft['number_of_days'] ?? 1;
        $this->selectedSession = $draft['session'] ?? '';
        $this->selectedAddons = $draft['selected_addons'] ?? [];
        $this->hourCount = $draft['hour_count'] ?? 1;
        $this->sessionExtra = $draft['session_extra'] ?? 0;
        $this->addonTotal = $draft['addon_total'] ?? 0;
        $this->grandTotal = $draft['grand_total'] ?? $this->calculateGrandTotal();

    }

    public function updatedRoomLayout(string $value): void
    {
        $this->tableArrangement = $value;
    }

    public function updatedTableArrangement(string $value): void
    {
        $this->roomLayout = $value;
    }

    protected function calculateGrandTotal(): int
    {
        $basePrice = $this->room->base_price;
        $total = 0;

        if ($this->isGuestHouse()) {
            $total = $basePrice * $this->numberOfDays;
        } elseif ($this->isEventHall()) {
            $total = $basePrice * $this->numberOfDays;
        } elseif ($this->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            $duration = ($this->selectedSession === 'hourly') ? $this->hourCount : ($blocks[$this->selectedSession]['duration_hours'] ?? 4);
            $total = $basePrice * $duration * $this->numberOfDays;
        }

        $total += $this->sessionExtra;
        $total += $this->addonTotal;

        return $total;
    }

    public function updatedHourCount(): void
    {
        $this->grandTotal = $this->calculateGrandTotal();
        $this->bookingDraft['grand_total'] = $this->grandTotal;
        $this->bookingDraft['hour_count'] = $this->hourCount;
        Session::put('booking_draft', $this->bookingDraft);
    }

    public function updatedGuestCount(): void
    {
        if ($this->guestCount === null) {
            return;
        }

        if ($this->guestCount > $this->room->capacity_max) {
            $this->guestCount = $this->room->capacity_max;
        }
        if ($this->guestCount < 1) {
            $this->guestCount = 1;
        }
    }

    protected function rules(): array
    {
        $rules = [
            'custName' => 'required|min:3|max:100',
            'custPhone' => 'required|min:9|max:20',
            'custEmail' => 'required|email|max:100',
            'guestCount' => 'required|integer|min:1|max:' . ($this->room->capacity_max ?? 1000),
            'specialNotes' => 'nullable|string|max:500',
        ];

        if ($this->isGuestHouse()) {
            $rules['custNik'] = 'required|string|min:16|max:20';
            $rules['stayPurpose'] = 'required|string';
            $rules['bedPreference'] = 'required|string';
            $rules['checkInEstimate'] = 'required|string';
        } elseif ($this->isMeetingRoom()) {
            $rules['custCompany'] = 'required|string|min:2|max:100';
            $rules['eventName'] = 'required|string|min:3|max:150';
            $rules['eventType'] = 'required|string';
            $rules['tableArrangement'] = 'required|string';
            $rules['custNik'] = 'nullable|string|max:20';
        } else {
            $rules['custNik'] = 'required|string|min:16|max:20';
            $rules['eventName'] = 'required|string|min:3|max:150';
            $rules['eventType'] = 'required|string';
            $rules['tableArrangement'] = 'required|string';
            $rules['vendorNotes'] = 'nullable|string|max:500';
            $rules['custCompany'] = 'nullable|string|max:100';
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'custName.required' => 'Nama lengkap wajib diisi sesuai KTP.',
            'custName.min' => 'Nama lengkap minimal 3 karakter.',
            'custPhone.required' => 'Nomor WhatsApp / HP aktif wajib diisi.',
            'custPhone.min' => 'Nomor WhatsApp tidak valid (minimal 9 digit).',
            'custEmail.required' => 'Alamat email wajib diisi untuk pengiriman e-voucher & invoice.',
            'custEmail.email' => 'Format alamat email tidak valid.',
            'custNik.required' => 'Nomor NIK KTP wajib diisi untuk verifikasi identitas resmi.',
            'custNik.min' => 'Nomor NIK KTP minimal 16 digit.',
            'custCompany.required' => 'Nama Perusahaan / Instansi / Komunitas wajib diisi.',
            'guestCount.required' => 'Jumlah tamu / hadirin wajib diisi.',
            'guestCount.min' => 'Jumlah tamu minimal 1 orang.',
            'guestCount.max' => 'Jumlah tamu melebihi kapasitas maksimal ruangan (' . ($this->room->capacity_max ?? 0) . ' orang).',
            'eventName.required' => $this->isMeetingRoom() ? 'Agenda / Nama rapat wajib diisi.' : 'Nama atau tema acara wajib diisi.',
            'eventType.required' => 'Pilih kategori jenis pertemuan / acara.',
            'tableArrangement.required' => 'Pilih konfigurasi tata letak meja dan kursi.',
            'stayPurpose.required' => 'Pilih tujuan menginap.',
            'bedPreference.required' => 'Pilih preferensi ranjang dan kamar.',
            'checkInEstimate.required' => 'Pilih perkiraan waktu check-in.',
        ];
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

    public function submitForm(): void
    {
        if (! auth()->check()) {
            session()->put('url.intended', route('booking.form', $this->room->id));
            $this->redirectRoute('login');
            return;
        }

        if (empty($this->tableArrangement) && !empty($this->roomLayout)) {
            $this->tableArrangement = $this->roomLayout;
        }

        $this->validate();

        if ($this->isGuestHouse()) {
            $typeData = [
                'booking_type' => 'guest_house',
                'type_label' => 'Guest House (Penginapan)',
                'nik' => trim($this->custNik),
                'stay_purpose' => $this->stayPurpose,
                'bed_preference' => $this->bedPreference,
                'check_in_estimate' => $this->checkInEstimate,
                'guest_count' => $this->guestCount,
                'special_notes' => trim($this->specialNotes),
            ];
            $formattedNotes = "GUEST HOUSE: {$this->stayPurpose} | {$this->guestCount} Tamu | Setup: {$this->bedPreference} | Est. Tiba: {$this->checkInEstimate} | NIK: {$this->custNik}";
            if (!empty($this->specialNotes)) {
                $formattedNotes .= " | Catatan: {$this->specialNotes}";
            }
            $durationHours = $this->numberOfDays * 24;
            $tableArrangement = null;
        } elseif ($this->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            $durationHours = ($this->selectedSession === 'hourly') ? $this->hourCount : ($blocks[$this->selectedSession]['duration_hours'] ?? 4);

            $typeData = [
                'booking_type' => 'meeting_room',
                'type_label' => 'Meeting Room (Ruang Rapat)',
                'company_name' => trim($this->custCompany),
                'meeting_title' => trim($this->eventName),
                'meeting_type' => $this->eventType,
                'participant_count' => $this->guestCount,
                'table_arrangement' => $this->tableArrangement,
                'table_arrangement_label' => $this->getTableArrangementLabel($this->tableArrangement),
                'duration_hours' => $durationHours,
                'session_label' => $this->bookingDraft['session_label'] ?? $this->selectedSession,
                'it_requirements' => $this->itRequirements,
                'special_notes' => trim($this->specialNotes),
            ];
            $formattedNotes = "MEETING ROOM: {$this->custCompany} - {$this->eventName} | {$this->guestCount} Peserta | Layout: {$this->getTableArrangementLabel($this->tableArrangement)} | Durasi: {$durationHours} Jam";
            if (!empty($this->specialNotes)) {
                $formattedNotes .= " | Catatan: {$this->specialNotes}";
            }
            $tableArrangement = $this->tableArrangement;
        } else {
            $sessions = config('booking.event_hall_sessions', []);
            $durationHours = ($this->selectedSession === 'full_day') ? 14 : 4;

            $typeData = [
                'booking_type' => 'event_hall',
                'type_label' => 'Event Hall (Gedung Serbaguna)',
                'nik' => trim($this->custNik),
                'event_name' => trim($this->eventName),
                'event_type' => $this->eventType,
                'guest_count' => $this->guestCount,
                'table_arrangement' => $this->tableArrangement,
                'table_arrangement_label' => $this->getTableArrangementLabel($this->tableArrangement),
                'session_type' => $this->selectedSession,
                'session_label' => $this->bookingDraft['session_label'] ?? $this->selectedSession,
                'vendor_notes' => trim($this->vendorNotes),
                'special_notes' => trim($this->specialNotes),
            ];
            $formattedNotes = "EVENT HALL: {$this->eventName} ({$this->eventType}) | {$this->guestCount} Hadirin | Layout: {$this->getTableArrangementLabel($this->tableArrangement)} | Sesi: " . ($this->bookingDraft['session_label'] ?? $this->selectedSession);
            if (!empty($this->vendorNotes)) {
                $formattedNotes .= " | Vendor: {$this->vendorNotes}";
            }
            if (!empty($this->specialNotes)) {
                $formattedNotes .= " | Catatan: {$this->specialNotes}";
            }
            $tableArrangement = $this->tableArrangement;
        }

        $completeData = array_merge($this->bookingDraft, [
            'booking_code' => 'MM-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
            'room_id' => $this->room->id,
            'room_name' => $this->room->name,
            'category' => $this->room->category->name,
            'category_scheme' => $this->room->getSchemeValue(),
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'number_of_days' => $this->numberOfDays,
            'session' => $this->selectedSession,
            'session_label' => $this->bookingDraft['session_label'] ?? $this->selectedSession,
            'duration_hours' => $durationHours,
            'table_arrangement' => $tableArrangement,
            'customer' => [
                'name' => trim($this->custName),
                'phone' => trim($this->custPhone),
                'email' => trim($this->custEmail),
                'company' => trim($this->custCompany),
                'nik' => trim($this->custNik),
            ],
            'type_data' => $typeData,
            'notes' => $formattedNotes,
            'created_at' => now()->toISOString(),
        ]);

        Session::put('mmBookingComplete', $completeData);
        Session::put('current_booking_code', $completeData['booking_code']);

        $this->redirectRoute('booking.confirm', $this->room->id);
    }

    public function render()
    {
        return view('livewire.user.booking-form', [
            'room' => $this->room,
            'bookingDraft' => $this->bookingDraft,
            'isGuestHouse' => $this->isGuestHouse(),
            'isMeetingRoom' => $this->isMeetingRoom(),
            'isEventHall' => $this->isEventHall(),
        ]);
    }
}
