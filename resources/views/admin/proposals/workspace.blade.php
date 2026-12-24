@extends('layouts.admin')

@php
    $routePrefix = match ($routeScope ?? 'proposals') {
        'penelitian' => 'admin.penelitian',
        'pengabdian' => 'admin.pengabdian',
        default => 'admin.proposals',
    };
    $indexRouteName = $routePrefix . '.index';
    $actionBaseUrl = match ($routeScope ?? 'proposals') {
        'penelitian' => url('admin/penelitian'),
        'pengabdian' => url('admin/pengabdian-masyarakat'),
        default => url('admin/proposals'),
    };
    $jenisTitleSuffix = match ($selectedJenis) {
        'penelitian' => 'Penelitian',
        'pengabdian' => 'Pengabdian kepada Masyarakat',
        default => 'Penelitian & Pengabdian',
    };

    $pipelineStages = [
        ['key' => 'diajukan', 'step' => '1. Usulan Masuk', 'count' => $stats['submission'], 'badge' => 'Masuk', 'color' => 'text-blue-700 bg-blue-50'],
        ['key' => 'verifikasi_administrasi', 'step' => '2. Verifikasi', 'count' => $stats['verifikasi'], 'badge' => 'Berkas', 'color' => 'text-indigo-700 bg-indigo-50'],
        ['key' => 'sedang_direview', 'step' => '3. Penilaian', 'count' => $stats['review'], 'badge' => 'Penilai', 'color' => 'text-purple-700 bg-purple-50'],
        ['key' => 'revisi', 'step' => '4. Revisi', 'count' => $stats['revisi'], 'badge' => 'Perbaikan', 'color' => 'text-amber-700 bg-amber-50'],
        ['key' => 'diterima', 'step' => '5. Didanai', 'count' => $stats['diterima'], 'badge' => 'Lolos SK', 'color' => 'text-emerald-700 bg-emerald-50'],
        ['key' => 'pelaksanaan', 'step' => '6. Pelaksanaan', 'count' => $stats['pelaksanaan'], 'badge' => 'Monev', 'color' => 'text-teal-700 bg-teal-50'],
        ['key' => 'archive', 'step' => '7. Arsip', 'count' => $stats['archive'], 'badge' => 'Selesai', 'color' => 'text-slate-700 bg-slate-100'],
    ];

    $baseQueryParams = request()->except('tab', 'status', 'page');
@endphp

@section('title', 'Pengelolaan Usulan & Penugasan')
@section('breadcrumb', 'Pengelolaan Usulan & Penugasan / ' . $jenisTitleSuffix)

@section('content')
<div class="space-y-6"
     @keydown.escape.window="closeDetail(); closeAssign(); closeTracking(); closeArchiveDetail(); closeDecision();"
     x-data="{
        detailModalOpen: false,
        assignModalOpen: false,
        trackingModalOpen: false,
        archiveModalOpen: false,
        decisionModalOpen: false,
        selectedProposal: null,
        selectedStage: 'proposal',
        decisionStage: 'proposal',
        decisionChoice: 'diterima',
        isConflictingReviewer(id) {
            return Array.isArray(this.selectedProposal?.conflicting_reviewer_ids)
                && this.selectedProposal.conflicting_reviewer_ids.includes(Number(id));
        },
        isStageAvailable(stage) {
            if (!Array.isArray(this.selectedProposal?.available_review_stages)) {
                return stage === 'proposal';
            }
            return this.selectedProposal.available_review_stages.includes(stage);
        },
        openDetail(prop) {
            this.selectedProposal = prop;
            this.detailModalOpen = true;
            this.assignModalOpen = false;
            this.trackingModalOpen = false;
            this.archiveModalOpen = false;
            this.decisionModalOpen = false;
        },
        closeDetail() {
            this.detailModalOpen = false;
        },
        openAssignFromDetail() {
            this.selectedStage = this.selectedProposal?.default_review_stage || 'proposal';
            this.detailModalOpen = false;
            this.assignModalOpen = true;
        },
        openAssignDirect(prop) {
            this.selectedProposal = prop;
            this.selectedStage = prop?.default_review_stage || 'proposal';
            this.assignModalOpen = true;
            this.detailModalOpen = false;
            this.trackingModalOpen = false;
            this.archiveModalOpen = false;
            this.decisionModalOpen = false;
        },
        closeAssign() {
            this.assignModalOpen = false;
        },
        openTracking(prop) {
            this.selectedProposal = prop;
            this.trackingModalOpen = true;
            this.detailModalOpen = false;
            this.assignModalOpen = false;
            this.archiveModalOpen = false;
            this.decisionModalOpen = false;
        },
        closeTracking() {
            this.trackingModalOpen = false;
        },
        openArchiveDetail(prop) {
            this.selectedProposal = prop;
            this.archiveModalOpen = true;
            this.detailModalOpen = false;
            this.assignModalOpen = false;
            this.trackingModalOpen = false;
            this.decisionModalOpen = false;
        },
        closeArchiveDetail() {
            this.archiveModalOpen = false;
        },
        openDecision(prop) {
            this.selectedProposal = prop;
            this.decisionStage = prop?.decision_stage || 'proposal';
            this.decisionChoice = 'diterima';
            this.decisionModalOpen = true;
            this.detailModalOpen = false;
            this.assignModalOpen = false;
            this.trackingModalOpen = false;
            this.archiveModalOpen = false;
        },
        closeDecision() {
            this.decisionModalOpen = false;
        }
     }">

    <!-- Header & Pengalih Bidang Terpadu -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">
                    Pengelolaan Usulan & Penugasan
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-3xl leading-5">
                    Meja kerja terpadu untuk meninjau usulan masuk, menunjuk penilai independen tanpa konflik kepentingan, memantau tahap berkas, dan mengarsipkan kegiatan tuntas ({{ $jenisTitleSuffix }}).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                @if(($stats['terlambat_review'] ?? 0) > 0)
                    <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold bg-rose-50 text-rose-900 border border-rose-200 min-h-[44px] leading-4">
                        <span class="w-2 h-2 rounded-full bg-rose-600 mr-2"></span>
                        <span>{{ $stats['terlambat_review'] }} Lewat Batas Waktu Penilaian</span>
                    </span>
                @endif
                @if(($stats['menunggu_keputusan'] ?? 0) > 0)
                    <a href="{{ route($indexRouteName, array_merge($baseQueryParams, ['tab' => 'menunggu_keputusan'])) }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-900 border border-emerald-200 hover:bg-emerald-100 min-h-[44px] leading-4">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mr-2"></span>
                        <span>{{ $stats['menunggu_keputusan'] }} Menunggu Keputusan</span>
                    </a>
                @endif
                @if($stats['butuh_reviewer'] > 0)
                    <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200 min-h-[44px] leading-4">
                        <span class="w-2 h-2 rounded-full bg-amber-500 mr-2"></span>
                        <span>{{ $stats['butuh_reviewer'] }} Usulan Menunggu Penilai</span>
                    </span>
                @else
                    <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 min-h-[44px] leading-4">
                        <span>Seluruh Antrean Penilai Terpenuhi</span>
                    </span>
                @endif
            </div>
        </div>

        <!-- Pengalih Bidang: Semua / Penelitian / Pengabdian -->
        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Pilih Bidang Kegiatan">
                <a href="{{ route('admin.proposals.index', array_merge(request()->except('jenis', 'page'), ['jenis' => 'semua'])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold border transition-colors min-h-[44px] leading-4 {{ $selectedJenis === 'semua' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    <span>Semua Bidang</span>
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $selectedJenis === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $jenisCounts['semua'] }}</span>
                </a>
                <a href="{{ route('admin.proposals.index', array_merge(request()->except('jenis', 'page'), ['jenis' => 'penelitian'])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold border transition-colors min-h-[44px] leading-4 {{ $selectedJenis === 'penelitian' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    <span>Penelitian</span>
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $selectedJenis === 'penelitian' ? 'bg-white/20 text-white' : 'bg-blue-50 text-[#0B2A59]' }}">{{ $jenisCounts['penelitian'] }}</span>
                </a>
                <a href="{{ route('admin.proposals.index', array_merge(request()->except('jenis', 'page'), ['jenis' => 'pengabdian'])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold border transition-colors min-h-[44px] leading-4 {{ $selectedJenis === 'pengabdian' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    <span>Pengabdian</span>
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $selectedJenis === 'pengabdian' ? 'bg-white/20 text-white' : 'bg-amber-50 text-amber-800' }}">{{ $jenisCounts['pengabdian'] }}</span>
                </a>
            </div>

            <div class="text-xs text-slate-500 leading-4">
                Total pada tampilan: <strong class="text-[#0B2A59]">{{ $stats['total'] }}</strong> Usulan
            </div>
        </div>
    </div>

    <!-- Bar Ringkas 7 Tahapan Siklus Kegiatan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Tahapan Siklus Kegiatan ({{ $jenisTitleSuffix }})</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">
                    Pilih salah satu tahapan untuk menyaring daftar usulan. Klik kembali kartu aktif untuk membatalkan penyaringan.
                </p>
            </div>
            @if($selectedStatus !== 'semua' && !empty($selectedStatus))
                <a href="{{ route($indexRouteName, request()->except('status', 'page')) }}"
                   class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition-colors min-h-[44px] leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Hapus Filter Tahapan</span>
                </a>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 text-center">
            @foreach($pipelineStages as $stage)
                @php
                    $isActive = ($selectedStatus === $stage['key']);
                    $targetUrl = $isActive
                        ? route($indexRouteName, request()->except('status', 'page'))
                        : route($indexRouteName, array_merge(request()->except('status', 'page'), ['status' => $stage['key'], 'tab' => 'masuk']));
                @endphp
                <a href="{{ $targetUrl }}"
                   class="relative p-3 rounded-xl border transition-all flex flex-col justify-between min-h-[96px] {{ $isActive ? 'border-[#0B2A59] bg-blue-50/70 ring-2 ring-[#0B2A59]' : 'border-slate-200 hover:border-[#0B2A59] hover:bg-slate-50 bg-white' }}">
                    <div class="flex items-center justify-between gap-1 w-full text-left">
                        <span class="text-xs font-semibold leading-4 {{ $isActive ? 'text-[#0B2A59] font-bold' : 'text-slate-600' }}">
                            {{ $stage['step'] }}
                        </span>
                    </div>
                    <div class="text-xl font-black my-1 leading-6 {{ $isActive ? 'text-[#0B2A59]' : 'text-slate-800' }}">
                        {{ $stage['count'] }}
                    </div>
                    <div class="flex items-center justify-between gap-1 w-full">
                        <span class="text-xs font-medium leading-4 px-2 py-1 rounded {{ $stage['color'] }}">
                            {{ $stage['badge'] }}
                        </span>
                        @if($isActive)
                            <span class="text-xs text-rose-700 font-semibold leading-4">Batal</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- 5 Tab Kerja Utama -->
    <div class="bg-white border border-slate-200 rounded-2xl p-2 shadow-sm">
        <nav class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2 text-xs font-semibold" aria-label="Tab Kerja Pengelolaan Usulan">
            <a href="{{ route($indexRouteName, array_merge($baseQueryParams, ['tab' => 'masuk'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors min-h-[44px] {{ $selectedTab === 'masuk' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                <span class="truncate">Semua Masuk</span>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'masuk' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $tabCounts['masuk'] }}
                </span>
            </a>

            <a href="{{ route($indexRouteName, array_merge($baseQueryParams, ['tab' => 'belum_ditugaskan'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors min-h-[44px] {{ $selectedTab === 'belum_ditugaskan' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                <div class="truncate">
                    <span class="block truncate">Belum Ditugaskan</span>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'belum_ditugaskan' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $tabCounts['belum_ditugaskan'] }}
                </span>
            </a>

            <a href="{{ route($indexRouteName, array_merge($baseQueryParams, ['tab' => 'sedang_ditugaskan'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors min-h-[44px] {{ $selectedTab === 'sedang_ditugaskan' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                <span class="truncate">Sedang Ditugaskan</span>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'sedang_ditugaskan' ? 'bg-white/20 text-white' : 'bg-purple-100 text-purple-800' }}">
                    {{ $tabCounts['sedang_ditugaskan'] }}
                </span>
            </a>

            <a href="{{ route($indexRouteName, array_merge($baseQueryParams, ['tab' => 'menunggu_keputusan'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors min-h-[44px] {{ $selectedTab === 'menunggu_keputusan' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                <span class="truncate">Menunggu Keputusan</span>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'menunggu_keputusan' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $tabCounts['menunggu_keputusan'] ?? 0 }}
                </span>
            </a>

            <a href="{{ route($indexRouteName, array_merge($baseQueryParams, ['tab' => 'arsip'])) }}"
               class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition-colors min-h-[44px] {{ $selectedTab === 'arsip' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                <span class="truncate">Arsip & Rekapitulasi</span>
                <span class="px-2 py-1 rounded-full text-xs font-bold flex-shrink-0 {{ $selectedTab === 'arsip' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $tabCounts['arsip'] }}
                </span>
            </a>
        </nav>
    </div>

    <!-- Panduan Kontekstual Tab Kerja -->
    @if($selectedTab === 'belum_ditugaskan')
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 sm:p-5 text-xs text-amber-900 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-700 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="space-y-1">
                <strong class="font-bold text-amber-950 block text-sm leading-5">Antrean Usulan Belum Ditugaskan (Diurutkan dari Antrean Terlama)</strong>
                <p class="leading-5">
                    Daftar kegiatan pada tahap Proposal, Monev, maupun Laporan Akhir yang belum memiliki penilai aktif (termasuk usulan yang baru dikembalikan karena penolakan penilai). Klik judul untuk melihat ringkasan berkas atau pilih <strong>Tugaskan Penilai</strong>.
                </p>
            </div>
        </div>
    @elseif($selectedTab === 'sedang_ditugaskan')
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-4 sm:p-5 text-xs text-purple-950 flex items-start gap-3">
            <svg class="w-5 h-5 text-purple-700 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="space-y-1">
                <strong class="font-bold text-purple-950 block text-sm leading-5">Pemantauan Penugasan Sedang Berlangsung</strong>
                <p class="leading-5">
                    Daftar kegiatan yang sedang dinilai oleh Penilai atau sedang dalam tahap perbaikan oleh Dosen. Penugasan yang melewati batas waktu penilaian ditandai dengan lencana merah <strong>Terlambat</strong>.
                </p>
            </div>
        </div>
    @elseif($selectedTab === 'menunggu_keputusan')
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 sm:p-5 text-xs text-emerald-950 flex items-start gap-3">
            <svg class="w-5 h-5 text-emerald-700 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="space-y-1">
                <strong class="font-bold text-emerald-950 block text-sm leading-5">Antrean Menunggu Keputusan Akhir Admin</strong>
                <p class="leading-5">
                    Seluruh penilai aktif pada tahap terkait telah selesai mengirim nilai dan rekomendasi. Tinjau rangkuman penilaian lalu klik <strong>Tetapkan Keputusan</strong> untuk menentukan hasil akhir (Diterima, Revisi dengan batas waktu, atau Ditolak).
                </p>
            </div>
        </div>
    @elseif($selectedTab === 'arsip')
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 sm:p-5 text-xs text-slate-800 flex items-start gap-3">
            <svg class="w-5 h-5 text-[#0B2A59] flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            <div class="space-y-1">
                <strong class="font-bold text-[#0B2A59] block text-sm leading-5">Arsip Kegiatan Selesai & Cetak Rekapitulasi</strong>
                <p class="leading-5 text-slate-600">
                    Dokumentasi permanen kegiatan yang telah tuntas. Gunakan <strong>Dokumen Arsip Lengkap</strong> untuk pratinjau riwayat berkas atau <strong>Cetak Rekapitulasi</strong> untuk mencetak lembar pengesahan.
                </p>
            </div>
        </div>
    @endif

    <!-- Bilah Filter Pencarian, Prodi, & 3 Jenis Berkas -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
        <form method="GET" action="{{ route($indexRouteName) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <input type="hidden" name="tab" value="{{ $selectedTab }}">
            @if(($routeScope ?? 'proposals') === 'proposals')
                <input type="hidden" name="jenis" value="{{ $selectedJenis }}">
            @endif

            <div>
                <label for="filter_status" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Status Tahapan</label>
                <select id="filter_status" name="status" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedStatus === 'semua' ? 'selected' : '' }}>Semua Tahapan</option>
                    <option value="butuh_reviewer" {{ $selectedStatus === 'butuh_reviewer' ? 'selected' : '' }}>Perlu Penilai Segera</option>
                    <option value="diajukan" {{ $selectedStatus === 'diajukan' ? 'selected' : '' }}>1. Usulan Masuk</option>
                    <option value="verifikasi_administrasi" {{ $selectedStatus === 'verifikasi_administrasi' ? 'selected' : '' }}>2. Verifikasi Berkas</option>
                    <option value="sedang_direview" {{ $selectedStatus === 'sedang_direview' ? 'selected' : '' }}>3. Sedang Dinilai</option>
                    <option value="revisi" {{ $selectedStatus === 'revisi' ? 'selected' : '' }}>4. Perbaikan Revisi</option>
                    <option value="diterima" {{ $selectedStatus === 'diterima' ? 'selected' : '' }}>5. Didanai (Lolos SK)</option>
                    <option value="pelaksanaan" {{ $selectedStatus === 'pelaksanaan' ? 'selected' : '' }}>6. Pelaksanaan & Monev</option>
                    <option value="archive" {{ $selectedStatus === 'archive' ? 'selected' : '' }}>7. Arsip Selesai</option>
                    <option value="ditolak" {{ $selectedStatus === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div>
                <label for="filter_prodi" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Program Studi</label>
                <select id="filter_prodi" name="prodi" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedProdi === 'semua' ? 'selected' : '' }}>Semua Prodi</option>
                    @foreach($prodis as $p)
                        <option value="{{ $p->kode_prodi }}" {{ $selectedProdi == $p->kode_prodi ? 'selected' : '' }}>
                            {{ $p->jenjang }} {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_berkas" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Jenis Berkas</label>
                <select id="filter_berkas" name="berkas" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedBerkas === 'semua' ? 'selected' : '' }}>Semua Jenis Berkas</option>
                    <option value="proposal" {{ $selectedBerkas === 'proposal' ? 'selected' : '' }}>1. Proposal</option>
                    <option value="monev" {{ $selectedBerkas === 'monev' ? 'selected' : '' }}>2. Monev</option>
                    <option value="laporan" {{ $selectedBerkas === 'laporan' ? 'selected' : '' }}>3. Laporan Akhir</option>
                </select>
            </div>

            <div>
                <label for="filter_tahun" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Tahun Anggaran</label>
                <select id="filter_tahun" name="tahun" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedYear === 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_search" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Cari Judul / Kode / Ketua</label>
                <div class="flex gap-2">
                    <input id="filter_search" type="text" name="search" value="{{ $searchQuery }}" placeholder="Ketik kata kunci..." class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <button type="submit" class="min-h-[44px] px-4 bg-[#0B2A59] text-white text-xs font-semibold rounded-xl hover:bg-blue-900 leading-4">Cari</button>
                    @if(request()->hasAny(['status', 'prodi', 'berkas', 'tahun', 'search']))
                        <a href="{{ route($indexRouteName, ['tab' => $selectedTab, 'jenis' => $selectedJenis]) }}" class="min-h-[44px] px-3 border border-slate-300 text-slate-700 text-xs font-medium rounded-xl hover:bg-slate-50 flex items-center leading-4">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Usulan Terpadu -->
    @include('admin.proposals.partials.proposal-table', [
        'proposals' => $proposals,
        'routePrefix' => $routePrefix,
    ])

    <!-- Modal Pratinjau, Penugasan, Pemantauan, & Arsip -->
    @include('admin.proposals.partials.workspace-modals', [
        'reviewers' => $reviewers,
        'actionBaseUrl' => $actionBaseUrl,
        'routePrefix' => $routePrefix,
    ])
</div>
@endsection
