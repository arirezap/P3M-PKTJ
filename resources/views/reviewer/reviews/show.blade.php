@extends('layouts.dashboard')

@section('title', 'Lembar Penilaian Usulan: ' . $review->proposal->kode_usulan)
@section('portal_name', 'Portal Penilai P3M')

@section('content')
@php
    $proposal = $review->proposal;
    $isPenelitian = ($proposal->jenis === 'penelitian');
    $pdfOptions = [];
    if ($proposal->file_revisi) {
        $pdfOptions['revisi'] = ['label' => 'Naskah Revisi', 'url' => asset('storage/' . $proposal->file_revisi)];
    }
    if ($proposal->file_proposal) {
        $pdfOptions['awal'] = ['label' => 'Naskah Usulan', 'url' => asset('storage/' . $proposal->file_proposal)];
    }
    $defaultPdfKey = array_key_first($pdfOptions) ?? '';
@endphp

<div class="space-y-6">
    @include('reviewer.reviews.partials.split-header', [
        'review' => $review,
        'stageTitle' => 'Evaluasi Usulan ' . ($isPenelitian ? 'Penelitian' : 'Pengabdian kepada Masyarakat'),
        'stageSubtitle' => ($isPenelitian ? 'Rubrik Penelitian' : 'Rubrik Pengabdian') . ' (' . count($rubric) . ' Kriteria) dengan skala mutu baku 1, 2, 3, 5, 6, dan 7.',
        'showStageSwitcher' => true,
        'showProposalBackLink' => false,
    ])

    @if(!$review->isRejected())
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- PANEL KIRI: Pratinjau PDF Tertanam & Ringkasan Data Usulan / RAB -->
            <div x-data="{
                leftTab: 'pdf',
                activePdf: @js($defaultPdfKey),
                pdfs: @js($pdfOptions)
            }" class="lg:col-span-5 xl:col-span-6 lg:sticky lg:top-6 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <!-- Tab Pengalih Panel Kiri -->
                <div class="p-4 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                            @click="leftTab = 'pdf'"
                            :class="leftTab === 'pdf' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-semibold transition-colors min-h-[44px] leading-4">
                            Pratinjau PDF
                        </button>
                        <button type="button"
                            @click="leftTab = 'data'"
                            :class="leftTab === 'data' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-semibold transition-colors min-h-[44px] leading-4">
                            Ringkasan Data & RAB
                        </button>
                    </div>

                    <template x-if="leftTab === 'pdf' && activePdf && pdfs[activePdf]">
                        <div class="flex items-center gap-2">
                            <a :href="pdfs[activePdf].url" target="_blank" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-[#0B2A59] hover:bg-slate-100 transition-colors min-h-[44px] leading-4">
                                <span>Buka di Tab Baru</span>
                            </a>
                            <a :href="pdfs[activePdf].url" download class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-[#0B2A59] text-white text-xs font-semibold hover:bg-blue-900 transition-colors min-h-[44px] leading-4">
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    </template>
                </div>

                <!-- Konten Tab Pratinjau PDF -->
                <div x-show="leftTab === 'pdf'" class="p-4 space-y-4">
                    @if(count($pdfOptions) > 1)
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($pdfOptions as $key => $opt)
                                <button type="button"
                                    @click="activePdf = '{{ $key }}'"
                                    :class="activePdf === '{{ $key }}' ? 'bg-blue-50 text-[#0B2A59] border-[#0B2A59]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                                    class="px-3 py-2 rounded-xl border text-xs font-semibold transition-colors min-h-[44px] leading-4">
                                    {{ $opt['label'] }}
                                </button>
                            @endforeach
                        </div>
                    @endif

                    @if(count($pdfOptions) > 0)
                        <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-100">
                            <iframe
                                :src="pdfs[activePdf] ? pdfs[activePdf].url : ''"
                                title="Pratinjau Dokumen Usulan PDF"
                                class="w-full h-[520px] xl:h-[640px] bg-white">
                            </iframe>
                        </div>
                    @else
                        <div class="p-8 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-center space-y-2">
                            <p class="text-sm font-semibold text-slate-700 leading-5">Berkas PDF usulan belum tersedia.</p>
                            <p class="text-xs text-slate-500 leading-4">Silakan periksa tab Ringkasan Data & RAB untuk menelaah substansi usulan.</p>
                        </div>
                    @endif
                </div>

                <!-- Konten Tab Ringkasan Data & RAB -->
                <div x-show="leftTab === 'data'" x-cloak class="p-5 space-y-5 lg:max-h-[700px] lg:overflow-y-auto text-xs leading-5">
                    <div class="space-y-3">
                        <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-2">Identitas & Substansi Usulan</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <span class="text-slate-500 block">Skema Kegiatan</span>
                                <strong class="text-slate-900 block">{{ $proposal->skema }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Sumber Dana</span>
                                <strong class="text-slate-900 block">{{ $proposal->sumber_dana ?? '-' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Bidang Fokus</span>
                                <strong class="text-slate-900 block">{{ $proposal->bidang_fokus ?? '-' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Lokasi Pelaksanaan</span>
                                <strong class="text-slate-900 block">{{ $proposal->lokasi_kegiatan ?? '-' }}</strong>
                            </div>
                        </div>
                        <div>
                            <span class="text-slate-500 block mb-1">Abstrak</span>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-5 whitespace-pre-line">
                                {{ $proposal->abstrak ?: 'Abstrak belum diisi.' }}
                            </div>
                        </div>
                        @if($proposal->kata_kunci)
                            <div>
                                <span class="text-slate-500 block">Kata Kunci</span>
                                <strong class="text-slate-800 block">{{ $proposal->kata_kunci }}</strong>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-2">Susunan Tim Pelaksana</h2>
                        <div class="space-y-2">
                            <div class="p-3 rounded-xl bg-blue-50/50 border border-blue-100 flex items-center justify-between gap-2">
                                <div>
                                    <strong class="text-slate-900 block">{{ $proposal->ketua->name ?? '-' }}</strong>
                                    <span class="text-slate-500">Ketua Pelaksana</span>
                                </div>
                            </div>
                            @foreach($proposal->members as $member)
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2">
                                    <div>
                                        <strong class="text-slate-900 block">{{ $member->nama }}</strong>
                                        <span class="text-slate-500">{{ ucfirst($member->peran ?? 'Anggota') }} • {{ $member->asal_instansi ?: 'PKTJ' }}</span>
                                    </div>
                                    @if($member->nidn_nim)
                                        <span class="text-slate-600 font-medium">NIDN/NIM: {{ $member->nidn_nim }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                            <h2 class="text-sm font-bold text-[#0B2A59] leading-5">Rincian Anggaran Biaya (RAB)</h2>
                            <strong class="text-[#0B2A59]">Total: Rp {{ number_format((float) $proposal->total_anggaran, 0, ',', '.') }}</strong>
                        </div>
                        @if($proposal->budgets->isNotEmpty())
                            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                                        <tr>
                                            <th class="p-3 font-semibold">Uraian Komponen</th>
                                            <th class="p-3 font-semibold text-right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($proposal->budgets as $budget)
                                            <tr>
                                                <td class="p-3 text-slate-800">
                                                    <strong class="block">{{ $budget->uraian }}</strong>
                                                    <span class="text-slate-500">{{ $budget->kategori_label }} ({{ (float) $budget->volume }} {{ $budget->satuan }} &times; Rp {{ number_format((float) $budget->harga_satuan, 0, ',', '.') }})</span>
                                                </td>
                                                <td class="p-3 text-right font-semibold text-slate-900 whitespace-nowrap">
                                                    Rp {{ number_format((float) $budget->total_harga, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-slate-500 italic">Rincian item RAB belum tersedia.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN: Borang Rubrik Penilaian, Komentar, Rekomendasi, & Tombol Aksi -->
            <div class="lg:col-span-7 xl:col-span-6 bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-6">
                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        <strong>Mohon periksa kembali isian formulir:</strong>
                        <ul class="list-disc pl-5 space-y-1 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!$review->isAccepted())
                    @include('reviewer.reviews.partials.locked-rubric-panel')
                @else
                <form method="POST" action="{{ route('reviewer.reviews.update', $review) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('reviewer.reviews.partials.rubric-scorer', [
                        'rubric' => $rubric,
                        'scoreScale' => $scoreScale,
                        'savedScores' => $savedScores,
                        'isRubricLocked' => $isRubricLocked ?? false,
                        'rubricHeading' => ($isPenelitian ? 'Rubrik Penelitian' : 'Rubrik Pengabdian') . ' (' . count($rubric) . ' Kriteria)',
                        'totalLabel' => 'Total Skor Usulan',
                    ])

                    <!-- Rekomendasi Tegas 3 Pilihan & Unggah Catatan Revisi -->
                    <div class="pt-4 border-t border-slate-200 space-y-4">
                        <div class="space-y-2">
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">
                                Penetapan Rekomendasi <span class="text-rose-500">*</span>
                            </span>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label class="flex items-start gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors min-h-[44px]">
                                    <input type="radio" name="rekomendasi" value="diterima"
                                        {{ old('rekomendasi', $review->rekomendasi) === 'diterima' ? 'checked' : '' }} required
                                        class="mt-1 text-emerald-600 focus:ring-emerald-500">
                                    <div class="text-xs leading-4">
                                        <strong class="text-emerald-900 block font-bold">Diterima</strong>
                                        <span class="text-slate-500">Layak didanai tanpa perbaikan.</span>
                                    </div>
                                </label>

                                <label class="flex items-start gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors min-h-[44px]">
                                    <input type="radio" name="rekomendasi" value="revisi"
                                        {{ in_array(old('rekomendasi', $review->rekomendasi), ['revisi', 'diterima_dengan_revisi'], true) ? 'checked' : '' }} required
                                        class="mt-1 text-amber-600 focus:ring-amber-500">
                                    <div class="text-xs leading-4">
                                        <strong class="text-amber-900 block font-bold">Revisi</strong>
                                        <span class="text-slate-500">Perlu perbaikan naskah atau RAB.</span>
                                    </div>
                                </label>

                                <label class="flex items-start gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors min-h-[44px]">
                                    <input type="radio" name="rekomendasi" value="ditolak"
                                        {{ old('rekomendasi', $review->rekomendasi) === 'ditolak' ? 'checked' : '' }} required
                                        class="mt-1 text-rose-600 focus:ring-rose-500">
                                    <div class="text-xs leading-4">
                                        <strong class="text-rose-900 block font-bold">Ditolak</strong>
                                        <span class="text-slate-500">Belum memenuhi mutu minimum.</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Komentar Penilai Wajib -->
                        <div class="space-y-2">
                            <label for="catatan_reviewer" class="block text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">
                                Komentar Penilai <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="catatan_reviewer" id="catatan_reviewer" rows="6" required minlength="10"
                                placeholder="{{ $isPenelitian
                                    ? 'Tuliskan ulasan kualitatif mengenai ketajaman rumusan masalah, metodologi riset, kewajaran RAB, dan target luaran...'
                                    : 'Tuliskan ulasan kualitatif mengenai urgensi persoalan mitra, ketepatan solusi pengabdian, keterlibatan mitra, dan kewajaran RAB...' }}"
                                class="w-full p-3 border border-slate-300 rounded-xl text-xs leading-5 focus:ring-[#0B2A59] focus:border-[#0B2A59]">{{ old('catatan_reviewer', $review->catatan_reviewer) }}</textarea>
                            <p class="text-xs text-slate-500 leading-4">
                                Komentar ini wajib diisi dan diteruskan kepada tim pengusul apabila usulan memerlukan perbaikan.
                            </p>
                        </div>

                        <!-- Unggah Berkas Catatan Revisi Opsional -->
                        <div class="space-y-2 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <label for="file_catatan_revisi" class="block text-xs font-bold text-slate-800 leading-4">
                                Unggah Catatan Revisi (Word/PDF, Opsional)
                            </label>
                            <p class="text-xs text-slate-500 leading-4">Format .doc, .docx, atau .pdf (maksimal 10 MB).</p>
                            <input id="file_catatan_revisi" type="file" name="file_catatan_revisi" accept=".doc,.docx,.pdf"
                                class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 cursor-pointer min-h-[44px]">
                            @if($review->file_catatan_revisi)
                                <div class="pt-1">
                                    <a href="{{ asset('storage/' . $review->file_catatan_revisi) }}" target="_blank" class="text-xs text-[#0B2A59] underline font-semibold">
                                        Unduh Lampiran Catatan Revisi Tersimpan
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Kotak Centang Pernyataan & Konfirmasi -->
                        <div class="p-4 rounded-xl border border-blue-200 bg-blue-50/60">
                            <label class="flex items-start gap-3 cursor-pointer min-h-[44px]">
                                <input type="checkbox" name="persetujuan_komitmen" value="1" required
                                    class="mt-1 text-[#0B2A59] focus:ring-[#0B2A59] rounded"
                                    {{ old('persetujuan_komitmen', $review->persetujuan_komitmen) ? 'checked' : '' }}>
                                <span class="text-xs text-slate-800 leading-5">
                                    <strong>Pernyataan Objektivitas & Konfirmasi Penilaian:</strong> Saya menyatakan penilaian ini dilakukan secara objektif dan independen, serta hasil telaah siap diserahkan ke P3M PKTJ.
                                </span>
                            </label>
                        </div>

                        <!-- Tombol Aksi Simpan Draf & Kirim Penilaian -->
                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-end gap-3">
                            <button type="submit" name="action_type" value="draft" formnovalidate
                                class="inline-flex items-center justify-center min-h-[44px] px-5 py-3 border border-slate-300 bg-white text-slate-800 hover:bg-slate-50 rounded-xl text-xs font-semibold transition-colors">
                                Simpan Draf
                            </button>
                            <button type="submit" name="action_type" value="selesai"
                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-3 bg-[#0B2A59] hover:bg-blue-900 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Kirim Penilaian</span>
                            </button>
                        </div>
                    </div>
                </form>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
