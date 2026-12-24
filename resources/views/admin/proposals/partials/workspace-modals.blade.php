<!-- MODAL 1: PRATINJAU USULAN & KESIAPAN BERKAS -->
<div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div x-show="detailModalOpen" class="fixed inset-0 bg-slate-900/60" @click="closeDetail()"></div>
    <div class="min-h-screen px-4 flex items-center justify-center p-4">
        <div x-show="detailModalOpen" class="relative bg-white rounded-2xl max-w-2xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">Pratinjau Usulan & Kesiapan Berkas</h3>
                    <p class="text-xs text-slate-500 leading-4" x-text="(selectedProposal?.kode_usulan || '') + ' • ' + (selectedProposal?.jenis_label || '')"></p>
                </div>
                <button type="button" @click="closeDetail()" aria-label="Tutup Pratinjau" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2 text-xs">
                <div class="font-bold text-slate-900 text-sm leading-5" x-text="selectedProposal?.judul"></div>
                <div class="text-slate-600 flex flex-wrap gap-x-4 gap-y-1">
                    <span>Ketua: <strong class="text-slate-800" x-text="selectedProposal?.ketua_nama"></strong></span>
                    <span>Prodi: <strong class="text-slate-800" x-text="selectedProposal?.prodi"></strong></span>
                    <span>TA: <strong class="text-slate-800" x-text="selectedProposal?.tahun_anggaran"></strong></span>
                    <span>Anggaran: <strong class="text-slate-800" x-text="'Rp ' + (selectedProposal?.total_anggaran || '0')"></strong></span>
                </div>
                <div class="pt-1 flex flex-wrap items-center justify-between gap-2">
                    <span class="text-slate-500">Masuk pada: <strong x-text="selectedProposal?.created_at_formatted"></strong></span>
                    <span class="px-3 py-1 rounded-lg font-bold"
                          :class="selectedProposal?.is_long_waiting ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800'"
                          x-text="'Menunggu ' + (selectedProposal?.waiting_days ?? 0) + ' hari di antrean'">
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-xl border border-slate-200 bg-white space-y-1">
                    <span class="text-slate-500 font-semibold block">1. Proposal</span>
                    <template x-if="selectedProposal?.file_proposal">
                        <a :href="selectedProposal.file_proposal" target="_blank" class="font-semibold text-[#0B2A59] underline">Unduh Berkas</a>
                    </template>
                    <template x-if="!selectedProposal?.file_proposal">
                        <span class="text-slate-400 italic">Belum ada berkas</span>
                    </template>
                </div>
                <div class="p-3 rounded-xl border border-slate-200 bg-white space-y-1">
                    <span class="text-slate-500 font-semibold block">2. Monev</span>
                    <template x-if="selectedProposal?.file_monev">
                        <a :href="selectedProposal.file_monev" target="_blank" class="font-semibold text-indigo-700 underline">Unduh Berkas</a>
                    </template>
                    <template x-if="!selectedProposal?.file_monev">
                        <span class="text-slate-400 italic">Belum ada berkas</span>
                    </template>
                </div>
                <div class="p-3 rounded-xl border border-slate-200 bg-white space-y-1">
                    <span class="text-slate-500 font-semibold block">3. Laporan Kegiatan</span>
                    <template x-if="selectedProposal?.file_laporan">
                        <a :href="selectedProposal.file_laporan" target="_blank" class="font-semibold text-emerald-700 underline">Unduh Berkas</a>
                    </template>
                    <template x-if="!selectedProposal?.file_laporan">
                        <span class="text-slate-400 italic">Belum ada berkas</span>
                    </template>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="closeDetail()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                    Tutup
                </button>
                <button type="button" @click="openAssignFromDetail()" class="min-h-[44px] px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold">
                    Lakukan Penugasan Penilai
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 2: FORM PENUGASAN PENILAI BERTAHAP ANTI-KONFLIK KEPENTINGAN -->
<div x-show="assignModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div x-show="assignModalOpen" class="fixed inset-0 bg-slate-900/60" @click="closeAssign()"></div>
    <div class="min-h-screen px-4 flex items-center justify-center p-4">
        <div x-show="assignModalOpen" class="relative bg-white rounded-2xl max-w-xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">Penugasan Penilai Usulan</h3>
                    <p class="text-xs text-slate-500 leading-4" x-text="selectedProposal?.jenis_label || ''"></p>
                </div>
                <button type="button" @click="closeAssign()" aria-label="Tutup Penugasan" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-[#0B2A59]" x-text="selectedProposal?.kode_usulan"></span>
                    <span class="px-2 py-1 rounded bg-blue-100 text-[#0B2A59] font-bold" x-text="selectedProposal?.prodi"></span>
                </div>
                <div class="font-bold text-slate-900 text-sm leading-5" x-text="selectedProposal?.judul"></div>
                <div class="text-slate-600 flex flex-wrap gap-x-4 gap-y-1">
                    <span>Ketua: <strong class="text-slate-800" x-text="selectedProposal?.ketua_nama"></strong></span>
                    <span>TA: <strong class="text-slate-800" x-text="selectedProposal?.tahun_anggaran"></strong></span>
                    <span>Anggaran: <strong class="text-slate-800" x-text="'Rp ' + (selectedProposal?.total_anggaran || '0')"></strong></span>
                </div>
            </div>

            <!-- Riwayat Penolakan Penilai di Modal Penugasan -->
            <template x-if="selectedProposal?.rejected_reviews && selectedProposal.rejected_reviews.length > 0">
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 space-y-2 text-xs">
                    <span class="font-bold text-rose-900 block leading-4">Riwayat Penolakan Penilai pada Usulan Ini</span>
                    <template x-for="(rej, rIdx) in selectedProposal.rejected_reviews" :key="rIdx">
                        <div class="p-2 rounded-lg bg-white border border-rose-200 text-rose-950 space-y-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <strong x-text="rej.reviewer_name + ' (' + rej.tahap_label + ')'"></strong>
                                <span class="text-rose-700" x-text="rej.ditolak_review_at || '-'"></span>
                            </div>
                            <p class="text-slate-700 leading-4" x-text="rej.alasan_penolakan || '-'"></p>
                        </div>
                    </template>
                </div>
            </template>

            <form :action="'{{ $actionBaseUrl }}/' + selectedProposal?.id + '/assign-reviewer'" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="modal_tahap_review" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">
                        Tahap Penugasan Penilaian <span class="text-rose-500">*</span>
                    </label>
                    <select id="modal_tahap_review" name="tahap_review" x-model="selectedStage" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        <option value="proposal" :disabled="!isStageAvailable('proposal')">1. Proposal</option>
                        <option value="monev" :disabled="!isStageAvailable('monev')" x-text="isStageAvailable('monev') ? '2. Monev' : '2. Monev (Belum Tersedia)'"></option>
                        <option value="laporan_akhir" :disabled="!isStageAvailable('laporan_akhir')" x-text="isStageAvailable('laporan_akhir') ? '3. Laporan Akhir' : '3. Laporan Akhir (Belum Tersedia)'"></option>
                    </select>
                </div>

                <div>
                    <label for="modal_reviewer_id" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">
                        Pilih Penilai 1 (Wajib) <span class="text-rose-500">*</span>
                    </label>
                    <select id="modal_reviewer_id" name="reviewer_id" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        <option value="">Pilih Penilai Terdaftar...</option>
                        @foreach($reviewers as $rev)
                            @php
                                $revBaseLabel = $rev->name . ' (' . trim(($rev->prodi->jenjang ?? '') . ' ' . ($rev->prodi->kode_prodi ?? 'Umum')) . ')';
                            @endphp
                            <option value="{{ $rev->id }}"
                                    :disabled="isConflictingReviewer({{ $rev->id }})"
                                    x-text="isConflictingReviewer({{ $rev->id }}) ? @js($revBaseLabel . ' - (Anggota Tim Usulan)') : @js($revBaseLabel)">
                                {{ $revBaseLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="modal_reviewer_id_2" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">
                        Pilih Penilai 2 (Opsional)
                    </label>
                    <select id="modal_reviewer_id_2" name="reviewer_id_2" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        <option value="">Tidak Perlu Penilai Kedua (1 Penilai Saja)</option>
                        @foreach($reviewers as $rev)
                            @php
                                $revBaseLabel = $rev->name . ' (' . trim(($rev->prodi->jenjang ?? '') . ' ' . ($rev->prodi->kode_prodi ?? 'Umum')) . ')';
                            @endphp
                            <option value="{{ $rev->id }}"
                                    :disabled="isConflictingReviewer({{ $rev->id }})"
                                    x-text="isConflictingReviewer({{ $rev->id }}) ? @js($revBaseLabel . ' - (Anggota Tim Usulan)') : @js($revBaseLabel)">
                                {{ $revBaseLabel }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-500 mt-1 leading-4">
                        Dosen yang tergabung sebagai Ketua atau Anggota Tim pada usulan ini dinonaktifkan otomatis dengan label (Anggota Tim Usulan).
                    </p>
                </div>

                <div>
                    <label for="modal_batas_waktu" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Batas Waktu Penilaian</label>
                    <input id="modal_batas_waktu" type="date" name="batas_waktu_review" value="{{ date('Y-m-d', strtotime('+14 days')) }}" min="{{ date('Y-m-d') }}" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4 px-3">
                </div>

                <div>
                    <label for="modal_catatan_admin" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Catatan Instruksi untuk Penilai (Opsional)</label>
                    <textarea id="modal_catatan_admin" name="catatan_admin" rows="2" placeholder="Tuliskan catatan khusus bila diperlukan..." class="w-full border-slate-300 rounded-xl text-xs leading-4 p-3"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <button type="button" @click="openDetail(selectedProposal)" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                        Kembali ke Pratinjau
                    </button>
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold">
                        Konfirmasi & Kirim Penugasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 3: PEMANTAUAN TAHAPAN BERKAS & PROGRES PENILAI -->
<div x-show="trackingModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div x-show="trackingModalOpen" class="fixed inset-0 bg-slate-900/60" @click="closeTracking()"></div>
    <div class="min-h-screen px-4 flex items-center justify-center p-4">
        <div x-show="trackingModalOpen" class="relative bg-white rounded-2xl max-w-3xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">Pemantauan Tahapan Berkas & Progres Penilai</h3>
                    <p class="text-xs text-slate-500 leading-4" x-text="(selectedProposal?.kode_usulan || '') + ' • ' + (selectedProposal?.judul || '')"></p>
                </div>
                <button type="button" @click="closeTracking()" aria-label="Tutup Pemantauan" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <template x-if="selectedProposal?.reviews && selectedProposal.reviews.length > 0">
                    <div class="space-y-2">
                        <template x-for="(rev, idx) in selectedProposal.reviews" :key="idx">
                            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <strong class="text-slate-900" x-text="rev.reviewer_name + ' (' + rev.tahap_label + ')'"></strong>
                                    <span class="px-2 py-1 rounded font-semibold"
                                          :class="rev.is_rejected ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-[#0B2A59]'"
                                          x-text="rev.is_rejected ? 'Ditolak Penilai' : rev.status_review">
                                    </span>
                                </div>
                                <div class="text-slate-600 flex flex-wrap gap-x-4 gap-y-1">
                                    <span>Skor: <strong x-text="rev.skor"></strong></span>
                                    <span>Rekomendasi: <strong x-text="rev.rekomendasi"></strong></span>
                                    <span x-show="rev.deadline_countdown" x-text="rev.deadline_countdown"></span>
                                </div>
                                <p class="text-slate-700 leading-4" x-text="rev.is_rejected ? ('Alasan penolakan: ' + (rev.alasan_penolakan || '-')) : rev.catatan_reviewer"></p>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="!selectedProposal?.reviews || selectedProposal.reviews.length === 0">
                    <div class="p-4 rounded-xl border border-dashed border-slate-300 text-slate-500 text-center">
                        Belum ada penugasan penilai pada usulan ini.
                    </div>
                </template>
            </div>

            @include('admin.partials.final-report-identitas-modal')

            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button type="button" @click="closeTracking()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 4: DOKUMEN ARSIP LENGKAP & CETAK REKAPITULASI -->
<div x-show="archiveModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div x-show="archiveModalOpen" class="fixed inset-0 bg-slate-900/60" @click="closeArchiveDetail()"></div>
    <div class="min-h-screen px-4 flex items-center justify-center p-4">
        <div x-show="archiveModalOpen" class="relative bg-white rounded-2xl max-w-3xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">Dokumen Arsip Lengkap Kegiatan</h3>
                    <p class="text-xs text-slate-500 leading-4" x-text="(selectedProposal?.kode_usulan || '') + ' • ' + (selectedProposal?.judul || '')"></p>
                </div>
                <button type="button" @click="closeArchiveDetail()" aria-label="Tutup Arsip" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-1">
                    <span class="font-bold text-slate-700 block">1. Proposal</span>
                    <template x-if="selectedProposal?.file_proposal">
                        <a :href="selectedProposal.file_proposal" target="_blank" class="text-[#0B2A59] font-semibold underline">Unduh Proposal</a>
                    </template>
                </div>
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-1">
                    <span class="font-bold text-slate-700 block">2. Monev</span>
                    <template x-if="selectedProposal?.file_monev">
                        <a :href="selectedProposal.file_monev" target="_blank" class="text-indigo-700 font-semibold underline">Unduh Berkas Monev</a>
                    </template>
                </div>
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-1">
                    <span class="font-bold text-slate-700 block">3. Laporan & SPJ</span>
                    <template x-if="selectedProposal?.file_laporan">
                        <a :href="selectedProposal.file_laporan" target="_blank" class="text-emerald-700 font-semibold underline block">Unduh Laporan Akhir</a>
                    </template>
                    <template x-if="selectedProposal?.file_spj">
                        <a :href="selectedProposal.file_spj" target="_blank" class="text-teal-700 font-semibold underline block">Unduh Bukti SPJ</a>
                    </template>
                </div>
            </div>

            @include('admin.partials.final-report-identitas-modal')

            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <button type="button" @click="closeArchiveDetail()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                    Tutup
                </button>
                <a :href="selectedProposal?.print_url" target="_blank" class="min-h-[44px] inline-flex items-center px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold">
                    Cetak Rekapitulasi
                </a>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 5: PENETAPAN KEPUTUSAN AKHIR ADMIN -->
<div x-show="decisionModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div x-show="decisionModalOpen" class="fixed inset-0 bg-slate-900/60" @click="closeDecision()"></div>
    <div class="min-h-screen px-4 flex items-center justify-center p-4">
        <div x-show="decisionModalOpen" class="relative bg-white rounded-2xl max-w-2xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-[#0B2A59] leading-6">Tetapkan Keputusan Akhir Admin</h3>
                    <p class="text-xs text-slate-500 leading-4" x-text="(selectedProposal?.kode_usulan || '') + ' • Tahap ' + (selectedProposal?.decision_stage_label || '')"></p>
                </div>
                <button type="button" @click="closeDecision()" aria-label="Tutup Keputusan" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-1 text-xs">
                <div class="font-bold text-slate-900 text-sm leading-5" x-text="selectedProposal?.judul"></div>
                <div class="text-slate-600 flex flex-wrap gap-x-4 gap-y-1">
                    <span>Ketua: <strong class="text-slate-800" x-text="selectedProposal?.ketua_nama"></strong></span>
                    <span>Prodi: <strong class="text-slate-800" x-text="selectedProposal?.prodi"></strong></span>
                </div>
            </div>

            <div class="space-y-2 text-xs">
                <span class="font-bold text-slate-800 block leading-4">Ringkasan Hasil Penilaian Penilai</span>
                <template x-for="(rev, idx) in (selectedProposal?.reviews || []).filter(r => !r.is_rejected && r.tahap_review === decisionStage)" :key="idx">
                    <div class="p-3 rounded-xl border border-slate-200 bg-white space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-[#0B2A59]" x-text="rev.reviewer_name"></strong>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 rounded bg-slate-100 text-slate-800 font-bold" x-text="'Skor: ' + rev.skor"></span>
                                <span class="px-2 py-1 rounded bg-blue-50 text-[#0B2A59] font-semibold" x-text="'Rekomendasi: ' + rev.rekomendasi"></span>
                            </div>
                        </div>
                        <p class="text-slate-600 leading-4" x-text="rev.catatan_reviewer"></p>
                        <template x-if="rev.file_catatan_revisi">
                            <a :href="rev.file_catatan_revisi" target="_blank" class="inline-block font-semibold text-[#0B2A59] underline">
                                Unduh Berkas Catatan Penilai
                            </a>
                        </template>
                    </div>
                </template>
            </div>

            <form :action="'{{ $actionBaseUrl }}/' + selectedProposal?.id + '/decide'" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="tahap" :value="decisionStage">

                <div>
                    <label for="modal_keputusan" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">
                        Keputusan Akhir Admin <span class="text-rose-500">*</span>
                    </label>
                    <select id="modal_keputusan" name="keputusan" x-model="decisionChoice" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        <option value="diterima" x-text="decisionStage === 'laporan_akhir' ? 'Diterima (Otomatis Arsip & Tampil di Website)' : (decisionStage === 'monev' ? 'Selesai & Lanjut Laporan Akhir' : 'Diterima (Didanai)')"></option>
                        <option value="revisi">Revisi (Kembalikan ke Dosen dengan Batas Waktu)</option>
                        <option value="ditolak" x-show="decisionStage === 'proposal'" :disabled="decisionStage !== 'proposal'">Ditolak</option>
                    </select>
                </div>

                <div x-show="decisionChoice === 'revisi'">
                    <label for="modal_batas_waktu_revisi" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">
                        Batas Waktu Revisi Dosen <span class="text-rose-500">*</span>
                    </label>
                    <input id="modal_batas_waktu_revisi"
                           type="date"
                           name="batas_waktu_revisi"
                           value="{{ date('Y-m-d', strtotime('+14 days')) }}"
                           min="{{ date('Y-m-d') }}"
                           :required="decisionChoice === 'revisi'"
                           :disabled="decisionChoice !== 'revisi'"
                           class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4 px-3">
                </div>

                <div>
                    <label for="modal_keputusan_catatan" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">
                        Catatan Keputusan Admin (Opsional)
                    </label>
                    <textarea id="modal_keputusan_catatan" name="catatan_admin" rows="2" placeholder="Tuliskan catatan keputusan atau arahan revisi..." class="w-full border-slate-300 rounded-xl text-xs leading-4 p-3"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <button type="button" @click="closeDecision()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold">
                        Simpan Keputusan Akhir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
