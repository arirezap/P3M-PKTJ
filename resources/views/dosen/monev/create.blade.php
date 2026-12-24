@extends('layouts.dashboard')

@section('title', 'Formulir Monev - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Peneliti & Pelaksana')

@section('content')
@php
    $isPkm = $proposal->jenis === 'pengabdian';
    $jenisLabel = $isPkm ? 'Pengabdian kepada Masyarakat' : 'Penelitian';
    $monev = $proposal->monev;
    $mcFields = collect($mcSchema)->pluck('field')->values()->all();
    $essayFields = collect($essaySchema)->pluck('field')->values()->all();
    $initialMc = [];
    foreach ($mcFields as $f) {
        $initialMc[$f] = old($f, $monev?->{$f} ?? '');
    }
    $initialEssay = [];
    foreach ($essayFields as $f) {
        $initialEssay[$f] = old($f, $monev?->{$f} ?? '');
    }
@endphp

<div class="space-y-6"
     x-data="{
        step: {{ $currentStep }},
        editIdentity: false,
        integritasChecked: {{ old('pernyataan_integritas') ? 'true' : 'false' }},
        selectedFileName: '',
        mcAnswers: @js($initialMc),
        essayAnswers: @js($initialEssay),
        get mcFilledCount() {
            return Object.values(this.mcAnswers).filter(v => String(v || '').trim() !== '').length;
        },
        get essayFilledCount() {
            return Object.values(this.essayAnswers).filter(v => String(v || '').trim() !== '').length;
        }
     }">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Beranda</a>
                <span>/</span>
                <a href="{{ route('dosen.activities.index', ['fase' => 'monev']) }}" class="hover:text-[#0B2A59] hover:underline">Usulan &amp; Kegiatan Saya</a>
                <span>/</span>
                <a href="{{ route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'monev']) }}" class="hover:text-[#0B2A59] hover:underline">{{ $proposal->kode_usulan }}</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Formulir Monev</span>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">
                    Instrumen Pemantauan dan Evaluasi (Monev) {{ $jenisLabel }}
                </h1>
                <span class="px-3 py-1 rounded-full text-xs font-semibold capitalize {{ $isPkm ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-[#0B2A59] border border-blue-200' }} leading-4">
                    {{ $proposal->jenis }}
                </span>
            </div>

            <p class="text-xs text-slate-600 leading-5 max-w-4xl">
                {{ $proposal->judul }} &bull; T.A. {{ $proposal->tahun_anggaran }}
            </p>
        </div>

        <a href="{{ route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'monev']) }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 self-start">
            Kembali ke Ruang Kerja
        </a>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs leading-5 font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('warning'))
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs leading-5 font-medium">
            {{ session('warning') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs leading-5 space-y-1">
            <div class="font-bold">Terdapat isian yang perlu diperbaiki:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Indikator 2 Langkah Formulir Monev -->
    <div class="bg-white border border-slate-200 rounded-2xl p-3 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <button type="button"
                    @click="step = 1"
                    :class="step === 1 ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                    class="min-h-[44px] px-4 py-3 rounded-xl border text-left transition-colors flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                <span :class="step === 1 ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'"
                      class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">1</span>
                <div>
                    <div class="text-xs sm:text-sm font-bold leading-5">1. Verifikasi Identitas &amp; Instrumen Monev</div>
                    <div :class="step === 1 ? 'text-blue-100' : 'text-slate-500'" class="text-xs leading-4">7 Indikator Capaian, 7 Esai Kesesuaian &amp; Bukti Luaran</div>
                </div>
            </button>

            <button type="button"
                    @click="step = 2"
                    :class="step === 2 ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                    class="min-h-[44px] px-4 py-3 rounded-xl border text-left transition-colors flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                <span :class="step === 2 ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'"
                      class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">2</span>
                <div>
                    <div class="text-xs sm:text-sm font-bold leading-5">2. Ringkasan &amp; Kirim Monev</div>
                    <div :class="step === 2 ? 'text-blue-100' : 'text-slate-500'" class="text-xs leading-4">Tinjau rekapitulasi, centang pernyataan &amp; kirim</div>
                </div>
            </button>
        </div>
    </div>

    <!-- Formulir Utama 2 Langkah -->
    <form method="POST" action="{{ route('dosen.monev.store', $proposal) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- ==================== LANGKAH 1: VERIFIKASI IDENTITAS & INSTRUMEN MONEV ==================== -->
        <div x-show="step === 1" class="space-y-6">

            <!-- Kartu Verifikasi Identitas (Terisi Otomatis dari Proposal) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-[#0B2A59] leading-6">Verifikasi Identitas Kegiatan</h2>
                        <p class="text-xs text-slate-500 leading-4 mt-1">Data identitas di bawah ini terisi otomatis dari Proposal. Klik Ubah Identitas jika ada penyesuaian pelaksanaan.</p>
                    </div>
                    <button type="button"
                            @click="editIdentity = !editIdentity"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors self-start sm:self-auto">
                        <span x-text="editIdentity ? 'Tutup Ubah Identitas' : 'Ubah Identitas'">Ubah Identitas</span>
                    </button>
                </div>

                <!-- Ringkasan Otomatis Identitas -->
                <div x-show="!editIdentity" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Jenis Kegiatan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $jenisLabel }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Tahun Pelaksanaan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $proposal->tahun_anggaran }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Bidang Fokus</span>
                        <strong class="text-slate-900 mt-1 block">{{ $proposal->bidang_fokus ?? '-' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Lokasi Pelaksanaan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $proposal->lokasi_kegiatan ?? '-' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 sm:col-span-2 lg:col-span-4">
                        <span class="text-slate-500 block">Judul Kegiatan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $proposal->judul }}</strong>
                    </div>
                </div>

                <!-- Panel Edit Identitas (Lipat) -->
                <div x-show="editIdentity" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kegiatan</label>
                        <input type="text" name="judul" value="{{ old('judul', $proposal->judul) }}" maxlength="500"
                               class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Kegiatan</label>
                        <textarea name="ringkasan" rows="3"
                                  class="w-full p-3 rounded-xl border border-slate-300 text-xs leading-5">{{ old('ringkasan', $proposal->abstrak) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kata Kunci</label>
                        <input type="text" name="kata_kunci" value="{{ old('kata_kunci', $proposal->kata_kunci) }}"
                               class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Fokus</label>
                        <input type="text" name="bidang_fokus" value="{{ old('bidang_fokus', $proposal->bidang_fokus) }}"
                               class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Topik Kegiatan</label>
                        <input type="text" name="topik_kegiatan" value="{{ old('topik_kegiatan', $proposal->topik_kegiatan) }}"
                               class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Pelaksanaan</label>
                        <input type="number" name="tahun_anggaran" value="{{ old('tahun_anggaran', $proposal->tahun_anggaran) }}"
                               class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Pelaksanaan</label>
                        <input type="text" name="lokasi_kegiatan" value="{{ old('lokasi_kegiatan', $proposal->lokasi_kegiatan) }}"
                               class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                </div>
            </div>

            <!-- Bagian A: 7 Butir Indikator Capaian Kinerja (Pilihan Ganda) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">7 Butir Indikator Capaian Kinerja ({{ $jenisLabel }})</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">Pilih kondisi capaian terkini untuk masing-masing indikator kinerja berikut.</p>
                </div>

                <div class="space-y-5">
                    @foreach($mcSchema as $mc)
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">
                                    {{ $mc['number'] }}. {{ $mc['title'] }} <span class="text-rose-600">*</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1 leading-4">{{ $mc['hint'] }}</p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                @foreach($mc['options'] as $val => $optLabel)
                                    <label class="min-h-[44px] flex items-center gap-2 p-3 rounded-xl border bg-white border-slate-200 hover:border-slate-300 cursor-pointer text-xs transition-colors"
                                           :class="mcAnswers['{{ $mc['field'] }}'] === @js($val) ? 'border-[#0B2A59] ring-1 ring-[#0B2A59] bg-blue-50/40' : ''">
                                        <input type="radio"
                                               name="{{ $mc['field'] }}"
                                               value="{{ $val }}"
                                               x-model="mcAnswers['{{ $mc['field'] }}']"
                                               class="text-[#0B2A59] focus:ring-[#0B2A59]">
                                        <span class="font-medium text-slate-800 leading-4">{{ $optLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Bagian B: 7 Butir Evaluasi Pelaksanaan Kegiatan (Esai) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">7 Butir Evaluasi Pelaksanaan Kegiatan ({{ $jenisLabel }})</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">Jawab secara lugas seluruh uraian evaluasi pelaksanaan kegiatan berikut.</p>
                </div>

                <div class="space-y-5">
                    @foreach($essaySchema as $es)
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            <label for="{{ $es['field'] }}" class="block text-xs font-bold text-slate-900 leading-4">
                                {{ $es['number'] }}. {{ $es['title'] }} <span class="text-rose-600">*</span>
                            </label>
                            <p class="text-xs text-slate-500 leading-4">{{ $es['hint'] }}</p>
                            <textarea id="{{ $es['field'] }}"
                                      name="{{ $es['field'] }}"
                                      rows="3"
                                      x-model="essayAnswers['{{ $es['field'] }}']"
                                      placeholder="{{ $es['placeholder'] }}"
                                      class="w-full rounded-xl border border-slate-300 p-3 text-xs bg-white leading-5 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]"></textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Bagian C: Unggah Bukti Luaran Sementara (Opsional) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">Unggah Bukti Luaran Sementara (Opsional)</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">Lampirkan draf artikel, tanda terima submit, pendaftaran HKI, atau dokumentasi uji coba (PDF / ZIP / RAR, maks. 20 MB).</p>
                </div>

                <input type="file"
                       name="file_bukti_luaran"
                       accept=".pdf,.zip,.rar"
                       @change="selectedFileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                       class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">

                @if($monev?->file_bukti_luaran)
                    <div class="text-xs text-slate-600 flex items-center gap-2">
                        <span>Berkas tersimpan saat ini:</span>
                        <a href="{{ asset('storage/' . $monev->file_bukti_luaran) }}" target="_blank" class="font-bold text-[#0B2A59] hover:underline">
                            Unduh Bukti Luaran
                        </a>
                    </div>
                @endif
            </div>

            <!-- Bilah Aksi Langkah 1 -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="submit" name="action_type" value="draft" formnovalidate
                        class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                    Simpan Draf
                </button>
                <button type="button" @click="step = 2"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                    <span>Lanjut: Ringkasan &amp; Kirim Monev</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- ==================== LANGKAH 2: RINGKASAN & KIRIM MONEV ==================== -->
        <div x-show="step === 2" x-cloak class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-[#0B2A59] leading-6">2. Ringkasan &amp; Kirim Laporan Monev</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-4">Periksa kembali kelengkapan isian sebelum mengirimkan laporan Monev untuk dinilai oleh penilai PKTJ.</p>
                    </div>
                    <button type="button" @click="step = 1"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 border border-blue-200 self-start sm:self-auto">
                        Ubah Isian Langkah 1
                    </button>
                </div>

                <!-- Rekapitulasi Pra-Pengiriman -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Jenis Kegiatan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $jenisLabel }}</strong>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Indikator Capaian (PG)</span>
                        <strong class="text-[#0B2A59] mt-1 block" x-text="mcFilledCount + ' / 7 Butir Terisi'"></strong>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Evaluasi Pelaksanaan (Esai)</span>
                        <strong class="text-[#0B2A59] mt-1 block" x-text="essayFilledCount + ' / 7 Butir Terisi'"></strong>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Bukti Luaran</span>
                        <strong class="text-slate-900 mt-1 block" x-text="selectedFileName || (@js((bool) $monev?->file_bukti_luaran) ? 'Berkas Tersimpan' : 'Opsional (Belum Ada)')"></strong>
                    </div>
                </div>

                <!-- Kotak Centang Pernyataan Kebenaran Data -->
                <div class="p-5 rounded-xl border border-slate-200 bg-white space-y-2">
                    <label class="flex items-start gap-3 cursor-pointer min-h-[44px]">
                        <input type="checkbox"
                               name="pernyataan_integritas"
                               value="1"
                               x-model="integritasChecked"
                               class="mt-1 w-5 h-5 rounded border-slate-300 text-[#0B2A59] focus:ring-[#0B2A59]">
                        <span class="text-xs text-slate-700 leading-5">
                            <strong class="block text-slate-900 mb-1">Pernyataan Kebenaran Data Pelaporan Monev</strong>
                            Saya menyatakan bahwa seluruh isian 7 indikator capaian dan 7 uraian evaluasi pelaksanaan kegiatan ini disusun berdasarkan kondisi faktual di lapangan serta dapat dipertanggungjawabkan kepada P3M PKTJ.
                        </span>
                    </label>
                    @error('pernyataan_integritas')
                        <p class="text-xs text-rose-700 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Bilah Aksi Langkah 2 -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" @click="step = 1"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Sebelumnya</span>
                </button>

                <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                    <button type="submit" name="action_type" value="draft" formnovalidate
                            class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                        Simpan Draf
                    </button>
                    <button type="submit" name="action_type" value="terkirim" :disabled="!integritasChecked"
                            :class="integritasChecked ? 'bg-[#0B2A59] hover:bg-blue-900 text-white shadow-sm' : 'bg-slate-200 text-slate-500 cursor-not-allowed'"
                            class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-6 py-2 rounded-xl text-xs font-bold transition-colors leading-4">
                        Kirim Monev
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
