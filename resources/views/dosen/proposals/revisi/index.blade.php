@extends('layouts.dashboard')

@section('title', 'Review Proposal: Revisi Proposal')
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
                <span class="text-slate-700 font-semibold">Revisi Proposal</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0B2A59] mt-1 leading-8">Revisi Proposal Usulan</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">Pengunggahan berkas perbaikan proposal usulan kegiatan ilmiah berdasarkan catatan reviewer dalam batas waktu yang ditentukan.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.proposals.progress') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 border border-blue-200 hover:bg-blue-100 transition-colors leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Lihat Progres Proposal</span>
            </a>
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

    <!-- Kartu Ringkasan Status Revisi -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        
        <!-- Kartu 1: Usulan Perlu Revisi Segera -->
        <a href="{{ route('dosen.proposals.revisi.index', ['tab' => 'perlu_revisi']) }}"
           class="p-5 rounded-2xl border transition-all shadow-2xs {{ $tab === 'perlu_revisi' ? 'border-amber-400 bg-amber-50/50 ring-2 ring-amber-400/20' : 'border-slate-200 bg-white hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider {{ $countPerluRevisi > 0 ? 'text-amber-700' : 'text-slate-500' }}">Perlu Revisi Segera</span>
                <span class="w-8 h-8 rounded-xl {{ $countPerluRevisi > 0 ? 'bg-amber-500 text-slate-900' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center font-bold text-xs shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2 leading-9">{{ $countPerluRevisi }}</div>
            <p class="text-xs text-slate-500 mt-1 leading-4">
                @if($countPerluRevisi > 0)
                    Wajib mengunggah naskah perbaikan sebelum batas waktu berakhir.
                @else
                    Tidak ada usulan yang memerlukan perbaikan saat ini.
                @endif
            </p>
        </a>

        <!-- Kartu 2: Riwayat Revisi Terkirim -->
        <a href="{{ route('dosen.proposals.revisi.index', ['tab' => 'riwayat']) }}"
           class="p-5 rounded-2xl border transition-all shadow-2xs {{ $tab === 'riwayat' ? 'border-[#0B2A59] bg-blue-50/50 ring-2 ring-[#0B2A59]/20' : 'border-slate-200 bg-white hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Riwayat Revisi Terkirim</span>
                <span class="w-8 h-8 rounded-xl bg-blue-100 text-[#0B2A59] flex items-center justify-center font-bold text-xs shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-extrabold text-[#0B2A59] mt-2 leading-9">{{ $countRiwayatTerkirim }}</div>
            <p class="text-xs text-slate-500 mt-1 leading-4">Naskah perbaikan yang telah dikirimkan dan sedang diproses kembali.</p>
        </a>

    </div>

    <!-- Tab Navigasi -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-4 overflow-x-auto" aria-label="Tabs Revisi">
            <a href="{{ route('dosen.proposals.revisi.index', ['tab' => 'perlu_revisi']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'perlu_revisi' ? 'border-amber-500 text-amber-700' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>Perlu Revisi</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'perlu_revisi' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $countPerluRevisi }}
                </span>
            </a>

            <a href="{{ route('dosen.proposals.revisi.index', ['tab' => 'riwayat']) }}"
               class="whitespace-nowrap py-3 px-3 border-b-2 font-semibold text-xs leading-4 transition-colors flex items-center gap-2 {{ $tab === 'riwayat' ? 'border-[#0B2A59] text-[#0B2A59]' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <span>Riwayat Revisi Terkirim</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tab === 'riwayat' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-slate-100 text-slate-600' }}">
                    {{ $countRiwayatTerkirim }}
                </span>
            </a>
        </nav>
    </div>

    <!-- Daftar Usulan -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        
        @if($proposals->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="text-sm font-bold text-slate-800">
                    @if($tab === 'perlu_revisi')
                        Tidak Ada Usulan yang Memerlukan Revisi
                    @else
                        Belum Ada Riwayat Naskah Revisi Terkirim
                    @endif
                </div>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-4">
                    @if($tab === 'perlu_revisi')
                        Seluruh usulan Anda dalam kondisi aman atau sedang dalam tahapan penilaian lain. Anda dapat memantau status berkas pada menu Progres Proposal.
                    @else
                        Anda belum pernah mengunggah naskah perbaikan untuk usulan penelitian maupun pengabdian masyarakat.
                    @endif
                </p>
                <div class="pt-2">
                    <a href="{{ route('dosen.proposals.progress') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Buka Menu Progres Proposal</span>
                    </a>
                </div>
            </div>
        @else
            <!-- Tampilan Desktop & Tablet: Tabel Terstruktur -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Usulan Kegiatan</th>
                            <th class="py-3 px-4">Judul & Skema</th>
                            <th class="py-3 px-4">Batas Waktu Perbaikan</th>
                            <th class="py-3 px-4">Catatan Penilai / Reviewer</th>
                            <th class="py-3 px-4 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proposals as $item)
                            @php
                                $latestReview = $item->reviews->sortByDesc('created_at')->first();
                            @endphp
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

                                <!-- Kolom 3: Batas Waktu & Sisa Hari -->
                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    @if($tab === 'perlu_revisi')
                                        @if($item->is_expired)
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                                <svg class="w-3.5 h-3.5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Batas Waktu Terlewat</span>
                                            </div>
                                            <div class="text-[11px] text-slate-500 mt-1">
                                                Batas: {{ $item->deadline_at->translatedFormat('d F Y') }}
                                            </div>
                                        @elseif($item->sisa_hari <= 2)
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                                <svg class="w-3.5 h-3.5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Sisa {{ $item->sisa_hari > 0 ? $item->sisa_hari . ' Hari' : 'Hari Ini' }}</span>
                                            </div>
                                            <div class="text-[11px] text-slate-500 mt-1">
                                                Batas: {{ $item->deadline_at->translatedFormat('d F Y') }}
                                            </div>
                                        @else
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-[#0B2A59] border border-blue-200">
                                                <svg class="w-3.5 h-3.5 text-[#0B2A59] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span>Sisa {{ $item->sisa_hari }} Hari</span>
                                            </div>
                                            <div class="text-[11px] text-slate-500 mt-1">
                                                Batas: {{ $item->deadline_at->translatedFormat('d F Y') }}
                                            </div>
                                        @endif
                                    @else
                                        <!-- Riwayat Terkirim -->
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <svg class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Naskah Revisi Terkirim</span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-1">
                                            Status: <span class="font-medium text-slate-700 capitalize">{{ str_replace('_', ' ', $item->status) }}</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Kolom 4: Catatan Reviewer -->
                                <td class="py-4 px-4 align-top max-w-xs">
                                    @php
                                        $catatanText = $latestReview?->catatan_reviewer ?? $item->catatan_admin;
                                    @endphp
                                    @if($catatanText)
                                        <div class="text-xs text-slate-700 leading-4 line-clamp-3 bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                            {{ $catatanText }}
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Tidak ada catatan tertulis</span>
                                    @endif

                                    @if($latestReview?->file_catatan_revisi)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $latestReview->file_catatan_revisi) }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#0B2A59] hover:underline">
                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span>Unduh Berkas Koreksi Reviewer</span>
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                <!-- Kolom 5: Aksi -->
                                <td class="py-4 px-4 align-top text-center whitespace-nowrap">
                                    @if($tab === 'perlu_revisi')
                                        <a href="{{ route('dosen.proposals.revisi.show', $item) }}" class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-xl text-xs font-semibold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-2xs leading-4">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                            <span>Unggah Revisi</span>
                                        </a>
                                    @else
                                        <div class="flex items-center justify-center gap-2">
                                            @if($item->file_revisi)
                                                <a href="{{ asset('storage/' . $item->file_revisi) }}" target="_blank" class="inline-flex items-center justify-center h-8 px-2.5 rounded-lg text-[11px] font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4" title="Unduh Berkas Revisi">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                    <span>Naskah Revisi</span>
                                                </a>
                                            @endif
                                            <a href="{{ route('dosen.proposals.progress.show', $item) }}" class="inline-flex items-center justify-center h-8 px-2.5 rounded-lg text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4" title="Pantau Progres">
                                                <span>Progres</span>
                                            </a>
                                        </div>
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

