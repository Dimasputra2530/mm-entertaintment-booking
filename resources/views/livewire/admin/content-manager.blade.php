<div class="space-y-6">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-2.5 sm:p-3 h-fit lg:sticky lg:top-24 self-start grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-1 gap-1.5 sm:gap-2">
            @foreach (['tentang' => 'Tentang', 'layanan' => 'Layanan', 'galeri' => 'Galeri', 'kontak' => 'Kontak'] as $key => $label)
                <button wire:click="selectSection('{{ $key }}')"
                    class="w-full text-left px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm font-semibold transition-colors flex items-center justify-center sm:justify-start {{ $activeSection === $key ? 'bg-mm-blue text-white' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="fa-solid {{ ['tentang' => 'fa-circle-info', 'layanan' => 'fa-list-check', 'galeri' => 'fa-images', 'kontak' => 'fa-address-book'][$key] }} w-4 sm:w-5 mr-1.5 sm:mr-2 shrink-0"></i>
                    <span class="truncate">{{ $label }}</span>
                </button>
            @endforeach
        </div>

        <div class="lg:col-span-3 space-y-6 min-w-0">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6">
                <h3 class="text-lg font-bold text-mm-navy mb-4">Konten {{ ucfirst($activeSection) }}</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Judul *</label>
                        <input type="text" wire:model="sections.{{ $activeSection }}.title"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                        @error("sections.{$activeSection}.title") <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea wire:model="sections.{{ $activeSection }}.description" rows="5"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm"></textarea>
                    </div>
                    @if ($activeSection === 'tentang')
                        <div class="border-t border-slate-100 pt-4 space-y-4">
                            <h4 class="font-bold text-sm text-mm-navy">Tampilan Hero</h4>
                            @foreach ([
                                'hero_title' => 'Judul utama',
                                'hero_description' => 'Deskripsi utama',
                                'hero_badge' => 'Label kepercayaan',
                                'catalog_title' => 'Judul tombol katalog',
                                'catalog_description' => 'Deskripsi katalog',
                                'address_overlay' => 'Alamat pada gambar',
                            ] as $key => $label)
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $label }}</label>
                                    <input type="text" wire:model="sections.tentang.data.{{ $key }}"
                                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                                </div>
                            @endforeach
                        </div>
                        <div class="border-t border-slate-100 pt-4">
                            <h4 class="font-bold text-sm text-mm-navy mb-3">Keunggulan Kami</h4>
                            <div class="space-y-3">
                                @foreach (($sections['tentang']['data']['highlights'] ?? []) as $index => $highlight)
                                    <input type="text" wire:model="sections.tentang.data.highlights.{{ $index }}"
                                        placeholder="Keunggulan {{ $index + 1 }}"
                                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                                @endforeach
                            </div>
                        </div>
                        <div class="border-t border-slate-100 pt-4">
                            <h4 class="font-bold text-sm text-mm-navy mb-3">Feature Badge</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach (($sections['tentang']['data']['features'] ?? []) as $index => $feature)
                                    <div class="rounded-xl bg-slate-50 p-3 space-y-2">
                                        <input type="text" wire:model="sections.tentang.data.features.{{ $index }}.title"
                                            placeholder="Judul fitur" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
                                        <textarea wire:model="sections.tentang.data.features.{{ $index }}.description"
                                            placeholder="Deskripsi fitur" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm"></textarea>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif ($activeSection === 'layanan')
                        <div class="border-t border-slate-100 pt-4">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Label konsultasi</label>
                            <input type="text" wire:model="sections.layanan.data.consultation_label"
                                class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                        </div>
                        <div class="border-t border-slate-100 pt-4 space-y-4">
                            <h4 class="font-bold text-sm text-mm-navy">Kartu Layanan</h4>
                            @foreach (($sections['layanan']['data']['cards'] ?? []) as $index => $card)
                                <div class="rounded-xl border border-slate-200 p-4 space-y-3">
                                    <p class="text-xs font-bold text-mm-blue">Kategori {{ $index + 1 }}</p>
                                    <input type="text" wire:model="sections.layanan.data.cards.{{ $index }}.category"
                                        placeholder="Label kategori" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
                                    <input type="text" wire:model="sections.layanan.data.cards.{{ $index }}.eyebrow"
                                        placeholder="Jenis sewa" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
                                    <input type="text" wire:model="sections.layanan.data.cards.{{ $index }}.title"
                                        placeholder="Judul layanan" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
                                    <textarea wire:model="sections.layanan.data.cards.{{ $index }}.description"
                                        placeholder="Deskripsi layanan" rows="3" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm"></textarea>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        @foreach (($card['items'] ?? []) as $itemIndex => $item)
                                            <input type="text" wire:model="sections.layanan.data.cards.{{ $index }}.items.{{ $itemIndex }}"
                                                placeholder="Fasilitas {{ $itemIndex + 1 }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif ($activeSection === 'galeri')
                        <p class="border-t border-slate-100 pt-4 text-xs text-slate-500">
                            Gunakan bagian upload di bawah untuk menambah gambar galeri. Gambar lama dapat dihapus dari daftar galeri.
                        </p>
                    @endif

                    @if ($activeSection === 'kontak')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach (['phone' => 'Nomor Telepon', 'email' => 'Email', 'whatsapp' => 'WhatsApp', 'address' => 'Alamat'] as $key => $label)
                                <div class="{{ $key === 'address' ? 'sm:col-span-2' : '' }}">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $label }}</label>
                                    <input type="text" wire:model="sections.kontak.data.{{ $key }}"
                                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Gambar Section (opsional)</label>
                            <input type="file" wire:model="sectionImage" accept="image/*"
                                class="w-full max-w-full px-3 sm:px-4 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-mm-blue hover:file:bg-blue-100">
                            @error('sectionImage') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div class="flex justify-end pt-3 border-t border-slate-100">
                        <button wire:click="saveSection" wire:loading.attr="disabled"
                            class="w-full sm:w-auto px-4 py-2.5 bg-mm-blue hover:bg-mm-navy text-white rounded-xl text-sm font-bold disabled:opacity-50">
                            Simpan Konten
                        </button>
                    </div>
                </div>
            </div>

            @if ($activeSection === 'galeri')
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6">
                    <h3 class="text-lg font-bold text-mm-navy mb-4">Tambah Gambar Galeri</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="file" wire:model="galleryImages" multiple accept="image/*"
                            class="w-full max-w-full px-3 sm:px-4 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-mm-blue hover:file:bg-blue-100">
                        <input type="text" wire:model="galleryCaption" placeholder="Caption gambar (opsional)"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                    </div>
                    @error('galleryImages.*') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    <button wire:click="saveGallery" class="w-full sm:w-auto mt-4 px-4 py-2.5 bg-mm-blue hover:bg-mm-navy text-white rounded-xl text-sm font-bold">
                        Upload Galeri
                    </button>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4 mt-6">
                        @forelse ($galleries as $gallery)
                            <div class="relative rounded-xl overflow-hidden border border-slate-200">
                                <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->caption ?: 'Galeri' }}" class="w-full h-28 object-cover">
                                <button wire:click="deleteGallery({{ $gallery->id }})"
                                    class="absolute top-2 right-2 w-7 h-7 rounded-full bg-rose-600 text-white text-xs" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                                @if ($gallery->caption)
                                    <p class="p-2 text-[11px] text-slate-600 truncate">{{ $gallery->caption }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="col-span-full text-sm text-slate-400">Belum ada gambar galeri.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
