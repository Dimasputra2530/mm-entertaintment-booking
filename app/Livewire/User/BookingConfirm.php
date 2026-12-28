<?php

namespace App\Livewire\User;

use App\Models\Customer;
use App\Models\Package;
use App\Models\Room;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class BookingConfirm extends Component
{
    public ?Room $room = null;
    public array $bookingData = [];
    public bool $agreeTerms = false;
    public int $timeLeft = 900; // 15 minutes in seconds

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

        $this->bookingData = Session::get('mmBookingComplete', []);

        if (empty($this->bookingData) || ($this->bookingData['room_id'] ?? null) !== $this->room->id) {
            $this->redirectRoute('booking.form', $this->room->id);
        }
    }

    public function updatedAgreeTerms(): void
    {
    }

    public function goToPayment(): void
    {
        if (! $this->agreeTerms) {
            $this->dispatch('notify', type: 'error', message: 'Anda harus menyetujui syarat & ketentuan reservasi terlebih dahulu.');
            return;
        }

        if (! auth()->check()) {
            Session::put('url.intended', route('booking.form', $this->room->id));
            $this->redirectRoute('login');
            return;
        }

        try {
            $customerData = $this->bookingData['customer'] ?? [];
            $typeData = $this->bookingData['type_data'] ?? [];
            $startDate = $this->bookingData['start_date'] ?? Carbon::tomorrow()->format('Y-m-d');
            $endDate = $this->bookingData['end_date'] ?? $startDate;
            $numberOfDays = (int)($this->bookingData['number_of_days'] ?? 1);
            $sessionType = $this->bookingData['session'] ?? null;
            $durationHours = (int)($this->bookingData['duration_hours'] ?? ($this->isGuestHouse() ? $numberOfDays * 24 : 4));
            $tableArrangement = $this->bookingData['table_arrangement'] ?? null;

            if (!empty($this->bookingData['start_at']) && !empty($this->bookingData['end_at'])) {
                $startAt = Carbon::parse($this->bookingData['start_at']);
                $endAt = Carbon::parse($this->bookingData['end_at']);
            } elseif ($this->isGuestHouse()) {
                $startAt = Carbon::parse($startDate)->setTime(14, 0, 0);
                $endAt = Carbon::parse($endDate)->setTime(12, 0, 0);
            } elseif ($this->isMeetingRoom()) {
                $startAt = Carbon::parse($startDate)->setTime(9, 0, 0);
                $endAt = $startAt->copy()->addHours($durationHours);
            } else {
                $sessions = config('booking.event_hall_sessions', []);
                $sessionInfo = $sessions[$sessionType] ?? ['start' => '13:00', 'end' => '17:00'];
                $startParts = explode(':', $sessionInfo['start']);
                $endParts = explode(':', $sessionInfo['end']);
                $startAt = Carbon::parse($startDate)->setTime((int)$startParts[0], (int)$startParts[1], 0);
                $endAt = Carbon::parse($startDate)->setTime((int)$endParts[0], (int)$endParts[1], 0);
            }

            $customer = Customer::firstOrCreate(
                ['email' => $customerData['email'] ?? 'tamu@mmentertainment.id'],
                [
                    'name' => $customerData['name'] ?? 'Tamu MM',
                    'phone' => $customerData['phone'] ?? '08123456789',
                    'user_id' => auth()->id(),
                    'identity_no' => $customerData['nik'] ?? null,
                    'city' => 'Indramayu',
                ]
            );

            if (!empty($customerData['nik']) && empty($customer->identity_no)) {
                $customer->update(['identity_no' => $customerData['nik']]);
            }

            $packages = [];
            $basePrice = (int)($this->bookingData['base_price'] ?? $this->room->base_price);
            $sessionExtra = (int)($this->bookingData['session_extra'] ?? 0);
            $grandTotal = (int)($this->bookingData['grand_total'] ?? ($basePrice * $numberOfDays + $sessionExtra));

            $basePkg = $this->room->packages()->where('type', 'base')->first();
            if ($basePkg) {
                $packages[] = [
                    'package_id' => $basePkg->id,
                    'item_type' => 'base',
                    'unit_price' => $basePrice + $sessionExtra,
                    'quantity' => $numberOfDays,
                    'subtotal' => ($basePrice * $numberOfDays) + $sessionExtra,
                    'time_slot_label' => $this->bookingData['session_label'] ?? 'Sewa Pokok',
                ];
            }

            if (!empty($this->bookingData['selected_addons'])) {
                $addons = Package::whereIn('id', $this->bookingData['selected_addons'])->get();
                foreach ($addons as $addon) {
                    $packages[] = [
                        'package_id' => $addon->id,
                        'item_type' => 'addon',
                        'unit_price' => $addon->price,
                        'quantity' => 1,
                        'subtotal' => $addon->price,
                        'time_slot_label' => $addon->name,
                    ];
                }
            }

            $bookingPayload = [
                'booking_code' => $this->bookingData['booking_code'] ?? ('MM-' . date('Ymd') . '-' . strtoupper(Str::random(5))),
                'customer_id' => $customer->id,
                'room_id' => $this->room->id,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'check_in_at' => $startAt,
                'check_out_at' => $endAt,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'session_type' => $sessionType,
                'duration_hours' => $durationHours,
                'table_arrangement' => $tableArrangement,
                'number_of_days' => $numberOfDays,
                'booking_details' => $typeData,
                'total_amount' => $grandTotal,
                'notes' => $this->bookingData['notes'] ?? null,
                'packages' => $packages,
            ];

            $booking = app(BookingService::class)->createBooking($bookingPayload);

            Session::put('current_booking_code', $booking->booking_code);
            $this->redirectRoute('payment.status', $booking->booking_code);

        } catch (\Throwable $e) {
            $this->dispatch('notify', type: 'error', message: 'Gagal membuat reservasi: ' . $e->getMessage());
        }
    }

    public function goBackToForm(): void
    {
        $this->redirectRoute('booking.form', $this->room->id);
    }

    public function copyBookingCode(): void
    {
        $code = $this->bookingData['booking_code'] ?? '';
        $this->dispatch('copy-code', code: $code);
    }

    public function render()
    {
        $basePrice = (int)($this->bookingData['base_price'] ?? $this->room->base_price);
        $sessionExtra = (int)($this->bookingData['session_extra'] ?? 0);
        $addonTotal = (int)($this->bookingData['addon_total'] ?? 0);
        $grandTotal = (int)($this->bookingData['grand_total'] ?? ($basePrice * ($this->bookingData['number_of_days'] ?? 1) + $sessionExtra + $addonTotal));

        return view('livewire.user.booking-confirm', [
            'room' => $this->room,
            'bookingData' => $this->bookingData,
            'typeData' => $this->bookingData['type_data'] ?? [],
            'basePrice' => $basePrice,
            'sessionExtra' => $sessionExtra,
            'addonTotal' => $addonTotal,
            'grandTotal' => $grandTotal,
            'isGuestHouse' => $this->isGuestHouse(),
            'isMeetingRoom' => $this->isMeetingRoom(),
            'isEventHall' => $this->isEventHall(),
        ]);
    }
}
