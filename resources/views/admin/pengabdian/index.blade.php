@extends('layouts.admin')

@section('title', 'Manajemen Pengabdian kepada Masyarakat')
@section('breadcrumb', 'Pengabdian / Usulan & Pemantauan Progres')

@section('content')
<div class="space-y-6" x-data="{
    detailModalOpen: false,
    assignModalOpen: false,
    trackingModalOpen: false,
    archiveModalOpen: false,
    selectedProposal: null,
    openDetail(prop) {
        this.selectedProposal = prop;
        this.detailModalOpen = true;
        this.assignModalOpen = false;
        this.trackingModalOpen = false;
        this.archiveModalOpen = false;
    },
    closeDetail() {
        this.detailModalOpen = false;
    },
    openAssignFromDetail() {
        this.detailModalOpen = false;
        this.assignModalOpen = true;
        this.trackingModalOpen = false;
        this.archiveModalOpen = false;
    },
    openAssignDirect(prop) {
        this.selectedProposal = prop;
        this.assignModalOpen = true;
        this.detailModalOpen = false;
        this.trackingModalOpen = false;
        this.archiveModalOpen = false;
    },
    closeAssign() {
        this.assignModalOpen = false;
        this.selectedProposal = null;
    },
    openTracking(prop) {
        this.selectedProposal = prop;
        this.trackingModalOpen = true;
        this.detailModalOpen = false;
        this.assignModalOpen = false;
        this.archiveModalOpen = false;
    },
    closeTracking() {
        this.trackingModalOpen = false;
        this.selectedProposal = null;
    },
    openArchiveDetail(prop) {
        this.selectedProposal = prop;
        this.archiveModalOpen = true;
        this.detailModalOpen = false;
        this.assignModalOpen = false;
        this.trackingModalOpen = false;
    },
    closeArchiveDetail() {
        this.archiveModalOpen = false;
        this.selectedProposal = null;
    }
}">
    
    <!-- Header Modul Pengabdian kepada Masyarakat -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">
                Manajemen Usulan & Progres Pengabdian kepada Masyarakat (PkM)
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2 max-w-3xl leading-5">
                Kelola usulan PkM dosen berbasis kemitraan desa binaan dan bengkel rakyat, tugaskan reviewer, dan pantau seluruh siklus progres mulai dari <em>submission</em> hingga <em>archive</em>.
            </p>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            @if($stats['butuh_reviewer'] > 0)
                <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 leading-4">
                    <span class="w-2 h-2 rounded-full bg-amber-500 mr-2 animate-pulse"></span>
                    <span>{{ $stats['butuh_reviewer'] }} Usulan PkM Perlu Reviewer</span>
                </span>
            @else
                <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 leading-4">
                    <span>Semua Reviewer Terpenuhi</span>
                </span>
            @endif
        </div>
    </div>

    <!-- BAR VISUAL PIPELINE 7 TAHAPAN SIKLUS PKM (SUBMISSION HINGGA ARCHIVE) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 leading-4">Alur Pemantauan Kegiatan</span>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Pipeline Tahapan Siklus Pengabdian Masyarakat</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">
                    Klik kartu tahapan untuk memfilter daftar usulan. Klik kembali kartu yang aktif untuk membatalkan filter.
                </p>
            </div>
            <div class="flex items-center gap-3">
                @if($selectedStatus !== 'semua' && !empty($selectedStatus))
                    <a href="{{ route('admin.pengabdian.index', request()->except('status', 'page')) }}" 
                       class="inline-flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition-colors shadow-2xs"
                       title="Hapus penyaringan status tahapan saat ini">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span>Hapus Filter Tahapan</span>
                    </a>
                @endif
                <div class="text-xs text-slate-500 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200 leading-4">
                    Total <strong class="text-[#0B2A59]">{{ $stats['total'] }}</strong> Usulan Terdata
                </div>
            </div>
        </div>

        @php
            $pipelineStages = [
                ['key' => 'diajukan', 'step' => '1. Submission', 'count' => $stats['submission'], 'badge' => 'Masuk', 'color' => 'text-blue-700 bg-blue-50'],
                ['key' => 'verifikasi_administrasi', 'step' => '2. Verifikasi', 'count' => $stats['verifikasi'], 'badge' => 'Berkas', 'color' => 'text-indigo-700 bg-indigo-50'],
                ['key' => 'sedang_direview', 'step' => '3. Penilaian', 'count' => $stats['review'], 'badge' => 'Reviewer', 'color' => 'text-purple-700 bg-purple-50'],
                ['key' => 'revisi', 'step' => '4. Revisi', 'count' => $stats['revisi'], 'badge' => 'Perbaikan', 'color' => 'text-amber-700 bg-amber-50'],
                ['key' => 'diterima', 'step' => '5. Didanai', 'count' => $stats['diterima'], 'badge' => 'Lolos SK', 'color' => 'text-emerald-700 bg-emerald-50'],
                ['key' => 'pelaksanaan', 'step' => '6. Pelaksanaan', 'count' => $stats['pelaksanaan'], 'badge' => 'Monev', 'color' => 'text-teal-700 bg-teal-50'],
                ['key' => 'archive', 'step' => '7. Arsip', 'count' => $stats['archive'], 'badge' => 'Selesai', 'color' => 'text-slate-700 bg-slate-100'],
            ];
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 text-center">
            @foreach($pipelineStages as $stage)
                @php
                    $isActive = ($selectedStatus === $stage['key']);
                    $targetUrl = $isActive
                        ? route('admin.pengabdian.index', request()->except('status', 'page'))
                        : route('admin.pengabdian.index', array_merge(request()->except('status', 'page'), ['status' => $stage['key'], 'tab' => 'masuk']));
                @endphp
                <a href="{{ $targetUrl }}"
                   title="{{ $isActive ? 'Filter tahapan aktif. Klik untuk membatalkan filter dan menampilkan semua usulan' : 'Klik untuk menyaring usulan pada tahapan ' . $stage['step'] }}"
                   class="relative p-4 rounded-xl border transition-all flex flex-col justify-between group min-h-[104px] {{ $isActive ? 'border-[#0B2A59] bg-blue-50/70 shadow-xs ring-2 ring-[#0B2A59]' : 'border-slate-200 hover:border-[#0B2A59] hover:bg-slate-50/60 bg-white' }}">
                    
                    <div class="flex items-center justify-between gap-1 w-full">
                        <span class="text-xs font-semibold leading-4 {{ $isActive ? 'text-[#0B2A59] font-bold' : 'text-slate-500 group-hover:text-[#0B2A59]' }}">
                            {{ $stage['step'] }}
                        </span>
                        @if($isActive)
                            <span class="w-4 h-4 rounded-full bg-[#0B2A59] text-white flex items-center justify-center shrink-0" title="Filter Aktif">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </span>
                        @endif
                    </div>

                    <div class="text-xl font-black my-2 leading-6 {{ $isActive ? 'text-[#0B2A59]' : 'text-slate-800 group-hover:text-[#0B2A59]' }}">
                        {{ $stage['count'] }}
                    </div>

                    <div class="flex items-center justify-between gap-1 w-full">
                        <span class="text-xs font-medium leading-4 px-2 py-1 rounded {{ $stage['color'] }}">
                            {{ $stage['badge'] }}
                        </span>
                        @if($isActive)
                            <span class="text-[10px] text-rose-700 font-semibold group-hover:underline">Batal ✕</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- 4 MENU UTAMA MEJA KERJA PENGABDIAN MASYARAKAT (SESUAI DOKUMEN ACUAN) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-2 shadow-xs">
        <nav class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 text-xs font-semibold">
            <a href="{{ route('admin.pengabdian.index', array_merge(request()->except('tab', 'status', 'page'), ['tab' => 'masuk'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors {{ $selectedTab === 'masuk' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <span class="truncate">Daftar Proposal dan Laporan Masuk</span>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'masuk' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $tabCounts['masuk'] }}
                </span>
            </a>

            <a href="{{ route('admin.pengabdian.index', array_merge(request()->except('tab', 'status', 'page'), ['tab' => 'belum_ditugaskan'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors {{ $selectedTab === 'belum_ditugaskan' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <div class="truncate">
                    <span class="block truncate">Belum Ditugaskan</span>
                    <span class="block text-[11px] font-normal opacity-80 truncate">(Penugasan)</span>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'belum_ditugaskan' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $tabCounts['belum_ditugaskan'] }}
                </span>
            </a>

            <a href="{{ route('admin.pengabdian.index', array_merge(request()->except('tab', 'status', 'page'), ['tab' => 'sedang_ditugaskan'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors {{ $selectedTab === 'sedang_ditugaskan' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <div class="truncate">
                    <span class="block truncate">Sedang Ditugaskan</span>
                    <span class="block text-[11px] font-normal opacity-80 truncate">(Pemantauan Berkas)</span>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'sedang_ditugaskan' ? 'bg-white/20 text-white' : 'bg-purple-100 text-purple-800' }}">
                    {{ $tabCounts['sedang_ditugaskan'] }}
                </span>
            </a>

            <a href="{{ route('admin.pengabdian.index', array_merge(request()->except('tab', 'status', 'page'), ['tab' => 'arsip'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors {{ $selectedTab === 'arsip' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <div class="truncate">
                    <span class="block truncate">Arsip Selesai</span>
                    <span class="block text-[11px] font-normal opacity-80 truncate">(Berkas Tuntas)</span>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'arsip' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $tabCounts['arsip'] }}
                </span>
            </a>
        </nav>
    </div>

    <!-- BANNER PANDUAN KHUSUS TAB BELUM DITUGASKAN (SUB MENU PENUGASAN) -->
    @if($selectedTab === 'belum_ditugaskan')
        <div class="bg-amber-50/80 border border-amber-200 rounded-2xl p-4 sm:p-5 text-xs text-amber-900 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-amber-700 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="space-y-1">
                <strong class="font-bold text-amber-900 block text-sm leading-5">Antrean Usulan Belum Ditugaskan (Sub Menu Penugasan)</strong>
                <p class="leading-5 text-amber-800">
                    Daftar usulan PKM yang telah masuk dalam jangka waktu lama tapi belum menerima reviewer. Silakan klik pada <strong>Judul Usulan</strong> untuk melihat ringkasan usulan dan kelengkapan 3 berkas, lalu klik tombol <strong>Lakukan Penugasan Reviewer</strong> untuk memilih penilai serta menujukan berkas (proposal, monev, dan laporan kegiatan).
                </p>
            </div>
        </div>
    @endif

    <!-- BANNER PANDUAN KHUSUS TAB SEDANG DITUGASKAN (PEMANTAUAN BERKAS) -->
    @if($selectedTab === 'sedang_ditugaskan')
        <div class="bg-purple-50/80 border border-purple-200 rounded-2xl p-4 sm:p-5 text-xs text-purple-900 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-purple-700 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            <div class="space-y-1">
                <strong class="font-bold text-purple-900 block text-sm leading-5">Daftar Berkas PKM Sedang Ditugaskan (Pemantauan Berkas)</strong>
                <p class="leading-5 text-purple-800">
                    Daftar usulan PKM yang saat ini sedang dalam proses peninjauan oleh reviewer (mencakup evaluasi proposal awal, monev pelaksanaan lapangan, hingga review laporan kegiatan & SPJ 100%). Klik tombol <strong>Pantau Tahapan Berkas</strong> untuk memantau status setiap berkas yang diunggah, batas waktu penilaian, serta masukan catatan evaluasi reviewer.
                </p>
            </div>
        </div>
    @endif

    <!-- BANNER PANDUAN KHUSUS TAB ARSIP (BERKAS PENGABDIAN SELESAI) -->
    @if($selectedTab === 'arsip')
        <div class="bg-slate-100/90 border border-slate-300 rounded-2xl p-4 sm:p-5 text-xs text-slate-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-slate-700 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            <div class="space-y-1">
                <strong class="font-bold text-[#0B2A59] block text-sm leading-5">Dokumentasi Arsip Pengabdian kepada Masyarakat Selesai</strong>
                <p class="leading-5 text-slate-600">
                    Daftar seluruh berkas dan dokumen kegiatan PkM dosen berbasis kemitraan desa binaan/bengkel rakyat yang telah selesai secara menyeluruh (mencakup usulan proposal, monev pelaksanaan lapangan, hingga laporan kegiatan & SPJ 100%). Seluruh berkas tersimpan rapi untuk keperluan akreditasi program studi dan audit institusi. Anda dapat mencetak lembar rekapitulasi capaian atau membuka kembali usulan jika terdapat penyesuaian administratif.
                </p>
            </div>
        </div>
    @endif

    <!-- FILTER PENCARIAN & SELEKSI PRODI SERTA 3 JENIS BERKAS -->
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-xs">
        <form method="GET" action="{{ route('admin.pengabdian.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <input type="hidden" name="tab" value="{{ $selectedTab }}">
            
            <!-- 1. Filter Status Dropdown -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Status Tahapan</label>
                <select name="status" onchange="this.form.submit()" class="w-full h-10 border-slate-300 rounded-lg text-xs leading-4">
                    <option value="semua" {{ $selectedStatus === 'semua' ? 'selected' : '' }}>Semua Tahapan</option>
                    <option value="butuh_reviewer" {{ $selectedStatus === 'butuh_reviewer' ? 'selected' : '' }}>Perlu Reviewer Segera</option>
                    <option value="diajukan" {{ $selectedStatus === 'diajukan' ? 'selected' : '' }}>1. Submission (Baru Diajukan)</option>
                    <option value="verifikasi_administrasi" {{ $selectedStatus === 'verifikasi_administrasi' ? 'selected' : '' }}>2. Verifikasi Berkas</option>
                    <option value="sedang_direview" {{ $selectedStatus === 'sedang_direview' ? 'selected' : '' }}>3. Sedang Dinilai Reviewer</option>
                    <option value="revisi" {{ $selectedStatus === 'revisi' ? 'selected' : '' }}>4. Perbaikan Revisi</option>
                    <option value="diterima" {{ $selectedStatus === 'diterima' ? 'selected' : '' }}>5. Didanai (Lolos SK)</option>
                    <option value="pelaksanaan" {{ $selectedStatus === 'pelaksanaan' ? 'selected' : '' }}>6. Pelaksanaan & Monev</option>
                    <option value="archive" {{ $selectedStatus === 'archive' ? 'selected' : '' }}>7. Archive (Arsip Selesai)</option>
                    <option value="ditolak" {{ $selectedStatus === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- 2. Filter 3 Program Studi PKTJ -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Program Studi</label>
                <select name="prodi" onchange="this.form.submit()" class="w-full h-10 border-slate-300 rounded-lg text-xs leading-4">
                    <option value="semua" {{ $selectedProdi === 'semua' ? 'selected' : '' }}>Semua Prodi</option>
                    @foreach($prodis as $p)
                        <option value="{{ $p->kode_prodi }}" {{ $selectedProdi == $p->kode_prodi ? 'selected' : '' }}>
                            {{ $p->jenjang }} {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 3. Filter Kelengkapan 3 Jenis Berkas -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Kelengkapan Berkas</label>
                <select name="berkas" onchange="this.form.submit()" class="w-full h-10 border-slate-300 rounded-lg text-xs leading-4">
                    <option value="semua" {{ $selectedBerkas === 'semua' ? 'selected' : '' }}>Semua Jenis Berkas</option>
                    <option value="proposal" {{ $selectedBerkas === 'proposal' ? 'selected' : '' }}>Hanya Berkas Proposal</option>
                    <option value="monev" {{ $selectedBerkas === 'monev' ? 'selected' : '' }}>Sudah Unggah Monev</option>
                    <option value="laporan" {{ $selectedBerkas === 'laporan' ? 'selected' : '' }}>Sudah Laporan Kegiatan</option>
                </select>
            </div>

            <!-- 4. Filter Tahun Anggaran -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Tahun Anggaran</label>
                <select name="tahun" onchange="this.form.submit()" class="w-full h-10 border-slate-300 rounded-lg text-xs leading-4">
                    <option value="semua" {{ $selectedYear === 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 5. Cari Kata Kunci -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Cari Judul / Kode / Pengusul</label>
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Ketik kata kunci..." class="w-full h-10 border-slate-300 rounded-lg text-xs leading-4">
                    <button type="submit" class="h-10 px-4 bg-[#0B2A59] text-white text-xs font-semibold rounded-lg hover:bg-blue-900 leading-4">Cari</button>
                    @if(request()->hasAny(['status', 'prodi', 'berkas', 'tahun', 'search']))
                        <a href="{{ route('admin.pengabdian.index', ['tab' => $selectedTab]) }}" class="h-10 px-3 border border-slate-300 text-slate-600 text-xs font-medium rounded-lg hover:bg-slate-50 flex items-center leading-4">Reset</a>
                    @endif
                </div>
            </div>

        </form>
    </div>

    <!-- TABEL DATA USULAN & PENUGASAN REVIEWER PKM -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-4 px-4 min-w-[260px]">Kode & Judul PkM</th>
                        <th class="py-4 px-4 min-w-[240px]">Tiga Jenis Berkas</th>
                        <th class="py-4 px-4 min-w-[180px]">Ketua Pengusul & Prodi</th>
                        <th class="py-4 px-4 min-w-[140px]">Tahun & Anggaran</th>
                        <th class="py-4 px-4 min-w-[180px]">Status & Reviewer</th>
                        <th class="py-4 px-4 text-right min-w-[180px]">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($proposals as $prop)
                        @php
                            $waitingDays = $prop->created_at ? (int) $prop->created_at->diffInDays(now()) : 0;
                            $isLongWaiting = $waitingDays >= 3;
                            
                            $statusBadge = match($prop->status) {
                                'diajukan' => 'bg-blue-100 text-blue-800',
                                'verifikasi_administrasi' => 'bg-indigo-100 text-indigo-800',
                                'sedang_direview' => 'bg-purple-100 text-purple-800',
                                'revisi' => 'bg-amber-100 text-amber-800',
                                'diterima' => 'bg-emerald-100 text-emerald-800',
                                'pelaksanaan' => 'bg-teal-100 text-teal-800',
                                'archive' => 'bg-slate-100 text-slate-800 border border-slate-300',
                                'ditolak' => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                            $statusLabel = match($prop->status) {
                                'diajukan' => '1. Submission Masuk',
                                'verifikasi_administrasi' => '2. Verifikasi Berkas',
                                'sedang_direview' => '3. Sedang Dinilai',
                                'revisi' => '4. Perbaikan Revisi',
                                'diterima' => '5. Didanai (Lolos SK)',
                                'pelaksanaan' => '6. Pelaksanaan & Monev',
                                'archive' => '7. Archive (Selesai)',
                                'ditolak' => 'Ditolak',
                                default => ucwords(str_replace('_', ' ', $prop->status)),
                            };

                            $reviewsPayload = $prop->reviews->map(function($r) {
                                $deadlineCountdown = null;
                                $isOverdue = false;
                                if ($r->batas_waktu_review) {
                                    $deadlineDate = \Carbon\Carbon::parse($r->batas_waktu_review)->startOfDay();
                                    $today = now()->startOfDay();
                                    $diffDays = (int) $today->diffInDays($deadlineDate, false);
                                    if ($diffDays > 0) {
                                        $deadlineCountdown = "Sisa {$diffDays} hari";
                                        $isOverdue = false;
                                    } elseif ($diffDays === 0) {
                                        $deadlineCountdown = "Batas Hari ini";
                                        $isOverdue = false;
                                    } else {
                                        $absDiff = abs($diffDays);
                                        $deadlineCountdown = "Terlambat {$absDiff} hari";
                                        $isOverdue = true;
                                    }
                                }
                                return [
                                    'id' => $r->id,
                                    'reviewer_name' => $r->reviewer ? $r->reviewer->name : 'Reviewer',
                                    'reviewer_nidn' => ($r->reviewer && $r->reviewer->nidn_nip) ? $r->reviewer->nidn_nip : '-',
                                    'reviewer_prodi' => ($r->reviewer && $r->reviewer->prodi) ? ($r->reviewer->prodi->jenjang . ' ' . $r->reviewer->prodi->kode_prodi) : 'Umum',
                                    'status_review' => $r->status_review,
                                    'persetujuan_komitmen' => (bool) $r->persetujuan_komitmen,
                                    'disetujui_review_at' => $r->disetujui_review_at ? $r->disetujui_review_at->translatedFormat('d M Y H:i') : null,
                                    'batas_waktu_formatted' => $r->batas_waktu_review ? \Carbon\Carbon::parse($r->batas_waktu_review)->translatedFormat('d F Y') : '-',
                                    'deadline_countdown' => $deadlineCountdown,
                                    'is_overdue' => $isOverdue,
                                    'skor' => $r->total_skor !== null ? number_format((float)$r->total_skor, 2) : '-',
                                    'rekomendasi' => $r->rekomendasi ?? 'Belum ada rekomendasi',
                                    'catatan_reviewer' => $r->catatan_reviewer ?? 'Belum ada catatan evaluasi',
                                    'file_catatan_revisi' => $r->file_catatan_revisi ? asset('storage/' . $r->file_catatan_revisi) : null,
                                ];
                            });

                            $monevPayload = null;
                            if ($prop->monev) {
                                $monevPayload = [
                                    'id' => $prop->monev->id,
                                    'file_monev' => ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran) ? asset('storage/' . ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran)) : null,
                                    'file_bukti_luaran' => $prop->monev->file_bukti_luaran ? asset('storage/' . $prop->monev->file_bukti_luaran) : null,
                                    'status_monev' => $prop->monev->status_monev,
                                    'status_monev_label' => match($prop->monev->status_monev) {
                                        'draft' => 'Draf',
                                        'terkirim', 'diajukan' => '1. Terkirim',
                                        'proses_penilaian', 'dalam_penilaian', 'revisi' => '2. Proses Penilaian',
                                        'dinilai', 'selesai' => '3. Selesai',
                                        default => ucwords(str_replace('_', ' ', $prop->monev->status_monev ?? 'Belum Ada')),
                                    },
                                    'skor_monev' => $prop->monev->total_skor_monev !== null ? number_format((float)$prop->monev->total_skor_monev, 2) : '-',
                                    'catatan_monev' => $prop->monev->catatan_reviewer ?? 'Belum ada catatan evaluasi monev',
                                    'tanggal_monev_formatted' => $prop->monev->tanggal_monev ? $prop->monev->tanggal_monev->translatedFormat('d F Y') : '-',
                                ];
                            }

                            $finalReportPayload = null;
                            if ($prop->finalReport) {
                                $finalReportPayload = [
                                    'id' => $prop->finalReport->id,
                                    'file_laporan' => $prop->finalReport->file_laporan_akhir ? asset('storage/' . $prop->finalReport->file_laporan_akhir) : null,
                                    'file_spj' => ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj) ? asset('storage/' . ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj)) : null,
                                    'file_revisi' => $prop->finalReport->file_revisi_laporan ? asset('storage/' . $prop->finalReport->file_revisi_laporan) : null,
                                    'status_laporan' => $prop->finalReport->status_laporan,
                                    'status_laporan_label' => match($prop->finalReport->status_laporan) {
                                        'draft' => 'Draf',
                                        'diajukan' => 'Diajukan',
                                        'dalam_review' => 'Sedang Direview',
                                        'revisi' => 'Perlu Perbaikan',
                                        'diterima' => 'Diterima & Disetujui',
                                        default => ucwords(str_replace('_', ' ', $prop->finalReport->status_laporan ?? 'Belum Ada')),
                                    },
                                    'skor_laporan' => $prop->finalReport->total_skor_laporan !== null ? number_format((float)$prop->finalReport->total_skor_laporan, 2) : '-',
                                    'catatan_laporan' => $prop->finalReport->catatan_reviewer ?? 'Belum ada catatan review laporan',
                                    'file_catatan_revisi' => $prop->finalReport->file_catatan_revisi ? asset('storage/' . $prop->finalReport->file_catatan_revisi) : null,
                                    'tanggal_penyerahan_formatted' => $prop->finalReport->tanggal_penyerahan ? $prop->finalReport->tanggal_penyerahan->translatedFormat('d F Y') : '-',
                                ];
                            }

                            $propPayload = [
                                'id' => $prop->id,
                                'kode_usulan' => $prop->kode_usulan,
                                'judul' => $prop->judul,
                                'skema' => $prop->skema,
                                'sumber_dana' => $prop->sumber_dana,
                                'total_anggaran' => number_format($prop->total_anggaran, 0, ',', '.'),
                                'tahun_anggaran' => $prop->tahun_anggaran,
                                'created_at_formatted' => $prop->created_at ? $prop->created_at->translatedFormat('d F Y') : '-',
                                'waiting_days' => $waitingDays,
                                'is_long_waiting' => $isLongWaiting,
                                'has_reviewer' => $prop->reviews->isNotEmpty(),
                                'ketua_nama' => $prop->ketua->name,
                                'ketua_nidn' => $prop->ketua->nidn_nip ?? '-',
                                'prodi' => $prop->prodi->jenjang . ' ' . $prop->prodi->kode_prodi,
                                'file_proposal' => $prop->file_proposal ? asset('storage/' . $prop->file_proposal) : null,
                                'file_revisi' => $prop->file_revisi ? asset('storage/' . $prop->file_revisi) : null,
                                'file_monev' => ($prop->monev && ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran)) ? asset('storage/' . ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran)) : null,
                                'file_laporan' => ($prop->finalReport && $prop->finalReport->file_laporan_akhir) ? asset('storage/' . $prop->finalReport->file_laporan_akhir) : null,
                                'file_spj' => ($prop->finalReport && ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj)) ? asset('storage/' . ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj)) : null,
                                'reviews' => $reviewsPayload,
                                'monev' => $monevPayload,
                                'final_report' => $finalReportPayload,
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            
                            <!-- 1. Kode & Judul PkM (Klik Judul Membuka Panel Rincian Usulan) -->
                            <td class="py-4 px-4">
                                <span class="font-bold text-[#0B2A59] block tracking-wide">{{ $prop->kode_usulan }}</span>
                                <button type="button" 
                                        @click="{{ $prop->status === 'archive' ? 'openArchiveDetail' : 'openDetail' }}({{ json_encode($propPayload) }})"
                                        class="text-left font-bold text-slate-900 hover:text-[#0B2A59] hover:underline leading-5 mt-1 block group"
                                        title="{{ $prop->status === 'archive' ? 'Klik judul untuk melihat dokumen arsip lengkap' : 'Klik judul untuk melihat rincian usulan dan melakukan penugasan reviewer' }}">
                                    <span>{{ $prop->judul }}</span>
                                </button>
                                <div class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                                    <span>Skema: <strong>{{ $prop->skema }}</strong></span>
                                    <span>•</span>
                                    <span>Sumber: {{ $prop->sumber_dana }}</span>
                                </div>
                                @if($prop->reviews->isEmpty())
                                    <div class="mt-2">
                                        @if($isLongWaiting)
                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                                <span>Menunggu {{ $waitingDays }} hari di antrean</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                <span>Menunggu {{ $waitingDays }} hari</span>
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <!-- 2. Tiga Jenis Berkas (Proposal Pengabdian, Monev, Laporan Kegiatan) -->
                            <td class="py-4 px-4 space-y-2">
                                @if($prop->status === 'archive')
                                    <div class="mb-1">
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Dokumentasi Tuntas Diarsipkan</span>
                                        </span>
                                    </div>
                                @endif
                                
                                <!-- File 1: Proposal Pengabdian (dan Revisi jika ada) -->
                                <div class="flex items-center justify-between text-xs p-2 rounded-lg bg-slate-50 border border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span class="font-semibold text-slate-800">1. Proposal</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        @if($prop->reviews->isNotEmpty())
                                            @php
                                                $completedReview = $prop->reviews->firstWhere('status_review', 'selesai');
                                            @endphp
                                            @if($completedReview)
                                                <span class="px-2 py-1 rounded text-xs font-semibold bg-emerald-100 text-emerald-800">Selesai Dinilai</span>
                                            @else
                                                <span class="px-2 py-1 rounded text-xs font-semibold bg-purple-100 text-purple-800">Sedang Dinilai</span>
                                            @endif
                                        @endif
                                        @if($prop->file_proposal)
                                            <a href="{{ asset('storage/' . $prop->file_proposal) }}" target="_blank" class="px-2 py-1 rounded bg-blue-50 text-[#0B2A59] font-semibold border border-blue-200 hover:bg-blue-100 transition-colors" title="Unduh Berkas Usulan Proposal PkM">
                                                Unduh
                                            </a>
                                        @else
                                            <span class="text-slate-400 italic">Belum Ada</span>
                                        @endif
                                        @if($prop->file_revisi)
                                            <a href="{{ asset('storage/' . $prop->file_revisi) }}" target="_blank" class="px-2 py-1 rounded bg-amber-50 text-amber-800 font-semibold border border-amber-200 hover:bg-amber-100 transition-colors" title="Unduh Berkas Revisi Proposal PkM">
                                                Revisi
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- File 2: Berkas Monev Lapangan PkM -->
                                <div class="flex items-center justify-between text-xs p-2 rounded-lg bg-slate-50 border border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                        <span class="font-semibold text-slate-800">2. Monev</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        @if($prop->monev)
                                            <span class="px-2 py-1 rounded text-xs font-semibold bg-indigo-100 text-indigo-800">
                                                {{ match($prop->monev->status_monev) {
                                                    'draft' => 'Draf',
                                                    'terkirim', 'diajukan' => '1. Terkirim',
                                                    'proses_penilaian', 'dalam_penilaian', 'revisi' => '2. Proses Penilaian',
                                                    'dinilai', 'selesai' => '3. Selesai',
                                                    default => ucwords(str_replace('_', ' ', $prop->monev->status_monev ?? 'Ada Monev'))
                                                } }}
                                            </span>
                                        @endif
                                        @if($prop->monev && ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran))
                                            <a href="{{ asset('storage/' . ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran)) }}" target="_blank" class="px-2 py-1 rounded bg-indigo-50 text-indigo-800 font-semibold border border-indigo-200 hover:bg-indigo-100 transition-colors" title="Unduh Berkas Monev Lapangan PkM">
                                                Unduh Monev
                                            </a>
                                        @else
                                            <span class="text-slate-400 italic">Belum Ada</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- File 3: Laporan Kegiatan (Laporan Akhir & SPJ 100%) -->
                                <div class="flex items-center justify-between text-xs p-2 rounded-lg bg-slate-50 border border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="font-semibold text-slate-800">3. Laporan Kegiatan</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        @if($prop->finalReport)
                                            <span class="px-2 py-1 rounded text-xs font-semibold bg-teal-100 text-teal-800">
                                                {{ match($prop->finalReport->status_laporan) {
                                                    'diterima' => 'Disetujui',
                                                    'dalam_review' => 'Sedang Direview',
                                                    'diajukan' => 'Diajukan',
                                                    'revisi' => 'Perlu Perbaikan',
                                                    default => ucwords(str_replace('_', ' ', $prop->finalReport->status_laporan ?? 'Ada Laporan'))
                                                } }}
                                            </span>
                                        @endif
                                        @if($prop->finalReport && $prop->finalReport->file_laporan_akhir)
                                            <a href="{{ asset('storage/' . $prop->finalReport->file_laporan_akhir) }}" target="_blank" class="px-2 py-1 rounded bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200 hover:bg-emerald-100 transition-colors" title="Unduh Berkas Laporan Akhir Kegiatan PkM">
                                                Laporan
                                            </a>
                                        @else
                                            <span class="text-slate-400 italic">Belum Ada</span>
                                        @endif
                                        @if($prop->finalReport && $prop->finalReport->file_spj)
                                            <a href="{{ asset('storage/' . $prop->finalReport->file_spj) }}" target="_blank" class="px-2 py-1 rounded bg-teal-50 text-teal-800 font-semibold border border-teal-200 hover:bg-teal-100 transition-colors" title="Unduh Berkas SPJ 100%">
                                                SPJ
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- 3. Ketua Pengusul & Prodi -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800 leading-4">{{ $prop->ketua->name }}</div>
                                <div class="text-xs text-slate-500 mt-1">NIDN: {{ $prop->ketua->nidn_nip ?? '-' }}</div>
                                <div class="mt-2">
                                    <span class="px-2 py-1 rounded text-xs font-bold bg-blue-50 text-[#0B2A59] border border-blue-200">
                                        {{ $prop->prodi->jenjang }} {{ $prop->prodi->kode_prodi }}
                                    </span>
                                </div>
                            </td>

                            <!-- 4. Tahun & Anggaran -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">TA {{ $prop->tahun_anggaran }}</div>
                                <div class="text-slate-600 font-semibold mt-1">
                                    Rp {{ number_format($prop->total_anggaran, 0, ',', '.') }}
                                </div>
                                @if($prop->status === 'archive')
                                    <div class="mt-1">
                                        <span class="inline-block px-2 py-1 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Realisasi 100%
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- 5. Status Progres & Reviewer -->
                            <td class="py-4 px-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $statusBadge }} leading-4 inline-block">
                                    {{ $statusLabel }}
                                </span>
                                @if($prop->catatan_admin)
                                    <div class="text-xs text-slate-400 mt-1 line-clamp-2 italic" title="{{ $prop->catatan_admin }}">
                                        "{{ $prop->catatan_admin }}"
                                    </div>
                                @endif

                                <div class="mt-2 pt-2 border-t border-slate-100">
                                    @if($prop->reviews->isEmpty())
                                        <div class="space-y-2">
                                            <span class="text-xs text-amber-700 font-medium block">Belum ada reviewer</span>
                                            <form method="POST" action="{{ route('admin.pengabdian.assign-reviewer', $prop) }}" class="flex items-center gap-1">
                                                @csrf
                                                <select name="reviewer_id" required class="h-8 border-slate-300 rounded-lg text-xs leading-4 py-1 pr-6 max-w-[160px]">
                                                    <option value="">Tugaskan...</option>
                                                    @foreach($reviewers as $rev)
                                                        <option value="{{ $rev->id }}">{{ $rev->name }} ({{ $rev->prodi->kode_prodi ?? '-' }})</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="h-8 px-3 bg-[#0B2A59] text-white text-xs font-semibold rounded-lg hover:bg-blue-900 transition-colors leading-4">Tugaskan</button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="space-y-1">
                                            @foreach($prop->reviews as $rev)
                                                <div class="p-2 rounded-lg bg-slate-50 border border-slate-100 text-xs flex items-center justify-between gap-2">
                                                    <div>
                                                        <span class="font-semibold text-slate-800 block leading-4">{{ $rev->reviewer->name }}</span>
                                                        <span class="text-xs text-slate-500">Skor: {{ $rev->total_skor !== null ? number_format((float)$rev->total_skor, 2) : '-' }} • {{ $rev->status_review }}</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- 6. Tindakan Admin & Pengarsipan -->
                            <td class="py-4 px-4 text-right space-y-2">
                                
                                @if($prop->status === 'archive')
                                    <!-- Tombol Pratinjau Dokumen Arsip Lengkap -->
                                    <div>
                                        <button type="button" 
                                                @click="openArchiveDetail({{ json_encode($propPayload) }})"
                                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold shadow-xs transition-colors leading-4 w-full justify-center">
                                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                            <span>Dokumen Arsip Lengkap</span>
                                        </button>
                                    </div>

                                    <!-- Tombol Cetak Lembar Rekapitulasi Capaian -->
                                    <div>
                                        <a href="{{ route('admin.pengabdian.print', $prop) }}" target="_blank"
                                           class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-[#0B2A59] border border-blue-200 hover:bg-blue-100 text-xs font-semibold shadow-xs transition-colors leading-4 w-full justify-center">
                                            <svg class="w-4 h-4 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            <span>Cetak Rekapitulasi</span>
                                        </a>
                                    </div>

                                    <!-- Form Pemulihan Status (Reopen) -->
                                    <div>
                                        <form method="POST" action="{{ route('admin.pengabdian.restore', $prop) }}" onsubmit="return confirm('Apakah Anda yakin ingin memulihkan kegiatan pengabdian masyarakat ini dari arsip kembali ke status pelaksanaan?');">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 text-xs font-semibold transition-colors leading-4 w-full justify-center">
                                                <svg class="w-3.5 h-3.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>Buka Kembali (Reopen)</span>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <!-- Tombol Pantau Tahapan Berkas Lengkap -->
                                    @if($prop->reviews->isNotEmpty() || in_array($prop->status, ['sedang_direview', 'revisi', 'pelaksanaan']) || $selectedTab === 'sedang_ditugaskan')
                                        <div>
                                            <button type="button" 
                                                    @click="openTracking({{ json_encode($propPayload) }})"
                                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold shadow-xs transition-colors leading-4">
                                                <svg class="w-4 h-4 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                                <span>Pantau Tahapan Berkas</span>
                                            </button>
                                        </div>
                                    @endif

                                    <!-- Tombol Buka Modal Penugasan Reviewer Langsung -->
                                    <div>
                                        <button type="button" 
                                                @click="openAssignDirect({{ json_encode($propPayload) }})"
                                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold shadow-xs transition-colors leading-4">
                                            <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            <span>{{ $prop->reviews->isEmpty() ? 'Tugaskan Reviewer' : 'Tugaskan Reviewer Lain' }}</span>
                                        </button>
                                    </div>

                                    <!-- Update Status Dropdown -->
                                    <form method="POST" action="{{ route('admin.pengabdian.update-status', $prop) }}" class="inline-flex items-center gap-1 justify-end">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="h-8 border-slate-300 rounded-lg text-xs leading-4 py-1">
                                            <option value="diajukan" {{ $prop->status === 'diajukan' ? 'selected' : '' }}>Submission</option>
                                            <option value="verifikasi_administrasi" {{ $prop->status === 'verifikasi_administrasi' ? 'selected' : '' }}>Verifikasi Berkas</option>
                                            <option value="sedang_direview" {{ $prop->status === 'sedang_direview' ? 'selected' : '' }}>Sedang Dinilai</option>
                                            <option value="revisi" {{ $prop->status === 'revisi' ? 'selected' : '' }}>Revisi</option>
                                            <option value="diterima" {{ $prop->status === 'diterima' ? 'selected' : '' }}>Didanai</option>
                                            <option value="pelaksanaan" {{ $prop->status === 'pelaksanaan' ? 'selected' : '' }}>Pelaksanaan</option>
                                            <option value="archive" {{ $prop->status === 'archive' ? 'selected' : '' }}>Archive (Arsip)</option>
                                            <option value="ditolak" {{ $prop->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                        <button type="submit" class="h-8 px-3 bg-slate-800 text-white text-xs font-semibold rounded-lg hover:bg-slate-700 leading-4">Update</button>
                                    </form>

                                    <!-- Tombol Khusus Pengarsipan (Archive) -->
                                    @if(in_array($prop->status, ['diterima', 'pelaksanaan']))
                                        <div>
                                            <form method="POST" action="{{ route('admin.pengabdian.archive', $prop) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengarsipkan kegiatan pengabdian masyarakat ini? Seluruh pelaporan akhir dianggap telah tuntas.');">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold border border-slate-300 transition-colors leading-4">
                                                    <span>Arsipkan Kegiatan</span>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endif

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Tidak ada usulan pengabdian kepada masyarakat yang sesuai dengan kriteria filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($proposals->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $proposals->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: RINCIAN USULAN & KELENGKAPAN BERKAS (LANGKAH 1 SETELAH KLIK JUDUL) -->
    <div x-show="detailModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="detailModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" 
             @click="closeDetail()"></div>

        <!-- Modal Panel -->
        <div class="min-h-screen px-4 text-center flex items-center justify-center p-4">
            <div x-show="detailModalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-white rounded-2xl max-w-2xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-6 my-8">
                
                <!-- Header Modal -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0B2A59] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block leading-4">Pratinjau Usulan & Kesiapan Berkas PkM</span>
                            <h3 class="text-base font-bold text-[#0B2A59] leading-6" x-text="selectedProposal?.kode_usulan"></h3>
                        </div>
                    </div>
                    <button type="button" @click="closeDetail()" class="text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Info Usulan -->
                <div class="space-y-3">
                    <h4 class="font-bold text-slate-900 text-base leading-6" x-text="selectedProposal?.judul"></h4>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div>
                            <span class="text-slate-400 block">Ketua Pengusul</span>
                            <strong class="text-slate-800 block mt-1" x-text="selectedProposal?.ketua_nama"></strong>
                            <span class="text-slate-500 block text-xs" x-text="'NIDN: ' + selectedProposal?.ketua_nidn"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Program Studi</span>
                            <strong class="text-slate-800 block mt-1" x-text="selectedProposal?.prodi"></strong>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Tahun Anggaran</span>
                            <strong class="text-slate-800 block mt-1" x-text="'TA ' + selectedProposal?.tahun_anggaran"></strong>
                            <span class="text-slate-500 block text-xs" x-text="selectedProposal?.skema"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Total Biaya</span>
                            <strong class="text-[#0B2A59] block mt-1" x-text="'Rp ' + selectedProposal?.total_anggaran"></strong>
                        </div>
                    </div>

                    <!-- Penanda Waktu Tunggu Usulan -->
                    <div class="p-3 rounded-xl border flex items-center justify-between gap-3 text-xs"
                         :class="selectedProposal?.is_long_waiting ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-amber-50 border-amber-200 text-amber-900'">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Diajukan pada: <strong x-text="selectedProposal?.created_at_formatted"></strong></span>
                        </div>
                        <div>
                            <span class="px-3 py-1 rounded-md font-bold"
                                  :class="selectedProposal?.is_long_waiting ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800'"
                                  x-text="'Menunggu ' + selectedProposal?.waiting_days + ' hari di antrean'">
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Kelengkapan 3 Jenis Berkas -->
                <div class="space-y-3">
                    <span class="text-xs font-bold text-slate-700 block leading-4">Kelengkapan Tiga Jenis Berkas Usulan PkM:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        
                        <!-- Berkas 1: Proposal -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-2">
                            <span class="text-slate-400 font-medium block">1. Proposal Pengabdian</span>
                            <template x-if="selectedProposal?.file_proposal">
                                <a :href="selectedProposal.file_proposal" target="_blank" class="font-semibold text-blue-700 hover:underline inline-flex items-center gap-2 leading-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Unduh Berkas</span>
                                </a>
                            </template>
                            <template x-if="!selectedProposal?.file_proposal">
                                <span class="text-slate-400 italic block">Belum ada berkas</span>
                            </template>
                            <template x-if="selectedProposal?.file_revisi">
                                <div class="pt-1">
                                    <a :href="selectedProposal.file_revisi" target="_blank" class="font-semibold text-amber-700 hover:underline inline-flex items-center gap-2 leading-4">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        <span>Berkas Revisi</span>
                                    </a>
                                </div>
                            </template>
                        </div>

                        <!-- Berkas 2: Monev -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-2">
                            <span class="text-slate-400 font-medium block">2. Monev Lapangan</span>
                            <template x-if="selectedProposal?.file_monev">
                                <a :href="selectedProposal.file_monev" target="_blank" class="font-semibold text-indigo-700 hover:underline inline-flex items-center gap-2 leading-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Unduh Monev</span>
                                </a>
                            </template>
                            <template x-if="!selectedProposal?.file_monev">
                                <span class="text-slate-400 italic block">Belum ada berkas</span>
                            </template>
                        </div>

                        <!-- Berkas 3: Laporan Kegiatan -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-2">
                            <span class="text-slate-400 font-medium block">3. Laporan Kegiatan</span>
                            <template x-if="selectedProposal?.file_laporan">
                                <a :href="selectedProposal.file_laporan" target="_blank" class="font-semibold text-emerald-700 hover:underline inline-flex items-center gap-2 leading-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Unduh Laporan</span>
                                </a>
                            </template>
                            <template x-if="!selectedProposal?.file_laporan">
                                <span class="text-slate-400 italic block">Belum ada berkas</span>
                            </template>
                            <template x-if="selectedProposal?.file_spj">
                                <div class="pt-1">
                                    <a :href="selectedProposal.file_spj" target="_blank" class="font-semibold text-teal-700 hover:underline inline-flex items-center gap-2 leading-4">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        <span>Unduh SPJ</span>
                                    </a>
                                </div>
                            </template>
                        </div>

                    </div>
                </div>

                <!-- Footer Aksi Langkah 1 Menuju Penugasan -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button type="button" @click="closeDetail()" class="h-10 px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4">
                        Tutup
                    </button>
                    
                    <!-- Tombol Penugasan (Langkah 2: Membuka Form Penugasan Reviewer) -->
                    <button type="button" 
                            @click="openAssignFromDetail()" 
                            class="h-10 px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold shadow-xs flex items-center gap-2 leading-4">
                        <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Lakukan Penugasan Reviewer</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL 2: FORM PENUGASAN REVIEWER & PENUNJUKAN 3 BERKAS (LANGKAH 2) -->
    <div x-show="assignModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="assignModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" 
             @click="closeAssign()"></div>

        <!-- Modal Dialog Panel -->
        <div class="min-h-screen px-4 text-center flex items-center justify-center p-4">
            <div x-show="assignModalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-white rounded-2xl max-w-xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-6 my-8">
                
                <!-- Header Modal -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0B2A59] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block leading-4">Sub Menu Penugasan</span>
                            <h3 class="text-base font-bold text-[#0B2A59] leading-6">Penugasan Reviewer Usulan Pengabdian kepada Masyarakat</h3>
                        </div>
                    </div>
                    <button type="button" @click="closeAssign()" class="text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Ringkasan Usulan PkM -->
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-[#0B2A59]" x-text="selectedProposal?.kode_usulan"></span>
                        <span class="px-2 py-1 rounded bg-blue-100 text-[#0B2A59] font-bold" x-text="selectedProposal?.prodi"></span>
                    </div>
                    <div class="font-bold text-slate-900 leading-5 text-sm" x-text="selectedProposal?.judul"></div>
                    <div class="text-slate-600 flex flex-wrap gap-x-4 gap-y-1 pt-1">
                        <div>Ketua: <strong class="text-slate-800" x-text="selectedProposal?.ketua_nama"></strong></div>
                        <div>TA: <strong class="text-slate-800" x-text="selectedProposal?.tahun_anggaran"></strong></div>
                        <div>Anggaran: <strong class="text-slate-800" x-text="'Rp ' + selectedProposal?.total_anggaran"></strong></div>
                    </div>
                </div>

                <!-- LEMBAR PENUNJUKAN 3 BERKAS KE REVIEWER -->
                <div class="space-y-2">
                    <span class="text-xs font-bold text-slate-700 block leading-4">Penunjukan Berkas ke Reviewer:</span>
                    <p class="text-xs text-slate-500 leading-4">Sistem akan secara langsung menujukan 3 siklus berkas kegiatan berikut kepada reviewer yang ditugaskan:</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                        
                        <div class="p-3 rounded-lg border border-blue-200 bg-blue-50/50">
                            <span class="font-bold text-blue-900 block text-xs">1. Proposal Pengabdian</span>
                            <span class="text-blue-700 text-xs mt-1 block">Penilaian rubrik kelayakan awal & kemitraan</span>
                        </div>

                        <div class="p-3 rounded-lg border border-indigo-200 bg-indigo-50/50">
                            <span class="font-bold text-indigo-900 block text-xs">2. Monev</span>
                            <span class="text-indigo-700 text-xs mt-1 block">Pemantauan progres lapangan & pencapaian</span>
                        </div>

                        <div class="p-3 rounded-lg border border-emerald-200 bg-emerald-50/50">
                            <span class="font-bold text-emerald-900 block text-xs">3. Laporan Kegiatan</span>
                            <span class="text-emerald-700 text-xs mt-1 block">Evaluasi capaian luaran & SPJ 100%</span>
                        </div>

                    </div>
                </div>

                <!-- Form Penugasan -->
                <form :action="'{{ url('admin/pengabdian-masyarakat') }}/' + selectedProposal?.id + '/assign-reviewer'" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Pilih Penilai / Reviewer <span class="text-rose-500">*</span></label>
                        <select name="reviewer_id" required class="w-full h-11 border-slate-300 rounded-xl text-xs leading-4">
                            <option value="">Pilih Reviewer Terdaftar...</option>
                            @foreach($reviewers as $rev)
                                <option value="{{ $rev->id }}">
                                    {{ $rev->name }} ({{ $rev->prodi->jenjang ?? '' }} {{ $rev->prodi->kode_prodi ?? 'Umum' }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 mt-1 leading-4">Reviewer terpilih akan menerima notifikasi dan usulan berpindah ke status Sedang Ditugaskan.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Batas Waktu Penilaian (Review Deadline)</label>
                        <input type="date" 
                               name="batas_waktu_review" 
                               value="{{ date('Y-m-d', strtotime('+14 days')) }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full h-11 border-slate-300 rounded-xl text-xs leading-4 px-3">
                        <p class="text-xs text-slate-500 mt-1 leading-4">Standar waktu peninjauan usulan adalah 14 hari kalender sejak penugasan.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Catatan Instruksi untuk Reviewer (Opsional)</label>
                        <textarea name="catatan_admin" rows="2" placeholder="Tuliskan catatan khusus atau arahan penilaian bila diperlukan..." class="w-full border-slate-300 rounded-xl text-xs leading-4 p-3"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <button type="button" @click="openDetail(selectedProposal)" class="h-10 px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4">
                            Kembali ke Rincian
                        </button>
                        <button type="submit" class="h-10 px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold shadow-xs flex items-center gap-2 leading-4">
                            <span>Konfirmasi & Kirim Penugasan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- MODAL 3: PEMANTAUAN TAHAPAN SETIAP BERKAS & PROGRES REVIEWER PKM (TAB SEDANG DITUGASKAN) -->
    <div x-show="trackingModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="trackingModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" 
             @click="closeTracking()"></div>

        <!-- Modal Dialog Panel -->
        <div class="min-h-screen px-4 text-center flex items-center justify-center p-4">
            <div x-show="trackingModalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-white rounded-2xl max-w-3xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-6 my-8">
                
                <!-- Header Modal -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block leading-4">Pemantauan Tahapan Berkas & Progres Reviewer</span>
                            <h3 class="text-base font-bold text-[#0B2A59] leading-6" x-text="selectedProposal?.kode_usulan"></h3>
                        </div>
                    </div>
                    <button type="button" @click="closeTracking()" class="text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Info Usulan Pengabdian -->
                <div class="space-y-3">
                    <h4 class="font-bold text-slate-900 text-base leading-6" x-text="selectedProposal?.judul"></h4>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div>
                            <span class="text-slate-400 block">Ketua Pengusul</span>
                            <strong class="text-slate-800 block mt-1" x-text="selectedProposal?.ketua_nama"></strong>
                            <span class="text-slate-500 block text-xs" x-text="'NIDN: ' + selectedProposal?.ketua_nidn"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Program Studi</span>
                            <strong class="text-slate-800 block mt-1" x-text="selectedProposal?.prodi"></strong>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Tahun Anggaran</span>
                            <strong class="text-slate-800 block mt-1" x-text="'TA ' + selectedProposal?.tahun_anggaran"></strong>
                            <span class="text-slate-500 block text-xs" x-text="selectedProposal?.skema"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Total Biaya</span>
                            <strong class="text-[#0B2A59] block mt-1" x-text="'Rp ' + selectedProposal?.total_anggaran"></strong>
                        </div>
                    </div>
                </div>

                <!-- Status Penugasan & Komitmen Reviewer -->
                <div class="space-y-3">
                    <span class="text-xs font-bold text-slate-700 block leading-4">Status Penugasan & Komitmen Reviewer:</span>
                    
                    <template x-if="selectedProposal?.reviews && selectedProposal?.reviews.length > 0">
                        <div class="space-y-2">
                            <template x-for="(rev, idx) in selectedProposal.reviews" :key="idx">
                                <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3 text-xs">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-lg bg-blue-100 text-[#0B2A59] font-bold flex items-center justify-center flex-shrink-0 text-xs">
                                                <span x-text="idx + 1"></span>
                                            </div>
                                            <div>
                                                <strong class="text-slate-800 text-sm block" x-text="rev.reviewer_name"></strong>
                                                <span class="text-slate-500 text-xs" x-text="rev.reviewer_prodi + ' • NIDN: ' + rev.reviewer_nidn"></span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <template x-if="rev.persetujuan_komitmen">
                                                <span class="px-2 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    Telah Setuju Menilai
                                                </span>
                                            </template>
                                            <template x-if="!rev.persetujuan_komitmen">
                                                <span class="px-2 py-1 rounded-md text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                                    Menunggu Konfirmasi Reviewer
                                                </span>
                                            </template>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2 border-t border-slate-100">
                                        <div class="p-2 rounded-lg bg-slate-50">
                                            <span class="text-slate-400 block text-xs">Batas Waktu Penilaian:</span>
                                            <strong class="text-slate-800 block mt-1" x-text="rev.batas_waktu_formatted"></strong>
                                        </div>
                                        <div class="p-2 rounded-lg bg-slate-50">
                                            <span class="text-slate-400 block text-xs">Sisa Waktu Pengerjaan:</span>
                                            <template x-if="rev.deadline_countdown">
                                                <span class="inline-block mt-1 px-2 py-1 rounded font-bold text-xs"
                                                      :class="rev.is_overdue ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800'"
                                                      x-text="rev.deadline_countdown">
                                                </span>
                                            </template>
                                            <template x-if="!rev.deadline_countdown">
                                                <span class="text-slate-500 italic block mt-1">Tidak ada batas</span>
                                            </template>
                                        </div>
                                        <div class="p-2 rounded-lg bg-slate-50">
                                            <span class="text-slate-400 block text-xs">Status Review:</span>
                                            <strong class="text-[#0B2A59] block mt-1 uppercase" x-text="rev.status_review"></strong>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                    <template x-if="!selectedProposal?.reviews || selectedProposal?.reviews.length === 0">
                        <div class="p-4 rounded-xl border border-dashed border-amber-300 bg-amber-50/50 text-amber-900 text-xs">
                            Usulan ini belum menerima reviewer penilai. Gunakan tombol "Tugaskan Reviewer" untuk menunjuk penilai berkas.
                        </div>
                    </template>
                </div>

                <!-- TIGA TAHAPAN BERKAS YANG DIUPLOAD (PROPOSAL, MONEV, LAPORAN KEGIATAN) -->
                <div class="space-y-4">
                    <span class="text-xs font-bold text-slate-700 block leading-4">Pemantauan Tahapan Setiap File yang Diupload:</span>
                    
                    <div class="space-y-3">
                        
                        <!-- TAHAP 1: BERKAS PROPOSAL PENGABDIAN -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3 text-xs">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#0B2A59] flex items-center justify-center font-bold text-xs">
                                        1
                                    </div>
                                    <div>
                                        <strong class="text-slate-900 text-sm block">1. Berkas Proposal Pengabdian</strong>
                                        <span class="text-slate-500 text-xs">Tahap telaah kelayakan mitra desa/bengkel rakyat, program kerja, dan anggaran awal</span>
                                    </div>
                                </div>
                                <div>
                                    <template x-if="selectedProposal?.reviews && selectedProposal?.reviews.some(r => r.status_review === 'selesai')">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            Selesai Dinilai
                                        </span>
                                    </template>
                                    <template x-if="selectedProposal?.reviews && selectedProposal?.reviews.length > 0 && !selectedProposal?.reviews.some(r => r.status_review === 'selesai')">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-purple-100 text-purple-800">
                                            Sedang Dinilai
                                        </span>
                                    </template>
                                    <template x-if="!selectedProposal?.reviews || selectedProposal?.reviews.length === 0">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600">
                                            Menunggu Penugasan
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="p-3 rounded-lg bg-slate-50 space-y-2 border border-slate-100">
                                    <span class="text-slate-500 font-semibold block">Berkas Diupload:</span>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-if="selectedProposal?.file_proposal">
                                            <a :href="selectedProposal.file_proposal" target="_blank" class="px-3 py-2 rounded-lg bg-blue-50 text-[#0B2A59] font-semibold border border-blue-200 hover:bg-blue-100 inline-flex items-center gap-2 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span>Unduh Proposal Awal</span>
                                            </a>
                                        </template>
                                        <template x-if="!selectedProposal?.file_proposal">
                                            <span class="text-slate-400 italic">Belum ada file proposal</span>
                                        </template>
                                        <template x-if="selectedProposal?.file_revisi">
                                            <a :href="selectedProposal.file_revisi" target="_blank" class="px-3 py-2 rounded-lg bg-amber-50 text-amber-800 font-semibold border border-amber-200 hover:bg-amber-100 inline-flex items-center gap-2 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>Unduh Berkas Perbaikan</span>
                                            </a>
                                        </template>
                                    </div>
                                </div>

                                <div class="p-3 rounded-lg bg-slate-50 space-y-2 border border-slate-100">
                                    <span class="text-slate-500 font-semibold block">Hasil Evaluasi Reviewer:</span>
                                    <template x-if="selectedProposal?.reviews && selectedProposal?.reviews.length > 0">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="text-slate-500">Total Skor:</span>
                                                <strong class="text-base text-[#0B2A59]" x-text="selectedProposal.reviews[0].skor"></strong>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-slate-500">Rekomendasi:</span>
                                                <strong class="text-slate-800" x-text="selectedProposal.reviews[0].rekomendasi"></strong>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!selectedProposal?.reviews || selectedProposal?.reviews.length === 0">
                                        <span class="text-slate-400 italic block">Belum ada penilaian</span>
                                    </template>
                                </div>
                            </div>

                            <template x-if="selectedProposal?.reviews && selectedProposal?.reviews.length > 0 && selectedProposal?.reviews[0].catatan_reviewer">
                                <div class="p-3 rounded-lg bg-blue-50/50 border border-blue-100 text-xs">
                                    <span class="font-bold text-[#0B2A59] block mb-1">Catatan Masukan Penilai:</span>
                                    <p class="text-slate-700 italic" x-text="selectedProposal.reviews[0].catatan_reviewer"></p>
                                </div>
                            </template>
                        </div>

                        <!-- TAHAP 2: BERKAS MONEV (LAPORAN KEMAJUAN & LAPANGAN) -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3 text-xs">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs">
                                        2
                                    </div>
                                    <div>
                                        <strong class="text-slate-900 text-sm block">2. Berkas Monev (Laporan Kemajuan)</strong>
                                        <span class="text-slate-500 text-xs">Tahap pemantauan realisasi program pengabdian dan kemitraan masyarakat di lapangan</span>
                                    </div>
                                </div>
                                <div>
                                    <template x-if="selectedProposal?.monev">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-indigo-100 text-indigo-800" x-text="selectedProposal.monev.status_monev_label"></span>
                                    </template>
                                    <template x-if="!selectedProposal?.monev">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-500">
                                            Belum Diunggah
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="p-3 rounded-lg bg-slate-50 space-y-2 border border-slate-100">
                                    <span class="text-slate-500 font-semibold block">Berkas Diupload:</span>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-if="selectedProposal?.monev?.file_monev">
                                            <a :href="selectedProposal.monev.file_monev" target="_blank" class="px-3 py-2 rounded-lg bg-indigo-50 text-indigo-800 font-semibold border border-indigo-200 hover:bg-indigo-100 inline-flex items-center gap-2 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span>Unduh Laporan Kemajuan</span>
                                            </a>
                                        </template>
                                        <template x-if="selectedProposal?.monev?.file_bukti_luaran">
                                            <a :href="selectedProposal.monev.file_bukti_luaran" target="_blank" class="px-3 py-2 rounded-lg bg-indigo-50 text-indigo-800 font-semibold border border-indigo-200 hover:bg-indigo-100 inline-flex items-center gap-2 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span>Bukti Luaran Lapangan</span>
                                            </a>
                                        </template>
                                        <template x-if="!selectedProposal?.monev?.file_monev">
                                            <span class="text-slate-400 italic">Pengusul belum mengunggah berkas monev</span>
                                        </template>
                                    </div>
                                </div>

                                <div class="p-3 rounded-lg bg-slate-50 space-y-2 border border-slate-100">
                                    <span class="text-slate-500 font-semibold block">Hasil Evaluasi Monev:</span>
                                    <template x-if="selectedProposal?.monev">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="text-slate-500">Skor Monev:</span>
                                                <strong class="text-base text-indigo-700" x-text="selectedProposal.monev.skor_monev"></strong>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-slate-500">Tanggal Pelaksanaan:</span>
                                                <strong class="text-slate-800" x-text="selectedProposal.monev.tanggal_monev_formatted"></strong>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!selectedProposal?.monev">
                                        <span class="text-slate-400 italic block">Belum ada evaluasi monev</span>
                                    </template>
                                </div>
                            </div>

                            <template x-if="selectedProposal?.monev?.catatan_monev">
                                <div class="p-3 rounded-lg bg-indigo-50/50 border border-indigo-100 text-xs">
                                    <span class="font-bold text-indigo-900 block mb-1">Catatan Evaluator Monev:</span>
                                    <p class="text-slate-700 italic" x-text="selectedProposal.monev.catatan_monev"></p>
                                </div>
                            </template>
                        </div>

                        <!-- TAHAP 3: BERKAS LAPORAN KEGIATAN (LAPORAN AKHIR & SPJ 100%) -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3 text-xs">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">
                                        3
                                    </div>
                                    <div>
                                        <strong class="text-slate-900 text-sm block">3. Berkas Laporan Kegiatan (Laporan Akhir & SPJ)</strong>
                                        <span class="text-slate-500 text-xs">Tahap pertanggungjawaban luaran pengabdian tuntas dan realisasi 100% anggaran</span>
                                    </div>
                                </div>
                                <div>
                                    <template x-if="selectedProposal?.final_report">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800" x-text="selectedProposal.final_report.status_laporan_label"></span>
                                    </template>
                                    <template x-if="!selectedProposal?.final_report">
                                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-500">
                                            Belum Diunggah
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="p-3 rounded-lg bg-slate-50 space-y-2 border border-slate-100">
                                    <span class="text-slate-500 font-semibold block">Berkas Diupload:</span>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-if="selectedProposal?.final_report?.file_laporan">
                                            <a :href="selectedProposal.final_report.file_laporan" target="_blank" class="px-3 py-2 rounded-lg bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200 hover:bg-emerald-100 inline-flex items-center gap-2 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span>Laporan Akhir</span>
                                            </a>
                                        </template>
                                        <template x-if="selectedProposal?.final_report?.file_spj">
                                            <a :href="selectedProposal.final_report.file_spj" target="_blank" class="px-3 py-2 rounded-lg bg-teal-50 text-teal-800 font-semibold border border-teal-200 hover:bg-teal-100 inline-flex items-center gap-2 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span>Berkas SPJ Keuangan</span>
                                            </a>
                                        </template>
                                        <template x-if="selectedProposal?.final_report?.file_revisi">
                                            <a :href="selectedProposal.final_report.file_revisi" target="_blank" class="px-3 py-2 rounded-lg bg-amber-50 text-amber-800 font-semibold border border-amber-200 hover:bg-amber-100 inline-flex items-center gap-2 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>Berkas Perbaikan Akhir</span>
                                            </a>
                                        </template>
                                        <template x-if="!selectedProposal?.final_report?.file_laporan">
                                            <span class="text-slate-400 italic">Pengusul belum mengunggah laporan akhir</span>
                                        </template>
                                    </div>
                                </div>

                                <div class="p-3 rounded-lg bg-slate-50 space-y-2 border border-slate-100">
                                    <span class="text-slate-500 font-semibold block">Hasil Review Laporan:</span>
                                    <template x-if="selectedProposal?.final_report">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="text-slate-500">Skor Laporan:</span>
                                                <strong class="text-base text-emerald-700" x-text="selectedProposal.final_report.skor_laporan"></strong>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-slate-500">Tanggal Penyerahan:</span>
                                                <strong class="text-slate-800" x-text="selectedProposal.final_report.tanggal_penyerahan_formatted"></strong>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!selectedProposal?.final_report">
                                        <span class="text-slate-400 italic block">Belum ada review laporan kegiatan</span>
                                    </template>
                                </div>
                            </div>

                            <template x-if="selectedProposal?.final_report?.catatan_laporan">
                                <div class="p-3 rounded-lg bg-emerald-50/50 border border-emerald-100 text-xs">
                                    <span class="font-bold text-emerald-900 block mb-1">Catatan Evaluasi Reviewer:</span>
                                    <p class="text-slate-700 italic" x-text="selectedProposal.final_report.catatan_laporan"></p>
                                </div>
                            </template>
                        </div>

                    </div>
                </div>

                <!-- Footer Aksi Modal Pemantauan -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button type="button" @click="closeTracking()" class="h-10 px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4">
                        Tutup
                    </button>
                    
                    <button type="button" 
                            @click="openAssignDirect(selectedProposal)" 
                            class="h-10 px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold shadow-xs flex items-center gap-2 leading-4">
                        <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Tugaskan Reviewer Lain</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL 4: DOKUMEN ARSIP LENGKAP KEGIATAN PKM SELESAI (TAB ARSIP) -->
    <div x-show="archiveModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="archiveModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" 
             @click="closeArchiveDetail()"></div>

        <!-- Modal Dialog Panel -->
        <div class="min-h-screen px-4 text-center flex items-center justify-center p-4">
            <div x-show="archiveModalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-white rounded-2xl max-w-3xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-6 my-8">
                
                <!-- Header Modal -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#0B2A59] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block leading-4">Dokumen Arsip Lengkap Pengabdian kepada Masyarakat Selesai</span>
                            <h3 class="text-base font-bold text-[#0B2A59] leading-6" x-text="selectedProposal?.kode_usulan"></h3>
                        </div>
                    </div>
                    <button type="button" @click="closeArchiveDetail()" class="text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Info Usulan PkM Arsip -->
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <h4 class="font-bold text-slate-900 text-base leading-6" x-text="selectedProposal?.judul"></h4>
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 flex-shrink-0">
                            Arsip Tuntas
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div>
                            <span class="text-slate-400 block">Ketua Pengusul</span>
                            <strong class="text-slate-800 block mt-1" x-text="selectedProposal?.ketua_nama"></strong>
                            <span class="text-slate-500 block text-xs" x-text="'NIDN: ' + selectedProposal?.ketua_nidn"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Program Studi</span>
                            <strong class="text-slate-800 block mt-1" x-text="selectedProposal?.prodi"></strong>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Tahun Anggaran</span>
                            <strong class="text-slate-800 block mt-1" x-text="'TA ' + selectedProposal?.tahun_anggaran"></strong>
                            <span class="text-slate-500 block text-xs" x-text="selectedProposal?.skema"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Realisasi Anggaran</span>
                            <strong class="text-[#0B2A59] block mt-1" x-text="'Rp ' + selectedProposal?.total_anggaran"></strong>
                            <span class="text-emerald-700 font-semibold block text-xs">100% Tuntas</span>
                        </div>
                    </div>
                </div>

                <!-- TIGA SIKLUS BERKAS PKM LENGKAP -->
                <div class="space-y-3">
                    <span class="text-xs font-bold text-slate-700 block leading-4">Seluruh Berkas & Dokumen Terkait PKM Selesai:</span>
                    
                    <div class="space-y-3 text-xs">
                        
                        <!-- 1. Berkas Proposal Pengabdian -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#0B2A59] font-bold flex items-center justify-center text-xs">1</div>
                                    <strong class="text-slate-800 text-sm">1. Berkas Proposal Pengabdian</strong>
                                </div>
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Didanai (Lolos SK)
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap gap-2">
                                    <template x-if="selectedProposal?.file_proposal">
                                        <a :href="selectedProposal.file_proposal" target="_blank" class="px-3 py-2 rounded-lg bg-blue-50 text-[#0B2A59] font-semibold border border-blue-200 hover:bg-blue-100 inline-flex items-center gap-2 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Unduh Proposal Awal</span>
                                        </a>
                                    </template>
                                    <template x-if="selectedProposal?.file_revisi">
                                        <a :href="selectedProposal.file_revisi" target="_blank" class="px-3 py-2 rounded-lg bg-amber-50 text-amber-800 font-semibold border border-amber-200 hover:bg-amber-100 inline-flex items-center gap-2 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            <span>Unduh Berkas Perbaikan</span>
                                        </a>
                                    </template>
                                </div>
                                <div class="text-right">
                                    <template x-if="selectedProposal?.reviews && selectedProposal?.reviews.length > 0">
                                        <span class="text-slate-500">Nilai Kelayakan: <strong class="text-[#0B2A59]" x-text="selectedProposal.reviews[0].skor"></strong></span>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Berkas Monev Lapangan -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-700 font-bold flex items-center justify-center text-xs">2</div>
                                    <strong class="text-slate-800 text-sm">2. Berkas Monev (Laporan Kemajuan Lapangan)</strong>
                                </div>
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-indigo-50 text-indigo-800 border border-indigo-200" x-text="selectedProposal?.monev?.status_monev_label ?? 'Belum Diunggah'"></span>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap gap-2">
                                    <template x-if="selectedProposal?.monev?.file_monev">
                                        <a :href="selectedProposal.monev.file_monev" target="_blank" class="px-3 py-2 rounded-lg bg-indigo-50 text-indigo-800 font-semibold border border-indigo-200 hover:bg-indigo-100 inline-flex items-center gap-2 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Unduh Laporan Kemajuan</span>
                                        </a>
                                    </template>
                                    <template x-if="selectedProposal?.monev?.file_bukti_luaran">
                                        <a :href="selectedProposal.monev.file_bukti_luaran" target="_blank" class="px-3 py-2 rounded-lg bg-indigo-50 text-indigo-800 font-semibold border border-indigo-200 hover:bg-indigo-100 inline-flex items-center gap-2 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Bukti Luaran Lapangan</span>
                                        </a>
                                    </template>
                                </div>
                                <div class="text-right">
                                    <template x-if="selectedProposal?.monev">
                                        <span class="text-slate-500">Nilai Monev: <strong class="text-indigo-700" x-text="selectedProposal.monev.skor_monev"></strong></span>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Berkas Laporan Kegiatan -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-800 font-bold flex items-center justify-center text-xs">3</div>
                                    <strong class="text-slate-800 text-sm">3. Berkas Laporan Kegiatan (Laporan Akhir & SPJ)</strong>
                                </div>
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Disetujui Tuntas
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap gap-2">
                                    <template x-if="selectedProposal?.final_report?.file_laporan">
                                        <a :href="selectedProposal.final_report.file_laporan" target="_blank" class="px-3 py-2 rounded-lg bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200 hover:bg-emerald-100 inline-flex items-center gap-2 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Unduh Laporan Akhir</span>
                                        </a>
                                    </template>
                                    <template x-if="selectedProposal?.final_report?.file_spj">
                                        <a :href="selectedProposal.final_report.file_spj" target="_blank" class="px-3 py-2 rounded-lg bg-teal-50 text-teal-800 font-semibold border border-teal-200 hover:bg-teal-100 inline-flex items-center gap-2 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Berkas SPJ Keuangan 100%</span>
                                        </a>
                                    </template>
                                </div>
                                <div class="text-right">
                                    <template x-if="selectedProposal?.final_report">
                                        <span class="text-slate-500">Nilai Akhir: <strong class="text-emerald-700" x-text="selectedProposal.final_report.skor_laporan"></strong></span>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Lembar Rekapitulasi Capaian & Pengesahan -->
                        <div class="p-4 rounded-xl border border-blue-200 bg-blue-50/40 space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#0B2A59] font-bold flex items-center justify-center text-xs">4</div>
                                    <strong class="text-[#0B2A59] text-sm">4. Lembar Rekapitulasi Capaian & Pengesahan Arsip</strong>
                                </div>
                                <a :href="'{{ url('admin/pengabdian-masyarakat') }}/' + selectedProposal?.id + '/print'" target="_blank"
                                   class="px-3 py-2 rounded-lg bg-[#0B2A59] text-white font-semibold hover:bg-blue-900 inline-flex items-center gap-2 transition-colors">
                                    <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    <span>Cetak Lembar Rekapitulasi</span>
                                </a>
                            </div>
                            <p class="text-slate-600 text-xs">
                                Lembar cetak formal memuat data pengusul, mitra pengabdian masyarakat, rincian realisasi anggaran, pengesahan direktur dan pimpinan P3M, serta riwayat evaluasi lengkap.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Footer Aksi Modal Arsip -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button type="button" @click="closeArchiveDetail()" class="h-10 px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4">
                        Tutup
                    </button>
                    
                    <a :href="'{{ url('admin/pengabdian-masyarakat') }}/' + selectedProposal?.id + '/print'" target="_blank"
                       class="h-10 px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold shadow-xs flex items-center gap-2 leading-4">
                        <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Dokumen Rekapitulasi Capaian</span>
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
