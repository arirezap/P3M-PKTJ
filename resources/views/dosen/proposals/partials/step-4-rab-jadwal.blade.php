<div x-show="step === 4" x-cloak class="space-y-6">
    <!-- Rencana Anggaran Biaya (RAB) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">4. Rencana Anggaran (RAB) &amp; Jadwal Kegiatan</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Tambahkan rincian belanja (Volume x Biaya Satuan) dan matriks jadwal pelaksanaan kegiatan.</p>
                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs" x-show="activeSchemePlafon !== null" x-cloak>
                    <span class="px-3 py-1 rounded-lg bg-blue-50 text-[#0B2A59] border border-blue-200 font-semibold leading-4">
                        Plafon Maksimal Skema: <strong x-text="formatRupiah(activeSchemePlafon)"></strong>
                    </span>
                </div>
            </div>
            <button type="button" @click="openAddRabModal()"
                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors self-start sm:self-auto">
                + Tambah Rencana Anggaran
            </button>
        </div>

        <div x-show="isOverBudgetCeiling" x-cloak
             class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-xs text-rose-900 flex items-start gap-3">
            <svg class="w-5 h-5 text-rose-700 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86l-7.4 12.82A1 1 0 003.75 18h16.5a1 1 0 00.86-1.5l-7.4-12.82a1 1 0 00-1.72 0z"/></svg>
            <div class="space-y-1 leading-5">
                <strong class="font-bold block">Total RAB Melebihi Plafon Dana Skema</strong>
                <p>
                    Total anggaran saat ini (<strong x-text="formatRupiah(effectiveBudgetTotal)"></strong>) melebihi batas plafon skema (<strong x-text="formatRupiah(activeSchemePlafon)"></strong>). Anda masih dapat menyimpan sebagai <strong>Simpan Draf</strong>, namun wajib menyesuaikan anggaran sebelum menekan <strong>Kirim Proposal</strong>.
                </p>
            </div>
        </div>

        <!-- Tabel RAB -->
        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-3 px-4">Jenis Pembelanjaan</th>
                        <th class="py-3 px-3 text-center">Tahun Ke-</th>
                        <th class="py-3 px-4">Nama Item &amp; Penggunaan</th>
                        <th class="py-3 px-4">Detail Item</th>
                        <th class="py-3 px-4 text-right">Biaya Satuan</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <template x-for="(b, idx) in budgets" :key="idx">
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-semibold text-slate-800">
                                <span x-text="getKategoriLabel(b.kategori_belanja)"></span>
                                <input type="hidden" :name="`budgets[${idx}][kategori_belanja]`" x-model="budgets[idx].kategori_belanja">
                                <input type="hidden" :name="`budgets[${idx}][tahun_ke]`" x-model="budgets[idx].tahun_ke">
                                <input type="hidden" :name="`budgets[${idx}][uraian]`" x-model="budgets[idx].uraian">
                                <input type="hidden" :name="`budgets[${idx}][detail_item]`" x-model="budgets[idx].detail_item">
                                <input type="hidden" :name="`budgets[${idx}][penggunaan]`" x-model="budgets[idx].penggunaan">
                                <input type="hidden" :name="`budgets[${idx}][volume]`" x-model="budgets[idx].volume">
                                <input type="hidden" :name="`budgets[${idx}][satuan]`" x-model="budgets[idx].satuan">
                                <input type="hidden" :name="`budgets[${idx}][harga_satuan]`" x-model="budgets[idx].harga_satuan">
                            </td>
                            <td class="py-3 px-3 text-center font-bold" x-text="'Th. ' + (b.tahun_ke || 1)"></td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900" x-text="b.uraian"></div>
                                <div class="text-slate-500" x-show="b.penggunaan" x-text="'Penggunaan: ' + b.penggunaan"></div>
                            </td>
                            <td class="py-3 px-4 text-slate-700" x-text="(b.volume || 1) + ' ' + (b.satuan || 'Paket') + (b.detail_item ? ' (' + b.detail_item + ')' : '')"></td>
                            <td class="py-3 px-4 text-right whitespace-nowrap" x-text="formatRupiah(b.harga_satuan)"></td>
                            <td class="py-3 px-4 text-right font-bold text-[#0B2A59] whitespace-nowrap" x-text="formatRupiah((parseFloat(b.volume) || 1) * (parseFloat(b.harga_satuan) || 0))"></td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" @click="openEditRabModal(idx)" class="min-h-[44px] px-2 text-xs font-semibold text-[#0B2A59] hover:underline">Ubah</button>
                                    <button type="button" @click="removeBudget(idx)" class="min-h-[44px] px-2 text-xs font-semibold text-rose-700 hover:underline">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="budgets.length === 0">
                        <td colspan="7" class="py-6 text-center text-slate-500">
                            Belum ada item rincian anggaran biaya. Klik "Tambah Rencana Anggaran" di kanan atas.
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 border-t-2 border-slate-300 font-bold text-slate-900">
                        <td colspan="5" class="py-3 px-4 text-right">TOTAL ANGGARAN USULAN (RAB):</td>
                        <td class="py-3 px-4 text-right text-sm text-[#0B2A59] whitespace-nowrap" x-text="formatRupiah(grandTotal)"></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Ringkasan Kategori Belanja -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($kategoriBelanja as $catKey => $catLabel)
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 text-xs">
                    <div class="text-slate-600 font-semibold">{{ $loop->iteration }}. {{ $catLabel }}</div>
                    <div class="text-sm font-bold text-[#0B2A59] mt-1" x-text="formatRupiah(getCategoryTotal('{{ $catKey }}'))"></div>
                </div>
            @endforeach
        </div>

        <!-- Jadwal Pelaksanaan Kegiatan -->
        <div class="space-y-4 pt-6 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 leading-5">Jadwal Pelaksanaan Kegiatan</h3>
                    <p class="text-xs text-slate-500 mt-1">Susun agenda tahapan pelaksanaan per tahun anggaran.</p>
                </div>
                <button type="button" @click="openAddJadwalModal()"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 border border-blue-200 self-start sm:self-auto">
                    + Tambah Jadwal Kegiatan
                </button>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-3 px-4 w-12 text-center">No</th>
                            <th class="py-3 px-4">Nama Kegiatan</th>
                            <th class="py-3 px-4 text-center">Urutan Tahun</th>
                            <th class="py-3 px-4 text-center">Tanggal Mulai</th>
                            <th class="py-3 px-4 text-center">Tanggal Selesai</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <template x-for="(j, jIdx) in jadwal" :key="jIdx">
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 text-center font-bold text-slate-600" x-text="jIdx + 1"></td>
                                <td class="py-3 px-4 font-semibold text-slate-900">
                                    <span x-text="j.nama_kegiatan"></span>
                                    <input type="hidden" :name="`jadwal_kegiatan[${jIdx}][tahun]`" x-model="jadwal[jIdx].tahun">
                                    <input type="hidden" :name="`jadwal_kegiatan[${jIdx}][nama_kegiatan]`" x-model="jadwal[jIdx].nama_kegiatan">
                                    <input type="hidden" :name="`jadwal_kegiatan[${jIdx}][tanggal_mulai]`" x-model="jadwal[jIdx].tanggal_mulai">
                                    <input type="hidden" :name="`jadwal_kegiatan[${jIdx}][tanggal_selesai]`" x-model="jadwal[jIdx].tanggal_selesai">
                                </td>
                                <td class="py-3 px-4 text-center font-semibold" x-text="'Tahun ke-' + (j.tahun || 1)"></td>
                                <td class="py-3 px-4 text-center text-slate-600" x-text="formatTanggalIndo(j.tanggal_mulai)"></td>
                                <td class="py-3 px-4 text-center text-slate-600" x-text="formatTanggalIndo(j.tanggal_selesai)"></td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button" @click="openEditJadwalModal(jIdx)" class="min-h-[44px] px-2 text-xs font-semibold text-[#0B2A59] hover:underline">Ubah</button>
                                        <button type="button" @click="removeJadwal(jIdx)" class="min-h-[44px] px-2 text-xs font-semibold text-rose-700 hover:underline">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="jadwal.length === 0">
                            <td colspan="6" class="py-6 text-center text-slate-500">Belum ada agenda jadwal kegiatan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form Input RAB -->
    <div x-show="showRabModal" x-cloak role="dialog" aria-modal="true"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#0B2A59]" x-text="editingRabIndex !== null ? 'Ubah Rencana Anggaran' : 'Form Input Rencana Anggaran'"></h3>
                <button type="button" @click="showRabModal = false" class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jenis Pembelanjaan</label>
                    <select x-model="rabForm.kategori_belanja" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl bg-white">
                        @foreach($kategoriBelanja as $catKey => $catLabel)
                            <option value="{{ $catKey }}">{{ $catLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tahun Ke-</label>
                    <select x-model="rabForm.tahun_ke" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl bg-white">
                        @for($y = 1; $y <= 3; $y++)
                            <option value="{{ $y }}">Tahun Ke-{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Nama Item Belanja *</label>
                    <input type="text" x-model="rabForm.uraian" placeholder="Contoh: Modul Sensor Ultrasonik" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Detail Item</label>
                    <input type="text" x-model="rabForm.detail_item" placeholder="Spesifikasi / ukuran" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Penggunaan</label>
                    <input type="text" x-model="rabForm.penggunaan" placeholder="Tujuan pemakaian" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Volume &amp; Satuan</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" step="0.01" min="0.01" x-model="rabForm.volume" class="min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                        <input type="text" x-model="rabForm.satuan" placeholder="Unit" class="min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Biaya Satuan (Rp)</label>
                    <input type="number" step="1000" min="0" x-model="rabForm.harga_satuan" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" @click="showRabModal = false" class="min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50">Batal</button>
                <button type="button" @click="saveRabModal()" class="min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900">Simpan ke RAB</button>
            </div>
        </div>
    </div>

    <!-- Modal Form Input Jadwal -->
    <div x-show="showJadwalModal" x-cloak role="dialog" aria-modal="true"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#0B2A59]" x-text="editingJadwalIndex !== null ? 'Ubah Jadwal Kegiatan' : 'Form Input Jadwal Kegiatan'"></h3>
                <button type="button" @click="showJadwalModal = false" class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Urutan Tahun</label>
                    <select x-model="jadwalForm.tahun" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl bg-white">
                        @for($y = 1; $y <= 3; $y++)
                            <option value="{{ $y }}">Tahun ke-{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Nama Kegiatan *</label>
                    <input type="text" x-model="jadwalForm.nama_kegiatan" placeholder="Contoh: Pengujian Prototipe di Sirkuit" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                    <input type="date" x-model="jadwalForm.tanggal_mulai" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                    <input type="date" x-model="jadwalForm.tanggal_selesai" :min="jadwalForm.tanggal_mulai" class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" @click="showJadwalModal = false" class="min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50">Batal</button>
                <button type="button" @click="saveJadwalModal()" class="min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900">Simpan ke Jadwal Kegiatan</button>
            </div>
        </div>
    </div>

    <!-- Bilah Aksi Langkah 4 -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <button type="button" @click="step = 3"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Sebelumnya</span>
            </button>
            <button type="submit" name="action_type" value="draft" formnovalidate
                    class="flex-1 sm:flex-none inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Simpan Draf
            </button>
        </div>
        <button type="button" @click="step = 5"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
            <span>Lanjut: Mitra &amp; Kirim</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </div>
</div>
