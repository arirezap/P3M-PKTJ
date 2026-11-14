@extends('layouts.dashboard')

@section('title', 'Instrumen Pemantauan dan Evaluasi (Monev) - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6" x-data="{ step: {{ (int) request('sub', 1) }}, konfirmasiChoice: '{{ old('konfirmasi', $proposal->monev?->konfirmasi_hasil ?? 'setuju') }}' }">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Usulan</a>
                <span>/</span>
                <a href="{{ route('dosen.monev.index') }}" class="hover:text-[#0B2A59] hover:underline">Monev</a>
                <span>/</span>
                <span class="text-slate-500">{{ $proposal->kode_usulan }}</span>
                <span>/</span>
                <span class="text-slate-700 font-semibold" x-text="step === 1 ? '1. Identitas Laporan Monev' : (step === 2 ? '2. Laporan Monev' : '3. Konfirmasi')">1. Identitas Laporan Monev</span>
            </div>
            <div class="flex items-center gap-3 mt-1 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">Instrumen Pemantauan dan Evaluasi (Monev)</h1>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $proposal->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59] border border-blue-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }} leading-4">
                    {{ $proposal->jenis }}
                </span>
                <span class="text-xs text-slate-500 leading-4">T.A. {{ $proposal->tahun_anggaran }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1 leading-4 max-w-3xl">{{ $proposal->judul }}</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.monev.index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Daftar Monev</span>
            </a>
            <a href="{{ route('dosen.proposals.show', $proposal) }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                Detail Usulan
            </a>
        </div>
    </div>

    <!-- Stepper 3 Sub-Menu Monev (PDF Hal. 7-8 & 12) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-2xs overflow-x-auto">
        <div class="flex items-center gap-3 min-w-max">
            
            <!-- Tab 1: Identitas Laporan Monev -->
            <button type="button" @click="step = 1"
                    :class="step === 1 ? 'border-[#0B2A59] bg-blue-50/70 text-[#0B2A59] ring-2 ring-[#0B2A59]/20' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                    class="p-3.5 rounded-xl border transition-all flex items-center gap-3 text-left">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs flex-shrink-0"
                     :class="step === 1 ? 'bg-[#0B2A59] text-white shadow-2xs' : 'bg-slate-200 text-slate-700'">
                    1
                </div>
                <div>
                    <div class="text-xs font-bold leading-4 whitespace-nowrap" :class="step === 1 ? 'text-[#0B2A59]' : 'text-slate-800'">
                        1. Identitas Laporan Monev
                    </div>
                    <div class="text-[11px] text-slate-400 leading-3 whitespace-nowrap mt-0.5">
                        Jenis, judul, bidang fokus, lokasi
                    </div>
                </div>
            </button>

            <!-- Tab 2: Laporan Monev -->
            <button type="button" @click="step = 2"
                    :class="step === 2 ? 'border-[#0B2A59] bg-blue-50/70 text-[#0B2A59] ring-2 ring-[#0B2A59]/20' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                    class="p-3.5 rounded-xl border transition-all flex items-center gap-3 text-left">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs flex-shrink-0"
                     :class="step === 2 ? 'bg-[#0B2A59] text-white shadow-2xs' : 'bg-slate-200 text-slate-700'">
                    2
                </div>
                <div>
                    <div class="text-xs font-bold leading-4 whitespace-nowrap" :class="step === 2 ? 'text-[#0B2A59]' : 'text-slate-800'">
                        2. Laporan Monev
                    </div>
                    <div class="text-[11px] text-slate-400 leading-3 whitespace-nowrap mt-0.5">
                        7 PG capaian, 7 butir evaluasi & bukti luaran
                    </div>
                </div>
            </button>

            <!-- Tab 3: Konfirmasi -->
            <button type="button" @click="step = 3"
                    :class="step === 3 ? 'border-[#0B2A59] bg-blue-50/70 text-[#0B2A59] ring-2 ring-[#0B2A59]/20' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                    class="p-3.5 rounded-xl border transition-all flex items-center gap-3 text-left">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs flex-shrink-0"
                     :class="step === 3 ? 'bg-[#0B2A59] text-white shadow-2xs' : 'bg-slate-200 text-slate-700'">
                    3
                </div>
                <div>
                    <div class="text-xs font-bold leading-4 whitespace-nowrap" :class="step === 3 ? 'text-[#0B2A59]' : 'text-slate-800'">
                        3. Konfirmasi
                    </div>
                    <div class="text-[11px] text-slate-400 leading-3 whitespace-nowrap mt-0.5">
                        Persetujuan integritas & penyelesaian
                    </div>
                </div>
            </button>

        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('success') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs leading-5 space-y-1.5 shadow-2xs">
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

    <!-- Formulir Utama Monev -->
    <form method="POST" action="{{ route('dosen.monev.store', $proposal) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- ========================================================================= -->
        <!-- SUB MENU 1: IDENTITAS LAPORAN MONEV (PDF Hal. 7-8 & 12)                   -->
        <!-- ========================================================================= -->
        <div x-show="step === 1" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
            
            <div class="border-b border-slate-100 pb-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sub Menu 1</div>
                <h2 class="text-lg font-bold text-[#0B2A59] mt-0.5 leading-6">1. Identitas Laporan Monev</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">
                    Berisi isian umum identitas usulan monev kegiatan ilmiah yang telah lolos pendanaan. Data di bawah ini terisi otomatis dari usulan proposal awal dan dapat disempurnakan jika ada penyesuaian pelaksanaan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <!-- 1. Jenis Kegiatan (Pilihan: 1. Penelitian, 2. Pengabdian kepada Masyarakat) -->
                <div class="sm:col-span-2 space-y-2">
                    <label class="block text-xs font-bold text-slate-900 leading-4">
                        Jenis Kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Pilih jenis skema kegiatan ilmiah yang sedang dipantau.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors {{ old('jenis', $proposal->jenis) === 'penelitian' ? 'border-[#0B2A59] bg-blue-50/50' : 'border-slate-200 hover:bg-slate-50' }}">
                            <input type="radio" name="jenis" value="penelitian" {{ old('jenis', $proposal->jenis) === 'penelitian' ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">1) Penelitian</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Riset ilmiah dasar, terapan, atau pengembangan vokasi</div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors {{ old('jenis', $proposal->jenis) === 'pengabdian' ? 'border-[#0B2A59] bg-blue-50/50' : 'border-slate-200 hover:bg-slate-50' }}">
                            <input type="radio" name="jenis" value="pengabdian" {{ old('jenis', $proposal->jenis) === 'pengabdian' ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">2) Pengabdian kepada Masyarakat</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Penerapan iptek dan pemberdayaan masyarakat mitra</div>
                            </div>
                        </label>
                    </div>
                    @error('jenis')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. Judul Kegiatan (Isian) -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="judul" class="block text-xs font-bold text-slate-900 leading-4">
                        Judul <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Judul lengkap kegiatan penelitian atau pengabdian masyarakat yang didanai.</p>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           value="{{ old('judul', $proposal->judul) }}" 
                           required 
                           maxlength="500"
                           placeholder="Contoh: Analisis Efektivitas Marka Kejut Terhadap Penurunan Kecepatan Kendaraan Pada Ruas Jalan Nasional..."
                           class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">
                    @error('judul')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 3. Ringkasan (Isian) -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="ringkasan" class="block text-xs font-bold text-slate-900 leading-4">
                        Ringkasan <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Uraian ringkas intisari kegiatan ilmiah, urgensi, metode, dan capaian antara pelaksanaan.</p>
                    <textarea id="ringkasan" 
                              name="ringkasan" 
                              rows="4" 
                              required 
                              placeholder="Tuliskan ringkasan usulan dan progres kemajuan kegiatan..."
                              class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">{{ old('ringkasan', $proposal->abstrak) }}</textarea>
                    @error('ringkasan')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 4. Kata Kunci (Isian) -->
                <div class="space-y-2">
                    <label for="kata_kunci" class="block text-xs font-bold text-slate-900 leading-4">
                        Kata kunci <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Kata kunci utama dipisahkan dengan koma atau titik koma.</p>
                    <input type="text" 
                           id="kata_kunci" 
                           name="kata_kunci" 
                           value="{{ old('kata_kunci', $proposal->kata_kunci) }}" 
                           required 
                           maxlength="255"
                           placeholder="Contoh: Keselamatan Jalan, Kecepatan Kendaraan, Marka Kejut"
                           class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">
                    @error('kata_kunci')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 5. Bidang Fokus (Isian) -->
                <div class="space-y-2">
                    <label for="bidang_fokus" class="block text-xs font-bold text-slate-900 leading-4">
                        Bidang fokus <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Bidang fokus riset prioritas atau peminatan keahlian.</p>
                    <input type="text" 
                           id="bidang_fokus" 
                           name="bidang_fokus" 
                           value="{{ old('bidang_fokus', $proposal->bidang_fokus) }}" 
                           required 
                           maxlength="255"
                           placeholder="Contoh: Keselamatan dan Rekayasa Transportasi Jalan"
                           class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">
                    @error('bidang_fokus')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 6. Topik Kegiatan (Isian) -->
                <div class="space-y-2">
                    <label for="topik_kegiatan" class="block text-xs font-bold text-slate-900 leading-4">
                        Topik kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Topik spesifik tema kegiatan pelaksanaan.</p>
                    <input type="text" 
                           id="topik_kegiatan" 
                           name="topik_kegiatan" 
                           value="{{ old('topik_kegiatan', $proposal->topik_kegiatan) }}" 
                           required 
                           maxlength="255"
                           placeholder="Contoh: Pengujian Kinerja Fasilitas Perlengkapan Jalan Vokasi"
                           class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">
                    @error('topik_kegiatan')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 7. Tahun (Isian) -->
                <div class="space-y-2">
                    <label for="tahun_anggaran" class="block text-xs font-bold text-slate-900 leading-4">
                        Tahun <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Tahun anggaran pelaksanaan kegiatan.</p>
                    <input type="number" 
                           id="tahun_anggaran" 
                           name="tahun_anggaran" 
                           value="{{ old('tahun_anggaran', $proposal->tahun_anggaran) }}" 
                           required 
                           min="2020" 
                           max="2099"
                           placeholder="2026"
                           class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">
                    @error('tahun_anggaran')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 8. Lokasi Penelitian (Isian) -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="lokasi_kegiatan" class="block text-xs font-bold text-slate-900 leading-4">
                        Lokasi Penelitian <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">Wilayah administratif atau lokasi tempat pengambilan data lapangan.</p>
                    <input type="text" 
                           id="lokasi_kegiatan" 
                           name="lokasi_kegiatan" 
                           value="{{ old('lokasi_kegiatan', $proposal->lokasi_kegiatan) }}" 
                           required 
                           maxlength="255"
                           placeholder="Contoh: Ruas Jalan Lingkar Kota Tegal dan Laboratorium Otomotif PKTJ"
                           class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">
                    @error('lokasi_kegiatan')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Tombol Aksi Simpan Identitas & Lanjut -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('dosen.monev.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center h-11 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                    Batal & Kembali
                </a>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <button type="button" @click="step = 2" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                        <span>Lanjut ke Sub Menu 2</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <button type="submit" formaction="{{ route('dosen.monev.update-identitas', $proposal) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-xs leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>Simpan Identitas & Lanjut</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- SUB MENU 2: LAPORAN MONEV (PDF Hal. 8 & PRD Poin 4.3)                     -->
        <!-- ========================================================================= -->
        <div x-show="step === 2" class="space-y-6">

            <!-- Bagian A: 7 Butir Pilihan Ganda Capaian Kinerja -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
                <div class="border-b border-slate-100 pb-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sub Menu 2: Laporan Monev</div>
                    <h2 class="text-lg font-bold text-[#0B2A59] mt-0.5 leading-6">Pertanyaan Pilihan Ganda Capaian Penelitian</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">7 Butir Indikator Capaian Kinerja: Pelaporan monev dilakukan langsung melalui sistem informasi dengan menjawab pertanyaan pilihan ganda yang tersedia.</p>
                </div>

                <div class="space-y-6">

                    <!-- 1.) Capaian Penelitian -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            1.) Capaian Penelitian <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Tingkat ketercapaian pelaksanaan metodologi dan tahapan kegiatan utama riset di lapangan.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach([
                                '25%' => '25% (Tahap awal persiapan & kajian teori)',
                                '50%' => '50% (Pengujian lapangan / eksperimen lab)',
                                '75%' => '75% (Analisis data dan kompilasi hasil)',
                                '100%' => '100% (Seluruh pengujian selesai)'
                            ] as $val => $label)
                                <label class="flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors">
                                    <input type="radio" name="capaian_penelitian" value="{{ $val }}" required {{ old('capaian_penelitian', $proposal->monev?->capaian_penelitian) === $val ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                    <span class="font-medium text-slate-800 leading-4">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2.) Publikasi Ilmiah -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            2.) Publikasi Ilmiah <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Status luaran publikasi naskah artikel ilmiah pada jurnal nasional terakreditasi atau jurnal internasional.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach([
                                'Belum Ada' => 'Belum Ada (Dalam penulisan draf)',
                                'Draf Artikel' => 'Draf Artikel Lengkap',
                                'Submitted' => 'Submitted / Under Review',
                                'Accepted/Published' => 'Accepted / Published'
                            ] as $val => $label)
                                <label class="flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors">
                                    <input type="radio" name="publikasi_ilmiah" value="{{ $val }}" required {{ old('publikasi_ilmiah', $proposal->monev?->publikasi_ilmiah) === $val ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                    <span class="font-medium text-slate-800 leading-4">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 3.) Sebagai pemakalah dalam pertemuan ilmiah -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            3.) Sebagai pemakalah dalam pertemuan ilmiah <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Keikutsertaan diseminasi hasil kegiatan sebagai narasumber/pemakalah pada forum seminar ilmiah.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach([
                                'Belum Ada' => 'Belum Ada (Belum mendaftar)',
                                'Draf Makalah' => 'Draf Makalah Siap',
                                'Terdaftar' => 'Terdaftar Peserta / LoA',
                                'Sudah Presentasi' => 'Sudah Dipresentasikan'
                            ] as $val => $label)
                                <label class="flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors">
                                    <input type="radio" name="pemakalah_ilmiah" value="{{ $val }}" required {{ old('pemakalah_ilmiah', $proposal->monev?->pemakalah_ilmiah) === $val ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                    <span class="font-medium text-slate-800 leading-4">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 4.) Hak Kekayaan Intelektual -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            4.) Hak Kekayaan Intelektual <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Status perlindungan kekayaan intelektual (Paten, Hak Cipta, Desain Industri) atas temuan kegiatan.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach([
                                'Tidak Ditargetkan' => 'Tidak Ditargetkan',
                                'Draf Dokumen' => 'Draf Deskripsi Siap',
                                'Terdaftar' => 'Telah Didaftarkan ke DJKI',
                                'Granted/Sertifikat' => 'Granted / Terbit Sertifikat'
                            ] as $val => $label)
                                <label class="flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors">
                                    <input type="radio" name="hki" value="{{ $val }}" required {{ old('hki', $proposal->monev?->hki) === $val ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                    <span class="font-medium text-slate-800 leading-4">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 5.) Teknologi Tepat Guna -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            5.) Teknologi Tepat Guna <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Penerapan teknologi tepat guna (TTG) aplikatif yang bermanfaat langsung pada sektor transportasi atau masyarakat.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach([
                                'Tidak Ada' => 'Tidak Ada / Tidak Ditargetkan',
                                'Desain Konseptual' => 'Tahap Desain Konseptual',
                                'Uji Coba Lapangan' => 'Dalam Uji Coba Terbatas',
                                'Diterapkan Penuh' => 'Telah Diadopsi Pengguna'
                            ] as $val => $label)
                                <label class="flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors">
                                    <input type="radio" name="teknologi_tepat_guna" value="{{ $val }}" required {{ old('teknologi_tepat_guna', $proposal->monev?->teknologi_tepat_guna) === $val ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                    <span class="font-medium text-slate-800 leading-4">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 6.) Produk/model/purwarupa/desain/Karya seni/rekayasa sosial -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            6.) Produk/model/purwarupa/desain/Karya seni/rekayasa sosial <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Wujud fisik luaran berupa instrumen alat, benda uji, prototipe fungsional, atau model rekayasa keselamatan jalan.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach([
                                'Belum Ada' => 'Belum Ada / Non-Fisik',
                                'Desain Prototipe' => 'Desain / Model Skala Kecil',
                                'Purwarupa Uji' => 'Purwarupa Siap Diuji',
                                'Produk Jadi' => 'Produk Jadi Terverifikasi'
                            ] as $val => $label)
                                <label class="flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors">
                                    <input type="radio" name="produk_purwarupa" value="{{ $val }}" required {{ old('produk_purwarupa', $proposal->monev?->produk_purwarupa) === $val ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                    <span class="font-medium text-slate-800 leading-4">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 7.) Buku ajar -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            7.) Buku ajar <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Pemanfaatan temuan riset/PkM ke dalam buku ajar, modul praktikum taruna, atau buku monograf ber-ISBN.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach([
                                'Belum Ada' => 'Belum Ada / Tidak Ditargetkan',
                                'Draf Bahan Ajar' => 'Draf Bab Buku / Modul',
                                'Proses Editing' => 'Proses Tata Letak & ISBN',
                                'Terbit ISBN' => 'Sudah Diterbitkan Ber-ISBN'
                            ] as $val => $label)
                                <label class="flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors">
                                    <input type="radio" name="buku_ajar" value="{{ $val }}" required {{ old('buku_ajar', $proposal->monev?->buku_ajar) === $val ? 'checked' : '' }} class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                    <span class="font-medium text-slate-800 leading-4">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

            <!-- Bagian B: 7 Butir Evaluasi Pelaksanaan Kegiatan (Pertanyaan Esai 8 s.d 14) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
                <div class="border-b border-slate-100 pb-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sub Menu 2: Laporan Monev</div>
                    <h2 class="text-lg font-bold text-[#0B2A59] mt-0.5 leading-6">Pertanyaan Esai Evaluasi Pelaksanaan Kegiatan</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">7 Butir Evaluasi Pelaksanaan Kegiatan: Jawab secara lugas dan komprehensif pertanyaan esai pelaksanaan kegiatan berikut berdasarkan fakta lapangan.</p>
                </div>

                <div class="space-y-6">

                    <!-- 8.) Uraikan kegiatan penelitian yang sudah dilaksanakan sampai dengan saat ini -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <label for="kegiatan_terlaksana" class="font-bold text-xs text-slate-900 leading-4 block">
                            8.) Uraikan kegiatan penelitian yang sudah dilaksanakan sampai dengan saat ini <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Tuliskan tahapan-tahapan yang sudah berhasil dirampungkan oleh tim pelaksana.</p>
                        <textarea id="kegiatan_terlaksana" name="kegiatan_terlaksana" rows="3" required class="w-full rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] text-xs p-3 bg-white" placeholder="Uraikan tahapan riset yang telah berjalan, seperti studi literatur, penyiapan alat, survei lapangan...">{{ old('kegiatan_terlaksana', $proposal->monev?->kegiatan_terlaksana) }}</textarea>
                    </div>

                    <!-- 9.) Kesesuaian Waktu Penelitian (berikan alasan bila tidak sesuai) -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <label for="kesesuaian_waktu" class="font-bold text-xs text-slate-900 leading-4 block">
                            9.) Kesesuaian Waktu Penelitian (berikan alasan bila tidak sesuai) <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Jelaskan ketepatan jadwal pelaksanaan terhadap matriks jadwal awal kegiatan.</p>
                        <textarea id="kesesuaian_waktu" name="kesesuaian_waktu" rows="3" required class="w-full rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] text-xs p-3 bg-white" placeholder="Jelaskan apakah tahapan berjalan sesuai jadwal atau terdapat pergeseran waktu dan alasannya...">{{ old('kesesuaian_waktu', $proposal->monev?->kesesuaian_waktu) }}</textarea>
                    </div>

                    <!-- 10.) Kesesuaian Metode atau Rancangan Penelitian (berikan alasan bila tidak sesuai) -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <label for="kesesuaian_metode" class="font-bold text-xs text-slate-900 leading-4 block">
                            10.) Kesesuaian Metode atau Rancangan Penelitian (berikan alasan bila tidak sesuai) <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Uraikan penerapan metodologi dan alasan jika terdapat penyesuaian/modifikasi rancangan di lapangan.</p>
                        <textarea id="kesesuaian_metode" name="kesesuaian_metode" rows="3" required class="w-full rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] text-xs p-3 bg-white" placeholder="Uraikan penerapan metode riset dan penyesuaian instrumen di lapangan bila ada...">{{ old('kesesuaian_metode', $proposal->monev?->kesesuaian_metode) }}</textarea>
                    </div>

                    <!-- 11.) Kesesuaian Personalia (berikan alasan bila tidak sesuai) -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <label for="kesesuaian_personalia" class="font-bold text-xs text-slate-900 leading-4 block">
                            11.) Kesesuaian Personalia (berikan alasan bila tidak sesuai) <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Jelaskan keterlibatan aktif ketua tim, anggota dosen internal/eksternal, serta peran taruna PKTJ yang dilibatkan.</p>
                        <textarea id="kesesuaian_personalia" name="kesesuaian_personalia" rows="3" required class="w-full rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] text-xs p-3 bg-white" placeholder="Jelaskan kontribusi aktif personalia pelaksana dan pembagian tugas lapangan...">{{ old('kesesuaian_personalia', $proposal->monev?->kesesuaian_personalia) }}</textarea>
                    </div>

                    <!-- 12.) Kesesuaiaan Anggaran/ Biaya Penelitian (berikan alasan bila tidak sesuai) -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <label for="kesesuaian_anggaran" class="font-bold text-xs text-slate-900 leading-4 block">
                            12.) Kesesuaiaan Anggaran/ Biaya Penelitian (berikan alasan bila tidak sesuai) <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Uraikan serapan realisasi belanja (bahan, honor, perjalanan, sewa) terhadap rencana anggaran biaya (RAB).</p>
                        <textarea id="kesesuaian_anggaran" name="kesesuaian_anggaran" rows="3" required class="w-full rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] text-xs p-3 bg-white" placeholder="Uraikan realisasi penggunaan anggaran termin awal serta kendala serapan biaya bila ada...">{{ old('kesesuaian_anggaran', $proposal->monev?->kesesuaian_anggaran) }}</textarea>
                    </div>

                    <!-- 13.) Kesesuaian Sarana dan Prasarana (berikan alasan bila tidak sesuai) -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <label for="kesesuaian_sarpras" class="font-bold text-xs text-slate-900 leading-4 block">
                            13.) Kesesuaian Sarana dan Prasarana (berikan alasan bila tidak sesuai) <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Jelaskan dukungan fasilitas laboratorium pengujian PKTJ, ketersediaan sarpras mitra, atau kendala fasilitas.</p>
                        <textarea id="kesesuaian_sarpras" name="kesesuaian_sarpras" rows="3" required class="w-full rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] text-xs p-3 bg-white" placeholder="Jelaskan ketersediaan fasilitas laboratorium otomotif/transportasi dan sarpras pengujian...">{{ old('kesesuaian_sarpras', $proposal->monev?->kesesuaian_sarpras) }}</textarea>
                    </div>

                    <!-- 14.) Kesesuaian Pelaksanaan dengan Usulan Penelitian (berikan alasan bila tidak sesuai) -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <label for="kesesuaian_target" class="font-bold text-xs text-slate-900 leading-4 block">
                            14.) Kesesuaian Pelaksanaan dengan Usulan Penelitian (berikan alasan bila tidak sesuai) <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">Berikan analisis komparasi antara target yang dijanjikan pada usulan awal dengan realitas lapangan dan langkah percepatan.</p>
                        <textarea id="kesesuaian_target" name="kesesuaian_target" rows="3" required class="w-full rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] text-xs p-3 bg-white" placeholder="Uraikan gap target serta langkah percepatan penyelesaian luaran hingga akhir kegiatan...">{{ old('kesesuaian_target', $proposal->monev?->kesesuaian_target) }}</textarea>
                    </div>

                </div>
            </div>

            <!-- Bagian C: Upload Bukti Luaran (bila sudah ada) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs">
                <div class="border-b border-slate-100 pb-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sub Menu 2: Dokumen Luaran</div>
                    <h2 class="text-lg font-bold text-[#0B2A59] mt-0.5 leading-6">Upload Bukti Luaran (bila sudah ada)</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">Lampirkan berkas bukti fisik luaran sementara sebagai dasar verifikasi capaian oleh tim penilai monev.</p>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                    <label class="block text-xs font-bold text-slate-800 leading-4">
                        Upload bukti luaran (bila sudah ada) <span class="text-slate-400 font-normal">(PDF / ZIP / RAR, Maks 20 MB)</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">
                        Dapat berupa: draf naskah artikel jurnal, tanda terima submit, bukti pendaftaran HKI/DJKI, dokumentasi uji coba purwarupa, atau materi monograf. Ukuran maksimal 20 MB.
                    </p>
                    <input type="file" name="file_bukti_luaran" accept=".pdf,.zip,.rar" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl cursor-pointer bg-white">
                    
                    @if($proposal->monev?->file_bukti_luaran)
                        <div class="mt-2 text-xs text-slate-600 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Berkas tersimpan saat ini:</span>
                            <a href="{{ asset('storage/' . $proposal->monev->file_bukti_luaran) }}" target="_blank" class="font-bold text-[#0B2A59] hover:underline">
                                Unduh Berkas Bukti Luaran
                            </a>
                        </div>
                    @endif
                    @error('file_bukti_luaran')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Aksi Sub Menu 2: Kembali & Klik Lanjut -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-6 border-t border-slate-100">
                    <button type="button" @click="step = 1" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Kembali: Sub Menu 1 (Identitas Laporan Monev)</span>
                    </button>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <button type="button" @click="step = 3" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4">
                            <span>Lanjut ke Sub Menu 3</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>

                        <button type="submit" formaction="{{ route('dosen.monev.update-laporan', $proposal) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-xs leading-4">
                            <span>Simpan Laporan & Lanjut ke Konfirmasi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- SUB MENU 3: KONFIRMASI (PDF Hal. 8 & 12)                                  -->
        <!-- ========================================================================= -->
        <div x-show="step === 3" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sub Menu 3: Konfirmasi</div>
                <h2 class="text-lg font-bold text-[#0B2A59] mt-0.5 leading-6">3. Konfirmasi Pelaporan Monev</h2>
                <p class="text-xs text-slate-500 mt-1 leading-4">Pengirim cukup memilih Setuju untuk menyetujui ketentuan yang ada dan menyelesaikan kegiatan Monev yang dilakukan.</p>
            </div>

            <!-- Panel Rekapitulasi Pra-Pengiriman Data Monev (Verifikasi Sub Menu 1 & Sub Menu 2) -->
            <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0B2A59] leading-4">Rekapitulasi Pra-Pengiriman Data Monev</h3>
                        <p class="text-[11px] text-slate-500 leading-4 mt-0.5">Periksa ringkasan isian instrumen pemantauan dan evaluasi sebelum melakukan konfirmasi final.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border border-blue-200 bg-blue-50 text-[#0B2A59] leading-3">
                        T.A. {{ $proposal->tahun_anggaran }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <!-- Ringkasan Sub Menu 1: Identitas Usulan -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-2.5">
                        <div class="flex items-center justify-between pb-1.5 border-b border-slate-100">
                            <span class="font-bold text-slate-800">1. Identitas Usulan Kegiatan</span>
                            <button type="button" @click="step = 1" class="text-[11px] text-[#0B2A59] hover:underline font-semibold">Ubah Isian</button>
                        </div>
                        <div class="space-y-1.5 text-slate-600 text-[11px] leading-4">
                            <div><strong class="text-slate-700">Jenis Kegiatan:</strong> {{ ucfirst($proposal->jenis) }}</div>
                            <div><strong class="text-slate-700">Judul Usulan:</strong> {{ Str::limit($proposal->judul, 75) }}</div>
                            <div><strong class="text-slate-700">Fokus / Topik:</strong> {{ $proposal->bidang_fokus }} / {{ $proposal->topik_kegiatan }}</div>
                            <div><strong class="text-slate-700">Lokasi Penelitian:</strong> {{ $proposal->lokasi_kegiatan }}</div>
                        </div>
                    </div>

                    <!-- Ringkasan Sub Menu 2: Instrumen Capaian & Luaran -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-2.5">
                        <div class="flex items-center justify-between pb-1.5 border-b border-slate-100">
                            <span class="font-bold text-slate-800">2. Laporan Monev dan Luaran</span>
                            <button type="button" @click="step = 2" class="text-[11px] text-[#0B2A59] hover:underline font-semibold">Ubah Isian</button>
                        </div>
                        <div class="space-y-1.5 text-slate-600 text-[11px] leading-4">
                            <div><strong class="text-slate-700">Capaian Penelitian:</strong> {{ $proposal->monev?->capaian_penelitian ? ucfirst(str_replace('_', ' ', $proposal->monev->capaian_penelitian)) : 'Telah Diisi di Sub Menu 2' }}</div>
                            <div><strong class="text-slate-700">Publikasi Ilmiah:</strong> {{ $proposal->monev?->publikasi_ilmiah ? ucfirst(str_replace('_', ' ', $proposal->monev->publikasi_ilmiah)) : 'Telah Diisi di Sub Menu 2' }}</div>
                            <div><strong class="text-slate-700">7 Butir Evaluasi Esai:</strong> {{ $proposal->monev?->kegiatan_terlaksana ? 'Tersimpan Lengkap' : 'Telah Diisi di Sub Menu 2' }}</div>
                            <div>
                                <strong class="text-slate-700">Bukti Luaran Sementara:</strong> 
                                @if($proposal->monev?->file_bukti_luaran)
                                    <span class="text-emerald-700 font-semibold">Terlampir</span>
                                @else
                                    <span class="text-slate-400">Belum Ada / Opsional</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                
                <!-- Pilihan Setuju / Tidak Setuju -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-900 leading-4">
                        Persetujuan Ketentuan Monev <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 leading-4">
                        Pengirim cukup memilih Setuju untuk menyetujui ketentuan yang ada dan menyelesaikan kegiatan Monev yang dilakukan.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors"
                               :class="konfirmasiChoice === 'setuju' ? 'border-[#0B2A59] bg-blue-50/50 ring-1 ring-[#0B2A59]/30' : 'border-slate-200 hover:bg-slate-50'">
                            <input type="radio" name="konfirmasi" value="setuju" x-model="konfirmasiChoice" class="text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">Setuju</div>
                                <div class="text-[11px] text-slate-500 mt-0.5 leading-4">Menyetujui ketentuan yang ada dan menyelesaikan kegiatan Monev yang dilakukan</div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors"
                               :class="konfirmasiChoice === 'tidak_setuju' ? 'border-amber-400 bg-amber-50/50 ring-1 ring-amber-400/30' : 'border-slate-200 hover:bg-slate-50'">
                            <input type="radio" name="konfirmasi" value="tidak_setuju" x-model="konfirmasiChoice" class="text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">Tidak Setuju</div>
                                <div class="text-[11px] text-slate-500 mt-0.5 leading-4">Menunda penyelesaian dan menyimpan instrumen monev sebagai draf sementara</div>
                            </div>
                        </label>
                    </div>
                    @error('konfirmasi')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pernyataan Integritas Data (Hanya Wajib jika Memilih Setuju) -->
                <div class="pt-2" x-show="konfirmasiChoice === 'setuju'">
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-blue-200 bg-blue-50/50 cursor-pointer">
                        <input type="checkbox" name="pernyataan_integritas" value="1" :required="konfirmasiChoice === 'setuju'" checked class="mt-0.5 text-[#0B2A59] focus:ring-[#0B2A59] rounded">
                        <span class="text-xs text-slate-800 leading-5">
                            <strong>Pernyataan Kebenaran Data:</strong> Saya menyatakan dengan sebenar-benarnya bahwa seluruh isian indikator capaian dan penjelasan evaluasi kemajuan kegiatan ini disusun berdasarkan kondisi faktual di lapangan serta dapat dipertanggungjawabkan kepada pengelola P3M PKTJ.
                        </span>
                    </label>
                    @error('pernyataan_integritas')
                        <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" @click="step = 2" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali: Sub Menu 2 (Laporan Monev)</span>
                </button>

                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-xs leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span x-text="konfirmasiChoice === 'setuju' ? 'Simpan dan Selesaikan Monev' : 'Simpan sebagai Draf Monev'">Simpan dan Selesaikan Monev</span>
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
