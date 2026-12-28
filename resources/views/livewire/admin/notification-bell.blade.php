<div class="relative" wire:poll.15s>
    <button type="button" wire:click="toggleDropdown" aria-label="Notifikasi, {{ $unreadCount }} belum dibaca"
        aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
        class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center relative transition-colors">
        <i class="fa-regular fa-bell text-sm"></i>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    @if($isOpen)
        <div class="fixed inset-x-4 top-[4.5rem] sm:inset-x-auto sm:top-auto sm:absolute sm:right-0 sm:mt-2 sm:w-80 sm:max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 z-50 text-xs">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-2">
                <span class="font-bold text-mm-navy">Notifikasi Sistem</span>
                @if($unreadCount > 0)
                    <button type="button" wire:click="markAllAsRead" class="text-[10px] text-mm-blue font-semibold hover:underline">
                        Tandai semua dibaca
                    </button>
                @endif
            </div>

            <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                @forelse($notifications as $notification)
                    <button type="button" wire:click="openNotification('{{ $notification->id }}')"
                        class="w-full text-left py-3 px-2 hover:bg-slate-50 rounded-lg {{ $notification->read_at ? 'opacity-70' : '' }}">
                        <span class="font-bold text-mm-navy block">{{ $notification->data['title'] ?? 'Notifikasi' }}</span>
                        <span class="text-slate-600 block mt-1">{{ $notification->data['message'] ?? '' }}</span>
                        <span class="text-slate-400 block mt-1">{{ $notification->created_at->diffForHumans() }}</span>
                    </button>
                @empty
                    <div class="py-6 text-center text-slate-400">
                        <i class="fa-regular fa-bell-slash text-base mb-1 block"></i>
                        <span>Belum ada notifikasi baru</span>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</div>
