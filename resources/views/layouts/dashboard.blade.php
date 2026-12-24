<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dasbor') - SIM P3M PKTJ</title>

    <!-- Favicon / Shortcut Icon (Logo PKTJ) -->
    <link rel="icon" type="image/png" href="{{ asset('images/logoPKTJ.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logoPKTJ.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logoPKTJ.png') }}">

    <!-- Meta CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-700 antialiased font-sans min-h-screen flex"
      @keydown.escape.window="sidebarOpen = false"
      x-data="{ 
          sidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('sim_p3m_sidebar_collapsed') === 'true',
          sidebarHidden: localStorage.getItem('sim_p3m_sidebar_hidden') === 'true',
          toggleCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              if (this.sidebarCollapsed) {
                  this.sidebarHidden = false;
                  localStorage.setItem('sim_p3m_sidebar_hidden', 'false');
              }
              localStorage.setItem('sim_p3m_sidebar_collapsed', this.sidebarCollapsed);
          },
          toggleHide() {
              this.sidebarHidden = !this.sidebarHidden;
              localStorage.setItem('sim_p3m_sidebar_hidden', this.sidebarHidden);
          }
      }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" 
         x-cloak
         @click="sidebarOpen = false" 
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden transition-opacity">
    </div>

    <!-- Sidebar Navigasi SIM P3M (Lebar 256px / w-64 atau 80px / w-20 saat dikecilkan, Sticky Viewport-Locked) -->
    <aside :class="{
               'translate-x-0': sidebarOpen,
               '-translate-x-full lg:translate-x-0': !sidebarOpen,
               'lg:hidden': sidebarHidden,
               'lg:w-20': sidebarCollapsed && !sidebarHidden,
               'lg:w-64': !sidebarCollapsed && !sidebarHidden
           }"
           class="fixed inset-y-0 left-0 z-50 w-64 h-screen bg-[#0B2A59] text-white flex flex-col transition-all duration-200 ease-in-out lg:sticky lg:top-0 lg:bottom-auto lg:left-auto flex-shrink-0 shadow-lg select-none">
        
        <!-- Header Sidebar (Tinggi Tetap 64px / h-16) -->
        <div class="h-16 px-4 border-b border-white/10 flex items-center justify-between flex-shrink-0 bg-[#0B2A59] transition-all duration-200">
            <a href="{{ request()->routeIs('reviewer.*') ? route('reviewer.dashboard') : route('dosen.dashboard') }}" 
               class="flex items-center gap-3 focus:outline-none overflow-hidden"
               :class="sidebarCollapsed ? 'mx-auto' : ''"
               :title="sidebarCollapsed ? 'SIM P3M PKTJ' : ''">
                <img src="{{ asset('images/logoPKTJ.png') }}" alt="Logo PKTJ" class="h-9 w-auto object-contain flex-shrink-0">
                <div class="flex flex-col min-w-0" x-show="!sidebarCollapsed" x-transition>
                    <span class="text-sm font-bold tracking-tight text-white leading-4 whitespace-nowrap">SIM P3M</span>
                    <span class="text-[10px] text-yellow-400 font-medium leading-3 truncate max-w-[152px]">Politeknik Keselamatan Transportasi Jalan</span>
                </div>
            </a>
            <!-- Tombol Toggle Kecilkan / Perbesar di Sidebar (Desktop) -->
            <button @click="toggleCollapse()" 
                    type="button" 
                    class="hidden lg:flex items-center justify-center w-7 h-7 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                    :title="sidebarCollapsed ? 'Perbesar Sidebar' : 'Kecilkan Sidebar'">
                <svg class="w-4 h-4 transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
            <!-- Tombol Tutup Sidebar Mobile -->
            <button @click="sidebarOpen = false" type="button" aria-label="Tutup Menu" class="lg:hidden min-h-[44px] min-w-[44px] flex items-center justify-center text-blue-100 hover:text-white p-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Panel Profil Pengguna & Saklar Peran Terpadu di Sidebar -->
        <div class="p-3 border-b border-white/10 bg-[#071D3F] transition-all duration-200">
            <div class="p-3 rounded-xl bg-white/5 border border-white/10 space-y-2"
                 :class="sidebarCollapsed ? 'flex flex-col items-center p-2' : ''">
                <div class="flex items-center gap-3 min-w-0" :class="sidebarCollapsed ? 'justify-center' : ''">
                    <div class="w-8 h-8 rounded-full bg-yellow-500 text-slate-900 font-bold text-xs flex items-center justify-center flex-shrink-0"
                         :title="sidebarCollapsed ? '{{ Auth::user()->name }} (Mode: {{ request()->routeIs('reviewer.*') ? 'Reviewer' : 'Dosen / Peneliti' }})' : ''">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="truncate" x-show="!sidebarCollapsed" x-transition>
                        <div class="text-xs font-bold text-white truncate leading-4">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-yellow-300 font-medium leading-3">
                            @if(request()->routeIs('reviewer.*'))
                                Mode: Reviewer
                            @else
                                Mode: Dosen / Peneliti
                            @endif
                        </div>
                    </div>
                </div>

                @if(Auth::check() && Auth::user()->isMultiRole())
                    <div x-data="{ openRoleSwitch: false }" class="relative pt-1 w-full" x-show="!sidebarCollapsed" x-transition>
                        <button @click="openRoleSwitch = !openRoleSwitch" 
                                type="button" 
                                class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-[11px] font-semibold transition-colors focus:outline-none cursor-pointer">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                <span>Pindah Peran</span>
                            </span>
                            <svg class="w-3 h-3 text-slate-300 transition-transform duration-150" :class="openRoleSwitch ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="openRoleSwitch" 
                             @click.away="openRoleSwitch = false" 
                             x-cloak 
                             class="mt-2 p-1 rounded-xl bg-slate-900/95 border border-white/20 shadow-xl space-y-1 text-xs text-white">
                            <div class="px-2 py-1 text-[10px] uppercase font-bold text-slate-400">Pilih Panel Peran</div>
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('role.switch', 'admin') }}" class="flex items-center justify-between px-2 py-2 rounded-lg hover:bg-white/10 text-slate-200 hover:text-white font-medium transition-colors">
                                    <span>1. Administrator</span>
                                    <span class="text-[10px] text-slate-400">&rarr;</span>
                                </a>
                            @endif
                            @if(Auth::user()->isPeneliti())
                                <a href="{{ route('role.switch', 'peneliti') }}" class="flex items-center justify-between px-2 py-2 rounded-lg {{ request()->routeIs('dosen.*') ? 'bg-yellow-500/20 text-yellow-300 font-semibold' : 'hover:bg-white/10 text-slate-200 hover:text-white font-medium' }} transition-colors">
                                    <span>2. Dosen / Peneliti</span>
                                    @if(request()->routeIs('dosen.*'))
                                        <span class="text-[9px] bg-yellow-500 text-slate-900 px-1 py-1 rounded font-bold">Aktif</span>
                                    @else
                                        <span class="text-[10px] text-slate-400">&rarr;</span>
                                    @endif
                                </a>
                            @endif
                            @if(Auth::user()->isReviewer())
                                <a href="{{ route('role.switch', 'reviewer') }}" class="flex items-center justify-between px-2 py-2 rounded-lg {{ request()->routeIs('reviewer.*') ? 'bg-yellow-500/20 text-yellow-300 font-semibold' : 'hover:bg-white/10 text-slate-200 hover:text-white font-medium' }} transition-colors">
                                    <span>3. Reviewer</span>
                                    @if(request()->routeIs('reviewer.*'))
                                        <span class="text-[9px] bg-yellow-500 text-slate-900 px-1 py-1 rounded font-bold">Aktif</span>
                                    @else
                                        <span class="text-[10px] text-slate-400">&rarr;</span>
                                    @endif
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Menu Navigasi Sidebar (Scroll Mandiri) -->
        <nav class="flex-1 min-h-0 overflow-y-auto px-3 py-4 space-y-4 text-xs leading-4 [scrollbar-width:thin] [scrollbar-color:rgba(255,255,255,0.2)_transparent] [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:bg-white/20 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-white/30 [&::-webkit-scrollbar-track]:bg-transparent">
            
            @if(request()->routeIs('reviewer.*'))
                <!-- ==================== MENU PENILAI (2 MENU UTAMA) ==================== -->
                @php
                    $reviewerPendingConfirmCount = Auth::check()
                        ? \App\Models\ProposalReview::where('reviewer_id', Auth::id())
                            ->where('status_review', \App\Models\ProposalReview::STATUS_MENUNGGU)
                            ->whereNull('disetujui_review_at')
                            ->count()
                        : 0;
                    $isAssignmentsActive = request()->routeIs('reviewer.assignments.*', 'reviewer.reviews.*');
                @endphp
                <div class="space-y-2">
                    <div x-show="!sidebarCollapsed" class="px-3 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4" x-transition>Menu Penilai</div>
                    <div x-show="sidebarCollapsed" class="border-t border-white/10 my-2"></div>

                    <!-- 1. Beranda Penilai -->
                    <a href="{{ route('reviewer.dashboard') }}"
                       title="Beranda Penilai"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('reviewer.dashboard') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Beranda Penilai</span>
                    </a>

                    <!-- 2. Daftar Penugasan -->
                    <a href="{{ route('reviewer.assignments.index') }}"
                       title="Daftar Penugasan"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between gap-2 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ $isAssignmentsActive ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Daftar Penugasan</span>
                        </div>
                        @if($reviewerPendingConfirmCount > 0)
                            <span x-show="!sidebarCollapsed"
                                  class="px-2 py-1 rounded-full text-xs font-bold leading-4 flex-shrink-0 {{ $isAssignmentsActive ? 'bg-[#0B2A59] text-white' : 'bg-amber-400 text-slate-900' }}">
                                {{ $reviewerPendingConfirmCount }}
                            </span>
                        @endif
                    </a>

                    <!-- 3. Riwayat Review -->
                    <a href="{{ route('reviewer.history.index') }}"
                       title="Riwayat Review"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('reviewer.history.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Riwayat Review</span>
                    </a>
                </div>
            @else
                <!-- ==================== MENU DOSEN / PENELITI (3 MENU UTAMA) ==================== -->
                <div class="space-y-2">
                    <div x-show="!sidebarCollapsed" class="px-3 text-[10px] font-bold uppercase tracking-wider text-blue-200 leading-4" x-transition>Menu Peneliti</div>
                    <div x-show="sidebarCollapsed" class="border-t border-white/10 my-2"></div>

                    <!-- 1. Beranda -->
                    <a href="{{ route('dosen.dashboard') }}"
                       title="Beranda"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.dashboard') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Beranda</span>
                    </a>

                    <!-- 2. Usulan & Kegiatan Saya -->
                    @php
                        $sidebarPendingActionCount = Auth::check() ? \App\Models\Proposal::countPendingActionForUser(Auth::id()) : 0;
                        $isActivitiesActive = request()->routeIs(
                            'dosen.activities.*',
                            'dosen.proposals.*',
                            'dosen.monev.*',
                            'dosen.final-reports.*'
                        );
                    @endphp
                    <a href="{{ route('dosen.activities.index') }}"
                       title="Usulan & Kegiatan Saya"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between gap-2 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ $isActivitiesActive ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3 min-w-0" :class="sidebarCollapsed ? 'justify-center' : ''">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Usulan & Kegiatan Saya</span>
                        </div>
                        @if($sidebarPendingActionCount > 0)
                            <span x-show="!sidebarCollapsed"
                                  class="px-2 py-1 rounded-full text-[10px] font-bold leading-3 flex-shrink-0 {{ $isActivitiesActive ? 'bg-[#0B2A59] text-white' : 'bg-yellow-400 text-slate-900' }}"
                                  title="{{ $sidebarPendingActionCount }} kegiatan memerlukan tindak lanjut">
                                {{ $sidebarPendingActionCount }}
                            </span>
                        @endif
                    </a>

                    <!-- 3. Publikasi Saya -->
                    <a href="{{ route('dosen.publications.index') }}"
                       title="Publikasi Saya"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.publications.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Publikasi Saya</span>
                    </a>

                    <!-- 4. Panduan & Templat -->
                    <a href="{{ route('dosen.guidelines.index') }}"
                       title="Panduan & Templat"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.guidelines.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Panduan & Templat</span>
                    </a>

                    <!-- 5. Profil & Rekening -->
                    <a href="{{ route('dosen.profile.edit') }}"
                       title="Profil & Rekening"
                       :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
                       class="flex items-center min-h-[44px] py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.profile.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate leading-4" x-transition>Profil & Rekening</span>
                    </a>
                </div>
            @endif

        </nav>

        <!-- Footer Utilitas Sidebar (Selalu menempel di bagian bawah layar) -->
        <div class="flex-shrink-0 p-3 border-t border-white/10 space-y-1 text-xs bg-[#071D3F]">
            <a href="/" target="_blank" 
               title="Lihat Portal Publik"
               :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
               class="flex items-center min-h-[44px] py-2 rounded-xl text-blue-100 hover:text-white hover:bg-white/10 transition-colors leading-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                <svg class="w-4 h-4 flex-shrink-0 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate" x-transition>Lihat Portal Publik</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" 
                        title="Keluar Sistem"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'gap-3 px-3'"
                        class="w-full flex items-center min-h-[44px] py-2 rounded-xl text-rose-200 hover:text-white hover:bg-rose-900/60 transition-colors leading-4 cursor-pointer font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-400">
                    <svg class="w-4 h-4 flex-shrink-0 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span x-show="!sidebarCollapsed" class="truncate" x-transition>Keluar Sistem</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Konten Utama Panel SIM P3M -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        
        <!-- Header Bagian Atas (Tinggi Tetap 64px / h-16) -->
        <header class="bg-white border-b border-slate-200 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            <div class="flex items-center gap-3">
                <!-- Mobile Hamburger Button -->
                <button @click="sidebarOpen = true" type="button" class="lg:hidden inline-flex items-center gap-2 min-h-[44px] px-3 rounded-xl text-slate-700 hover:text-slate-900 hover:bg-slate-100 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]" title="Buka Menu Navigasi" aria-label="Buka Menu Navigasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="text-xs font-semibold leading-4">Menu</span>
                </button>

                <!-- Desktop: Tombol Sembunyikan / Tampilkan Sidebar (Hide / Show) -->
                <button @click="toggleHide()" 
                        type="button" 
                        class="hidden lg:inline-flex items-center gap-2 h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors shadow-2xs cursor-pointer"
                        :title="sidebarHidden ? 'Tampilkan Menu Sidebar' : 'Sembunyikan Menu Sidebar'">
                    <svg class="w-4 h-4 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                    </svg>
                    <span x-text="sidebarHidden ? 'Buka Sidebar' : 'Tutup Sidebar'"></span>
                </button>

                <!-- Desktop: Tombol Kecilkan / Perbesar Sidebar (Compact / Expand) -->
                <button @click="toggleCollapse()" 
                        type="button" 
                        x-show="!sidebarHidden"
                        class="hidden lg:inline-flex items-center gap-2 h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors shadow-2xs cursor-pointer"
                        :title="sidebarCollapsed ? 'Perbesar Menu Sidebar' : 'Kecilkan Menu Sidebar'">
                    <svg class="w-4 h-4 text-[#0B2A59] transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                    <span x-text="sidebarCollapsed ? 'Perbesar' : 'Kecilkan'"></span>
                </button>

                <div class="text-xs font-semibold text-slate-500 leading-4 hidden sm:block">
                    @yield('portal_name', 'Portal Pengguna SIM P3M')
                </div>
            </div>

            <!-- Profil User & Saklar Peran & Tombol Keluar -->
            <div class="flex items-center gap-3">
                <x-notification-bell />
                @if(Auth::check() && Auth::user()->isMultiRole())
                    <div x-data="{ roleSwitcherOpen: false }" class="relative">
                        <button @click="roleSwitcherOpen = !roleSwitcherOpen" 
                                type="button" 
                                class="inline-flex items-center gap-2 h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors shadow-2xs cursor-pointer">
                            <svg class="w-4 h-4 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            <span class="hidden md:inline">Pindah Peran</span>
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        
                        <div x-show="roleSwitcherOpen" 
                             @click.away="roleSwitcherOpen = false" 
                             x-cloak 
                             class="absolute right-0 mt-2 w-56 rounded-xl bg-white shadow-xl border border-slate-200 py-2 z-50 text-xs">
                            <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-slate-400 leading-4">Pilih Panel Peran</div>
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('role.switch', 'admin') }}" class="flex items-center justify-between px-3 py-2 text-slate-700 hover:bg-purple-50 hover:text-purple-900 font-medium transition-colors">
                                    <span>Panel Administrator</span>
                                    <span class="text-xs text-slate-400">&rarr;</span>
                                </a>
                            @endif
                            @if(Auth::user()->isPeneliti())
                                <a href="{{ route('role.switch', 'peneliti') }}" class="flex items-center justify-between px-3 py-2 {{ request()->routeIs('dosen.*') ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-900 font-medium' }} transition-colors">
                                    <span>Portal Dosen / Peneliti</span>
                                    @if(request()->routeIs('dosen.*'))
                                        <span class="text-[10px] bg-blue-200 text-blue-800 px-2 py-1 rounded font-bold">Aktif</span>
                                    @else
                                        <span class="text-xs text-slate-400">&rarr;</span>
                                    @endif
                                </a>
                            @endif
                            @if(Auth::user()->isReviewer())
                                <a href="{{ route('role.switch', 'reviewer') }}" class="flex items-center justify-between px-3 py-2 {{ request()->routeIs('reviewer.*') ? 'bg-amber-50 text-amber-900 font-semibold' : 'text-slate-700 hover:bg-amber-50 hover:text-amber-900 font-medium' }} transition-colors">
                                    <span>Portal Reviewer</span>
                                    @if(request()->routeIs('reviewer.*'))
                                        <span class="text-[10px] bg-amber-200 text-amber-800 px-2 py-1 rounded font-bold">Aktif</span>
                                    @else
                                        <span class="text-xs text-slate-400">&rarr;</span>
                                    @endif
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="hidden sm:flex flex-col text-right">
                    <span class="text-xs font-semibold text-slate-900 leading-4">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] text-yellow-600 font-medium leading-3">
                        @if(request()->routeIs('reviewer.*'))
                            Reviewer P3M
                        @else
                            Dosen / Peneliti @if(Auth::user()->prodi) • {{ Auth::user()->prodi->kode_prodi }} @endif
                        @endif
                    </span>
                </div>

                <div class="w-9 h-9 rounded-full bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xs ring-2 ring-[#0B2A59]/20 flex-shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center justify-center min-h-[44px] px-4 text-xs font-semibold text-white bg-rose-700 hover:bg-rose-800 rounded-lg transition-all duration-150 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 leading-4 cursor-pointer">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Area Konten Utama -->
        <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto space-y-6">
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center justify-between leading-5 shadow-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Notifikasi Error -->
            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 flex items-center justify-between leading-5 shadow-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer Panel -->
        <footer class="py-4 text-center text-xs text-slate-400 border-t border-slate-200 bg-white leading-4">
            &copy; {{ date('Y') }} P3M Politeknik Keselamatan Transportasi Jalan (PKTJ). Hak Cipta Dilindungi.
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
