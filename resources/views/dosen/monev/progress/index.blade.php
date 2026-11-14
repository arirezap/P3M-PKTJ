@extends('layouts.dashboard')

@section('title', '1. Progres Monev - Review Monev')
@section('portal_name', 'Portal Peneliti & Pelaksana')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-900 leading-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-900 leading-5">
            {{ session('warning') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-900 leading-5">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header Halaman -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-8">1. Progres Monev</h1>
            <p class="text-xs sm:text-sm text-slate-600 leading-5 max-w-3xl">
                Pantau proses pengiriman laporan pemantauan dan evaluasi (Monev) secara bertahap. Dosen PKTJ berperan menentukan status penilaian Monev, sedangkan nilai akhir dan catatan penilai akan muncul setelah tahap penilaian selesai.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('dosen.monev.index') }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 leading-4 transition-colors">
                <svg class="w-4 h-4 text-slate-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Buka Daftar Pengisian Monev</span>
            </a>
        </div>
    </div>

    <!-- Pengingat Draf Monev Belum Terkirim -->
    @if($draftMonevCount > 0)
        <div class="bg-amber-50 border border-amber-300 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="space-y-1">
                    <h2 class="text-sm font-bold text-amber-950 leading-5">
                        Terdapat {{ $draftMonevCount }} Laporan Monev Berstatus Draf
                    </h2>
                    <p class="text-xs text-amber-900 leading-5">
                        Isian yang masih berstatus draf belum masuk ke tahap pengiriman P3M. Selesaikan pengisian laporan lalu pilih Setuju pada halaman Konfirmasi dan tekan Simpan agar tampil pada Progres Monev.
                    </p>
                </div>
            </div>
            <a href="{{ route('dosen.monev.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-900 text-xs font-bold leading-4 whitespace-nowrap transition-colors">
                Lanjutkan Pengisian Draf
            </a>
        </div>
    @endif

    <!-- Kartu Peran Ganda PKTJ (Pengusul & Penilai Monev) -->
    @if($isReviewer)
        <div class="bg-[#0B2A59] text-white rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-300 leading-4">Peran Ganda Dosen PKTJ</div>
                <h2 class="text-base sm:text-lg font-bold leading-6">Anda Terdaftar Sebagai Penilai Monev</h2>
                <p class="text-xs text-blue-100 leading-5 max-w-2xl">
                    Terdapat <strong class="text-white">{{ $pendingMonevReviewCount }} laporan Monev menunggu penilaian</strong> dari total {{ $totalMonevReviewCount }} usulan Monev yang ditugaskan kepada Anda untuk dinilai.
                </p>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <a href="{{ route('role.switch', 'reviewer') }}"
                   class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold leading-4 whitespace-nowrap transition-colors">
                    <span>Buka Portal Reviewer</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    @endif

    <!-- Ringkasan 3 Tahap Progres Monev -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @php
            $stageCards = [
                [
                    'key' => 'terkirim',
                    'num' => '1',
                    'title' => '1.) Terkirim',
                    'desc' => 'Laporan Monev sudah dikirim dan menunggu penugasan penilai P3M.',
                    'count' => $stageCounts['terkirim'],
                    'accent' => 'border-blue-200 bg-blue-50 text-[#0B2A59]',
                ],
                [
                    'key' => 'proses_penilaian',
                    'num' => '2',
                    'title' => '2.) Proses Penilaian',
                    'desc' => 'Penilai PKTJ telah ditugaskan untuk mengevaluasi laporan Monev.',
                    'count' => $stageCounts['proses_penilaian'],
                    'accent' => 'border-amber-200 bg-amber-50 text-amber-900',
                ],
                [
                    'key' => 'selesai',
                    'num' => '3',
                    'title' => '3.) Selesai',
                    'desc' => 'Evaluasi penilai selesai; nilai hasil Monev dan catatan sudah terbit.',
                    'count' => $stageCounts['selesai'],
                    'accent' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
                ],
            ];
        @endphp

        @foreach($stageCards as $card)
            @php $isCardActive = ($tahap === $card['key']); @endphp
            <a href="{{ route('dosen.monev.progress', array_filter(['tahap' => $card['key'], 'jenis' => $jenis !== 'semua' ? $jenis : null, 'search' => $search !== '' ? $search : null])) }}"
               class="block p-5 rounded-2xl bg-white border transition-colors min-h-[44px] {{ $isCardActive ? 'border-[#0B2A59] ring-2 ring-[#0B2A59]/20' : 'border-slate-200 hover:border-slate-300' }}">
                <div class="flex items-center justify-between gap-3">
                    <span class="px-3 py-1 rounded-lg text-xs font-bold leading-4 border {{ $card['accent'] }}">
                        {{ $card['title'] }}
                    </span>
                    <span class="text-2xl font-bold text-[#0B2A59] leading-8">{{ $card['count'] }}</span>
                </div>
                <p class="text-xs text-slate-600 leading-5 mt-3">{{ $card['desc'] }}</p>
            </a>
        @endforeach
    </div>

    <!-- Panel Filter & Daftar Progres Monev -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-200 space-y-4">
            <!-- Filter Tab Tahapan -->
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $tabs = [
                        'semua' => 'Semua (' . $stageCounts['semua'] . ')',
                        'terkirim' => '1.) Terkirim (' . $stageCounts['terkirim'] . ')',
                        'proses_penilaian' => '2.) Proses Penilaian (' . $stageCounts['proses_penilaian'] . ')',
                        'selesai' => '3.) Selesai (' . $stageCounts['selesai'] . ')',
                    ];
                @endphp
                @foreach($tabs as $tabKey => $tabLabel)
                    <a href="{{ route('dosen.monev.progress', array_filter(['tahap' => $tabKey, 'jenis' => $jenis !== 'semua' ? $jenis : null, 'search' => $search !== '' ? $search : null])) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold leading-4 transition-colors {{ $tahap === $tabKey ? 'bg-[#0B2A59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ $tabLabel }}
                    </a>
                @endforeach
            </div>

            <!-- Form Pencarian & Jenis Kegiatan -->
            <form method="GET" action="{{ route('dosen.monev.progress') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <input type="hidden" name="tahap" value="{{ $tahap }}">

                <div class="lg:col-span-4">
                    <label for="filter_jenis" class="sr-only">Jenis Kegiatan</label>
                    <select id="filter_jenis" name="jenis" class="w-full min-h-[44px] rounded-xl border-slate-300 text-xs text-slate-700 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
                        <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Semua Jenis Kegiatan</option>
                        <option value="penelitian" {{ $jenis === 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                        <option value="pengabdian" {{ $jenis === 'pengabdian' ? 'selected' : '' }}>Pengabdian kepada Masyarakat</option>
                    </select>
                </div>

                <div class="lg:col-span-6">
                    <label for="filter_search" class="sr-only">Cari Judul atau Kode Usulan</label>
                    <input id="filter_search"
                           type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari kode usulan atau judul kegiatan..."
                           class="w-full min-h-[44px] rounded-xl border-slate-300 text-xs text-slate-800 px-4 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
                </div>

                <div class="sm:col-span-2 lg:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold leading-4 transition-colors">
                        Terapkan
                    </button>
                    @if($tahap !== 'semua' || $jenis !== 'semua' || $search !== '')
                        <a href="{{ route('dosen.monev.progress') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4 transition-colors">
                            Atur Ulang
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if($proposals->isEmpty())
            <div class="p-8 text-center space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800 leading-5">Belum Ada Laporan Monev yang Dikirim</h3>
                <p class="text-xs text-slate-500 leading-5 max-w-md mx-auto">
                    Usulan dengan laporan Monev yang telah dikonfirmasi Setuju dan disimpan akan muncul di halaman ini untuk dipantau progres penilaiannya.
                </p>
                <div class="pt-2">
                    <a href="{{ route('dosen.monev.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold leading-4 transition-colors">
                        Buka Halaman Pengisian Monev
                    </a>
                </div>
            </div>
        @else
            <!-- Tampilan Mobile (Kartu Bertumpuk Responsif Tanpa Geser Horizontal) -->
            <div class="block md:hidden divide-y divide-slate-200">
                @foreach($proposals as $prop)
                    @php
                        $monev = $prop->monev;
                        $stage = \App\Http\Controllers\Dosen\MonevProgressController::resolveStage($monev?->status_monev);
                        $isCompleted = ($stage === 3);
                        $stageBadgeClass = match ($stage) {
                            3 => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            2 => 'bg-amber-50 text-amber-800 border-amber-200',
                            default => 'bg-blue-50 text-[#0B2A59] border-blue-200',
                        };
                        $stageLabel = \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev?->status_monev);
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-bold text-[#0B2A59] leading-4">{{ $prop->kode_usulan }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold leading-4 border {{ $stageBadgeClass }}">
                                {{ $stageLabel }}
                            </span>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold text-slate-900 leading-5">{{ $prop->judul }}</h3>
                            <p class="text-xs text-slate-500 leading-4 mt-1 capitalize">
                                {{ $prop->jenis }} • T.A. {{ $prop->tahun_anggaran }}
                            </p>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Tanggal Kirim Monev</span>
                                <span class="font-semibold text-slate-800">
                                    {{ $monev?->tanggal_monev ? $monev->tanggal_monev->translatedFormat('d M Y') : '-' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Nilai Hasil Monev</span>
                                @if($isCompleted && $monev?->total_skor_monev !== null)
                                    <span class="font-bold text-emerald-800">{{ number_format((float) $monev->total_skor_monev, 2) }} / 7.00</span>
                                @else
                                    <span class="text-slate-500 italic">Menunggu proses selesai</span>
                                @endif
                            </div>
                            @if($isCompleted && $monev?->catatan_reviewer)
                                <div class="pt-2 border-t border-slate-200">
                                    <div class="text-slate-500 font-semibold mb-1">Catatan Penilai:</div>
                                    <p class="text-slate-700 leading-5 line-clamp-2">{{ $monev->catatan_reviewer }}</p>
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('dosen.monev.progress.show', $prop) }}"
                           class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold leading-4 transition-colors">
                            <span>Pantau Progres Monev</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Tablet, Laptop & Desktop (Tabel) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4">Kode & Judul Usulan</th>
                            <th class="py-3 px-4">Jenis & Tahun</th>
                            <th class="py-3 px-4">Tahap Progres Monev</th>
                            <th class="py-3 px-4">Nilai & Catatan Penilai</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proposals as $prop)
                            @php
                                $monev = $prop->monev;
                                $stage = \App\Http\Controllers\Dosen\MonevProgressController::resolveStage($monev?->status_monev);
                                $isCompleted = ($stage === 3);
                                $stageBadgeClass = match ($stage) {
                                    3 => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    2 => 'bg-amber-50 text-amber-800 border-amber-200',
                                    default => 'bg-blue-50 text-[#0B2A59] border-blue-200',
                                };
                                $stageLabel = \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev?->status_monev);
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-4 max-w-md align-top">
                                    <a href="{{ route('dosen.monev.progress.show', $prop) }}" class="font-bold text-[#0B2A59] hover:underline block leading-4">
                                        {{ $prop->kode_usulan }}
                                    </a>
                                    <a href="{{ route('dosen.monev.progress.show', $prop) }}" class="font-semibold text-slate-900 hover:text-[#0B2A59] line-clamp-2 leading-5 mt-1 block">
                                        {{ $prop->judul }}
                                    </a>
                                    <div class="text-xs text-slate-500 mt-1 leading-4">
                                        Dikirim: {{ $monev?->tanggal_monev ? $monev->tanggal_monev->translatedFormat('d M Y H:i') . ' WIB' : '-' }}
                                    </div>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap align-top">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-bold uppercase tracking-wider leading-4 {{ $prop->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59]' : 'bg-yellow-50 text-yellow-800' }}">
                                        {{ $prop->jenis }}
                                    </span>
                                    <div class="text-xs text-slate-600 mt-1 leading-4">T.A. {{ $prop->tahun_anggaran }}</div>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap align-top space-y-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold leading-4 border {{ $stageBadgeClass }}">
                                        {{ $stageLabel }}
                                    </span>
                                    <div class="text-xs text-slate-600 leading-4">
                                        @if($prop->reviews->isNotEmpty())
                                            Penilai: {{ $prop->reviews->pluck('reviewer.name')->filter()->implode(', ') }}
                                        @else
                                            Menunggu penugasan penilai P3M
                                        @endif
                                    </div>
                                </td>

                                <td class="py-4 px-4 max-w-xs align-top">
                                    @if($isCompleted)
                                        <div class="space-y-1">
                                            @if($monev?->total_skor_monev !== null)
                                                <div class="inline-flex items-center px-2 py-1 rounded bg-emerald-100 text-emerald-900 font-bold text-xs leading-4">
                                                    Nilai: {{ number_format((float) $monev->total_skor_monev, 2) }} / 7.00
                                                </div>
                                            @endif
                                            @if($monev?->catatan_reviewer)
                                                <p class="text-xs text-slate-700 leading-5 line-clamp-2">{{ $monev->catatan_reviewer }}</p>
                                            @else
                                                <p class="text-xs text-slate-500 italic leading-4">Tidak ada catatan tambahan.</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-500 italic leading-5 block">
                                            Nilai dan catatan penilai akan muncul saat proses penilaian mencapai tahap Selesai.
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-right whitespace-nowrap align-top">
                                    <a href="{{ route('dosen.monev.progress.show', $prop) }}"
                                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold leading-4 transition-colors">
                                        <span>Pantau Progres</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($proposals->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $proposals->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
