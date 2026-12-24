<div x-show="activeTab === 'proposal'"
     x-cloak
     id="panel-proposal"
     role="tabpanel"
     aria-labelledby="tab-proposal"
     class="space-y-6">

    <!-- Alur Pelacak Status Proposal (4 Tahap Baku) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Tahapan Alur Seleksi Proposal</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Pantau status perjalanan proposal dari pengajuan hingga penetapan pendanaan.</p>
            </div>
            <div>
                @php
                    $statusLabels = [
                        'draft' => 'Draf Usulan',
                        'diajukan' => 'Diajukan ke P3M',
                        'verifikasi_administrasi' => 'Lolos Berkas Administrasi',
                        'sedang_direview' => 'Sedang Dinilai Penilai',
                        'revisi' => 'Perbaikan / Revisi Diperlukan',
                        'diterima' => 'Usulan Diterima & Didanai',
                        'pelaksanaan' => 'Dalam Pelaksanaan Kegiatan',
                        'laporan_akhir' => 'Laporan Akhir Diserahkan',
                        'archive' => 'Kegiatan Selesai & Diarsipkan',
                        'ditolak' => 'Belum Lolos Pendanaan',
                    ];
                    $proposalStatusBadgeClass = match ($proposal->status) {
                        'diterima', 'pelaksanaan', 'laporan_akhir', 'archive' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'revisi' => 'bg-amber-50 text-amber-900 border-amber-300',
                        'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                        default => 'bg-blue-50 text-[#0B2A59] border-blue-200',
                    };
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold leading-4 border {{ $proposalStatusBadgeClass }}">
                    Status: {{ $statusLabels[$proposal->status] ?? ucfirst($proposal->status) }}
                </span>
            </div>
        </div>

        @php
            $proposalSteps = [
                1 => ['label' => '1. Terkirim', 'desc' => $proposal->status === 'draft' ? 'Masih tersimpan sebagai draf' : 'Usulan masuk ke P3M'],
                2 => ['label' => '2. Proses Penilaian', 'desc' => 'Penelaahan oleh penilai PKTJ'],
                3 => ['label' => '3. Revisi', 'desc' => 'Perbaikan usulan (bila diminta)'],
                4 => [
                    'label' => '4. Keputusan',
                    'desc' => $proposal->status === 'ditolak'
                        ? 'Tidak lolos seleksi pendanaan'
                        : 'Penetapan Diterima / Ditolak',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($proposalSteps as $sNum => $sInfo)
                @php
                    $isRejectedStep = ($sNum === 4 && $proposal->status === 'ditolak');
                    $isPassed = ($sNum < $proposalStage) || ($sNum === 4 && $proposalStage === 4 && ! $isRejectedStep);
                    $isCurrent = ($sNum === $proposalStage);
                @endphp
                <div class="p-4 rounded-xl border flex items-start gap-3 transition-colors {{ $isRejectedStep ? 'border-rose-300 bg-rose-50/60' : ($isCurrent ? 'border-[#0B2A59] bg-blue-50/40 ring-1 ring-[#0B2A59]' : ($isPassed ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50')) }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $isRejectedStep ? 'bg-rose-600 text-white' : ($isCurrent ? 'bg-[#0B2A59] text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700')) }}">
                        @if($isPassed && ! $isCurrent)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $sNum }}
                        @endif
                    </div>
                    <div>
                        <div class="text-xs font-bold leading-4 {{ $isRejectedStep ? 'text-rose-900' : ($isCurrent ? 'text-[#0B2A59]' : ($isPassed ? 'text-emerald-900' : 'text-slate-700')) }}">{{ $sInfo['label'] }}</div>
                        <div class="text-xs text-slate-500 leading-4 mt-1">{{ $sInfo['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Panel Revisi Proposal Inline (Tenggat + Unduh Catatan Penilai + Unggah Revisi) -->
        @if($proposal->status === 'revisi')
            @php
                $pDeadline = $proposalRevisionMeta['deadline'];
                $pSisaHari = $proposalRevisionMeta['sisaHari'];
                $pIsExpired = $proposalRevisionMeta['isExpired'];
                $pNoteFiles = $proposalRevisionMeta['noteFiles'];
                $pLatestReview = $proposalRevisionMeta['latestReview'];
            @endphp
            <div class="p-5 sm:p-6 rounded-2xl border space-y-4 {{ $pIsExpired ? 'bg-rose-50 border-rose-200' : 'bg-amber-50 border-amber-200' }}">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-amber-200/80 pb-4">
                    <div class="space-y-1">
                        <div class="text-xs font-bold uppercase tracking-wider {{ $pIsExpired ? 'text-rose-900' : 'text-amber-900' }} leading-4">
                            Permintaan Perbaikan Proposal &amp; Batas Waktu Revisi
                        </div>
                        <div class="text-sm font-bold text-slate-900 leading-5">
                            Batas Akhir: {{ $pDeadline->translatedFormat('l, d F Y') }} Pukul 23:59 WIB
                        </div>
                    </div>
                    <div class="px-4 py-2 rounded-xl bg-white border {{ $pIsExpired ? 'border-rose-300 text-rose-700' : 'border-amber-300 text-amber-900' }} text-center flex-shrink-0">
                        <div class="text-xs text-slate-500 leading-4">Hitung Mundur</div>
                        <div class="text-base font-bold leading-6">
                            @if($pIsExpired)
                                Kedaluwarsa
                            @elseif($pSisaHari <= 0)
                                Hari Ini
                            @else
                                {{ $pSisaHari }} Hari
                            @endif
                        </div>
                    </div>
                </div>

                @if($pLatestReview?->catatan_reviewer || $proposal->catatan_admin)
                    <div class="p-4 rounded-xl bg-white border border-amber-200 text-xs text-slate-800 leading-5 space-y-1">
                        <div class="font-bold text-slate-900">Catatan Evaluasi Penilai / Pengelola P3M:</div>
                        <p class="whitespace-pre-line">{{ $pLatestReview?->catatan_reviewer ?? $proposal->catatan_admin }}</p>
                    </div>
                @endif

                @if(!empty($pNoteFiles))
                    <div class="flex flex-wrap items-center gap-3">
                        @foreach($pNoteFiles as $notePath)
                            <a href="{{ asset('storage/' . $notePath) }}" target="_blank"
                               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold text-rose-900 bg-white border border-rose-300 hover:bg-rose-50 transition-colors leading-4">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Unduh Berkas Catatan Revisi Penilai</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('dosen.proposals.upload-revision', $proposal) }}" enctype="multipart/form-data" class="space-y-4 pt-2 border-t border-amber-200/80">
                    @csrf
                    <input type="hidden" name="redirect_to" value="workspace">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="workspace_file_revisi" class="block text-xs font-bold text-slate-900 leading-4">
                                Unggah Naskah Revisi Proposal (PDF, Maks. 10 MB) <span class="text-rose-600">*</span>
                            </label>
                            <input type="file"
                                   id="workspace_file_revisi"
                                   name="file_revisi"
                                   accept=".pdf"
                                   required
                                   class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">
                            @error('file_revisi')
                                <p class="text-xs text-rose-700 font-medium leading-4">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="workspace_catatan_pengusul" class="block text-xs font-bold text-slate-900 leading-4">
                                Tanggapan Perbaikan Pengusul (Opsional)
                            </label>
                            <input type="text"
                                   id="workspace_catatan_pengusul"
                                   name="catatan_pengusul"
                                   maxlength="1000"
                                   value="{{ old('catatan_pengusul') }}"
                                   placeholder="Ringkasan perbaikan yang telah dilakukan..."
                                   class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-bold text-white bg-amber-700 hover:bg-amber-800 transition-colors leading-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Unggah Berkas Revisi (PDF)</span>
                        </button>
                        <a href="{{ route('dosen.proposals.edit', $proposal) }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold text-[#0B2A59] bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                            Edit Data Usulan / Anggaran
                        </a>
                    </div>
                </form>
            </div>
        @endif

        <!-- Alert Status Diterima -->
        @if($proposal->status === 'diterima')
            <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-2">
                <div class="font-bold flex items-center gap-2 text-sm leading-5">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Selamat! Usulan Proposal Anda Dinyatakan Diterima &amp; Didanai</span>
                </div>
                <p class="leading-5">
                    Usulan ini telah lolos evaluasi substansi dan ditetapkan untuk mendapatkan pendanaan {{ $proposal->sumber_dana ?? 'DIPA PKTJ' }} Tahun Anggaran {{ $proposal->tahun_anggaran }}. Anda kini dapat melanjutkan ke tab 2. Monev dan tab 3. Laporan Kegiatan.
                </p>
            </div>
        @endif
    </div>

    <!-- Hasil Penilaian & Catatan Penilai (Tahap Proposal Aktif) -->
    @if($proposalReviews->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Hasil Penilaian &amp; Catatan Penilai Proposal</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Ulasan evaluasi proposal oleh penilai yang ditugaskan oleh Admin P3M PKTJ.</p>
            </div>

            <div class="space-y-4">
                @foreach($proposalReviews as $rev)
                    <div class="p-5 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-slate-800">Penilai: {{ $rev->reviewer?->name ?? 'Penilai PKTJ' }}</span>
                                <span class="text-xs text-slate-500">({{ $rev->reviewer?->prodi?->kode_prodi ?? 'PKTJ' }})</span>
                            </div>
                            <span class="inline-block px-3 py-1 rounded text-xs font-bold uppercase tracking-wider {{ $rev->status_review === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $rev->status_review === 'selesai' ? 'Selesai' : ucwords(str_replace('_', ' ', $rev->status_review)) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-2 border-t border-slate-200">
                            <div>
                                <span class="text-slate-500">Skor Akhir Evaluasi:</span>
                                <strong class="text-slate-900 ml-1 text-sm font-bold">{{ $rev->total_skor ? number_format((float) $rev->total_skor, 1) : 'Belum Dinilai' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-500">Rekomendasi Penilai:</span>
                                <strong class="text-[#0B2A59] ml-1 font-semibold capitalize">{{ $rev->rekomendasi ?? 'Dalam proses telaah' }}</strong>
                            </div>
                        </div>

                        @if($rev->catatan_reviewer)
                            <div class="text-xs text-slate-700 leading-5 pt-2 border-t border-slate-200">
                                <strong class="block text-slate-800 mb-1">Catatan &amp; Masukan Penilai:</strong>
                                <p class="bg-white p-3 rounded-lg border border-slate-200 whitespace-pre-line">{{ $rev->catatan_reviewer }}</p>
                            </div>
                        @endif

                        @if($rev->file_catatan_revisi)
                            <div class="pt-2">
                                <a href="{{ asset('storage/' . $rev->file_catatan_revisi) }}" target="_blank"
                                   class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-rose-900 bg-rose-50 border border-rose-200 hover:bg-rose-100 transition-colors leading-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Unduh Berkas Catatan Revisi Penilai</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Identitas & Deskripsi Usulan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Identitas &amp; Deskripsi Usulan</h2>
        </div>

        <div class="space-y-4">
            <div>
                <span class="text-xs font-semibold text-slate-500 leading-4">Judul Kegiatan:</span>
                <h3 class="text-lg font-bold text-slate-900 mt-1 leading-6">{{ $proposal->judul }}</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs pt-2 border-t border-slate-100">
                <div>
                    <span class="text-slate-500 block leading-4">Skema Pendanaan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->skema }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Program Studi Homebase:</span>
                    <strong class="text-[#0B2A59] leading-5">{{ $proposal->prodi->kode_prodi }} - {{ $proposal->prodi->nama_prodi }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Tahun Anggaran &amp; Durasi:</span>
                    <strong class="text-slate-800 leading-5">T.A. {{ $proposal->tahun_anggaran }} ({{ $proposal->lama_kegiatan_tahun ?? 1 }} Tahun)</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Sumber Pendanaan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->sumber_dana }}</strong>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs pt-3 border-t border-slate-100 bg-slate-50 p-4 rounded-xl">
                <div>
                    <span class="text-slate-500 block leading-4">Bidang Fokus Prioritas:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->bidang_fokus ?? 'Keselamatan & Rekayasa Transportasi' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Topik Spesifik Kegiatan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->topik_kegiatan ?? '-' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Lokasi / Lokus Pelaksanaan:</span>
                    <strong class="text-slate-800 leading-5">{{ $proposal->lokasi_kegiatan ?? 'PKTJ Tegal' }}</strong>
                </div>
                @if($proposal->kata_kunci)
                    <div class="sm:col-span-2 lg:col-span-3 pt-2 border-t border-slate-200">
                        <span class="text-slate-500 block leading-4 mb-1">Kata Kunci:</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $proposal->kata_kunci) as $kw)
                                <span class="px-2 py-1 rounded bg-white border border-slate-200 text-slate-700 font-medium text-xs leading-4">{{ trim($kw) }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @php
                $resolvedBank = $proposal->resolvedBankInfo();
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-3 border-t border-slate-100">
                <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Rekening Penerima Dana Hibah</span>
                    <div class="text-slate-800 font-semibold leading-5">
                        {{ $resolvedBank['nama'] ?? 'Bank Penerima' }}: <span class="font-mono">{{ $resolvedBank['rekening'] ?? '-' }}</span>
                    </div>
                    <div class="text-slate-500 text-xs">a.n. {{ $resolvedBank['pemilik'] }}</div>
                </div>

                @if($proposal->nama_mitra || $proposal->file_mitra || $proposal->dana_mitra || $proposal->dana_tambahan)
                    <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-1">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Kemitraan &amp; Pendanaan Pendamping</span>
                        <div class="text-slate-800 font-semibold leading-5">{{ $proposal->nama_mitra ?? '-' }}</div>
                        <div class="text-slate-500 text-xs">{{ $proposal->kontribusi_mitra ?? 'Mitra Kerjasama / Sasaran' }}</div>
                        @if($proposal->dana_mitra)
                            <div class="text-xs text-slate-600">Dana Mitra (Luar): <strong class="text-slate-900">Rp {{ number_format($proposal->dana_mitra, 0, ',', '.') }}</strong></div>
                        @endif
                        @if($proposal->dana_tambahan)
                            <div class="text-xs text-slate-600">Dana Tambahan: <strong class="text-slate-900">Rp {{ number_format($proposal->dana_tambahan, 0, ',', '.') }}</strong></div>
                        @endif
                        @if($proposal->file_mitra)
                            <div class="pt-1">
                                <a href="{{ asset('storage/' . $proposal->file_mitra) }}" target="_blank" class="text-xs font-semibold text-[#0B2A59] hover:underline inline-flex items-center gap-1">
                                    <span>Unduh Surat Kemitraan (PDF)</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            @if($proposal->abstrak)
                <div class="pt-4 border-t border-slate-100 space-y-2">
                    <span class="text-xs font-bold text-slate-700 leading-4">Abstrak / Ringkasan Kegiatan:</span>
                    <p class="text-xs text-slate-600 leading-6 whitespace-pre-line bg-slate-50 p-4 rounded-xl border border-slate-200">{{ $proposal->abstrak }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Sub Menu 2: Susunan Tim Pengusul -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Sub Menu 2: Susunan Tim Pengusul (Anggota)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Rincian anggota dosen internal PKTJ, dosen eksternal, dan taruna/mahasiswa PKTJ.</p>
            </div>
            <span class="text-xs text-slate-500 font-medium leading-4">Total: {{ $proposal->members->count() + 1 }} Orang</span>
        </div>

        @php
            $internalMembers = $proposal->members->where('kategori_anggota', 'internal');
            $externalMembers = $proposal->members->where('kategori_anggota', 'eksternal');
            $tarunaMembers = $proposal->members->where('kategori_anggota', 'taruna');
        @endphp

        <div class="space-y-3">
            <h3 class="text-sm font-bold text-slate-800 leading-5">1) Anggota Dosen Internal PKTJ</h3>
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                            <th class="py-3 px-3 w-12 text-center">No</th>
                            <th class="py-3 px-3 min-w-[120px]">NIDN</th>
                            <th class="py-3 px-3 min-w-[120px]">NIP/NIK</th>
                            <th class="py-3 px-3 min-w-[200px]">Nama Dosen</th>
                            <th class="py-3 px-3 min-w-[140px]">Jabatan Fungsional</th>
                            <th class="py-3 px-3 min-w-[120px]">Prodi Homebase</th>
                            <th class="py-3 px-3 min-w-[120px]">Peran</th>
                            <th class="py-3 px-3 min-w-[128px]">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr class="bg-blue-50/40">
                            <td class="py-3 px-3 font-bold text-center text-[#0B2A59]">1</td>
                            <td class="py-3 px-3 font-medium text-slate-900">{{ $proposal->ketua?->nidn_nip ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-700">{{ $proposal->ketua?->nidn_nip ?? '-' }}</td>
                            <td class="py-3 px-3">
                                <div class="font-bold text-slate-900 leading-4">{{ $proposal->ketua?->name }}</div>
                                <span class="text-xs text-slate-500">Pengusul Utama</span>
                            </td>
                            <td class="py-3 px-3 text-slate-700">{{ $proposal->ketua?->keahlian ? 'Dosen Tetap' : 'Tenaga Pendidik' }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-1 rounded font-bold text-xs bg-slate-100 text-slate-800">
                                    {{ $proposal->prodi?->kode_prodi ?? $proposal->ketua?->prodi?->kode_prodi ?? 'PKTJ' }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-1 rounded font-bold text-xs bg-blue-100 text-[#0B2A59]">Ketua Pengusul</span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-1 rounded font-medium text-xs bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Dosen Internal PKTJ
                                </span>
                            </td>
                        </tr>

                        @foreach($internalMembers as $m)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-3 text-center font-semibold text-slate-600">{{ $loop->iteration + 1 }}</td>
                                <td class="py-3 px-3 font-medium text-slate-900">{{ $m->nidn_nim ?? '-' }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ $m->nip_nik ?? $m->nidn_nim ?? '-' }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $m->nama }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ $m->jabatan_fungsional ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-1 rounded font-bold text-xs bg-slate-100 text-slate-800">
                                        {{ $m->prodi ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-1 rounded font-semibold text-xs bg-slate-100 text-slate-800">Anggota</span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-1 rounded font-medium text-xs bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ $m->status_anggota ?? 'Dosen Internal PKTJ' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-3 pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-800 leading-5">2) Anggota Dosen Eksternal</h3>
            @if($externalMembers->count() > 0)
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                                <th class="py-3 px-3 w-12 text-center">No</th>
                                <th class="py-3 px-3 min-w-[128px]">NIP/NIK</th>
                                <th class="py-3 px-3 min-w-[200px]">Nama Dosen Luar</th>
                                <th class="py-3 px-3 min-w-[180px]">Asal Instansi/Institusi</th>
                                <th class="py-3 px-3 min-w-[160px]">Fakultas/Prodi</th>
                                <th class="py-3 px-3 min-w-[100px]">Negara</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($externalMembers as $m)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-3 text-center font-semibold text-slate-600">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-900">{{ $m->nip_nik ?? $m->nidn_nim ?? '-' }}</td>
                                    <td class="py-3 px-3 font-semibold text-slate-900">{{ $m->nama }}</td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->asal_instansi ?? '-' }}</td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->fakultas_prodi ?? '-' }}</td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->negara ?? 'Indonesia' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                    Tidak ada anggota dosen eksternal yang didaftarkan pada usulan ini.
                </div>
            @endif
        </div>

        <div class="space-y-3 pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-800 leading-5">3) Anggota Taruna / Mahasiswa PKTJ</h3>
            @if($tarunaMembers->count() > 0)
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                                <th class="py-3 px-3 w-12 text-center">No</th>
                                <th class="py-3 px-3 min-w-[128px]">Notar</th>
                                <th class="py-3 px-3 min-w-[200px]">Nama Taruna / Mahasiswa</th>
                                <th class="py-3 px-3 min-w-[160px]">Prodi (D4 RSTJ / D4 TRO / D3 TO)</th>
                                <th class="py-3 px-3 min-w-[128px]">Angkatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($tarunaMembers as $m)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-3 text-center font-semibold text-slate-600">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-900">{{ $m->nidn_nim ?? '-' }}</td>
                                    <td class="py-3 px-3 font-semibold text-slate-900">{{ $m->nama }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-1 rounded font-bold text-xs bg-slate-100 text-slate-800">
                                            {{ $m->prodi ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-700">{{ $m->angkatan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                    Tidak ada anggota taruna/mahasiswa yang didaftarkan pada usulan ini.
                </div>
            @endif
        </div>
    </div>

    <!-- Sub Menu 3: Atribut Usulan (Berkas Proposal) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Sub Menu 3: Atribut Usulan (Berkas Proposal)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Berkas naskah proposal yang diunggah untuk ditinjau oleh penilai dan pengelola P3M.</p>
            </div>
            @if($proposal->file_proposal)
                <span class="px-3 py-1 rounded text-xs font-bold uppercase bg-emerald-100 text-emerald-900 border border-emerald-200">
                    Berkas Terunggah
                </span>
            @else
                <span class="px-3 py-1 rounded text-xs font-bold uppercase bg-amber-100 text-amber-900 border border-amber-200">
                    Belum Diunggah
                </span>
            @endif
        </div>

        <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                    PDF
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 leading-5">
                        {{ $proposal->nama_berkas_proposal ?? ($proposal->file_proposal ? basename($proposal->file_proposal) : 'Naskah Proposal Belum Diunggah') }}
                    </div>
                    <div class="text-xs text-slate-500 mt-1 leading-4">
                        @if($proposal->file_proposal)
                            Dokumen naskah proposal utama berformat .PDF tersimpan pada server P3M PKTJ.
                        @else
                            Pengusul belum mengunggah naskah proposal ke sistem.
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                @if($proposal->file_proposal)
                    <a href="{{ asset('storage/' . $proposal->file_proposal) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Naskah Proposal (PDF)</span>
                    </a>
                @endif
                @if($proposal->file_revisi)
                    <a href="{{ asset('storage/' . $proposal->file_revisi) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-amber-900 bg-amber-100 hover:bg-amber-200 transition-colors leading-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Berkas Revisi (PDF)</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Sub Menu 4: Luaran & Target Kegiatan -->
    @if(!empty($proposal->luaran_target))
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">Sub Menu 4: Luaran & Target yang Direncanakan</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">Daftar luaran wajib skema dan luaran tambahan yang ditargetkan dalam pelaksanaan kegiatan.</p>
                </div>
                <span class="text-xs text-slate-500 font-medium leading-4">Total: {{ count($proposal->luaran_target) }} Butir Luaran</span>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                            <th class="py-3 px-3 w-12 text-center">a. No</th>
                            <th class="py-3 px-3 min-w-[180px] w-60">b. Jenis Luaran</th>
                            <th class="py-3 px-3 min-w-[280px]">Deskripsi / Target Kualifikasi Spesifik</th>
                            <th class="py-3 px-3 min-w-[128px] w-36">Status Luaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($proposal->luaran_target as $lIdx => $lItem)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-3 text-center font-bold text-slate-600">{{ $lIdx + 1 }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $lItem['jenis'] ?? '-' }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ $lItem['keterangan'] ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    @if(($lItem['kategori_status'] ?? '') === 'wajib')
                                        <span class="px-2 py-1 rounded font-bold text-xs uppercase bg-blue-100 text-[#0B2A59] border border-blue-200 inline-block">
                                            Wajib Skema
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded font-semibold text-xs uppercase bg-slate-100 text-slate-700 inline-block">
                                            Tambahan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Sub Menu 5: Rencana Anggaran (RAB) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Sub Menu 5: Rencana Anggaran (RAB)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Rincian alokasi anggaran kegiatan berdasarkan jenis pembelanjaan dan urutan tahun kegiatan.</p>
            </div>
            <div class="text-sm font-extrabold text-[#0B2A59] leading-5">
                Total Usulan Biaya: Rp {{ number_format($proposal->total_anggaran, 0, ',', '.') }}
            </div>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4 w-40">Jenis Pembelanjaan</th>
                        <th class="py-3 px-3 w-24 text-center">Tahun Ke-</th>
                        <th class="py-3 px-4 min-w-[200px]">Nama Item & Penggunaan</th>
                        <th class="py-3 px-4 min-w-[160px]">Detail Item</th>
                        <th class="py-3 px-4 w-36 text-right">Biaya Satuan</th>
                        <th class="py-3 px-4 w-36 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($proposal->budgets as $budget)
                        @php
                            $badgeClass = match ($budget->kategori_belanja) {
                                'honorarium' => 'bg-amber-100 text-amber-900 border-amber-200',
                                'bahan_habis_pakai' => 'bg-emerald-100 text-emerald-900 border-emerald-200',
                                'perjalanan_lapangan' => 'bg-sky-100 text-sky-900 border-sky-200',
                                'sewa_alat' => 'bg-purple-100 text-purple-900 border-purple-200',
                                default => 'bg-slate-100 text-slate-800 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 align-top">
                                <span class="px-2 py-1 rounded-lg text-xs font-bold border inline-block {{ $badgeClass }}">
                                    {{ $budget->kategori_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center align-top">
                                <span class="px-2 py-1 rounded font-bold text-xs bg-slate-100 text-slate-800">
                                    Th. {{ $budget->tahun_ke ?? 1 }}
                                </span>
                            </td>
                            <td class="py-3 px-4 align-top">
                                <div class="font-bold text-slate-900 leading-4">{{ $budget->uraian }}</div>
                                @if(!empty($budget->penggunaan))
                                    <div class="text-xs text-slate-500 mt-1 leading-4 flex items-center gap-2">
                                        <span class="font-medium text-slate-600">Penggunaan:</span>
                                        <span>{{ $budget->penggunaan }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 align-top text-slate-700">
                                <div class="font-medium">{{ $budget->detail_item ?? $budget->satuan ?? '-' }}</div>
                                @if($budget->volume > 0)
                                    <div class="text-xs text-slate-500 mt-1">
                                        Volume: {{ rtrim(rtrim(number_format($budget->volume, 2), '0'), '.') }} {{ $budget->satuan ?? '' }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right align-top text-slate-700 font-medium whitespace-nowrap">
                                Rp {{ number_format($budget->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right align-top font-bold text-[#0B2A59] whitespace-nowrap">
                                Rp {{ number_format($budget->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-500">Belum ada rincian anggaran biaya yang diinputkan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 border-t-2 border-slate-300 font-bold text-slate-900">
                        <td colspan="5" class="py-3 px-4 text-right">TOTAL KESELURUHAN ANGGARAN USULAN (RAB):</td>
                        <td class="py-3 px-4 text-right text-sm text-[#0B2A59] whitespace-nowrap">
                            Rp {{ number_format($proposal->total_anggaran, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
            @foreach(\App\Models\ProposalBudget::CATEGORIES as $catKey => $catLabel)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                    <span class="text-xs font-bold text-slate-700 block leading-4">{{ $loop->iteration }}. {{ $catLabel }}</span>
                    <div class="text-sm font-bold text-[#0B2A59] mt-1">
                        Rp {{ number_format($proposal->budgets->where('kategori_belanja', $catKey)->sum('total_harga'), 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sub Menu 6: Jadwal Pelaksanaan Kegiatan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Sub Menu 6: Jadwal Pelaksanaan Kegiatan</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Matriks tahapan dan jadwal pelaksanaan usulan penelitian atau pengabdian masyarakat.</p>
            </div>
            <span class="text-xs text-slate-500 font-medium leading-4">Total: {{ !empty($proposal->jadwal_kegiatan) ? count($proposal->jadwal_kegiatan) : 0 }} Agenda</span>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4 min-w-[220px]">Nama Kegiatan</th>
                        <th class="py-3 px-4 w-32 text-center">Urutan Tahun</th>
                        <th class="py-3 px-4 w-36 text-center">Tanggal Mulai</th>
                        <th class="py-3 px-4 w-36 text-center">Tanggal Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @if(!empty($proposal->jadwal_kegiatan) && count($proposal->jadwal_kegiatan) > 0)
                        @foreach($proposal->jadwal_kegiatan as $jIdx => $jItem)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 text-center font-bold text-slate-600 leading-4">{{ $jIdx + 1 }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-900 leading-4">{{ $jItem['nama_kegiatan'] ?? '-' }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200 leading-4">
                                        Tahun ke-{{ $jItem['tahun'] ?? 1 }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center text-slate-600 leading-4">{{ !empty($jItem['tanggal_mulai']) ? date('d/m/Y', strtotime($jItem['tanggal_mulai'])) : '-' }}</td>
                                <td class="py-3 px-4 text-center text-slate-600 leading-4">{{ !empty($jItem['tanggal_selesai']) ? date('d/m/Y', strtotime($jItem['tanggal_selesai'])) : '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">
                                Belum ada agenda jadwal kegiatan yang tersimpan.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sub Menu 7: Kelengkapan Lain -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Sub Menu 7: Kelengkapan Lain (Mitra & Dokumen Pendukung)</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Informasi mitra kerjasama, bentuk kontribusi, dana mitra (dari luar), dana tambahan, dan surat kesediaan mitra.</p>
            </div>
            <div>
                @if($proposal->mitra_wajib)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        Skema Wajib Mitra
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-300">
                        Skema Bebas Mitra (Mandiri)
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-1">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Identitas Mitra Kerjasama</span>
                <div>
                    <span class="text-slate-500 block leading-4">Nama Mitra Kerjasama:</span>
                    <strong class="text-slate-900 text-sm leading-5">{{ $proposal->nama_mitra ?? '-' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Bentuk Kontribusi Partisipasi:</span>
                    <span class="text-slate-700 leading-5">{{ $proposal->kontribusi_mitra ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block leading-4">Integrasi Kerjasama MoU P3M:</span>
                    @if($proposal->collaboration)
                        <span class="inline-flex items-center gap-2 font-semibold text-[#0B2A59] mt-1">
                            <span>{{ $proposal->collaboration->nama_mitra }} ({{ $proposal->collaboration->nomor_mou_pks ?? 'Tahun ' . $proposal->collaboration->tahun }})</span>
                        </span>
                    @else
                        <span class="text-slate-600">Kemitraan Mandiri / Tidak Terhubung MoU P3M Terdaftar</span>
                    @endif
                </div>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3 flex flex-col justify-between">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Pendanaan Luar &amp; Dokumen Pendukung</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-3 bg-white rounded-lg border border-slate-200">
                            <span class="text-slate-500 block text-xs leading-4">Dana Mitra (Dari Luar):</span>
                            <strong class="text-[#0B2A59] text-sm leading-5 font-bold">
                                Rp {{ number_format($proposal->dana_mitra ?? 0, 0, ',', '.') }}
                            </strong>
                        </div>
                        <div class="p-3 bg-white rounded-lg border border-slate-200">
                            <span class="text-slate-500 block text-xs leading-4">Dana Tambahan (Pendamping):</span>
                            <strong class="text-slate-800 text-sm leading-5 font-bold">
                                Rp {{ number_format($proposal->dana_tambahan ?? 0, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200">
                    <span class="text-slate-500 block text-xs leading-4 mb-2">Dokumen Pendukung / Surat Kesediaan Mitra:</span>
                    @if($proposal->file_mitra)
                        <a href="{{ asset('storage/' . $proposal->file_mitra) }}" target="_blank" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh Surat Kesediaan Mitra (PDF)</span>
                        </a>
                    @else
                        <span class="text-slate-500 italic">Tidak ada dokumen pendukung kemitraan yang diunggah.</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sub Menu 8: Konfirmasi & Status Pengusulan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Sub Menu 8: Konfirmasi &amp; Status Pengusulan</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Pernyataan persetujuan klausul integritas pengusulan dan status terkini berkas usulan kegiatan ilmiah.</p>
            </div>
            <div>
                @if($proposal->persetujuan_konfirmasi)
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                        <span>Telah Disetujui Pengusul</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        <span>Belum Dikonfirmasi (Draf)</span>
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-1">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Klausul Persetujuan Ketentuan</span>
                <p class="text-slate-700 leading-5">
                    "Pengusul menyetujui seluruh ketentuan pengusulan yang berlaku di lingkungan P3M Politeknik Keselamatan Transportasi Jalan, menyatakan kebenaran data personalia dan anggaran yang diajukan, serta bersedia mematuhi kode etik akademik."
                </p>
                <div class="text-xs text-slate-500 pt-1">
                    Dikonfirmasi oleh: <strong class="text-slate-800">{{ $proposal->ketua->name }}</strong> (Dosen Pengusul)
                </div>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Tahapan Status Alur Usulan</span>
                    <div class="mt-2 flex items-center gap-2">
                        @php
                            $badgeStatus = match ($proposal->status) {
                                'draft' => ['label' => 'Draf Usulan (Belum Diajukan)', 'class' => 'bg-slate-100 text-slate-800 border-slate-300'],
                                'diajukan' => ['label' => 'Terkirim ke P3M PKTJ (Menunggu Verifikasi)', 'class' => 'bg-blue-100 text-blue-900 border-blue-300'],
                                'proses_review', 'sedang_direview' => ['label' => 'Dalam Proses Penilaian Tim Penilai', 'class' => 'bg-purple-100 text-purple-900 border-purple-300'],
                                'revisi' => ['label' => 'Perlu Perbaikan / Revisi Usulan', 'class' => 'bg-amber-100 text-amber-900 border-amber-300'],
                                'diterima', 'pelaksanaan', 'laporan_akhir', 'archive' => ['label' => 'Usulan Diterima / Didanai', 'class' => 'bg-emerald-100 text-emerald-900 border-emerald-300'],
                                'ditolak' => ['label' => 'Usulan Tidak Lolos Seleksi', 'class' => 'bg-rose-100 text-rose-900 border-rose-300'],
                                default => ['label' => ucfirst($proposal->status), 'class' => 'bg-slate-100 text-slate-800 border-slate-300'],
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-lg font-bold text-xs border {{ $badgeStatus['class'] }}">
                            {{ $badgeStatus['label'] }}
                        </span>
                    </div>
                </div>

                <div class="text-xs text-slate-500 pt-2 border-t border-slate-200">
                    Terakhir diperbarui: <span class="font-semibold text-slate-700">{{ $proposal->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>
        </div>
    </div>
</div>
