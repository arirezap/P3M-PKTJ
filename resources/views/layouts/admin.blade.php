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

    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-700 antialiased font-sans min-h-screen flex"
      @keydown.escape.window="sidebarOpen = false"
      x-data="{
          sidebarOpen: false,
          sidebarHidden: localStorage.getItem('sim_p3m_admin_sidebar_hidden') === 'true',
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

    <!-- Sidebar Navigasi Admin -->
    <aside :class="{
               'translate-x-0': sidebarOpen,
               '-translate-x-full lg:translate-x-0': !sidebarOpen,
               'lg:hidden': sidebarHidden
           }"
           class="fixed inset-y-0 left-0 z-50 w-64 h-screen bg-[#0B2A59] text-white flex flex-col transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:bottom-auto lg:left-auto flex-shrink-0 shadow-lg select-none">

        <!-- Header Sidebar -->
        <div class="h-16 px-4 border-b border-white/10 flex items-center justify-between flex-shrink-0 bg-[#0B2A59]">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-lg min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                <img src="{{ asset('images/logoPKTJ.png') }}" alt="Logo PKTJ" class="h-8 w-auto object-contain flex-shrink-0">
                <div class="flex flex-col min-w-0">
                    <span class="text-sm font-bold tracking-tight text-white leading-4 whitespace-nowrap">CMS P3M</span>
                    <span class="text-xs text-yellow-300 font-medium leading-4 whitespace-nowrap">PKTJ Tegal</span>
                </div>
            </a>

            <button @click="sidebarOpen = false"
                    type="button"
                    aria-label="Tutup Menu Navigasi"
                    class="lg:hidden min-h-[44px] min-w-[44px] flex items-center justify-center text-blue-100 hover:text-white rounded-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Menu Navigasi Sidebar -->
        <nav aria-label="Navigasi Panel Administrator"
             class="flex-1 min-h-0 overflow-y-auto px-3 py-4 space-y-5 text-xs leading-4 [scrollbar-width:thin] [scrollbar-color:rgba(255,255,255,0.2)_transparent] [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:bg-white/20 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-white/30 [&::-webkit-scrollbar-track]:bg-transparent">

            <!-- Kelompok 1: Navigasi Utama -->
            <div class="space-y-1">
                <div class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4">Menu Utama</div>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dasbor Utama</span>
                </a>
            </div>

            <!-- Kelompok 2: Manajemen Usulan & Penugasan (SIM P3M) -->
            @php
                $isAdminProposalMenuActive = request()->routeIs('admin.proposals.*', 'admin.penelitian.*', 'admin.pengabdian.*');
                $adminUnassignedCount = Auth::check() ? \App\Services\AdminProposalWorkspaceService::countTotalUnassigned() : 0;
            @endphp
            <div class="space-y-1">
                <div class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4">Manajemen Usulan (SIM)</div>

                <a href="{{ route('admin.proposals.index') }}"
                   class="flex items-center justify-between gap-2 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ $isAdminProposalMenuActive ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span class="leading-4">Pengelolaan Usulan & Penugasan</span>
                    </span>
                    @if($adminUnassignedCount > 0)
                        <span class="px-2 py-1 rounded-full text-xs font-bold leading-4 flex-shrink-0 {{ $isAdminProposalMenuActive ? 'bg-[#0B2A59] text-white' : 'bg-yellow-400 text-slate-900' }}">
                            {{ $adminUnassignedCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ (request()->routeIs('admin.users.*') || request()->routeIs('admin.settings.users*')) ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Pengguna &amp; Peran</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.reports.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Laporan & Statistik</span>
                </a>
            </div>

            <!-- Kelompok 3: Database Riset & Pengabdian -->
            <div class="space-y-1">
                <div class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4">Database Riset & PkM</div>

                <a href="{{ route('admin.researches.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.researches.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Data Riset per Prodi</span>
                </a>

                <a href="{{ route('admin.outputs.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.outputs.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span class="leading-4">Luaran Riset (Publikasi & HKI)</span>
                </a>

                <a href="{{ route('admin.collaborations.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.collaborations.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Kerjasama Riset & PkM</span>
                </a>

                <a href="{{ route('admin.community-services.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.community-services.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    <span>Data Pengabdian (PkM)</span>
                </a>

                <a href="{{ route('admin.community-service-outputs.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.community-service-outputs.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Luaran Pengabdian</span>
                </a>
            </div>

            <!-- Kelompok 4: Publikasi Berita & Dokumen -->
            <div class="space-y-1">
                <div class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4">Publikasi & Dokumen</div>

                <a href="{{ route('admin.posts.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.posts.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Berita & Pengumuman</span>
                </a>

                <a href="{{ route('admin.documents.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.documents.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Dokumen, SOP & Panduan</span>
                </a>
            </div>

            <!-- Kelompok 5: Profil Lembaga & Pengaturan Portal -->
            <div class="space-y-1">
                <div class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4">Profil & Pengaturan Portal</div>

                <a href="{{ route('admin.settings.schemes-periods.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.settings.schemes-periods*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Skema & Periode Hibah</span>
                </a>

                <a href="{{ route('admin.settings.rubrics.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.settings.rubrics*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>Rubrik Penilaian</span>
                </a>

                <a href="{{ route('admin.settings.profile') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.settings.profile*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Beranda & Video Profil</span>
                </a>

                <a href="{{ route('admin.settings.visi-misi') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.settings.visi-misi*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    <span>Visi, Misi & Sasaran</span>
                </a>

                <a href="{{ route('admin.organization.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.organization.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Struktur Organisasi (SDM)</span>
                </a>

                <a href="{{ route('admin.settings.renstra') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.settings.renstra*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Rencana Strategis</span>
                </a>

                <a href="{{ route('admin.settings.roadmap') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.settings.roadmap*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>Roadmap Penelitian</span>
                </a>

                <a href="{{ route('admin.settings.header-footer') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('admin.settings.header-footer*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Header, Footer & Kampus</span>
                </a>
            </div>

        </nav>

        <!-- Footer Utilitas Sidebar -->
        <div class="flex-shrink-0 p-3 border-t border-white/10 text-xs bg-[#071D3F]">
            <a href="/" target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl text-blue-100 hover:text-white hover:bg-white/10 transition-colors leading-4 font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                <svg class="w-4 h-4 flex-shrink-0 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat Portal Publik</span>
            </a>
        </div>

    </aside>

    <!-- Konten Utama Panel Admin -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- Header Bagian Atas Terpadu -->
        <x-panel-topbar
            role-label="Mode: Administrator"
            :breadcrumb="trim($__env->yieldContent('breadcrumb', 'Panel Kerja Admin P3M'))"
            active-panel="admin" />

        <!-- Wadah Halaman Konten -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center justify-between leading-5 shadow-sm" role="status">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Notifikasi Error -->
            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 flex items-center justify-between leading-5 shadow-sm" role="alert">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')

        </main>

        <!-- Footer Admin -->
        <footer class="py-4 px-6 text-center text-xs text-slate-600 bg-white border-t border-slate-200 leading-4">
            &copy; {{ date('Y') }} P3M Politeknik Keselamatan Transportasi Jalan (PKTJ). Hak Cipta Dilindungi.
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
