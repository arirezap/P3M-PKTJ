@extends('layouts.dashboard')

@section('title', 'Panduan & Templat')
@section('portal_name', 'Portal Dosen & Peneliti SIM P3M')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-8">Panduan &amp; Templat P3M PKTJ</h1>
            <p class="text-xs sm:text-sm text-slate-600 leading-5">
                Unduh pedoman penelitian, pedoman pengabdian, Standar Operasional Prosedur (SOP), serta dokumen acuan baku tata kelola kegiatan P3M.
            </p>
        </div>

        <a href="{{ route('dosen.activities.index') }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors leading-4 whitespace-nowrap">
            <span>Ke Usulan &amp; Kegiatan Saya</span>
        </a>
    </div>

    <!-- Filter Kategori & Pencarian -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
        <div class="inline-flex flex-wrap p-1 bg-slate-100 rounded-xl border border-slate-200 gap-1 text-xs font-medium">
            @foreach($categoryTabs as $catKey => $catLabel)
                <a href="{{ route('dosen.guidelines.index', array_filter(['kategori' => $catKey, 'search' => $searchQuery ?: null])) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] {{ $selectedCategory === $catKey ? 'bg-[#0B2A59] text-white font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                    <span>{{ $catLabel }}</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $selectedCategory === $catKey ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $tabCounts[$catKey] ?? 0 }}
                    </span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('dosen.guidelines.index') }}" class="flex flex-col sm:flex-row gap-2">
            <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text"
                       name="search"
                       value="{{ $searchQuery }}"
                       placeholder="Cari judul panduan, SOP, atau tahun..."
                       class="w-full min-h-[44px] pl-10 pr-4 border-slate-300 rounded-xl text-xs leading-4 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
            </div>
            <button type="submit"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold rounded-xl transition-colors leading-4">
                Cari Dokumen
            </button>
            @if($selectedCategory !== 'semua' || $searchQuery !== '')
                <a href="{{ route('dosen.guidelines.index') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold rounded-xl transition-colors leading-4">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Daftar Dokumen Panduan & Templat -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
        @if($documents->isEmpty())
            <div class="p-8 text-center text-xs text-slate-500 border border-dashed border-slate-200 rounded-xl space-y-3">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div class="font-semibold text-slate-700 leading-5">Belum ada dokumen panduan yang sesuai dengan filter.</div>
                <p class="leading-4">Silakan ubah kata kunci pencarian atau pilih tab Semua Dokumen.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($documents as $doc)
                    @php
                        $categoryLabels = [
                            'pedoman_penelitian' => 'Pedoman Penelitian',
                            'pedoman_pengabdian' => 'Pedoman Pengabdian',
                            'proses_pengabdian' => 'Proses Pengabdian',
                            'panduan_sistem' => 'Panduan SIM P3M',
                            'panduan' => 'Panduan & Templat',
                            'sop_penelitian' => 'SOP Penelitian',
                            'sop_pengabdian' => 'SOP Pengabdian',
                            'renstra' => 'Rencana Strategis',
                            'renstra_penelitian' => 'Renstra Penelitian',
                            'renstra_pengabdian' => 'Renstra Pengabdian',
                            'roadmap' => 'Roadmap Penelitian',
                        ];
                    @endphp
                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/40 hover:border-slate-300 transition-colors flex flex-col justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="px-2 py-1 rounded-md font-semibold bg-blue-50 text-[#0B2A59] border border-blue-200">
                                    {{ $categoryLabels[$doc->kategori] ?? ucwords(str_replace('_', ' ', $doc->kategori)) }}
                                </span>
                                <span class="text-slate-500">Tahun {{ $doc->tahun ?? date('Y') }}</span>
                            </div>
                            <h2 class="text-sm font-bold text-slate-900 leading-5">{{ $doc->judul }}</h2>
                            @if($doc->deskripsi)
                                <p class="text-xs text-slate-600 leading-5">{{ $doc->deskripsi }}</p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="text-slate-500 space-x-2">
                                <span>Ukuran: <strong class="text-slate-700">{{ $doc->file_size ?? '-' }}</strong></span>
                                <span aria-hidden="true">&bull;</span>
                                <span>Diunduh {{ (int) $doc->download_count }} kali</span>
                            </div>

                            <a href="{{ route('dosen.guidelines.download', $doc) }}"
                               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($documents->hasPages())
                <div class="pt-4 border-t border-slate-100">
                    {{ $documents->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
