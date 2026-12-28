<div class="space-y-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Omzet</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>
            <h3 class="text-xl sm:text-2xl font-black text-mm-navy tracking-tight break-words">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Dari {{ $totalBookings }} booking lunas</p>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Booking</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
            <h3 class="text-xl sm:text-2xl font-black text-mm-navy tracking-tight">{{ $totalBookings }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Booking terkonfirmasi & lunas</p>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Rata-rata Durasi</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
            <h3 class="text-xl sm:text-2xl font-black text-mm-navy tracking-tight">{{ $avgDuration }} jam</h3>
            <p class="text-[11px] text-slate-400 mt-2">Per booking</p>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm relative overflow-hidden min-w-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Unit Terfavorit</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-trophy"></i>
                </div>
            </div>
            <h3 class="text-xl sm:text-2xl font-black text-mm-navy tracking-tight truncate">{{ $topRoom ?? '-' }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Paling banyak dipesan</p>
        </div>
    </div>

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex lg:flex-wrap lg:items-center gap-3 flex-1 min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2">
                <label for="report-date-from" class="text-xs font-semibold text-slate-500 whitespace-nowrap">Dari:</label>
                <input id="report-date-from" type="date" wire:model.live="dateFrom" class="w-full lg:w-auto px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2">
                <label for="report-date-to" class="text-xs font-semibold text-slate-500 whitespace-nowrap">Sampai:</label>
                <input id="report-date-to" type="date" wire:model.live="dateTo" class="w-full lg:w-auto px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2">
                <span class="text-xs font-semibold text-slate-500 sm:hidden">Kategori:</span>
                <select aria-label="Filter kategori" wire:model.live="categoryFilter" class="w-full lg:w-auto px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center lg:shrink-0">
            <button type="button" wire:click="exportCsv" wire:loading.attr="disabled" wire:target="exportCsv" class="w-full lg:w-auto justify-center px-4 py-2.5 bg-mm-blue hover:bg-mm-navy disabled:opacity-60 disabled:cursor-wait text-white text-xs font-bold rounded-xl transition-colors flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-file-csv" wire:loading.remove wire:target="exportCsv"></i>
                <i class="fa-solid fa-spinner fa-spin" wire:loading wire:target="exportCsv"></i>
                <span wire:loading.remove wire:target="exportCsv">Ekspor CSV</span>
                <span wire:loading wire:target="exportCsv">Menyiapkan CSV...</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Mobile Card View --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($bookings as $booking)
                <div wire:key="mobile-report-{{ $booking->id }}" class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-mono font-bold text-mm-navy block truncate">{{ $booking->booking_code }}</span>
                            <div class="text-sm font-bold text-slate-800 truncate mt-0.5">{{ $booking->customer->name }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ $booking->customer->email }}</div>
                        </div>
                        <span class="text-xs text-slate-400 whitespace-nowrap shrink-0">{{ $booking->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="inline-flex items-center px-2 py-0.5 rounded font-medium bg-slate-100 text-slate-600 shrink-0">{{ $booking->room->category->name }}</span>
                            <span class="font-medium text-slate-700 truncate">{{ $booking->room->name }}</span>
                        </div>
                        <span class="font-bold text-mm-navy whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($booking->details->isNotEmpty())
                        <div class="text-xs text-slate-500 break-words">
                            <span class="text-slate-400">Paket:</span> {{ $booking->details->pluck('package.name')->implode(', ') }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-slate-400">Tidak ada data booking</div>
            @endforelse
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full min-w-[780px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori / Ruangan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Check-in / Check-out</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Paket</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                    <tr wire:key="table-report-{{ $booking->id }}" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-sm font-mono text-mm-navy whitespace-nowrap">{{ $booking->booking_code }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $booking->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">
                            <div class="font-medium">{{ $booking->customer->name }}</div>
                            <div class="text-xs text-slate-400">{{ $booking->customer->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600">{{ $booking->room->category->name }}</span>
                            <div class="mt-1 font-medium">{{ $booking->room->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">
                            @if($booking->check_in_at)
                            {{ $booking->check_in_at->format('d M Y H:i') }}
                            @if($booking->check_out_at)
                            <br><span class="text-xs text-slate-400">{{ $booking->check_out_at->format('d M Y H:i') }}</span>
                            @endif
                            @else
                            <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-700 whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $booking->details->pluck('package.name')->implode(', ') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada data booking</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-100 overflow-x-auto">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
