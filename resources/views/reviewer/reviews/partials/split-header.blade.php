@php
    $proposal = $review->proposal;
    $stageTitle = $stageTitle ?? 'Evaluasi Penilaian';
    $stageSubtitle = $stageSubtitle ?? '';
    $isPenelitian = ($proposal->jenis === 'penelitian');
    $prodiCode = $proposal->prodi ? trim(($proposal->prodi->jenjang ? $proposal->prodi->jenjang . ' ' : '') . $proposal->prodi->kode_prodi) : '-';
@endphp

<div class="space-y-4">
    <!-- Navigasi Kembali & Penanda Konteks -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('reviewer.assignments.index') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:text-[#0B2A59] hover:border-slate-300 transition-colors min-h-[44px] leading-4">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Daftar Penugasan</span>
            </a>
            @if(($showProposalBackLink ?? false))
                <a href="{{ route('reviewer.reviews.show', $review) }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 hover:text-[#0B2A59] hover:bg-white transition-colors min-h-[44px] leading-4">
                    <span>Lihat Halaman Usulan</span>
                </a>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="px-3 py-2 rounded-xl text-xs font-semibold border leading-4 {{ $isPenelitian ? 'bg-blue-50 text-[#0B2A59] border-blue-200' : 'bg-amber-50 text-amber-900 border-amber-200' }}">
                {{ $isPenelitian ? 'Penelitian' : 'Pengabdian kepada Masyarakat' }}
            </span>
            <span class="px-3 py-2 rounded-xl text-xs font-bold bg-[#0B2A59] text-white leading-4">
                {{ $proposal->kode_usulan }}
            </span>
        </div>
    </div>

    <!-- Kartu Judul & Identitas Singkat Penugasan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">{{ $stageTitle }}</h1>
                @if($stageSubtitle)
                    <p class="text-xs text-slate-600 leading-5">{{ $stageSubtitle }}</p>
                @endif
                <p class="text-sm font-semibold text-slate-900 leading-5 pt-1">{{ $proposal->judul }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                @if($review->isRejected())
                    <span class="px-3 py-2 rounded-xl text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200 leading-4">
                        Status: Penugasan Ditolak
                    </span>
                @elseif($review->status_review === 'selesai')
                    <span class="px-3 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 leading-4">
                        Status: Penilaian Selesai
                    </span>
                @elseif($review->disetujui_review_at)
                    <span class="px-3 py-2 rounded-xl text-xs font-bold bg-blue-50 text-[#0B2A59] border border-blue-200 leading-4">
                        Status: Sedang Dinilai
                    </span>
                @else
                    <span class="px-3 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200 leading-4">
                        Status: Menunggu Konfirmasi
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-4 border-t border-slate-100 text-xs leading-4">
            <div>
                <span class="text-slate-500 block">Ketua Pelaksana</span>
                <strong class="text-slate-900 font-semibold block mt-1">{{ $proposal->ketua->name ?? '-' }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Program Studi</span>
                <strong class="text-slate-900 font-semibold block mt-1">{{ $prodiCode }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Tahun &amp; Skema</span>
                <strong class="text-slate-900 font-semibold block mt-1">{{ $proposal->tahun_anggaran }} &middot; {{ $proposal->skema }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Tanggal Penugasan Admin</span>
                <strong class="text-slate-900 font-semibold block mt-1">
                    {{ $review->created_at ? $review->created_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                </strong>
            </div>
            <div>
                <span class="text-slate-500 block">Tanggal Respon Penilai</span>
                <strong class="font-semibold block mt-1 {{ $review->isRejected() ? 'text-rose-700' : ($review->disetujui_review_at ? 'text-emerald-700' : 'text-amber-700') }}">
                    @if($review->isRejected())
                        Ditolak ({{ $review->ditolak_review_at ? $review->ditolak_review_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }})
                    @elseif($review->disetujui_review_at)
                        Disetujui ({{ $review->disetujui_review_at->translatedFormat('d M Y, H:i') . ' WIB' }})
                    @else
                        Menunggu Respon
                    @endif
                </strong>
            </div>
            <div>
                <span class="text-slate-500 block">Batas Waktu Penilaian</span>
                <strong class="text-rose-700 font-semibold block mt-1">
                    {{ $review->batas_waktu_review ? \Carbon\Carbon::parse($review->batas_waktu_review)->translatedFormat('d M Y') : '-' }}
                </strong>
            </div>
        </div>
    </div>

    <!-- Notifikasi Sukses / Kesalahan -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs leading-5 flex items-start gap-3">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs leading-5 flex items-start gap-3">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Kartu Konfirmasi Kesediaan Jika Penugasan Belum Disetujui -->
    @if(!$review->isRejected() && !$review->isAccepted())
        <div x-data="{ showRejectForm: {{ $errors->has('alasan_penolakan') ? 'true' : 'false' }}, agreeChecked: false }" class="bg-amber-50 border border-amber-200 rounded-2xl p-5 space-y-4">
            <div class="space-y-1">
                <h2 class="text-sm font-bold text-amber-950 leading-5">Konfirmasi Kesediaan Menilai (Tahap Permintaan)</h2>
                <p class="text-xs text-amber-900 leading-5">
                    Periksa judul, tim pelaksana, dan pratinjau berkas pada panel kiri untuk memastikan tidak ada konflik kepentingan sebelum menyetujui penugasan ini.
                </p>
            </div>

            <form method="POST" action="{{ route('reviewer.reviews.agree', $review) }}" class="space-y-4">
                @csrf
                <label class="flex items-start gap-3 p-3 rounded-xl bg-white border border-amber-200 cursor-pointer min-h-[44px]">
                    <input type="checkbox"
                           name="persetujuan_komitmen"
                           value="1"
                           x-model="agreeChecked"
                           required
                           class="mt-1 w-4 h-4 rounded border-slate-300 text-[#0B2A59] focus:ring-[#0B2A59]">
                    <span class="text-xs text-slate-800 leading-5">
                        Saya menyatakan tidak memiliki konflik kepentingan dengan tim pengusul dan bersedia menelaah berkas ini secara objektif sebelum batas waktu penilaian.
                    </span>
                </label>

                @error('persetujuan_komitmen')
                    <p class="text-xs text-rose-700 font-medium leading-4">{{ $message }}</p>
                @enderror

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit"
                            :disabled="!agreeChecked"
                            :class="agreeChecked ? 'bg-[#0B2A59] hover:bg-blue-900 text-white cursor-pointer' : 'bg-slate-200 text-slate-500 cursor-not-allowed'"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs font-semibold transition-colors min-h-[44px] leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Setujui Penugasan</span>
                    </button>
                    @if($review->canBeRejected())
                        <button type="button" @click="showRejectForm = !showRejectForm" class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-rose-300 text-rose-700 hover:bg-rose-50 rounded-xl text-xs font-semibold transition-colors min-h-[44px] leading-4 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>Tolak Penugasan</span>
                        </button>
                    @endif
                </div>
            </form>

            @if($review->canBeRejected())
                <div x-show="showRejectForm" x-cloak class="p-4 bg-white border border-rose-200 rounded-xl space-y-3">
                    <form method="POST" action="{{ route('reviewer.reviews.reject', $review) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="alasan_penolakan_header" class="block text-xs font-bold text-slate-800 mb-1 leading-4">
                                Alasan Penolakan Penugasan <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="alasan_penolakan_header" name="alasan_penolakan" rows="3" required minlength="10"
                                placeholder="Contoh: Memiliki konflik kepentingan atau keterbatasan jadwal pada periode penilaian..."
                                class="w-full p-3 border border-slate-300 rounded-xl text-xs leading-5 focus:ring-rose-500 focus:border-rose-500">{{ old('alasan_penolakan') }}</textarea>
                            @error('alasan_penolakan')
                                <p class="text-xs text-rose-600 mt-1 leading-4">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-end gap-2">
                            <button type="button" @click="showRejectForm = false" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-xl text-xs font-semibold min-h-[44px]">
                                Batal
                            </button>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2 bg-rose-700 hover:bg-rose-800 text-white rounded-xl text-xs font-bold transition-colors min-h-[44px]">
                                <span>Kirim Penolakan Penugasan</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    @endif

    <!-- Status Penolakan -->
    @if($review->isRejected())
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 space-y-3">
            <h2 class="text-sm font-bold text-rose-950 leading-5">Penugasan Penilaian Telah Ditolak</h2>
            <p class="text-xs text-rose-800 leading-5">
                Ditolak pada {{ $review->ditolak_review_at ? $review->ditolak_review_at->translatedFormat('d F Y, H:i') : '-' }} WIB. Usulan dikembalikan ke antrean Admin P3M untuk penunjukan penilai pengganti.
            </p>
            @if($review->alasan_penolakan)
                <div class="p-4 rounded-xl bg-white border border-rose-200 text-xs text-slate-700 leading-5">
                    <span class="block font-bold text-rose-900 mb-1">Alasan Penolakan:</span>
                    <p>{{ $review->alasan_penolakan }}</p>
                </div>
            @endif
        </div>
    @endif

    <!-- Navigasi Cepat Tahap Lain Jika Tersedia -->
    @if(($showStageSwitcher ?? false) && !$review->isRejected() && ($proposal->monev || $proposal->finalReport))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if($proposal->monev)
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-center justify-between gap-3">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-[#0B2A59] block leading-4">Tahap Monev Tersedia</span>
                        <p class="text-xs text-slate-600 leading-4">Status: {{ \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($proposal->monev->status_monev) }}</p>
                    </div>
                    <a href="{{ route('reviewer.reviews.monev.show', $review) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4 whitespace-nowrap">
                        Evaluasi Monev
                    </a>
                </div>
            @endif
            @if($proposal->finalReport)
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex items-center justify-between gap-3">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-emerald-900 block leading-4">Laporan Akhir Tersedia</span>
                        <p class="text-xs text-slate-600 leading-4">Status: {{ \App\Models\ProposalFinalReport::statusLabel($proposal->finalReport->status_laporan) }}</p>
                    </div>
                    <a href="{{ route('reviewer.reviews.final-report.show', $review) }}" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-xs font-semibold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors leading-4 whitespace-nowrap">
                        Evaluasi Laporan Akhir
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
