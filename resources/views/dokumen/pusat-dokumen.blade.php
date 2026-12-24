@extends('layouts.public')

@section('title', 'Pusat Dokumen - P3M Politeknik Keselamatan Transportasi Jalan')
@section('meta_description', 'Pusat Dokumen terpadu P3M PKTJ: Rencana Strategis (Renstra), Roadmap Penelitian, Panduan dan Pedoman Tridharma, serta Standar Operasional Prosedur (SOP).')

@section('content')
@php
    $initialUrl = ($initialPreviewDoc && $initialPreviewDoc->file_path) ? asset('storage/' . $initialPreviewDoc->file_path) : '';
    $initialDownloadUrl = $initialPreviewDoc ? route('documents.download', $initialPreviewDoc) : '';
    $initialTitle = $initialPreviewDoc ? $initialPreviewDoc->judul : 'Belum ada dokumen terpilih';
    $initialYear = $initialPreviewDoc ? ($initialPreviewDoc->tahun ?? '-') : '-';
@endphp

<main class="flex-1 bg-slate-50"
      x-data="{
          previewTitle: @js($initialTitle),
          previewUrl: @js($initialUrl),
          previewDownloadUrl: @js($initialDownloadUrl),
          previewYear: @js($initialYear),
          selectPreview(title, url, downloadUrl, year) {
              this.previewTitle = title;
              this.previewUrl = url;
              this.previewDownloadUrl = downloadUrl;
              this.previewYear = year || '-';
              const el = document.getElementById('pdf-preview-panel');
              if (el) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
      }">

    <!-- Hero & Statistik -->
    <section class="bg-white border-b border-slate-200 py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('beranda') }}" class="hover:text-[#0B2A59] transition-colors">Beranda</a>
                <span>/</span>
                <span class="font-semibold text-[#0B2A59]">Pusat Dokumen</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-3xl space-y-2">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0B2A59] tracking-tight leading-8 sm:leading-10">
                        Pusat Dokumen P3M PKTJ
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 leading-6">
                        Akses terpadu Rencana Strategis (Renstra), Roadmap Penelitian, Panduan &amp; Pedoman Mutu Tridharma, serta Standar Operasional Prosedur (SOP) Penelitian dan Pengabdian kepada Masyarakat.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-3 flex-shrink-0">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center">
                        <div class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7">{{ $stats['total_dokumen'] }}</div>
                        <div class="text-xs font-medium text-slate-500 mt-1 leading-4">Total Dokumen</div>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center">
                        <div class="text-xl sm:text-2xl font-bold text-emerald-700 leading-7">{{ $stats['total_unduhan'] }}</div>
                        <div class="text-xs font-medium text-slate-500 mt-1 leading-4">Total Unduhan</div>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center">
                        <div class="text-xl sm:text-2xl font-bold text-amber-600 leading-7">{{ $stats['tahun_terkini'] }}</div>
                        <div class="text-xs font-medium text-slate-500 mt-1 leading-4">Edisi Terkini</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tab Navigasi & Pencarian -->
    <section class="bg-white border-b border-slate-200 sticky top-20 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <nav class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0 text-xs font-semibold" aria-label="Kategori Pusat Dokumen">
                    <a href="{{ route('pusat-dokumen.index', array_filter(['tab' => 'semua', 'q' => $searchQuery])) }}"
                       class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl whitespace-nowrap transition-colors {{ $activeTab === 'semua' ? 'bg-[#0B2A59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>Semua Dokumen</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $activeTab === 'semua' ? 'bg-white/20 text-white' : 'bg-white text-slate-700' }}">{{ $tabCounts['semua'] }}</span>
                    </a>

                    <a href="{{ route('pusat-dokumen.index', array_filter(['tab' => 'renstra_roadmap', 'q' => $searchQuery])) }}"
                       class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl whitespace-nowrap transition-colors {{ $activeTab === 'renstra_roadmap' ? 'bg-[#0B2A59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>Renstra &amp; Roadmap</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $activeTab === 'renstra_roadmap' ? 'bg-white/20 text-white' : 'bg-white text-slate-700' }}">{{ $tabCounts['renstra_roadmap'] }}</span>
                    </a>

                    <a href="{{ route('pusat-dokumen.index', array_filter(['tab' => 'panduan', 'q' => $searchQuery])) }}"
                       class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl whitespace-nowrap transition-colors {{ $activeTab === 'panduan' ? 'bg-[#0B2A59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>Panduan &amp; Pedoman</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $activeTab === 'panduan' ? 'bg-white/20 text-white' : 'bg-white text-slate-700' }}">{{ $tabCounts['panduan'] }}</span>
                    </a>

                    <a href="{{ route('pusat-dokumen.index', array_filter(['tab' => 'sop_penelitian', 'q' => $searchQuery])) }}"
                       class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl whitespace-nowrap transition-colors {{ in_array($activeTab, ['sop_penelitian', 'sop'], true) ? 'bg-[#0B2A59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>SOP Penelitian</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ in_array($activeTab, ['sop_penelitian', 'sop'], true) ? 'bg-white/20 text-white' : 'bg-white text-slate-700' }}">{{ $tabCounts['sop_penelitian'] }}</span>
                    </a>

                    <a href="{{ route('pusat-dokumen.index', array_filter(['tab' => 'sop_pengabdian', 'q' => $searchQuery])) }}"
                       class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl whitespace-nowrap transition-colors {{ $activeTab === 'sop_pengabdian' ? 'bg-[#0B2A59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>SOP Pengabdian</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $activeTab === 'sop_pengabdian' ? 'bg-white/20 text-white' : 'bg-white text-slate-700' }}">{{ $tabCounts['sop_pengabdian'] }}</span>
                    </a>
                </nav>

                <!-- Form Pencarian -->
                <form method="GET" action="{{ route('pusat-dokumen.index') }}" class="flex items-center gap-2 w-full lg:w-auto lg:min-w-[320px]">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    @if($selectedKategori !== 'semua')
                        <input type="hidden" name="kategori" value="{{ $selectedKategori }}">
                    @endif
                    <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari judul atau tahun dokumen..."
                           class="w-full min-h-[44px] px-4 text-xs border border-slate-300 rounded-xl focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    <button type="submit" class="min-h-[44px] px-4 bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold rounded-xl whitespace-nowrap">
                        Cari
                    </button>
                    @if($searchQuery !== '')
                        <a href="{{ route('pusat-dokumen.index', ['tab' => $activeTab]) }}" class="min-h-[44px] px-3 border border-slate-300 text-slate-700 text-xs font-medium rounded-xl hover:bg-slate-50 inline-flex items-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            @if($activeTab === 'panduan')
                <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 text-xs">
                    <span class="text-slate-500 font-semibold">Saring Kategori:</span>
                    @foreach([
                        'semua' => 'Semua Panduan',
                        'pedoman_penelitian' => 'Pedoman Penelitian',
                        'pedoman_pengabdian' => 'Pedoman Pengabdian',
                        'proses_pengabdian' => 'Proses Pengabdian',
                        'panduan_sistem' => 'Panduan SIM P3M',
                    ] as $katKey => $katLabel)
                        <a href="{{ route('pusat-dokumen.index', array_filter(['tab' => 'panduan', 'kategori' => $katKey, 'q' => $searchQuery])) }}"
                           class="min-h-[44px] px-3 inline-flex items-center rounded-xl border font-medium transition-colors {{ $selectedKategori === $katKey ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                            {{ $katLabel }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Konten Utama: Daftar Dokumen & Pratinjau PDF di Layar -->
    <section class="py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <!-- Panel Pratinjau PDF di Layar -->
            <div id="pdf-preview-panel" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block leading-4">Pratinjau Dokumen di Layar</span>
                        <h2 class="text-base sm:text-lg font-bold text-[#0B2A59] leading-6" x-text="previewTitle">{{ $initialTitle }}</h2>
                        <span class="text-xs text-slate-500 block leading-4">Tahun / Periode: <strong x-text="previewYear">{{ $initialYear }}</strong></span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 flex-shrink-0" x-show="previewUrl">
                        <a :href="previewUrl" target="_blank" rel="noopener noreferrer"
                           class="min-h-[44px] px-4 inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-[#0B2A59] hover:bg-slate-50">
                            <span>Buka di Tab Baru</span>
                        </a>
                        <a :href="previewDownloadUrl"
                           class="min-h-[44px] px-4 inline-flex items-center gap-2 rounded-xl bg-[#0B2A59] text-white text-xs font-semibold hover:bg-blue-900">
                            <span>Unduh Berkas PDF</span>
                        </a>
                    </div>
                </div>

                <div class="p-4 bg-slate-100">
                    <template x-if="previewUrl">
                        <iframe :src="previewUrl" title="Pratinjau Dokumen PDF P3M PKTJ" class="w-full h-[460px] sm:h-[560px] rounded-xl border border-slate-200 bg-white"></iframe>
                    </template>
                    <template x-if="!previewUrl">
                        <div class="p-10 rounded-xl border border-dashed border-slate-300 bg-white text-center text-xs text-slate-500">
                            Pilih salah satu dokumen pada daftar di bawah untuk melihat pratinjau PDF di layar atau mengunduh berkas.
                        </div>
                    </template>
                </div>
            </div>

            <!-- Seksi Khusus Tab Renstra & Roadmap -->
            @if($activeTab === 'renstra_roadmap')
                <div class="space-y-6">
                    <h2 class="text-xl font-bold text-[#0B2A59] leading-7">Dokumen Rencana Strategis &amp; Roadmap Penelitian</h2>

                    @if(!empty($renstraSettings['renstra_title']) || !empty($roadmapSettings['roadmap_title']))
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if(!empty($renstraSettings['renstra_title']) || !empty($renstraSettings['renstra_custom_html']))
                                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-2">
                                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">{{ $renstraSettings['renstra_title'] ?? 'Rencana Strategis P3M PKTJ' }}</h3>
                                    @if(!empty($renstraSettings['renstra_lead']))
                                        <p class="text-xs text-slate-600 leading-5">{{ $renstraSettings['renstra_lead'] }}</p>
                                    @endif
                                    @if(!empty($renstraSettings['renstra_custom_html']))
                                        <div class="prose prose-sm max-w-none text-xs text-slate-700 pt-2">{!! $renstraSettings['renstra_custom_html'] !!}</div>
                                    @endif
                                </div>
                            @endif

                            @if(!empty($roadmapSettings['roadmap_title']) || !empty($roadmapSettings['roadmap_custom_html']))
                                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-2">
                                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">{{ $roadmapSettings['roadmap_title'] ?? 'Roadmap Penelitian PKTJ' }}</h3>
                                    @if(!empty($roadmapSettings['roadmap_lead']))
                                        <p class="text-xs text-slate-600 leading-5">{{ $roadmapSettings['roadmap_lead'] }}</p>
                                    @endif
                                    @if(!empty($roadmapSettings['roadmap_custom_html']))
                                        <div class="prose prose-sm max-w-none text-xs text-slate-700 pt-2">{!! $roadmapSettings['roadmap_custom_html'] !!}</div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach([
                            ['doc' => $renstraPenelitian, 'fallbackTitle' => 'Dokumen Rencana Strategis Penelitian 2026-2031', 'desc' => 'Arah kebijakan dan target riset terapan keselamatan transportasi jalan PKTJ.'],
                            ['doc' => $renstraPengabdian, 'fallbackTitle' => 'Dokumen Rencana Strategis Pengabdian Kepada Masyarakat', 'desc' => 'Kebijakan strategis program kemitraan dan pemberdayaan masyarakat PKTJ.'],
                            ['doc' => $roadmapDokumen, 'fallbackTitle' => 'Roadmap Penelitian Keselamatan Transportasi Terpadu', 'desc' => 'Peta jalan riset unggulan PKTJ jangka menengah dan panjang.'],
                        ] as $item)
                            @php $d = $item['doc']; @endphp
                            <article class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <span class="text-xs font-bold text-slate-500">{{ $d?->tahun ?? '2026 - 2031' }}</span>
                                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">{{ $d?->judul ?? $item['fallbackTitle'] }}</h3>
                                    <p class="text-xs text-slate-600 leading-5">{{ $d?->deskripsi ?? $item['desc'] }}</p>
                                </div>
                                @if($d)
                                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2">
                                        @if($d->file_path)
                                            <button type="button"
                                                    @click="selectPreview(@js($d->judul), @js(asset('storage/' . $d->file_path)), @js(route('documents.download', $d)), @js($d->tahun ?? '-'))"
                                                    class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-[#0B2A59] hover:bg-slate-50">
                                                Pratinjau PDF
                                            </button>
                                        @endif
                                        <a href="{{ route('documents.download', $d) }}"
                                           class="min-h-[44px] px-4 inline-flex items-center rounded-xl bg-[#0B2A59] text-white text-xs font-semibold hover:bg-blue-900">
                                            Unduh Berkas PDF
                                        </a>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Seksi Khusus Tab SOP -->
            @if(in_array($activeTab, ['sop_penelitian', 'sop_pengabdian', 'sop'], true))
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @if($activeTab === 'sop_penelitian' || $activeTab === 'sop')
                        <div class="space-y-4">
                            <h2 class="text-xl font-bold text-[#0B2A59] leading-7">SOP Bidang Penelitian</h2>
                            @forelse($sopPenelitian as $doc)
                                <article class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="space-y-1">
                                            <h3 class="text-sm font-bold text-slate-900 leading-5">{{ $doc->judul }}</h3>
                                            <p class="text-xs text-slate-600 leading-4">{{ $doc->deskripsi ?? '-' }}</p>
                                            <span class="text-xs text-slate-400 block">Tahun {{ $doc->tahun ?? '-' }} &bull; {{ $doc->download_count }} unduhan</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
                                        @if($doc->file_path)
                                            <button type="button"
                                                    @click="selectPreview(@js($doc->judul), @js(asset('storage/' . $doc->file_path)), @js(route('documents.download', $doc)), @js($doc->tahun ?? '-'))"
                                                    class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-[#0B2A59] hover:bg-slate-50">
                                                Pratinjau PDF
                                            </button>
                                        @endif
                                        <a href="{{ route('documents.download', $doc) }}"
                                           class="min-h-[44px] px-4 inline-flex items-center rounded-xl bg-[#0B2A59] text-white text-xs font-semibold hover:bg-blue-900">
                                            Unduh Berkas PDF
                                        </a>
                                    </div>
                                </article>
                            @empty
                                <div class="p-6 bg-white border border-slate-200 rounded-2xl text-xs text-slate-500">Belum ada SOP Bidang Penelitian yang sesuai.</div>
                            @endforelse
                        </div>
                    @endif

                    @if($activeTab === 'sop_pengabdian' || $activeTab === 'sop')
                        <div class="space-y-4">
                            <h2 class="text-xl font-bold text-[#0B2A59] leading-7">SOP Bidang Pengabdian kepada Masyarakat</h2>
                            @forelse($sopPengabdian as $doc)
                                <article class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-3">
                                    <div class="space-y-1">
                                        <h3 class="text-sm font-bold text-slate-900 leading-5">{{ $doc->judul }}</h3>
                                        <p class="text-xs text-slate-600 leading-4">{{ $doc->deskripsi ?? '-' }}</p>
                                        <span class="text-xs text-slate-400 block">Tahun {{ $doc->tahun ?? '-' }} &bull; {{ $doc->download_count }} unduhan</span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
                                        @if($doc->file_path)
                                            <button type="button"
                                                    @click="selectPreview(@js($doc->judul), @js(asset('storage/' . $doc->file_path)), @js(route('documents.download', $doc)), @js($doc->tahun ?? '-'))"
                                                    class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-[#0B2A59] hover:bg-slate-50">
                                                Pratinjau PDF
                                            </button>
                                        @endif
                                        <a href="{{ route('documents.download', $doc) }}"
                                           class="min-h-[44px] px-4 inline-flex items-center rounded-xl bg-[#0B2A59] text-white text-xs font-semibold hover:bg-blue-900">
                                            Unduh Berkas PDF
                                        </a>
                                    </div>
                                </article>
                            @empty
                                <div class="p-6 bg-white border border-slate-200 rounded-2xl text-xs text-slate-500">Belum ada SOP Bidang Pengabdian yang sesuai.</div>
                            @endforelse
                        </div>
                    @endif
                </div>
            @else
                <!-- Daftar Dokumen Umum (Semua / Panduan / Renstra & Roadmap) -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-[#0B2A59] leading-7">
                            @if($activeTab === 'panduan')
                                Daftar Panduan &amp; Pedoman Mutu Tridharma
                            @elseif($activeTab === 'renstra_roadmap')
                                Arsip Dokumen Perencanaan Strategis
                            @else
                                Seluruh Dokumen P3M PKTJ
                            @endif
                        </h2>
                        <span class="text-xs text-slate-500">Menampilkan {{ $documents->count() }} dari {{ $documents->total() }} dokumen</span>
                    </div>

                    @if($documents->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($documents as $doc)
                                <article class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between space-y-4">
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between gap-2 text-xs">
                                            <span class="px-2 py-1 rounded bg-blue-50 text-[#0B2A59] font-semibold">
                                                {{ ucwords(str_replace('_', ' ', $doc->kategori)) }}
                                            </span>
                                            <span class="text-slate-500">{{ $doc->tahun ?? '-' }}</span>
                                        </div>
                                        <h3 class="text-sm font-bold text-slate-900 leading-5">{{ $doc->judul }}</h3>
                                        <p class="text-xs text-slate-600 leading-5 line-clamp-3">{{ $doc->deskripsi ?? 'Dokumen kelembagaan P3M Politeknik Keselamatan Transportasi Jalan.' }}</p>
                                    </div>

                                    <div class="pt-3 border-t border-slate-100 space-y-3">
                                        <div class="flex items-center justify-between text-xs text-slate-500">
                                            <span>Ukuran: {{ $doc->file_size ?? 'PDF' }}</span>
                                            <span>{{ $doc->download_count }} unduhan</span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if($doc->file_path)
                                                <button type="button"
                                                        @click="selectPreview(@js($doc->judul), @js(asset('storage/' . $doc->file_path)), @js(route('documents.download', $doc)), @js($doc->tahun ?? '-'))"
                                                        class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-[#0B2A59] hover:bg-slate-50">
                                                    Pratinjau PDF
                                                </button>
                                            @endif
                                            <a href="{{ route('documents.download', $doc) }}"
                                               class="min-h-[44px] px-4 inline-flex items-center rounded-xl bg-[#0B2A59] text-white text-xs font-semibold hover:bg-blue-900">
                                                Unduh Berkas PDF
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        @if($documents->hasPages())
                            <div class="pt-4">
                                {{ $documents->links() }}
                            </div>
                        @endif
                    @else
                        <div class="p-10 bg-white border border-slate-200 rounded-2xl text-center text-xs text-slate-500">
                            Belum ada dokumen yang sesuai dengan filter atau kata kunci pencarian.
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </section>
</main>
@endsection
