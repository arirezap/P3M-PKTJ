<div x-show="step === 2" x-cloak class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-[#0B2A59] leading-6">2. Anggota Tim Pengusul</h2>
            <p class="text-xs text-slate-500 leading-4 mt-1">Ketua pengusul otomatis terisi dari akun Anda. Cari dosen internal PKTJ dari direktori atau tambahkan dosen eksternal dan taruna PKTJ.</p>
        </div>

        <!-- Ketua Pengusul (Otomatis) -->
        <div class="p-4 rounded-xl bg-blue-50/50 border border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="space-y-1">
                <div class="font-bold text-[#0B2A59]">Ketua Pengusul (Otomatis dari Akun Masuk)</div>
                <div class="text-sm font-bold text-slate-900">{{ $user->name }}</div>
                <div class="text-slate-600">
                    NIDN: <strong>{{ $user->nidn_nip ?? '-' }}</strong>
                    @if($user->nip_nik)
                        &bull; NIP/NIK: <strong>{{ $user->nip_nik }}</strong>
                    @endif
                    @if($user->jabatan_fungsional)
                        &bull; Jabatan: <strong>{{ $user->jabatan_fungsional }}</strong>
                    @endif
                    &bull; Prodi: <strong>{{ $user->prodi ? $user->prodiLabel() : 'PKTJ' }}</strong>
                </div>
            </div>
            <span class="px-3 py-1 rounded-lg text-xs font-bold bg-[#0B2A59] text-white self-start sm:self-center">Ketua</span>
        </div>

        <!-- 1) Anggota Dosen Internal PKTJ dengan Pencarian Direktori -->
        <div class="space-y-4 pt-2 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-800 leading-5">1) Anggota Dosen Internal PKTJ</h3>
                <span class="text-xs text-slate-500">Data NIDN, NIP/NIK, Jabatan Fungsional, dan Prodi terisi otomatis</span>
            </div>

            <!-- Kotak Pencarian Direktori Dosen PKTJ -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                <label for="search_dosen_directory" class="block text-xs font-bold text-slate-700 leading-4">
                    Cari &amp; Tambah Dosen Internal PKTJ (Nama / NIDN / Prodi)
                </label>
                <input type="text"
                       id="search_dosen_directory"
                       x-model="dosenSearch"
                       placeholder="Ketik nama dosen, NIDN, atau kode prodi (D4 RSTJ / D4 TRO / D3 TO)..."
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 max-h-56 overflow-y-auto">
                    <template x-for="d in filteredDosenDirectory" :key="d.id">
                        <div class="p-3 rounded-xl bg-white border border-slate-200 flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 truncate" x-text="d.name"></div>
                                <div class="text-slate-500 truncate" x-text="(d.nidn_nip || '-') + ' • ' + d.prodi_kode + ' • ' + d.jabatan_fungsional"></div>
                            </div>
                            <button type="button"
                                    @click="addInternalDosenFromDirectory(d)"
                                    :disabled="isDosenAdded(d)"
                                    :class="isDosenAdded(d) ? 'bg-emerald-50 text-emerald-800 border-emerald-200 cursor-default' : 'bg-[#0B2A59] hover:bg-blue-900 text-white border-[#0B2A59]'"
                                    class="min-h-[44px] px-3 py-2 rounded-lg border text-xs font-semibold flex-shrink-0 transition-colors">
                                <span x-text="isDosenAdded(d) ? 'Sudah Ditambahkan' : 'Tambah'"></span>
                            </button>
                        </div>
                    </template>
                    <template x-if="filteredDosenDirectory.length === 0">
                        <div class="md:col-span-2 p-3 text-xs text-slate-500 text-center bg-white rounded-xl border border-dashed border-slate-200">
                            Tidak ada dosen internal yang cocok dengan kata kunci pencarian.
                        </div>
                    </template>
                </div>
            </div>

            <!-- Daftar Anggota Internal Terpilih -->
            <template x-for="m in internalMembers" :key="m.globalIndex">
                <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-slate-900 text-sm" x-text="m.nama || 'Anggota Dosen Internal'"></strong>
                        <button type="button" @click="removeMember(m.globalIndex)"
                                class="min-h-[44px] px-3 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100">
                            Hapus
                        </button>
                    </div>
                    <input type="hidden" :name="`members[${m.globalIndex}][nama]`" x-model="members[m.globalIndex].nama">
                    <input type="hidden" :name="`members[${m.globalIndex}][peran]`" x-model="members[m.globalIndex].peran">
                    <input type="hidden" :name="`members[${m.globalIndex}][kategori_anggota]`" value="internal">
                    <input type="hidden" :name="`members[${m.globalIndex}][asal_instansi]`" x-model="members[m.globalIndex].asal_instansi">
                    <input type="hidden" :name="`members[${m.globalIndex}][negara]`" value="Indonesia">
                    <input type="hidden" :name="`members[${m.globalIndex}][status_anggota]`" value="Dosen Internal PKTJ">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <span class="text-slate-500 block mb-1">NIDN</span>
                            <input type="text" :name="`members[${m.globalIndex}][nidn_nim]`" x-model="members[m.globalIndex].nidn_nim" readonly
                                   class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs">
                        </div>
                        <div>
                            <span class="text-slate-500 block mb-1">NIP/NIK</span>
                            <input type="text" :name="`members[${m.globalIndex}][nip_nik]`" x-model="members[m.globalIndex].nip_nik" readonly
                                   class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs">
                        </div>
                        <div>
                            <span class="text-slate-500 block mb-1">Jabatan Fungsional</span>
                            <input type="text" :name="`members[${m.globalIndex}][jabatan_fungsional]`" x-model="members[m.globalIndex].jabatan_fungsional"
                                   class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                        </div>
                        <div>
                            <span class="text-slate-500 block mb-1">Prodi Homebase</span>
                            <input type="text" :name="`members[${m.globalIndex}][prodi]`" x-model="members[m.globalIndex].prodi" readonly
                                   class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs">
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- 2) Anggota Dosen Eksternal -->
        <div class="space-y-3 pt-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-800 leading-5">2) Anggota Dosen Eksternal (Opsional)</h3>
                <button type="button" @click="addMember('eksternal')"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 border border-blue-200 self-start sm:self-auto">
                    + Tambah Dosen Eksternal
                </button>
            </div>

            <template x-for="m in externalMembers" :key="m.globalIndex">
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-slate-700">Dosen Eksternal</span>
                        <button type="button" @click="removeMember(m.globalIndex)"
                                class="min-h-[44px] px-3 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100">
                            Hapus
                        </button>
                    </div>
                    <input type="hidden" :name="`members[${m.globalIndex}][peran]`" value="dosen_anggota">
                    <input type="hidden" :name="`members[${m.globalIndex}][kategori_anggota]`" value="eksternal">
                    <input type="hidden" :name="`members[${m.globalIndex}][status_anggota]`" value="Dosen Eksternal">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        <input type="text" :name="`members[${m.globalIndex}][nip_nik]`" x-model="members[m.globalIndex].nip_nik" placeholder="NIP/NIK"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                        <input type="text" :name="`members[${m.globalIndex}][nama]`" x-model="members[m.globalIndex].nama" placeholder="Nama Lengkap & Gelar"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                        <input type="text" :name="`members[${m.globalIndex}][asal_instansi]`" x-model="members[m.globalIndex].asal_instansi" placeholder="Asal Instansi/Institusi"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                        <input type="text" :name="`members[${m.globalIndex}][fakultas_prodi]`" x-model="members[m.globalIndex].fakultas_prodi" placeholder="Fakultas/Prodi"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                        <input type="text" :name="`members[${m.globalIndex}][negara]`" x-model="members[m.globalIndex].negara" placeholder="Negara"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                    </div>
                </div>
            </template>
        </div>

        <!-- 3) Anggota Taruna / Mahasiswa PKTJ -->
        <div class="space-y-3 pt-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-800 leading-5">3) Anggota Taruna / Mahasiswa PKTJ (Opsional)</h3>
                <button type="button" @click="addMember('taruna')"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 border border-blue-200 self-start sm:self-auto">
                    + Tambah Taruna / Mahasiswa
                </button>
            </div>

            <template x-for="m in tarunaMembers" :key="m.globalIndex">
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-slate-700">Taruna / Mahasiswa PKTJ</span>
                        <button type="button" @click="removeMember(m.globalIndex)"
                                class="min-h-[44px] px-3 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100">
                            Hapus
                        </button>
                    </div>
                    <input type="hidden" :name="`members[${m.globalIndex}][peran]`" value="mahasiswa">
                    <input type="hidden" :name="`members[${m.globalIndex}][kategori_anggota]`" value="taruna">
                    <input type="hidden" :name="`members[${m.globalIndex}][asal_instansi]`" value="Politeknik Keselamatan Transportasi Jalan">
                    <input type="hidden" :name="`members[${m.globalIndex}][status_anggota]`" value="Taruna PKTJ">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <input type="text" :name="`members[${m.globalIndex}][nidn_nim]`" x-model="members[m.globalIndex].nidn_nim" placeholder="Notar"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                        <input type="text" :name="`members[${m.globalIndex}][nama]`" x-model="members[m.globalIndex].nama" placeholder="Nama Taruna / Mahasiswa"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                        <select :name="`members[${m.globalIndex}][prodi]`" x-model="members[m.globalIndex].prodi"
                                class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                            <option value="">Pilih Prodi PKTJ</option>
                            <option value="D4 RSTJ">D4 RSTJ - Rekayasa Sistem Transportasi Jalan</option>
                            <option value="D4 TRO">D4 TRO - Teknologi Rekayasa Otomotif</option>
                            <option value="D3 TO">D3 TO - Teknologi Otomotif</option>
                        </select>
                        <input type="text" :name="`members[${m.globalIndex}][angkatan]`" x-model="members[m.globalIndex].angkatan" placeholder="Angkatan (mis. 2024)"
                               class="min-h-[44px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Bilah Aksi Langkah 2 -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <button type="button" @click="step = 1"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Sebelumnya</span>
            </button>
            <button type="submit" name="action_type" value="draft" formnovalidate
                    class="flex-1 sm:flex-none inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Simpan Draf
            </button>
        </div>
        <button type="button" @click="step = 3"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
            <span>Lanjut: Berkas &amp; Luaran</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </div>
</div>
