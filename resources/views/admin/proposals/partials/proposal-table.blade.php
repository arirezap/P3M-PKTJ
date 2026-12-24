<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                    <th class="py-4 px-4 min-w-[260px]">Kode & Judul Usulan</th>
                    <th class="py-4 px-4 min-w-[240px]">Tiga Jenis Berkas</th>
                    <th class="py-4 px-4 min-w-[180px]">Pengusul & Prodi</th>
                    <th class="py-4 px-4 min-w-[140px]">Tahun & Biaya</th>
                    <th class="py-4 px-4 min-w-[220px]">Status & Penilai</th>
                    <th class="py-4 px-4 text-right min-w-[180px]">Tindakan Admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($proposals as $prop)
                    @php
                        $waitingDays = $prop->created_at ? (int) $prop->created_at->diffInDays(now()) : 0;
                        $isLongWaiting = $waitingDays >= 3;

                        $defaultStage = $prop->resolveDefaultReviewStage();
                        $decisionStage = $prop->resolveDecisionStage();
                        $decisionStageLabel = $decisionStage ? (\App\Models\ProposalReview::STAGES[$decisionStage] ?? ucfirst($decisionStage)) : null;
                        $hasOverdueReview = $prop->hasOverdueActiveReview();
                        $activeReviews = $prop->reviews->reject(fn ($r) => $r->isRejected());
                        $rejectedReviews = $prop->reviews->filter(fn ($r) => $r->isRejected());
                        $needsReviewerQueue = $activeReviews->where('tahap_review', $defaultStage)->isEmpty()
                            && ! in_array($prop->status, ['draft', 'ditolak', 'archive'], true);

                        $statusBadge = match($prop->status) {
                            'diajukan' => 'bg-blue-100 text-blue-800',
                            'verifikasi_administrasi' => 'bg-indigo-100 text-indigo-800',
                            'sedang_direview' => 'bg-purple-100 text-purple-800',
                            'revisi' => 'bg-amber-100 text-amber-800',
                            'diterima' => 'bg-emerald-100 text-emerald-800',
                            'pelaksanaan' => 'bg-teal-100 text-teal-800',
                            'archive' => 'bg-slate-100 text-slate-800 border border-slate-300',
                            'ditolak' => 'bg-rose-100 text-rose-800',
                            default => 'bg-slate-100 text-slate-700',
                        };
                        $statusLabel = match($prop->status) {
                            'diajukan' => '1. Usulan Masuk',
                            'verifikasi_administrasi' => '2. Verifikasi Berkas',
                            'sedang_direview' => '3. Sedang Dinilai',
                            'revisi' => '4. Perbaikan Revisi',
                            'diterima' => '5. Didanai (Lolos)',
                            'pelaksanaan' => '6. Pelaksanaan & Monev',
                            'archive' => '7. Arsip Selesai',
                            'ditolak' => 'Ditolak',
                            default => ucwords(str_replace('_', ' ', $prop->status)),
                        };

                        $reviewsPayload = $prop->reviews->map(function ($r) {
                            $deadlineCountdown = null;
                            $isOverdue = false;
                            if ($r->batas_waktu_review) {
                                $deadlineDate = \Carbon\Carbon::parse($r->batas_waktu_review)->startOfDay();
                                $today = now()->startOfDay();
                                $diffDays = (int) $today->diffInDays($deadlineDate, false);
                                if ($diffDays > 0) {
                                    $deadlineCountdown = "Sisa {$diffDays} hari";
                                } elseif ($diffDays === 0) {
                                    $deadlineCountdown = 'Batas Hari ini';
                                } else {
                                    $absDiff = abs($diffDays);
                                    $deadlineCountdown = "Terlambat {$absDiff} hari";
                                    $isOverdue = true;
                                }
                            }

                            return [
                                'id' => $r->id,
                                'reviewer_name' => $r->reviewer ? $r->reviewer->name : 'Penilai',
                                'reviewer_nidn' => ($r->reviewer && $r->reviewer->nidn_nip) ? $r->reviewer->nidn_nip : '-',
                                'reviewer_prodi' => ($r->reviewer && $r->reviewer->prodi) ? ($r->reviewer->prodi->jenjang . ' ' . $r->reviewer->prodi->kode_prodi) : 'Umum',
                                'tahap_review' => $r->tahap_review ?? 'proposal',
                                'tahap_label' => $r->stageLabel(),
                                'status_review' => $r->status_review,
                                'is_rejected' => $r->isRejected(),
                                'alasan_penolakan' => $r->alasan_penolakan,
                                'ditolak_review_at' => $r->ditolak_review_at ? $r->ditolak_review_at->translatedFormat('d M Y H:i') : null,
                                'persetujuan_komitmen' => (bool) $r->persetujuan_komitmen,
                                'disetujui_review_at' => $r->disetujui_review_at ? $r->disetujui_review_at->translatedFormat('d M Y H:i') : null,
                                'batas_waktu_formatted' => $r->batas_waktu_review ? \Carbon\Carbon::parse($r->batas_waktu_review)->translatedFormat('d F Y') : '-',
                                'deadline_countdown' => $deadlineCountdown,
                                'is_overdue' => $isOverdue,
                                'skor' => $r->total_skor !== null ? number_format((float) $r->total_skor, 2) : '-',
                                'rekomendasi' => $r->rekomendasi ?? 'Belum ada rekomendasi',
                                'catatan_reviewer' => $r->catatan_reviewer ?? 'Belum ada catatan evaluasi',
                                'file_catatan_revisi' => $r->file_catatan_revisi ? asset('storage/' . $r->file_catatan_revisi) : null,
                            ];
                        });

                        $monevPayload = null;
                        if ($prop->monev) {
                            $monevFile = $prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran;
                            $monevPayload = [
                                'id' => $prop->monev->id,
                                'file_monev' => $monevFile ? asset('storage/' . $monevFile) : null,
                                'file_bukti_luaran' => $prop->monev->file_bukti_luaran ? asset('storage/' . $prop->monev->file_bukti_luaran) : null,
                                'status_monev' => $prop->monev->status_monev,
                                'status_monev_label' => \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($prop->monev->status_monev),
                                'skor_monev' => $prop->monev->total_skor_monev !== null ? number_format((float) $prop->monev->total_skor_monev, 2) : '-',
                                'catatan_monev' => $prop->monev->catatan_reviewer ?? 'Belum ada catatan evaluasi monev',
                                'tanggal_monev_formatted' => $prop->monev->tanggal_monev ? $prop->monev->tanggal_monev->translatedFormat('d F Y') : '-',
                            ];
                        }

                        $finalReportPayload = null;
                        if ($prop->finalReport) {
                            $finalReportPayload = [
                                'id' => $prop->finalReport->id,
                                'file_laporan' => $prop->finalReport->file_laporan_akhir ? asset('storage/' . $prop->finalReport->file_laporan_akhir) : null,
                                'file_spj' => ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj) ? asset('storage/' . ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj)) : null,
                                'file_revisi' => $prop->finalReport->file_revisi_laporan ? asset('storage/' . $prop->finalReport->file_revisi_laporan) : null,
                                'status_laporan' => $prop->finalReport->status_laporan,
                                'status_laporan_label' => \App\Models\ProposalFinalReport::statusLabel($prop->finalReport->status_laporan),
                                'skor_laporan' => $prop->finalReport->total_skor_laporan !== null ? number_format((float) $prop->finalReport->total_skor_laporan, 2) : '-',
                                'catatan_laporan' => $prop->finalReport->catatan_reviewer ?? 'Belum ada catatan penilaian laporan',
                                'file_catatan_revisi' => $prop->finalReport->file_catatan_revisi ? asset('storage/' . $prop->finalReport->file_catatan_revisi) : null,
                                'tanggal_penyerahan_formatted' => $prop->finalReport->tanggal_penyerahan ? $prop->finalReport->tanggal_penyerahan->translatedFormat('d F Y') : '-',
                                'identitas' => $prop->finalReport->resolvedIdentitas($prop),
                            ];
                        }

                        $propPayload = [
                            'id' => $prop->id,
                            'kode_usulan' => $prop->kode_usulan,
                            'jenis' => $prop->jenis,
                            'jenis_label' => $prop->jenis === 'pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian',
                            'judul' => $prop->judul,
                            'skema' => $prop->skema,
                            'sumber_dana' => $prop->sumber_dana,
                            'total_anggaran' => number_format($prop->total_anggaran, 0, ',', '.'),
                            'tahun_anggaran' => $prop->tahun_anggaran,
                            'created_at_formatted' => $prop->created_at ? $prop->created_at->translatedFormat('d F Y') : '-',
                            'waiting_days' => $waitingDays,
                            'is_long_waiting' => $isLongWaiting,
                            'has_reviewer' => $activeReviews->isNotEmpty(),
                            'conflicting_reviewer_ids' => $prop->conflictingReviewerIds(),
                            'default_review_stage' => $defaultStage,
                            'decision_stage' => $decisionStage,
                            'decision_stage_label' => $decisionStageLabel,
                            'available_review_stages' => $prop->availableReviewStages(),
                            'rejected_reviews' => $reviewsPayload->where('is_rejected', true)->values(),
                            'ketua_nama' => $prop->ketua->name ?? '-',
                            'ketua_nidn' => $prop->ketua->nidn_nip ?? '-',
                            'prodi' => ($prop->prodi->jenjang ?? '') . ' ' . ($prop->prodi->kode_prodi ?? '-'),
                            'file_proposal' => $prop->file_proposal ? asset('storage/' . $prop->file_proposal) : null,
                            'file_revisi' => $prop->file_revisi ? asset('storage/' . $prop->file_revisi) : null,
                            'file_monev' => ($prop->monev && ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran)) ? asset('storage/' . ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran)) : null,
                            'file_laporan' => ($prop->finalReport && $prop->finalReport->file_laporan_akhir) ? asset('storage/' . $prop->finalReport->file_laporan_akhir) : null,
                            'file_spj' => ($prop->finalReport && ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj)) ? asset('storage/' . ($prop->finalReport->file_bukti_spj ?? $prop->finalReport->file_spj)) : null,
                            'print_url' => route($routePrefix . '.print', $prop),
                            'reviews' => $reviewsPayload->values(),
                            'monev' => $monevPayload,
                            'final_report' => $finalReportPayload,
                        ];
                    @endphp
                    <tr class="{{ $hasOverdueReview ? 'bg-rose-50/40 hover:bg-rose-50/70' : 'hover:bg-slate-50/80' }} transition-colors align-top">
                        <!-- 1. Kode, Bidang, & Judul -->
                        <td class="py-4 px-4 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-[#0B2A59] tracking-wide">{{ $prop->kode_usulan }}</span>
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $prop->jenis === 'pengabdian' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-[#0B2A59] border border-blue-200' }}">
                                    {{ $prop->jenis === 'pengabdian' ? 'Pengabdian' : 'Penelitian' }}
                                </span>
                            </div>

                            <button type="button"
                                    @click="{{ $prop->status === 'archive' ? 'openArchiveDetail' : 'openDetail' }}({{ json_encode($propPayload) }})"
                                    class="text-left font-bold text-slate-900 hover:text-[#0B2A59] hover:underline leading-5 block">
                                <span>{{ $prop->judul }}</span>
                            </button>

                            <div class="text-xs text-slate-500 leading-4">
                                <span>Skema: <strong>{{ $prop->skema }}</strong></span>
                                <span class="mx-1">•</span>
                                <span>{{ $prop->sumber_dana ?? '-' }}</span>
                            </div>

                            @if($needsReviewerQueue)
                                <div>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg text-xs font-bold border leading-4 {{ $isLongWaiting ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200' }}">
                                        <span>Menunggu {{ $waitingDays }} hari di antrean</span>
                                    </span>
                                </div>
                            @endif
                        </td>

                        <!-- 2. Tiga Jenis Berkas -->
                        <td class="py-4 px-4 space-y-2">
                            @if($prop->status === 'archive')
                                <div>
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span>Dokumentasi Tuntas Diarsipkan</span>
                                    </span>
                                </div>
                            @endif

                            <!-- Berkas 1: Proposal -->
                            <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-slate-50 border border-slate-100">
                                <span class="font-semibold text-slate-800">1. Proposal</span>
                                <div class="flex items-center gap-1">
                                    @if($prop->file_proposal)
                                        <a href="{{ asset('storage/' . $prop->file_proposal) }}" target="_blank" class="px-2 py-1 rounded bg-blue-50 text-[#0B2A59] font-semibold border border-blue-200 hover:bg-blue-100">Unduh</a>
                                    @else
                                        <span class="text-slate-400 italic">Belum Ada</span>
                                    @endif
                                    @if($prop->file_revisi)
                                        <a href="{{ asset('storage/' . $prop->file_revisi) }}" target="_blank" class="px-2 py-1 rounded bg-amber-50 text-amber-800 font-semibold border border-amber-200 hover:bg-amber-100">Revisi</a>
                                    @endif
                                </div>
                            </div>

                            <!-- Berkas 2: Monev -->
                            <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-slate-50 border border-slate-100">
                                <span class="font-semibold text-slate-800">2. Monev</span>
                                <div class="flex items-center gap-1">
                                    @if($prop->monev)
                                        <span class="px-2 py-1 rounded text-xs font-semibold bg-indigo-100 text-indigo-800">
                                            {{ \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($prop->monev->status_monev) }}
                                        </span>
                                    @endif
                                    @if($prop->monev && ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran))
                                        <a href="{{ asset('storage/' . ($prop->monev->file_laporan_kemajuan ?? $prop->monev->file_bukti_luaran)) }}" target="_blank" class="px-2 py-1 rounded bg-indigo-50 text-indigo-800 font-semibold border border-indigo-200 hover:bg-indigo-100">Unduh</a>
                                    @elseif(!$prop->monev)
                                        <span class="text-slate-400 italic">Belum Ada</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Berkas 3: Laporan Kegiatan -->
                            <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-slate-50 border border-slate-100">
                                <span class="font-semibold text-slate-800">3. Laporan Kegiatan</span>
                                <div class="flex items-center gap-1">
                                    @if($prop->finalReport)
                                        <span class="px-2 py-1 rounded text-xs font-semibold bg-teal-100 text-teal-800">
                                            {{ \App\Models\ProposalFinalReport::statusLabel($prop->finalReport->status_laporan) }}
                                        </span>
                                    @endif
                                    @if($prop->finalReport && $prop->finalReport->file_laporan_akhir)
                                        <a href="{{ asset('storage/' . $prop->finalReport->file_laporan_akhir) }}" target="_blank" class="px-2 py-1 rounded bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200 hover:bg-emerald-100">Laporan</a>
                                    @elseif(!$prop->finalReport)
                                        <span class="text-slate-400 italic">Belum Ada</span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- 3. Pengusul & Prodi -->
                        <td class="py-4 px-4 space-y-1">
                            <div class="font-bold text-slate-800 leading-4">{{ $prop->ketua->name ?? '-' }}</div>
                            <div class="text-xs text-slate-500">NIDN: {{ $prop->ketua->nidn_nip ?? '-' }}</div>
                            <div class="pt-1">
                                <span class="px-2 py-1 rounded text-xs font-bold bg-blue-50 text-[#0B2A59] border border-blue-200">
                                    {{ trim(($prop->prodi->jenjang ?? '') . ' ' . ($prop->prodi->kode_prodi ?? '-')) }}
                                </span>
                            </div>
                        </td>

                        <!-- 4. Tahun & Biaya -->
                        <td class="py-4 px-4 space-y-1">
                            <div class="font-bold text-slate-800">TA {{ $prop->tahun_anggaran }}</div>
                            <div class="text-slate-600 font-semibold">
                                Rp {{ number_format((float) $prop->total_anggaran, 0, ',', '.') }}
                            </div>
                            @if($prop->status === 'archive')
                                <div class="pt-1">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Realisasi 100%
                                    </span>
                                </div>
                            @endif
                        </td>

                        <!-- 5. Status, Penilai Aktif, & Riwayat Penolakan Penilai -->
                        <td class="py-4 px-4 space-y-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusBadge }} leading-4 inline-block">
                                {{ $statusLabel }}
                            </span>

                            @if($activeReviews->isNotEmpty())
                                <div class="space-y-2">
                                    @foreach($activeReviews as $rev)
                                        @php
                                            $revIsOverdue = $rev->status_review !== \App\Models\ProposalReview::STATUS_SELESAI
                                                && $rev->batas_waktu_review !== null
                                                && \Carbon\Carbon::parse($rev->batas_waktu_review)->startOfDay()->lt(now()->startOfDay());
                                        @endphp
                                        <div class="p-2 rounded-lg {{ $revIsOverdue ? 'bg-rose-50 border-rose-300' : 'bg-slate-50 border-slate-200' }} border text-xs space-y-1">
                                            <div class="flex flex-wrap items-center justify-between gap-1">
                                                <span class="font-semibold text-slate-800">{{ $rev->reviewer->name ?? 'Penilai' }}</span>
                                                <span class="px-2 py-1 rounded bg-blue-50 text-[#0B2A59] font-semibold border border-blue-200">{{ $rev->stageLabel() }}</span>
                                            </div>
                                            <div class="flex flex-wrap items-center justify-between gap-1 text-slate-500">
                                                <span>Skor: <strong>{{ $rev->total_skor !== null ? number_format((float) $rev->total_skor, 2) : '-' }}</strong></span>
                                                <span>{{ $rev->status_review === \App\Models\ProposalReview::STATUS_SELESAI ? 'Selesai Menilai' : ($rev->persetujuan_komitmen || $rev->disetujui_review_at ? 'Setuju Menilai' : 'Menunggu Konfirmasi') }}</span>
                                            </div>
                                            @if($revIsOverdue)
                                                <div class="pt-1">
                                                    <span class="inline-flex items-center px-2 py-1 rounded bg-rose-100 text-rose-800 border border-rose-300 font-bold text-xs leading-4">
                                                        Terlambat {{ abs((int) now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($rev->batas_waktu_review)->startOfDay(), false)) }} hari
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($rejectedReviews->isEmpty())
                                <span class="text-xs text-amber-800 font-medium block">Belum ditugaskan ke penilai</span>
                            @endif

                            @if($rejectedReviews->isNotEmpty())
                                <div class="p-2 rounded-xl bg-rose-50 border border-rose-200 space-y-2">
                                    <span class="text-xs font-bold text-rose-900 block leading-4">Riwayat Penolakan Penilai</span>
                                    @foreach($rejectedReviews as $rej)
                                        <div class="p-2 rounded-lg bg-white border border-rose-200 text-xs text-rose-950 space-y-1">
                                            <div class="font-semibold">
                                                {{ $rej->reviewer->name ?? 'Penilai' }} ({{ $rej->stageLabel() }})
                                            </div>
                                            <div class="text-rose-800 leading-4">
                                                Alasan: {{ $rej->alasan_penolakan ?? '-' }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </td>

                        <!-- 6. Tindakan Admin -->
                        <td class="py-4 px-4 text-right space-y-2">
                            @if($prop->status === 'archive')
                                <button type="button"
                                        @click="openArchiveDetail({{ json_encode($propPayload) }})"
                                        class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold min-h-[44px] leading-4">
                                    <span>Dokumen Arsip Lengkap</span>
                                </button>

                                <a href="{{ route($routePrefix . '.print', $prop) }}" target="_blank"
                                   class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-blue-50 text-[#0B2A59] border border-blue-200 hover:bg-blue-100 text-xs font-semibold min-h-[44px] leading-4">
                                    <span>Cetak Rekapitulasi</span>
                                </a>

                                <form method="POST" action="{{ route($routePrefix . '.restore', $prop) }}" onsubmit="return confirm('Apakah Anda yakin ingin membuka kembali kegiatan ini ke tahap pelaksanaan?');">
                                    @csrf
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold min-h-[44px] leading-4">
                                        <span>Buka Kembali</span>
                                    </button>
                                </form>
                            @else
                                @if($decisionStage)
                                    <button type="button"
                                            @click="openDecision({{ json_encode($propPayload) }})"
                                            class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold min-h-[44px] leading-4">
                                        <span>Tetapkan Keputusan ({{ $decisionStageLabel }})</span>
                                    </button>
                                @endif

                                <button type="button"
                                        @click="openTracking({{ json_encode($propPayload) }})"
                                        class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold min-h-[44px] leading-4">
                                    <span>Pantau Tahapan Berkas</span>
                                </button>

                                <button type="button"
                                        @click="openAssignDirect({{ json_encode($propPayload) }})"
                                        class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold min-h-[44px] leading-4">
                                    <span>Tugaskan Penilai</span>
                                </button>

                                <form method="POST" action="{{ route($routePrefix . '.update-status', $prop) }}" class="flex items-center gap-1 justify-end">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" aria-label="Ubah status usulan" class="min-h-[44px] border-slate-300 rounded-xl text-xs leading-4 py-1 w-full">
                                        <option value="diajukan" {{ $prop->status === 'diajukan' ? 'selected' : '' }}>1. Usulan Masuk</option>
                                        <option value="verifikasi_administrasi" {{ $prop->status === 'verifikasi_administrasi' ? 'selected' : '' }}>2. Verifikasi</option>
                                        <option value="sedang_direview" {{ $prop->status === 'sedang_direview' ? 'selected' : '' }}>3. Sedang Dinilai</option>
                                        <option value="revisi" {{ $prop->status === 'revisi' ? 'selected' : '' }}>4. Revisi</option>
                                        <option value="diterima" {{ $prop->status === 'diterima' ? 'selected' : '' }}>5. Didanai</option>
                                        <option value="pelaksanaan" {{ $prop->status === 'pelaksanaan' ? 'selected' : '' }}>6. Pelaksanaan</option>
                                        <option value="archive" {{ $prop->status === 'archive' ? 'selected' : '' }}>7. Arsip Selesai</option>
                                        <option value="ditolak" {{ $prop->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                    <button type="submit" class="min-h-[44px] px-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs leading-4">
                                        Simpan
                                    </button>
                                </form>

                                @if(in_array($prop->status, ['diterima', 'pelaksanaan'], true))
                                    <form method="POST" action="{{ route($routePrefix . '.archive', $prop) }}" onsubmit="return confirm('Arsipkan kegiatan ini sebagai selesai?');">
                                        @csrf
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 text-xs font-semibold min-h-[44px] leading-4">
                                            Arsipkan Kegiatan
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 px-4 text-center text-slate-500 text-sm">
                            Belum ada data usulan yang sesuai dengan filter atau tab yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($proposals->hasPages())
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $proposals->links() }}
        </div>
    @endif
</div>
