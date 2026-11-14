@extends('layouts.dashboard')

@section('title', 'Detail Usulan: ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Usulan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $proposal->kode_usulan }}</span>
            </div>
            <div class="flex items-center gap-3 mt-1 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">{{ $proposal->kode_usulan }}</h1>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $proposal->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59] border border-blue-200' : 'bg-yellow-50 text-yellow-800 border border-yellow-200' }} leading-4">
                    {{ $proposal->jenis }}
                </span>
            </div>
        </div>

        <!-- Tombol Aksi Sesuai Status -->
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.dashboard') }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Kembali ke Dasbor
            </a>

            @if($proposal->status === 'draft')
                <a href="{{ route('dosen.proposals.edit', $proposal) }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                    Ubah Draf Usulan
                </a>

                <form method="POST" action="{{ route('dosen.proposals.destroy', $proposal) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus draf usulan ini? Tindakan tidak dapat dibatalkan.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center h-10 px-3 rounded-xl text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 transition-colors leading-4">
                        Hapus
                    </button>
                </form>

                <form method="POST" action="{{ route('dosen.proposals.submit', $proposal) }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center h-10 px-5 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-all shadow-sm active:scale-[0.98] leading-4">
                        Kirimkan Usulan ke P3M
                    </button>
                </form>
            @elseif($proposal->status === 'revisi')
                <a href="{{ route('dosen.proposals.edit', $proposal) }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-yellow-400 hover:bg-yellow-300 transition-colors leading-4 font-bold">
                    Edit Data Usulan / Anggaran
                </a>
            @endif
        </div>
    </div>

    <!-- ==================== ALUR PELACAK STATUS USULAN (STEPPER TRACKER) ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Tahapan Alur Seleksi Proposal</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Pantau status perjalanan proposal dari pengajuan hingga penetapan pendanaan.</p>
            </div>
            <div>
                @php
                    $statusLabels = [
                        'draft' => 'Draf Usulan',
                        'diajukan' => 'Diajukan ke P3M',
                        'verifikasi_administrasi' => 'Lolos Berkas Administrasi',
                        'sedang_direview' => 'Sedang Dinilai Reviewer',
                        'revisi' => 'Perbaikan / Revisi Diperlukan',
                        'diterima' => 'Usulan Diterima & Didanai',
                        'pelaksanaan' => 'Dalam Pelaksanaan Kegiatan',
                        'laporan_akhir' => 'Laporan Akhir Diserahkan',
                        'archive' => 'Kegiatan Selesai & Diarsipkan',
                        'ditolak' => 'Belum Lolos Pendanaan',
                    ];
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold leading-4 border {{ $proposal->status === 'diterima' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($proposal->status === 'revisi' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-blue-50 text-[#0B2A59] border-blue-200') }}">
                    Status: {{ $statusLabels[$proposal->status] ?? ucfirst($proposal->status) }}
                </span>
            </div>
        </div>

        <!-- Visual Stepper Progress Bar (PDF Hal. 7: 1. Terkirim, 2. Proses Review, 3. Revisi, 4. Diterima/Ditolak, 5. Selesai) -->
        @php
            $steps = [
                1 => ['label' => '1. Terkirim', 'desc' => 'Usulan masuk ke P3M'],
                2 => ['label' => '2. Proses Review', 'desc' => 'Penilaian oleh reviewer'],
                3 => ['label' => '3. Revisi', 'desc' => 'Perbaikan usulan (bila ada)'],
                4 => ['label' => '4. Diterima / Ditolak', 'desc' => 'Keputusan seleksi pendanaan'],
                5 => ['label' => '5. Selesai', 'desc' => 'Penetapan akhir kegiatan'],
            ];

            // Tentukan step aktif berdasarkan status
            $currentStep = match($proposal->status) {
                'draft' => 1,
                'diajukan', 'verifikasi_administrasi' => 1,
                'sedang_direview' => 2,
                'revisi' => 3,
                'diterima', 'ditolak' => 4,
                'pelaksanaan', 'laporan_akhir', 'archive' => 5,
                default => 1,
            };
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            @foreach($steps as $sNum => $sInfo)
                @php
                    $isPassed = ($sNum < $currentStep) || ($sNum === 4 && in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])) || ($sNum === 5 && in_array($proposal->status, ['pelaksanaan', 'laporan_akhir', 'archive']));
                    $isCurrent = ($sNum === $currentStep);
                @endphp
                <div class="p-3 rounded-xl border flex md:flex-col items-center md:items-start gap-3 transition-colors {{ $isCurrent ? 'border-[#0B2A59] bg-blue-50/40 ring-1 ring-[#0B2A59]' : ($isPassed ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50 opacity-60') }}">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $isCurrent ? 'bg-[#0B2A59] text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700') }}">
                        @if($isPassed)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $sNum }}
                        @endif
                    </div>
                    <div>
                        <div class="text-xs font-bold leading-4 {{ $isCurrent ? 'text-[#0B2A59]' : ($isPassed ? 'text-emerald-900' : 'text-slate-700') }}">{{ $sInfo['label'] }}</div>
                        <div class="text-[10px] text-slate-500 leading-3 mt-0.5">{{ $sInfo['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Alert Khusus Status: REVISI -->
        @if($proposal->status === 'revisi')
            <div class="p-5 rounded-xl bg-amber-50 border border-amber-200 space-y-3">
                <div class="flex items-center gap-2 text-amber-900 font-bold text-xs">
                    <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Perhatian: Reviewer / Pengelola P3M Meminta Perbaikan Usulan</span>
                </div>
                <p class="text-xs text-amber-800 leading-5">
                    Silakan baca catatan reviewer di bawah ini, lakukan penyesuaian naskah proposal, dan unggah berkas revisi PDF yang telah diperbaiki.
                </p>
                @if($proposal->catatan_admin)
                    <div class="p-3 rounded-lg bg-white border border-amber-200 text-xs text-slate-800 leading-5">
                        <strong>Catatan Admin / Reviewer:</strong> {{ $proposal->catatan_admin }}
                    </div>
                @endif

                <!-- Formulir Unggah Berkas Revisi -->
                <form method="POST" action="{{ route('dosen.proposals.upload-revision', $proposal) }}" enctype="multipart/form-data" class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    @csrf
                    <input type="file" name="file_revisi" required accept=".pdf" class="text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200">
                    <button type="submit" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-white bg-amber-700 hover:bg-amber-800 transition-colors leading-4 whitespace-nowrap">
                        Unggah Berkas Revisi (PDF)
                    </button>
                </form>
            </div>
        @endif

        <!-- Alert Khusus Status: DITERIMA -->
        @if($proposal->status === 'diterima')
            <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-2">
                <div class="font-bold flex items-center gap-2 text-sm leading-5">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Selamat! Usulan Proposal Anda Dinyatakan Diterima & Didanai</span>
                </div>
                <p class="leading-5">
                    Usulan ini telah lolos desk evaluasi substansi dan ditetapkan untuk mendapatkan pendanaan DIPA PKTJ Tahun Anggaran {{ $proposal->tahun_anggaran }}. Pengelola P3M akan menghubungi Anda terkait penandatanganan kontrak penugasan penelitian.
                </p>
            </div>
        @endif
    </div>

    <!-- ==================== TAHAPAN PELAKSANAAN MONEV & LAPORAN AKHIR ==================== -->
    @if(in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive']))
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Instrumen Pelaksanaan, Monev & Laporan Akhir</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-0.5">Kelola instrumen pemantauan berkala dan sampaikan laporan akhir pertanggungjawaban kegiatan.</p>
                </div>
                <div>
                    <span class="px-2.5 py-1 rounded bg-blue-50 text-[#0B2A59] border border-blue-200 text-xs font-semibold">
                        Siklus Pelaksanaan Aktif
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Kartu 1: Pemantauan dan Evaluasi (Monev) -->
                <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/60 space-y-4 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#0B2A59] text-white">
                                Tahap Monev
                            </span>
                            @if($proposal->monev)
                                @php
                                    $monevBadges = [
                                        'terkirim' => 'bg-blue-100 text-[#0B2A59]',
                                        'proses_penilaian' => 'bg-amber-100 text-amber-900',
                                        'dinilai' => 'bg-emerald-100 text-emerald-900',
                                    ];
                                @endphp
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $monevBadges[$proposal->monev->status_monev] ?? 'bg-slate-200 text-slate-800' }}">
                                    Monev: {{ $proposal->monev->status_monev }}
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-100 text-amber-900">
                                    Belum Diisi
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-slate-900 leading-6">Instrumen Pemantauan dan Evaluasi (Monev)</h3>
                            <p class="text-xs text-slate-600 leading-5 mt-1">
                                Pelaporan kemajuan mencakup 7 indikator capaian kinerja (pilihan ganda) dan 7 aspek evaluasi pelaksanaan kegiatan (essai) beserta bukti fisik luaran antara.
                            </p>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-200 flex items-center justify-between">
                        @if($proposal->monev)
                            <span class="text-xs text-slate-500">Terkirim: {{ $proposal->monev->created_at->format('d/m/Y') }}</span>
                            <a href="{{ route('dosen.proposals.monev.show', $proposal) }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                                Lihat Rekapitulasi Monev
                            </a>
                        @else
                            <span class="text-xs text-amber-700 font-medium">Batas Waktu: Tengah Periode</span>
                            <a href="{{ route('dosen.proposals.monev.create', $proposal) }}" class="inline-flex items-center justify-center h-10 px-5 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                                Isi Instrumen Monev
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Kartu 2: Laporan Akhir Kegiatan -->
                <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/60 space-y-4 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-700 text-white">
                                Tahap Penutupan
                            </span>
                            @if($proposal->finalReport)
                                @php
                                    $reportBadges = [
                                        'draft' => 'bg-blue-100 text-[#0B2A59]',
                                        'terkirim' => 'bg-blue-100 text-[#0B2A59]',
                                        'proses_review' => 'bg-amber-100 text-amber-900',
                                        'revisi' => 'bg-rose-100 text-rose-900',
                                        'diterima' => 'bg-emerald-100 text-emerald-900',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded text-xs font-bold uppercase {{ $reportBadges[$proposal->finalReport->status_laporan] ?? 'bg-slate-200 text-slate-800' }} leading-4">
                                    Laporan: {{ \App\Models\ProposalFinalReport::statusLabel($proposal->finalReport->status_laporan) }}
                                </span>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-bold uppercase bg-slate-200 text-slate-700 leading-4">
                                    Belum Diserahkan
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-slate-900 leading-6">Laporan Akhir & Realisasi Anggaran 100%</h3>
                            <p class="text-xs text-slate-600 leading-5 mt-1">
                                Penyerahan dokumen naskah laporan akhir kegiatan (PDF), pembukuan serapan anggaran 100%, berkas SPJ, dan pemutakhiran luaran definitif.
                            </p>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-200 flex items-center justify-between gap-2">
                        @if($proposal->finalReport && $proposal->finalReport->status_laporan !== 'draft')
                            <span class="text-xs text-slate-500">Terkirim: {{ $proposal->finalReport->created_at->format('d/m/Y') }}</span>
                            <a href="{{ route('dosen.proposals.final-report.show', $proposal) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors leading-4">
                                Lihat Laporan Akhir
                            </a>
                        @elseif($proposal->finalReport)
                            <span class="text-xs text-[#0B2A59] font-medium">Draf Identitas Tersimpan</span>
                            <a href="{{ route('dosen.final-reports.create', ['proposal' => $proposal, 'sub' => 1]) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors leading-4">
                                Lanjutkan Laporan Akhir
                            </a>
                        @else
                            <span class="text-xs text-slate-500">Akhir Masa Pelaksanaan</span>
                            <a href="{{ route('dosen.proposals.final-report.create', $proposal) }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors leading-4">
                                Unggah Laporan Akhir
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    @endif

    <!-- ==================== INFORMASI UTAMA & ABSTRAK ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Identitas & Deskripsi Usulan</h2>
        </div>

        <div class="space-y-4">
            <div>
                <span class="text-xs font-semibold text-slate-500 leading-4">Judul Kegiatan:</span>
                <h3 class="text-lg font-bold text-slate-900 mt-1 leading-6">{{ $proposal->judul }}</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs pt-2 border-t border-slate-100">
                <div>
                    <span class="text-slate-500 block leading-4">Skema Pendanaan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->skema }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Program Studi Homebase:</span>
                    <strong class="text-[#0B2A59] leading-5">{{ $proposal->prodi->kode_prodi }} - {{ $proposal->prodi->nama_prodi }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Tahun Anggaran & Durasi:</span>
                    <strong class="text-slate-800 leading-5">T.A. {{ $proposal->tahun_anggaran }} ({{ $proposal->lama_kegiatan_tahun ?? 1 }} Tahun)</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Sumber Pendanaan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->sumber_dana }}</strong>
                </div>
            </div>

            <!-- Metadata Fokus, Topik, Lokasi, dan Kata Kunci -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs pt-3 border-t border-slate-100 bg-slate-50/50 p-3.5 rounded-xl">
                <div>
                    <span class="text-slate-500 block leading-4">Bidang Fokus Prioritas:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->bidang_fokus ?? 'Keselamatan & Rekayasa Transportasi' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Topik Spesifik Kegiatan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->topik_kegiatan ?? '-' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Lokasi / Lokus Pelaksanaan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->lokasi_kegiatan ?? 'PKTJ Tegal' }}</strong>
                </div>
                @if($proposal->kata_kunci)
                    <div class="sm:col-span-2 lg:col-span-3 pt-2 border-t border-slate-200/60">
                        <span class="text-slate-500 block leading-4 mb-1">Kata Kunci:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(explode(',', $proposal->kata_kunci) as $kw)
                                <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 font-medium text-[11px] leading-4">{{ trim($kw) }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Rekening Pencairan Dana Hibah & Kemitraan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-3 border-t border-slate-100">
                <div class="p-3.5 rounded-xl border border-slate-200 bg-white space-y-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Rekening Penerima Dana Hibah</span>
                    <div class="text-slate-800 font-semibold leading-5">
                        {{ $proposal->bank_nama ?? 'Bank Penerima' }}: <span class="font-mono">{{ $proposal->bank_rekening ?? '-' }}</span>
                    </div>
                    <div class="text-slate-500 text-[11px]">a.n. {{ $proposal->bank_pemilik ?? $proposal->ketua->name }}</div>
                </div>

                @if($proposal->nama_mitra || $proposal->file_mitra || $proposal->dana_mitra || $proposal->dana_tambahan)
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-white space-y-1">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Kemitraan & Pendanaan Pendamping</span>
                        <div class="text-slate-800 font-semibold leading-5">{{ $proposal->nama_mitra ?? '-' }}</div>
                        <div class="text-slate-500 text-[11px]">{{ $proposal->kontribusi_mitra ?? 'Mitra Kerjasama / Sasaran' }}</div>
                        @if($proposal->dana_mitra)
                            <div class="text-[11px] text-slate-600">Dana Mitra (Luar): <strong class="text-slate-900">Rp {{ number_format($proposal->dana_mitra, 0, ',', '.') }}</strong></div>
                        @endif
                        @if($proposal->dana_tambahan)
                            <div class="text-[11px] text-slate-600">Dana Tambahan: <strong class="text-slate-900">Rp {{ number_format($proposal->dana_tambahan, 0, ',', '.') }}</strong></div>
                        @endif
                        @if($proposal->file_mitra)
                            <div class="pt-1">
                                <a href="{{ asset('storage/' . $proposal->file_mitra) }}" target="_blank" class="text-[11px] font-semibold text-[#0B2A59] hover:underline inline-flex items-center gap-1">
                                    <span>Unduh Surat Kemitraan (PDF)</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            @if($proposal->abstrak)
                <div class="pt-4 border-t border-slate-100 space-y-2">
                    <span class="text-xs font-bold text-slate-700 leading-4">Abstrak / Ringkasan Riset:</span>
                    <p class="text-xs text-slate-600 leading-6 whitespace-pre-line bg-slate-50 p-4 rounded-xl border border-slate-200">
                        {{ $proposal->abstrak }}
                    </p>
                </div>
            @endif

            <!-- Berkas Proposal PDF -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs">
                    <span class="text-slate-500">Berkas Proposal PDF:</span>
                    @if($proposal->file_proposal)
                        <span class="font-semibold text-slate-800 ml-1">Tersedia (Terunggah)</span>
                    @else
                        <span class="text-amber-600 font-semibold ml-1">Belum diunggah</span>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if($proposal->file_proposal)
                        <a href="{{ asset('storage/' . $proposal->file_proposal) }}" target="_blank" class="inline-flex items-center gap-2 h-9 px-3 rounded-lg text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Naskah Proposal PDF</span>
                        </a>
                    @endif

                    @if($proposal->file_revisi)
                        <a href="{{ asset('storage/' . $proposal->file_revisi) }}" target="_blank" class="inline-flex items-center gap-2 h-9 px-3 rounded-lg text-xs font-semibold text-amber-900 bg-amber-100 hover:bg-amber-200 transition-colors leading-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Berkas Revisi PDF</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== SUB MENU 2: SUSUNAN TIM PENGUSUL ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 2</span>
                <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Susunan Tim Pengusul (Anggota)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Rincian anggota dosen internal PKTJ, dosen eksternal, dan taruna/mahasiswa PKTJ.</p>
            </div>
            <span class="text-xs text-slate-500 font-medium leading-4">Total: {{ $proposal->members->count() + 1 }} Orang</span>
        </div>

        @php
            $internalMembers = $proposal->members->where('kategori_anggota', 'internal');
            $externalMembers = $proposal->members->where('kategori_anggota', 'eksternal');
            $tarunaMembers = $proposal->members->where('kategori_anggota', 'taruna');
        @endphp

        <!-- 1) Anggota Dosen Internal PKTJ -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-slate-800 leading-5">1) Anggota Dosen Internal PKTJ</h3>
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                            <th class="py-3 px-3 w-12 text-center">No</th>
                            <th class="py-3 px-3 min-w-[120px]">NIDN</th>
                            <th class="py-3 px-3 min-w-[120px]">NIP/NIK</th>
                            <th class="py-3 px-3 min-w-[200px]">Nama Dosen</th>
                            <th class="py-3 px-3 min-w-[140px]">Jabatan Fungsional</th>
                            <th class="py-3 px-3 min-w-[120px]">Prodi Homebase</th>
                            <th class="py-3 px-3 min-w-[120px]">Peran</th>
                            <th class="py-3 px-3 min-w-[130px]">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <!-- Baris 1: Ketua Pengusul -->
                        <tr class="bg-blue-50/40">
                            <td class="py-3 px-3 font-bold text-center text-[#0B2A59]">1</td>
                            <td class="py-3 px-3 font-medium text-slate-900">{{ $proposal->ketua?->nidn_nip ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-700">{{ $proposal->ketua?->nidn_nip ?? '-' }}</td>
                            <td class="py-3 px-3">
                                <div class="font-bold text-slate-900 leading-4">{{ $proposal->ketua?->name }}</div>
                                <span class="text-[10px] text-slate-400">Pengusul Utama</span>
                            </td>
                            <td class="py-3 px-3 text-slate-700">{{ $proposal->ketua?->keahlian ? 'Dosen Tetap' : 'Tenaga Pendidik' }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded font-bold text-[11px] bg-slate-100 text-slate-800">
                                    {{ $proposal->prodi?->kode_prodi ?? $proposal->ketua?->prodi?->kode_prodi ?? 'PKTJ' }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded font-bold text-[11px] bg-blue-100 text-[#0B2A59]">Ketua Pengusul</span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded font-medium text-[11px] bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Dosen Internal PKTJ
                                </span>
                            </td>
                        </tr>

                        <!-- Baris Anggota Dosen Internal Tambahan -->
                        @foreach($internalMembers as $idx => $m)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-3 text-center font-semibold text-slate-600">{{ $loop->iteration + 1 }}</td>
                                <td class="py-3 px-3 font-medium text-slate-900">{{ $m->nidn_nim ?? '-' }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ $m->nip_nik ?? $m->nidn_nim ?? '-' }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $m->nama }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ $m->jabatan_fungsional ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded font-bold text-[11px] bg-slate-100 text-slate-800">
                                        {{ $m->prodi ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded font-semibold text-[11px] bg-slate-100 text-slate-800">Anggota</span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded font-medium text-[11px] bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ $m->status_anggota ?? 'Dosen Internal PKTJ' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2) Anggota Dosen Eksternal -->
        <div class="space-y-3 pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-800 leading-5">2) Anggota Dosen Eksternal</h3>
            @if($externalMembers->count() > 0)
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                                <th class="py-3 px-3 w-12 text-center">No</th>
                                <th class="py-3 px-3 min-w-[130px]">NIP/NIK</th>
                                <th class="py-3 px-3 min-w-[200px]">Nama Dosen Luar</th>
                                <th class="py-3 px-3 min-w-[180px]">Asal Instansi/Institusi</th>
                                <th class="py-3 px-3 min-w-[160px]">Fakultas/Prodi</th>
                                <th class="py-3 px-3 min-w-[100px]">Negara</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($externalMembers as $m)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-3 px-3 text-center font-semibold text-slate-600">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-900">{{ $m->nip_nik ?? $m->nidn_nim ?? '-' }}</td>
                                    <td class="py-3 px-3 font-semibold text-slate-900">{{ $m->nama }}</td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->asal_instansi ?? '-' }}</td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->fakultas_prodi ?? '-' }}</td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->negara ?? 'Indonesia' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-400">
                    Tidak ada anggota dosen eksternal yang didaftarkan pada usulan ini.
                </div>
            @endif
        </div>

        <!-- 3) Anggota Taruna / Mahasiswa -->
        <div class="space-y-3 pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-800 leading-5">3) Anggota Taruna / Mahasiswa PKTJ</h3>
            @if($tarunaMembers->count() > 0)
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                                <th class="py-3 px-3 w-12 text-center">No</th>
                                <th class="py-3 px-3 min-w-[130px]">Notar</th>
                                <th class="py-3 px-3 min-w-[200px]">Nama Taruna / Mahasiswa</th>
                                <th class="py-3 px-3 min-w-[160px]">Prodi (D4 RSTJ / D4 TRO / D3 TO)</th>
                                <th class="py-3 px-3 min-w-[130px]">Angkatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($tarunaMembers as $m)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-3 px-3 text-center font-semibold text-slate-600">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-900">{{ $m->nidn_nim ?? '-' }}</td>
                                    <td class="py-3 px-3 font-semibold text-slate-900">{{ $m->nama }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded font-bold text-[11px] bg-slate-100 text-slate-800">
                                            {{ $m->prodi ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->angkatan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-400">
                    Tidak ada anggota taruna/mahasiswa yang didaftarkan pada usulan ini.
                </div>
            @endif
        </div>
    </div>

<!-- ==================== SUB MENU 3: ATRIBUT USULAN (BERKAS PROPOSAL) ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 3</span>
                <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Atribut Usulan (Berkas Proposal)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Berkas naskah proposal yang diunggah untuk ditinjau oleh reviewer dan pengelola P3M.</p>
            </div>
            @if($proposal->file_proposal)
                <span class="px-3 py-1 rounded text-xs font-bold uppercase bg-emerald-100 text-emerald-900 border border-emerald-200">
                    Berkas Terunggah
                </span>
            @else
                <span class="px-3 py-1 rounded text-xs font-bold uppercase bg-amber-100 text-amber-900 border border-amber-200">
                    Belum Diunggah
                </span>
            @endif
        </div>

        <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xs flex-shrink-0 shadow-xs">
                    PDF
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-slate-900 leading-5">
                            {{ $proposal->nama_berkas_proposal ?? ($proposal->file_proposal ? basename($proposal->file_proposal) : 'Naskah Proposal Belum Diunggah') }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5 leading-4">
                        @if($proposal->file_proposal)
                            Dokumen naskah proposal utama berformat .PDF tersimpan pada server P3M PKTJ.
                        @else
                            Pengusul belum mengunggah naskah proposal ke sistem.
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                @if($proposal->file_proposal)
                    <a href="{{ asset('storage/' . $proposal->file_proposal) }}" 
                       target="_blank" 
                       class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Naskah Proposal (PDF)</span>
                    </a>
                @endif
                @if($proposal->file_revisi)
                    <a href="{{ asset('storage/' . $proposal->file_revisi) }}" 
                       target="_blank" 
                       class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-amber-900 bg-amber-100 hover:bg-amber-200 transition-colors leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Berkas Revisi (PDF)</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

<!-- ==================== SUB MENU 4: LUARAN & TARGET KEGIATAN ==================== -->
    @if(!empty($proposal->luaran_target))
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 4</span>
                    <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Luaran & Target yang Direncanakan</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-0.5">Daftar luaran wajib skema dan luaran tambahan yang ditargetkan dalam pelaksanaan kegiatan.</p>
                </div>
                <span class="text-xs text-slate-500 font-medium leading-4">Total: {{ count($proposal->luaran_target) }} Butir Luaran</span>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                            <th class="py-3 px-3 w-12 text-center">a. No</th>
                            <th class="py-3 px-3 min-w-[180px] w-60">b. Jenis Luaran</th>
                            <th class="py-3 px-3 min-w-[280px]">Deskripsi / Target Kualifikasi Spesifik</th>
                            <th class="py-3 px-3 min-w-[130px] w-36">Status Luaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($proposal->luaran_target as $lIdx => $lItem)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-3 text-center font-bold text-slate-600">{{ $lIdx + 1 }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $lItem['jenis'] ?? '-' }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ $lItem['keterangan'] ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    @if(($lItem['kategori_status'] ?? '') === 'wajib')
                                        <span class="px-2 py-0.5 rounded font-bold text-[10px] uppercase bg-blue-100 text-[#0B2A59] border border-blue-200 inline-block">
                                            Wajib Skema
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded font-semibold text-[10px] uppercase bg-slate-100 text-slate-700 inline-block">
                                            Tambahan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

<!-- ==================== SUB MENU 5: RINCIAN RENCANA ANGGARAN BIAYA (RAB) ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Sub Menu 5: Rencana Anggaran (RAB)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Rincian alokasi anggaran penelitian berdasarkan jenis pembelanjaan dan urutan tahun kegiatan.</p>
            </div>
            <div class="text-sm font-extrabold text-[#0B2A59] leading-5">
                Total Usulan Biaya: Rp {{ number_format($proposal->total_anggaran, 0, ',', '.') }}
            </div>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4 w-40">Jenis Pembelanjaan</th>
                        <th class="py-3 px-3 w-24 text-center">Tahun Ke-</th>
                        <th class="py-3 px-4 min-w-[200px]">Nama Item & Penggunaan</th>
                        <th class="py-3 px-4 min-w-[160px]">Detail Item</th>
                        <th class="py-3 px-4 w-36 text-right">Biaya Satuan</th>
                        <th class="py-3 px-4 w-36 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($proposal->budgets as $budget)
                        @php
                            $badgeClass = match ($budget->kategori_belanja) {
                                'honorarium' => 'bg-amber-100 text-amber-900 border-amber-200',
                                'bahan_habis_pakai' => 'bg-emerald-100 text-emerald-900 border-emerald-200',
                                'perjalanan_lapangan' => 'bg-sky-100 text-sky-900 border-sky-200',
                                'sewa_alat' => 'bg-purple-100 text-purple-900 border-purple-200',
                                default => 'bg-slate-100 text-slate-800 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 align-top">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border inline-block {{ $badgeClass }}">
                                    {{ $budget->kategori_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center align-top">
                                <span class="px-2 py-0.5 rounded font-bold text-xs bg-slate-100 text-slate-800">
                                    Th. {{ $budget->tahun_ke ?? 1 }}
                                </span>
                            </td>
                            <td class="py-3 px-4 align-top">
                                <div class="font-bold text-slate-900 leading-4">{{ $budget->uraian }}</div>
                                @if(!empty($budget->penggunaan))
                                    <div class="text-[11px] text-slate-500 mt-1 leading-4 flex items-center gap-1.5">
                                        <span class="font-medium text-slate-600">Penggunaan:</span>
                                        <span>{{ $budget->penggunaan }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 align-top text-slate-700">
                                <div class="font-medium">{{ $budget->detail_item ?? $budget->satuan ?? '-' }}</div>
                                @if($budget->volume > 0)
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        Volume: {{ rtrim(rtrim(number_format($budget->volume, 2), '0'), '.') }} {{ $budget->satuan ?? '' }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right align-top text-slate-700 font-medium whitespace-nowrap">
                                Rp {{ number_format($budget->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right align-top font-bold text-[#0B2A59] whitespace-nowrap">
                                Rp {{ number_format($budget->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada rincian anggaran biaya yang diinputkan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 border-t-2 border-slate-300 font-bold text-slate-900">
                        <td colspan="5" class="py-3 px-4 text-right">TOTAL KESELURUHAN ANGGARAN USULAN (RAB):</td>
                        <td class="py-3 px-4 text-right text-sm text-[#0B2A59] whitespace-nowrap">
                            Rp {{ number_format($proposal->total_anggaran, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Rekapitulasi per 4 Kategori Belanja Acuan Dokumen -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
            <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/50">
                <span class="text-[11px] font-bold text-amber-900 block leading-4">1. Honorarium</span>
                <div class="text-sm font-bold text-amber-950 mt-1">
                    Rp {{ number_format($proposal->budgets->where('kategori_belanja', 'honorarium')->sum('total_harga'), 0, ',', '.') }}
                </div>
            </div>
            <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50">
                <span class="text-[11px] font-bold text-emerald-900 block leading-4">2. Bahan Habis Pakai</span>
                <div class="text-sm font-bold text-emerald-950 mt-1">
                    Rp {{ number_format($proposal->budgets->where('kategori_belanja', 'bahan_habis_pakai')->sum('total_harga'), 0, ',', '.') }}
                </div>
            </div>
            <div class="p-4 rounded-xl border border-sky-200 bg-sky-50/50">
                <span class="text-[11px] font-bold text-sky-900 block leading-4">3. Biaya Perjalanan</span>
                <div class="text-sm font-bold text-sky-950 mt-1">
                    Rp {{ number_format($proposal->budgets->where('kategori_belanja', 'perjalanan_lapangan')->sum('total_harga'), 0, ',', '.') }}
                </div>
            </div>
            <div class="p-4 rounded-xl border border-purple-200 bg-purple-50/50">
                <span class="text-[11px] font-bold text-purple-900 block leading-4">4. Biaya Sewa</span>
                <div class="text-sm font-bold text-purple-950 mt-1">
                    Rp {{ number_format($proposal->budgets->where('kategori_belanja', 'sewa_alat')->sum('total_harga'), 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== SUB MENU 6: JADWAL PELAKSANAAN KEGIATAN ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 6</span>
                <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Jadwal Pelaksanaan Kegiatan</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Matriks tahapan dan jadwal pelaksanaan usulan penelitian atau pengabdian masyarakat.</p>
            </div>
            <span class="text-xs text-slate-500 font-medium leading-4">Total: {{ !empty($proposal->jadwal_kegiatan) ? count($proposal->jadwal_kegiatan) : 0 }} Agenda</span>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4 min-w-[220px]">Nama Kegiatan</th>
                        <th class="py-3 px-4 w-32 text-center">Urutan Tahun</th>
                        <th class="py-3 px-4 w-36 text-center">Tanggal Mulai</th>
                        <th class="py-3 px-4 w-36 text-center">Tanggal Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @if(!empty($proposal->jadwal_kegiatan) && count($proposal->jadwal_kegiatan) > 0)
                        @foreach($proposal->jadwal_kegiatan as $jIdx => $jItem)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4 text-center font-bold text-slate-600 leading-4">{{ $jIdx + 1 }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-900 leading-4">{{ $jItem['nama_kegiatan'] ?? '-' }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-50 text-blue-800 border border-blue-200 leading-3">
                                        Tahun ke-{{ $jItem['tahun'] ?? 1 }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center text-slate-600 leading-4">{{ !empty($jItem['tanggal_mulai']) ? date('d/m/Y', strtotime($jItem['tanggal_mulai'])) : '-' }}</td>
                                <td class="py-3 px-4 text-center text-slate-600 leading-4">{{ !empty($jItem['tanggal_selesai']) ? date('d/m/Y', strtotime($jItem['tanggal_selesai'])) : '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <p class="text-xs font-semibold text-slate-600 leading-4">Belum ada agenda jadwal kegiatan yang tersimpan.</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== SUB MENU 7: KELENGKAPAN LAIN ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 7</span>
                <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Kelengkapan Lain (Mitra & Dokumen Pendukung)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Informasi mitra kerjasama, bentuk kontribusi, dana mitra (dari luar), dana tambahan, dan surat kesediaan mitra.</p>
            </div>
            <div>
                @if($proposal->mitra_wajib)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        Skema Wajib Mitra
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-300">
                        Skema Bebas Mitra (Mandiri)
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-1">
            <!-- Kolom Kiri: Detail Mitra Kerjasama -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Identitas Mitra Kerjasama</span>
                <div>
                    <span class="text-slate-500 block leading-4">Nama Mitra Kerjasama:</span>
                    <strong class="text-slate-900 text-sm leading-5">{{ $proposal->nama_mitra ?? '-' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Bentuk Kontribusi Partisipasi:</span>
                    <span class="text-slate-700 leading-5">{{ $proposal->kontribusi_mitra ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Integrasi Kerjasama MoU P3M:</span>
                    @if($proposal->collaboration)
                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#0B2A59] mt-0.5">
                            <svg class="w-3.5 h-3.5 text-[#0B2A59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $proposal->collaboration->nama_mitra }} ({{ $proposal->collaboration->nomor_mou_pks ?? 'Tahun ' . $proposal->collaboration->tahun }})</span>
                        </span>
                    @else
                        <span class="text-slate-600">Kemitraan Mandiri / Tidak Terhubung MoU P3M Terdaftar</span>
                    @endif
                </div>
            </div>

            <!-- Kolom Kanan: Rincian Dana Luar & Dokumen Pendukung -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3 flex flex-col justify-between">
                <div class="space-y-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Pendanaan Luar & Dokumen Pendukung</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-3 bg-white rounded-lg border border-slate-200">
                            <span class="text-slate-500 block text-[11px] leading-4">Dana Mitra (Dari Luar):</span>
                            <strong class="text-[#0B2A59] text-sm leading-5 font-bold">
                                Rp {{ number_format($proposal->dana_mitra ?? 0, 0, ',', '.') }}
                            </strong>
                        </div>
                        <div class="p-3 bg-white rounded-lg border border-slate-200">
                            <span class="text-slate-500 block text-[11px] leading-4">Dana Tambahan (Pendamping):</span>
                            <strong class="text-slate-800 text-sm leading-5 font-bold">
                                Rp {{ number_format($proposal->dana_tambahan ?? 0, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200/80">
                    <span class="text-slate-500 block text-[11px] leading-4 mb-2">Dokumen Pendukung / Surat Kesediaan Mitra:</span>
                    @if($proposal->file_mitra)
                        <a href="{{ asset('storage/' . $proposal->file_mitra) }}" target="_blank" class="inline-flex items-center gap-2 h-9 px-4 rounded-lg text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh Surat Kesediaan Mitra (PDF)</span>
                        </a>
                    @else
                        <span class="text-slate-400 italic">Tidak ada dokumen pendukung kemitraan yang diunggah.</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== SUB MENU 8: KONFIRMASI & STATUS PENGUSULAN ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 8</span>
                <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Konfirmasi &amp; Status Pengusulan</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Pernyataan persetujuan klausul integritas pengusulan dan status terkini berkas usulan kegiatan ilmiah.</p>
            </div>
            <div>
                @if($proposal->persetujuan_konfirmasi)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Telah Disetujui Pengusul</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        <svg class="w-3.5 h-3.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Belum Dikonfirmasi (Draf)</span>
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-1">
            <!-- Klausul Integritas Persetujuan -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Klausul Persetujuan Ketentuan</span>
                <p class="text-slate-700 leading-5">
                    "Pengusul menyetujui seluruh ketentuan pengusulan yang berlaku di lingkungan P3M Politeknik Keselamatan Transportasi Jalan, menyatakan kebenaran data personalia dan anggaran yang diajukan, serta bersedia mematuhi kode etik akademik."
                </p>
                <div class="text-[11px] text-slate-500 pt-1">
                    Dikonfirmasi oleh: <strong class="text-slate-800">{{ $proposal->ketua->name }}</strong> (Dosen Pengusul)
                </div>
            </div>

            <!-- Ringkasan Status Alur Pengusulan -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3 flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Tahapan Status Alur Usulan</span>
                    <div class="mt-2 flex items-center gap-2">
                        @php
                            $badgeStatus = match($proposal->status) {
                                'draft' => ['label' => 'Draf Usulan (Belum Diajukan)', 'class' => 'bg-slate-100 text-slate-800 border-slate-300'],
                                'diajukan' => ['label' => 'Terkirim ke P3M PKTJ (Menunggu Verifikasi)', 'class' => 'bg-blue-100 text-blue-900 border-blue-300'],
                                'proses_review' => ['label' => 'Dalam Proses Review Tim Penilai', 'class' => 'bg-purple-100 text-purple-900 border-purple-300'],
                                'revisi' => ['label' => 'Perlu Perbaikan / Revisi Usulan', 'class' => 'bg-amber-100 text-amber-900 border-amber-300'],
                                'diterima' => ['label' => 'Usulan Diterima / Didanai', 'class' => 'bg-emerald-100 text-emerald-900 border-emerald-300'],
                                'ditolak' => ['label' => 'Usulan Tidak Lolos Seleksi', 'class' => 'bg-rose-100 text-rose-900 border-rose-300'],
                                default => ['label' => ucfirst($proposal->status), 'class' => 'bg-slate-100 text-slate-800 border-slate-300'],
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-lg font-bold text-xs border {{ $badgeStatus['class'] }}">
                            {{ $badgeStatus['label'] }}
                        </span>
                    </div>
                </div>

                <div class="text-[11px] text-slate-500 pt-2 border-t border-slate-200">
                    Terakhir diperbarui: <span class="font-semibold text-slate-700">{{ $proposal->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== CATATAN EVALUASI & REVIEW ==================== -->
    @if($proposal->reviews->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Hasil Penilaian & Catatan Reviewer</h2>
                <p class="text-xs text-slate-500 leading-4 mt-0.5">Ulasan evaluasi desk proposal oleh penilai yang ditugaskan oleh Admin P3M PKTJ.</p>
            </div>

            <div class="space-y-4">
                @foreach($proposal->reviews as $rev)
                    <div class="p-5 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-800">Reviewer: {{ $rev->reviewer->name }}</span>
                                <span class="text-[11px] text-slate-500">({{ $rev->reviewer->prodi?->kode_prodi ?? 'Reviewer PKTJ' }})</span>
                            </div>
                            <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $rev->status_review === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $rev->status_review }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-2 border-t border-slate-200">
                            <div>
                                <span class="text-slate-500">Skor Akhir Evaluasi:</span>
                                <strong class="text-slate-900 ml-1 text-sm font-bold">{{ $rev->total_skor ? number_format($rev->total_skor, 1) : 'Belum Dinilai' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500">Rekomendasi Reviewer:</span>
                                <strong class="text-[#0B2A59] ml-1 font-semibold capitalize">{{ $rev->rekomendasi ?? 'Dalam proses telaah' }}</strong>
                            </div>
                        </div>

                        @if($rev->catatan)
                            <div class="text-xs text-slate-700 leading-5 pt-2 border-t border-slate-200">
                                <strong class="block text-slate-800 mb-1">Catatan & Masukan Reviewer:</strong>
                                <p class="bg-white p-3 rounded-lg border border-slate-200 whitespace-pre-line">{{ $rev->catatan }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
