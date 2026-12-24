@extends('layouts.dashboard')

@section('title', 'Evaluasi Laporan Akhir Kegiatan - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Penilai P3M')

@section('content')
@php
    $isPenelitian = ($proposal->jenis === 'penelitian');
    $identitas = $finalReport->resolvedIdentitas($proposal);
    $reportRubric = $rubric ?? \App\Models\ProposalReview::finalReportRubric($proposal->jenis);
    $scale = $scoreScale ?? \App\Models\ProposalReview::SCORE_SCALE;
    $scores = $savedScores ?? $review->stageDetailScores(\App\Models\ProposalReview::STAGE_FINAL_REPORT);

    $pdfOptions = [];
    if ($finalReport->file_revisi_laporan) {
        $pdfOptions['revisi'] = ['label' => 'Revisi Laporan Akhir', 'url' => asset('storage/' . $finalReport->file_revisi_laporan)];
    }
    if ($finalReport->file_laporan_akhir) {
        $pdfOptions['laporan'] = ['label' => 'Naskah Laporan Akhir', 'url' => asset('storage/' . $finalReport->file_laporan_akhir)];
    }
    if ($finalReport->file_bukti_spj) {
        $pdfOptions['spj'] = ['label' => 'Berkas Bukti SPJ', 'url' => asset('storage/' . $finalReport->file_bukti_spj)];
    }
    $defaultPdfKey = array_key_first($pdfOptions) ?? '';

    $rabAwal = (float) ($proposal->total_anggaran ?? 0);
    $realisasi = (float) ($finalReport->total_realisasi_anggaran ?? 0);
    $persentaseSerapan = $rabAwal > 0 ? round(($realisasi / $rabAwal) * 100, 1) : 0;
@endphp

<div class="space-y-6">
    @include('reviewer.reviews.partials.split-header', [
        'review' => $review,
        'stageTitle' => 'Evaluasi Laporan Akhir Kegiatan',
        'stageSubtitle' => 'Penelaahan berkas laporan akhir, realisasi serapan anggaran, dan capaian luaran definitif.',
        'showStageSwitcher' => false,
        'showProposalBackLink' => true,
    ])

    @if(!$review->isRejected())
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- PANEL KIRI: Pratinjau PDF Tertanam & Ringkasan Identitas / Realisasi -->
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
                            @click="leftTab = 'summary'"
                            :class="leftTab === 'summary' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-semibold transition-colors min-h-[44px] leading-4">
                            Ringkasan & Realisasi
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
                                title="Pratinjau Dokumen Laporan Akhir PDF"
                                class="w-full h-[520px] xl:h-[640px] bg-white">
                            </iframe>
                        </div>
                    @else
                        <div class="p-8 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-center space-y-2">
                            <p class="text-sm font-semibold text-slate-700 leading-5">Berkas PDF laporan akhir belum tersedia.</p>
                            <p class="text-xs text-slate-500 leading-4">Silakan periksa tab Ringkasan & Realisasi untuk menelaah isi laporan.</p>
                        </div>
                    @endif
                </div>

                <!-- Konten Tab Ringkasan & Realisasi -->
                <div x-show="leftTab === 'summary'" x-cloak class="p-5 space-y-5 lg:max-h-[700px] lg:overflow-y-auto text-xs leading-5">
                    <!-- 1. Identitas Laporan Kegiatan -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                        <div class="font-bold text-[#0B2A59] uppercase tracking-wider border-b border-slate-200 pb-2">
                            1. Identitas Laporan Kegiatan
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <span class="text-slate-500 block">Jenis Kegiatan</span>
                                <strong class="text-slate-900 block">{{ $identitas['jenis_label'] }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Bidang Fokus</span>
                                <strong class="text-slate-900 block">{{ $identitas['bidang_fokus'] }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Topik Kegiatan</span>
                                <strong class="text-slate-900 block">{{ $identitas['topik_kegiatan'] }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Tahun Pelaksanaan</span>
                                <strong class="text-slate-900 block">{{ $identitas['tahun'] }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Kata Kunci</span>
                                <strong class="text-slate-900 block">{{ $identitas['kata_kunci'] }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Lokasi Pelaksanaan</span>
                                <strong class="text-slate-900 block">{{ $identitas['lokasi_penelitian'] }}</strong>
                            </div>
                        </div>
                        <div class="pt-2 border-t border-slate-200/80">
                            <span class="text-slate-500 block mb-1">Abstrak Laporan</span>
                            <p class="text-slate-800 leading-5 whitespace-pre-line">{{ $identitas['abstrak'] }}</p>
                        </div>
                    </div>

                    <!-- Ringkasan Hasil & Realisasi Anggaran -->
                    <div class="space-y-3">
                        <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-2">Ringkasan Hasil Kegiatan</h2>
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 leading-5 whitespace-pre-line">
                            {{ $finalReport->ringkasan_hasil ?: '-' }}
                        </div>
                        @if($finalReport->perubahan_anggota)
                            <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-950">
                                <strong class="block mb-1">Catatan Perubahan Tim Pelaksana</strong>
                                <p>{{ $finalReport->perubahan_anggota }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-500 block">RAB Awal Usulan</span>
                            <strong class="text-slate-900 text-sm block mt-1">Rp {{ number_format($rabAwal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                            <span class="text-emerald-800 block">Realisasi Anggaran</span>
                            <strong class="text-emerald-950 text-sm block mt-1">Rp {{ number_format($realisasi, 0, ',', '.') }}</strong>
                        </div>
                        <div class="p-3 rounded-xl bg-blue-50 border border-blue-200">
                            <span class="text-[#0B2A59] block">Serapan Anggaran</span>
                            <strong class="text-[#0B2A59] text-sm block mt-1">{{ $persentaseSerapan }}%</strong>
                        </div>
                    </div>

                    @if($finalReport->nama_berkas_laporan)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            <span class="text-slate-500 block">Keterangan Berkas Laporan</span>
                            <strong class="text-slate-900 block mt-1">{{ $finalReport->nama_berkas_laporan }}</strong>
                        </div>
                    @endif

                    @if(!empty($finalReport->capaian_luaran['items']) && is_array($finalReport->capaian_luaran['items']))
                        <div class="space-y-2">
                            <h3 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-2">Capaian Luaran &amp; Bukti Pendukung</h3>
                            <div class="space-y-2">
                                @foreach($finalReport->capaian_luaran['items'] as $outItem)
                                    @php
                                        $stCode = $outItem['status_capaian'] ?? 'proses';
                                        $stLabel = \App\Models\ProposalFinalReport::OUTPUT_STATUSES[$stCode] ?? 'Dalam Proses';
                                    @endphp
                                    <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <strong class="text-[#0B2A59]">{{ $outItem['jenis'] ?? 'Luaran' }}</strong>
                                            <span class="px-2 py-1 rounded bg-white border border-slate-200 font-semibold text-slate-700">{{ $stLabel }}</span>
                                        </div>
                                        @if(!empty($outItem['keterangan']))
                                            <p class="text-slate-700 leading-5">{{ $outItem['keterangan'] }}</p>
                                        @endif
                                        <div class="flex flex-wrap items-center gap-3 pt-1">
                                            @if(!empty($outItem['tautan']))
                                                <a href="{{ $outItem['tautan'] }}" target="_blank" class="text-blue-700 hover:underline font-semibold">Buka Tautan</a>
                                            @endif
                                            @if(!empty($outItem['file_bukti']))
                                                <a href="{{ asset('storage/' . $outItem['file_bukti']) }}" target="_blank" class="text-[#0B2A59] hover:underline font-bold">Unduh Bukti Luaran</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- PANEL KANAN: Borang Rubrik 4 Kriteria Laporan Akhir -->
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
                <form method="POST" action="{{ route('reviewer.reviews.final-report.update', $review) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('reviewer.reviews.partials.rubric-scorer', [
                        'rubric' => $reportRubric,
                        'scoreScale' => $scale,
                        'savedScores' => $scores,
                        'isRubricLocked' => $isRubricLocked ?? false,
                        'rubricHeading' => 'Rubrik Penilaian Laporan Akhir (' . count($reportRubric) . ' Kriteria)',
                        'totalLabel' => 'Total Nilai Laporan Akhir',
                    ])

                    <!-- Rekomendasi, Catatan Revisi, Komentar Penilai & Tombol Aksi -->
                    <div class="pt-4 border-t border-slate-200 space-y-4">
                        <div class="space-y-2">
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">
                                Rekomendasi Laporan Akhir <span class="text-rose-500">*</span>
                            </span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="flex items-start gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors min-h-[44px]">
                                    <input type="radio" name="rekomendasi" value="diterima"
                                        {{ old('rekomendasi', $finalReport->status_laporan) === 'diterima' ? 'checked' : '' }} required
                                        class="mt-1 text-emerald-600 focus:ring-emerald-500">
                                    <div class="text-xs leading-4">
                                        <strong class="text-emerald-900 block font-bold">Diterima</strong>
                                        <span class="text-slate-500">Laporan lengkap dan layak diarsipkan.</span>
                                    </div>
                                </label>

                                <label class="flex items-start gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors min-h-[44px]">
                                    <input type="radio" name="rekomendasi" value="revisi"
                                        {{ old('rekomendasi', $finalReport->status_laporan) === 'revisi' ? 'checked' : '' }} required
                                        class="mt-1 text-amber-600 focus:ring-amber-500">
                                    <div class="text-xs leading-4">
                                        <strong class="text-amber-900 block font-bold">Revisi</strong>
                                        <span class="text-slate-500">Pengusul wajib melengkapi kekurangan laporan.</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="catatan_reviewer" class="block text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">
                                Komentar Penilai <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="catatan_reviewer" name="catatan_reviewer" rows="6" required minlength="10"
                                placeholder="{{ $isPenelitian
                                    ? 'Tuliskan ulasan capaian hasil riset, ketercapaian luaran ilmiah, kelengkapan SPJ, atau bagian yang perlu disempurnakan...'
                                    : 'Tuliskan ulasan dampak kegiatan bagi mitra sasaran, ketercapaian luaran pengabdian, kelengkapan SPJ, atau bagian yang perlu disempurnakan...' }}"
                                class="w-full p-3 rounded-xl border border-slate-300 focus:border-[#0B2A59] focus:ring-[#0B2A59] text-xs leading-5">{{ old('catatan_reviewer', $finalReport->catatan_reviewer) }}</textarea>
                        </div>

                        <div class="space-y-2 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <label for="file_catatan_revisi" class="block text-xs font-bold text-slate-800 leading-4">
                                Unggah Catatan Revisi (Word/PDF, Opsional)
                            </label>
                            <p class="text-xs text-slate-500 leading-4">Format .doc, .docx, atau .pdf (maksimal 10 MB).</p>
                            <input id="file_catatan_revisi" type="file" name="file_catatan_revisi" accept=".doc,.docx,.pdf"
                                class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 cursor-pointer min-h-[44px]">
                            @if($finalReport->file_catatan_revisi)
                                <div class="pt-1">
                                    <a href="{{ asset('storage/' . $finalReport->file_catatan_revisi) }}" target="_blank" class="text-xs text-[#0B2A59] underline font-semibold">
                                        Unduh Lampiran Catatan Revisi Tersimpan
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="p-4 rounded-xl border border-blue-200 bg-blue-50/60">
                            <label class="flex items-start gap-3 cursor-pointer min-h-[44px]">
                                <input type="checkbox" name="persetujuan_komitmen" value="1" required
                                    class="mt-1 text-[#0B2A59] focus:ring-[#0B2A59] rounded"
                                    {{ old('persetujuan_komitmen', $finalReport->konfirmasi_hasil === 'setuju' || $review->persetujuan_komitmen) ? 'checked' : '' }}>
                                <span class="text-xs text-slate-800 leading-5">
                                    <strong>Konfirmasi Penilaian Laporan Akhir:</strong> Saya menyatakan penilaian laporan akhir ini objektif dan siap diserahkan ke P3M PKTJ.
                                </span>
                            </label>
                        </div>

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
