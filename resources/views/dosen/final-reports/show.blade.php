@extends('layouts.dashboard')

@section('title', 'Dokumen Laporan Akhir - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Usulan</a>
                <span>/</span>
                <a href="{{ route('dosen.proposals.show', $proposal) }}" class="hover:text-[#0B2A59] hover:underline">{{ $proposal->kode_usulan }}</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Laporan Akhir</span>
            </div>
            <div class="flex items-center gap-3 mt-1 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">Dokumen Laporan Akhir Kegiatan</h1>
                <span class="px-3 py-1 rounded-full text-xs font-semibold capitalize {{ $proposal->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59] border border-blue-200' : 'bg-yellow-50 text-yellow-800 border border-yellow-200' }} leading-4">
                    {{ $proposal->jenis }}
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            @if(in_array($finalReport->status_laporan, ['draft', 'revisi'], true))
                <a href="{{ route('dosen.final-reports.create', ['proposal' => $proposal, 'sub' => 1, 'edit' => 1]) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors leading-4">
                    Lengkapi / Ubah Identitas & Laporan
                </a>
            @endif
            <a href="{{ route('dosen.final-reports.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Daftar Laporan Kegiatan
            </a>
            <a href="{{ route('dosen.proposals.show', $proposal) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                Kembali ke Usulan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs leading-5 flex items-start gap-3">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('success') }}</div>
        </div>
    @endif

    @if($finalReport->status_laporan === 'draft')
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-[#0B2A59] text-xs leading-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <strong>Draf Identitas Laporan Tersimpan:</strong> Isian Sub Menu 1 telah tersimpan sebagai draf. Silakan lanjutkan melengkapi berkas laporan akhir PDF dan konfirmasi penyelesaian.
            </div>
            <a href="{{ route('dosen.final-reports.create', ['proposal' => $proposal, 'sub' => 2, 'edit' => 1]) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4 whitespace-nowrap">
                Lanjutkan Pengisian Laporan
            </a>
        </div>
    @endif

    <!-- Status Evaluasi Laporan Akhir -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Status Penelaahan Laporan Akhir</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Diserahkan pada: {{ $finalReport->tanggal_penyerahan ? $finalReport->tanggal_penyerahan->translatedFormat('d F Y H:i') . ' WIB' : 'Belum dikirimkan (Draf)' }}</p>
            </div>
            <div>
                @php
                    $reportStatusClasses = [
                        'draft' => 'bg-blue-50 text-[#0B2A59] border-blue-200',
                        'terkirim' => 'bg-blue-50 text-[#0B2A59] border-blue-200',
                        'proses_review' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'dalam_review' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'revisi' => 'bg-rose-50 text-rose-800 border-rose-200',
                        'diterima' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ];
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold leading-4 border {{ $reportStatusClasses[$finalReport->status_laporan] ?? 'bg-slate-100 text-slate-800 border-slate-200' }}">
                    {{ \App\Models\ProposalFinalReport::statusLabel($finalReport->status_laporan) }}
                </span>
            </div>
        </div>

        <!-- Progress Laporan (1. Terkirim, 2. Proses Penilaian, 3. Revisi, 4. Selesai) -->
        @php
            $reportSteps = [
                1 => ['label' => '1. Terkirim', 'desc' => 'Laporan diserahkan ke P3M'],
                2 => ['label' => '2. Proses Penilaian', 'desc' => 'Penilaian oleh penilai'],
                3 => ['label' => '3. Revisi', 'desc' => 'Perbaikan laporan (bila diminta)'],
                4 => ['label' => '4. Selesai', 'desc' => 'Laporan diterima definitif'],
            ];

            $currentReportStep = match($finalReport->status_laporan) {
                'terkirim' => 1,
                'proses_review' => 2,
                'revisi' => 3,
                'diterima' => 4,
                default => 1,
            };
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @foreach($reportSteps as $rNum => $rInfo)
                @php
                    $isPassed = ($rNum <= $currentReportStep);
                    $isCurrent = ($rNum === $currentReportStep);
                @endphp
                <div class="p-3 rounded-xl border flex items-center gap-3 transition-colors {{ $isCurrent ? 'border-[#0B2A59] bg-blue-50/40 ring-1 ring-[#0B2A59]' : ($isPassed ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50 opacity-60') }}">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $isCurrent ? 'bg-[#0B2A59] text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700') }}">
                        @if($isPassed && !$isCurrent)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $rNum }}
                        @endif
                    </div>
                    <div>
                        <div class="text-xs font-bold leading-4 {{ $isCurrent ? 'text-[#0B2A59]' : ($isPassed ? 'text-emerald-900' : 'text-slate-700') }}">{{ $rInfo['label'] }}</div>
                        <div class="text-xs text-slate-500 leading-4 mt-1">{{ $rInfo['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($finalReport->status_laporan === 'revisi')
            <div class="p-5 rounded-xl bg-amber-50 border border-amber-200 space-y-3">
                <div class="flex items-center gap-2 text-amber-900 font-bold text-xs">
                    <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Catatan Reviewer: Diperlukan Perbaikan Laporan Akhir</span>
                </div>
                @if($finalReport->catatan_reviewer)
                    <div class="p-3 rounded-lg bg-white border border-amber-200 text-xs text-slate-800 leading-5">
                        {{ $finalReport->catatan_reviewer }}
                    </div>
                @endif
                @if($finalReport->file_catatan_revisi)
                    <div>
                        <a href="{{ asset('storage/' . $finalReport->file_catatan_revisi) }}" target="_blank" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold text-rose-900 bg-white border border-rose-300 hover:bg-rose-50 transition-colors leading-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Berkas Catatan Revisi Penilai</span>
                        </a>
                    </div>
                @endif
                <form method="POST" action="{{ route('dosen.proposals.final-report.revision', $proposal) }}" enctype="multipart/form-data" class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    @csrf
                    <input type="file" name="file_revisi_laporan" required accept=".pdf" class="text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200">
                    <button type="submit" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-white bg-amber-700 hover:bg-amber-800 transition-colors leading-4 whitespace-nowrap">
                        Unggah Berkas Revisi Laporan (PDF)
                    </button>
                </form>
            </div>
        @elseif($finalReport->total_skor_laporan !== null || $finalReport->catatan_reviewer)
            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800">Ulasan & Skor Reviewer:</span>
                    @if($finalReport->total_skor_laporan !== null)
                        <span class="px-3 py-1 rounded text-xs font-bold bg-[#0B2A59] text-white">
                            Skor Akhir: {{ number_format($finalReport->total_skor_laporan, 1) }}
                        </span>
                    @endif
                </div>
                @if($finalReport->catatan_reviewer)
                    <p class="text-xs text-slate-700 leading-5 bg-white p-3 rounded-lg border border-slate-200 whitespace-pre-line">
                        {{ $finalReport->catatan_reviewer }}
                    </p>
                @endif
            </div>
        @endif

        <!-- Berkas Dokumen Unduhan -->
        @if($finalReport->nama_berkas_laporan)
            <div class="text-xs text-slate-600 leading-4">
                <strong>Keterangan Berkas Laporan:</strong> {{ $finalReport->nama_berkas_laporan }}
            </div>
        @endif
        <div class="pt-2 flex flex-wrap items-center gap-3">
            @if($finalReport->file_laporan_akhir)
                <a href="{{ asset('storage/' . $finalReport->file_laporan_akhir) }}" target="_blank" class="inline-flex items-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh Naskah Laporan Akhir (PDF)</span>
                </a>
            @endif

            @if($finalReport->file_revisi_laporan)
                <a href="{{ asset('storage/' . $finalReport->file_revisi_laporan) }}" target="_blank" class="inline-flex items-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-amber-900 bg-amber-100 hover:bg-amber-200 transition-colors leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh Naskah Revisi (PDF)</span>
                </a>
            @endif

            @if($finalReport->file_bukti_spj)
                <a href="{{ asset('storage/' . $finalReport->file_bukti_spj) }}" target="_blank" class="inline-flex items-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-emerald-900 bg-emerald-100 hover:bg-emerald-200 transition-colors leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh Rekapitulasi SPJ Belanja</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Sub Menu 1: 1. Identitas Laporan -->
    @php $identitas = $finalReport->resolvedIdentitas($proposal); @endphp
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">1. Identitas Laporan Kegiatan</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Isian umum laporan kegiatan yang dilaporkan oleh ketua peneliti.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs leading-4">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-slate-500 block">Jenis Kegiatan</span>
                <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['jenis_label'] }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-slate-500 block">Tahun Pelaksanaan</span>
                <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['tahun'] }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-slate-500 block">Bidang Fokus</span>
                <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['bidang_fokus'] }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-slate-500 block">Topik Kegiatan</span>
                <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['topik_kegiatan'] }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2">
                <span class="text-slate-500 block">Kata Kunci</span>
                <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['kata_kunci'] }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2">
                <span class="text-slate-500 block">Lokasi Penelitian</span>
                <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['lokasi_penelitian'] }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2 lg:col-span-4">
                <span class="text-slate-500 block">Judul Laporan Kegiatan</span>
                <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['judul'] }}</strong>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2 lg:col-span-4">
                <span class="text-slate-500 block font-semibold">Abstrak Laporan Kegiatan</span>
                <p class="text-slate-700 mt-2 leading-5 whitespace-pre-line">{{ $identitas['abstrak'] }}</p>
            </div>
        </div>
    </div>

    <!-- Ringkasan Hasil & Perubahan Personalia -->
    @if($finalReport->ringkasan_hasil || $finalReport->perubahan_anggota)
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Ringkasan Hasil & Personalia</h2>
            </div>
            <div class="space-y-4 text-xs">
                @if($finalReport->ringkasan_hasil)
                    <div>
                        <span class="font-bold text-slate-800 block mb-1 leading-4">Ringkasan Intisari Hasil:</span>
                        <p class="text-slate-700 leading-6 whitespace-pre-line bg-slate-50 p-4 rounded-xl border border-slate-100">
                            {{ $finalReport->ringkasan_hasil }}
                        </p>
                    </div>
                @endif
                @if($finalReport->perubahan_anggota)
                    <div>
                        <span class="font-bold text-slate-800 block mb-1 leading-4">Catatan Perubahan Anggota Peneliti:</span>
                        <p class="text-slate-700 leading-6 whitespace-pre-line bg-slate-50 p-4 rounded-xl border border-slate-100">
                            {{ $finalReport->perubahan_anggota }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Realisasi Serapan Anggaran 100% -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Realisasi Serapan Anggaran Biaya (100%)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Perbandingan antara usulan RAB yang disetujui dengan realisasi belanja fisik.</p>
            </div>
            <div class="text-sm font-extrabold text-emerald-700 leading-5">
                Total Realisasi: Rp {{ number_format($finalReport->total_realisasi_anggaran, 0, ',', '.') }}
            </div>
        </div>

        @if(!empty($finalReport->rincian_realisasi) && is_array($finalReport->rincian_realisasi))
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4">Kategori Belanja</th>
                            <th class="py-3 px-4">Uraian Kebutuhan</th>
                            <th class="py-3 px-4 text-right">Rencana Usulan</th>
                            <th class="py-3 px-4 text-right">Realisasi</th>
                            <th class="py-3 px-4">Keterangan / Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($finalReport->rincian_realisasi as $row)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4 font-semibold text-slate-700 capitalize whitespace-nowrap">
                                    {{ str_replace('_', ' ', $row['kategori'] ?? '-') }}
                                </td>
                                <td class="py-3 px-4 text-slate-800">
                                    {{ $row['uraian'] ?? '-' }}
                                    @if(!empty($row['is_tambahan']))
                                        <span class="ml-2 px-2 py-1 rounded bg-amber-100 text-amber-900 text-xs font-semibold">Pos Tambahan</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    Rp {{ number_format((float)($row['anggaran_usulan'] ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-right font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format((float)($row['realisasi'] ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-slate-600">{{ $row['keterangan'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50 border-t-2 border-slate-300 font-bold text-slate-900">
                            <td colspan="3" class="py-3 px-4 text-right">TOTAL REALISASI SERAPAN:</td>
                            <td class="py-3 px-4 text-right text-emerald-800 whitespace-nowrap">
                                Rp {{ number_format($finalReport->total_realisasi_anggaran, 0, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="p-4 rounded-xl bg-slate-50 text-xs text-slate-700 flex items-center justify-between">
                <span>Total Serapan Anggaran yang Dilaporkan:</span>
                <strong class="text-sm font-bold text-emerald-700">Rp {{ number_format($finalReport->total_realisasi_anggaran, 0, ',', '.') }}</strong>
            </div>
        @endif
    </div>

    <!-- Pemutakhiran Luaran Akhir Definitif -->
    @if(!empty($finalReport->capaian_luaran) && is_array($finalReport->capaian_luaran))
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Pemutakhiran Luaran Akhir Definitif</h2>
            </div>

            @php $luaran = $finalReport->capaian_luaran; @endphp

            @if(!empty($luaran['items']) && is_array($luaran['items']))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    @foreach($luaran['items'] as $outItem)
                        @php
                            $stCode = $outItem['status_capaian'] ?? 'proses';
                            $stLabel = \App\Models\ProposalFinalReport::OUTPUT_STATUSES[$stCode] ?? 'Dalam Proses';
                        @endphp
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#0B2A59] leading-4">{{ $outItem['jenis'] ?? 'Luaran' }}</span>
                                <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $stCode === 'tercapai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $stLabel }}
                                </span>
                            </div>
                            @if(!empty($outItem['keterangan']))
                                <div class="text-slate-800 leading-5">{{ $outItem['keterangan'] }}</div>
                            @endif
                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                @if(!empty($outItem['tautan']))
                                    <a href="{{ $outItem['tautan'] }}" target="_blank" class="inline-flex items-center gap-1 text-blue-700 hover:underline font-semibold">
                                        <span>Buka Tautan</span>
                                    </a>
                                @endif
                                @if(!empty($outItem['file_bukti']))
                                    <a href="{{ asset('storage/' . $outItem['file_bukti']) }}" target="_blank" class="inline-flex items-center gap-1 text-[#0B2A59] hover:underline font-bold">
                                        <span>Unduh Bukti Luaran</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">

                @if(!empty($luaran['jurnal']['nama_jurnal']) || !empty($luaran['jurnal']['doi_url']))
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                        <span class="font-bold text-[#0B2A59] block leading-4">Publikasi Jurnal Ilmiah</span>
                        <div class="text-slate-800 leading-5">
                            <strong>Nama Jurnal:</strong> {{ $luaran['jurnal']['nama_jurnal'] ?? '-' }}
                        </div>
                        @if(!empty($luaran['jurnal']['doi_url']))
                            <div>
                                <a href="{{ $luaran['jurnal']['doi_url'] }}" target="_blank" class="inline-flex items-center gap-2 text-blue-700 hover:underline font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Tautan DOI Naskah Terbit</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                @if(!empty($luaran['hki']['judul_hki']) || !empty($luaran['hki']['nomor_hki']))
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                        <span class="font-bold text-[#0B2A59] block leading-4">Hak Kekayaan Intelektual (HKI)</span>
                        <div class="text-slate-800 leading-5">
                            <strong>Judul Ciptaan / Paten:</strong> {{ $luaran['hki']['judul_hki'] ?? '-' }}
                        </div>
                        <div class="text-slate-600 leading-5">
                            <strong>Nomor DJKI:</strong> {{ $luaran['hki']['nomor_hki'] ?? '-' }}
                        </div>
                    </div>
                @endif

                @if(!empty($luaran['prosiding']['nama_konferensi']) || !empty($luaran['prosiding']['link_prosiding']))
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                        <span class="font-bold text-[#0B2A59] block leading-4">Prosiding Seminar / Pemakalah</span>
                        <div class="text-slate-800 leading-5">
                            <strong>Konferensi:</strong> {{ $luaran['prosiding']['nama_konferensi'] ?? '-' }}
                        </div>
                        @if(!empty($luaran['prosiding']['link_prosiding']))
                            <div>
                                <a href="{{ $luaran['prosiding']['link_prosiding'] }}" target="_blank" class="inline-flex items-center gap-2 text-blue-700 hover:underline font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Tautan Naskah Prosiding</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                @if(!empty($luaran['produk']['spesifikasi']) || !empty($luaran['produk']['link_dokumentasi']))
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                        <span class="font-bold text-[#0B2A59] block leading-4">Purwarupa / Produk Terapan</span>
                        <div class="text-slate-800 leading-5">
                            <strong>Spesifikasi:</strong> {{ $luaran['produk']['spesifikasi'] ?? '-' }}
                        </div>
                        @if(!empty($luaran['produk']['link_dokumentasi']))
                            <div>
                                <a href="{{ $luaran['produk']['link_dokumentasi'] }}" target="_blank" class="inline-flex items-center gap-2 text-blue-700 hover:underline font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Tautan Dokumentasi Pengujian</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection

