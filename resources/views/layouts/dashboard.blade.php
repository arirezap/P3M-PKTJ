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
          sidebarHidden: localStorage.getItem('sim_p3m_sidebar_hidden') === 'true',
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

    <!-- Sidebar Navigasi SIM P3M -->
    <aside :class="{
               'translate-x-0': sidebarOpen,
               '-translate-x-full lg:translate-x-0': !sidebarOpen,
               'lg:hidden': sidebarHidden
           }"
           class="fixed inset-y-0 left-0 z-50 w-64 h-screen bg-[#0B2A59] text-white flex flex-col transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:bottom-auto lg:left-auto flex-shrink-0 shadow-lg select-none">

        <!-- Header Sidebar -->
        <div class="h-16 px-4 border-b border-white/10 flex items-center justify-between flex-shrink-0 bg-[#0B2A59]">
            <a href="{{ request()->routeIs('reviewer.*') ? route('reviewer.dashboard') : route('dosen.dashboard') }}"
               class="flex items-center gap-3 rounded-lg min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                <img src="{{ asset('images/logoPKTJ.png') }}" alt="Logo PKTJ" class="h-8 w-auto object-contain flex-shrink-0">
                <div class="flex flex-col min-w-0">
                    <span class="text-sm font-bold tracking-tight text-white leading-4 whitespace-nowrap">SIM P3M</span>
                    <span class="text-xs text-yellow-300 font-medium leading-4 whitespace-nowrap">PKTJ Tegal</span>
                </div>
            </a>

            <!-- Tombol Tutup Sidebar Mobile -->
            <button @click="sidebarOpen = false"
                    type="button"
                    aria-label="Tutup Menu Navigasi"
                    class="lg:hidden min-h-[44px] min-w-[44px] flex items-center justify-center text-blue-100 hover:text-white rounded-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Menu Navigasi Sidebar -->
        <nav aria-label="Navigasi Panel SIM P3M"
             class="flex-1 min-h-0 overflow-y-auto px-3 py-4 space-y-4 text-xs leading-4 [scrollbar-width:thin] [scrollbar-color:rgba(255,255,255,0.2)_transparent] [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:bg-white/20 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-white/30 [&::-webkit-scrollbar-track]:bg-transparent">

            @if(request()->routeIs('reviewer.*'))
                <!-- ==================== MENU PENILAI ==================== -->
                @php
                    $reviewerPendingConfirmCount = Auth::check()
                        ? \App\Models\ProposalReview::where('reviewer_id', Auth::id())
                            ->where('status_review', \App\Models\ProposalReview::STATUS_MENUNGGU)
                            ->whereNull('disetujui_review_at')
                            ->count()
                        : 0;
                    $isAssignmentsActive = request()->routeIs('reviewer.assignments.*', 'reviewer.reviews.*');
                @endphp
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4">Menu Penilai</div>

                    <a href="{{ route('reviewer.dashboard') }}"
                       class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('reviewer.dashboard') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span class="leading-4">Beranda Penilai</span>
                    </a>

                    <a href="{{ route('reviewer.assignments.index') }}"
                       class="flex items-center justify-between gap-2 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ $isAssignmentsActive ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span class="leading-4">Daftar Penugasan</span>
                        </div>
                        @if($reviewerPendingConfirmCount > 0)
                            <span class="px-2 py-1 rounded-full text-xs font-bold leading-4 flex-shrink-0 {{ $isAssignmentsActive ? 'bg-[#0B2A59] text-white' : 'bg-amber-400 text-slate-900' }}">
                                {{ $reviewerPendingConfirmCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('reviewer.history.index') }}"
                       class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('reviewer.history.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="leading-4">Riwayat Review</span>
                    </a>
                </div>
            @else
                <!-- ==================== MENU DOSEN / PENELITI ==================== -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-blue-200 leading-4">Menu Peneliti</div>

                    <a href="{{ route('dosen.dashboard') }}"
                       class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.dashboard') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span class="leading-4">Beranda</span>
                    </a>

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
                       class="flex items-center justify-between gap-2 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ $isActivitiesActive ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            <span class="leading-4">Usulan & Kegiatan Saya</span>
                        </div>
                        @if($sidebarPendingActionCount > 0)
                            <span class="px-2 py-1 rounded-full text-xs font-bold leading-4 flex-shrink-0 {{ $isActivitiesActive ? 'bg-[#0B2A59] text-white' : 'bg-yellow-400 text-slate-900' }}"
                                  title="{{ $sidebarPendingActionCount }} kegiatan memerlukan tindak lanjut">
                                {{ $sidebarPendingActionCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('dosen.publications.index') }}"
                       class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.publications.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span class="leading-4">Publikasi Saya</span>
                    </a>

                    <a href="{{ route('dosen.guidelines.index') }}"
                       class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.guidelines.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span class="leading-4">Panduan & Templat</span>
                    </a>

                    <a href="{{ route('dosen.profile.edit') }}"
                       class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-xl font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 {{ request()->routeIs('dosen.profile.*') ? 'bg-yellow-500 text-slate-900 font-semibold shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="leading-4">Profil & Rekening</span>
                    </a>
                </div>
            @endif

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

    <!-- Konten Utama Panel SIM P3M -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- Header Bagian Atas Terpadu -->
        <x-panel-topbar
            :role-label="request()->routeIs('reviewer.*') ? 'Mode: Reviewer' : 'Mode: Dosen / Peneliti'"
            :breadcrumb="trim($__env->yieldContent('portal_name', 'Portal Pengguna SIM P3M'))"
            :active-panel="request()->routeIs('reviewer.*') ? 'reviewer' : 'peneliti'"
            :prodi-code="request()->routeIs('reviewer.*') ? null : optional(Auth::user()->prodi)->kode_prodi" />

        <!-- Area Konten Utama -->
        <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto space-y-6">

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

        <!-- Footer Panel -->
        <footer class="py-4 px-6 text-center text-xs text-slate-600 border-t border-slate-200 bg-white leading-4">
            &copy; {{ date('Y') }} P3M Politeknik Keselamatan Transportasi Jalan (PKTJ). Hak Cipta Dilindungi.
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
