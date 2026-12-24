@extends('layouts.dashboard')

@section('title', 'Evaluasi Pemantauan dan Evaluasi (Monev) - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Penilai P3M')

@section('content')
@php
    $isPenelitian = ($proposal->jenis === 'penelitian');
    $mcValues = $mcSchema ?? \App\Models\ProposalMonev::multipleChoiceSchema($proposal->jenis);
    $essayValues = $essaySchema ?? \App\Models\ProposalMonev::essaySchema($proposal->jenis);
    $monevRubric = $rubric ?? \App\Models\ProposalReview::monevRubric($proposal->jenis);
    $scale = $scoreScale ?? \App\Models\ProposalReview::SCORE_SCALE;
    $scores = $savedScores ?? $review->stageDetailScores(\App\Models\ProposalReview::STAGE_MONEV);
@endphp

<div class="space-y-6">
    @include('reviewer.reviews.partials.split-header', [
        'review' => $review,
        'stageTitle' => 'Evaluasi Pemantauan dan Evaluasi (Monev)',
        'stageSubtitle' => 'Penelaahan 14 jawaban instrumen Monev dan penilaian 7 komponen capaian kinerja.',
        'showStageSwitcher' => false,
        'showProposalBackLink' => true,
    ])

    @if(!$review->isRejected())
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- PANEL KIRI: 14 Jawaban Monev & Identitas/Berkas Bukti -->
            <div x-data="{ leftTab: 'answers' }" class="lg:col-span-5 xl:col-span-6 lg:sticky lg:top-6 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <!-- Tab Pengalih Panel Kiri -->
                <div class="p-4 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                            @click="leftTab = 'answers'"
                            :class="leftTab === 'answers' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-semibold transition-colors min-h-[44px] leading-4">
                            14 Jawaban Monev
                        </button>
                        <button type="button"
                            @click="leftTab = 'evidence'"
                            :class="leftTab === 'evidence' ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-semibold transition-colors min-h-[44px] leading-4">
                            Identitas & Berkas Bukti
                        </button>
                    </div>

                    @if($monev->file_bukti_luaran)
                        <a href="{{ asset('storage/' . $monev->file_bukti_luaran) }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-[#0B2A59] text-white text-xs font-semibold hover:bg-blue-900 transition-colors min-h-[44px] leading-4">
                            <span>Unduh Bukti Luaran</span>
                        </a>
                    @endif
                </div>

                <!-- Konten Tab 14 Jawaban Monev -->
                <div x-show="leftTab === 'answers'" class="p-5 space-y-6 lg:max-h-[720px] lg:overflow-y-auto text-xs leading-5">
                    <div class="space-y-3">
                        <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-2">
                            Bagian 1: 7 Capaian Kinerja (Pilihan Ganda)
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($mcValues as $item)
                                @php
                                    $field = $item['field'];
                                    $rawValue = $monev->{$field};
                                    $displayValue = $item['options'][$rawValue] ?? ($rawValue ? str_replace('_', ' ', ucfirst((string) $rawValue)) : '-');
                                @endphp
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 {{ $loop->last ? 'sm:col-span-2' : '' }}">
                                    <span class="text-slate-500 block leading-4">{{ $item['number'] }}. {{ $item['title'] }}</span>
                                    <strong class="text-slate-900 font-semibold block mt-1 leading-4">{{ $displayValue }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-3">
                        <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-2">
                            Bagian 2: 7 Uraian Pelaksanaan Lapangan (Essai)
                        </h2>
                        <div class="space-y-3">
                            @foreach($essayValues as $item)
                                @php
                                    $field = $item['field'];
                                    $answer = $monev->{$field};
                                @endphp
                                <div class="p-3 rounded-xl border border-slate-200 bg-white space-y-1">
                                    <span class="font-bold text-slate-800 block leading-4">{{ $item['number'] }}. {{ $item['title'] }}</span>
                                    <p class="text-slate-700 leading-5 whitespace-pre-line">{{ $answer ?: '-' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Konten Tab Identitas & Berkas Bukti -->
                <div x-show="leftTab === 'evidence'" x-cloak class="p-5 space-y-4 text-xs leading-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-500 block">Tanggal Pengisian Monev</span>
                            <strong class="text-slate-900 block mt-1">{{ $monev->tanggal_monev ? $monev->tanggal_monev->translatedFormat('d F Y') : '-' }}</strong>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-500 block">Status Instrumen Monev</span>
                            <strong class="text-[#0B2A59] block mt-1">{{ \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev->status_monev) }}</strong>
                        </div>
                    </div>

                    @if($monev->file_bukti_luaran)
                        <div class="space-y-2">
                            <span class="font-bold text-slate-800 block">Lampiran Berkas Bukti Luaran</span>
                            <a href="{{ asset('storage/' . $monev->file_bukti_luaran) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 text-[#0B2A59] font-semibold hover:bg-slate-100 min-h-[44px]">
                                <span>Buka / Unduh Bukti Luaran</span>
                            </a>
                        </div>
                    @else
                        <div class="p-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-500">
                            Pengusul tidak melampirkan berkas bukti tambahan pada tahap Monev ini.
                        </div>
                    @endif
                </div>
            </div>

            <!-- PANEL KANAN: Borang Rubrik 7 Komponen Monev & Komentar -->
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
                <form method="POST" action="{{ route('reviewer.reviews.monev.update', $review) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('reviewer.reviews.partials.rubric-scorer', [
                        'rubric' => $monevRubric,
                        'scoreScale' => $scale,
                        'savedScores' => $scores,
                        'isRubricLocked' => $isRubricLocked ?? false,
                        'rubricHeading' => 'Rubrik Penilaian Monev (' . count($monevRubric) . ' Komponen)',
                        'totalLabel' => 'Total Nilai Monev',
                    ])

                    <div class="pt-4 border-t border-slate-200 space-y-4">
                        <!-- Komentar Penilai -->
                        <div class="space-y-2">
                            <label for="catatan_reviewer" class="block text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">
                                Komentar Penilai <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="catatan_reviewer" name="catatan_reviewer" rows="5" required minlength="10"
                                placeholder="{{ $isPenelitian
                                    ? 'Tuliskan catatan kemajuan penelitian, kesesuaian jadwal riset, dan saran pencapaian luaran sebelum laporan akhir...'
                                    : 'Tuliskan catatan kemajuan pengabdian, ketercapaian program bersama mitra, dan saran tindak lanjut sebelum laporan akhir...' }}"
                                class="w-full p-3 rounded-xl border border-slate-300 focus:border-[#0B2A59] focus:ring-[#0B2A59] text-xs leading-5">{{ old('catatan_reviewer', $monev->catatan_reviewer) }}</textarea>
                        </div>

                        <!-- Kotak Centang Konfirmasi -->
                        <div class="p-4 rounded-xl border border-blue-200 bg-blue-50/60">
                            <label class="flex items-start gap-3 cursor-pointer min-h-[44px]">
                                <input type="checkbox" name="persetujuan_komitmen" value="1" required
                                    class="mt-1 text-[#0B2A59] focus:ring-[#0B2A59] rounded"
                                    {{ old('persetujuan_komitmen', $monev->konfirmasi_hasil === 'setuju' || $review->persetujuan_komitmen) ? 'checked' : '' }}>
                                <span class="text-xs text-slate-800 leading-5">
                                    <strong>Konfirmasi Penilaian Monev:</strong> Saya menyatakan penilaian capaian antara ini objektif dan siap diserahkan ke P3M PKTJ.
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
