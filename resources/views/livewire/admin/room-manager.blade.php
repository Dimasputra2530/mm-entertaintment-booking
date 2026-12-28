<div class="space-y-6">

    @if(auth()->user()?->canManageRooms())
    <div class="flex justify-end">
        <button wire:click="create" class="w-full sm:w-auto justify-center bg-mm-blue hover:bg-mm-navy text-white px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 transition-colors shrink-0">
            <i class="fa-solid fa-plus"></i>
            Tambah Ruangan
        </button>
    </div>
    @endif

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row gap-3 sm:gap-4">
        <div class="flex-1 min-w-0">
            <label for="search" class="sr-only">Cari ruangan</label>
            <div class="relative">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model.live="search" id="search"
                    class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition"
                    placeholder="Cari nama atau kode ruangan...">
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 md:shrink-0">
            <select wire:model="pendingCategoryFilter" class="w-full sm:w-48 px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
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
            @forelse($rooms as $room)
                <div wire:key="mobile-room-{{ $room->id }}" class="p-4 space-y-3">
                    <div class="flex items-start gap-3">
                        <img src="{{ $room->thumbnailUrl() }}"
                             alt="{{ $room->name }}"
                             class="w-16 h-12 object-cover rounded-xl border border-slate-200 shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-sm text-mm-navy truncate">{{ $room->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $room->code }}</div>
                                </div>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium shrink-0 {{ $room->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded font-medium bg-slate-100 text-slate-600">{{ $room->category->name }}</span>
                            <span class="text-slate-500">{{ $room->capacity_min }} - {{ $room->capacity_max }} orang</span>
                        </div>
                        <span class="font-bold text-mm-navy">Rp {{ number_format($room->base_price, 0, ',', '.') }}</span>
                    </div>

                    @if($room->facilities->isNotEmpty())
                        <div class="flex flex-wrap gap-1">
                            @foreach($room->facilities->take(3) as $facility)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-blue-50 text-blue-700">{{ $facility->name }}</span>
                            @endforeach
                            @if($room->facilities->count() > 3)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-500">+{{ $room->facilities->count() - 3 }} lagi</span>
                            @endif
                        </div>
                    @endif

                    @if(auth()->user()?->canManageRooms())
                    <div class="flex justify-end gap-2 pt-1">
                        <button wire:click="edit({{ $room->id }})" class="px-3 py-1.5 bg-blue-50 text-mm-blue rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">Edit</button>
                        <button wire:click="confirmDelete({{ $room->id }})" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition-colors">Hapus</button>
                    </div>
                    @endif
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-slate-400">Tidak ada data ruangan</div>
            @endforelse
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full min-w-[820px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Foto</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Nama / Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Kapasitas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Harga Dasar</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Fasilitas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Status</th>
                        @if(auth()->user()?->canManageRooms())
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rooms as $room)
                    <tr wire:key="table-room-{{ $room->id }}" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3">
                            <img src="{{ $room->thumbnailUrl() }}"
                                 alt="{{ $room->name }}"
                                 class="w-14 h-10 object-cover rounded-lg border border-slate-200">
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-700">
                            <div class="font-medium text-mm-navy">{{ $room->name }}</div>
                            <div class="text-xs text-slate-400 font-mono">{{ $room->code }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600 whitespace-nowrap">{{ $room->category->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">
                            {{ $room->capacity_min }} - {{ $room->capacity_max }} orang
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-700 whitespace-nowrap">Rp {{ number_format($room->base_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach($room->facilities->take(3) as $facility)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700">{{ $facility->name }}</span>
                                @endforeach
                                @if($room->facilities->count() > 3)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-500">+{{ $room->facilities->count() - 3 }} lagi</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $room->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        @if(auth()->user()?->canManageRooms())
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <button wire:click="edit({{ $room->id }})" class="text-xs font-bold text-mm-blue hover:underline">Edit</button>
                                <button wire:click="confirmDelete({{ $room->id }})" class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()?->canManageRooms() ? 8 : 7 }}" class="px-4 py-8 text-center text-slate-400">Tidak ada data ruangan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-100 overflow-x-auto">
            {{ $rooms->links() }}
        </div>
    </div>

    @if(auth()->user()?->canManageRooms() && $showModal)
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm" wire:click="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden" wire:click="$event.stopPropagation()">
            <div class="shrink-0 px-5 py-4 sm:px-6 border-b border-slate-100 bg-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-hotel"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-mm-navy truncate">{{ $editingRoomId ? 'Edit Data Ruangan' : 'Tambah Ruangan Baru' }}</h3>
                        <p class="text-xs text-slate-400 truncate">Pastikan spesifikasi kapasitas, harga dasar, dan foto diisi dengan tepat.</p>
                    </div>
                </div>
                <button type="button" wire:click="closeModal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition-colors shrink-0" aria-label="Tutup">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="flex-1 min-h-0 overflow-y-auto px-5 py-5 sm:px-6 sm:py-6 space-y-6">
                @error('name')
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-600 text-xs font-medium">{{ $message }}</div>
                @enderror

                <section class="space-y-4">
                    <h4 class="text-sm font-bold text-mm-navy flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-mm-blue text-xs"></i>
                        <span>Informasi Dasar</span>
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Ruangan <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="name" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="Contoh: Grand Ballroom A">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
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
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kapasitas Min <span class="text-rose-500">*</span></label>
                            <input type="number" wire:model="capacityMin" min="1" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="1">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kapasitas Max <span class="text-rose-500">*</span></label>
                            <input type="number" wire:model="capacityMax" min="1" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="200">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga Dasar (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" wire:model="basePrice" min="0" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="5000000">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Luas (m²)</label>
                            <input type="number" step="0.1" wire:model="sizeSqm" min="0" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="150.5">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi Ruangan</label>
                            <textarea wire:model="description" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition" placeholder="Deskripsi lengkap fasilitas dan keunggulan ruangan..."></textarea>
                        </div>
                    </div>
                </section>

                <section class="pt-5 border-t border-slate-100 space-y-5">
                    <div>
                        <h4 class="text-sm font-bold text-mm-navy mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-image text-mm-blue text-xs"></i>
                            <span>Foto Utama (Thumbnail)</span>
                        </h4>

                        @if($thumbnail)
                            <div class="mb-3 relative inline-block">
                                <img src="{{ $thumbnail->temporaryUrl() }}" class="h-36 w-auto rounded-xl object-cover border border-slate-200 shadow-sm" alt="Preview thumbnail">
                                <button type="button" wire:click="removeThumbnail"
                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600">
                                    <i class="fa-solid fa-times"></i>
                                </button>
                            </div>
                        @elseif($existingThumbnail)
                            <div class="mb-3 relative inline-block">
                                <img src="{{ filter_var($existingThumbnail, FILTER_VALIDATE_URL) ? $existingThumbnail : asset('storage/' . $existingThumbnail) }}"
                                     class="h-36 w-auto rounded-xl object-cover border border-slate-200 shadow-sm" alt="Thumbnail saat ini">
                                <button type="button" wire:click="removeThumbnail"
                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600">
                                    <i class="fa-solid fa-times"></i>
                                </button>
                                <span class="block text-xs text-slate-400 mt-1">Foto saat ini</span>
                            </div>
                        @endif

                        <label class="flex items-center gap-3 cursor-pointer bg-slate-50/70 hover:bg-white border-2 border-dashed border-slate-200 hover:border-mm-blue rounded-xl p-4 transition-colors group">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-50 group-hover:bg-blue-100 rounded-lg flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-cloud-arrow-up text-mm-blue"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-slate-700">Klik untuk upload thumbnail</p>
                                <p class="text-xs text-slate-400">JPG, PNG, WEBP — maks. 4 MB</p>
                            </div>
                            <input type="file" wire:model="thumbnail" accept="image/*" class="sr-only">
                        </label>
                        @error('thumbnail')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <div wire:loading wire:target="thumbnail" class="mt-2 text-xs text-slate-400 flex items-center gap-1">
                            <i class="fa-solid fa-spinner fa-spin"></i> Mengupload...
                        </div>
                    </div>

                    <div class="pt-5 border-t border-slate-100">
                        <h4 class="text-sm font-bold text-mm-navy mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-images text-mm-blue text-xs"></i>
                            <span>Galeri Foto</span>
                            <span class="text-xs font-normal text-slate-400">(bisa pilih lebih dari 1 foto)</span>
                        </h4>

                        @if(count($existingGalleries) > 0)
                        <div class="mb-4">
                            <p class="text-xs text-slate-500 mb-2">Foto galeri saat ini:</p>
                            <div class="flex flex-wrap gap-3">
                                @foreach($existingGalleries as $gallery)
                                <div class="relative group">
                                    <img src="{{ $gallery['url'] }}" class="w-24 h-20 object-cover rounded-lg border border-slate-200 shadow-sm" alt="Gallery">
                                    <button type="button" wire:click="removeExistingGallery({{ $gallery['id'] }})"
                                        class="absolute -top-1.5 -right-1.5 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if(count($galleryFiles) > 0)
                        <div class="mb-3">
                            <p class="text-xs text-slate-500 mb-2">Foto baru yang akan diupload:</p>
                            <div class="flex flex-wrap gap-3">
                                @foreach($galleryFiles as $file)
                                <img src="{{ $file->temporaryUrl() }}" class="w-24 h-20 object-cover rounded-lg border-2 border-mm-blue/40 shadow-sm" alt="Preview">
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <label class="flex items-center gap-3 cursor-pointer bg-slate-50/70 hover:bg-white border-2 border-dashed border-slate-200 hover:border-mm-blue rounded-xl p-4 transition-colors group">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-50 group-hover:bg-blue-100 rounded-lg flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-photo-film text-mm-blue"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-slate-700">Klik untuk upload foto galeri</p>
                                <p class="text-xs text-slate-400">Bisa pilih beberapa foto sekaligus — JPG, PNG, WEBP — maks. 4 MB/foto</p>
                            </div>
                            <input type="file" wire:model="galleryFiles" accept="image/*" multiple class="sr-only">
                        </label>
                        @error('galleryFiles.*')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <div wire:loading wire:target="galleryFiles" class="mt-2 text-xs text-slate-400 flex items-center gap-1">
                            <i class="fa-solid fa-spinner fa-spin"></i> Mengupload foto galeri...
                        </div>
                    </div>
                </section>

                <section class="pt-5 border-t border-slate-100 space-y-4">
                    <h4 class="text-sm font-bold text-mm-navy flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-mm-blue text-xs"></i>
                        <span>Fasilitas &amp; Publikasi</span>
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 max-h-48 overflow-y-auto p-3 border border-slate-200 rounded-xl bg-slate-50/70">
                        @foreach($facilities as $facility)
                            <label class="flex items-center space-x-2 cursor-pointer p-1.5 rounded-lg hover:bg-white transition-colors">
                                <input type="checkbox" wire:model="selectedFacilities" value="{{ $facility->id }}" class="w-4 h-4 text-mm-blue rounded border-slate-300 focus:ring-mm-blue shrink-0">
                                <span class="text-xs text-slate-700 font-medium">{{ $facility->name }}</span>
                            </label>
                        @endforeach
                    </div>

                    <label for="isActive" class="flex items-center gap-3 p-3 bg-slate-50/70 border border-slate-200 rounded-xl cursor-pointer">
                        <input type="checkbox" wire:model="isActive" id="isActive" class="w-4 h-4 text-mm-blue rounded border-slate-300 focus:ring-mm-blue shrink-0">
                        <span class="text-sm font-medium text-slate-700">Aktifkan ruangan ini untuk booking publik</span>
                    </label>
                </section>
            </div>

            <div class="shrink-0 px-5 py-3.5 sm:px-6 border-t border-slate-100 bg-slate-50/80 flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
                <button type="button" wire:click="closeModal" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-sm font-bold rounded-xl transition-colors">Batal</button>
                <button type="button" wire:click="save"
                    wire:loading.attr="disabled"
                    wire:loading.class="opacity-70 cursor-not-allowed"
                    class="w-full sm:w-auto justify-center px-5 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-bold rounded-xl shadow-sm transition-colors flex items-center gap-2">
                    <span wire:loading.remove wire:target="save">{{ $editingRoomId ? 'Simpan Perubahan' : 'Tambah Ruangan' }}</span>
                    <span wire:loading wire:target="save" class="flex items-center gap-2">
                        <i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...
                    </span>
                </button>
            </div>
        </div>
    </div>
    @endif

    @if(auth()->user()?->canManageRooms() && $showDeleteModal && $deletingRoomId)
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm" wire:click="cancelDelete">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full" wire:click="$event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                </div>
                <h3 class="text-lg font-bold text-mm-navy">Hapus Ruangan</h3>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
                <p class="text-slate-600 text-sm">Apakah Anda yakin ingin menghapus ruangan ini? Seluruh foto, jadwal, dan riwayat terkait akan ikut terhapus.</p>
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3">
                    <button wire:click="cancelDelete" class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors">Batal</button>
                    <button wire:click="deleteRoom" class="w-full sm:w-auto px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-colors">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
