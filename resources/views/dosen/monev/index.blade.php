@extends('layouts.dashboard')

@section('title', 'Monev: Pemantauan dan Evaluasi Kegiatan')
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Peneliti</a>
                <span>/</span>
                <span class="text-slate-500">Monev</span>
                <span>/</span>
                <span class="text-slate-700 font-semibold">1. Identitas Laporan Monev</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0B2A59] mt-1 leading-8">Pemantauan & Evaluasi (Monev) Kegiatan</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">Pengisian laporan kemajuan kegiatan ilmiah yang disetujui, capaian indikator luaran antara, dan kesesuaian pelaksanaan lapangan.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.dashboard') }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Dasbor Peneliti
            </a>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('error') }}</div>
        </div>
    @endif

    @if(session('info'))
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('info') }}</div>
        </div>
    @endif

    <!-- Kartu Statistik Monev -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        
        <!-- Kartu 1: Usulan Siap Monev -->
        <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Usulan Lolos Didanai</span>
                <span class="w-8 h-8 rounded-xl bg-blue-100 text-[#0B2A59] flex items-center justify-center font-bold text-xs shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2 leading-9">{{ $countSiapMonev }}</div>
            <p class="text-xs text-slate-500 mt-1 leading-4">Kegiatan berstatus disetujui, pelaksanaan, maupun laporan akhir.</p>
        </div>

        <!-- Kartu 2: Menunggu Pengisian Monev -->
        <div class="p-5 rounded-2xl border shadow-2xs {{ $countPerluMonev > 0 ? 'border-amber-300 bg-amber-50/50 ring-2 ring-amber-300/20' : 'border-slate-200 bg-white' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider {{ $countPerluMonev > 0 ? 'text-amber-800' : 'text-slate-500' }}">Menunggu Pengisian</span>
                <span class="w-8 h-8 rounded-xl {{ $countPerluMonev > 0 ? 'bg-amber-500 text-slate-900' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center font-bold text-xs shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold {{ $countPerluMonev > 0 ? 'text-amber-700' : 'text-slate-900' }} mt-2 leading-9">{{ $countPerluMonev }}</div>
            <p class="text-xs text-slate-500 mt-1 leading-4">
                @if($countPerluMonev > 0)
                    Wajib mengisi instrumen monev kemajuan penelitian/pengabdian.
                @else
                    Seluruh usulan didanai telah mengisi instrumen Monev.
                @endif
            </p>
        </div>

        <!-- Kartu 3: Monev Terkirim / Dinilai -->
        <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Monev Dilaporkan</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-2 leading-9">{{ $countMonevTerkirim }}</div>
            <p class="text-xs text-slate-500 mt-1 leading-4">Instrumen telah dikirimkan ke sekretariat dan penilai monev.</p>
        </div>

    </div>

    <!-- Daftar Usulan Kegiatan -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Daftar Usulan Kegiatan Siap Monev</h2>
                <p class="text-xs text-slate-500 mt-0.5 leading-4">Pilih usulan kegiatan untuk melengkapi Sub Menu 1 (Identitas), Sub Menu 2 (Instrumen Laporan), dan Sub Menu 3 (Konfirmasi).</p>
            </div>
        </div>

        @if($proposals->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <div class="text-sm font-bold text-slate-800">Belum Ada Usulan yang Memerlukan Monev</div>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-4">
                    Instrumen pemantauan dan evaluasi (Monev) hanya dibuka untuk usulan kegiatan yang telah dinyatakan lolos pendanaan (berstatus Diterima atau Pelaksanaan).
                </p>
                <div class="pt-2">
                    <a href="{{ route('dosen.proposals.progress') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                        <span>Pantau Progres Usulan Proposal</span>
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Usulan Kegiatan</th>
                            <th class="py-3 px-4">Judul & Skema</th>
                            <th class="py-3 px-4">Status Usulan</th>
                            <th class="py-3 px-4">Status Monev</th>
                            <th class="py-3 px-4 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proposals as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <!-- Kolom 1: Usulan Kegiatan -->
                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    <div class="font-bold text-slate-900 leading-4">{{ $item->kode_usulan }}</div>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider {{ $item->jenis === 'penelitian' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-amber-100 text-amber-900' }}">
                                            {{ $item->jenis }}
                                        </span>
                                        <span class="text-[11px] text-slate-500 font-medium">T.A. {{ $item->tahun_anggaran }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-1 leading-3">
                                        {{ $item->prodi?->nama ?? 'Prodi PKTJ' }}
                                    </div>
                                </td>

                                <!-- Kolom 2: Judul & Skema -->
                                <td class="py-4 px-4 align-top max-w-xs sm:max-w-md">
                                    <div class="font-semibold text-slate-900 leading-5 line-clamp-2">
                                        {{ $item->judul }}
                                    </div>
                                    <div class="flex items-center gap-2 mt-1.5 text-[11px] text-slate-500 flex-wrap">
                                        <span class="font-medium text-slate-600">Skema: {{ $item->skema ?? 'Reguler' }}</span>
                                        <span>&bull;</span>
                                        <span>Rp {{ number_format($item->total_anggaran ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </td>

                                <!-- Kolom 3: Status Usulan -->
                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    @php
                                        $statusBadges = [
                                            'diterima' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-800', 'border' => 'border-emerald-200', 'label' => 'Usulan Diterima'],
                                            'pelaksanaan' => ['bg' => 'bg-blue-50', 'text' => 'text-[#0B2A59]', 'border' => 'border-blue-200', 'label' => 'Tahap Pelaksanaan'],
                                            'laporan_akhir' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-800', 'border' => 'border-purple-200', 'label' => 'Laporan Akhir'],
                                            'archive' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'label' => 'Selesai & Arsip'],
                                        ];
                                        $badge = $statusBadges[$item->status] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'label' => ucfirst($item->status)];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge['bg'] }} {{ $badge['text'] }} border {{ $badge['border'] }} leading-4">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>

                                <!-- Kolom 4: Status Monev -->
                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    @if($item->monev && $item->monev->status_monev !== 'draft')
                                        @php
                                            $mStage = \App\Http\Controllers\Dosen\MonevProgressController::resolveStage($item->monev->status_monev);
                                        @endphp
                                        @if($mStage === 3)
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>Penilaian Selesai</span>
                                            </div>
                                        @elseif($mStage === 2)
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                <span>Proses Penilaian</span>
                                            </div>
                                        @else
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>Monev Terkirim</span>
                                            </div>
                                        @endif
                                        <div class="text-[11px] text-slate-500 mt-1">
                                            {{ $item->monev->tanggal_monev ? \Carbon\Carbon::parse($item->monev->tanggal_monev)->translatedFormat('d M Y') : 'Terkirim' }}
                                        </div>
                                    @elseif($item->monev)
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            <span>Draf Monev</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                            <svg class="w-3.5 h-3.5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            <span>Belum Dilaporkan</span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-1">Siap mengisi instrumen</div>
                                    @endif
                                </td>

                                <!-- Kolom 5: Tindakan -->
                                <td class="py-4 px-4 align-top text-center whitespace-nowrap">
                                    @if($item->monev && $item->monev->status_monev !== 'draft')
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('dosen.monev.progress.show', $item) }}" class="inline-flex items-center justify-center h-9 px-3 rounded-lg text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                                                <span>Progres</span>
                                            </a>
                                            <a href="{{ route('dosen.monev.show', $item) }}" class="inline-flex items-center justify-center h-9 px-3 rounded-lg text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                                                <span>Detail Monev</span>
                                            </a>
                                            <a href="{{ route('dosen.monev.create', ['proposal' => $item, 'sub' => 1, 'edit' => 1]) }}" class="inline-flex items-center justify-center h-9 px-2.5 rounded-lg text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4" title="Perbarui Isian">
                                                <span>Edit</span>
                                            </a>
                                        </div>
                                    @else
                                        <a href="{{ route('dosen.monev.create', ['proposal' => $item, 'sub' => 1]) }}" class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-2xs leading-4">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Isi Monev</span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($proposals->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $proposals->links() }}
                </div>
            @endif
        @endif

    </div>

</div>
@endsection

