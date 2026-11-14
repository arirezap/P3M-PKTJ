@extends('layouts.admin')

@section('title', 'CMS Dokumen & SOP')
@section('breadcrumb', 'CMS Portal Publik / Dokumen & SOP')

@section('content')
<div class="space-y-6">
    
    <!-- Header Modul & Tombol Tambah -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-[#0B2A59] leading-7">Kelola Dokumen Regulasi, Renstra & SOP</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">Unggah dan kelola dokumen panduan yang dapat diunduh civitas akademika di pusat unduhan portal publik.</p>
        </div>
        <div>
            <a href="{{ route('admin.documents.create') }}" 
               class="inline-flex items-center justify-center h-11 px-5 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-all duration-150 shadow-sm active:scale-[0.98] leading-4">
                <span>+ Unggah Dokumen Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu Metrik Ringkasan Dokumen (Strict 4px Spatial Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block leading-4">Total Dokumen</span>
                <span class="text-2xl font-bold text-[#0B2A59] mt-1 block leading-8">{{ $stats['total'] }}</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0B2A59] flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block leading-4">4 Pedoman Pokok</span>
                <span class="text-2xl font-bold text-emerald-600 mt-1 block leading-8">{{ $stats['pedoman'] }}</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block leading-4">Dokumen SOP</span>
                <span class="text-2xl font-bold text-amber-600 mt-1 block leading-8">{{ $stats['sop'] }}</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block leading-4">Total Unduhan</span>
                <span class="text-2xl font-bold text-slate-800 mt-1 block leading-8">{{ number_format($stats['total_unduhan'], 0, ',', '.') }}</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            </div>
        </div>
    </div>

    <!-- Tab Navigasi Cepat Kategori Dokumen -->
    <div class="flex items-center gap-2 flex-wrap">
        <a href="{{ route('admin.documents.index', array_merge(request()->except('kategori', 'page'))) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all leading-4 {{ !request('kategori') || request('kategori') === 'semua' ? 'bg-[#0B2A59] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>Semua Dokumen</span>
            <span class="px-2 py-1 rounded-full text-xs {{ !request('kategori') || request('kategori') === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $stats['total'] }}</span>
        </a>

        <a href="{{ route('admin.documents.index', array_merge(request()->except('page'), ['kategori' => 'pedoman_pokok'])) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all leading-4 {{ request('kategori') === 'pedoman_pokok' ? 'bg-[#0B2A59] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>4 Pedoman Pokok</span>
            <span class="px-2 py-1 rounded-full text-xs {{ request('kategori') === 'pedoman_pokok' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $stats['pedoman'] }}</span>
        </a>

        <a href="{{ route('admin.documents.index', array_merge(request()->except('page'), ['kategori' => 'sop'])) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all leading-4 {{ in_array(request('kategori'), ['sop', 'sop_penelitian', 'sop_pengabdian']) ? 'bg-[#0B2A59] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>SOP Penelitian & PkM</span>
            <span class="px-2 py-1 rounded-full text-xs {{ in_array(request('kategori'), ['sop', 'sop_penelitian', 'sop_pengabdian']) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $stats['sop'] }}</span>
        </a>

        <a href="{{ route('admin.documents.index', array_merge(request()->except('page'), ['kategori' => 'renstra_roadmap'])) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all leading-4 {{ request('kategori') === 'renstra_roadmap' ? 'bg-[#0B2A59] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>Renstra & Roadmap</span>
            <span class="px-2 py-1 rounded-full text-xs {{ request('kategori') === 'renstra_roadmap' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $stats['renstra'] }}</span>
        </a>
    </div>

    @if(in_array(request('kategori'), ['sop', 'sop_penelitian', 'sop_pengabdian']))
        <!-- Sub-Filter Pemisah Baku SOP Penelitian vs SOP Pengabdian -->
        <div class="flex flex-wrap items-center gap-2 p-3 bg-slate-100/80 rounded-xl border border-slate-200">
            <span class="text-xs font-bold text-slate-600 mr-2 leading-4">Pemisah Kategori SOP:</span>
            <a href="{{ route('admin.documents.index', array_merge(request()->except('page'), ['kategori' => 'sop'])) }}"
               class="px-3 py-2 rounded-lg text-xs font-bold transition-colors leading-4 {{ request('kategori') === 'sop' ? 'bg-slate-800 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                Semua SOP ({{ $stats['sop'] }})
            </a>
            <a href="{{ route('admin.documents.index', array_merge(request()->except('page'), ['kategori' => 'sop_penelitian'])) }}"
               class="px-3 py-2 rounded-lg text-xs font-bold transition-colors inline-flex items-center gap-2 leading-4 {{ request('kategori') === 'sop_penelitian' ? 'bg-[#0B2A59] text-white shadow-xs' : 'bg-blue-50 border border-blue-200 text-[#0B2A59] hover:bg-blue-100' }}">
                <span class="w-2 h-2 rounded-full {{ request('kategori') === 'sop_penelitian' ? 'bg-blue-300' : 'bg-blue-600' }}"></span>
                <span>SOP Bidang Penelitian ({{ $stats['sop_penelitian'] }})</span>
            </a>
            <a href="{{ route('admin.documents.index', array_merge(request()->except('page'), ['kategori' => 'sop_pengabdian'])) }}"
               class="px-3 py-2 rounded-lg text-xs font-bold transition-colors inline-flex items-center gap-2 leading-4 {{ request('kategori') === 'sop_pengabdian' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-emerald-50 border border-emerald-200 text-emerald-800 hover:bg-emerald-100' }}">
                <span class="w-2 h-2 rounded-full {{ request('kategori') === 'sop_pengabdian' ? 'bg-emerald-300' : 'bg-emerald-600' }}"></span>
                <span>SOP Bidang Pengabdian ({{ $stats['sop_pengabdian'] }})</span>
            </a>
        </div>
    @endif

    <!-- Filter & Pencarian -->
    <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.documents.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Kategori Dokumen</label>
                <select name="kategori" onchange="this.form.submit()" class="w-full h-10 border-slate-300 rounded-lg text-xs leading-4">
                    <option value="semua" {{ request('kategori') == 'semua' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="pedoman_pokok" {{ request('kategori') == 'pedoman_pokok' ? 'selected' : '' }}>-- Kelompok 4 Pedoman Pokok --</option>
                    <option value="pedoman_penelitian" {{ request('kategori') == 'pedoman_penelitian' ? 'selected' : '' }}>Pedoman Penelitian & SDM</option>
                    <option value="pedoman_pengabdian" {{ request('kategori') == 'pedoman_pengabdian' ? 'selected' : '' }}>Pedoman Pengabdian & Kepakaran</option>
                    <option value="proses_pengabdian" {{ request('kategori') == 'proses_pengabdian' ? 'selected' : '' }}>Proses Pengabdian kepada Masyarakat</option>
                    <option value="panduan_sistem" {{ request('kategori') == 'panduan_sistem' ? 'selected' : '' }}>Buku Panduan SIM P3M</option>
                    <option value="sop" {{ request('kategori') == 'sop' ? 'selected' : '' }}>-- Kelompok SOP --</option>
                    <option value="sop_penelitian" {{ request('kategori') == 'sop_penelitian' ? 'selected' : '' }}>SOP Penelitian</option>
                    <option value="sop_pengabdian" {{ request('kategori') == 'sop_pengabdian' ? 'selected' : '' }}>SOP Pengabdian</option>
                    <option value="renstra_roadmap" {{ request('kategori') == 'renstra_roadmap' ? 'selected' : '' }}>-- Kelompok Renstra & Roadmap --</option>
                    <option value="renstra_penelitian" {{ request('kategori') == 'renstra_penelitian' ? 'selected' : '' }}>Renstra Penelitian (2026-2031)</option>
                    <option value="renstra_pengabdian" {{ request('kategori') == 'renstra_pengabdian' ? 'selected' : '' }}>Renstra Pengabdian kepada Masyarakat</option>
                    <option value="renstra" {{ request('kategori') == 'renstra' ? 'selected' : '' }}>Rencana Strategis (Renstra) Umum</option>
                    <option value="roadmap" {{ request('kategori') == 'roadmap' ? 'selected' : '' }}>Roadmap Penelitian</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Cari Judul Dokumen</label>
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci judul berkas..." class="w-full h-10 border-slate-300 rounded-lg text-xs leading-4">
                    <button type="submit" class="h-10 px-4 bg-slate-800 text-white text-xs font-semibold rounded-lg hover:bg-slate-700 leading-4">Cari</button>
                    @if(request()->hasAny(['kategori', 'search']))
                        <a href="{{ route('admin.documents.index') }}" class="h-10 px-3 border border-slate-300 text-slate-600 text-xs font-medium rounded-lg hover:bg-slate-50 flex items-center leading-4">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data Dokumen -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4">Nama Dokumen</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Tahun</th>
                        <th class="py-3 px-4">Ukuran File</th>
                        <th class="py-3 px-4">Berkas</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 max-w-sm">
                                <div class="font-bold text-slate-900 leading-5">{{ $doc->judul }}</div>
                                <div class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $doc->deskripsi ?? 'Tanpa keterangan' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $badgeClass = match($doc->kategori) {
                                        'pedoman_penelitian' => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
                                        'pedoman_pengabdian' => 'bg-teal-100 text-teal-800 border border-teal-200',
                                        'proses_pengabdian' => 'bg-teal-100 text-teal-800 border border-teal-200',
                                        'panduan_sistem', 'panduan' => 'bg-sky-100 text-sky-800 border border-sky-200',
                                        'sop_penelitian' => 'bg-blue-100 text-[#0B2A59] border border-blue-200',
                                        'sop_pengabdian' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                                        default => 'bg-slate-100 text-slate-800 border border-slate-200',
                                    };
                                    $kategoriLabel = match($doc->kategori) {
                                        'pedoman_penelitian' => 'Pedoman Penelitian & SDM',
                                        'pedoman_pengabdian' => 'Pedoman PkM & Kepakaran',
                                        'proses_pengabdian' => 'Proses PkM',
                                        'panduan_sistem', 'panduan' => 'Panduan SIM P3M',
                                        'sop_penelitian' => 'SOP Penelitian',
                                        'sop_pengabdian' => 'SOP Pengabdian',
                                        'renstra_penelitian' => 'Renstra Penelitian',
                                        'renstra_pengabdian' => 'Renstra Pengabdian',
                                        'renstra' => 'Renstra P3M',
                                        'roadmap' => 'Roadmap Riset',
                                        default => ucwords(str_replace('_', ' ', $doc->kategori)),
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $badgeClass }}">
                                    {{ $kategoriLabel }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $doc->tahun ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-500 font-medium">{{ $doc->file_size ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-[#0B2A59] hover:underline font-semibold leading-4">
                                    <span>Unduh File</span>
                                    <span>↗</span>
                                </a>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.documents.edit', $doc) }}" class="h-8 px-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold inline-flex items-center transition-colors leading-4">Ubah</a>
                                    <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas dokumen ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 px-3 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold inline-flex items-center transition-colors leading-4">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400 text-xs">
                                Belum ada berkas dokumen yang diunggah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $documents->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
