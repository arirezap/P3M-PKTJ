@extends('layouts.admin')

@section('title', 'Laporan & Statistik P3M')
@section('breadcrumb', 'Laporan & Statistik')

@section('content')
<div class="space-y-6">
    <!-- Header & Tombol Ekspor / Cetak -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">Laporan &amp; Statistik Terpadu P3M</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-5">
                Rekapitulasi kinerja Penelitian dan Pengabdian kepada Masyarakat per Program Studi PKTJ, sumber dana, skema hibah, dan capaian luaran.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 print:hidden">
            <a href="{{ route('admin.reports.export-csv', request()->query()) }}"
               class="min-h-[44px] px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold inline-flex items-center gap-2 leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh CSV</span>
            </a>
            <button type="button" onclick="window.print()"
                    class="min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold inline-flex items-center gap-2 leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm print:hidden">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div>
                <label for="rep_jenis" class="block font-semibold text-slate-700 mb-1 leading-4">Bidang Kegiatan</label>
                <select id="rep_jenis" name="jenis" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedJenis === 'semua' ? 'selected' : '' }}>Semua Bidang</option>
                    <option value="penelitian" {{ $selectedJenis === 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                    <option value="pengabdian" {{ $selectedJenis === 'pengabdian' ? 'selected' : '' }}>Pengabdian</option>
                </select>
            </div>
            <div>
                <label for="rep_prodi" class="block font-semibold text-slate-700 mb-1 leading-4">Program Studi PKTJ</label>
                <select id="rep_prodi" name="prodi" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedProdi === 'semua' ? 'selected' : '' }}>Semua Prodi (3 Prodi PKTJ)</option>
                    @foreach($prodis as $p)
                        <option value="{{ $p->kode_prodi }}" {{ strtoupper((string) $selectedProdi) === strtoupper($p->kode_prodi) ? 'selected' : '' }}>
                            {{ $p->jenjang }} {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="rep_tahun" class="block font-semibold text-slate-700 mb-1 leading-4">Tahun Anggaran</label>
                <select id="rep_tahun" name="tahun" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedYear === 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ (string) $selectedYear === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <!-- KPI Utama -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Total Usulan Masuk</span>
            <div class="text-2xl font-extrabold text-[#0B2A59] leading-8">{{ $kpi['total_usulan'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Usulan Didanai</span>
            <div class="text-2xl font-extrabold text-emerald-700 leading-8">{{ $kpi['didanai'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Tuntas Diarsipkan</span>
            <div class="text-2xl font-extrabold text-slate-800 leading-8">{{ $kpi['arsip'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Total Luaran</span>
            <div class="text-2xl font-extrabold text-blue-700 leading-8">{{ $kpi['total_luaran'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1 col-span-2 lg:col-span-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Total Dana Didanai</span>
            <div class="text-lg font-extrabold text-[#0B2A59] leading-7">Rp {{ number_format((float) $kpi['total_dana'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Rekap Per 3 Program Studi PKTJ -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-sm font-bold text-[#0B2A59] leading-5">Rekapitulasi per Program Studi PKTJ</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4">Program Studi</th>
                        <th class="py-3 px-4 text-center">Total Usulan</th>
                        <th class="py-3 px-4 text-center">Penelitian</th>
                        <th class="py-3 px-4 text-center">Pengabdian</th>
                        <th class="py-3 px-4 text-center">Didanai</th>
                        <th class="py-3 px-4 text-center">Arsip</th>
                        <th class="py-3 px-4 text-right">Total Dana</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($prodiBreakdown as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $row['label'] }}</td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $row['total'] }}</td>
                            <td class="py-3 px-4 text-center">{{ $row['penelitian'] }}</td>
                            <td class="py-3 px-4 text-center">{{ $row['pengabdian'] }}</td>
                            <td class="py-3 px-4 text-center font-bold text-emerald-700">{{ $row['didanai'] }}</td>
                            <td class="py-3 px-4 text-center">{{ $row['arsip'] }}</td>
                            <td class="py-3 px-4 text-right font-bold text-[#0B2A59]">Rp {{ number_format((float) $row['anggaran'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rekap Sumber Dana & Skema -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-100">
                <h2 class="text-sm font-bold text-[#0B2A59] leading-5">Rekapitulasi Sumber Dana</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4">Sumber Dana</th>
                            <th class="py-3 px-4 text-center">Kegiatan Didanai</th>
                            <th class="py-3 px-4 text-right">Total Anggaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($fundingBreakdown as $fb)
                            <tr>
                                <td class="py-3 px-4 font-semibold text-slate-900">{{ $fb['sumber_dana'] }}</td>
                                <td class="py-3 px-4 text-center font-bold">{{ $fb['jumlah'] }}</td>
                                <td class="py-3 px-4 text-right font-bold text-[#0B2A59]">Rp {{ number_format((float) $fb['anggaran'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-6 text-center text-slate-500">Belum ada data pendanaan pada filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-100">
                <h2 class="text-sm font-bold text-[#0B2A59] leading-5">Rekapitulasi Skema Hibah</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4">Skema</th>
                            <th class="py-3 px-4 text-center">Masuk</th>
                            <th class="py-3 px-4 text-center">Didanai</th>
                            <th class="py-3 px-4 text-right">Total Dana</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($schemeBreakdown as $sb)
                            <tr>
                                <td class="py-3 px-4 font-semibold text-slate-900">{{ $sb['skema'] }}</td>
                                <td class="py-3 px-4 text-center">{{ $sb['total'] }}</td>
                                <td class="py-3 px-4 text-center font-bold text-emerald-700">{{ $sb['didanai'] }}</td>
                                <td class="py-3 px-4 text-right font-bold text-[#0B2A59]">Rp {{ number_format((float) $sb['anggaran'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-slate-500">Belum ada data skema pada filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
