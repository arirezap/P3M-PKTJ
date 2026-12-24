<!-- Modal Konfirmasi Kesediaan Penugasan (Setujui / Tolak) -->
<div x-show="showConfirmModal"
     x-cloak
     role="dialog"
     aria-modal="true"
     aria-labelledby="confirm-modal-title"
     class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
    <div @click.outside="closeConfirmModal()"
         class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl p-6 space-y-5 max-h-[90vh] overflow-y-auto">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h3 id="confirm-modal-title" class="text-base font-bold text-[#0B2A59] leading-6">
                    Konfirmasi Kesediaan Penugasan Penilaian
                </h3>
                <p class="text-xs text-slate-500 leading-4 mt-1">
                    Tinjau ringkasan penugasan di bawah ini sebelum menyetujui atau menolak penugasan.
                </p>
            </div>
            <button type="button"
                    @click="closeConfirmModal()"
                    aria-label="Tutup"
                    class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Ringkasan Penugasan -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="font-bold text-[#0B2A59]" x-text="selectedReview.kode"></span>
                <span class="px-2 py-1 rounded bg-blue-100 text-[#0B2A59] font-bold" x-text="'Tahap: ' + selectedReview.tahap"></span>
            </div>
            <div class="font-bold text-slate-900 text-sm leading-5" x-text="selectedReview.judul"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 text-slate-600">
                <div>Bidang: <strong class="text-slate-800 capitalize" x-text="selectedReview.jenis"></strong></div>
                <div>Ketua: <strong class="text-slate-800" x-text="selectedReview.ketua + ' (' + selectedReview.prodi + ')'"></strong></div>
                <div>Tanggal Tugas: <strong class="text-slate-800" x-text="selectedReview.assignedAt"></strong></div>
                <div>Tenggat Penilaian: <strong class="text-rose-700" x-text="selectedReview.deadline"></strong></div>
            </div>
        </div>

        <!-- Pengalih Aksi Modal: Setujui vs Tolak -->
        <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold">
            <button type="button"
                    @click="confirmMode = 'agree'"
                    :class="confirmMode === 'agree' ? 'bg-[#0B2A59] text-white shadow-sm' : 'text-slate-700 hover:bg-white/60'"
                    class="min-h-[44px] px-3 py-2 rounded-lg transition-colors">
                Setujui Penugasan
            </button>
            <button type="button"
                    @click="confirmMode = 'reject'"
                    :class="confirmMode === 'reject' ? 'bg-rose-700 text-white shadow-sm' : 'text-slate-700 hover:bg-white/60'"
                    class="min-h-[44px] px-3 py-2 rounded-lg transition-colors">
                Tolak Penugasan
            </button>
        </div>

        <!-- Form Setujui Penugasan -->
        <form x-show="confirmMode === 'agree'"
              method="POST"
              :action="selectedReview.agreeUrl"
              class="space-y-4">
            @csrf
            <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white cursor-pointer min-h-[44px]">
                <input type="checkbox"
                       name="persetujuan_komitmen"
                       value="1"
                       x-model="commitAgree"
                       required
                       class="mt-1 w-5 h-5 rounded border-slate-300 text-[#0B2A59] focus:ring-[#0B2A59]">
                <span class="text-xs text-slate-700 leading-5">
                    Saya menyatakan tidak memiliki konflik kepentingan, bersedia menjaga kerahasiaan dokumen, dan berkomitmen menilai secara objektif sesuai rubrik P3M PKTJ sebelum batas tenggat.
                </span>
            </label>

            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" @click="closeConfirmModal()"
                        class="w-full sm:w-auto min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        :disabled="!commitAgree"
                        :class="commitAgree ? 'bg-[#0B2A59] hover:bg-blue-900 text-white shadow-sm' : 'bg-slate-200 text-slate-500 cursor-not-allowed'"
                        class="w-full sm:w-auto min-h-[44px] px-6 py-2 rounded-xl text-xs font-bold transition-colors">
                    Setujui Penugasan
                </button>
            </div>
        </form>

        <!-- Form Tolak Penugasan -->
        <form x-show="confirmMode === 'reject'"
              x-cloak
              method="POST"
              :action="selectedReview.rejectUrl"
              class="space-y-4">
            @csrf
            <div class="space-y-2 text-xs">
                <label for="modal_alasan_penolakan" class="block font-bold text-slate-900 leading-4">
                    Alasan Penolakan Penugasan (Wajib diisi, minimal 10 karakter) <span class="text-rose-600">*</span>
                </label>
                <textarea id="modal_alasan_penolakan"
                          name="alasan_penolakan"
                          rows="3"
                          required
                          minlength="10"
                          maxlength="1000"
                          x-model="rejectReason"
                          placeholder="Contoh: Memiliki kesamaan topik/konflik kepentingan atau jadwal tugas luar kota melewati tenggat..."
                          class="w-full rounded-xl border border-slate-300 p-3 text-xs leading-5 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" @click="closeConfirmModal()"
                        class="w-full sm:w-auto min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="w-full sm:w-auto min-h-[44px] px-6 py-2 rounded-xl text-xs font-bold text-white bg-rose-700 hover:bg-rose-800 transition-colors">
                    Tolak Penugasan
                </button>
            </div>
        </form>
    </div>
</div>
