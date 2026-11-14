@extends('layouts.dashboard')

@section('title', 'Unggah Naskah Revisi: ' . $proposal->kode_usulan)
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
                <a href="{{ route('dosen.proposals.revisi.index') }}" class="hover:text-[#0B2A59] hover:underline">Revisi Proposal</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $proposal->kode_usulan }}</span>
            </div>
            <div class="flex items-center gap-3 mt-1 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">{{ $proposal->kode_usulan }}</h1>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $proposal->jenis === 'penelitian' ? 'bg-blue-50 text-[#0B2A59] border border-blue-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }} leading-4">
                    {{ $proposal->jenis }}
                </span>
                <span class="text-xs text-slate-500 leading-4">T.A. {{ $proposal->tahun_anggaran }}</span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                    Perlu Revisi
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1 leading-4 max-w-3xl">{{ $proposal->judul }}</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('dosen.proposals.revisi.index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Daftar Revisi</span>
            </a>
            <a href="{{ route('dosen.proposals.show', $proposal) }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                Detail Usulan
            </a>
        </div>
    </div>

    <!-- Alert Notifikasi Sesi -->
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs leading-5 flex items-start gap-3 shadow-2xs">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1 font-medium">{{ session('error') }}</div>
        </div>
    @endif

    <!-- ==================== BANNER STATUS BATAS WAKTU (DEADLINE) ==================== -->
    <div class="p-6 rounded-2xl border shadow-xs {{ $isExpired ? 'bg-rose-50 border-rose-200' : ($sisaHari <= 2 ? 'bg-amber-50 border-amber-300' : 'bg-blue-50/70 border-blue-200') }}">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 shadow-2xs {{ $isExpired ? 'bg-rose-600 text-white' : ($sisaHari <= 2 ? 'bg-amber-500 text-slate-900 font-bold' : 'bg-[#0B2A59] text-white') }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-bold uppercase tracking-wider {{ $isExpired ? 'text-rose-900' : ($sisaHari <= 2 ? 'text-amber-900' : 'text-[#0B2A59]') }}">
                            Batas Waktu Pengunggahan Revisi
                        </span>
                        @if($isExpired)
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-200 text-rose-900">Batas Waktu Terlewat</span>
                        @elseif($sisaHari <= 2)
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200 text-amber-900">Perhatian: Segera Unggah</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-200 text-[#0B2A59]">Aktif</span>
                        @endif
                    </div>
                    <div class="text-sm font-bold text-slate-900">
                        {{ $deadline->translatedFormat('l, d F Y') }} — Pukul 23:59 WIB
                    </div>
                    <p class="text-xs text-slate-600 leading-4">
                        @if($isExpired)
                            Batas waktu pengunggahan revisi telah terlewati. Harap segera menyelesaikan dan mengunggah berkas perbaikan atau koordinasikan dengan sekretariat P3M PKTJ.
                        @elseif($sisaHari <= 2)
                            Tersisa <strong class="text-amber-900">{{ $sisaHari > 0 ? $sisaHari . ' hari lagi' : 'kurang dari 24 jam' }}</strong> sebelum batas waktu berakhir. Pastikan seluruh poin catatan telah disesuaikan.
                        @else
                            Tersisa <strong class="text-[#0B2A59]">{{ $sisaHari }} hari lagi</strong> untuk mengunggah naskah revisi proposal.
                        @endif
                    </p>
                </div>
            </div>

            <div class="text-right sm:border-l sm:border-slate-200 sm:pl-6 flex-shrink-0">
                <div class="text-[11px] font-medium text-slate-500 uppercase tracking-wider">Hitung Mundur</div>
                <div class="text-2xl font-extrabold {{ $isExpired ? 'text-rose-600' : ($sisaHari <= 2 ? 'text-amber-700' : 'text-[#0B2A59]') }} leading-7">
                    @if($isExpired)
                        Kedaluwarsa
                    @elseif($sisaHari <= 0)
                        Hari Ini
                    @else
                        {{ $sisaHari }} Hari
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== DUA KOLOM: CATATAN REVIEWER & FORMULIR UNGGAH ==================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Kiri: Catatan & Berkas Reviewer (lg:col-span-5) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Kotak Catatan Reviewer -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        </div>
                        <h2 class="text-sm font-bold text-slate-900 leading-5">Catatan Evaluasi Reviewer</h2>
                    </div>
                    @if($latestReview?->total_skor)
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700">
                            Skor: {{ number_format($latestReview->total_skor, 1) }}
                        </span>
                    @endif
                </div>

                @php
                    $catatanReviewer = $latestReview?->catatan_reviewer ?? $proposal->catatan_admin;
                @endphp

                @if($catatanReviewer)
                    <div class="p-4 rounded-xl bg-amber-50/60 border border-amber-200/80 text-xs text-slate-800 leading-5 whitespace-pre-line">
                        {{ $catatanReviewer }}
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500 italic">
                        Tidak ada catatan teks dari tim reviewer. Harap periksa lampiran berkas koreksi reviewer di bawah jika tersedia.
                    </div>
                @endif

                <!-- Lampiran Berkas Catatan Reviewer -->
                @if($latestReview?->file_catatan_revisi)
                    <div class="pt-2 border-t border-slate-100">
                        <div class="text-xs font-semibold text-slate-700 mb-2">Dokumen Koreksi dari Reviewer:</div>
                        <a href="{{ asset('storage/' . $latestReview->file_catatan_revisi) }}" target="_blank" class="flex items-center justify-between p-3 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-100/70 transition-colors group">
                            <div class="flex items-center gap-3 min-w-0">
                                <svg class="w-6 h-6 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <div class="truncate">
                                    <div class="text-xs font-bold text-slate-900 group-hover:text-rose-900 truncate">Berkas Koreksi Catatan Reviewer</div>
                                    <div class="text-[11px] text-slate-500">Klik untuk mengunduh dokumen acuan perbaikan</div>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-600 flex-shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Berkas Naskah yang Sudah Ada -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-[#0B2A59] flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 leading-5">Dokumen Proposal Terkait</h2>
                </div>

                <div class="space-y-3">
                    <!-- Proposal Awal -->
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <div class="flex items-center gap-3 min-w-0">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <div class="truncate">
                                <div class="text-xs font-semibold text-slate-800 truncate">Naskah Proposal Awal</div>
                                <div class="text-[11px] text-slate-500">Berkas usulan saat pertama diajukan</div>
                            </div>
                        </div>
                        @if($proposal->file_proposal)
                            <a href="{{ asset('storage/' . $proposal->file_proposal) }}" target="_blank" class="inline-flex items-center justify-center h-8 px-2.5 rounded-lg text-xs font-semibold text-[#0B2A59] bg-white border border-slate-200 hover:bg-slate-100 transition-colors leading-4 flex-shrink-0 ml-2">
                                Unduh
                            </a>
                        @else
                            <span class="text-[11px] text-slate-400 italic">Tidak tersedia</span>
                        @endif
                    </div>

                    <!-- Naskah Revisi Terdahulu (jika pernah upload) -->
                    @if($proposal->file_revisi)
                        <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200 flex items-center justify-between">
                            <div class="flex items-center gap-3 min-w-0">
                                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <div class="truncate">
                                    <div class="text-xs font-semibold text-emerald-900 truncate">Naskah Revisi Terakhir Terunggah</div>
                                    <div class="text-[11px] text-emerald-700">Berkas perbaikan yang tersimpan di sistem</div>
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $proposal->file_revisi) }}" target="_blank" class="inline-flex items-center justify-center h-8 px-2.5 rounded-lg text-xs font-semibold text-emerald-800 bg-white border border-emerald-300 hover:bg-emerald-50 transition-colors leading-4 flex-shrink-0 ml-2">
                                Unduh
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Formulir Unggah Naskah Revisi (lg:col-span-7) -->
        <div class="lg:col-span-7">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
                
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-lg font-bold text-[#0B2A59] leading-6">Formulir Pengunggahan Naskah Revisi</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">
                        Silakan unggah dokumen naskah revisi proposal dalam format PDF. Setelah berkas disimpan, status usulan akan beralih ke tahap penilaian kembali oleh tim reviewer.
                    </p>
                </div>

                <form method="POST" action="{{ route('dosen.proposals.revisi.store', $proposal) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Field 1: Unggah Berkas Naskah Revisi -->
                    <div class="space-y-2">
                        <label for="file_revisi" class="block text-xs font-bold text-slate-900 leading-4">
                            Berkas Revisi Naskah Proposal <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">
                            Wajib dokumen format PDF (.pdf) dengan ukuran berkas maksimal 10 MB. Sangat dianjurkan menandai revisi dengan warna berbeda atau mencantumkan lampiran matriks revisi.
                        </p>

                        <div class="mt-2">
                            <input type="file" 
                                   id="file_revisi" 
                                   name="file_revisi" 
                                   accept=".pdf" 
                                   required
                                   class="block w-full text-xs text-slate-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl cursor-pointer bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">
                        </div>

                        @error('file_revisi')
                            <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Field 2: Catatan Tanggapan Pengusul (Opsional) -->
                    <div class="space-y-2">
                        <label for="catatan_pengusul" class="block text-xs font-bold text-slate-900 leading-4">
                            Catatan Ringkas / Tanggapan Dosen Pengusul <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <p class="text-[11px] text-slate-500 leading-4">
                            Uraikan ringkasan poin-poin yang telah Anda perbaiki sesuai arahan reviewer untuk memudahkan penelaahan ulang.
                        </p>

                        <textarea id="catatan_pengusul" 
                                  name="catatan_pengusul" 
                                  rows="4" 
                                  maxlength="1000"
                                  placeholder="Contoh: Telah menyempurnakan bagian metodologi bab 3, memperbarui rencana anggaran biaya sesuai standar biaya masukan, serta menambahkan dokumen bukti persetujuan mitra..."
                                  class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59] transition-all">{{ old('catatan_pengusul') }}</textarea>

                        @error('catatan_pengusul')
                            <p class="text-xs text-rose-600 font-medium mt-1 leading-4">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ketentuan Pemenuhan -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs text-slate-600 leading-4">
                        <div class="font-bold text-slate-800">Petunjuk Pemenuhan Revisi Proposal:</div>
                        <ul class="list-disc list-inside space-y-1 text-[11px]">
                            <li>Pastikan dokumen yang diunggah adalah naskah lengkap hasil perbaikan yang telah disetujui seluruh tim pengusul.</li>
                            <li>Batas waktu penyimpanan revisi mengacu pada tanggal batas waktu yang ditetapkan oleh sistem P3M PKTJ.</li>
                            <li>Setelah Anda mengeklik tombol Simpan, naskah akan langsung diteruskan kepada reviewer untuk penilaian tahap berikutnya.</li>
                        </ul>
                    </div>

                    <!-- Tombol Aksi Simpan & Batal -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('dosen.proposals.revisi.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center h-11 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                            Batal & Kembali
                        </a>

                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors shadow-xs leading-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>Simpan Berkas Revisi Proposal</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>
@endsection

