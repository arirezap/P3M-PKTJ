@extends('layouts.dashboard')

@section('title', 'Riwayat Review Penilai')
@section('portal_name', 'Portal Penilai (Reviewer) SIM P3M')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">Riwayat Review Penilai</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-5">
                Arsip seluruh penilaian yang telah Anda selesaikan maupun penugasan yang pernah Anda tolak beserta alasannya.
            </p>
        </div>
        <a href="{{ route('reviewer.assignments.index') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold leading-4">
            Lihat Penugasan Aktif
        </a>
    </div>

    <!-- Ringkasan Statistik Riwayat -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Total Riwayat</span>
            <div class="text-2xl font-extrabold text-[#0B2A59] leading-8">{{ $summary['total'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Penilaian Selesai</span>
            <div class="text-2xl font-extrabold text-emerald-700 leading-8">{{ $summary['selesai'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Penugasan Ditolak</span>
            <div class="text-2xl font-extrabold text-rose-700 leading-8">{{ $summary['ditolak'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 block leading-4">Rata-Rata Skor</span>
            <div class="text-2xl font-extrabold text-slate-800 leading-8">{{ number_format($summary['rata_rata_skor'], 2) }}</div>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('reviewer.history.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <label for="hist_tab" class="block font-semibold text-slate-700 mb-1 leading-4">Bidang</label>
                <select id="hist_tab" name="tab" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $tab === 'semua' ? 'selected' : '' }}>Semua Bidang</option>
                    <option value="penelitian" {{ $tab === 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                    <option value="pengabdian" {{ $tab === 'pengabdian' ? 'selected' : '' }}>Pengabdian</option>
                </select>
            </div>
            <div>
                <label for="hist_tahap" class="block font-semibold text-slate-700 mb-1 leading-4">Tahap Penilaian</label>
                <select id="hist_tahap" name="tahap" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $tahap === 'semua' ? 'selected' : '' }}>Semua Tahap</option>
                    <option value="proposal" {{ $tahap === 'proposal' ? 'selected' : '' }}>Proposal</option>
                    <option value="monev" {{ $tahap === 'monev' ? 'selected' : '' }}>Monev</option>
                    <option value="laporan_akhir" {{ $tahap === 'laporan_akhir' ? 'selected' : '' }}>Laporan Akhir</option>
                </select>
            </div>
            <div>
                <label for="hist_hasil" class="block font-semibold text-slate-700 mb-1 leading-4">Status</label>
                <select id="hist_hasil" name="hasil" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ $hasil === 'semua' ? 'selected' : '' }}>Selesai &amp; Ditolak</option>
                    <option value="selesai" {{ $hasil === 'selesai' ? 'selected' : '' }}>Selesai Dinilai</option>
                    <option value="ditolak" {{ $hasil === 'ditolak' ? 'selected' : '' }}>Ditolak Penilai</option>
                </select>
            </div>
            <div>
                <label for="hist_search" class="block font-semibold text-slate-700 mb-1 leading-4">Cari Judul / Kode / Ketua</label>
                <div class="flex gap-2">
                    <input id="hist_search" type="text" name="search" value="{{ $search }}" placeholder="Ketik kata kunci..." class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-[#0B2A59] text-white font-semibold hover:bg-blue-900">Cari</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-4 px-4 min-w-[260px]">Kode &amp; Judul Usulan</th>
                        <th class="py-4 px-4 min-w-[140px]">Tahap &amp; Bidang</th>
                        <th class="py-4 px-4 min-w-[160px]">Skor &amp; Rekomendasi</th>
                        <th class="py-4 px-4 min-w-[140px]">Tanggal</th>
                        <th class="py-4 px-4 text-right min-w-[140px]">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-slate-50/80 align-top">
                            <td class="py-4 px-4 space-y-1">
                                <div class="font-bold text-[#0B2A59]">{{ $rev->proposal?->kode_usulan ?? '-' }}</div>
                                <div class="font-semibold text-slate-900 text-sm leading-5">{{ $rev->proposal?->judul ?? '-' }}</div>
                                <div class="text-slate-500">Ketua: {{ $rev->proposal?->ketua?->name ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 space-y-1">
                                <span class="inline-block px-2 py-1 rounded bg-blue-50 text-[#0B2A59] font-semibold border border-blue-200">{{ $rev->stageLabel() }}</span>
                                <div class="capitalize text-slate-600 font-semibold">{{ $rev->proposal?->jenis ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 space-y-1">
                                @if($rev->isRejected())
                                    <span class="inline-block px-2 py-1 rounded-full bg-rose-100 text-rose-800 font-bold">Penugasan Ditolak</span>
                                    <p class="text-rose-700 leading-4">{{ $rev->alasan_penolakan ?? '-' }}</p>
                                @else
                                    <span class="inline-block px-2 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold">Selesai Dinilai</span>
                                    <div class="text-slate-800 font-semibold">
                                        Skor: {{ $rev->total_skor !== null ? number_format((float) $rev->total_skor, 2) : '-' }}
                                        @if($rev->rekomendasi)
                                            &bull; <span class="uppercase">{{ $rev->rekomendasi }}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                {{ ($rev->tanggal_review ?? $rev->ditolak_review_at ?? $rev->updated_at)?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-right">
                                <a href="{{ route('reviewer.reviews.show', $rev) }}"
                                   class="inline-flex items-center justify-center min-h-[44px] px-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A59] font-semibold leading-4">
                                    Lihat Lembar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-4 text-center text-slate-500 text-sm">
                                Belum ada riwayat penilaian atau penolakan penugasan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
