<div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5 shadow-sm">
    <!-- Header & Filter Bidang -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div>
            <h2 class="text-base font-bold text-[#0B2A59] leading-6">Daftar Penugasan Penilaian</h2>
            <p class="text-xs text-slate-500 leading-4 mt-1">Konfirmasi kesediaan penugasan baru atau lanjutkan penilaian Proposal, Monev, dan Laporan Akhir.</p>
        </div>

        <div class="inline-flex flex-wrap p-1 bg-slate-100 rounded-xl border border-slate-200 text-xs font-medium self-start lg:self-auto gap-1">
            @foreach(['semua' => 'Semua Bidang', 'penelitian' => 'Penelitian', 'pengabdian' => 'Pengabdian'] as $tabKey => $tabLabel)
                <a href="{{ route($targetRoute, array_filter(['tab' => $tabKey, 'tahap' => $tahap !== 'semua' ? $tahap : null, 'status' => $status !== 'aktif' ? $status : null, 'search' => $search ?: null])) }}"
                   class="inline-flex items-center min-h-[44px] px-4 py-2 rounded-lg transition-colors {{ $tab === $tabKey ? 'bg-[#0B2A59] text-white font-bold shadow-sm' : 'text-slate-700 hover:bg-white/60' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Bilah Filter Tahap, Status & Pencarian -->
    <form method="GET" action="{{ route($targetRoute) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 text-xs">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <div class="lg:col-span-3">
            <select name="tahap" aria-label="Filter Tahap"
                    class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                <option value="semua" {{ $tahap === 'semua' ? 'selected' : '' }}>Semua Tahap Berkas</option>
                <option value="proposal" {{ $tahap === 'proposal' ? 'selected' : '' }}>Proposal</option>
                <option value="monev" {{ $tahap === 'monev' ? 'selected' : '' }}>Monev</option>
                <option value="laporan_akhir" {{ $tahap === 'laporan_akhir' ? 'selected' : '' }}>Laporan Akhir</option>
            </select>
        </div>

        <div class="lg:col-span-3">
            <select name="status" aria-label="Filter Status"
                    class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Antrean Aktif (Semua)</option>
                <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu Konfirmasi ({{ $stats['menunggu'] }})</option>
                <option value="proses" {{ $status === 'proses' ? 'selected' : '' }}>Sedang Dinilai ({{ $stats['sedang_dinilai'] }})</option>
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai Dinilai ({{ $stats['selesai'] }})</option>
                <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak ({{ $stats['ditolak'] }})</option>
            </select>
        </div>

        <div class="lg:col-span-4">
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari kode usulan, judul, atau nama ketua..."
                   class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs">
        </div>

        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold transition-colors">
                Terapkan
            </button>
            @if($tab !== 'semua' || $tahap !== 'semua' || $status !== 'aktif' || $search !== '')
                <a href="{{ route($targetRoute) }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @if($reviews->isEmpty())
        <div class="p-8 text-center text-xs text-slate-500 border border-dashed border-slate-200 rounded-xl space-y-2">
            <div class="font-semibold text-slate-700 text-sm">Tidak ada penugasan yang sesuai dengan filter saat ini.</div>
            <p>Ubah penyaringan tahap atau status di atas, atau tunggu penugasan baru dari Admin P3M.</p>
        </div>
    @else
        <!-- Tampilan Kartu Ponsel -->
        <div class="space-y-4 md:hidden">
            @foreach($reviews as $rev)
                @php
                    $stageKey = $rev->tahap_review ?: \App\Models\ProposalReview::STAGE_PROPOSAL;
                    $assessRoute = match ($stageKey) {
                        \App\Models\ProposalReview::STAGE_MONEV => route('reviewer.reviews.monev.show', $rev),
                        \App\Models\ProposalReview::STAGE_FINAL_REPORT => route('reviewer.reviews.final-report.show', $rev),
                        default => route('reviewer.reviews.show', $rev),
                    };
                    $assessLabel = match ($stageKey) {
                        \App\Models\ProposalReview::STAGE_MONEV => 'Nilai Monev',
                        \App\Models\ProposalReview::STAGE_FINAL_REPORT => 'Nilai Laporan',
                        default => 'Nilai Proposal',
                    };
                    $modalPayload = [
                        'kode' => $rev->proposal->kode_usulan,
                        'judul' => $rev->proposal->judul,
                        'jenis' => $rev->proposal->jenis,
                        'tahap' => $rev->stageLabel(),
                        'ketua' => $rev->proposal->ketua?->name ?? '-',
                        'prodi' => $rev->proposal->prodi?->kode_prodi ?? '-',
                        'assignedAt' => $rev->created_at?->translatedFormat('d M Y') ?? '-',
                        'deadline' => $rev->batas_waktu_review ? $rev->batas_waktu_review->translatedFormat('d M Y') : '7 Hari sejak disetujui',
                        'agreeUrl' => route('reviewer.reviews.agree', $rev),
                        'rejectUrl' => route('reviewer.reviews.reject', $rev),
                    ];
                @endphp
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-[#0B2A59]">{{ $rev->proposal->kode_usulan }}</span>
                        <span class="px-2 py-1 rounded bg-blue-100 text-[#0B2A59] font-bold">{{ $rev->stageLabel() }}</span>
                    </div>
                    <div class="font-bold text-slate-900 text-sm leading-5">{{ $rev->proposal->judul }}</div>
                    <div class="text-slate-600">
                        {{ $rev->proposal->ketua?->name ?? '-' }} ({{ $rev->proposal->prodi?->kode_prodi ?? '-' }}) &bull;
                        <span class="capitalize">{{ $rev->proposal->jenis }}</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-500">
                        <span>Tenggat: <strong class="text-slate-800">{{ $rev->batas_waktu_review ? $rev->batas_waktu_review->format('d/m/Y') : '-' }}</strong></span>
                        @if($rev->isRejected())
                            <span class="px-2 py-1 rounded bg-rose-100 text-rose-800 font-bold">Ditolak</span>
                        @elseif($rev->status_review === 'selesai')
                            <span class="px-2 py-1 rounded bg-emerald-100 text-emerald-800 font-bold">Selesai ({{ number_format((float) $rev->total_skor, 2) }})</span>
                        @elseif($rev->disetujui_review_at)
                            <span class="px-2 py-1 rounded bg-blue-100 text-blue-900 font-bold">Sedang Dinilai</span>
                        @else
                            <span class="px-2 py-1 rounded bg-amber-100 text-amber-900 font-bold">Menunggu Konfirmasi</span>
                        @endif
                    </div>

                    @if($rev->canBeRejected())
                        <button type="button"
                                @click='openConfirmModal(@json($modalPayload))'
                                class="w-full min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-bold transition-colors">
                            Konfirmasi Penugasan
                        </button>
                    @else
                        <a href="{{ $assessRoute }}"
                           class="w-full inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl {{ $rev->isRejected() || $rev->status_review === 'selesai' ? 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100' : 'bg-[#0B2A59] hover:bg-blue-900 text-white' }} font-bold transition-colors">
                            {{ $rev->isRejected() ? 'Lihat Riwayat' : ($rev->status_review === 'selesai' ? 'Lihat Hasil Penilaian' : $assessLabel) }}
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Tampilan Tabel Tablet & Desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4">Kode &amp; Tahap</th>
                        <th class="py-3 px-4">Judul Kegiatan &amp; Bidang</th>
                        <th class="py-3 px-4">Ketua &amp; Prodi</th>
                        <th class="py-3 px-4">Tanggal &amp; Tenggat</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($reviews as $rev)
                        @php
                            $stageKey = $rev->tahap_review ?: \App\Models\ProposalReview::STAGE_PROPOSAL;
                            $assessRoute = match ($stageKey) {
                                \App\Models\ProposalReview::STAGE_MONEV => route('reviewer.reviews.monev.show', $rev),
                                \App\Models\ProposalReview::STAGE_FINAL_REPORT => route('reviewer.reviews.final-report.show', $rev),
                                default => route('reviewer.reviews.show', $rev),
                            };
                            $assessLabel = match ($stageKey) {
                                \App\Models\ProposalReview::STAGE_MONEV => 'Nilai Monev',
                                \App\Models\ProposalReview::STAGE_FINAL_REPORT => 'Nilai Laporan',
                                default => 'Nilai Proposal',
                            };
                            $modalPayload = [
                                'kode' => $rev->proposal->kode_usulan,
                                'judul' => $rev->proposal->judul,
                                'jenis' => $rev->proposal->jenis,
                                'tahap' => $rev->stageLabel(),
                                'ketua' => $rev->proposal->ketua?->name ?? '-',
                                'prodi' => $rev->proposal->prodi?->kode_prodi ?? '-',
                                'assignedAt' => $rev->created_at?->translatedFormat('d M Y') ?? '-',
                                'deadline' => $rev->batas_waktu_review ? $rev->batas_waktu_review->translatedFormat('d M Y') : '7 Hari sejak disetujui',
                                'agreeUrl' => route('reviewer.reviews.agree', $rev),
                                'rejectUrl' => route('reviewer.reviews.reject', $rev),
                            ];
                            $isOverdue = ! $rev->isRejected()
                                && $rev->status_review !== 'selesai'
                                && $rev->batas_waktu_review
                                && $rev->batas_waktu_review->isPast();
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors align-top">
                            <td class="py-4 px-4 whitespace-nowrap space-y-1">
                                <div class="font-bold text-[#0B2A59]">{{ $rev->proposal->kode_usulan }}</div>
                                <span class="inline-block px-2 py-1 rounded bg-blue-50 text-[#0B2A59] border border-blue-200 font-bold">
                                    {{ $rev->stageLabel() }}
                                </span>
                            </td>
                            <td class="py-4 px-4 max-w-sm space-y-1">
                                <div class="font-semibold text-slate-900 leading-5">{{ $rev->proposal->judul }}</div>
                                <div class="text-slate-500 capitalize">
                                    {{ $rev->proposal->jenis }} &bull; {{ $rev->proposal->skema }}
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap space-y-1">
                                <div class="font-semibold text-slate-800">{{ $rev->proposal->ketua?->name ?? '-' }}</div>
                                <span class="inline-block px-2 py-1 rounded bg-slate-100 text-slate-700 font-semibold">
                                    {{ $rev->proposal->prodi?->kode_prodi ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap space-y-1">
                                <div class="text-slate-500">Tugas: {{ $rev->created_at?->format('d/m/Y') ?? '-' }}</div>
                                <div class="font-semibold {{ $isOverdue ? 'text-rose-700' : 'text-slate-800' }}">
                                    Tenggat: {{ $rev->batas_waktu_review ? $rev->batas_waktu_review->format('d/m/Y') : '-' }}
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($rev->isRejected())
                                    <div class="space-y-1 max-w-[200px] whitespace-normal">
                                        <span class="inline-block px-2 py-1 rounded bg-rose-50 text-rose-800 border border-rose-200 font-bold">
                                            Penugasan Ditolak
                                        </span>
                                        @if($rev->alasan_penolakan)
                                            <div class="text-slate-500">{{ $rev->alasan_penolakan }}</div>
                                        @endif
                                    </div>
                                @elseif($rev->status_review === 'selesai')
                                    <div class="space-y-1">
                                        <span class="inline-block px-2 py-1 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold">
                                            Selesai ({{ number_format((float) $rev->total_skor, 2) }})
                                        </span>
                                        @if($rev->rekomendasi)
                                            <div class="text-slate-500 capitalize">{{ $rev->rekomendasi }}</div>
                                        @endif
                                    </div>
                                @elseif($rev->disetujui_review_at)
                                    <span class="inline-block px-2 py-1 rounded bg-blue-50 text-blue-800 border border-blue-200 font-bold">
                                        Sedang Dinilai
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-1 rounded bg-amber-50 text-amber-900 border border-amber-200 font-bold">
                                        Menunggu Konfirmasi
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                @if($rev->canBeRejected())
                                    <button type="button"
                                            @click='openConfirmModal(@json($modalPayload))'
                                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold transition-colors">
                                        Konfirmasi Penugasan
                                    </button>
                                @else
                                    <a href="{{ $assessRoute }}"
                                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl {{ $rev->isRejected() || $rev->status_review === 'selesai' ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-[#0B2A59] hover:bg-blue-900 text-white' }} font-semibold transition-colors">
                                        {{ $rev->isRejected() ? 'Lihat Riwayat' : ($rev->status_review === 'selesai' ? 'Lihat Hasil' : $assessLabel) }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
