@extends('layouts.dashboard')

@section('title', 'Usulan & Kegiatan Saya')
@section('portal_name', 'Portal Dosen & Peneliti SIM P3M')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-8">Usulan &amp; Kegiatan Saya</h1>
            <p class="text-xs sm:text-sm text-slate-600 leading-5">
                Pantau seluruh usulan penelitian dan pengabdian Anda dari tahap Proposal, Monev, hingga Laporan Kegiatan dalam satu daftar terpadu.
            </p>
        </div>

        <a href="{{ route('dosen.proposals.create') }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-xs leading-4 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#0B2A59]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Buat Usulan Baru</span>
        </a>
    </div>

    <!-- Pengingat Peran Ganda Penilai PKTJ -->
    @if($isReviewer && $pendingReviewerCount > 0)
        <div class="p-4 sm:p-5 rounded-2xl bg-blue-50 border border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#0B2A59] block leading-4">Peran Ganda Dosen PKTJ</span>
                <p class="text-xs text-slate-700 leading-5">
                    Anda memiliki <strong>{{ $pendingReviewerCount }}</strong> penugasan penelaahan yang menunggu konfirmasi atau penilaian di Portal Penilai.
                </p>
            </div>
            <a href="{{ route('role.switch', 'reviewer') }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold transition-colors whitespace-nowrap">
                <span>Buka Portal Reviewer</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    @endif

    <!-- Spanduk Pengingat Draf Monev (Bila Ada) -->
    @if($urgentSummary['draft_monev'] > 0)
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-1">
                <strong class="block font-bold leading-4">Terdapat {{ $urgentSummary['draft_monev'] }} Laporan Monev Berstatus Draf</strong>
                <p class="leading-4 text-amber-900">Laporan Monev berstatus draf belum dikirimkan ke Admin P3M. Silakan lengkapi dan kirim agar dapat dijadwalkan penilaian.</p>
            </div>
            <a href="{{ route('dosen.activities.index', ['fase' => 'monev']) }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-semibold whitespace-nowrap">
                Lihat Tahap Monev
            </a>
        </div>
    @endif

    <!-- Ringkasan Tindak Lanjut Cepat -->
    @if($urgentSummary['total_tindak_lanjut'] > 0)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <a href="{{ route('dosen.activities.index', ['tab' => $selectedTab, 'fase' => 'revisi']) }}"
               class="p-4 rounded-xl border {{ $selectedPhase === 'revisi' ? 'border-[#0B2A59] bg-blue-50' : 'border-slate-200 bg-white hover:border-slate-300' }} transition-colors flex items-center justify-between min-h-[44px]">
                <div>
                    <span class="text-xs font-semibold text-slate-600 block leading-4">Perlu Revisi Proposal / Laporan</span>
                    <strong class="text-lg font-extrabold text-rose-700 leading-6">{{ $urgentSummary['revisi_proposal'] + $urgentSummary['revisi_laporan'] }}</strong>
                </div>
                <span class="text-xs font-semibold text-[#0B2A59]">Saring</span>
            </a>

            <a href="{{ route('dosen.activities.index', ['tab' => $selectedTab, 'fase' => 'monev']) }}"
               class="p-4 rounded-xl border {{ $selectedPhase === 'monev' ? 'border-[#0B2A59] bg-blue-50' : 'border-slate-200 bg-white hover:border-slate-300' }} transition-colors flex items-center justify-between min-h-[44px]">
                <div>
                    <span class="text-xs font-semibold text-slate-600 block leading-4">Menunggu Pengisian Monev</span>
                    <strong class="text-lg font-extrabold text-amber-700 leading-6">{{ $urgentSummary['perlu_monev'] }}</strong>
                </div>
                <span class="text-xs font-semibold text-[#0B2A59]">Saring</span>
            </a>

            <a href="{{ route('dosen.activities.index', ['tab' => $selectedTab, 'fase' => 'laporan']) }}"
               class="p-4 rounded-xl border {{ $selectedPhase === 'laporan' ? 'border-[#0B2A59] bg-blue-50' : 'border-slate-200 bg-white hover:border-slate-300' }} transition-colors flex items-center justify-between min-h-[44px]">
                <div>
                    <span class="text-xs font-semibold text-slate-600 block leading-4">Menunggu Laporan Kegiatan</span>
                    <strong class="text-lg font-extrabold text-[#0B2A59] leading-6">{{ $urgentSummary['perlu_laporan'] }}</strong>
                </div>
                <span class="text-xs font-semibold text-[#0B2A59]">Saring</span>
            </a>
        </div>
    @endif

    <!-- Panel Filter Bidang, Fase, Tahun, dan Pencarian -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <!-- Tab Bidang (Semua / Penelitian / Pengabdian) -->
            <div class="inline-flex flex-wrap p-1 bg-slate-100 rounded-xl border border-slate-200 gap-1 text-xs font-medium">
                <a href="{{ route('dosen.activities.index', array_filter(['tab' => 'semua', 'fase' => $selectedPhase !== 'semua' ? $selectedPhase : null, 'tahun' => $selectedYear !== 'semua' ? $selectedYear : null, 'search' => $searchQuery ?: null])) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] {{ $selectedTab === 'semua' ? 'bg-[#0B2A59] text-white font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                    <span>Semua</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $selectedTab === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $tabCounts['semua'] }}</span>
                </a>
                <a href="{{ route('dosen.activities.index', array_filter(['tab' => 'penelitian', 'fase' => $selectedPhase !== 'semua' ? $selectedPhase : null, 'tahun' => $selectedYear !== 'semua' ? $selectedYear : null, 'search' => $searchQuery ?: null])) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] {{ $selectedTab === 'penelitian' ? 'bg-[#0B2A59] text-white font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                    <span>Penelitian</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $selectedTab === 'penelitian' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $tabCounts['penelitian'] }}</span>
                </a>
                <a href="{{ route('dosen.activities.index', array_filter(['tab' => 'pengabdian', 'fase' => $selectedPhase !== 'semua' ? $selectedPhase : null, 'tahun' => $selectedYear !== 'semua' ? $selectedYear : null, 'search' => $searchQuery ?: null])) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] {{ $selectedTab === 'pengabdian' ? 'bg-[#0B2A59] text-white font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                    <span>Pengabdian</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $selectedTab === 'pengabdian' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $tabCounts['pengabdian'] }}</span>
                </a>
            </div>

            @if($selectedPhase === 'monev')
                <!-- Sub-Filter Tahap Monev -->
                <div class="inline-flex flex-wrap items-center gap-2 text-xs">
                    @foreach(['semua' => 'Semua Monev', 'terkirim' => '1. Terkirim', 'proses_penilaian' => '2. Proses Penilaian', 'selesai' => '3. Selesai'] as $tahapKey => $tahapLabel)
                        <a href="{{ route('dosen.activities.index', array_filter(['tab' => $selectedTab, 'fase' => 'monev', 'tahap' => $tahapKey !== 'semua' ? $tahapKey : null, 'tahun' => $selectedYear !== 'semua' ? $selectedYear : null, 'search' => $searchQuery ?: null])) }}"
                           class="inline-flex items-center min-h-[44px] px-3 rounded-xl font-semibold border transition-colors {{ $selectedMonevTahap === $tahapKey ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                            {{ $tahapLabel }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <form method="GET" action="{{ route('dosen.activities.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
            <input type="hidden" name="tab" value="{{ $selectedTab }}">
            @if($selectedMonevTahap !== 'semua')
                <input type="hidden" name="tahap" value="{{ $selectedMonevTahap }}">
            @endif

            <div class="lg:col-span-3">
                <label for="filter_fase" class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Fase Kegiatan</label>
                <select id="filter_fase" name="fase" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
                    @foreach($phaseOptions as $phaseKey => $phaseLabel)
                        <option value="{{ $phaseKey }}" {{ $selectedPhase === $phaseKey ? 'selected' : '' }}>{{ $phaseLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="filter_tahun" class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Tahun Anggaran</label>
                <select id="filter_tahun" name="tahun" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
                    <option value="semua" {{ $selectedYear === 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ (string) $selectedYear === (string) $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2 lg:col-span-6">
                <label for="filter_search" class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Cari Judul, Kode Usulan, atau Skema</label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input id="filter_search"
                               type="text"
                               name="search"
                               value="{{ $searchQuery }}"
                               placeholder="Ketik kata kunci..."
                               class="w-full min-h-[44px] pl-10 pr-4 border-slate-300 rounded-xl text-xs leading-4 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
                    </div>
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold rounded-xl transition-colors leading-4">
                        Terapkan
                    </button>
                    @if($selectedTab !== 'semua' || $selectedPhase !== 'semua' || $selectedYear !== 'semua' || $selectedMonevTahap !== 'semua' || $searchQuery !== '')
                        <a href="{{ route('dosen.activities.index') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-4 border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold rounded-xl transition-colors leading-4">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Daftar Kegiatan Terpadu -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs p-6 space-y-4">
        @if($proposals->isEmpty())
            <div class="p-8 text-center text-xs text-slate-500 border border-dashed border-slate-200 rounded-xl space-y-3">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="font-semibold text-slate-700 leading-5">Tidak ada kegiatan yang sesuai dengan filter yang dipilih.</div>
                <p class="leading-4">Ubah kriteria penyaringan di atas atau ajukan usulan kegiatan baru.</p>
                <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('dosen.activities.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold">
                        Tampilkan Semua Kegiatan
                    </a>
                    <a href="{{ route('dosen.proposals.create') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold">
                        Buat Usulan Baru
                    </a>
                </div>
            </div>
        @else
            <!-- Tampilan Kartu Ponsel -->
            <div class="space-y-4 md:hidden">
                @foreach($proposals as $prop)
                    @php
                        $isEligiblePostProposal = in_array($prop->status, \App\Http\Controllers\Dosen\FinalReportController::ELIGIBLE_STATUSES, true);
                        $monev = $prop->monev;
                        $monevFinished = $monev && in_array($monev->status_monev, ['dinilai', 'selesai'], true);
                        $finalReport = $prop->finalReport;

                        $primaryActionLabel = 'Buka Detail';
                        $primaryActionUrl = route('dosen.proposals.show', $prop);

                        if ($prop->status === 'draft') {
                            $primaryActionLabel = 'Lanjutkan Draf';
                            $primaryActionUrl = route('dosen.proposals.edit', $prop);
                        } elseif ($prop->status === 'revisi') {
                            $primaryActionLabel = 'Unggah Revisi';
                            $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'proposal']);
                        } elseif ($selectedPhase === 'laporan' && $isEligiblePostProposal) {
                            if ($finalReport && $finalReport->status_laporan === 'revisi') {
                                $primaryActionLabel = 'Revisi Laporan';
                                $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'laporan']);
                            } elseif (! $finalReport || $finalReport->status_laporan === 'draft') {
                                $primaryActionLabel = 'Susun Laporan';
                                $primaryActionUrl = route('dosen.final-reports.create', $prop);
                            } else {
                                $primaryActionLabel = 'Detail Laporan';
                                $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'laporan']);
                            }
                        } elseif ($isEligiblePostProposal && (! $monev || $monev->status_monev === 'draft')) {
                            $primaryActionLabel = 'Isi Monev';
                            $primaryActionUrl = route('dosen.monev.create', $prop);
                        } elseif ($isEligiblePostProposal && (! $finalReport || $finalReport->status_laporan === 'draft')) {
                            $primaryActionLabel = 'Susun Laporan';
                            $primaryActionUrl = route('dosen.final-reports.create', $prop);
                        } elseif ($finalReport && $finalReport->status_laporan === 'revisi') {
                            $primaryActionLabel = 'Revisi Laporan';
                            $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'laporan']);
                        }
                    @endphp
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#0B2A59]">{{ $prop->kode_usulan }}</span>
                            <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $prop->jenis === 'penelitian' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-amber-100 text-amber-800' }}">
                                {{ $prop->jenis }}
                            </span>
                        </div>

                        <div class="space-y-1">
                            <h3 class="font-bold text-slate-900 text-sm leading-5">{{ $prop->judul }}</h3>
                            <p class="text-slate-500 leading-4">{{ $prop->skema }} &bull; TA {{ $prop->tahun_anggaran }}</p>
                            <p class="font-semibold text-slate-800 leading-4">Anggaran: Rp {{ number_format($prop->total_anggaran, 0, ',', '.') }}</p>
                        </div>

                        <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">1. Proposal</span>
                                <span class="font-semibold text-slate-800">{{ ucwords(str_replace('_', ' ', $prop->status)) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">2. Monev</span>
                                @if($monev)
                                    <span class="font-semibold text-slate-800">{{ \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev->status_monev) }}</span>
                                @else
                                    <span class="text-slate-400">{{ $isEligiblePostProposal ? 'Menunggu Pengisian' : 'Belum Tersedia' }}</span>
                                @endif
                            </div>
                            @if($monevFinished)
                                <div class="p-2 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-1">
                                    <div class="font-bold">Nilai Monev: {{ number_format((float) $monev->total_skor_monev, 2) }} / 7.00</div>
                                    @if($monev->catatan_reviewer)
                                        <p class="leading-4">{{ $monev->catatan_reviewer }}</p>
                                    @endif
                                </div>
                            @endif
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">3. Laporan Kegiatan</span>
                                @if($finalReport)
                                    <span class="font-semibold text-slate-800">{{ \App\Models\ProposalFinalReport::statusLabel($finalReport->status_laporan) }}</span>
                                @else
                                    <span class="text-slate-400">{{ $isEligiblePostProposal ? 'Menunggu Laporan' : 'Belum Tersedia' }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 pt-1">
                            <a href="{{ $primaryActionUrl }}"
                               class="w-full inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold transition-colors">
                                {{ $primaryActionLabel }}
                            </a>
                            @if($primaryActionUrl !== route('dosen.proposals.show', $prop))
                                <a href="{{ route('dosen.proposals.show', $prop) }}"
                                   class="w-full inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold transition-colors">
                                    Buka Detail Kegiatan
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Tabel Tablet & Desktop -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4">Kode &amp; Judul Kegiatan</th>
                            <th class="py-3 px-4">Bidang &amp; Tahun</th>
                            <th class="py-3 px-4">Anggaran (RAB)</th>
                            <th class="py-3 px-4">Status 3 Fase (Proposal, Monev, Laporan)</th>
                            <th class="py-3 px-4 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proposals as $prop)
                            @php
                                $isEligiblePostProposal = in_array($prop->status, \App\Http\Controllers\Dosen\FinalReportController::ELIGIBLE_STATUSES, true);
                                $monev = $prop->monev;
                                $monevFinished = $monev && in_array($monev->status_monev, ['dinilai', 'selesai'], true);
                                $finalReport = $prop->finalReport;

                                $primaryActionLabel = 'Buka Detail';
                                $primaryActionUrl = route('dosen.proposals.show', $prop);

                                if ($prop->status === 'draft') {
                                    $primaryActionLabel = 'Lanjutkan Draf';
                                    $primaryActionUrl = route('dosen.proposals.edit', $prop);
                                } elseif ($prop->status === 'revisi') {
                                    $primaryActionLabel = 'Unggah Revisi';
                                    $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'proposal']);
                                } elseif ($selectedPhase === 'laporan' && $isEligiblePostProposal) {
                                    if ($finalReport && $finalReport->status_laporan === 'revisi') {
                                        $primaryActionLabel = 'Revisi Laporan';
                                        $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'laporan']);
                                    } elseif (! $finalReport || $finalReport->status_laporan === 'draft') {
                                        $primaryActionLabel = 'Susun Laporan';
                                        $primaryActionUrl = route('dosen.final-reports.create', $prop);
                                    } else {
                                        $primaryActionLabel = 'Detail Laporan';
                                        $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'laporan']);
                                    }
                                } elseif ($isEligiblePostProposal && (! $monev || $monev->status_monev === 'draft')) {
                                    $primaryActionLabel = 'Isi Monev';
                                    $primaryActionUrl = route('dosen.monev.create', $prop);
                                } elseif ($isEligiblePostProposal && (! $finalReport || $finalReport->status_laporan === 'draft')) {
                                    $primaryActionLabel = 'Susun Laporan';
                                    $primaryActionUrl = route('dosen.final-reports.create', $prop);
                                } elseif ($finalReport && $finalReport->status_laporan === 'revisi') {
                                    $primaryActionLabel = 'Revisi Laporan';
                                    $primaryActionUrl = route('dosen.proposals.show', ['proposal' => $prop, 'tab' => 'laporan']);
                                }

                                $proposalStatusBadge = match($prop->status) {
                                    'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    'diajukan', 'verifikasi_administrasi' => 'bg-blue-50 text-blue-800 border-blue-200',
                                    'sedang_direview' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'revisi' => 'bg-rose-50 text-rose-800 border-rose-200',
                                    'diterima', 'pelaksanaan', 'laporan_akhir', 'archive' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                                $proposalStatusLabel = [
                                    'draft' => 'Draf',
                                    'diajukan' => 'Terkirim',
                                    'verifikasi_administrasi' => 'Verifikasi Berkas',
                                    'sedang_direview' => 'Proses Penilaian',
                                    'revisi' => 'Perlu Revisi',
                                    'diterima' => 'Diterima',
                                    'pelaksanaan' => 'Pelaksanaan',
                                    'laporan_akhir' => 'Tahap Laporan',
                                    'archive' => 'Selesai (Arsip)',
                                    'ditolak' => 'Ditolak',
                                ][$prop->status] ?? ucwords(str_replace('_', ' ', $prop->status));
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors align-top">
                                <td class="py-4 px-4 max-w-sm">
                                    <span class="font-bold text-[#0B2A59] block leading-4">{{ $prop->kode_usulan }}</span>
                                    <a href="{{ route('dosen.proposals.show', $prop) }}" class="font-bold text-slate-900 hover:text-[#0B2A59] hover:underline leading-5 mt-1 block">
                                        {{ $prop->judul }}
                                    </a>
                                    <span class="text-slate-500 block mt-1 leading-4">{{ $prop->skema }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap space-y-1">
                                    <span class="inline-block px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider {{ $prop->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59]' : 'bg-amber-50 text-amber-800' }}">
                                        {{ $prop->jenis }}
                                    </span>
                                    <div class="text-slate-600 font-medium">TA {{ $prop->tahun_anggaran }}</div>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                    Rp {{ number_format($prop->total_anggaran, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 space-y-2 min-w-[240px]">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-slate-500">Proposal:</span>
                                        <span class="px-2 py-1 rounded-md text-[10px] font-bold border {{ $proposalStatusBadge }}">
                                            {{ $proposalStatusLabel }}
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-slate-500">Monev:</span>
                                        @if($monev && $monev->status_monev !== 'draft')
                                            @php
                                                $monevStage = \App\Http\Controllers\Dosen\MonevProgressController::resolveStage($monev->status_monev);
                                            @endphp
                                            <span class="px-2 py-1 rounded-md text-[10px] font-bold border {{ $monevStage === 3 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' }}">
                                                {{ \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev->status_monev) }}
                                            </span>
                                            @if($monevFinished)
                                                <span class="font-bold text-emerald-800">Skor {{ number_format((float) $monev->total_skor_monev, 2) }}</span>
                                            @endif
                                        @elseif($monev && $monev->status_monev === 'draft')
                                            <span class="px-2 py-1 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">Draf Monev</span>
                                        @else
                                            <span class="text-slate-400">{{ $isEligiblePostProposal ? 'Menunggu Pengisian' : '-' }}</span>
                                        @endif
                                    </div>
                                    @if($monevFinished && $monev->catatan_reviewer)
                                        <div class="p-2 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 leading-4">
                                            {{ $monev->catatan_reviewer }}
                                        </div>
                                    @endif
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-slate-500">Laporan:</span>
                                        @if($finalReport)
                                            <span class="px-2 py-1 rounded-md text-[10px] font-bold border {{ $finalReport->status_laporan === 'diterima' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-blue-50 text-blue-800 border-blue-200' }}">
                                                {{ \App\Models\ProposalFinalReport::statusLabel($finalReport->status_laporan) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">{{ $isEligiblePostProposal ? 'Menunggu Laporan' : '-' }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    <div class="flex flex-col items-end gap-2">
                                        <a href="{{ $primaryActionUrl }}"
                                           class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold transition-colors">
                                            {{ $primaryActionLabel }}
                                        </a>
                                        @if($primaryActionUrl !== route('dosen.proposals.show', $prop))
                                            <a href="{{ route('dosen.proposals.show', $prop) }}"
                                               class="inline-flex items-center justify-center min-h-[44px] px-3 rounded-xl text-[#0B2A59] hover:bg-slate-100 font-semibold transition-colors">
                                                Detail Kegiatan
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($proposals->hasPages())
                <div class="pt-4 border-t border-slate-100">
                    {{ $proposals->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
