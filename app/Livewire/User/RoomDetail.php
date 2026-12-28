<?php

namespace App\Livewire\User;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Room;
use App\Models\ScheduleBlock;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class RoomDetail extends Component
{
    public ?Room $room = null;
    public string $calendarMonth = '';
    public string $selectedDate = '';
    public string $startDate = '';
    public string $endDate = '';
    public bool $selectingCheckIn = true;
    public int $numberOfDays = 1;
    public string $selectedSession = '';
    public int $hourCount = 1;
    public array $selectedAddons = [];
    public int $sessionExtra = 0;

    protected $queryString = [
        'selectedDate', 'startDate', 'endDate', 'numberOfDays', 'selectedSession', 'selectedAddons', 'sessionExtra'
    ];

    public function mount(Room $room): void
    {
        $this->room = $room->load([
            'category',
            'facilities',
            'packages' => fn ($q) => $q->where('packages.is_active', true),
            'galleries' => fn ($q) => $q->orderBy('order_no'),
            // shortcut: detail shows only 10 latest reviews, add pagination if review volume requires it.
            'publishedReviews' => fn ($q) => $q->with('customer')->latest()->limit(10),
        ]);
        $this->room->loadCount('publishedReviews')->loadAvg('publishedReviews', 'rating');

        $this->calendarMonth = Carbon::tomorrow()->format('Y-m');

        if ($this->isGuestHouse()) {
            if (empty($this->startDate)) {
                $this->startDate = Carbon::tomorrow()->format('Y-m-d');
            }
            if (empty($this->endDate)) {
                $this->endDate = Carbon::tomorrow()->addDay()->format('Y-m-d');
            }
            $this->selectedSession = 'per_malam';
        } else {
            if (empty($this->startDate)) {
                $this->startDate = Carbon::tomorrow()->format('Y-m-d');
            }
            if (empty($this->endDate)) {
                $this->endDate = $this->startDate;
            }

            if ($this->isEventHall()) {
                $this->selectedSession = 'siang';
            } elseif ($this->isMeetingRoom()) {
                $this->selectedSession = 'half_day';
            }
        }

        $this->selectedDate = $this->startDate;
        $this->calculateNumberOfDays();
        $this->updateSessionExtra();
    }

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

    public function prevMonth(): void
    {
        $this->calendarMonth = Carbon::createFromFormat('Y-m', $this->calendarMonth)->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $this->calendarMonth = Carbon::createFromFormat('Y-m', $this->calendarMonth)->addMonth()->format('Y-m');
    }

    public function selectDate(string $date): void
    {
        $today = Carbon::today()->format('Y-m-d');
        if ($date < $today) {
            $this->dispatch('notify', type: 'error', message: 'Tanggal sudah lewat dan tidak dapat dipilih.');
            return;
        }

        $calData = $this->calendarData;
        if (in_array($date, $calData['blocked'])) {
            $this->dispatch('notify', type: 'error', message: 'Tanggal ini diblokir oleh manajemen venue.');
            return;
        }

        if (in_array($date, $calData['booked']) && !$this->isGuestHouse()) {
            $this->dispatch('notify', type: 'error', message: 'Seluruh jadwal di tanggal ini sudah penuh terisi.');
            return;
        }

        if ($this->isGuestHouse()) {
            if ($this->selectingCheckIn || $date <= $this->startDate) {
                $this->startDate = $date;
                $this->endDate = Carbon::parse($date)->addDay()->format('Y-m-d');
                $this->selectingCheckIn = false;
            } else {
                $hasBlock = false;
                for ($d = Carbon::parse($this->startDate); $d->lt(Carbon::parse($date)); $d->addDay()) {
                    $dayStr = $d->format('Y-m-d');
                    if (in_array($dayStr, $calData['booked']) || in_array($dayStr, $calData['blocked'])) {
                        $hasBlock = true;
                        break;
                    }
                }
                if ($hasBlock) {
                    $this->dispatch('notify', type: 'error', message: 'Terdapat tanggal yang sudah terisi di antara rentang tanggal menginap pilihan Anda.');
                    $this->startDate = $date;
                    $this->endDate = Carbon::parse($date)->addDay()->format('Y-m-d');
                    $this->selectingCheckIn = false;
                } else {
                    $this->endDate = $date;
                    $this->selectingCheckIn = true;
                }
            }
        } else {
            $this->startDate = $date;
            $this->endDate = $date;

            $bookedSessions = $calData['bookedSessions'][$date] ?? [];
            if (in_array($this->selectedSession, $bookedSessions) || in_array('full_day', $bookedSessions)) {
                $available = array_keys(array_diff_key($this->availableSessions, array_flip($bookedSessions)));
                if (!empty($available)) {
                    $this->selectedSession = $available[0];
                }
            }
        }

        $this->selectedDate = $this->startDate;
        $this->calculateNumberOfDays();
        $this->updateSessionExtra();
    }

    public function selectSession(string $session): void
    {
        $calData = $this->calendarData;
        $bookedSessions = $calData['bookedSessions'][$this->startDate] ?? [];

        if (in_array($session, $bookedSessions) || in_array('full_day', $bookedSessions)) {
            $this->dispatch('notify', type: 'error', message: 'Sesi ini sudah terisi pada tanggal yang Anda pilih. Silakan pilih sesi lainnya.');
            return;
        }

        $this->selectedSession = $session;
        $this->updateSessionExtra();
    }

    protected function updateSessionExtra(): void
    {
        if ($this->isEventHall()) {
            $sessions = config('booking.event_hall_sessions', []);
            $this->sessionExtra = $sessions[$this->selectedSession]['extra_price'] ?? 0;
        } else {
            $this->sessionExtra = 0;
        }
    }

    public function calculateNumberOfDays(): void
    {
        $start = Carbon::parse($this->startDate ?: Carbon::tomorrow());
        $end = Carbon::parse($this->endDate ?: Carbon::tomorrow());

        if ($this->isGuestHouse()) {
            $this->numberOfDays = max(1, (int) $start->diffInDays($end));
        } else {
            $this->numberOfDays = max(1, (int) $start->diffInDays($end) + 1);
        }
    }

    public function toggleAddon(int $packageId): void
    {
        if (in_array($packageId, $this->selectedAddons)) {
            $this->selectedAddons = array_diff($this->selectedAddons, [$packageId]);
        } else {
            $this->selectedAddons[] = $packageId;
        }
    }

    public function getAddonTotalProperty(): int
    {
        return Package::whereIn('id', $this->selectedAddons)->sum('price');
    }

    public function getGrandTotalProperty(): int
    {
        $basePrice = $this->room->base_price;

        if ($this->isGuestHouse()) {
            $basePrice = $basePrice * $this->numberOfDays;
        } elseif ($this->isEventHall()) {
            $basePrice = $basePrice * $this->numberOfDays;
        } elseif ($this->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            $duration = ($this->selectedSession === 'hourly') ? $this->hourCount : ($blocks[$this->selectedSession]['duration_hours'] ?? 4);
            $basePrice = $basePrice * $duration * $this->numberOfDays;
        }

        return $basePrice + $this->sessionExtra + $this->addonTotal;
    }

    public function getAvailableSessionsProperty(): array
    {
        if ($this->isEventHall()) {
            return config('booking.event_hall_sessions', []);
        } elseif ($this->isMeetingRoom()) {
            return config('booking.meeting_room_blocks', []);
        }
        return [];
    }

    public function getCalendarDataProperty(): array
    {
        $month = Carbon::createFromFormat('Y-m', $this->calendarMonth ?: Carbon::tomorrow()->format('Y-m'));
        $monthStart = $month->copy()->startOfMonth()->startOfDay();
        $monthEnd = $month->copy()->endOfMonth()->endOfDay();

        $bookings = Booking::where('room_id', $this->room->id)
            ->where(function ($q) {
                $q->where('status', 'Dikonfirmasi')
                    ->orWhere(function ($q2) {
                        $q2->where('status', 'Menunggu Pembayaran')
                            ->where('expires_at', '>', now());
                    });
            })
            ->where('check_in_at', '<=', $monthEnd)
            ->where('check_out_at', '>=', $monthStart)
            ->get(['check_in_at', 'check_out_at', 'status', 'session_type']);

        $scheduleBlocks = ScheduleBlock::where('room_id', $this->room->id)
            ->where('start_at', '<=', $monthEnd)
            ->where('end_at', '>=', $monthStart)
            ->get(['start_at', 'end_at']);

        $bookedDays = [];
        $pendingDays = [];
        $blockedDays = [];
        $partialDays = [];
        $bookedSessions = [];

        foreach ($bookings as $booking) {
            $start = Carbon::parse($booking->check_in_at);
            $end = Carbon::parse($booking->check_out_at);

            if ($this->isGuestHouse()) {
                for ($date = $start->copy(); $date->lt($end->copy()->startOfDay()); $date->addDay()) {
                    $dayStr = $date->format('Y-m-d');
                    if ($booking->status->value === 'Menunggu Pembayaran' || $booking->status === 'Menunggu Pembayaran') {
                        $pendingDays[] = $dayStr;
                    } else {
                        $bookedDays[] = $dayStr;
                    }
                }
            } else {
                for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                    $dayStr = $date->format('Y-m-d');
                    $session = $booking->session_type;

                    if ($session) {
                        $bookedSessions[$dayStr][] = $session;
                    }

                    if ($session === 'full_day' || empty($session)) {
                        if ($booking->status->value === 'Menunggu Pembayaran' || $booking->status === 'Menunggu Pembayaran') {
                            $pendingDays[] = $dayStr;
                        } else {
                            $bookedDays[] = $dayStr;
                        }
                    } else {
                        $partialDays[] = $dayStr;
                    }
                }
            }
        }

        if ($this->isEventHall()) {
            $requiredSessions = ['pagi', 'siang', 'malam'];
            foreach ($bookedSessions as $dayStr => $sessions) {
                if (in_array('full_day', $sessions) || count(array_intersect($requiredSessions, $sessions)) >= 3) {
                    $bookedDays[] = $dayStr;
                }
            }
        }

        foreach ($scheduleBlocks as $block) {
            $start = Carbon::parse($block->start_at);
            $end = Carbon::parse($block->end_at);
            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $blockedDays[] = $date->format('Y-m-d');
            }
        }

        return [
            'booked' => array_values(array_unique($bookedDays)),
            'pending' => array_values(array_unique($pendingDays)),
            'blocked' => array_values(array_unique($blockedDays)),
            'partial' => array_values(array_unique($partialDays)),
            'bookedSessions' => $bookedSessions,
        ];
    }

    public function proceedToForm(): void
    {
        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);

        if ($start->isPast() && !$start->isToday()) {
            $this->dispatch('notify', type: 'error', message: 'Tanggal reservasi tidak boleh di masa lalu.');
            return;
        }

        if ($this->isGuestHouse()) {
            $startAt = $start->copy()->setTime(14, 0, 0);
            $endAt = $end->copy()->setTime(12, 0, 0);
        } elseif ($this->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            $duration = ($this->selectedSession === 'hourly') ? $this->hourCount : ($blocks[$this->selectedSession]['duration_hours'] ?? 4);
            $startAt = $start->copy()->setTime(9, 0, 0);
            $endAt = $startAt->copy()->addHours($duration);
        } else {
            $sessions = config('booking.event_hall_sessions', []);
            $sessionInfo = $sessions[$this->selectedSession] ?? ['start' => '13:00', 'end' => '17:00'];
            $startParts = explode(':', $sessionInfo['start']);
            $endParts = explode(':', $sessionInfo['end']);
            $startAt = $start->copy()->setTime((int)$startParts[0], (int)$startParts[1], 0);
            $endAt = $end->copy()->setTime((int)$endParts[0], (int)$endParts[1], 0);
        }

        $isAvailable = app(AvailabilityService::class)->isAvailable($this->room->id, $startAt, $endAt);
        if (! $isAvailable) {
            $this->dispatch('notify', type: 'error', message: 'Jadwal yang Anda pilih sudah terisi atau diblokir. Silakan pilih tanggal atau sesi lain.');
            return;
        }

        session()->put('booking_draft', [
            'room_id' => $this->room->id,
            'room_name' => $this->room->name,
            'category' => $this->room->category->name,
            'category_scheme' => $this->room->getSchemeValue(),
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'number_of_days' => $this->numberOfDays,
            'date' => $this->startDate,
            'session' => $this->selectedSession,
            'session_label' => $this->getSessionLabel(),
            'base_price' => $this->room->base_price,
            'session_extra' => $this->sessionExtra,
            'selected_addons' => $this->selectedAddons,
            'addon_total' => $this->addonTotal,
            'grand_total' => $this->grandTotal,
            'hour_count' => $this->hourCount,
            'start_at' => $startAt->format('Y-m-d H:i:s'),
            'end_at' => $endAt->format('Y-m-d H:i:s'),
        ]);

        if (! auth()->check()) {
            session()->put('url.intended', route('booking.form', $this->room->id));
            $this->redirectRoute('login');
            return;
        }

        $this->redirectRoute('booking.form', $this->room->id);
    }

    public function getSessionLabel(): string
    {
        if ($this->isEventHall()) {
            $sessions = config('booking.event_hall_sessions', []);
            return $sessions[$this->selectedSession]['label'] ?? $this->selectedSession;
        } elseif ($this->isMeetingRoom()) {
            $blocks = config('booking.meeting_room_blocks', []);
            return $blocks[$this->selectedSession]['label'] ?? $this->selectedSession;
        }
        return 'Per Malam (Check-in 14:00, Check-out 12:00)';
    }

    public function getFacilityIcon(string $name): string
    {
        $n = strtolower($name);
        return match (true) {
            str_contains($n, 'wifi') || str_contains($n, 'wi-fi') => 'wifi',
            str_contains($n, 'ac') || str_contains($n, 'air condition') => 'snowflake',
            str_contains($n, 'sound') || str_contains($n, 'audio') || str_contains($n, 'speaker') => 'volume-high',
            str_contains($n, 'proyektor') || str_contains($n, 'projector') => 'video',
            str_contains($n, 'catering') || str_contains($n, 'katering') => 'utensils',
            str_contains($n, 'parkir') || str_contains($n, 'parking') => 'square-parking',
            str_contains($n, 'lcd') || str_contains($n, 'led') || str_contains($n, 'display') || str_contains($n, 'tv') => 'tv',
            str_contains($n, 'whiteboard') || str_contains($n, 'papan') => 'chalkboard-user',
            str_contains($n, 'genset') => 'bolt-lightning',
            str_contains($n, 'rias') || str_contains($n, 'lounge') || str_contains($n, 'vip') => 'user-tie',
            str_contains($n, 'shower') || str_contains($n, 'mandi') || str_contains($n, 'water heater') => 'shower',
            str_contains($n, 'sarapan') || str_contains($n, 'breakfast') || str_contains($n, 'coffee') => 'mug-hot',
            str_contains($n, 'bed') || str_contains($n, 'kasur') => 'bed',
            str_contains($n, 'kitchen') || str_contains($n, 'dapur') || str_contains($n, 'kulkas') || str_contains($n, 'pantry') => 'kitchen-set',
            str_contains($n, 'living') || str_contains($n, 'sofa') || str_contains($n, 'keluarga') => 'couch',
            str_contains($n, 'panggung') || str_contains($n, 'stage') => 'person-booth',
            default => 'circle-check',
        };
    }

    public function getFacilityTextColor(string $name): string
    {
        $n = strtolower($name);
        return match (true) {
            str_contains($n, 'wifi') || str_contains($n, 'wi-fi') => 'text-emerald-500',
            str_contains($n, 'ac') || str_contains($n, 'air condition') => 'text-cyan-500',
            str_contains($n, 'sound') || str_contains($n, 'audio') => 'text-mm-blue',
            str_contains($n, 'proyektor') || str_contains($n, 'projector') => 'text-indigo-500',
            str_contains($n, 'catering') || str_contains($n, 'sarapan') || str_contains($n, 'coffee') => 'text-amber-500',
            str_contains($n, 'parkir') => 'text-slate-500',
            str_contains($n, 'lcd') || str_contains($n, 'led') || str_contains($n, 'tv') => 'text-purple-500',
            str_contains($n, 'whiteboard') => 'text-slate-600',
            str_contains($n, 'genset') => 'text-amber-600',
            str_contains($n, 'rias') || str_contains($n, 'vip') => 'text-pink-500',
            str_contains($n, 'shower') || str_contains($n, 'water heater') => 'text-blue-500',
            str_contains($n, 'bed') => 'text-pink-600',
            str_contains($n, 'kitchen') || str_contains($n, 'kulkas') => 'text-orange-500',
            str_contains($n, 'living') || str_contains($n, 'sofa') => 'text-purple-600',
            default => 'text-emerald-500',
        };
    }

    public function getFacilityBgColor(string $name): string
    {
        $n = strtolower($name);
        return match (true) {
            str_contains($n, 'wifi') || str_contains($n, 'wi-fi') => 'bg-emerald-100',
            str_contains($n, 'ac') || str_contains($n, 'air condition') => 'bg-cyan-100',
            str_contains($n, 'sound') || str_contains($n, 'audio') => 'bg-blue-100',
            str_contains($n, 'proyektor') || str_contains($n, 'projector') => 'bg-indigo-100',
            str_contains($n, 'catering') || str_contains($n, 'sarapan') || str_contains($n, 'coffee') => 'bg-amber-100',
            str_contains($n, 'parkir') => 'bg-slate-100',
            str_contains($n, 'lcd') || str_contains($n, 'led') || str_contains($n, 'tv') => 'bg-purple-100',
            str_contains($n, 'whiteboard') => 'bg-slate-100',
            str_contains($n, 'genset') => 'bg-amber-100',
            str_contains($n, 'rias') || str_contains($n, 'vip') => 'bg-pink-100',
            str_contains($n, 'shower') || str_contains($n, 'water heater') => 'bg-blue-100',
            str_contains($n, 'bed') => 'bg-pink-100',
            str_contains($n, 'kitchen') || str_contains($n, 'kulkas') => 'bg-orange-100',
            str_contains($n, 'living') || str_contains($n, 'sofa') => 'bg-purple-100',
            default => 'bg-emerald-100',
        };
    }

    public function render()
    {
        return view('livewire.user.room-detail', [
            'room' => $this->room,
            'availableSessions' => $this->availableSessions,
            'calendarData' => $this->calendarData,
            'addonPackages' => $this->room->packages()->where('type', 'addon')->get(),
            'addonTotal' => $this->addonTotal,
            'grandTotal' => $this->grandTotal,
        ]);
    }
}
