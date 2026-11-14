@extends('layouts.dashboard')

@section('title', 'Laporan Kegiatan: 1. Identitas Laporan - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
@php
    $finalReport = $proposal->finalReport;
    $resolvedIdentitas = $finalReport
        ? $finalReport->resolvedIdentitas($proposal)
        : [
            'jenis' => $proposal->jenis,
            'judul' => $proposal->judul,
            'abstrak' => $proposal->abstrak,
            'kata_kunci' => $proposal->kata_kunci,
            'bidang_fokus' => $proposal->bidang_fokus,
            'topik_kegiatan' => $proposal->topik_kegiatan,
            'tahun' => $proposal->tahun_anggaran,
            'lokasi_penelitian' => $proposal->lokasi_kegiatan,
        ];

    $initialStep = (int) request('sub', $currentSub ?? 1);
    if ($errors->hasAny(['jenis', 'judul', 'abstrak', 'kata_kunci', 'bidang_fokus', 'topik_kegiatan', 'tahun_anggaran', 'lokasi_kegiatan'])) {
        $initialStep = 1;
    } elseif ($errors->has('perubahan_anggota')) {
        $initialStep = 2;
    } elseif ($errors->hasAny(['file_laporan_akhir', 'ringkasan_hasil'])) {
        $initialStep = 3;
    } elseif ($errors->has('luaran')) {
        $initialStep = 4;
    } elseif ($errors->hasAny(['realisasi', 'total_realisasi_anggaran', 'file_bukti_spj'])) {
        $initialStep = 5;
    } elseif ($errors->has('pernyataan_keaslian')) {
        $initialStep = 6;
    }

    if ($initialStep < 1 || $initialStep > 6) {
        $initialStep = 1;
    }

    $stepTitles = [
        1 => '1. Identitas Laporan',
        2 => '2. Anggota',
        3 => '3. Atribut Laporan',
        4 => '4. Luaran / Capaian',
        5 => '5. Anggaran',
        6 => '6. Konfirmasi',
    ];
@endphp

<div class="space-y-6" x-data="{ step: {{ $initialStep }}, stepTitles: @js($stepTitles) }">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4 flex-wrap">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Peneliti</a>
                <span>/</span>
                <a href="{{ route('dosen.final-reports.index') }}" class="hover:text-[#0B2A59] hover:underline">Laporan Kegiatan</a>
                <span>/</span>
                <a href="{{ route('dosen.proposals.show', $proposal) }}" class="hover:text-[#0B2A59] hover:underline">{{ $proposal->kode_usulan }}</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold" x-text="stepTitles[step]">1. Identitas Laporan</span>
            </div>
            <div class="flex items-center gap-3 mt-1 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">Penyampaian Laporan Akhir Kegiatan</h1>
                <span class="px-3 py-1 rounded-full text-xs font-semibold capitalize {{ $proposal->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59] border border-blue-200' : 'bg-yellow-50 text-yellow-800 border border-yellow-200' }} leading-4">
                    {{ $proposal->jenis === 'pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian' }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1 leading-4 max-w-3xl">
                Lengkapi 6 sub menu pelaporan kegiatan: Identitas Laporan, Anggota, Atribut Laporan, Luaran / Capaian, Anggaran 100%, serta Konfirmasi penyelesaian.
            </p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.final-reports.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Daftar Laporan Kegiatan
            </a>
            <a href="{{ route('dosen.proposals.show', $proposal) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                Rincian Usulan
            </a>
        </div>
    </div>

    <!-- Stepper 6 Sub Menu Laporan Kegiatan (PRD Poin 4.5) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-2xs overflow-x-auto">
        <div class="flex items-center gap-3 min-w-max">
            @foreach([
                1 => ['title' => '1. Identitas Laporan', 'desc' => 'Jenis, judul, abstrak, lokasi'],
                2 => ['title' => '2. Anggota', 'desc' => 'Pemutakhiran susunan tim'],
                3 => ['title' => '3. Atribut Laporan', 'desc' => 'Berkas naskah PDF & intisari'],
                4 => ['title' => '4. Luaran / Capaian', 'desc' => 'Jurnal, HKI, prosiding, produk'],
                5 => ['title' => '5. Anggaran', 'desc' => 'Realisasi belanja 100% & SPJ'],
                6 => ['title' => '6. Konfirmasi', 'desc' => 'Pernyataan & pengiriman'],
            ] as $tabNum => $tabInfo)
                <button type="button"
                        @click="step = {{ $tabNum }}"
                        :class="step === {{ $tabNum }} ? 'border-[#0B2A59] bg-blue-50/70 text-[#0B2A59] ring-2 ring-[#0B2A59]/20' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        class="min-h-[44px] p-3 rounded-xl border transition-all flex items-center gap-3 text-left">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-xs flex-shrink-0 leading-4"
                         :class="step === {{ $tabNum }} ? 'bg-[#0B2A59] text-white' : 'bg-slate-200 text-slate-700'">
                        {{ $tabNum }}
                    </div>
                    <div>
                        <div class="text-xs font-bold leading-4 whitespace-nowrap" :class="step === {{ $tabNum }} ? 'text-[#0B2A59]' : 'text-slate-800'">
                            {{ $tabInfo['title'] }}
                        </div>
                        <div class="text-xs text-slate-500 leading-4 whitespace-nowrap">
                            {{ $tabInfo['desc'] }}
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('success') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-2 leading-4">
            <div class="font-bold flex items-center gap-2 text-sm leading-5">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Mohon Periksa Kembali Isian Formulir</span>
            </div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- SUB MENU 1: IDENTITAS LAPORAN (8 Isian Umum Laporan Kegiatan)            -->
    <!-- ========================================================================= -->
    <div x-show="step === 1" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="border-b border-slate-100 pb-4">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Sub Menu 1</div>
            <h2 class="text-lg font-bold text-[#0B2A59] mt-1 leading-6">1. Identitas Laporan</h2>
            <p class="text-xs text-slate-500 mt-1 leading-4">
                Berisi isian umum laporan kegiatan yang dilakukan. Seluruh isian otomatis terisi dari usulan kegiatan awal dan dapat disesuaikan sebelum melanjutkan pelaporan akhir.
            </p>
        </div>

        <form method="POST" action="{{ route('dosen.final-reports.update-identitas', $proposal) }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <!-- 1. Jenis Kegiatan (Pilihan: 1. Penelitian; 2. Pengabdian kepada Masyarakat) -->
                <div class="sm:col-span-2 space-y-2">
                    <label class="block text-xs font-bold text-slate-900 leading-4">
                        Jenis Kegiatan <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Pilih kategori utama kegiatan yang dilaporkan.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        @php $selectedJenis = old('jenis', $resolvedIdentitas['jenis']); @endphp
                        <label class="flex items-center gap-3 min-h-[44px] p-4 rounded-xl border cursor-pointer transition-colors {{ $selectedJenis === 'penelitian' ? 'border-[#0B2A59] bg-blue-50/50' : 'border-slate-200 hover:bg-slate-50' }}">
                            <input type="radio" name="jenis" value="penelitian" {{ $selectedJenis === 'penelitian' ? 'checked' : '' }} required class="text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">1) Penelitian</div>
                                <div class="text-xs text-slate-500 leading-4 mt-1">Kegiatan riset ilmiah dasar, terapan, atau pengembangan</div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 min-h-[44px] p-4 rounded-xl border cursor-pointer transition-colors {{ $selectedJenis === 'pengabdian' ? 'border-[#0B2A59] bg-blue-50/50' : 'border-slate-200 hover:bg-slate-50' }}">
                            <input type="radio" name="jenis" value="pengabdian" {{ $selectedJenis === 'pengabdian' ? 'checked' : '' }} required class="text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">2) Pengabdian kepada Masyarakat</div>
                                <div class="text-xs text-slate-500 leading-4 mt-1">Kegiatan pemberdayaan dan penerapan iptek bagi mitra masyarakat</div>
                            </div>
                        </label>
                    </div>
                    @error('jenis')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. Judul (Isian) -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="identitas_judul" class="block text-xs font-bold text-slate-900 leading-4">
                        Judul <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Judul lengkap kegiatan penelitian atau pengabdian masyarakat yang dilaksanakan.</p>
                    <input type="text"
                           id="identitas_judul"
                           name="judul"
                           value="{{ old('judul', $resolvedIdentitas['judul']) }}"
                           required
                           maxlength="500"
                           placeholder="Masukkan judul lengkap laporan kegiatan..."
                           class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                    @error('judul')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 3. Abstrak (Isian) -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="identitas_abstrak" class="block text-xs font-bold text-slate-900 leading-4">
                        Abstrak <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Uraian abstrak kegiatan yang mencakup latar belakang, metode pelaksanaan, temuan utama, serta kesimpulan.</p>
                    <textarea id="identitas_abstrak"
                              name="abstrak"
                              rows="5"
                              required
                              placeholder="Tuliskan abstrak laporan kegiatan yang telah dilaksanakan..."
                              class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 leading-5 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">{{ old('abstrak', $resolvedIdentitas['abstrak']) }}</textarea>
                    @error('abstrak')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 4. Kata kunci (Isian) -->
                <div class="space-y-2">
                    <label for="identitas_kata_kunci" class="block text-xs font-bold text-slate-900 leading-4">
                        Kata kunci <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Kata kunci utama dipisahkan tanda koma atau titik koma.</p>
                    <input type="text"
                           id="identitas_kata_kunci"
                           name="kata_kunci"
                           value="{{ old('kata_kunci', $resolvedIdentitas['kata_kunci']) }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Keselamatan Jalan, Rekayasa Lalu Lintas, Sensor Kendaraan"
                           class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                    @error('kata_kunci')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 5. Bidang fokus (Isian) -->
                <div class="space-y-2">
                    <label for="identitas_bidang_fokus" class="block text-xs font-bold text-slate-900 leading-4">
                        Bidang fokus <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Bidang fokus riset atau keahlian terapan PKTJ.</p>
                    <input type="text"
                           id="identitas_bidang_fokus"
                           name="bidang_fokus"
                           value="{{ old('bidang_fokus', $resolvedIdentitas['bidang_fokus']) }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Rekayasa Sistem Transportasi Jalan"
                           class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                    @error('bidang_fokus')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 6. Topik kegiatan -->
                <div class="space-y-2">
                    <label for="identitas_topik_kegiatan" class="block text-xs font-bold text-slate-900 leading-4">
                        Topik kegiatan <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Tema spesifik topik kegiatan yang dilaksanakan.</p>
                    <input type="text"
                           id="identitas_topik_kegiatan"
                           name="topik_kegiatan"
                           value="{{ old('topik_kegiatan', $resolvedIdentitas['topik_kegiatan']) }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Optimasi Perlengkapan Jalan Berbasis Sensor"
                           class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                    @error('topik_kegiatan')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 7. Tahun -->
                <div class="space-y-2">
                    <label for="identitas_tahun" class="block text-xs font-bold text-slate-900 leading-4">
                        Tahun <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Tahun pelaksanaan kegiatan (4 digit angka).</p>
                    <input type="number"
                           id="identitas_tahun"
                           name="tahun_anggaran"
                           value="{{ old('tahun_anggaran', $resolvedIdentitas['tahun']) }}"
                           required
                           min="2020"
                           max="2099"
                           placeholder="2026"
                           class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                    @error('tahun_anggaran')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 8. Lokasi Penelitian -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="identitas_lokasi_penelitian" class="block text-xs font-bold text-slate-900 leading-4">
                        Lokasi Penelitian <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Wilayah atau fasilitas tempat pelaksanaan penelitian / pengabdian.</p>
                    <input type="text"
                           id="identitas_lokasi_penelitian"
                           name="lokasi_kegiatan"
                           value="{{ old('lokasi_kegiatan', $resolvedIdentitas['lokasi_penelitian']) }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Kota Tegal dan Laboratorium Terpadu PKTJ"
                           class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                    @error('lokasi_kegiatan')
                        <p class="text-xs text-rose-600 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Tombol Aksi Simpan Identitas Laporan -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('dosen.final-reports.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                    Batal & Kembali
                </a>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <button type="button" @click="step = 2" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                        <span>Lanjut ke Sub Menu 2</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-xs leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>Simpan Identitas Laporan & Lanjut</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Formulir Utama Pelaporan Akhir (Sub Menu 2 s.d 6) -->
    <form method="POST" action="{{ route('dosen.proposals.final-report.store', $proposal) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- ==================== SUB MENU 2: ANGGOTA ==================== -->
        <div x-show="step === 2" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Sub Menu 2</div>
                <h2 class="text-lg font-bold text-[#0B2A59] mt-1 leading-6">2. Anggota Tim Pelaksana</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">Susunan personalia yang tercatat pada usulan kegiatan serta catatan perubahan bila terdapat penyesuaian selama pelaksanaan.</p>
            </div>

            @if($proposal->members->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($proposal->members as $member)
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-1 text-xs leading-4">
                            <div class="font-bold text-slate-900 leading-5">{{ $member->nama_anggota ?? $member->nama }}</div>
                            <div class="text-slate-600 capitalize">{{ str_replace('_', ' ', $member->peran) }}</div>
                            @if($member->nidn_nim)
                                <div class="text-slate-500">NIDN / NIM: {{ $member->nidn_nim }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="space-y-2 text-xs">
                <label for="perubahan_anggota" class="font-bold text-slate-800 leading-4 block">
                    Perubahan Susunan Anggota Peneliti (Bila Ada)
                </label>
                <p class="text-slate-500 leading-4">Hanya diisi jika terdapat pergantian atau penambahan anggota dosen/taruna selama pelaksanaan kegiatan berlangsung.</p>
                <textarea id="perubahan_anggota" name="perubahan_anggota" rows="3" class="w-full rounded-xl border border-slate-300 focus:border-[#0B2A59] focus:ring-[#0B2A59] text-xs p-3 leading-5" placeholder="Kosongkan jika susunan tim tetap sesuai usulan awal...">{{ old('perubahan_anggota', $finalReport?->perubahan_anggota) }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" @click="step = 1" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                    Kembali ke Identitas Laporan
                </button>
                <button type="button" @click="step = 3" class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                    Lanjut ke Atribut Laporan
                </button>
            </div>
        </div>

        <!-- ==================== SUB MENU 3: ATRIBUT LAPORAN ==================== -->
        <div x-show="step === 3" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Sub Menu 3</div>
                <h2 class="text-lg font-bold text-[#0B2A59] mt-1 leading-6">3. Atribut Laporan (Naskah & Ringkasan Hasil)</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">Unggah dokumen naskah laporan akhir lengkap sesuai format panduan penyusunan P3M PKTJ.</p>
            </div>

            <div class="space-y-4">
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                    <label class="block text-xs font-bold text-slate-800 leading-4">
                        Berkas Dokumen Laporan Akhir Lengkap (PDF) <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Format berkas PDF, ukuran maksimal 20 MB. Memuat halaman pengesahan, ringkasan, metodologi, hasil pembahasan, dan kesimpulan.</p>
                    <input type="file" name="file_laporan_akhir" accept=".pdf" class="w-full min-h-[44px] text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 cursor-pointer">
                    @if($finalReport?->file_laporan_akhir)
                        <div class="text-xs text-emerald-700 font-medium leading-4">
                            Berkas saat ini sudah tersimpan. Unggah berkas baru jika ingin memperbarui naskah.
                        </div>
                    @endif
                </div>

                <div class="space-y-2 text-xs">
                    <label for="ringkasan_hasil" class="font-bold text-slate-800 leading-4 block">
                        Ringkasan Hasil Kegiatan / Kesimpulan Akhir
                    </label>
                    <p class="text-slate-500 leading-4">Uraian ringkas temuan utama penelitian atau dampak penerapan pengabdian di masyarakat (maksimal 500 kata).</p>
                    <textarea id="ringkasan_hasil" name="ringkasan_hasil" rows="4" class="w-full rounded-xl border border-slate-300 focus:border-[#0B2A59] focus:ring-[#0B2A59] text-xs p-3 leading-5" placeholder="Tuliskan intisari capaian dan kesimpulan kegiatan...">{{ old('ringkasan_hasil', $finalReport?->ringkasan_hasil) }}</textarea>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" @click="step = 2" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                    Kembali ke Anggota
                </button>
                <button type="button" @click="step = 4" class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                    Lanjut ke Luaran / Capaian
                </button>
            </div>
        </div>

        <!-- ==================== SUB MENU 4: LUARAN / CAPAIAN ==================== -->
        <div x-show="step === 4" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Sub Menu 4</div>
                <h2 class="text-lg font-bold text-[#0B2A59] mt-1 leading-6">4. Pemutakhiran Luaran Akhir Definitif</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">Isi tautan publikasi naskah terbit, nomor sertifikat HKI, atau dokumentasi purwarupa fisik.</p>
            </div>

            @php $existingLuaran = $finalReport?->capaian_luaran ?? []; @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">

                <div class="p-4 rounded-xl border border-slate-200 space-y-3 bg-slate-50/40">
                    <div class="font-bold text-slate-900 leading-4">A. Publikasi Artikel Jurnal Ilmiah</div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Nama Jurnal & Akreditasi / Indeks:</label>
                        <input type="text" name="luaran[jurnal][nama_jurnal]" value="{{ old('luaran.jurnal.nama_jurnal', $existingLuaran['jurnal']['nama_jurnal'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="Contoh: Jurnal Keselamatan Transportasi Jalan (Sinta 2)">
                    </div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Tautan URL DOI Naskah Terbit:</label>
                        <input type="url" name="luaran[jurnal][doi_url]" value="{{ old('luaran.jurnal.doi_url', $existingLuaran['jurnal']['doi_url'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="https://doi.org/10.xxxx/...">
                    </div>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 space-y-3 bg-slate-50/40">
                    <div class="font-bold text-slate-900 leading-4">B. Hak Kekayaan Intelektual (HKI)</div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Jenis HKI & Judul Ciptaan/Paten:</label>
                        <input type="text" name="luaran[hki][judul_hki]" value="{{ old('luaran.hki.judul_hki', $existingLuaran['hki']['judul_hki'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="Contoh: Hak Cipta - Perangkat Lunak Pendeteksi Titik Rawan Laka">
                    </div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Nomor Permohonan / Sertifikat DJKI:</label>
                        <input type="text" name="luaran[hki][nomor_hki]" value="{{ old('luaran.hki.nomor_hki', $existingLuaran['hki']['nomor_hki'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="Contoh: EC00202612345">
                    </div>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 space-y-3 bg-slate-50/40">
                    <div class="font-bold text-slate-900 leading-4">C. Prosiding Seminar / Konferensi</div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Nama Konferensi & Penyelenggara:</label>
                        <input type="text" name="luaran[prosiding][nama_konferensi]" value="{{ old('luaran.prosiding.nama_konferensi', $existingLuaran['prosiding']['nama_konferensi'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="Contoh: Seminar Nasional Transportasi Vokasi 2026">
                    </div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Tautan Naskah Prosiding / Repositori:</label>
                        <input type="url" name="luaran[prosiding][link_prosiding]" value="{{ old('luaran.prosiding.link_prosiding', $existingLuaran['prosiding']['link_prosiding'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="https://prosiding.pktj.ac.id/...">
                    </div>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 space-y-3 bg-slate-50/40">
                    <div class="font-bold text-slate-900 leading-4">D. Purwarupa Fisik / Rekayasa Sistem</div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Spesifikasi Singkat & Wujud Hasil:</label>
                        <input type="text" name="luaran[produk][spesifikasi]" value="{{ old('luaran.produk.spesifikasi', $existingLuaran['produk']['spesifikasi'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="Contoh: Sensor Ultrasonik Terkalibrasi dengan Layar Display">
                    </div>
                    <div class="space-y-1">
                        <label class="text-slate-600 block leading-4">Tautan Dokumentasi Video / Foto Pengujian:</label>
                        <input type="url" name="luaran[produk][link_dokumentasi]" value="{{ old('luaran.produk.link_dokumentasi', $existingLuaran['produk']['link_dokumentasi'] ?? '') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="https://drive.google.com/...">
                    </div>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" @click="step = 3" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                    Kembali ke Atribut Laporan
                </button>
                <button type="button" @click="step = 5" class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                    Lanjut ke Anggaran
                </button>
            </div>
        </div>

        <!-- ==================== SUB MENU 5: ANGGARAN (REALISASI SERAPAN 100%) ==================== -->
        <div x-show="step === 5" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Sub Menu 5</div>
                <h2 class="text-lg font-bold text-[#0B2A59] mt-1 leading-6">Pembukuan Realisasi Serapan Anggaran Biaya (100%)</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">Isi nominal realisasi belanja dan catatan peruntukan sesuai pos Rencana Anggaran Biaya (RAB) awal.</p>
            </div>

            @if($proposal->budgets->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                                <th class="py-3 px-4">Kategori Belanja</th>
                                <th class="py-3 px-4">Uraian Kebutuhan</th>
                                <th class="py-3 px-4 text-right">Rencana Usulan</th>
                                <th class="py-3 px-4 text-right w-44">Realisasi (Rp)</th>
                                <th class="py-3 px-4 w-56">Catatan Bukti / Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($proposal->budgets as $index => $budget)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-3 px-4 font-semibold text-slate-700 capitalize whitespace-nowrap">
                                        <input type="hidden" name="realisasi[{{ $index }}][kategori]" value="{{ $budget->kategori_belanja }}">
                                        {{ str_replace('_', ' ', $budget->kategori_belanja) }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-800">
                                        <input type="hidden" name="realisasi[{{ $index }}][uraian]" value="{{ $budget->uraian }}">
                                        <input type="hidden" name="realisasi[{{ $index }}][anggaran_usulan]" value="{{ $budget->total_harga }}">
                                        {{ $budget->uraian }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-medium text-slate-900 whitespace-nowrap">
                                        Rp {{ number_format($budget->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="py-2 px-4 text-right">
                                        <input type="number" name="realisasi[{{ $index }}][realisasi]" value="{{ old('realisasi.' . $index . '.realisasi', $budget->total_harga) }}" min="0" step="1000" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-right text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
                                    </td>
                                    <td class="py-2 px-4">
                                        <input type="text" name="realisasi[{{ $index }}][keterangan]" value="{{ old('realisasi.' . $index . '.keterangan', 'Sesuai nota kuitansi') }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]" placeholder="Keterangan nota/SPJ">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="space-y-3 text-xs">
                    <p class="text-slate-600 leading-4">Rincian pos belanja belum terdata secara otomatis. Silakan masukkan total realisasi anggaran:</p>
                    <div class="w-full max-w-sm">
                        <label class="block font-bold text-slate-800 mb-2 leading-4">Total Serapan Anggaran (Rp)</label>
                        <input type="number" name="total_realisasi_anggaran" value="{{ old('total_realisasi_anggaran', $finalReport?->total_realisasi_anggaran ?? $proposal->total_anggaran) }}" min="0" step="1000" class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2 focus:border-[#0B2A59] focus:ring-[#0B2A59]">
                    </div>
                </div>
            @endif

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                <label class="block text-xs font-bold text-slate-800 leading-4">
                    Berkas Rekapitulasi SPJ / Bukti Belanja Sah (PDF / ZIP)
                </label>
                <p class="text-xs text-slate-500 leading-4">Lampirkan bundel pindaian kuitansi, nota pembelian bahan, tiket perjalanan, dan daftar hadir/honorarium (maksimal 20 MB).</p>
                <input type="file" name="file_bukti_spj" accept=".pdf,.zip,.rar" class="w-full min-h-[44px] text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 cursor-pointer">
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" @click="step = 4" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                    Kembali ke Luaran / Capaian
                </button>
                <button type="button" @click="step = 6" class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                    Lanjut ke Konfirmasi
                </button>
            </div>
        </div>

        <!-- ==================== SUB MENU 6: KONFIRMASI ==================== -->
        <div x-show="step === 6" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500 leading-4">Sub Menu 6</div>
                <h2 class="text-lg font-bold text-[#0B2A59] mt-1 leading-6">6. Konfirmasi & Pernyataan Tanggung Jawab Mutlak</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">Periksa kembali ringkasan identitas laporan dan nyatakan persetujuan sebelum mengirimkan berkas akhir ke P3M.</p>
            </div>

            <!-- Ringkasan Identitas Laporan Saat Ini -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs leading-4">
                <div>
                    <span class="text-slate-500 block">Jenis Kegiatan:</span>
                    <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['jenis'] === 'pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Bidang Fokus:</span>
                    <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['bidang_fokus'] ?: '-' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Tahun & Lokasi:</span>
                    <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['tahun'] }} &bull; {{ $resolvedIdentitas['lokasi_penelitian'] ?: '-' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Topik Kegiatan:</span>
                    <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['topik_kegiatan'] ?: '-' }}</strong>
                </div>
                <div class="sm:col-span-2 lg:col-span-4 border-t border-slate-200 pt-3">
                    <span class="text-slate-500 block">Judul Laporan:</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $resolvedIdentitas['judul'] }}</strong>
                </div>
            </div>

            <div>
                <label class="flex items-start gap-3 p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 cursor-pointer min-h-[44px]">
                    <input type="checkbox" name="pernyataan_keaslian" value="1" class="mt-1 text-emerald-700 focus:ring-emerald-700 rounded">
                    <span class="text-xs text-slate-800 leading-5">
                        <strong>Pernyataan Pertanggungjawaban:</strong> Saya menyatakan bahwa naskah laporan akhir ini disusun dengan menjunjung tinggi kode etik akademik, bebas dari fabrikasi data dan plagiarisme, serta seluruh pembukuan realisasi belanja 100% didukung dengan bukti pengeluaran sah yang siap diperiksa oleh auditor kelembagaan.
                    </span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <button type="button" @click="step = 5" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                    Kembali ke Anggaran
                </button>
                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4">
                    Kirimkan Laporan Akhir ke P3M
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
