@props([
    'roleLabel' => 'Mode: Pengguna',
    'breadcrumb' => 'SIM P3M PKTJ',
    'activePanel' => 'peneliti',
    'prodiCode' => null,
])

@php
    $currentUser = Auth::user();
    $roleSubtitle = $prodiCode ? $roleLabel . ' (' . $prodiCode . ')' : $roleLabel;
@endphp

<header class="bg-white border-b border-slate-200 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-30 shadow-sm">
    <div class="flex items-center gap-3 min-w-0">
        <!-- Mobile / Tablet Drawer Toggle -->
        <button @click="sidebarOpen = true"
                type="button"
                :aria-expanded="sidebarOpen.toString()"
                aria-label="Buka Menu Navigasi"
                class="lg:hidden inline-flex items-center gap-2 min-h-[44px] px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 hover:text-slate-900 text-xs font-semibold leading-4 cursor-pointer flex-shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
            <svg class="w-5 h-5 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span>Menu</span>
        </button>

        <!-- Desktop: Satu Tombol Pengatur Panel Samping -->
        <button @click="toggleHide()"
                type="button"
                :aria-expanded="(!sidebarHidden).toString()"
                :aria-label="sidebarHidden ? 'Tampilkan Menu Sidebar' : 'Sembunyikan Menu Sidebar'"
                :title="sidebarHidden ? 'Tampilkan Menu Sidebar' : 'Sembunyikan Menu Sidebar'"
                class="hidden lg:inline-flex items-center gap-2 h-11 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors cursor-pointer flex-shrink-0 leading-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
            <svg class="w-4 h-4 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span x-text="sidebarHidden ? 'Buka Menu' : 'Tutup Menu'"></span>
        </button>

        <div class="text-xs font-semibold text-slate-600 leading-4 truncate hidden sm:block">
            {{ $breadcrumb }}
        </div>
    </div>

    <!-- Kanan Topbar: Pemberitahuan, Saklar Peran, dan Menu Akun -->
    <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
        <x-notification-bell />

        @if($currentUser && $currentUser->isMultiRole())
            <div x-data="{ roleSwitcherOpen: false }" class="relative" @keydown.escape.window="roleSwitcherOpen = false">
                <button @click="roleSwitcherOpen = !roleSwitcherOpen"
                        type="button"
                        :aria-expanded="roleSwitcherOpen.toString()"
                        aria-haspopup="menu"
                        aria-label="Pindah Peran"
                        class="inline-flex items-center gap-2 h-11 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors cursor-pointer leading-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                    <svg class="w-4 h-4 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    <span class="hidden md:inline">Pindah Peran</span>
                    <svg class="w-4 h-4 text-slate-500 transition-transform duration-150" :class="roleSwitcherOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div x-show="roleSwitcherOpen"
                     @click.away="roleSwitcherOpen = false"
                     x-cloak
                     role="menu"
                     aria-label="Pilih Panel Peran"
                     class="fixed inset-x-4 top-16 sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-64 rounded-xl bg-white shadow-xl border border-slate-200 py-2 z-50 text-xs">
                    <div class="px-4 py-2 text-xs font-bold uppercase tracking-wider text-slate-600 leading-4">
                        Pilih Panel Peran
                    </div>

                    @if($currentUser->isAdmin())
                        <a href="{{ route('role.switch', 'admin') }}"
                           role="menuitem"
                           class="flex items-center justify-between gap-2 min-h-[44px] px-4 py-2 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#0B2A59] {{ $activePanel === 'admin' ? 'bg-blue-50 text-[#0B2A59] font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0B2A59] font-medium' }}">
                            <span>Panel Administrator</span>
                            @if($activePanel === 'admin')
                                <span class="px-2 py-1 rounded bg-[#0B2A59] text-white text-xs font-semibold leading-4">Aktif</span>
                            @endif
                        </a>
                    @endif

                    @if($currentUser->isPeneliti())
                        <a href="{{ route('role.switch', 'peneliti') }}"
                           role="menuitem"
                           class="flex items-center justify-between gap-2 min-h-[44px] px-4 py-2 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#0B2A59] {{ $activePanel === 'peneliti' ? 'bg-blue-50 text-[#0B2A59] font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0B2A59] font-medium' }}">
                            <span>Portal Dosen / Peneliti</span>
                            @if($activePanel === 'peneliti')
                                <span class="px-2 py-1 rounded bg-[#0B2A59] text-white text-xs font-semibold leading-4">Aktif</span>
                            @endif
                        </a>
                    @endif

                    @if($currentUser->isReviewer())
                        <a href="{{ route('role.switch', 'reviewer') }}"
                           role="menuitem"
                           class="flex items-center justify-between gap-2 min-h-[44px] px-4 py-2 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#0B2A59] {{ $activePanel === 'reviewer' ? 'bg-blue-50 text-[#0B2A59] font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0B2A59] font-medium' }}">
                            <span>Portal Reviewer</span>
                            @if($activePanel === 'reviewer')
                                <span class="px-2 py-1 rounded bg-[#0B2A59] text-white text-xs font-semibold leading-4">Aktif</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- Menu Akun (Profil & Keluar Sistem) -->
        <div x-data="{ userMenuOpen: false }" class="relative flex items-center" @keydown.escape.window="userMenuOpen = false">
            <button @click="userMenuOpen = !userMenuOpen"
                    type="button"
                    :aria-expanded="userMenuOpen.toString()"
                    aria-haspopup="menu"
                    aria-label="Buka Menu Akun"
                    class="flex items-center gap-3 min-h-[44px] px-2 rounded-xl hover:bg-slate-100 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                <div class="text-right hidden sm:block max-w-[200px]">
                    <div class="text-xs font-bold text-slate-900 leading-4 truncate">{{ $currentUser->name }}</div>
                    <div class="text-xs text-amber-800 font-semibold leading-4 truncate">{{ $roleSubtitle }}</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xs flex-shrink-0" aria-hidden="true">
                    {{ strtoupper(mb_substr($currentUser->name, 0, 1)) }}
                </div>
                <svg class="w-4 h-4 text-slate-500 hidden sm:block transition-transform duration-150" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="userMenuOpen"
                 @click.away="userMenuOpen = false"
                 x-cloak
                 role="menu"
                 aria-label="Menu Akun Pengguna"
                 class="fixed inset-x-4 top-16 sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-64 rounded-xl bg-white shadow-xl border border-slate-200 py-2 z-50 text-xs">
                <div class="px-4 py-3 border-b border-slate-100">
                    <div class="font-bold text-slate-900 leading-4 truncate">{{ $currentUser->name }}</div>
                    <div class="text-xs text-amber-800 font-semibold leading-4 mt-1 sm:hidden">{{ $roleSubtitle }}</div>
                    <div class="text-xs text-slate-600 leading-4 mt-1 truncate">{{ $currentUser->email ?? $currentUser->nidn_nip }}</div>
                </div>

                <div class="pt-1">
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                                role="menuitem"
                                class="w-full flex items-center gap-2 min-h-[44px] px-4 py-2 text-rose-700 hover:bg-rose-50 transition-colors leading-4 cursor-pointer font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-rose-700">
                            <svg class="w-4 h-4 text-rose-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar Sistem</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
