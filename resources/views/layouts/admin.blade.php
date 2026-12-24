<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - CMS P3M PKTJ</title>

    <!-- Favicon / Shortcut Icon (Logo PKTJ) -->
    <link rel="icon" type="image/png" href="{{ asset('images/logoPKTJ.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logoPKTJ.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logoPKTJ.png') }}">

    <!-- Meta CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Self-Hosted TinyMCE -->
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>

    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-700 antialiased font-sans min-h-screen flex" 
      x-data="{ 
          sidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('sim_p3m_admin_sidebar_collapsed') === 'true',
          sidebarHidden: localStorage.getItem('sim_p3m_admin_sidebar_hidden') === 'true',
          toggleCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              if (this.sidebarCollapsed) {
                  this.sidebarHidden = false;
                  localStorage.setItem('sim_p3m_admin_sidebar_hidden', 'false');
              }
              localStorage.setItem('sim_p3m_admin_sidebar_collapsed', this.sidebarCollapsed);
          },
          toggleHide() {
              this.sidebarHidden = !this.sidebarHidden;
              localStorage.setItem('sim_p3m_admin_sidebar_hidden', this.sidebarHidden);
          }
      }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" 
         x-cloak
         @click="sidebarOpen = false" 
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden transition-opacity">
    </div>

    <!-- Sidebar Navigasi Admin (Lebar 256px / w-64 atau 80px / w-20 saat dikecilkan, Sticky Viewport-Locked) -->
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
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 focus:outline-none overflow-hidden"
               :class="sidebarCollapsed ? 'mx-auto' : ''"
               :title="sidebarCollapsed ? 'CMS P3M PKTJ' : ''">
                <img src="{{ asset('images/logoPKTJ.png') }}" alt="Logo PKTJ" class="h-9 w-auto object-contain flex-shrink-0">
                <div class="flex flex-col min-w-0" x-show="!sidebarCollapsed" x-transition>
                    <span class="text-sm font-bold tracking-tight text-white leading-4 whitespace-nowrap">CMS P3M</span>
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
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white p-1 rounded-lg focus:outline-none cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Panel Profil Pengguna & Saklar Peran Terpadu di Sidebar -->
        <div class="p-3 border-b border-white/10 bg-[#071D3F]">
            <div class="p-3 rounded-xl bg-white/5 border border-white/10 space-y-2">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-full bg-yellow-500 text-slate-900 font-bold text-xs flex items-center justify-center flex-shrink-0">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="truncate">
                        <div class="text-xs font-bold text-white truncate leading-4">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-yellow-300 font-medium leading-3">Mode: Administrator</div>
                    </div>
                </div>

                @if(Auth::check() && Auth::user()->isMultiRole())
                    <div x-data="{ openRoleSwitch: false }" class="relative pt-1">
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
                            <a href="{{ route('role.switch', 'admin') }}" class="flex items-center justify-between px-2 py-2 rounded-lg bg-yellow-500/20 text-yellow-300 font-semibold">
                                <span>1. Administrator</span>
                                <span class="text-[9px] bg-yellow-500 text-slate-900 px-1 py-1 rounded font-bold">Aktif</span>
                            </a>
                            @if(Auth::user()->isPeneliti())
                                <a href="{{ route('role.switch', 'peneliti') }}" class="flex items-center justify-between px-2 py-2 rounded-lg hover:bg-white/10 text-slate-200 hover:text-white font-medium transition-colors">
                                    <span>2. Dosen / Peneliti</span>
                                    <span class="text-[10px] text-slate-400">&rarr;</span>
                                </a>
                            @endif
                            @if(Auth::user()->isReviewer())
                                <a href="{{ route('role.switch', 'reviewer') }}" class="flex items-center justify-between px-2 py-2 rounded-lg hover:bg-white/10 text-slate-200 hover:text-white font-medium transition-colors">
                                    <span>3. Reviewer</span>
                                    <span class="text-[10px] text-slate-400">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Menu Navigasi Sidebar (Scroll Mandiri Bebas Hambatan) -->
        <nav class="flex-1 min-h-0 overflow-y-auto px-4 py-4 space-y-5 text-xs leading-4 [scrollbar-width:thin] [scrollbar-color:rgba(255,255,255,0.2)_transparent] [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:bg-white/20 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-white/30 [&::-webkit-scrollbar-track]:bg-transparent">
            
            <!-- Kelompok 1: Navigasi Utama -->
            <div class="space-y-1">
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 leading-4">Menu Utama</div>
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dasbor Utama</span>
                </a>
            </div>

            <!-- Kelompok 2: Manajemen Usulan & Penugasan (SIM P3M) -->
            @php
                $isAdminProposalMenuActive = request()->routeIs('admin.proposals.*', 'admin.penelitian.*', 'admin.pengabdian.*');
                $adminUnassignedCount = Auth::check() ? \App\Services\AdminProposalWorkspaceService::countTotalUnassigned() : 0;
            @endphp
            <div class="space-y-1">
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 leading-4">Manajemen Usulan (SIM)</div>
                
                <a href="{{ route('admin.proposals.index') }}" 
                   class="flex items-center justify-between gap-2 px-3 py-2 min-h-[44px] rounded-xl font-medium transition-colors {{ $isAdminProposalMenuActive ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span class="truncate">Pengelolaan Usulan & Penugasan</span>
                    </span>
                    @if($adminUnassignedCount > 0)
                        <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $isAdminProposalMenuActive ? 'bg-[#0B2A59] text-white' : 'bg-yellow-400 text-slate-900' }}">
                            {{ $adminUnassignedCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 min-h-[44px] rounded-xl font-medium transition-colors {{ (request()->routeIs('admin.users.*') || request()->routeIs('admin.settings.users*')) ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Pengguna &amp; Peran</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 min-h-[44px] rounded-xl font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Laporan &amp; Statistik</span>
                </a>
            </div>

            <!-- Kelompok 3: Database Riset & Pengabdian -->
            <div class="space-y-1">
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 leading-4">Database Riset & PkM</div>
                
                <a href="{{ route('admin.researches.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.researches.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Data Riset per Prodi</span>
                </a>

                <a href="{{ route('admin.outputs.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.outputs.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Luaran Riset (Publikasi & HKI)</span>
                </a>

                <a href="{{ route('admin.collaborations.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.collaborations.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Kerjasama Riset & PkM</span>
                </a>

                <a href="{{ route('admin.community-services.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.community-services.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    <span>Data Pengabdian (PkM)</span>
                </a>

                <a href="{{ route('admin.community-service-outputs.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.community-service-outputs.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Luaran Pengabdian</span>
                </a>
            </div>

            <!-- Kelompok 4: Publikasi Berita & Dokumen -->
            <div class="space-y-1">
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 leading-4">Publikasi & Dokumen</div>
                
                <a href="{{ route('admin.posts.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.posts.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Berita & Pengumuman</span>
                </a>

                <a href="{{ route('admin.documents.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.documents.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Dokumen, SOP & Panduan</span>
                </a>
            </div>

            <!-- Kelompok 5: Profil Lembaga & Pengaturan Portal -->
            <div class="space-y-1">
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 leading-4">Profil & Pengaturan Portal</div>

                <a href="{{ route('admin.settings.schemes-periods.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 min-h-[44px] rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.schemes-periods*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Skema & Periode Hibah</span>
                </a>

                <a href="{{ route('admin.settings.rubrics.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 min-h-[44px] rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.rubrics*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>Rubrik Penilaian</span>
                </a>

                <a href="{{ route('admin.settings.profile') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.profile*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Beranda & Video Profil</span>
                </a>

                <a href="{{ route('admin.settings.visi-misi') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.visi-misi*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    <span>Visi, Misi & Sasaran</span>
                </a>

                <a href="{{ route('admin.organization.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.organization.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Struktur Organisasi (SDM)</span>
                </a>

                <a href="{{ route('admin.settings.renstra') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.renstra*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Rencana Strategis</span>
                </a>

                <a href="{{ route('admin.settings.roadmap') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.roadmap*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>Roadmap Penelitian</span>
                </a>

                <a href="{{ route('admin.settings.header-footer') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.header-footer*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Header, Footer & Kampus</span>
                </a>
            </div>

        </nav>

        <!-- Footer Utilitas Sidebar (Selalu menempel di bagian bawah layar) -->
        <div class="flex-shrink-0 p-3 border-t border-white/10 space-y-1 text-xs bg-[#071D3F]">
            <a href="/" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-colors leading-4">
                <svg class="w-4 h-4 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat Portal Publik</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-rose-300 hover:text-white hover:bg-rose-900/60 transition-colors leading-4 cursor-pointer font-medium">
                    <svg class="w-4 h-4 flex-shrink-0 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Konten Utama Panel Admin -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        
        <!-- Header Bagian Atas -->
        <header class="bg-white border-b border-slate-200 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 cursor-pointer" title="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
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
                    @yield('breadcrumb', 'Panel Kerja Admin P3M')
                </div>
            </div>

            <!-- Profil User Admin & Role Switcher & Logout Cepat -->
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
                            <a href="{{ route('role.switch', 'admin') }}" class="flex items-center justify-between px-3 py-2 bg-purple-50 text-purple-900 font-semibold">
                                <span>Panel Administrator</span>
                                <span class="text-[10px] bg-purple-200 text-purple-800 px-2 py-1 rounded font-bold">Aktif</span>
                            </a>
                            @if(Auth::user()->isReviewer())
                                <a href="{{ route('role.switch', 'reviewer') }}" class="flex items-center justify-between px-3 py-2 text-slate-700 hover:bg-amber-50 hover:text-amber-900 font-medium transition-colors">
                                    <span>Portal Reviewer</span>
                                    <span class="text-xs text-slate-400">&rarr;</span>
                                </a>
                            @endif
                            @if(Auth::user()->isPeneliti())
                                <a href="{{ route('role.switch', 'peneliti') }}" class="flex items-center justify-between px-3 py-2 text-slate-700 hover:bg-blue-50 hover:text-blue-900 font-medium transition-colors">
                                    <span>Portal Dosen / Peneliti</span>
                                    <span class="text-xs text-slate-400">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- User Dropdown & Info -->
                <div x-data="{ userMenuOpen: false }" class="relative flex items-center">
                    <button @click="userMenuOpen = !userMenuOpen" 
                            type="button" 
                            class="flex items-center gap-3 p-1 rounded-xl hover:bg-slate-100 transition-colors focus:outline-none cursor-pointer">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-slate-900 leading-4">{{ Auth::user()->name }}</div>
                            <div class="text-[10px] text-yellow-600 font-semibold leading-3">Administrator P3M</div>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xs ring-2 ring-[#0B2A59]/20 flex-shrink-0">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <svg class="w-3 h-3 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <!-- Dropdown Menu Profil -->
                    <div x-show="userMenuOpen" 
                         @click.away="userMenuOpen = false" 
                         x-cloak 
                         class="absolute right-0 top-full mt-2 w-56 rounded-xl bg-white shadow-xl border border-slate-200 py-2 z-50 text-xs">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <div class="font-bold text-slate-900 leading-4 truncate">{{ Auth::user()->name }}</div>
                            <div class="text-[10px] text-slate-500 leading-3 mt-1 truncate">{{ Auth::user()->email ?? Auth::user()->username }}</div>
                        </div>
                        <a href="/" target="_blank" class="flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-slate-50 transition-colors leading-4">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Lihat Portal Publik</span>
                        </a>
                        <div class="my-1 border-t border-slate-100"></div>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-rose-600 hover:bg-rose-50 transition-colors leading-4 cursor-pointer font-semibold">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Keluar Sistem</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tombol Keluar Langsung di Header -->
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline m-0">
                    @csrf
                    <button type="submit" 
                            title="Keluar Sistem"
                            class="inline-flex items-center gap-2 h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-xs font-semibold text-slate-600 transition-colors shadow-2xs cursor-pointer">
                        <svg class="w-4 h-4 text-slate-500 hover:text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Wadah Halaman Konten -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center justify-between leading-5 shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Notifikasi Error -->
            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 flex items-center justify-between leading-5 shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')

        </main>

        <!-- Footer Admin -->
        <footer class="py-4 px-6 text-center text-xs text-slate-400 bg-white border-t border-slate-200 leading-4">
            &copy; {{ date('Y') }} P3M Politeknik Keselamatan Transportasi Jalan (PKTJ). Hak Cipta Dilindungi.
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
