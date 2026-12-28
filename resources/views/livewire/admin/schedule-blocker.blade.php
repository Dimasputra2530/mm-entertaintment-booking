<div class="space-y-6">

    @if(auth()->user()?->canManageRooms())
    <div class="flex justify-end">
        <button wire:click="create" class="w-full sm:w-auto justify-center bg-mm-blue hover:bg-mm-navy text-white px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 transition-colors shrink-0">
            <i class="fa-solid fa-plus"></i>
            Tambah Blokir
        </button>
    </div>
    @endif

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row gap-3 sm:gap-4">
        <div class="flex-1 min-w-0">
            <label for="search" class="sr-only">Cari blokir</label>
            <div class="relative">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model.live="search" id="search"
                    class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition"
                    placeholder="Cari alasan blokir...">
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 md:shrink-0">
            <select wire:model="pendingRoomFilter" class="w-full sm:w-64 px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                <option value="">Semua Ruangan</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->category->name }})</option>
                @endforeach
            </select>
            <button wire:click="applyFilters" class="w-full sm:w-auto justify-center px-4 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-semibold rounded-xl transition-colors whitespace-nowrap flex items-center gap-1.5">
                <i class="fa-solid fa-filter"></i> Tetapkan
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Mobile Card View --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($blocks as $block)
                <div wire:key="mobile-block-{{ $block->id }}" class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-mm-navy truncate">{{ $block->room->name }}</div>
                            <div class="text-xs text-slate-400">{{ $block->room->category->name }}</div>
                        </div>
                        <span class="text-[11px] text-slate-500 shrink-0">{{ $block->blockedBy->name ?? '-' }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 bg-slate-50 rounded-xl p-2.5 text-xs">
                        <div>
                            <span class="text-slate-400 block">Mulai</span>
                            <span class="font-semibold text-slate-700">{{ $block->start_at->format('d M Y H:i') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Selesai</span>
                            <span class="font-semibold text-slate-700">{{ $block->end_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 break-words">{{ $block->reason }}</p>
                    @if(auth()->user()?->canManageRooms())
                    <div class="flex justify-end gap-2 pt-1">
                        <button wire:click="edit({{ $block->id }})" class="px-3 py-1.5 bg-blue-50 text-mm-blue rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">Edit</button>
                        <button wire:click="confirmDelete({{ $block->id }})" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition-colors">Hapus</button>
                    </div>
                    @endif
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-slate-400">Tidak ada data blokir jadwal</div>
            @endforelse
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full min-w-[700px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Ruangan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Mulai</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Selesai</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Alasan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Diblokir Oleh</th>
                        @if(auth()->user()?->canManageRooms())
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($blocks as $block)
                    <tr wire:key="table-block-{{ $block->id }}" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-sm text-slate-700">
                            <div class="font-medium text-mm-navy">{{ $block->room->name }}</div>
                            <div class="text-xs text-slate-400">{{ $block->room->category->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $block->start_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $block->end_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600 max-w-xs truncate">{{ $block->reason }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $block->blockedBy->name ?? '-' }}</td>
                        @if(auth()->user()?->canManageRooms())
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <button wire:click="edit({{ $block->id }})" class="text-xs font-bold text-mm-blue hover:underline">Edit</button>
                                <button wire:click="confirmDelete({{ $block->id }})" class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()?->canManageRooms() ? 6 : 5 }}" class="px-4 py-8 text-center text-slate-400">Tidak ada data blokir jadwal</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-100 overflow-x-auto">
            {{ $blocks->links() }}
        </div>
    </div>

    @if(auth()->user()?->canManageRooms())
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm hidden" id="blockFormModal" onclick="if(event.target === this) { document.getElementById('blockFormModal').classList.add('hidden'); }" wire:click="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 max-w-xl w-full max-h-[90vh] flex flex-col overflow-hidden" onclick="event.stopPropagation()">
            <div class="shrink-0 px-5 py-4 sm:px-6 border-b border-slate-100 bg-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-calendar-xmark"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-mm-navy truncate">{{ $editingBlockId ? 'Edit Blokir Jadwal' : 'Tambah Blokir Jadwal Baru' }}</h3>
                        <p class="text-xs text-slate-400 truncate">Tentukan rentang waktu ruangan yang tidak dapat dibooking.</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('blockFormModal').classList.add('hidden')" wire:click="closeModal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition-colors shrink-0" aria-label="Tutup">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="flex-1 min-h-0 overflow-y-auto px-5 py-5 sm:px-6 sm:py-6 space-y-5">
                @error('roomId')
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-600 text-xs font-medium">{{ $message }}</div>
                @enderror

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ruangan <span class="text-rose-500">*</span></label>
                        <select wire:model="roomId" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                            <option value="">Pilih Ruangan</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->category->name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Mulai <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" wire:model="startAt" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                            @error('startAt')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Selesai <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" wire:model="endAt" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                            @error('endAt')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Alasan <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="reason" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="Contoh: Maintenance AC, Private Event, Renovasi">
                        @error('reason')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="shrink-0 px-5 py-3.5 sm:px-6 border-t border-slate-100 bg-slate-50/80 flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
                <button type="button" onclick="document.getElementById('blockFormModal').classList.add('hidden')" wire:click="closeModal" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-sm font-bold rounded-xl transition-colors">Batal</button>
                <button type="button" wire:click="save" class="w-full sm:w-auto justify-center px-5 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-bold rounded-xl shadow-sm transition-colors">{{ $editingBlockId ? 'Simpan Perubahan' : 'Tambah Blokir' }}</button>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm hidden" id="confirmDeleteModal" onclick="if(event.target === this) { document.getElementById('confirmDeleteModal').classList.add('hidden'); }" wire:click="closeConfirmDelete">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full" onclick="event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-mm-navy">Hapus Blokir Jadwal</h3>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
                <p class="text-slate-600 text-sm">Apakah Anda yakin ingin menghapus blokir jadwal ini? Tindakan ini tidak dapat dibatalkan.</p>
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3">
                    <button type="button" onclick="document.getElementById('confirmDeleteModal').classList.add('hidden')" wire:click="closeConfirmDelete" class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors">Tidak</button>
                    <button type="button" id="confirmDeleteBtn" class="w-full sm:w-auto px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-colors">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    <script>
        // Open modal events
        window.addEventListener('open-modal', event => {
            const name = event.detail?.name || (Array.isArray(event.detail) ? event.detail[0]?.name : event.detail);
            const modal = document.getElementById(name);
            if (modal) modal.classList.remove('hidden');
        });
        window.addEventListener('close-modal', event => {
            const name = event.detail?.name || (Array.isArray(event.detail) ? event.detail[0]?.name : event.detail);
            const modal = document.getElementById(name);
            if (modal) modal.classList.add('hidden');
        });
        // Confirm delete modal
        window.addEventListener('confirm-delete', event => {
            const modal = document.getElementById('confirmDeleteModal');
            const blockId = event.detail?.blockId || (Array.isArray(event.detail) ? event.detail[0]?.blockId : null);
            if (modal) {
                modal.classList.remove('hidden');
                const deleteBtn = document.getElementById('confirmDeleteBtn');
                if (deleteBtn && blockId) {
                    deleteBtn.onclick = () => {
                        @this.call('delete', blockId);
                    };
                }
            }
        });
        window.addEventListener('close-confirm-delete', () => {
            const modal = document.getElementById('confirmDeleteModal');
            if (modal) modal.classList.add('hidden');
        });

        // Toast notifications
        window.addEventListener('notify', event => {
            const {type, message} = event.detail || {};
            if (window.Livewire && window.Livewire.emit) {
                Livewire.emit('showToast', {type, message});
            }
        });
    </script>
    @endpush
</div>
