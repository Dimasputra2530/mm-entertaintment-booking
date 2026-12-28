<div class="space-y-6">

    @if($canManage)
    <div class="flex justify-end">
        <button type="button" wire:click="create" class="w-full sm:w-auto justify-center bg-mm-blue hover:bg-mm-navy text-white px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 transition-colors shrink-0">
            <i class="fa-solid fa-plus"></i>
            Tambah Reservasi
        </button>
    </div>
    @endif

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col lg:flex-row gap-3 sm:gap-4">
        <div class="flex-1 min-w-0">
            <label for="search" class="sr-only">Cari booking</label>
            <div class="relative">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model.debounce.300ms="search" id="search"
                    class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition"
                    placeholder="Cari kode booking, nama, email...">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex lg:items-center gap-2.5 lg:shrink-0">
            <select wire:model="pendingStatusFilter" class="w-full lg:w-auto px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                <option value="">Semua Status</option>
                @foreach($bookingStatuses as $st)
                    <option value="{{ $st->value }}">{{ $st->label() }}</option>
                @endforeach
            </select>
            <select wire:model="pendingCategoryFilter" class="w-full lg:w-48 px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <button wire:click="applyFilters" class="w-full lg:w-auto px-4 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-semibold rounded-xl transition-colors whitespace-nowrap flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-filter"></i> Tetapkan
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Mobile Card View --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($bookings as $booking)
                <div wire:key="mobile-booking-{{ $booking->id }}" class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-mono font-bold text-mm-navy block truncate">{{ $booking->booking_code }}</span>
                            <div class="text-sm font-bold text-slate-800 truncate mt-0.5">{{ $booking->customer->name }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ $booking->customer->email }}</div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium shrink-0 {{ $booking->status->badgeClass() }}">
                            {{ $booking->status->label() }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-600 shrink-0">{{ $booking->room->category->name }}</span>
                            <span class="font-medium text-slate-700 truncate">{{ $booking->room->name }}</span>
                        </div>
                        <span class="font-bold text-mm-navy whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($booking->check_in_at)
                        <div class="text-xs text-slate-500">
                            <i class="fa-regular fa-clock mr-1 text-slate-400"></i>
                            {{ $booking->check_in_at->format('d M Y H:i') }}
                            @if($booking->check_out_at)
                                &ndash; {{ $booking->check_out_at->format('d M Y H:i') }}
                            @endif
                        </div>
                    @endif
                    <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                        <button wire:click="openDetail({{ $booking->id }})" class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold hover:bg-slate-200 transition-colors">Detail</button>
                        @if($canManage)
                            <button wire:click="edit({{ $booking->id }})" class="px-3 py-1.5 bg-blue-50 text-mm-blue rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">Edit</button>
                            @if(in_array($booking->status->value, ['Menunggu Pembayaran','Dikonfirmasi']))
                                <button wire:click="confirmCancel({{ $booking->id }})" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition-colors">Batal</button>
                            @endif
                        @endif
                    </div>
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
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Kode Booking</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori / Ruangan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Check-in / Check-out</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                    <tr wire:key="table-booking-{{ $booking->id }}" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-sm font-mono text-mm-navy whitespace-nowrap">{{ $booking->booking_code }}</td>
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
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $booking->status->badgeClass() }}">
                                {{ $booking->status->label() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-700 whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <button wire:click="openDetail({{ $booking->id }})" class="text-xs font-bold text-slate-600 hover:text-mm-navy hover:underline">Detail</button>
                                @if($canManage)
                                    <button wire:click="edit({{ $booking->id }})" class="text-xs font-bold text-mm-blue hover:underline">Edit</button>
                                    @if(in_array($booking->status->value, ['Menunggu Pembayaran','Dikonfirmasi']))
                                        <button wire:click="confirmCancel({{ $booking->id }})" class="text-xs font-bold text-red-600 hover:underline">Batal</button>
                                    @endif
                                @endif
                            </div>
                        </td>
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

    {{-- Create / Edit Modal (matching backend BookingForm / BookingConfirm / BookingService schema) --}}
    @if($showFormModal)
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm" wire:click="closeFormModal">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden" wire:click="$event.stopPropagation()">
            <div class="shrink-0 px-5 py-4 sm:px-6 border-b border-slate-100 bg-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center shrink-0">
                        <i class="fa-solid {{ $editingBookingId ? 'fa-pen-to-square' : 'fa-calendar-plus' }}"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-mm-navy truncate">
                            {{ $editingBookingId ? 'Edit Reservasi' : 'Tambah Reservasi Baru' }}
                        </h3>
                        <p class="text-xs text-slate-400 truncate">Field formulir mengikuti skema backend per kategori ruangan.</p>
                    </div>
                </div>
                <button type="button" wire:click="closeFormModal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition-colors shrink-0" aria-label="Tutup">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form wire:submit.prevent="save" class="flex flex-col flex-1 min-h-0">
                <div class="flex-1 min-h-0 overflow-y-auto px-5 py-5 sm:px-6 space-y-5">
                    @if ($errors->any())
                        <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs flex items-start gap-2.5">
                            <i class="fa-solid fa-triangle-exclamation text-rose-500 mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="font-bold block">Periksa kembali input reservasi:</strong>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- 1. Ruangan & Jadwal --}}
                    <div class="space-y-3.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-mm-blue flex items-center gap-2">
                            <i class="fa-solid fa-door-open"></i>
                            <span>Ruangan &amp; Jadwal</span>
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                            <div class="sm:col-span-2 lg:col-span-3">
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ruangan / Venue <span class="text-rose-500">*</span></label>
                                <select wire:model.live="roomId" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    <option value="">Pilih Ruangan</option>
                                    @foreach($rooms as $r)
                                        <option value="{{ $r->id }}">{{ $r->name }} — {{ $r->category->name }} (Rp {{ number_format($r->base_price, 0, ',', '.') }}, maks {{ $r->capacity_max }} org)</option>
                                    @endforeach
                                </select>
                                @error('roomId') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            @if($activeRoom?->isGuestHouse())
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Check-in (14:00) <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model.live="startDate" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('startDate') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Check-out (12:00) <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model.live="endDate" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('endDate') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="sm:col-span-2 lg:col-span-1 flex items-end">
                                    <div class="w-full px-3.5 py-2.5 bg-blue-50/70 border border-blue-100 rounded-xl text-xs font-bold text-mm-blue flex items-center justify-between">
                                        <span>Durasi Menginap</span>
                                        <span>{{ $numberOfDays }} Malam</span>
                                    </div>
                                </div>
                            @elseif($activeRoom?->isMeetingRoom())
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Rapat <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model.live="startDate" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('startDate') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jam Mulai <span class="text-rose-500">*</span></label>
                                    <input type="time" wire:model="checkInTime" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('checkInTime') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Blok Waktu / Sesi <span class="text-rose-500">*</span></label>
                                    <select wire:model.live="selectedSession" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        @foreach(config('booking.meeting_room_blocks', []) as $key => $block)
                                            <option value="{{ $key }}">{{ $block['label'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedSession') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                @if($selectedSession === 'hourly')
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah Jam <span class="text-rose-500">*</span></label>
                                        <input type="number" wire:model.live="hourCount" min="1" max="14" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        @error('hourCount') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                @endif
                            @elseif($activeRoom)
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Acara <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model.live="startDate" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('startDate') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="lg:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sesi Acara <span class="text-rose-500">*</span></label>
                                    <select wire:model.live="selectedSession" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        @foreach(config('booking.event_hall_sessions', []) as $key => $ses)
                                            <option value="{{ $key }}">{{ $ses['label'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedSession') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            @endif
                        </div>

                        @if($addonPackages->isNotEmpty())
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-2">Paket Tambahan (Add-on)</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 max-h-36 overflow-y-auto p-2.5 bg-slate-50/70 border border-slate-200 rounded-xl">
                                    @foreach($addonPackages as $addon)
                                        <label class="flex items-start gap-2.5 p-2 rounded-lg bg-white border border-slate-200/80 cursor-pointer hover:border-mm-blue/50 transition-colors text-xs">
                                            <input type="checkbox" wire:model.live="selectedAddons" value="{{ $addon->id }}" class="mt-0.5 rounded text-mm-blue border-slate-300 shrink-0">
                                            <span class="min-w-0 flex-1">
                                                <span class="font-semibold text-slate-800 block">{{ $addon->name }}</span>
                                                <span class="text-mm-blue font-bold">Rp {{ number_format($addon->price, 0, ',', '.') }} / {{ $addon->unit }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- 2. Data Pemesan --}}
                    <div class="border-t border-slate-100 pt-5 space-y-3.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-mm-blue flex items-center gap-2">
                            <i class="fa-solid fa-user"></i>
                            <span>Data Pemesan</span>
                        </h4>

                        @if(!$editingBookingId && $customers->isNotEmpty())
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ambil dari Pelanggan Terdaftar <span class="text-slate-400 font-normal">(Opsional)</span></label>
                                <select wire:model.live="selectedCustomerId" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    <option value="">-- Input Data Pelanggan Baru / Manual --</option>
                                    @foreach($customers as $cust)
                                        <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->email }} / {{ $cust->phone ?? '-' }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap Sesuai KTP <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="custName" placeholder="Contoh: Budi Pratama" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @error('custName') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. WhatsApp / HP <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="custPhone" placeholder="081234567890" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @error('custPhone') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email <span class="text-rose-500">*</span></label>
                                <input type="email" wire:model="custEmail" placeholder="nama@email.com" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @error('custEmail') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Perusahaan / Instansi
                                    @if($activeRoom?->isMeetingRoom()) <span class="text-rose-500">*</span> @else <span class="text-slate-400 font-normal">(Opsional)</span> @endif
                                </label>
                                <input type="text" wire:model="custCompany" placeholder="Contoh: PT Kreasi Bangsa" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @error('custCompany') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Nomor NIK KTP
                                    @if($activeRoom && ($activeRoom->isGuestHouse() || $activeRoom->isEventHall())) <span class="text-rose-500">*</span> @else <span class="text-slate-400 font-normal">(Opsional)</span> @endif
                                </label>
                                <input type="text" wire:model="custNik" placeholder="16 digit NIK KTP" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @error('custNik') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kota Domisili</label>
                                <input type="text" wire:model="custCity" placeholder="Indramayu" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @error('custCity') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- 3. Spesifikasi Booking sesuai Kategori --}}
                    @if($activeRoom)
                    <div class="border-t border-slate-100 pt-5 space-y-3.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-mm-blue flex items-center gap-2">
                            <i class="fa-solid fa-clipboard-list"></i>
                            <span>Spesifikasi Booking ({{ $activeRoom->category->name }})</span>
                        </h4>

                        @if($activeRoom->isGuestHouse())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tujuan Menginap <span class="text-rose-500">*</span></label>
                                    <select wire:model="stayPurpose" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        <option value="">Pilih tujuan menginap</option>
                                        <option value="Liburan / Istirahat">Liburan / Istirahat Santai</option>
                                        <option value="Keperluan Bisnis / Pekerjaan">Keperluan Bisnis / Perjalanan Dinas</option>
                                        <option value="Transit & Istirahat">Transit &amp; Singgah Sementara</option>
                                        <option value="Acara Keluarga / Pernikahan">Menghadiri Acara Pernikahan / Keluarga</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    @error('stayPurpose') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah Tamu Menginap <span class="text-rose-500">*</span> <span class="text-slate-400 font-normal">(Maks {{ $activeRoom->capacity_max }})</span></label>
                                    <input type="number" wire:model="guestCount" min="1" max="{{ $activeRoom->capacity_max }}" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('guestCount') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Preferensi Ranjang &amp; Kamar <span class="text-rose-500">*</span></label>
                                    <select wire:model="bedPreference" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        <option value="">Pilih preferensi ranjang</option>
                                        <option value="Standard Setup">Standard Setup (Bersih Siap Pakai)</option>
                                        <option value="King / Queen Bed">1 Ranjang Besar (King / Queen Bed)</option>
                                        <option value="Twin Bed">2 Ranjang Terpisah (Twin Bed)</option>
                                        <option value="Kamar Bebas Rokok">Kamar Non-Smoking (Bebas Asap Rokok)</option>
                                    </select>
                                    @error('bedPreference') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Perkiraan Jam Check-in <span class="text-rose-500">*</span></label>
                                    <select wire:model="checkInEstimate" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        <option value="">Pilih perkiraan jam check-in</option>
                                        <option value="14:00 - 17:00">14:00 - 17:00 WIB (Sore)</option>
                                        <option value="17:00 - 20:00">17:00 - 20:00 WIB (Malam)</option>
                                        <option value="Di atas 20:00">Di atas 20:00 WIB (Late Check-in)</option>
                                    </select>
                                    @error('checkInEstimate') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        @elseif($activeRoom->isMeetingRoom())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Agenda / Nama Pertemuan <span class="text-rose-500">*</span></label>
                                    <input type="text" wire:model="eventName" placeholder="Contoh: Rapat Koordinasi Tahunan" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('eventName') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jenis Pertemuan <span class="text-rose-500">*</span></label>
                                    <select wire:model="eventType" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        <option value="">Pilih jenis pertemuan</option>
                                        <option value="corporate">Rapat Internal Manajemen</option>
                                        <option value="presentation">Presentasi Klien &amp; Vendor</option>
                                        <option value="workshop">Workshop &amp; Pelatihan</option>
                                        <option value="seminar">Seminar Eksklusif / FGD</option>
                                    </select>
                                    @error('eventType') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah Peserta Rapat <span class="text-rose-500">*</span> <span class="text-slate-400 font-normal">(Maks {{ $activeRoom->capacity_max }})</span></label>
                                    <input type="number" wire:model="guestCount" min="1" max="{{ $activeRoom->capacity_max }}" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('guestCount') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tata Letak Meja &amp; Kursi <span class="text-rose-500">*</span></label>
                                    <select wire:model="tableArrangement" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        <option value="">Pilih tata letak</option>
                                        <option value="u_shape">U-Shape (Bentuk U)</option>
                                        <option value="boardroom">Boardroom (Meja Rapat Tengah)</option>
                                        <option value="classroom">Classroom (Meja Berjejer + Catatan)</option>
                                        <option value="theatre">Theatre (Kursi Berjejer)</option>
                                    </select>
                                    @error('tableArrangement') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-2">Kebutuhan IT &amp; Perlengkapan Rapat</label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2 text-xs">
                                        @foreach(['Proyektor & Layar', 'Wireless Mic & Sound', 'Whiteboard & Spidol', 'Koneksi LAN Cepat'] as $itOpt)
                                            <label class="flex items-center gap-2 p-2.5 bg-slate-50/70 rounded-xl border border-slate-200 cursor-pointer hover:border-mm-blue/40 transition-colors">
                                                <input type="checkbox" wire:model="itRequirements" value="{{ $itOpt }}" class="rounded text-mm-blue shrink-0">
                                                <span class="text-slate-700 font-medium">{{ $itOpt }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama / Tema Acara <span class="text-rose-500">*</span></label>
                                    <input type="text" wire:model="eventName" placeholder="Contoh: Resepsi Pernikahan, Seminar Nasional" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('eventName') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jenis / Kategori Acara <span class="text-rose-500">*</span></label>
                                    <select wire:model="eventType" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        <option value="">Pilih jenis acara</option>
                                        <option value="wedding">Pernikahan / Wedding Reception</option>
                                        <option value="corporate">Gathering / Acara Perusahaan</option>
                                        <option value="concert">Konser Musik / Pentas Seni</option>
                                        <option value="seminar">Seminar / Konferensi Akbar</option>
                                        <option value="birthday">Ulang Tahun / Private Party</option>
                                        <option value="graduation">Wisuda / Pelepasan</option>
                                    </select>
                                    @error('eventType') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Estimasi Hadirin <span class="text-rose-500">*</span> <span class="text-slate-400 font-normal">(Maks {{ $activeRoom->capacity_max }})</span></label>
                                    <input type="number" wire:model="guestCount" min="1" max="{{ $activeRoom->capacity_max }}" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('guestCount') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tata Letak Ruangan <span class="text-rose-500">*</span></label>
                                    <select wire:model="tableArrangement" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                        <option value="">Pilih tata letak</option>
                                        <option value="banquet">Banquet Round (Meja Bulat Formal)</option>
                                        <option value="theatre">Theatre Style (Kursi Berjejer)</option>
                                        <option value="classroom">Classroom (Meja Panjang)</option>
                                        <option value="standing">Standing / Cocktail</option>
                                    </select>
                                    @error('tableArrangement') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Vendor Rekanan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                                    <input type="text" wire:model="vendorNotes" placeholder="Contoh: Catering / Dekorasi luar" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @error('vendorNotes') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan Tambahan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            <textarea wire:model="specialNotes" rows="2" placeholder="Permintaan khusus tamu atau catatan internal..." class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition"></textarea>
                            @error('specialNotes') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    @endif

                    {{-- 4. Tagihan & Status --}}
                    <div class="border-t border-slate-100 pt-5 space-y-3.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-mm-blue flex items-center gap-2">
                                <i class="fa-solid fa-money-bill-wave"></i>
                                <span>Tagihan &amp; Status Reservasi</span>
                            </h4>
                            <button type="button" wire:click="recalculateNow" class="text-xs font-bold text-mm-blue hover:text-mm-navy bg-blue-50/70 border border-blue-200 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="fa-solid fa-calculator mr-1"></i> Hitung Otomatis
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Total Tagihan (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" wire:model.live="totalAmount" min="0" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm font-bold text-mm-navy focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @error('totalAmount') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">DP <span class="text-slate-400 font-normal">(Rp, Opsional)</span></label>
                                <input type="number" wire:model.live="downPayment" min="0" placeholder="0" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                @if($remainingAmount !== null)
                                    <span class="text-[11px] text-slate-500 mt-1 block">Sisa: <strong>Rp {{ number_format($remainingAmount, 0, ',', '.') }}</strong></span>
                                @endif
                                @error('downPayment') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Reservasi <span class="text-rose-500">*</span></label>
                                <select wire:model.live="bookingStatus" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @foreach($bookingStatuses as $st)
                                        <option value="{{ $st->value }}">{{ $st->label() }}</option>
                                    @endforeach
                                </select>
                                @error('bookingStatus') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Pembayaran <span class="text-rose-500">*</span></label>
                                <select wire:model="paymentStatus" class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                                    @foreach($paymentStatuses as $ps)
                                        <option value="{{ $ps->value }}">{{ $ps->label() }}</option>
                                    @endforeach
                                </select>
                                @error('paymentStatus') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="shrink-0 px-5 py-3.5 sm:px-6 border-t border-slate-100 bg-slate-50/80 flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
                    <button type="button" wire:click="closeFormModal" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-sm font-bold rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit" wire:loading.attr="disabled" class="w-full sm:w-auto justify-center px-5 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-bold rounded-xl shadow-sm transition-colors flex items-center gap-2 disabled:opacity-60">
                        <span wire:loading.remove wire:target="save">{{ $editingBookingId ? 'Simpan Perubahan' : 'Buat Reservasi' }}</span>
                        <span wire:loading wire:target="save" class="flex items-center gap-2">
                            <i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if($showDetailModal && $selectedBooking)
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm" wire:click="closeDetail">
        <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" wire:click="$event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-3 sticky top-0 bg-white z-10">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-bold text-mm-navy">Detail Booking</h3>
                    <span class="text-xs text-slate-400 block truncate">Kode: <strong class="font-mono text-mm-blue">{{ $selectedBooking->booking_code }}</strong></span>
                </div>
                <button wire:click="closeDetail" class="text-slate-400 hover:text-slate-600 text-xl p-1 shrink-0">&times;</button>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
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
                    <div><span class="text-xs text-slate-400">Batas Kedaluwarsa</span><br><span class="font-medium text-slate-700">{{ $selectedBooking->expires_at ? $selectedBooking->expires_at->format('d M Y H:i') : '-' }}</span></div>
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

                    @php
                        $details = is_array($selectedBooking->booking_details) ? $selectedBooking->booking_details : (json_decode($selectedBooking->booking_details ?? '[]', true) ?: []);
                    @endphp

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

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($canManage)
                            <button wire:click="edit({{ $selectedBooking->id }})" class="px-3 py-2 bg-blue-50 hover:bg-blue-100 text-mm-blue text-xs font-bold rounded-xl transition-colors">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit Reservasi
                            </button>
                            @if($selectedBooking->status->value === 'Menunggu Pembayaran')
                                <button wire:click="markAsConfirmed({{ $selectedBooking->id }})" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-colors">
                                    <i class="fa-solid fa-check mr-1"></i> Konfirmasi Lunas Manual
                                </button>
                            @elseif($selectedBooking->status->value === 'Dikonfirmasi')
                                <button wire:click="markAsCompleted({{ $selectedBooking->id }})" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-colors">
                                    <i class="fa-solid fa-flag-checkered mr-1"></i> Tandai Selesai
                                </button>
                            @endif

                            @if(in_array($selectedBooking->status->value, ['Menunggu Pembayaran', 'Dikonfirmasi']))
                                <button wire:click="confirmCancel({{ $selectedBooking->id }})" class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold rounded-xl transition-colors">
                                    <i class="fa-solid fa-ban mr-1"></i> Batalkan Booking
                                </button>
                            @endif
                        @endif
                    </div>
                    <button wire:click="closeDetail" class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($showCancelModal && $cancelingBookingId)
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm" wire:click="closeCancel">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full" wire:click="$event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-mm-navy">Batalkan Booking</h3>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
                <p class="text-slate-600 text-sm">Apakah Anda yakin ingin membatalkan booking ini? Slot jadwal akan otomatis dilepas kembali.</p>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Alasan Pembatalan:</label>
                    <textarea wire:model="cancelReason" rows="3" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition"></textarea>
                </div>
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3">
                    <button wire:click="closeCancel" class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors">Batal</button>
                    <button wire:click="cancelBooking" class="w-full sm:w-auto px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-colors">Ya, Batalkan</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    window.addEventListener('notify', event => {
        const {type, message} = event.detail;
        if (window.Livewire && window.Livewire.emit) {
            Livewire.emit('showToast', {type, message});
        }
    });
</script>
@endpush
