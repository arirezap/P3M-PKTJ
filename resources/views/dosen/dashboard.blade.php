@extends('layouts.dashboard')

@section('title', 'Beranda Peneliti')
@section('portal_name', 'Portal Dosen & Peneliti SIM P3M')

@section('content')
<div class="space-y-6">

    <!-- Sambutan Peneliti & Tombol Aksi Utama -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-start gap-4">
            <div class="w-16 h-16 rounded-2xl bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xl flex-shrink-0">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-wider text-yellow-700 leading-4">Dosen / Peneliti PKTJ</p>
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">{{ $user->name }}</h1>
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600 leading-4">
                    <span>NIDN/NIP: <strong class="text-slate-800">{{ $user->nidn_nip ?? '-' }}</strong></span>
                    <span aria-hidden="true">&bull;</span>
                    <span>Prodi: <strong class="text-slate-800">{{ $user->prodi ? trim(($user->prodi->jenjang ? $user->prodi->jenjang . ' ' : '') . $user->prodi->kode_prodi . ' - ' . $user->prodi->nama_prodi) : '-' }}</strong></span>
                    @if($user->sinta_id)
                        <span aria-hidden="true">&bull;</span>
                        <span class="text-[#0B2A59] font-semibold">SINTA ID: {{ $user->sinta_id }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <a href="{{ route('dosen.activities.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors leading-4 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                <span>Usulan &amp; Kegiatan Saya</span>
            </a>
            @if($proposalWindow['open'] ?? true)
                <a href="{{ route('dosen.proposals.create') }}"
                   class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-xs leading-4 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#0B2A59]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Buat Usulan Baru</span>
                </a>
            @else
                <span title="{{ $proposalWindow['message'] ?? 'Periode pengajuan Proposal sedang ditutup' }}"
                      class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-500 bg-slate-200 border border-slate-300 cursor-not-allowed leading-4 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>Pengajuan Proposal Ditutup</span>
                </span>
            @endif
        </div>
    </div>

    @if(! empty($activePeriod))
        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-[#0B2A59] leading-6">
                        Pengumuman Periode Hibah Aktif: {{ $activePeriod->nama_periode }} (TA {{ $activePeriod->tahun_anggaran }})
                    </h2>
                    @if($activePeriod->pengumuman)
                        <p class="text-xs text-slate-600 mt-1 leading-5">{{ $activePeriod->pengumuman }}</p>
                    @endif
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0B2A59] border border-blue-200 self-start sm:self-auto leading-4">
                    Periode Aktif
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                @foreach([
                    ['title' => '1. Pengajuan Proposal', 'win' => $proposalWindow],
                    ['title' => '2. Pelaporan Monev', 'win' => $monevWindow],
                    ['title' => '3. Laporan Akhir', 'win' => $laporanWindow],
                ] as $item)
                    @php
                        $w = $item['win'];
                        $badgeCls = $w['open']
                            ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                            : ($w['status'] === 'upcoming' ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-rose-50 text-rose-800 border-rose-200');
                    @endphp
                    <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-slate-800 leading-4">{{ $item['title'] }}</span>
                            <span class="px-2 py-1 rounded-full text-xs font-bold border leading-4 {{ $badgeCls }}">{{ $w['status_label'] }}</span>
                        </div>
                        <p class="text-slate-600 leading-4">{{ $w['message'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Ringkasan Statistik Kinerja Peneliti -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4 block">Total Pengajuan Usulan</span>
            <div class="text-3xl font-extrabold text-[#0B2A59] leading-8">{{ $stats['total_usulan'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Seluruh riwayat kegiatan</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4 block">Draf Usulan</span>
            <div class="text-3xl font-extrabold text-amber-700 leading-8">{{ $stats['draft'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Belum dikirim ke P3M</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4 block">Sedang Diproses / Dinilai</span>
            <div class="text-3xl font-extrabold text-blue-800 leading-8">{{ $stats['diajukan'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Verifikasi, Penilaian, &amp; Revisi</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4 block">Lolos &amp; Pelaksanaan</span>
            <div class="text-3xl font-extrabold text-emerald-700 leading-8">{{ $stats['diterima'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Monev, Laporan, &amp; Arsip</div>
        </div>
    </div>

    <!-- Pengingat Tugas Mendesak & Peran Ganda -->
    @if($urgentTasks['total_tindak_lanjut'] > 0 || $pendingReviewerCount > 0)
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">Pengingat Tindak Lanjut</h2>
                    <p class="text-xs text-slate-500 leading-4">Daftar tugas aktif yang memerlukan perhatian Anda saat ini.</p>
                </div>
                <a href="{{ route('dosen.activities.index') }}" class="inline-flex items-center gap-1 min-h-[44px] px-3 rounded-xl text-xs font-semibold text-[#0B2A59] hover:bg-slate-100 transition-colors leading-4">
                    <span>Lihat Semua Kegiatan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @if($urgentTasks['revisi_proposal'] > 0)
                    <a href="{{ route('dosen.activities.index', ['fase' => 'revisi']) }}"
                       class="p-4 rounded-xl bg-rose-50 border border-rose-200 hover:border-rose-300 transition-colors flex flex-col justify-between gap-2 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600">
                        <span class="text-xs font-bold text-rose-900 leading-4">Revisi Proposal</span>
                        <span class="text-xl font-extrabold text-rose-800 leading-6">{{ $urgentTasks['revisi_proposal'] }} Usulan</span>
                        <span class="text-xs text-rose-700 leading-4">Segera unggah perbaikan naskah</span>
                    </a>
                @endif

                @if($urgentTasks['perlu_monev'] > 0)
                    <a href="{{ route('dosen.activities.index', ['fase' => 'monev']) }}"
                       class="p-4 rounded-xl bg-amber-50 border border-amber-200 hover:border-amber-300 transition-colors flex flex-col justify-between gap-2 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-600">
                        <span class="text-xs font-bold text-amber-900 leading-4">Pengisian Monev</span>
                        <span class="text-xl font-extrabold text-amber-800 leading-6">{{ $urgentTasks['perlu_monev'] }} Kegiatan</span>
                        <span class="text-xs text-amber-800 leading-4">Menunggu laporan kemajuan</span>
                    </a>
                @endif

                @if($urgentTasks['perlu_laporan'] > 0)
                    <a href="{{ route('dosen.activities.index', ['fase' => 'laporan']) }}"
                       class="p-4 rounded-xl bg-blue-50 border border-blue-200 hover:border-blue-300 transition-colors flex flex-col justify-between gap-2 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                        <span class="text-xs font-bold text-[#0B2A59] leading-4">Laporan Kegiatan</span>
                        <span class="text-xl font-extrabold text-[#0B2A59] leading-6">{{ $urgentTasks['perlu_laporan'] }} Kegiatan</span>
                        <span class="text-xs text-blue-800 leading-4">Menunggu laporan akhir atau revisi</span>
                    </a>
                @endif

                @if($pendingReviewerCount > 0)
                    <a href="{{ route('role.switch', 'reviewer') }}"
                       class="p-4 rounded-xl bg-slate-50 border border-slate-300 hover:border-[#0B2A59] transition-colors flex flex-col justify-between gap-2 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                        <span class="text-xs font-bold text-slate-900 leading-4">Tugas Penilai (Reviewer)</span>
                        <span class="text-xl font-extrabold text-[#0B2A59] leading-6">{{ $pendingReviewerCount }} Penugasan</span>
                        <span class="text-xs text-slate-600 leading-4">Buka Portal Penilai</span>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- Pratinjau Usulan & Kegiatan Terbaru -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs p-6 space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">
                    @if($selectedTab === 'penelitian')
                        Usulan Penelitian Terbaru
                    @elseif($selectedTab === 'pengabdian')
                        Usulan Pengabdian Terbaru
                    @else
                        Usulan &amp; Kegiatan Terbaru
                    @endif
                </h2>
                <p class="text-xs text-slate-500 leading-4">Menampilkan hingga 6 kegiatan terkini. Gunakan halaman Usulan &amp; Kegiatan Saya untuk filter lengkap.</p>
            </div>

            <!-- Tab Bidang Seragam -->
            <div class="inline-flex flex-wrap p-1 bg-slate-100 rounded-xl border border-slate-200 gap-1 text-xs font-medium">
                <a href="{{ route('dosen.dashboard', ['tab' => 'semua']) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] {{ $selectedTab === 'semua' ? 'bg-[#0B2A59] text-white font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                    <span>Semua</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $selectedTab === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $tabCounts['semua'] }}</span>
                </a>
                <a href="{{ route('dosen.dashboard', ['tab' => 'penelitian']) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] {{ $selectedTab === 'penelitian' ? 'bg-[#0B2A59] text-white font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                    <span>Penelitian</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $selectedTab === 'penelitian' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $tabCounts['penelitian'] }}</span>
                </a>
                <a href="{{ route('dosen.dashboard', ['tab' => 'pengabdian']) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] {{ $selectedTab === 'pengabdian' ? 'bg-[#0B2A59] text-white font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                    <span>Pengabdian</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $selectedTab === 'pengabdian' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $tabCounts['pengabdian'] }}</span>
                </a>
            </div>
        </div>

        @if($proposals->isEmpty())
            <div class="p-8 text-center text-xs text-slate-500 border border-dashed border-slate-200 rounded-xl space-y-3">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="font-semibold text-slate-700 leading-5">Belum ada usulan pada kategori ini.</div>
                <p class="leading-4">Mulai pengajuan penelitian atau pengabdian melalui tombol Buat Usulan Baru.</p>
                <div class="pt-2">
                    <a href="{{ route('dosen.proposals.create') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold transition-colors">
                        Buat Usulan Baru
                    </a>
                </div>
            </div>
        @else
            <!-- Tampilan Kartu Mobile -->
            <div class="space-y-3 md:hidden">
                @foreach($proposals as $prop)
                    @php
                        $badgeClasses = match($prop->status) {
                            'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'diajukan' => 'bg-blue-50 text-blue-800 border-blue-200',
                            'verifikasi_administrasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                            'sedang_direview' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'revisi' => 'bg-rose-50 text-rose-800 border-rose-200',
                            'diterima', 'pelaksanaan', 'laporan_akhir', 'archive' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                        $statusLabels = [
                            'draft' => 'Draf Usulan',
                            'diajukan' => 'Diajukan',
                            'verifikasi_administrasi' => 'Verifikasi Administrasi',
                            'sedang_direview' => 'Sedang Dinilai',
                            'revisi' => 'Perlu Revisi',
                            'diterima' => 'Diterima',
                            'pelaksanaan' => 'Pelaksanaan',
                            'laporan_akhir' => 'Laporan Akhir',
                            'archive' => 'Selesai (Arsip)',
                            'ditolak' => 'Belum Lolos',
                        ];
                    @endphp
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#0B2A59]">{{ $prop->kode_usulan }}</span>
                            <span class="px-2 py-1 rounded-full text-[10px] font-semibold border {{ $badgeClasses }}">
                                {{ $statusLabels[$prop->status] ?? ucfirst($prop->status) }}
                            </span>
                        </div>
                        <div class="font-semibold text-slate-900 leading-5">{{ $prop->judul }}</div>
                        <div class="flex flex-wrap items-center gap-2 text-slate-600">
                            <span class="capitalize font-semibold">{{ $prop->jenis }}</span>
                            <span aria-hidden="true">&bull;</span>
                            <span>TA {{ $prop->tahun_anggaran }}</span>
                            <span aria-hidden="true">&bull;</span>
                            <span class="font-semibold text-slate-800">Rp {{ number_format($prop->total_anggaran, 0, ',', '.') }}</span>
                        </div>
                        @php
                            $quickAction = $prop->quickActionForResearcher();
                        @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <a href="{{ $quickAction['url'] }}"
                               class="w-full inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl font-semibold transition-colors {{ $quickAction['style'] }}">
                                {{ $quickAction['label'] }}
                            </a>
                            <a href="{{ route('dosen.proposals.show', $prop) }}"
                               class="w-full inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#0B2A59] border border-slate-200 font-semibold transition-colors">
                                Ruang Kerja
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Tabel Tablet & Desktop -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4">Kode Usulan</th>
                            <th class="py-3 px-4">Judul &amp; Skema</th>
                            <th class="py-3 px-4">Bidang</th>
                            <th class="py-3 px-4">Tahun</th>
                            <th class="py-3 px-4">Anggaran (RAB)</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proposals as $prop)
                            @php
                                $badgeClasses = match($prop->status) {
                                    'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    'diajukan' => 'bg-blue-50 text-blue-800 border-blue-200',
                                    'verifikasi_administrasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                    'sedang_direview' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'revisi' => 'bg-rose-50 text-rose-800 border-rose-200',
                                    'diterima', 'pelaksanaan', 'laporan_akhir', 'archive' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                                $statusLabels = [
                                    'draft' => 'Draf Usulan',
                                    'diajukan' => 'Diajukan',
                                    'verifikasi_administrasi' => 'Verifikasi Administrasi',
                                    'sedang_direview' => 'Sedang Dinilai',
                                    'revisi' => 'Perlu Revisi',
                                    'diterima' => 'Diterima',
                                    'pelaksanaan' => 'Pelaksanaan',
                                    'laporan_akhir' => 'Laporan Akhir',
                                    'archive' => 'Selesai (Arsip)',
                                    'ditolak' => 'Belum Lolos',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-4 font-bold text-[#0B2A59] whitespace-nowrap">{{ $prop->kode_usulan }}</td>
                                <td class="py-4 px-4 font-medium text-slate-900 max-w-xs">
                                    <div class="line-clamp-2 leading-5">{{ $prop->judul }}</div>
                                    <div class="text-xs text-slate-500 mt-1 leading-4">{{ $prop->skema }}</div>
                                </td>
                                <td class="py-4 px-4 capitalize whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-bold uppercase tracking-wider {{ $prop->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59]' : 'bg-amber-50 text-amber-800' }}">
                                        {{ $prop->jenis }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">{{ $prop->tahun_anggaran }}</td>
                                <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">Rp {{ number_format($prop->total_anggaran, 0, ',', '.') }}</td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClasses }} leading-4">
                                        {{ $statusLabels[$prop->status] ?? ucfirst($prop->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    @php
                                        $quickAction = $prop->quickActionForResearcher();
                                    @endphp
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if($quickAction['label'] !== 'Buka Ruang Kerja')
                                            <a href="{{ $quickAction['url'] }}"
                                               class="inline-flex items-center min-h-[44px] px-3 rounded-xl text-xs font-semibold leading-4 {{ $quickAction['style'] }}">
                                                {{ $quickAction['label'] }}
                                            </a>
                                        @endif
                                        <a href="{{ route('dosen.proposals.show', $prop) }}" class="inline-flex items-center gap-1 min-h-[44px] px-3 rounded-xl text-[#0B2A59] hover:bg-slate-100 font-semibold leading-4">
                                            <span>Buka Usulan</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <a href="{{ route('dosen.activities.index', ['tab' => $selectedTab]) }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#0B2A59] text-xs font-semibold transition-colors leading-4">
                    <span>Kelola Semua di Usulan &amp; Kegiatan Saya</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
