@extends('layouts.dashboard')

@section('title', 'Ruang Kerja Kegiatan: ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Peneliti & Pelaksana')

@section('content')
<div class="space-y-6"
     x-data="{
         activeTab: @js($activeTab),
         selectTab(tab) {
             this.activeTab = tab;
             if (window.history && window.history.replaceState) {
                 const url = new URL(window.location.href);
                 url.searchParams.set('tab', tab);
                 window.history.replaceState({}, '', url.toString());
             }
         }
     }">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Beranda</a>
                <span>/</span>
                <a href="{{ route('dosen.activities.index') }}" class="hover:text-[#0B2A59] hover:underline">Usulan &amp; Kegiatan Saya</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $proposal->kode_usulan }}</span>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">{{ $proposal->kode_usulan }}</h1>
                <span class="px-3 py-1 rounded-full text-xs font-semibold capitalize {{ $proposal->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59] border border-blue-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }} leading-4">
                    {{ $proposal->jenis }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 leading-4">
                    T.A. {{ $proposal->tahun_anggaran }}
                </span>
            </div>

            <p class="text-sm font-semibold text-slate-800 leading-5 max-w-4xl">{{ $proposal->judul }}</p>
            <p class="text-xs text-slate-500 leading-4">
                Skema: <strong class="text-slate-700">{{ $proposal->skema }}</strong>
                &bull; Prodi: <strong class="text-slate-700">{{ $proposal->prodi?->kode_prodi ?? '-' }}</strong>
                &bull; Total RAB: <strong class="text-[#0B2A59]">Rp {{ number_format($proposal->total_anggaran, 0, ',', '.') }}</strong>
            </p>
        </div>

        <!-- Tombol Aksi Utama -->
        <div class="flex items-center gap-2 flex-wrap flex-shrink-0">
            <a href="{{ route('dosen.activities.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Kembali ke Daftar Kegiatan
            </a>

            @if($proposal->status === 'draft')
                <a href="{{ route('dosen.proposals.edit', $proposal) }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                    Ubah Draf Usulan
                </a>

                <form method="POST" action="{{ route('dosen.proposals.destroy', $proposal) }}"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus draf usulan ini? Tindakan tidak dapat dibatalkan.');"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 transition-colors leading-4">
                        Hapus
                    </button>
                </form>

                <form method="POST" action="{{ route('dosen.proposals.submit', $proposal) }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4">
                        Kirimkan Usulan ke P3M
                    </button>
                </form>
            @elseif($proposal->status === 'revisi')
                <a href="{{ route('dosen.proposals.edit', $proposal) }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold text-[#0B2A59] bg-amber-400 hover:bg-amber-300 transition-colors leading-4">
                    Edit Data Usulan / Anggaran
                </a>
            @endif
        </div>
    </div>

    <!-- Alert Sesi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs leading-5 flex items-start gap-3">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="font-medium">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs leading-5 flex items-start gap-3">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="font-medium">{{ session('error') }}</div>
        </div>
    @endif

    <!-- Bilah Navigasi 3 Tab Fase -->
    <div class="bg-white border border-slate-200 rounded-2xl p-3 shadow-sm">
        <div role="tablist" aria-label="Fase Kegiatan Penelitian dan Pengabdian" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            @php
                $proposalTabBadge = match ($proposal->status) {
                    'draft' => 'Draf',
                    'revisi' => 'Perlu Revisi',
                    'diterima', 'pelaksanaan', 'laporan_akhir', 'archive' => 'Diterima',
                    'ditolak' => 'Ditolak',
                    'sedang_direview' => 'Dinilai',
                    default => 'Terkirim',
                };
                $monevTabBadge = ! $isPostProposalUnlocked
                    ? 'Terkunci'
                    : ($monevSubmitted ? \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev->status_monev) : ($monev ? 'Draf' : 'Belum Diisi'));
                $reportTabBadge = ! $isPostProposalUnlocked
                    ? 'Terkunci'
                    : ($reportSubmitted ? ($reportStage . '. ' . match ($reportStage) { 4 => 'Selesai', 3 => 'Revisi', 2 => 'Proses Penilaian', default => 'Terkirim' }) : ($finalReport ? 'Draf' : 'Belum Disusun'));
            @endphp

            <button type="button"
                    id="tab-proposal"
                    role="tab"
                    :aria-selected="activeTab === 'proposal'"
                    @click="selectTab('proposal')"
                    :class="activeTab === 'proposal' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                    class="min-h-[44px] px-4 py-3 rounded-xl border text-left transition-colors flex items-center justify-between gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                <span class="text-xs sm:text-sm font-bold leading-5">1. Proposal</span>
                <span :class="activeTab === 'proposal' ? 'bg-white/20 text-white' : 'bg-white text-slate-700 border border-slate-200'"
                      class="px-2 py-1 rounded-lg text-xs font-semibold leading-4">
                    {{ $proposalTabBadge }}
                </span>
            </button>

            <button type="button"
                    id="tab-monev"
                    role="tab"
                    :aria-selected="activeTab === 'monev'"
                    @click="selectTab('monev')"
                    :class="activeTab === 'monev' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                    class="min-h-[44px] px-4 py-3 rounded-xl border text-left transition-colors flex items-center justify-between gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                <span class="text-xs sm:text-sm font-bold leading-5">2. Monev</span>
                <span :class="activeTab === 'monev' ? 'bg-white/20 text-white' : 'bg-white text-slate-700 border border-slate-200'"
                      class="px-2 py-1 rounded-lg text-xs font-semibold leading-4">
                    {{ $monevTabBadge }}
                </span>
            </button>

            <button type="button"
                    id="tab-laporan"
                    role="tab"
                    :aria-selected="activeTab === 'laporan'"
                    @click="selectTab('laporan')"
                    :class="activeTab === 'laporan' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                    class="min-h-[44px] px-4 py-3 rounded-xl border text-left transition-colors flex items-center justify-between gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                <span class="text-xs sm:text-sm font-bold leading-5">3. Laporan Kegiatan</span>
                <span :class="activeTab === 'laporan' ? 'bg-white/20 text-white' : 'bg-white text-slate-700 border border-slate-200'"
                      class="px-2 py-1 rounded-lg text-xs font-semibold leading-4">
                    {{ $reportTabBadge }}
                </span>
            </button>
        </div>
    </div>

    @include('dosen.proposals.partials.tab-proposal')
    @include('dosen.proposals.partials.tab-monev')
    @include('dosen.proposals.partials.tab-laporan')

</div>
@endsection
