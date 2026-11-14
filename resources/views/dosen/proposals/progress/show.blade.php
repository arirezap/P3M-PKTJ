@extends('layouts.dashboard')

@section('title', 'Progres Usulan: ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Peneliti</a>
                <span>/</span>
                <a href="{{ route('dosen.proposals.progress') }}" class="hover:text-[#0B2A59] hover:underline">Review Proposal</a>
                <span>/</span>
                <span class="text-slate-500">Progres Proposal</span>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $proposal->kode_usulan }}</span>
            </div>
            <div class="flex items-center gap-3 mt-1 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">{{ $proposal->kode_usulan }}</h1>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $proposal->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59] border border-blue-200' : 'bg-yellow-50 text-yellow-800 border border-yellow-200' }} leading-4">
                    {{ $proposal->jenis }}
                </span>
                <span class="text-xs text-slate-500 leading-4">T.A. {{ $proposal->tahun_anggaran }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1 leading-4 max-w-3xl">{{ $proposal->judul }}</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.proposals.progress') }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Kembali ke Daftar Progres
            </a>
            <a href="{{ route('dosen.proposals.show', $proposal) }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                Detail Lengkap Usulan
            </a>
        </div>
    </div>

    <!-- ==================== KARTU PERAN GANDA (JIKA DOSEN MEMILIKI ROLE REVIEWER) ==================== -->
    @if($isReviewer)
        <div class="p-5 rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 shadow-2xs space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-900 font-bold flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-900 leading-4">Akses Peran Ganda: Dosen Pengusul & Reviewer PKTJ</div>
                        <div class="text-[11px] text-slate-600 leading-4 mt-0.5">
                            Saat ini Anda sedang memantau usulan milik Anda sendiri. Anda memiliki <strong class="text-amber-900">{{ $pendingReviewCount }} penugasan telaah</strong> dari admin di portal reviewer.
                        </div>
                    </div>
                </div>

                <a href="{{ route('role.switch', 'reviewer') }}" class="inline-flex items-center justify-center gap-2 h-9 px-3 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-2xs leading-4 flex-shrink-0">
                    <span>Beralih ke Portal Reviewer</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    @endif

    <!-- ==================== ALUR PELACAK 5 TAHAPAN PROGRES PROPOSAL ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pelacak Progres Usulan</span>
                <h2 class="text-lg font-bold text-[#0B2A59] leading-6">Tahapan Seleksi Proposal (1 s.d 5)</h2>
            </div>
            <div>
                @php
                    $statusLabels = [
                        'draft' => 'Draf Usulan (Belum Terkirim)',
                        'diajukan' => 'Usulan Terkirim ke P3M',
                        'verifikasi_administrasi' => 'Lolos Seleksi Berkas Administrasi',
                        'sedang_direview' => 'Sedang Dinilai Reviewer',
                        'revisi' => 'Perbaikan / Revisi Diperlukan',
                        'diterima' => 'Usulan Diterima & Didanai',
                        'pelaksanaan' => 'Dalam Pelaksanaan Kegiatan',
                        'laporan_akhir' => 'Laporan Akhir Diserahkan',
                        'archive' => 'Kegiatan Selesai & Diarsipkan',
                        'ditolak' => 'Belum Lolos Pendanaan',
                    ];
                @endphp
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold border {{ $proposal->status === 'diterima' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($proposal->status === 'revisi' ? 'bg-amber-50 text-amber-800 border-amber-300 animate-pulse' : 'bg-blue-50 text-[#0B2A59] border-blue-200') }}">
                    <span class="w-2 h-2 rounded-full {{ $proposal->status === 'diterima' ? 'bg-emerald-600' : ($proposal->status === 'revisi' ? 'bg-amber-600' : 'bg-[#0B2A59]') }}"></span>
                    <span>Status: {{ $statusLabels[$proposal->status] ?? ucfirst($proposal->status) }}</span>
                </span>
            </div>
        </div>

        @php
            $stages = [
                1 => [
                    'title' => '1. Terkirim',
                    'desc' => 'Usulan masuk ke sistem P3M PKTJ dan pemeriksaan kelengkapan berkas administrasi.',
                ],
                2 => [
                    'title' => '2. Proses Review',
                    'desc' => 'Penilaian substansi ilmiah oleh tim penilai / reviewer berbobot.',
                ],
                3 => [
                    'title' => '3. Revisi',
                    'desc' => 'Perbaikan usulan berdasarkan catatan tim penilai (bila disyaratkan).',
                ],
                4 => [
                    'title' => '4. Diterima / Ditolak',
                    'desc' => 'Penetapan keputusan hasil telaah seleksi pendanaan institusi.',
                ],
                5 => [
                    'title' => '5. Selesai',
                    'desc' => 'Pelaksanaan kontrak kegiatan, penyerahan laporan, dan pengarsipan.',
                ],
            ];
        @endphp

        <!-- Visual Stepper Cards (5 Tahap) -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            @foreach($stages as $num => $st)
                @php
                    $isDone = ($num < $currentStage) || ($num === 4 && in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])) || ($num === 5 && in_array($proposal->status, ['pelaksanaan', 'laporan_akhir', 'archive']));
                    $isCurrent = ($num === $currentStage);
                @endphp
                <div class="p-4 rounded-xl border flex md:flex-col items-center md:items-start gap-3 transition-colors {{ $isCurrent ? 'border-[#0B2A59] bg-blue-50/50 ring-2 ring-[#0B2A59]/20' : ($isDone ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50 opacity-60') }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $isCurrent ? 'bg-[#0B2A59] text-white shadow-2xs' : ($isDone ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700') }}">
                        @if($isDone)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $num }}
                        @endif
                    </div>
                    <div>
                        <div class="text-xs font-bold leading-4 {{ $isCurrent ? 'text-[#0B2A59]' : ($isDone ? 'text-emerald-900' : 'text-slate-700') }}">
                            {{ $st['title'] }}
                        </div>
                        <div class="text-[10px] text-slate-500 leading-3 mt-1">{{ $st['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- ==================== DETAIL PER STATUS / TAHAP ==================== -->

        <!-- Alert & Form Tahap 3: REVISI -->
        @if($proposal->status === 'revisi')
            <div class="p-6 rounded-2xl bg-amber-50 border border-amber-300 space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-500 text-slate-900 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-amber-950 leading-5">Usulan Memerlukan Perbaikan / Revisi Naskah</h3>
                        <p class="text-xs text-amber-800 leading-5">
                            Tim penilai telah memberikan catatan evaluasi terhadap proposal Anda. Silakan pelajari catatan di bawah ini, lakukan perbaikan pada berkas proposal, dan unggah kembali naskah perbaikan (format PDF) untuk dinilai kembali pada Tahap 2 (Proses Review).
                        </p>
                    </div>
                </div>

                <!-- Catatan Evaluasi Reviewer / Admin -->
                @if($proposal->catatan_admin || ($latestReview && $latestReview->catatan_reviewer))
                    <div class="p-4 rounded-xl bg-white border border-amber-200 text-xs text-slate-800 space-y-2">
                        <span class="font-bold text-amber-950 block">Catatan Tim Penilai / Reviewer:</span>
                        <div class="text-slate-700 whitespace-pre-line leading-5">
                            {{ $latestReview->catatan_reviewer ?? $proposal->catatan_admin }}
                        </div>

                        @if($latestReview && $latestReview->file_catatan_revisi)
                            <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                                <span class="text-slate-500 text-[11px]">Berkas Catatan Koreksi dari Reviewer:</span>
                                <a href="{{ asset('storage/' . $latestReview->file_catatan_revisi) }}" target="_blank" class="text-blue-700 hover:underline font-semibold text-[11px] inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Unduh Berkas Catatan Reviewer</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Formulir Pengunggahan Naskah Revisi Langsung -->
                <form method="POST" action="{{ route('dosen.proposals.progress.upload-revision', $proposal) }}" enctype="multipart/form-data" class="space-y-4 pt-2">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1 leading-4">
                            Pilih Berkas Naskah Proposal Perbaikan (PDF) <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 mb-2 leading-3">Format naskah wajib PDF dengan ukuran berkas maksimal 10 MB.</p>
                        <input type="file" name="file_revisi" required accept=".pdf" class="w-full text-xs text-slate-600 border border-slate-300 rounded-xl p-2.5 bg-white file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200 cursor-pointer">
                    </div>

                    <div>
                        <label for="catatan_pengusul" class="block text-xs font-bold text-slate-800 mb-1 leading-4">
                            Catatan Penjelasan Perbaikan Pengusul (Opsional)
                        </label>
                        <textarea id="catatan_pengusul" name="catatan_pengusul" rows="3" placeholder="Tuliskan ringkasan poin-poin yang telah Anda perbaiki sesuai masukan tim penilai..." class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] bg-white"></textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-bold text-white bg-amber-700 hover:bg-amber-800 transition-colors shadow-2xs leading-4 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Kirim Berkas Perbaikan Proposal</span>
                        </button>
                        <a href="{{ route('dosen.proposals.edit', $proposal) }}" class="inline-flex items-center justify-center h-11 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                            Ubah Rincian Anggaran / Data Formulir
                        </a>
                    </div>
                </form>
            </div>
        @endif

        <!-- Informasi Tahap 4: DITERIMA / DITOLAK -->
        @if($proposal->status === 'diterima')
            <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-300 space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-emerald-950 leading-5">Selamat! Usulan Anda Ditetapkan Diterima dan Didanai</h3>
                        <p class="text-xs text-emerald-800 leading-5">
                            Proposal kegiatan ilmiah ini telah lulus seleksi penilaian reviewer dan disetujui untuk didanai melalui anggaran DIPA P3M PKTJ Tahun Anggaran {{ $proposal->tahun_anggaran }}.
                        </p>
                    </div>
                </div>
            </div>
        @elseif($proposal->status === 'ditolak')
            <div class="p-6 rounded-2xl bg-slate-100 border border-slate-300 space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-500 text-white flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-slate-900 leading-5">Usulan Belum Berhasil Lolos Pendanaan</h3>
                        <p class="text-xs text-slate-600 leading-5">
                            Berdasarkan hasil penilaian rubrik terbobot oleh tim penilai, usulan ini belum dapat didanai pada periode anggaran berjalan. Terima kasih atas partisipasi aktif Anda dalam memajukan riset transportasi jalan.
                        </p>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <!-- ==================== RINGKASAN DATA IDENTITAS & BERKAS USULAN ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-4">Ringkasan Data Usulan Kegiatan</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-slate-500 block leading-4">Skema Pendanaan:</span>
                <strong class="text-slate-900 leading-5">{{ $proposal->skema }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block leading-4">Program Studi Homebase:</span>
                <strong class="text-slate-900 leading-5">{{ $proposal->prodi->kode_prodi }} - {{ $proposal->prodi->nama_prodi }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block leading-4">Total Anggaran (RAB):</span>
                <strong class="text-emerald-700 leading-5 text-sm font-bold">Rp {{ number_format($proposal->total_anggaran, 0, ',', '.') }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block leading-4">Rekening Penyaluran:</span>
                <strong class="text-slate-900 leading-5">{{ $proposal->bank_nama ?? '-' }} ({{ $proposal->bank_rekening ?? '-' }})</strong>
            </div>
        </div>

        <!-- Berkas Usulan (Awal & Revisi) -->
        <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Naskah Proposal Awal</span>
                @if($proposal->file_proposal)
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-800 truncate max-w-[200px]">{{ $proposal->nama_berkas_proposal ?? 'Naskah Proposal.pdf' }}</span>
                        <a href="{{ asset('storage/' . $proposal->file_proposal) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:underline">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Naskah</span>
                        </a>
                    </div>
                @else
                    <span class="text-xs text-slate-400 italic">Belum ada berkas terunggah.</span>
                @endif
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Naskah Proposal Perbaikan (Revisi)</span>
                @if($proposal->file_revisi)
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-emerald-800 truncate max-w-[200px]">Naskah_Revisi_Terkirim.pdf</span>
                        <a href="{{ asset('storage/' . $proposal->file_revisi) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:underline">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Naskah Revisi</span>
                        </a>
                    </div>
                @else
                    <span class="text-xs text-slate-400 italic">Belum ada berkas revisi yang diunggah.</span>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection

