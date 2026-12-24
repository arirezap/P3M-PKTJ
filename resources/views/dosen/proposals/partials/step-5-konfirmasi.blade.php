<div x-show="step === 5" x-cloak class="space-y-6">
    <!-- Mitra & Kelengkapan Pendukung -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">5. Mitra, Ringkasan &amp; Kirim Proposal</h2>
                <p class="text-xs text-slate-500 leading-4 mt-1">Lengkapi data mitra bila disyaratkan skema, tinjau ringkasan usulan, lalu centang pernyataan pertanggungjawaban.</p>
            </div>
            <div>
                <span x-show="mitraWajib === '1'" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                    Skema Wajib Mitra
                </span>
                <span x-show="mitraWajib === '0'" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-300">
                    Mitra Opsional
                </span>
            </div>
        </div>

        <input type="hidden" name="mitra_wajib" :value="mitraWajib">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-2 leading-4">
                    Pilih Kerjasama Terdaftar di P3M (Opsional)
                </label>
                <select name="collaboration_id" x-model="collabId" @change="onCollabSelect($event.target.value)"
                        class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl bg-white text-xs">
                    <option value="">-- Kemitraan Baru / Input Manual --</option>
                    @foreach ($activeCollaborations as $ac)
                        <option value="{{ $ac->id }}" {{ (string) old('collaboration_id', $proposal?->collaboration_id) === (string) $ac->id ? 'selected' : '' }}>
                            {{ $ac->nama_mitra }} ({{ $ac->nomor_mou_pks ?? 'Tahun ' . $ac->tahun }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-2 leading-4">
                    Nama Mitra Kerjasama <span x-show="mitraWajib === '1'" class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="proposal_input_nama_mitra"
                       name="nama_mitra"
                       value="{{ old('nama_mitra', $proposal?->nama_mitra) }}"
                       placeholder="Contoh: PT Industri Transportasi / Dishub"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-2 leading-4">
                    Bentuk Kontribusi Partisipasi Mitra
                </label>
                <input type="text"
                       name="kontribusi_mitra"
                       value="{{ old('kontribusi_mitra', $proposal?->kontribusi_mitra) }}"
                       placeholder="Contoh: Penyediaan sarana uji lapangan"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-2 leading-4">
                    Dana Mitra (Dari Luar Rp) <span x-show="mitraWajib === '1'" class="text-rose-600">*</span>
                </label>
                <input type="number" step="1000" min="0" name="dana_mitra"
                       value="{{ old('dana_mitra', $proposal?->dana_mitra) }}"
                       placeholder="0"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-2 leading-4">
                    Dana Tambahan (Pendamping Rp)
                </label>
                <input type="number" step="1000" min="0" name="dana_tambahan"
                       value="{{ old('dana_tambahan', $proposal?->dana_tambahan) }}"
                       placeholder="0"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs">
            </div>

            <div class="sm:col-span-2">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <label class="block font-bold text-slate-700 leading-4">
                        Dokumen Pendukung / Surat Kesediaan Mitra (PDF, Maks. 10 MB) <span x-show="mitraWajib === '1'" class="text-rose-600">*</span>
                    </label>
                    @if($isEdit && $proposal->file_mitra)
                        <a href="{{ asset('storage/' . $proposal->file_mitra) }}" target="_blank" class="text-xs font-semibold text-[#0B2A59] hover:underline">
                            Unduh Surat Mitra Saat Ini
                        </a>
                    @endif
                </div>
                <input type="file" name="file_mitra" accept=".pdf"
                       class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">
            </div>
        </div>

        <!-- Ringkasan Pra-Pengiriman -->
        <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">
                Ringkasan Pra-Pengiriman Usulan Kegiatan
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs leading-5">
                <div class="p-3 bg-white rounded-lg border border-slate-200">
                    <span class="text-slate-500 block">Jenis &amp; Skema:</span>
                    <strong class="text-slate-900 capitalize block truncate mt-1" x-text="jenis + ' - ' + skema"></strong>
                </div>
                <div class="p-3 bg-white rounded-lg border border-slate-200">
                    <span class="text-slate-500 block">Sumber Dana:</span>
                    <strong class="text-slate-900 block truncate mt-1" x-text="sumberDana"></strong>
                </div>
                <div class="p-3 bg-white rounded-lg border border-slate-200">
                    <span class="text-slate-500 block">Tim, Luaran &amp; Jadwal:</span>
                    <strong class="text-slate-900 block truncate mt-1" x-text="(members.length + 1) + ' Personil • ' + luaran.length + ' Luaran • ' + jadwal.length + ' Agenda'"></strong>
                </div>
                <div class="p-3 bg-white rounded-lg border border-slate-200">
                    <span class="text-slate-500 block">Total Anggaran (RAB):</span>
                    <strong class="text-[#0B2A59] text-sm font-bold block truncate mt-1" x-text="formatRupiah(grandTotal > 0 ? grandTotal : usulanBiayaInput)"></strong>
                </div>
            </div>
        </div>

        <!-- Kotak Centang Pernyataan Pertanggungjawaban -->
        <div class="p-5 rounded-xl border border-slate-200 bg-white space-y-3">
            <label class="flex items-start gap-3 cursor-pointer min-h-[44px]">
                <input type="checkbox"
                       name="persetujuan_konfirmasi"
                       value="1"
                       x-model="persetujuan"
                       class="mt-1 w-5 h-5 rounded border-slate-300 text-[#0B2A59] focus:ring-[#0B2A59]">
                <span class="text-xs leading-5 text-slate-700">
                    <strong class="block text-slate-900 mb-1">Pernyataan Pertanggungjawaban Pengusul</strong>
                    Saya menyetujui seluruh ketentuan pengusulan yang berlaku di lingkungan P3M Politeknik Keselamatan Transportasi Jalan, menyatakan kebenaran data personalia dan rencana anggaran yang diajukan, serta bersedia mematuhi kode etik akademik.
                </span>
            </label>

            @error('persetujuan_konfirmasi')
                <p class="text-xs text-rose-700 font-medium leading-4">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Bilah Aksi Langkah 5 -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <button type="button" @click="step = 4"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Sebelumnya</span>
        </button>

        <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
            <button type="submit" name="action_type" value="draft" formnovalidate
                    class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Simpan Draf
            </button>

            <button type="submit" name="action_type" value="diajukan" :disabled="!persetujuan"
                    :class="persetujuan ? 'bg-[#0B2A59] hover:bg-blue-900 text-white shadow-sm' : 'bg-slate-200 text-slate-500 cursor-not-allowed'"
                    class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-6 py-2 rounded-xl text-xs font-bold transition-colors leading-4">
                Kirim Proposal
            </button>
        </div>
    </div>
</div>
