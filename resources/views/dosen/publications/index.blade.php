@extends('layouts.dashboard')

@section('title', 'Publikasi Saya')
@section('portal_name', 'Portal Dosen & Peneliti SIM P3M')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">Publikasi &amp; Luaran Saya</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-5">
                Rekapitulasi artikel jurnal, HKI/paten, serta produk/jasa dari kegiatan Penelitian maupun Pengabdian kepada Masyarakat Anda.
            </p>
        </div>
        <a href="{{ route('dosen.activities.index') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#0B2A59] border border-slate-200 text-xs font-semibold leading-4">
            Lihat Usulan &amp; Kegiatan
        </a>
    </div>

    <!-- Ringkasan Statistik Luaran -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Total Luaran</span>
            <div class="text-2xl font-extrabold text-[#0B2A59] leading-8">{{ $summary['total'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Publikasi Ilmiah</span>
            <div class="text-2xl font-extrabold text-blue-700 leading-8">{{ $summary['publikasi'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">HKI / Paten</span>
            <div class="text-2xl font-extrabold text-emerald-700 leading-8">{{ $summary['hki'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Produk / TTG / Jasa</span>
            <div class="text-2xl font-extrabold text-amber-700 leading-8">{{ $summary['produk'] }}</div>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('dosen.publications.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <label for="pub_bidang" class="block font-semibold text-slate-700 mb-1 leading-4">Bidang</label>
                <select id="pub_bidang" name="bidang" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedBidang === 'semua' ? 'selected' : '' }}>Semua Bidang</option>
                    <option value="penelitian" {{ $selectedBidang === 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                    <option value="pengabdian" {{ $selectedBidang === 'pengabdian' ? 'selected' : '' }}>Pengabdian</option>
                </select>
            </div>
            <div>
                <label for="pub_kategori" class="block font-semibold text-slate-700 mb-1 leading-4">Kategori Luaran</label>
                <select id="pub_kategori" name="kategori" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedKategori === 'semua' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="publikasi" {{ $selectedKategori === 'publikasi' ? 'selected' : '' }}>Publikasi Ilmiah</option>
                    <option value="hki" {{ $selectedKategori === 'hki' ? 'selected' : '' }}>HKI / Paten</option>
                    <option value="produk" {{ $selectedKategori === 'produk' ? 'selected' : '' }}>Produk / TTG / Jasa</option>
                </select>
            </div>
            <div>
                <label for="pub_tahun" class="block font-semibold text-slate-700 mb-1 leading-4">Tahun</label>
                <select id="pub_tahun" name="tahun" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $selectedYear === 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ (string) $selectedYear === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="pub_search" class="block font-semibold text-slate-700 mb-1 leading-4">Cari Judul / Penerbit</label>
                <div class="flex gap-2">
                    <input id="pub_search" type="text" name="search" value="{{ $searchQuery }}" placeholder="Ketik kata kunci..." class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-[#0B2A59] text-white font-semibold hover:bg-blue-900">Cari</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Daftar Luaran -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-4 px-4 min-w-[260px]">Judul Luaran &amp; Keterangan</th>
                        <th class="py-4 px-4 min-w-[140px]">Bidang &amp; Kategori</th>
                        <th class="py-4 px-4 min-w-[160px]">Penulis / Pelaksana</th>
                        <th class="py-4 px-4 min-w-[90px]">Tahun</th>
                        <th class="py-4 px-4 text-right min-w-[140px]">Tautan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($filteredItems as $item)
                        <tr class="hover:bg-slate-50/80 align-top">
                            <td class="py-4 px-4 space-y-1">
                                <div class="font-bold text-slate-900 text-sm leading-5">{{ $item['judul'] }}</div>
                                <div class="text-slate-500 leading-4">{{ $item['subjudul'] }}</div>
                                @if($item['kode_usulan'])
                                    <span class="inline-block px-2 py-1 rounded bg-slate-100 text-slate-700 font-mono text-xs">{{ $item['kode_usulan'] }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 space-y-1">
                                <span class="inline-block px-2 py-1 rounded font-semibold {{ $item['bidang'] === 'pengabdian' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-[#0B2A59] border border-blue-200' }}">
                                    {{ $item['bidang_label'] }}
                                </span>
                                <div class="text-slate-700 font-semibold">{{ $item['kategori_label'] }}</div>
                            </td>
                            <td class="py-4 px-4 text-slate-700 leading-5">{{ $item['penulis'] }}</td>
                            <td class="py-4 px-4 font-bold text-slate-800">{{ $item['tahun'] }}</td>
                            <td class="py-4 px-4 text-right">
                                @if($item['tautan'])
                                    <a href="{{ $item['tautan'] }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center justify-center min-h-[44px] px-3 rounded-xl bg-blue-50 text-[#0B2A59] hover:bg-blue-100 border border-blue-200 font-semibold leading-4">
                                        Buka Tautan
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-4 text-center text-slate-500 text-sm">
                                Belum ada publikasi atau luaran yang tercatat untuk akun Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
