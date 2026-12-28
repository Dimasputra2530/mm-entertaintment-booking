<div class="space-y-6">

    <div class="flex justify-end">
        <button wire:click="exportCsv" class="w-full sm:w-auto justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 transition-colors shrink-0">
            <i class="fa-solid fa-download"></i>
            Ekspor CSV
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm min-w-0">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-xs font-medium text-slate-500 uppercase block mb-1">Total Pelanggan</span>
                    <span class="text-2xl font-bold text-mm-navy">{{ $stats['total_customers'] }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-users text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm min-w-0">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-xs font-medium text-slate-500 uppercase block mb-1">Pelanggan Aktif</span>
                    <span class="text-2xl font-bold text-emerald-600">{{ $stats['active_customers'] }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-user-check text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm min-w-0">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-xs font-medium text-slate-500 uppercase block mb-1">Total Booking</span>
                    <span class="text-2xl font-bold text-amber-600">{{ $stats['total_bookings'] }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex flex-col md:flex-row gap-3 sm:gap-4">
            <div class="flex-1 min-w-0">
                <label for="search" class="sr-only">Cari pelanggan</label>
                <div class="relative">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" wire:model.live="search" id="search"
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition"
                        placeholder="Cari nama, email, telepon, atau ID...">
                </div>
            </div>
            <div class="flex items-center justify-center sm:justify-start gap-2 bg-slate-50 px-3 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-600 shrink-0">
                <i class="fa-solid fa-sort text-slate-400"></i>
                <span>Menampilkan {{ $users->count() }} dari {{ $users->total() }} pelanggan</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Mobile Card View --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($users as $user)
                <div wire:key="mobile-customer-{{ $user->id }}" class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-mm-navy truncate">{{ $user->name }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ $user->email }}</div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-blue-100 text-blue-700 shrink-0">
                            {{ $user->customer?->bookings->count() ?? 0 }} booking
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs text-slate-600">
                        <div>
                            <span class="text-slate-400 block">Telepon</span>
                            <span>{{ $user->phone ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Terdaftar</span>
                            <span>{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-1 text-xs">
                        <span class="font-mono text-slate-500 truncate">ID: {{ $user->customer?->identity_no ?? '-' }}</span>
                        <button type="button" class="px-3 py-1.5 bg-blue-50 text-mm-blue rounded-lg font-bold hover:bg-blue-100 transition-colors shrink-0"
                            onclick="showCustomerDetail({{ $user->id }}, @js($user->name), @js($user->email), @js($user->phone), {{ $user->customer?->bookings->count() ?? 0 }})">
                            Lihat
                        </button>
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-slate-400">Tidak ada data pelanggan</div>
            @endforelse
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full min-w-[780px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sort('name')" class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-600 flex items-center gap-1">
                                Nama
                                @if($sortBy === 'name')
                                    <i class="fa-solid fa-arrow-{{ $sortDir === 'asc' ? 'up' : 'down' }} text-xs"></i>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Telepon</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">KTP / ID</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">
                            <button wire:click="sort('created_at')" class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-600 flex items-center gap-1">
                                Terdaftar
                                @if($sortBy === 'created_at')
                                    <i class="fa-solid fa-arrow-{{ $sortDir === 'asc' ? 'up' : 'down' }} text-xs"></i>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Booking</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                    <tr wire:key="table-customer-{{ $user->id }}" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-sm text-slate-700">
                            <div class="font-medium text-mm-navy">{{ $user->name }}</div>
                            <div class="text-xs text-slate-400">{{ $user->customer?->city ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $user->phone ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 font-mono whitespace-nowrap">{{ $user->customer?->identity_no ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                {{ $user->customer?->bookings->count() ?? 0 }} booking
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <button type="button" class="text-xs font-bold text-mm-blue hover:underline" onclick="showCustomerDetail({{ $user->id }}, @js($user->name), @js($user->email), @js($user->phone), {{ $user->customer?->bookings->count() ?? 0 }})">
                                    Lihat
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada data pelanggan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-100 overflow-x-auto">
            {{ $users->links() }}
        </div>
    </div>

    <div wire:ignore class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm hidden" id="detailModal" onclick="closeDetail()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-mm-navy">Detail Pelanggan</h3>
                <button onclick="closeDetail()" class="text-slate-400 hover:text-slate-600 text-xl p-1">&times;</button>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
                <div>
                    <span class="text-xs text-slate-400 font-medium block mb-1">Nama</span>
                    <span class="text-sm font-medium text-mm-navy break-words" id="detailName">-</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-medium block mb-1">Email</span>
                    <span class="text-sm text-slate-600 break-all" id="detailEmail">-</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-medium block mb-1">Telepon</span>
                    <span class="text-sm text-slate-600" id="detailPhone">-</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 font-medium block mb-1">Total Booking</span>
                    <span class="text-sm font-bold text-mm-blue" id="detailBookings">0</span>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button onclick="closeDetail()" class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function showCustomerDetail(id, name, email, phone, bookings) {
            document.getElementById('detailName').textContent = name;
            document.getElementById('detailEmail').textContent = email;
            document.getElementById('detailPhone').textContent = phone || '-';
            document.getElementById('detailBookings').textContent = bookings;
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetail() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Toast notifications
        window.addEventListener('notify', event => {
            const {type, message} = event.detail;
            if (window.Livewire && window.Livewire.emit) {
                Livewire.emit('showToast', {type, message});
            }
        });
    </script>
    @endpush
</div>
