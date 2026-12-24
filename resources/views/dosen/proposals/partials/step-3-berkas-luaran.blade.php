<div x-show="step === 3" x-cloak class="space-y-6">
    <!-- Berkas Proposal -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-[#0B2A59] leading-6">3. Berkas Proposal &amp; Luaran Target</h2>
            <p class="text-xs text-slate-500 leading-4 mt-1">Unggah naskah proposal berformat PDF (maksimal 10 MB) dan tentukan target luaran kegiatan.</p>
        </div>

        <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <label for="file_proposal_input" class="block text-xs font-bold text-slate-900 leading-4">
                        Naskah Proposal Lengkap (PDF, Maks. 10 MB)
                    </label>
                    <p class="text-xs text-slate-500 mt-1">Wajib terunggah sebelum pengiriman proposal final. Untuk simpan draf dapat diunggah menyusul.</p>
                </div>
                @if($isEdit && $proposal->file_proposal)
                    <a href="{{ asset('storage/' . $proposal->file_proposal) }}" target="_blank"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-white border border-slate-300 hover:bg-slate-100">
                        Unduh Berkas Saat Ini
                    </a>
                @endif
            </div>

            <input type="file"
                   id="file_proposal_input"
                   name="file_proposal"
                   accept=".pdf"
                   @change="handleProposalFile($event)"
                   class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">

            <template x-if="selectedFileName">
                <div class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2"
                     x-text="'Berkas dipilih: ' + selectedFileName + ' (' + selectedFileSize + ')'"></div>
            </template>

            <div>
                <label for="nama_berkas_proposal_input" class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                    Keterangan / Nama Berkas Proposal (Opsional)
                </label>
                <input type="text"
                       id="nama_berkas_proposal_input"
                       name="nama_berkas_proposal"
                       value="{{ old('nama_berkas_proposal', $proposal?->nama_berkas_proposal) }}"
                       placeholder="Contoh: Proposal Penelitian Terapan 2026"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs bg-white">
            </div>
        </div>

        <!-- Luaran & Target Kegiatan -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 leading-5">Target Luaran Kegiatan</h3>
                    <p class="text-xs text-slate-500 mt-1">Luaran wajib skema otomatis terisi. Anda dapat menambahkan target luaran tambahan.</p>
                </div>
                <button type="button" @click="addLuaran()"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 border border-blue-200 self-start sm:self-auto">
                    + Tambah Luaran Tambahan
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, idx) in luaran" :key="idx">
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-1 rounded text-xs font-bold uppercase"
                                  :class="item.kategori_status === 'wajib' ? 'bg-blue-100 text-[#0B2A59]' : 'bg-slate-200 text-slate-700'"
                                  x-text="item.kategori_status === 'wajib' ? 'Wajib Skema' : 'Tambahan'"></span>
                            <button type="button" x-show="luaran.length > 1" @click="removeLuaran(idx)"
                                    class="min-h-[44px] px-3 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100">
                                Hapus
                            </button>
                        </div>
                        <input type="hidden" :name="`luaran_target[${idx}][kategori_status]`" x-model="luaran[idx].kategori_status">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <span class="text-slate-600 font-semibold block mb-1">Jenis Luaran</span>
                                <select :name="`luaran_target[${idx}][jenis]`" x-model="luaran[idx].jenis"
                                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                                    <option value="Jurnal Nasional">Jurnal Nasional</option>
                                    <option value="Jurnal Internasional">Jurnal Internasional</option>
                                    <option value="HKI">HKI</option>
                                    <option value="Prosiding Seminar">Prosiding Seminar</option>
                                    <option value="Produk/Jasa">Produk/Jasa</option>
                                    <option value="Buku Ajar/Referensi">Buku Ajar/Referensi</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <span class="text-slate-600 font-semibold block mb-1">Deskripsi / Target Kualifikasi Spesifik</span>
                                <input type="text" :name="`luaran_target[${idx}][keterangan]`" x-model="luaran[idx].keterangan"
                                       placeholder="Contoh: Artikel terakreditasi Sinta 2 / Paten sederhana"
                                       class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Bilah Aksi Langkah 3 -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <button type="button" @click="step = 2"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Sebelumnya</span>
            </button>
            <button type="submit" name="action_type" value="draft" formnovalidate
                    class="flex-1 sm:flex-none inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Simpan Draf
            </button>
        </div>
        <button type="button" @click="step = 4"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
            <span>Lanjut: RAB &amp; Jadwal</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </div>
</div>
