<div x-data="{ notifOpen: false }" class="relative" @keydown.escape.window="notifOpen = false">
    <button type="button"
            @click="notifOpen = !notifOpen"
            :aria-expanded="notifOpen.toString()"
            aria-haspopup="menu"
            aria-label="Buka Pemberitahuan"
            title="Pemberitahuan"
            class="relative inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
        <svg class="w-5 h-5 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 px-2 py-1 rounded-full bg-rose-700 text-white text-xs font-bold leading-4 shadow-sm">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="notifOpen"
         @click.away="notifOpen = false"
         x-cloak
         role="menu"
         aria-label="Daftar Pemberitahuan"
         class="fixed inset-x-4 top-16 sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96 max-w-[calc(100vw-2rem)] rounded-2xl bg-white shadow-xl border border-slate-200 z-50 overflow-hidden text-xs">
        <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
            <div>
                <span class="font-bold text-[#0B2A59] text-sm leading-5 block">Pemberitahuan</span>
                <span class="text-slate-600 leading-4">{{ $unreadCount }} belum dibaca</span>
            </div>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark-all-read') }}" class="m-0">
                    @csrf
                    <button type="submit"
                            class="min-h-[44px] px-3 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A59] font-semibold leading-4 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
            @forelse($items as $notif)
                <a href="{{ route('notifications.open', $notif) }}"
                   role="menuitem"
                   class="block p-4 hover:bg-slate-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#0B2A59] {{ $notif->isRead() ? 'bg-white' : 'bg-blue-50/40' }}">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="px-2 py-1 rounded border text-xs font-semibold leading-4 {{ $notif->badgeClasses() }}">
                            {{ $notif->typeLabel() }}
                        </span>
                        <span class="text-slate-600 text-xs leading-4">{{ $notif->created_at?->diffForHumans() }}</span>
                    </div>
                    <div class="text-slate-900 leading-4 {{ $notif->isRead() ? 'font-semibold' : 'font-bold' }}">
                        {{ $notif->title }}
                    </div>
                    <p class="text-slate-600 mt-1 line-clamp-2 leading-4">{{ $notif->message }}</p>
                </a>
            @empty
                <div class="p-6 text-center text-slate-600 leading-5">
                    Belum ada pemberitahuan masuk.
                </div>
            @endforelse
        </div>

        <div class="p-3 bg-slate-50 border-t border-slate-200 text-center">
            <a href="{{ route('notifications.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] w-full rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold leading-4 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#0B2A59]">
                Lihat Semua Pemberitahuan
            </a>
        </div>
    </div>
</div>
