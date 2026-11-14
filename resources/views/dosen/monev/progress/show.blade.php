@extends('layouts.dashboard')

@section('title', 'Detail 1. Progres Monev - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Peneliti & Pelaksana')

@section('content')
<div class="space-y-6">

    <!-- Navigasi Kembali & Informasi Singkat -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('dosen.monev.progress') }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-white border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 leading-4 self-start transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke 1. Progres Monev</span>
        </a>

        @if($isReviewer)
            <a href="{{ route('role.switch', 'reviewer') }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold leading-4 self-start sm:self-auto transition-colors">
                <span>Buka Portal Reviewer</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        @endif
    </div>

    <!-- Header Detail Usulan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="space-y-1">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">
                    {{ $proposal->kode_usulan }} • {{ ucfirst($proposal->jenis) }} • T.A. {{ $proposal->tahun_anggaran }}
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-8">{{ $proposal->judul }}</h1>
                <p class="text-xs text-slate-600 leading-5">
                    Skema: <strong class="text-slate-800">{{ $proposal->skema }}</strong> • Program Studi: <strong class="text-slate-800">{{ $proposal->prodi->jenjang }} {{ $proposal->prodi->kode_prodi }}</strong>
                </p>
            </div>
            <div class="flex-shrink-0">
                @php
                    $stageBadgeClass = match ($currentStage) {
                        3 => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        2 => 'bg-amber-50 text-amber-800 border-amber-200',
                        default => 'bg-blue-50 text-[#0B2A59] border-blue-200',
                    };
                    $stageLabel = \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev->status_monev);
                @endphp
                <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold leading-4 border {{ $stageBadgeClass }}">
                    {{ $stageLabel }}
                </span>
            </div>
        </div>

        <!-- Penelusuran 3 Tahap Progres Monev -->
        <div class="space-y-3">
            <h2 class="text-sm font-bold text-slate-800 leading-5">Tahapan Progres Monev</h2>

            @php
                $steps = [
                    1 => [
                        'title' => '1.) Terkirim',
                        'desc' => 'Pengusul telah menyetujui konfirmasi dan mengirimkan laporan Monev ke P3M.',
                    ],
                    2 => [
                        'title' => '2.) Proses Penilaian',
                        'desc' => 'Penilai PKTJ telah ditugaskan Admin P3M untuk menilai capaian dan pelaksanaan kegiatan.',
                    ],
                    3 => [
                        'title' => '3.) Selesai',
                        'desc' => 'Evaluasi penilai telah selesai dan nilai serta catatan hasil Monev telah diterbitkan.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($steps as $stepNum => $stepInfo)
                    @php
                        $isPassed = $stepNum < $currentStage;
                        $isCurrent = $stepNum === $currentStage;
                    @endphp
                    <div class="p-4 rounded-xl border transition-colors {{ $isCurrent ? 'border-[#0B2A59] bg-blue-50/40 ring-2 ring-[#0B2A59]/20' : ($isPassed ? 'border-emerald-200 bg-emerald-50/40' : 'border-slate-200 bg-slate-50') }}">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $isCurrent ? 'bg-[#0B2A59] text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700') }}">
                                @if($isPassed || ($stepNum === 3 && $isCurrent))
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    {{ $stepNum }}
                                @endif
                            </div>
                            <div class="text-sm font-bold leading-5 {{ $isCurrent ? 'text-[#0B2A59]' : ($isPassed ? 'text-emerald-900' : 'text-slate-600') }}">
                                {{ $stepInfo['title'] }}
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 leading-5 mt-3">{{ $stepInfo['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Nilai Hasil Monev & Catatan Penilai (Hanya Terbuka pada Tahap 3: Selesai) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Nilai Hasil Monev & Catatan Penilai</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">
                    Dikirim pada: {{ $monev->tanggal_monev ? $monev->tanggal_monev->translatedFormat('d F Y H:i') . ' WIB' : '-' }}
                </p>
            </div>
            @if($proposal->reviews->isNotEmpty())
                <div class="text-xs text-slate-600 leading-4">
                    Penilai PKTJ: <strong class="text-slate-900">{{ $proposal->reviews->pluck('reviewer.name')->filter()->implode(', ') }}</strong>
                </div>
            @endif
        </div>

        @if($isCompleted)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 space-y-1">
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-800 leading-4">Nilai Hasil Monev</div>
                    <div class="text-3xl font-bold text-[#0B2A59] leading-10">
                        {{ $visibleSkor !== null ? number_format((float) $visibleSkor, 2) : '-' }}
                        <span class="text-sm font-medium text-slate-600">/ 7.00</span>
                    </div>
                    <div class="text-xs text-emerald-900 leading-4">
                        Status Penilaian: <strong>Selesai</strong>
                    </div>
                </div>

                <div class="lg:col-span-2 p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">Catatan Evaluasi Penilai</div>
                    @if($visibleCatatan)
                        <p class="text-xs sm:text-sm text-slate-800 leading-6 whitespace-pre-line">{{ $visibleCatatan }}</p>
                    @else
                        <p class="text-xs text-slate-500 italic leading-5">Penilai tidak menyertakan catatan tambahan.</p>
                    @endif
                </div>
            </div>
        @else
            <div class="p-5 rounded-xl bg-slate-50 border border-dashed border-slate-300 space-y-2">
                <div class="text-sm font-bold text-slate-800 leading-5">
                    @if($currentStage === 1)
                        Laporan Monev Telah Terkirim ke P3M
                    @else
                        Laporan Monev Sedang Dalam Proses Penilaian
                    @endif
                </div>
                <p class="text-xs text-slate-600 leading-5">
                    Nilai hasil Monev dan catatan evaluasi penilai masih terkunci dan akan muncul secara otomatis di halaman ini setelah penilai menyelesaikan penilaian (tahap 3.) Selesai).
                </p>
            </div>
        @endif
    </div>

    <!-- Ringkasan Laporan Monev yang Dikirimkan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Ringkasan Laporan Monev Terkirim</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Arsip isian pelaksanaan dan bukti luaran yang Anda laporkan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($monev->file_bukti_luaran)
                    <a href="{{ asset('storage/' . $monev->file_bukti_luaran) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#0B2A59] border border-blue-200 text-xs font-semibold leading-4 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Unduh Bukti Luaran</span>
                    </a>
                @endif
                <a href="{{ route('dosen.monev.show', $proposal) }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4 transition-colors">
                    Lihat Rincian Lengkap Instrumen
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-slate-500 leading-4">Capaian Penelitian / Kegiatan</div>
                <div class="font-bold text-slate-900 leading-5 mt-1">{{ $monev->capaian_penelitian ?? '-' }}</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-slate-500 leading-4">Publikasi Ilmiah</div>
                <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->publikasi_ilmiah)) }}</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-slate-500 leading-4">Pemakalah Pertemuan Ilmiah</div>
                <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->pemakalah_ilmiah)) }}</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-slate-500 leading-4">Hak Kekayaan Intelektual</div>
                <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->hki)) }}</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-slate-500 leading-4">Teknologi Tepat Guna</div>
                <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->teknologi_tepat_guna)) }}</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-slate-500 leading-4">Produk / Purwarupa / Rekayasa</div>
                <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->produk_purwarupa)) }}</div>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1 text-xs">
            <div class="font-bold text-slate-700 leading-4">Uraian Kegiatan yang Telah Dilaksanakan</div>
            <p class="text-slate-700 leading-5 whitespace-pre-line">{{ $monev->kegiatan_terlaksana ?? '-' }}</p>
        </div>
    </div>

</div>
@endsection
