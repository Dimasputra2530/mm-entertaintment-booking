@php
    $today = now()->startOfDay();
    $tomorrow = now()->addDay()->startOfDay();
    $totalRevenue = \App\Models\Booking::where('status', 'Dikonfirmasi')
        ->whereBetween('created_at', [$today, $tomorrow])
        ->sum('total_amount');
    $activeBookings = \App\Models\Booking::whereIn('status', ['Menunggu Pembayaran', 'Dikonfirmasi'])->count();
    $occupiedUnits = \App\Models\Booking::where('status', 'Dikonfirmasi')->count();
    $totalUnits = \App\Models\Room::count();
    $occupancyRate = $totalUnits ? round(($occupiedUnits / $totalUnits) * 100) : 0;
    $upcomingExpiring = \App\Models\Booking::where('status', 'Menunggu Pembayaran')
        ->where('expires_at', '<', now()->addMinutes(30))
        ->count();
    $recentBookings = \App\Models\Booking::latest()->take(5)->get();
@endphp

<div class="space-y-6 sm:space-y-8">

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pendapatan (Bln Ini)</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>
            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                <h3 class="text-xl sm:text-2xl font-black text-mm-navy tracking-tight break-words">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                <span class="text-[11px] font-bold text-emerald-600 flex items-center whitespace-nowrap">
                    <i class="fa-solid fa-arrow-trend-up mr-0.5"></i> Lunas
                </span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Akumulasi dari booking terkonfirmasi lunas</p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Reservasi Aktif</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                <h3 class="text-xl sm:text-2xl font-black text-mm-navy tracking-tight">{{ $activeBookings }}</h3>
                <span class="text-[11px] font-bold text-slate-400">Transaksi</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Booking berstatus Menunggu Bayar & Dikonfirmasi</p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-mm-blue"></div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Okupansi Hari Ini</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-building-circle-check"></i>
                </div>
            </div>
            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                <h3 class="text-xl sm:text-2xl font-black text-mm-navy tracking-tight">{{ $occupancyRate }}%</h3>
                <span class="text-[11px] font-bold text-slate-400 whitespace-nowrap">{{ $occupiedUnits }} / {{ $totalUnits }} Unit</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Ketersediaan real-time seluruh kategori</p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-purple-500"></div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Perlu Tindakan</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                <h3 class="text-xl sm:text-2xl font-black text-amber-600 tracking-tight">{{ $upcomingExpiring }}</h3>
                <span class="text-[11px] font-bold text-slate-400">Booking Menunggu</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Menunggu pembayaran sebelum kedaluwarsa</p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500"></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-200/80 flex items-center justify-between gap-3">
            <h3 class="text-base sm:text-lg font-bold text-mm-navy">5 Booking Terbaru</h3>
            <a href="{{ route('admin.bookings') }}" class="text-xs font-bold text-mm-blue hover:underline whitespace-nowrap">Lihat Semua</a>
        </div>

        {{-- Mobile Card List --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($recentBookings as $booking)
                <div wire:key="mobile-recent-{{ $booking->id }}" class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-mono font-bold text-mm-navy block truncate">{{ $booking->booking_code }}</span>
                            <span class="text-sm font-semibold text-slate-800 block truncate mt-0.5">{{ $booking->customer->name }}</span>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium shrink-0 {{ $booking->status->badgeClass() }}">
                            {{ $booking->status->label() }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                        <span class="truncate">{{ $booking->room->name }}</span>
                        <span class="font-bold text-slate-800 whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-end pt-1">
                        <button wire:click="openDetail({{ $booking->id }})" class="px-3 py-1.5 bg-blue-50 text-mm-blue rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">Detail</button>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-400">Belum ada booking terbaru</div>
            @endforelse
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full min-w-[640px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Ruangan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recentBookings as $booking)
                    <tr wire:key="table-recent-{{ $booking->id }}" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-sm font-mono text-mm-navy whitespace-nowrap">{{ $booking->booking_code }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $booking->customer->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $booking->room->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $booking->status->badgeClass() }}">
                                {{ $booking->status->label() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-700 whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button wire:click="openDetail({{ $booking->id }})" class="text-xs font-bold text-mm-blue hover:underline">Detail</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($showDetailModal && $selectedBooking)
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm" wire:click="closeDetail">
        <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" wire:click="$event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-3 sticky top-0 bg-white z-10">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-bold text-mm-navy">Detail Booking</h3>
                    <span class="text-xs text-slate-400 block truncate">Kode: <strong class="font-mono text-mm-blue">{{ $selectedBooking->booking_code }}</strong></span>
                </div>
                <button wire:click="closeDetail" class="text-slate-400 hover:text-slate-600 text-xl p-1 shrink-0" aria-label="Tutup">&times;</button>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
                @php($details = $selectedBooking->booking_details ?? [])
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-xs text-slate-400">Status Reservasi</span><br>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $selectedBooking->status->badgeClass() }}">
                            {{ $selectedBooking->status->label() }}
                        </span>
                    </div>
                    <div><span class="text-xs text-slate-400">Status Pembayaran</span><br>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $selectedBooking->payment?->payment_status === \App\Enums\PaymentStatus::PAID ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $selectedBooking->payment?->payment_status->value ?? 'Belum Ada' }}
                        </span>
                    </div>
                    <div><span class="text-xs text-slate-400">Dibuat Pada</span><br><span class="font-medium text-slate-700">{{ $selectedBooking->created_at->format('d M Y H:i') }}</span></div>
                    <div><span class="text-xs text-slate-400">Batas Kedaluwarsa</span><br><span class="font-medium text-slate-700">{{ $selectedBooking->expires_at?->format('d M Y H:i') ?? '-' }}</span></div>
                    <div><span class="text-xs text-slate-400">Nama Pelanggan</span><br><strong class="text-slate-800 break-words">{{ $selectedBooking->customer->name }}</strong></div>
                    <div><span class="text-xs text-slate-400">Kontak WhatsApp / Telp</span><br><span class="text-slate-700">{{ $selectedBooking->customer->phone ?? '-' }}</span></div>
                    <div><span class="text-xs text-slate-400">Email</span><br><span class="text-slate-700 break-all">{{ $selectedBooking->customer->email }}</span></div>
                    <div><span class="text-xs text-slate-400">Ruangan / Venue</span><br><strong class="text-mm-navy">{{ $selectedBooking->room->name }}</strong> ({{ $selectedBooking->room->category->name }})</div>
                    <div class="sm:col-span-2">
                        <span class="text-xs text-slate-400">Jadwal Reservasi</span><br>
                        @if($selectedBooking->room->isGuestHouse())
                            <span class="font-bold text-slate-800">{{ $selectedBooking->check_in_at?->format('d M Y (14:00)') }} s/d {{ $selectedBooking->check_out_at?->format('d M Y (12:00)') }}</span>
                            <span class="text-xs text-emerald-600 font-bold block">({{ $selectedBooking->number_of_days ?? 1 }} Malam Menginap)</span>
                        @else
                            <span class="font-bold text-slate-800">{{ $selectedBooking->start_date?->format('d M Y') ?: $selectedBooking->check_in_at?->format('d M Y') }}</span>
                            <span class="text-xs text-mm-blue font-bold block">{{ strtoupper($selectedBooking->session_type ?? 'STANDAR') }} ({{ $selectedBooking->duration_hours ?? 4 }} Jam)</span>
                        @endif
                    </div>
                    <div class="sm:col-span-2 bg-slate-50 border border-slate-100 rounded-2xl p-4">
                        <span class="text-xs font-bold text-mm-blue uppercase tracking-wider block mb-2">
                            Spesifikasi Booking ({{ $selectedBooking->room->category->name }})
                        </span>
                        @if($selectedBooking->room->isGuestHouse())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <div><span class="text-slate-400">Tujuan Menginap:</span> <strong class="text-slate-800 block">{{ $details['stay_purpose'] ?? '-' }}</strong></div>
                                <div><span class="text-slate-400">Jumlah Tamu &amp; Setup:</span> <strong class="text-slate-800 block">{{ $details['guest_count'] ?? 1 }} Orang ({{ $details['bed_preference'] ?? 'Standard' }})</strong></div>
                                <div><span class="text-slate-400">Estimasi Check-in:</span> <span class="font-medium text-slate-700 block">{{ $details['check_in_estimate'] ?? '-' }}</span></div>
                                <div><span class="text-slate-400">NIK KTP Tamu:</span> <span class="font-mono font-medium text-slate-700 block">{{ $details['nik'] ?? ($selectedBooking->customer->identity_no ?? '-') }}</span></div>
                            </div>
                        @elseif($selectedBooking->room->isMeetingRoom())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <div><span class="text-slate-400">Perusahaan / Instansi:</span> <strong class="text-slate-800 block">{{ $details['company_name'] ?? '-' }}</strong></div>
                                <div><span class="text-slate-400">Agenda Rapat:</span> <strong class="text-slate-800 block">{{ $details['meeting_title'] ?? '-' }}</strong></div>
                                <div><span class="text-slate-400">Konfigurasi Meja:</span> <span class="font-medium text-slate-700 block">{{ $details['table_arrangement_label'] ?? ($selectedBooking->table_arrangement ?? '-') }}</span></div>
                                <div><span class="text-slate-400">Peserta Rapat:</span> <span class="font-medium text-slate-700 block">{{ $details['participant_count'] ?? 1 }} Peserta</span></div>
                                @if(!empty($details['it_requirements']))
                                <div class="sm:col-span-2"><span class="text-slate-400">Fasilitas IT:</span> <span class="font-medium text-slate-700">{{ implode(', ', $details['it_requirements']) }}</span></div>
                                @endif
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <div><span class="text-slate-400">Nama / Tema Acara:</span> <strong class="text-slate-800 block">{{ $details['event_name'] ?? '-' }}</strong></div>
                                <div><span class="text-slate-400">Kategori &amp; Hadirin:</span> <strong class="text-slate-800 block">{{ ucfirst($details['event_type'] ?? '-') }} ({{ $details['guest_count'] ?? 0 }} Undangan)</strong></div>
                                <div><span class="text-slate-400">Tata Letak:</span> <span class="font-medium text-slate-700 block">{{ $details['table_arrangement_label'] ?? ($selectedBooking->table_arrangement ?? '-') }}</span></div>
                                <div><span class="text-slate-400">Sesi Waktu:</span> <span class="font-medium text-slate-700 block">{{ $details['session_label'] ?? ($selectedBooking->session_type ?? '-') }}</span></div>
                                @if(!empty($details['vendor_notes']))
                                <div class="sm:col-span-2"><span class="text-slate-400">Vendor Rekanan:</span> <span class="font-medium text-slate-700">{{ $details['vendor_notes'] }}</span></div>
                                @endif
                            </div>
                        @endif
                        @if(!empty($details['special_notes']) || !empty($selectedBooking->notes))
                        <div class="mt-3 pt-3 border-t border-slate-200 text-xs">
                            <span class="text-slate-400 block mb-0.5">Catatan Tambahan:</span>
                            <span class="text-slate-700 italic">{{ $details['special_notes'] ?? $selectedBooking->notes }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="border-t border-slate-100 pt-4">
                    <h4 class="font-semibold text-mm-navy text-sm mb-2">Rincian Paket &amp; Total Tagihan</h4>
                    <div class="space-y-2 text-sm bg-slate-50 p-4 rounded-xl">
                        @forelse($selectedBooking->details as $detail)
                        <div class="flex justify-between gap-3 border-b border-slate-200 pb-2">
                            <span class="min-w-0 break-words">{{ $detail->package->name ?? ($detail->time_slot_label ?? 'Sewa Pokok') }} ({{ $detail->quantity }}x)</span>
                            <span class="font-bold whitespace-nowrap shrink-0">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @empty
                        <div class="flex justify-between gap-3 border-b border-slate-200 pb-2">
                            <span>Sewa Pokok Ruangan</span>
                            <span class="font-bold whitespace-nowrap shrink-0">Rp {{ number_format($selectedBooking->total_amount, 0, ',', '.') }}</span>
                        </div>
                        @endforelse
                        <div class="flex justify-between gap-3 pt-2 font-black text-base text-mm-navy">
                            <span>Total Pembayaran</span>
                            <span class="whitespace-nowrap">Rp {{ number_format($selectedBooking->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end pt-4 border-t border-slate-100">
                    <button wire:click="closeDetail" class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
