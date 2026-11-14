@extends('layouts.dashboard')

@section('title', 'Laporan Kegiatan - 1. Identitas Laporan')
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4 flex-wrap">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Peneliti</a>
                <span>/</span>
                <span class="text-slate-500">Laporan Kegiatan</span>
                <span>/</span>
                <span class="text-slate-700 font-semibold">1. Identitas Laporan</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0B2A59] mt-1 leading-8">Laporan Kegiatan (Laporan Akhir)</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">Pengisian identitas umum laporan kegiatan, susunan anggota, berkas laporan akhir, luaran, realisasi anggaran, dan konfirmasi pelaporan.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.dashboard') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Dasbor Peneliti
            </a>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('error') }}</div>
        </div>
    @endif

    <!-- Kartu Statistik Laporan Kegiatan (3-state responsive grid: 1 -> 2 -> 3 kolom) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        <!-- Kartu 1: Usulan Lolos Didanai -->
        <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Usulan Lolos Didanai</span>
                <span class="w-8 h-8 rounded-xl bg-blue-100 text-[#0B2A59] flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2 leading-9">{{ $countSiapLaporan }}</div>
            <p class="text-xs text-slate-500 mt-1 leading-4">Kegiatan berstatus diterima, pelaksanaan, laporan akhir, atau arsip.</p>
        </div>

        <!-- Kartu 2: Menunggu Laporan / Draf -->
        <div class="p-5 rounded-2xl border shadow-2xs {{ $countPerluLaporan > 0 ? 'border-amber-300 bg-amber-50/50 ring-2 ring-amber-300/20' : 'border-slate-200 bg-white' }}">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wider {{ $countPerluLaporan > 0 ? 'text-amber-800' : 'text-slate-600' }} leading-4">Menunggu Pelaporan</span>
                <span class="w-8 h-8 rounded-xl {{ $countPerluLaporan > 0 ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold {{ $countPerluLaporan > 0 ? 'text-amber-800' : 'text-slate-900' }} mt-2 leading-9">{{ $countPerluLaporan }}</div>
            <p class="text-xs {{ $countPerluLaporan > 0 ? 'text-amber-900' : 'text-slate-600' }} mt-1 leading-4">
                @if($countPerluLaporan > 0)
                    Perlu melengkapi Sub Menu 1: Identitas Laporan hingga konfirmasi akhir.
                @else
                    Seluruh kegiatan didanai telah menyerahkan laporan kegiatan.
                @endif
            </p>
        </div>

        <!-- Kartu 3: Laporan Diserahkan -->
        <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-2xs sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Laporan Diserahkan</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-2 leading-9">{{ $countLaporanDiserahkan }}</div>
            <p class="text-xs text-slate-500 mt-1 leading-4">Laporan kegiatan terkirim untuk penelaahan P3M dan penilai.</p>
        </div>

    </div>

    <!-- Daftar Usulan Kegiatan Siap Laporan Akhir -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">

        <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Daftar Usulan Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">Pilih kegiatan untuk mengisi Sub Menu 1 (1. Identitas Laporan) dan tahapan laporan akhir.</p>
            </div>

            <form method="GET" action="{{ route('dosen.final-reports.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari judul, kode usulan, atau skema..."
                       class="min-h-[44px] w-full sm:w-64 rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                <select name="status_laporan"
                        class="min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                    <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="belum" {{ $statusFilter === 'belum' ? 'selected' : '' }}>Belum Selesai / Draf</option>
                    <option value="terkirim" {{ $statusFilter === 'terkirim' ? 'selected' : '' }}>Sudah Diserahkan</option>
                </select>
                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                    Saring Data
                </button>
            </form>
        </div>

        @if($proposals->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="text-sm font-bold text-slate-800 leading-5">Belum Ada Usulan Siap Laporan Kegiatan</div>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-4">
                    Pelaporan kegiatan tersedia bagi usulan penelitian atau pengabdian masyarakat yang telah disetujui pendanaannya oleh P3M PKTJ.
                </p>
                <div class="pt-2">
                    <a href="{{ route('dosen.proposals.progress') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                        Pantau Progres Usulan
                    </a>
                </div>
            </div>
        @else
            <!-- Tampilan Mobile & Tablet (< lg) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:hidden gap-4 p-4">
                @foreach($proposals as $item)
                    @php
                        $report = $item->finalReport;
                        $isDraftOrNone = ! $report || $report->status_laporan === 'draft';
                    @endphp
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/40 space-y-3 flex flex-col justify-between">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#0B2A59] leading-4">{{ $item->kode_usulan }}</span>
                                <span class="px-2 py-1 rounded text-xs font-semibold uppercase {{ $item->jenis === 'penelitian' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-amber-100 text-amber-900' }} leading-4">
                                    {{ $item->jenis === 'pengabdian' ? 'Pengabdian' : 'Penelitian' }}
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 leading-5 line-clamp-2">{{ $item->judul }}</h3>
                            <div class="text-xs text-slate-500 leading-4">
                                {{ $item->prodi?->kode_prodi ?? 'PKTJ' }} &bull; T.A. {{ $item->tahun_anggaran }} &bull; {{ $item->skema }}
                            </div>
                            <div class="pt-1">
                                @if($report && $report->status_laporan !== 'draft')
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 leading-4">
                                        {{ \App\Models\ProposalFinalReport::statusLabel($report->status_laporan) }}
                                    </span>
                                @elseif($report)
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-[#0B2A59] border border-blue-200 leading-4">
                                        Draf Identitas Tersimpan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300 leading-4">
                                        Belum Mengisi Identitas Laporan
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex flex-wrap gap-2">
                            @if(! $isDraftOrNone)
                                <a href="{{ route('dosen.final-reports.show', $item) }}" class="flex-1 inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                                    Detail Laporan
                                </a>
                                <a href="{{ route('dosen.final-reports.create', ['proposal' => $item, 'sub' => 1, 'edit' => 1]) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                                    Ubah Identitas
                                </a>
                            @else
                                <a href="{{ route('dosen.final-reports.create', ['proposal' => $item, 'sub' => 1]) }}" class="w-full inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors leading-4">
                                    {{ $report ? 'Lanjutkan Draf Laporan' : 'Isi Identitas Laporan' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Desktop (>= lg) -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50/80 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Usulan Kegiatan</th>
                            <th class="py-3 px-4">Judul & Skema</th>
                            <th class="py-3 px-4">Status Usulan</th>
                            <th class="py-3 px-4">Status Laporan</th>
                            <th class="py-3 px-4 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proposals as $item)
                            @php
                                $report = $item->finalReport;
                                $isDraftOrNone = ! $report || $report->status_laporan === 'draft';
                                $statusBadges = [
                                    'diterima' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-800', 'border' => 'border-emerald-200', 'label' => 'Usulan Diterima'],
                                    'pelaksanaan' => ['bg' => 'bg-blue-50', 'text' => 'text-[#0B2A59]', 'border' => 'border-blue-200', 'label' => 'Tahap Pelaksanaan'],
                                    'laporan_akhir' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-800', 'border' => 'border-purple-200', 'label' => 'Laporan Akhir'],
                                    'archive' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'label' => 'Selesai & Arsip'],
                                ];
                                $badge = $statusBadges[$item->status] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'label' => ucfirst($item->status)];
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    <div class="font-bold text-slate-900 leading-4">{{ $item->kode_usulan }}</div>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="px-2 py-1 rounded text-xs font-semibold uppercase tracking-wider {{ $item->jenis === 'penelitian' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-amber-100 text-amber-900' }} leading-4">
                                            {{ $item->jenis === 'pengabdian' ? 'Pengabdian' : 'Penelitian' }}
                                        </span>
                                        <span class="text-xs text-slate-500 font-medium leading-4">T.A. {{ $item->tahun_anggaran }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1 leading-4">
                                        {{ $item->prodi?->kode_prodi ?? 'PKTJ' }} - {{ $item->prodi?->nama_prodi ?? '' }}
                                    </div>
                                </td>

                                <td class="py-4 px-4 align-top max-w-md">
                                    <div class="font-semibold text-slate-900 leading-5 line-clamp-2">{{ $item->judul }}</div>
                                    <div class="flex items-center gap-2 mt-2 text-xs text-slate-500 flex-wrap leading-4">
                                        <span>Skema: <strong class="text-slate-700">{{ $item->skema ?? 'Reguler' }}</strong></span>
                                        <span>&bull;</span>
                                        <span>Lokasi: {{ $item->lokasi_kegiatan ?? 'Belum ditentukan' }}</span>
                                    </div>
                                </td>

                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $badge['bg'] }} {{ $badge['text'] }} border {{ $badge['border'] }} leading-4">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>

                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    @if($report && $report->status_laporan !== 'draft')
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 leading-4">
                                            {{ \App\Models\ProposalFinalReport::statusLabel($report->status_laporan) }}
                                        </span>
                                        @if($report->tanggal_penyerahan)
                                            <div class="text-xs text-slate-500 mt-1 leading-4">
                                                {{ $report->tanggal_penyerahan->translatedFormat('d M Y') }}
                                            </div>
                                        @endif
                                    @elseif($report)
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-[#0B2A59] border border-blue-200 leading-4">
                                            Draf Identitas
                                        </span>
                                        <div class="text-xs text-slate-500 mt-1 leading-4">Menunggu berkas akhir</div>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300 leading-4">
                                            Belum Dilaporkan
                                        </span>
                                        <div class="text-xs text-slate-500 mt-1 leading-4">Siap mengisi Identitas</div>
                                    @endif
                                </td>

                                <td class="py-4 px-4 align-top text-center whitespace-nowrap">
                                    @if(! $isDraftOrNone)
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('dosen.final-reports.show', $item) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                                                Detail Laporan
                                            </a>
                                            <a href="{{ route('dosen.final-reports.create', ['proposal' => $item, 'sub' => 1, 'edit' => 1]) }}" class="inline-flex items-center justify-center min-h-[44px] px-3 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                                                Ubah Identitas
                                            </a>
                                        </div>
                                    @else
                                        <a href="{{ route('dosen.final-reports.create', ['proposal' => $item, 'sub' => 1]) }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-2xs leading-4">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>{{ $report ? 'Lanjutkan Draf' : 'Isi Identitas Laporan' }}</span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($proposals->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $proposals->links() }}
                </div>
            @endif
        @endif

    </div>

</div>
@endsection
