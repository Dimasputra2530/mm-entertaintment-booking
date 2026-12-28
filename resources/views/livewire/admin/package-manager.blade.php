<div class="space-y-6">

    @if(auth()->user()?->canManagePricing())
    <div class="flex justify-end">
        <button wire:click="create" class="w-full sm:w-auto justify-center bg-mm-blue hover:bg-mm-navy text-white px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 transition-colors shrink-0">
            <i class="fa-solid fa-plus"></i>
            Tambah Paket
        </button>
    </div>
    @endif

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col lg:flex-row gap-3 sm:gap-4">
        <div class="flex-1 min-w-0">
            <label for="search" class="sr-only">Cari paket</label>
            <div class="relative">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model.live="search" id="search"
                    class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition"
                    placeholder="Cari nama paket...">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex lg:items-center gap-2.5 lg:shrink-0">
            <select wire:model="pendingCategoryFilter" class="w-full lg:w-44 px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select wire:model="pendingTypeFilter" class="w-full lg:w-44 px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                <option value="">Semua Tipe</option>
                @foreach($types as $type)
                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <button wire:click="applyFilters" class="w-full lg:w-auto justify-center px-4 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-semibold rounded-xl transition-colors whitespace-nowrap flex items-center gap-1.5">
                <i class="fa-solid fa-filter"></i> Tetapkan
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Mobile Card View --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($packages as $package)
                <div wire:key="mobile-package-{{ $package->id }}" class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-mm-navy truncate">{{ $package->name }}</div>
                            @if($package->description)
                                <div class="text-xs text-slate-400 line-clamp-2 mt-0.5">{{ $package->description }}</div>
                            @endif
                        </div>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium shrink-0 {{ $package->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded font-medium bg-slate-100 text-slate-600">{{ $package->category->name }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700">{{ ucfirst($package->type) }}</span>
                            <span class="text-slate-500">/ {{ $package->unit }}</span>
                        </div>
                        <span class="font-bold text-mm-navy whitespace-nowrap">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                    </div>
                    @if(auth()->user()?->canManagePricing())
                    <div class="flex justify-end gap-2 pt-1">
                        <button wire:click="edit({{ $package->id }})" class="px-3 py-1.5 bg-blue-50 text-mm-blue rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">Edit</button>
                        <button wire:click="confirmDelete({{ $package->id }})" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition-colors">Hapus</button>
                    </div>
                    @endif
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-slate-400">Tidak ada data paket</div>
            @endforelse
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full min-w-[760px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Paket</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Tipe</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Unit</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Harga</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Status</th>
                        @if(auth()->user()?->canManagePricing())
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($packages as $package)
                    <tr wire:key="table-package-{{ $package->id }}" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-sm text-slate-700">
                            <div class="font-medium text-mm-navy">{{ $package->name }}</div>
                            <div class="text-xs text-slate-400 max-w-xs truncate">{{ $package->description }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $package->category->name }}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700">{{ ucfirst($package->type) }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $package->unit }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-700 whitespace-nowrap">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $package->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        @if(auth()->user()?->canManagePricing())
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <button wire:click="edit({{ $package->id }})" class="text-xs font-bold text-mm-blue hover:underline">Edit</button>
                                <button wire:click="confirmDelete({{ $package->id }})" class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()?->canManagePricing() ? 7 : 6 }}" class="px-4 py-8 text-center text-slate-400">Tidak ada data paket</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-100 overflow-x-auto">
            {{ $packages->links() }}
        </div>
    </div>

    @if(auth()->user()?->canManagePricing())
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm hidden" id="packageFormModal" onclick="if(event.target === this) { document.getElementById('packageFormModal').classList.add('hidden'); }" wire:click="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 max-w-xl w-full max-h-[90vh] flex flex-col overflow-hidden" onclick="event.stopPropagation()">
            <div class="shrink-0 px-5 py-4 sm:px-6 border-b border-slate-100 bg-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-mm-navy truncate">{{ $editingPackageId ? 'Edit Paket' : 'Tambah Paket Baru' }}</h3>
                        <p class="text-xs text-slate-400 truncate">Atur tarif paket tambahan dan kategori ruangan terkait.</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('packageFormModal').classList.add('hidden')" wire:click="closeModal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition-colors shrink-0" aria-label="Tutup">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="flex-1 min-h-0 overflow-y-auto px-5 py-5 sm:px-6 sm:py-6 space-y-5">
                @error('name')
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-600 text-xs font-medium">{{ $message }}</div>
                @enderror

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="name" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="Contoh: Dekorasi Pernikahan Premium">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori Ruangan <span class="text-rose-500">*</span></label>
                        <select wire:model="roomCategoryId" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('roomCategoryId')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tipe <span class="text-rose-500">*</span></label>
                        <select wire:model="type" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                            <option value="addon">Add-on</option>
                            <option value="decoration">Dekorasi</option>
                            <option value="catering">Catering</option>
                            <option value="equipment">Peralatan</option>
                            <option value="entertainment">Hiburan</option>
                            <option value="transport">Transportasi</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Unit <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="unit" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="Contoh: paket, unit, orang, hari">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" wire:model="price" min="0" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="500000">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi</label>
                        <textarea wire:model="description" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="Deskripsi singkat paket..."></textarea>
                    </div>
                </div>

                <label for="isActive" class="flex items-center gap-3 p-3 bg-slate-50/70 border border-slate-200 rounded-xl cursor-pointer">
                    <input type="checkbox" wire:model="isActive" id="isActive" class="w-4 h-4 text-mm-blue rounded border-slate-300 focus:ring-mm-blue shrink-0">
                    <span class="text-sm font-medium text-slate-700">Aktifkan paket ini</span>
                </label>
            </div>
            <div class="shrink-0 px-5 py-3.5 sm:px-6 border-t border-slate-100 bg-slate-50/80 flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
                <button type="button" onclick="document.getElementById('packageFormModal').classList.add('hidden')" wire:click="closeModal" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-sm font-bold rounded-xl transition-colors">Batal</button>
                <button type="button" wire:click="save" class="w-full sm:w-auto justify-center px-5 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-bold rounded-xl shadow-sm transition-colors">{{ $editingPackageId ? 'Simpan Perubahan' : 'Tambah Paket' }}</button>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm hidden" id="confirmDeleteModal" onclick="if(event.target === this) { document.getElementById('confirmDeleteModal').classList.add('hidden'); }" wire:click="closeConfirmDelete">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full" onclick="event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-mm-navy">Hapus Paket</h3>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
                <p class="text-slate-600 text-sm">Apakah Anda yakin ingin menghapus paket ini? Tindakan ini tidak dapat dibatalkan.</p>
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
            const packageId = event.detail?.packageId || (Array.isArray(event.detail) ? event.detail[0]?.packageId : null);
            if (modal) {
                modal.classList.remove('hidden');
                const deleteBtn = document.getElementById('confirmDeleteBtn');
                if (deleteBtn && packageId) {
                    deleteBtn.onclick = () => {
                        @this.call('delete', packageId);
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
