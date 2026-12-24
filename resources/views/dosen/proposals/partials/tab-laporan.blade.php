<div x-show="activeTab === 'laporan'"
     x-cloak
     id="panel-laporan"
     role="tabpanel"
     aria-labelledby="tab-laporan"
     class="space-y-6">

    @if(! $isPostProposalUnlocked)
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div class="space-y-2">
                    <h2 class="text-base font-bold text-slate-900 leading-6">Fase 3. Laporan Kegiatan Belum Terbuka</h2>
                    <p class="text-xs text-slate-600 leading-5 max-w-2xl">
                        Penyusunan Laporan Akhir, realisasi anggaran 100%, serta pemutakhiran luaran definitif akan terbuka setelah proposal Anda dinyatakan <strong>Diterima &amp; Didanai</strong> oleh P3M PKTJ.
                    </p>
                    <button type="button" @click="selectTab('proposal')"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                        Kembali ke Tab 1. Proposal
                    </button>
                </div>
            </div>
        </div>
    @elseif(! $reportSubmitted)
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">Laporan Akhir &amp; Realisasi Anggaran 100%</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">
                        Penyerahan dokumen naskah laporan akhir kegiatan (PDF), pembukuan serapan anggaran 100%, berkas SPJ, dan pemutakhiran luaran definitif.
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0B2A59] border border-blue-200 self-start sm:self-auto">
                    {{ $finalReport ? 'Draf Identitas Tersimpan' : 'Belum Diserahkan' }}
                </span>
            </div>

            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-xs text-slate-700 leading-5 space-y-1">
                    <div class="font-bold text-slate-900">
                        {{ $finalReport ? 'Draf Identitas Tersimpan' : 'Mulai Penyusunan Laporan Akhir' }}
                    </div>
                    <p>Setelah dikirimkan, progres laporan mengikuti 4 tahap baku: 1. Terkirim, 2. Proses Penilaian, 3. Revisi (bila ada), dan 4. Selesai.</p>
                </div>
                @if($finalReport)
                    <a href="{{ route('dosen.final-reports.create', ['proposal' => $proposal, 'sub' => 1]) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 transition-colors leading-4 whitespace-nowrap">
                        Lanjutkan Laporan Akhir
                    </a>
                @else
                    <a href="{{ route('dosen.proposals.final-report.create', $proposal) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors leading-4 whitespace-nowrap">
                        Unggah Laporan Akhir
                    </a>
                @endif
            </div>
        </div>
    @else
        <!-- Pelacak 4 Tahap Baku Laporan Kegiatan (1..4 tanpa nomor lompat) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Status Penelaahan Laporan Akhir</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">
                        Diserahkan pada: {{ $finalReport->tanggal_penyerahan ? $finalReport->tanggal_penyerahan->translatedFormat('d F Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold leading-4 border {{ $finalReport->status_laporan === 'diterima' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($finalReport->status_laporan === 'revisi' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-blue-50 text-[#0B2A59] border-blue-200') }}">
                    {{ \App\Models\ProposalFinalReport::statusLabel($finalReport->status_laporan) }}
                </span>
            </div>

            @php
                $reportSteps = [
                    1 => ['label' => '1. Terkirim', 'desc' => 'Laporan diserahkan ke P3M PKTJ'],
                    2 => ['label' => '2. Proses Penilaian', 'desc' => 'Penilaian oleh penilai PKTJ'],
                    3 => ['label' => '3. Revisi', 'desc' => 'Perbaikan laporan (bila diminta)'],
                    4 => ['label' => '4. Selesai', 'desc' => 'Laporan diterima dan diarsipkan'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($reportSteps as $rNum => $rInfo)
                    @php
                        $isPassed = ($rNum < $reportStage) || ($rNum === 4 && $reportStage === 4);
                        $isCurrent = ($rNum === $reportStage);
                    @endphp
                    <div class="p-4 rounded-xl border flex items-start gap-3 transition-colors {{ $isCurrent ? 'border-[#0B2A59] bg-blue-50/40 ring-1 ring-[#0B2A59]' : ($isPassed ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50') }}">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $isCurrent ? 'bg-[#0B2A59] text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700') }}">
                            @if($isPassed && ! $isCurrent)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $rNum }}
                            @endif
                        </div>
                        <div>
                            <div class="text-xs font-bold leading-4 {{ $isCurrent ? 'text-[#0B2A59]' : ($isPassed ? 'text-emerald-900' : 'text-slate-700') }}">{{ $rInfo['label'] }}</div>
                            <div class="text-xs text-slate-500 leading-4 mt-1">{{ $rInfo['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Panel Revisi Laporan Inline (Hitung Mundur + Unduh Catatan Revisi + Unggah Revisi) -->
            @if($finalReport->status_laporan === 'revisi')
                @php
                    $rDeadline = $reportRevisionMeta['deadline'];
                    $rSisaHari = $reportRevisionMeta['sisaHari'];
                    $rIsExpired = $reportRevisionMeta['isExpired'];
                    $rNoteFiles = $reportRevisionMeta['noteFiles'];
                    $rLatestReview = $reportRevisionMeta['latestReview'];
                @endphp
                <div class="p-5 sm:p-6 rounded-2xl border space-y-4 {{ $rIsExpired ? 'bg-rose-50 border-rose-200' : 'bg-amber-50 border-amber-200' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-amber-200/80 pb-4">
                        <div class="space-y-1">
                            <div class="text-xs font-bold uppercase tracking-wider {{ $rIsExpired ? 'text-rose-900' : 'text-amber-900' }} leading-4">
                                Permintaan Perbaikan Laporan Akhir &amp; Batas Waktu Revisi
                            </div>
                            <div class="text-sm font-bold text-slate-900 leading-5">
                                Batas Akhir: {{ $rDeadline->translatedFormat('l, d F Y') }} Pukul 23:59 WIB
                            </div>
                        </div>
                        <div class="px-4 py-2 rounded-xl bg-white border {{ $rIsExpired ? 'border-rose-300 text-rose-700' : 'border-amber-300 text-amber-900' }} text-center flex-shrink-0">
                            <div class="text-xs text-slate-500 leading-4">Hitung Mundur</div>
                            <div class="text-base font-bold leading-6">
                                @if($rIsExpired)
                                    Kedaluwarsa
                                @elseif($rSisaHari <= 0)
                                    Hari Ini
                                @else
                                    {{ $rSisaHari }} Hari
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($finalReport->catatan_reviewer || $rLatestReview?->catatan_reviewer)
                        <div class="p-4 rounded-xl bg-white border border-amber-200 text-xs text-slate-800 leading-5 space-y-1">
                            <div class="font-bold text-slate-900">Catatan Evaluasi Penilai Laporan:</div>
                            <p class="whitespace-pre-line">{{ $finalReport->catatan_reviewer ?? $rLatestReview?->catatan_reviewer }}</p>
                        </div>
                    @endif

                    @if(!empty($rNoteFiles))
                        <div class="flex flex-wrap items-center gap-3">
                            @foreach($rNoteFiles as $rNotePath)
                                <a href="{{ asset('storage/' . $rNotePath) }}" target="_blank"
                                   class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold text-rose-900 bg-white border border-rose-300 hover:bg-rose-50 transition-colors leading-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Unduh Berkas Catatan Revisi Penilai</span>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('dosen.proposals.final-report.revision', $proposal) }}" enctype="multipart/form-data" class="space-y-4 pt-2 border-t border-amber-200/80">
                        @csrf
                        <input type="hidden" name="redirect_to" value="workspace">

                        <div class="space-y-2">
                            <label for="workspace_file_revisi_laporan" class="block text-xs font-bold text-slate-900 leading-4">
                                Unggah Berkas Revisi Laporan Akhir (PDF, Maks. 20 MB) <span class="text-rose-600">*</span>
                            </label>
                            <input type="file"
                                   id="workspace_file_revisi_laporan"
                                   name="file_revisi_laporan"
                                   accept=".pdf"
                                   required
                                   class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">
                            @error('file_revisi_laporan')
                                <p class="text-xs text-rose-700 font-medium leading-4">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-bold text-white bg-amber-700 hover:bg-amber-800 transition-colors leading-4">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Unggah Berkas Revisi Laporan (PDF)</span>
                            </button>
                            <a href="{{ route('dosen.final-reports.create', ['proposal' => $proposal, 'sub' => 1, 'edit' => 1]) }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold text-[#0B2A59] bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                                Ubah Data Identitas &amp; Laporan
                            </a>
                        </div>
                    </form>
                </div>
            @elseif($finalReport->total_skor_laporan !== null || $finalReport->catatan_reviewer)
                <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-slate-800">Ulasan &amp; Skor Penilai Laporan:</span>
                        @if($finalReport->total_skor_laporan !== null)
                            <span class="px-3 py-1 rounded text-xs font-bold bg-[#0B2A59] text-white">
                                Skor Akhir: {{ number_format((float) $finalReport->total_skor_laporan, 1) }}
                            </span>
                        @endif
                    </div>
                    @if($finalReport->catatan_reviewer)
                        <p class="text-xs text-slate-700 leading-5 bg-white p-3 rounded-lg border border-slate-200 whitespace-pre-line">{{ $finalReport->catatan_reviewer }}</p>
                    @endif
                </div>
            @endif

            <!-- Tombol Unduh Dokumen Laporan -->
            @if($finalReport->nama_berkas_laporan)
                <div class="text-xs text-slate-600 leading-4">
                    <strong>Keterangan Berkas Laporan:</strong> {{ $finalReport->nama_berkas_laporan }}
                </div>
            @endif
            <div class="pt-2 flex flex-wrap items-center gap-3">
                @if($finalReport->file_laporan_akhir)
                    <a href="{{ asset('storage/' . $finalReport->file_laporan_akhir) }}" target="_blank"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Naskah Laporan Akhir (PDF)</span>
                    </a>
                @endif
                @if($finalReport->file_revisi_laporan)
                    <a href="{{ asset('storage/' . $finalReport->file_revisi_laporan) }}" target="_blank"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-amber-900 bg-amber-100 hover:bg-amber-200 transition-colors leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Naskah Revisi (PDF)</span>
                    </a>
                @endif
                @if($finalReport->file_bukti_spj)
                    <a href="{{ asset('storage/' . $finalReport->file_bukti_spj) }}" target="_blank"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-emerald-900 bg-emerald-100 hover:bg-emerald-200 transition-colors leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Rekapitulasi SPJ Belanja</span>
                    </a>
                @endif
                <a href="{{ route('dosen.proposals.final-report.show', $proposal) }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4 transition-colors">
                    Lihat Detail Penuh Laporan
                </a>
            </div>
        </div>

        <!-- Identitas Laporan Kegiatan -->
        @php $identitas = $finalReport->resolvedIdentitas($proposal); @endphp
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">1. Identitas Laporan Kegiatan</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Isian umum laporan kegiatan yang dilaporkan oleh ketua pelaksana.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs leading-4">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-500 block">Jenis Kegiatan</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['jenis_label'] }}</strong>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-500 block">Tahun Pelaksanaan</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['tahun'] }}</strong>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-500 block">Bidang Fokus</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['bidang_fokus'] }}</strong>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-500 block">Topik Kegiatan</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['topik_kegiatan'] }}</strong>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2">
                    <span class="text-slate-500 block">Kata Kunci</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['kata_kunci'] }}</strong>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2">
                    <span class="text-slate-500 block">Lokasi Kegiatan</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['lokasi_penelitian'] }}</strong>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2 lg:col-span-4">
                    <span class="text-slate-500 block">Judul Laporan Kegiatan</span>
                    <strong class="text-slate-900 mt-1 block leading-5">{{ $identitas['judul'] }}</strong>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2 lg:col-span-4">
                    <span class="text-slate-500 block font-semibold">Abstrak Laporan Kegiatan</span>
                    <p class="text-slate-700 mt-2 leading-5 whitespace-pre-line">{{ $identitas['abstrak'] }}</p>
                </div>
            </div>
        </div>

        <!-- Realisasi Serapan Anggaran 100% -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Realisasi Serapan Anggaran Biaya (100%)</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">Perbandingan antara usulan RAB yang disetujui dengan realisasi belanja fisik.</p>
                </div>
                <div class="text-sm font-extrabold text-emerald-700 leading-5">
                    Total Realisasi: Rp {{ number_format($finalReport->total_realisasi_anggaran, 0, ',', '.') }}
                </div>
            </div>

            @if(!empty($finalReport->rincian_realisasi) && is_array($finalReport->rincian_realisasi))
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                                <th class="py-3 px-4">Kategori Belanja</th>
                                <th class="py-3 px-4">Uraian Kebutuhan</th>
                                <th class="py-3 px-4 text-right">Rencana Usulan</th>
                                <th class="py-3 px-4 text-right">Realisasi</th>
                                <th class="py-3 px-4">Keterangan / Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($finalReport->rincian_realisasi as $row)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-4 font-semibold text-slate-700 capitalize whitespace-nowrap">
                                        {{ str_replace('_', ' ', $row['kategori'] ?? '-') }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-800">
                                        {{ $row['uraian'] ?? '-' }}
                                        @if(!empty($row['is_tambahan']))
                                            <span class="ml-2 px-2 py-1 rounded bg-amber-100 text-amber-900 text-xs font-semibold">Pos Tambahan</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        Rp {{ number_format((float) ($row['anggaran_usulan'] ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold text-slate-900 whitespace-nowrap">
                                        Rp {{ number_format((float) ($row['realisasi'] ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">{{ $row['keterangan'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 border-t-2 border-slate-300 font-bold text-slate-900">
                                <td colspan="3" class="py-3 px-4 text-right">TOTAL REALISASI SERAPAN:</td>
                                <td class="py-3 px-4 text-right text-emerald-800 whitespace-nowrap">
                                    Rp {{ number_format($finalReport->total_realisasi_anggaran, 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="p-4 rounded-xl bg-slate-50 text-xs text-slate-700 flex items-center justify-between">
                    <span>Total Serapan Anggaran yang Dilaporkan:</span>
                    <strong class="text-sm font-bold text-emerald-700">Rp {{ number_format($finalReport->total_realisasi_anggaran, 0, ',', '.') }}</strong>
                </div>
            @endif
        </div>

        @if(!empty($finalReport->capaian_luaran['items']) && is_array($finalReport->capaian_luaran['items']))
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Capaian Luaran &amp; Bukti Pendukung</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    @foreach($finalReport->capaian_luaran['items'] as $outItem)
                        @php
                            $stCode = $outItem['status_capaian'] ?? 'proses';
                            $stLabel = \App\Models\ProposalFinalReport::OUTPUT_STATUSES[$stCode] ?? 'Dalam Proses';
                        @endphp
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#0B2A59]">{{ $outItem['jenis'] ?? 'Luaran' }}</span>
                                <span class="px-2 py-1 rounded-lg font-semibold {{ $stCode === 'tercapai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $stLabel }}
                                </span>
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
    @endif
</div>
