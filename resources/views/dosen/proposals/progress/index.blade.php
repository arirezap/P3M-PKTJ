@extends('layouts.dashboard')

@section('title', 'Review Proposal: Progres Proposal')
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Peneliti</a>
                <span>/</span>
                <span class="text-slate-500">Review Proposal</span>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Progres Proposal</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0B2A59] mt-1 leading-8">Progres Proposal Usulan</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">Pemantauan 5 tahapan seleksi usulan kegiatan ilmiah secara transparan dari pengajuan hingga penetapan akhir.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.proposals.create') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-2xs leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Buat Usulan Baru</span>
            </a>
            <a href="{{ route('dosen.dashboard') }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Dasbor Peneliti
            </a>
        </div>
    </div>

    <!-- ==================== KARTU PERAN GANDA (HANYA MUNCUL JIKA USER MEMILIKI ROLE REVIEWER) ==================== -->
    @if($isReviewer)
        <div class="p-6 rounded-2xl bg-gradient-to-r from-amber-50 via-amber-50/60 to-orange-50 border border-amber-200 shadow-xs space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-500 text-slate-900 font-bold flex items-center justify-center flex-shrink-0 shadow-2xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-200 text-amber-900">Akses Peran Ganda Aktif</span>
                            <span class="text-xs font-bold text-slate-900">Dosen Pengusul & Reviewer Penilai PKTJ</span>
                        </div>
                        <p class="text-xs text-slate-700 leading-5">
                            Sebagai Dosen PKTJ, Anda terdaftar sebagai pengusul proposal dan sekaligus memiliki hak akses sebagai Reviewer Proposal P3M. Anda dapat memantau usulan Anda sendiri di portal ini, dan menelaah usulan dosen lain di Portal Reviewer.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 flex-shrink-0">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-semibold text-slate-600">Penugasan Review</div>
                        <div class="text-sm font-bold text-amber-900">{{ $pendingReviewCount }} Menunggu Telaah</div>
                    </div>
                    <a href="{{ route('role.switch', 'reviewer') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-all shadow-xs leading-4">
                        <span>Beralih ke Portal Reviewer</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- ==================== RINGKASAN 5 TAHAPAN PROGRES PROPOSAL ==================== -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        
        <!-- Tahap 1: Terkirim -->
        <a href="{{ route('dosen.proposals.progress', ['tab' => 'terkirim']) }}" class="p-4 rounded-xl border transition-all {{ $tab === 'terkirim' ? 'border-[#0B2A59] bg-blue-50/50 ring-2 ring-[#0B2A59]/20' : 'border-slate-200 bg-white hover:border-slate-300' }} shadow-2xs space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">1. Terkirim</span>
                <span class="w-5 h-5 rounded-full bg-blue-100 text-[#0B2A59] font-bold text-[10px] flex items-center justify-center">1</span>
            </div>
            <div class="text-2xl font-extrabold text-[#0B2A59] leading-7">{{ $tabCounts['terkirim'] }}</div>
            <div class="text-[11px] text-slate-500 leading-4">Masuk P3M & Berkas</div>
        </a>

        <!-- Tahap 2: Proses Review -->
        <a href="{{ route('dosen.proposals.progress', ['tab' => 'proses_review']) }}" class="p-4 rounded-xl border transition-all {{ $tab === 'proses_review' ? 'border-[#0B2A59] bg-blue-50/50 ring-2 ring-[#0B2A59]/20' : 'border-slate-200 bg-white hover:border-slate-300' }} shadow-2xs space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">2. Proses Review</span>
                <span class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-800 font-bold text-[10px] flex items-center justify-center">2</span>
            </div>
            <div class="text-2xl font-extrabold text-indigo-700 leading-7">{{ $tabCounts['proses_review'] }}</div>
            <div class="text-[11px] text-slate-500 leading-4">Penilaian Reviewer</div>
        </a>

        <!-- Tahap 3: Revisi -->
        <a href="{{ route('dosen.proposals.progress', ['tab' => 'revisi']) }}" class="p-4 rounded-xl border transition-all {{ $tab === 'revisi' ? 'border-amber-500 bg-amber-50/50 ring-2 ring-amber-500/20' : 'border-slate-200 bg-white hover:border-slate-300' }} shadow-2xs space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">3. Revisi</span>
                <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px] flex items-center justify-center">3</span>
            </div>
            <div class="text-2xl font-extrabold text-amber-600 leading-7">{{ $tabCounts['revisi'] }}</div>
            <div class="text-[11px] text-slate-500 leading-4">Perbaikan Diperlukan</div>
        </a>

        <!-- Tahap 4: Diterima / Ditolak -->
        <a href="{{ route('dosen.proposals.progress', ['tab' => 'diterima_ditolak']) }}" class="p-4 rounded-xl border transition-all {{ $tab === 'diterima_ditolak' ? 'border-[#0B2A59] bg-blue-50/50 ring-2 ring-[#0B2A59]/20' : 'border-slate-200 bg-white hover:border-slate-300' }} shadow-2xs space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">4. Keputusan</span>
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px] flex items-center justify-center">4</span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-700 leading-7">{{ $tabCounts['diterima_ditolak'] }}</div>
            <div class="text-[11px] text-slate-500 leading-4">Diterima / Ditolak</div>
        </a>

        <!-- Tahap 5: Selesai -->
        <a href="{{ route('dosen.proposals.progress', ['tab' => 'selesai']) }}" class="p-4 rounded-xl border transition-all {{ $tab === 'selesai' ? 'border-[#0B2A59] bg-blue-50/50 ring-2 ring-[#0B2A59]/20' : 'border-slate-200 bg-white hover:border-slate-300' }} shadow-2xs space-y-1 col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">5. Selesai</span>
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 font-bold text-[10px] flex items-center justify-center">5</span>
            </div>
            <div class="text-2xl font-extrabold text-slate-800 leading-7">{{ $tabCounts['selesai'] }}</div>
            <div class="text-[11px] text-slate-500 leading-4">Pelaksanaan & Arsip</div>
        </a>

    </div>

    <!-- ==================== TAB NAVIGASI TAHAPAN PROGRES ==================== -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-2 sm:space-x-4 overflow-x-auto" aria-label="Tabs Progres">
            <a href="{{ route('dosen.proposals.progress', ['tab' => 'semua']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'semua' ? 'border-[#0B2A59] text-[#0B2A59]' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>Semua Usulan</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'semua' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-slate-100 text-slate-600' }}">
                    {{ $tabCounts['semua'] }}
                </span>
            </a>

            <a href="{{ route('dosen.proposals.progress', ['tab' => 'terkirim']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'terkirim' ? 'border-[#0B2A59] text-[#0B2A59]' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>1. Terkirim</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'terkirim' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-slate-100 text-slate-600' }}">
                    {{ $tabCounts['terkirim'] }}
                </span>
            </a>

            <a href="{{ route('dosen.proposals.progress', ['tab' => 'proses_review']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'proses_review' ? 'border-[#0B2A59] text-[#0B2A59]' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>2. Proses Review</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'proses_review' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-slate-100 text-slate-600' }}">
                    {{ $tabCounts['proses_review'] }}
                </span>
            </a>

            <a href="{{ route('dosen.proposals.progress', ['tab' => 'revisi']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'revisi' ? 'border-amber-600 text-amber-700' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>3. Revisi</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'revisi' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $tabCounts['revisi'] }}
                </span>
            </a>

            <a href="{{ route('dosen.proposals.progress', ['tab' => 'diterima_ditolak']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'diterima_ditolak' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>4. Diterima / Ditolak</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'diterima_ditolak' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $tabCounts['diterima_ditolak'] }}
                </span>
            </a>

            <a href="{{ route('dosen.proposals.progress', ['tab' => 'selesai']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'selesai' ? 'border-[#0B2A59] text-[#0B2A59]' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>5. Selesai</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'selesai' ? 'bg-slate-200 text-slate-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $tabCounts['selesai'] }}
                </span>
            </a>
        </nav>
    </div>

    <!-- ==================== DAFTAR USULAN & STATUS TAHAP PROGRES ==================== -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs space-y-4 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Daftar Usulan Penelitian & Pengabdian</h2>
                <p class="text-xs text-slate-500 leading-4">Klik salah satu usulan untuk meninjau pelacak tahapan progres, catatan tim penilai, dan unggah berkas revisi.</p>
            </div>
        </div>

        @if($proposals->isEmpty())
            <div class="p-8 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl space-y-3">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="font-medium text-slate-600">Tidak ada usulan proposal pada tahapan ini.</div>
                <p>Silakan buat usulan proposal baru atau pilih tab tahapan progres lainnya di atas.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4">Kode Usulan</th>
                            <th class="py-3 px-4">Judul Usulan & Skema</th>
                            <th class="py-3 px-4">Jenis & Tahun</th>
                            <th class="py-3 px-4">Tahap Progres (1-5)</th>
                            <th class="py-3 px-4">Status Usulan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proposals as $prop)
                            @php
                                $stageNum = match($prop->status) {
                                    'draft', 'diajukan', 'verifikasi_administrasi' => 1,
                                    'sedang_direview' => 2,
                                    'revisi' => 3,
                                    'diterima', 'ditolak' => 4,
                                    'pelaksanaan', 'laporan_akhir', 'archive' => 5,
                                    default => 1,
                                };

                                $stageNames = [
                                    1 => '1. Terkirim',
                                    2 => '2. Proses Review',
                                    3 => '3. Revisi',
                                    4 => '4. Diterima / Ditolak',
                                    5 => '5. Selesai',
                                ];

                                $stageBadgeColor = match($stageNum) {
                                    1 => 'bg-blue-50 text-[#0B2A59] border-blue-200',
                                    2 => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                    3 => 'bg-amber-50 text-amber-800 border-amber-200 font-bold',
                                    4 => ($prop->status === 'ditolak' ? 'bg-slate-100 text-slate-700 border-slate-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200 font-bold'),
                                    5 => 'bg-slate-100 text-slate-800 border-slate-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };

                                $statusLabels = [
                                    'draft' => 'Draf Usulan',
                                    'diajukan' => 'Diajukan',
                                    'verifikasi_administrasi' => 'Lolos Berkas',
                                    'sedang_direview' => 'Sedang Dinilai',
                                    'revisi' => 'Revisi Diperlukan',
                                    'diterima' => 'Diterima / Didanai',
                                    'ditolak' => 'Belum Lolos',
                                    'pelaksanaan' => 'Dalam Pelaksanaan',
                                    'laporan_akhir' => 'Laporan Akhir Diserahkan',
                                    'archive' => 'Kegiatan Selesai',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-4 font-bold text-[#0B2A59] whitespace-nowrap">
                                    <a href="{{ route('dosen.proposals.progress.show', $prop) }}" class="hover:underline">
                                        {{ $prop->kode_usulan }}
                                    </a>
                                </td>
                                <td class="py-4 px-4 font-medium text-slate-900 max-w-sm">
                                    <a href="{{ route('dosen.proposals.progress.show', $prop) }}" class="line-clamp-2 leading-4 hover:text-[#0B2A59]">
                                        {{ $prop->judul }}
                                    </a>
                                    <div class="text-[11px] text-slate-500 mt-1 leading-3">{{ $prop->skema }}</div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $prop->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59]' : 'bg-yellow-50 text-yellow-800' }}">
                                        {{ $prop->jenis }}
                                    </span>
                                    <div class="text-[11px] text-slate-500 mt-1">T.A. {{ $prop->tahun_anggaran }}</div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $stageBadgeColor }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $stageNum === 3 ? 'bg-amber-500 animate-pulse' : ($stageNum === 4 && $prop->status === 'diterima' ? 'bg-emerald-500' : 'bg-[#0B2A59]') }}"></span>
                                        <span>{{ $stageNames[$stageNum] }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="text-xs text-slate-700 font-medium">
                                        {{ $statusLabels[$prop->status] ?? ucfirst($prop->status) }}
                                    </span>
                                    @if($prop->status === 'revisi')
                                        <div class="text-[10px] text-amber-700 font-bold mt-0.5">Unggah Naskah Revisi</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    <a href="{{ route('dosen.proposals.progress.show', $prop) }}" class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-2xs leading-4">
                                        <span>Pantau Progres</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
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

