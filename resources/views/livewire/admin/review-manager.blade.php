<div class="w-full max-w-full space-y-6">

    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <select wire:model.live="statusFilter" class="w-full sm:w-56 px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition">
                <option value="pending">Menunggu Moderasi</option>
                <option value="published">Dipublikasikan</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Mobile Card View --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($reviews as $review)
                <div wire:key="mobile-review-{{ $review->id }}" class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-mono font-bold text-mm-navy block truncate">{{ $review->booking->booking_code }}</span>
                            <div class="text-sm font-bold text-slate-800 truncate mt-0.5">{{ $review->customer->name }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ $review->customer->email }}</div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium shrink-0 {{ $review->is_published ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $review->is_published ? 'Dipublikasikan' : 'Menunggu Moderasi' }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="inline-flex items-center px-2 py-0.5 rounded font-medium bg-slate-100 text-slate-600 shrink-0">{{ $review->booking->room->category->name }}</span>
                            <span class="font-medium text-slate-700 truncate">{{ $review->booking->room->name }}</span>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200' }} text-xs"></i>
                            @endfor
                            <span class="text-slate-500 font-semibold ml-1">{{ $review->rating }}/5</span>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-600">
                        @if($review->comment)
                            <p class="break-words">{{ $review->comment }}</p>
                        @else
                            <span class="text-slate-400 italic">Tidak ada komentar</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                        @if(!$review->is_published)
                            <button wire:click="approve({{ $review->id }})" class="px-3 py-1.5 bg-green-50 text-green-700 rounded-lg text-xs font-bold hover:bg-green-100 transition-colors">Setujui</button>
                            <button wire:click="reject({{ $review->id }})" class="px-3 py-1.5 bg-amber-50 text-amber-700 rounded-lg text-xs font-bold hover:bg-amber-100 transition-colors">Tolak</button>
                        @else
                            <button wire:click="reject({{ $review->id }})" class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold hover:bg-slate-200 transition-colors">Arsipkan</button>
                        @endif
                        <button wire:click="delete({{ $review->id }})" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition-colors" onclick="return confirm('Hapus permanen?')">Hapus</button>
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-slate-400">Tidak ada ulasan</div>
            @endforelse
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto max-w-full">
            <table class="w-full min-w-[780px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Booking</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Ruangan</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Rating</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Komentar</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reviews as $review)
                    <tr wire:key="table-review-{{ $review->id }}" class="hover:bg-slate-50/70 align-top">
                        <td class="px-4 py-3 text-sm font-mono text-mm-navy whitespace-nowrap">{{ $review->booking->booking_code }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700 min-w-0">
                            <div class="font-medium break-words">{{ $review->customer->name }}</div>
                            <div class="text-xs text-slate-400 break-all">{{ $review->customer->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 min-w-0">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600">{{ $review->booking->room->category->name }}</span>
                            <div class="mt-1 font-medium break-words">{{ $review->booking->room->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-center align-top whitespace-nowrap">
                            <div class="flex items-center justify-center gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200' }} text-sm"></i>
                                @endfor
                            </div>
                            <span class="text-xs text-slate-400">{{ $review->rating }}/5</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 min-w-[200px] max-w-sm align-top">
                            @if($review->comment)
                            <div class="break-words whitespace-normal">{{ $review->comment }}</div>
                            @else
                            <span class="text-slate-400 italic">Tidak ada komentar</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 align-top whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $review->is_published ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $review->is_published ? 'Dipublikasikan' : 'Menunggu Moderasi' }}
                            </span>
                        </td>

                        <td class="px-4 py-3 align-top whitespace-nowrap">
                            <div class="flex items-center gap-2 flex-wrap">
                                @if(!$review->is_published)
                                <button wire:click="approve({{ $review->id }})" class="text-xs font-bold text-green-600 hover:underline">Setujui</button>
                                <button wire:click="reject({{ $review->id }})" class="text-xs font-bold text-red-600 hover:underline">Tolak</button>
                                @else
                                <button wire:click="reject({{ $review->id }})" class="text-xs font-bold text-slate-600 hover:underline">Arsipkan</button>
                                @endif
                                <button wire:click="delete({{ $review->id }})" class="text-xs font-bold text-red-600 hover:underline" onclick="return confirm('Hapus permanen?')">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada ulasan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-100 overflow-x-auto">
            {{ $reviews->links() }}
        </div>
    </div>
</div>
