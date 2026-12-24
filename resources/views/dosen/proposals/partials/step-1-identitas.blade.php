<div x-show="step === 1" class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-[#0B2A59] leading-6">1. Identitas Usulan &amp; Skema Kegiatan</h2>
            <p class="text-xs text-slate-500 leading-4 mt-1">Pilih jenis kegiatan, skema pendanaan, program studi, dan uraikan identitas utama usulan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Jenis Kegiatan -->
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Jenis Kegiatan <span class="text-rose-600">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="min-h-[44px] p-4 rounded-xl border cursor-pointer transition-colors flex items-center gap-3"
                           :class="jenis === 'penelitian' ? 'border-[#0B2A59] bg-blue-50/50 ring-1 ring-[#0B2A59]' : 'border-slate-200 hover:bg-slate-50'">
                        <input type="radio" name="jenis" value="penelitian" x-model="jenis" @change="onJenisChange()" class="text-[#0B2A59] focus:ring-[#0B2A59]">
                        <div>
                            <div class="text-xs font-bold text-slate-900">Penelitian</div>
                            <div class="text-xs text-slate-500">Riset terapan, dasar, atau kerjasama industri</div>
                        </div>
                    </label>
                    <label class="min-h-[44px] p-4 rounded-xl border cursor-pointer transition-colors flex items-center gap-3"
                           :class="jenis === 'pengabdian' ? 'border-[#0B2A59] bg-blue-50/50 ring-1 ring-[#0B2A59]' : 'border-slate-200 hover:bg-slate-50'">
                        <input type="radio" name="jenis" value="pengabdian" x-model="jenis" @change="onJenisChange()" class="text-[#0B2A59] focus:ring-[#0B2A59]">
                        <div>
                            <div class="text-xs font-bold text-slate-900">Pengabdian kepada Masyarakat (PKM)</div>
                            <div class="text-xs text-slate-500">Pemberdayaan mitra dan penerapan teknologi</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Skema Pendanaan -->
            <div class="sm:col-span-2">
                <label for="skema_select" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Skema Pendanaan <span class="text-rose-600">*</span>
                </label>
                <select id="skema_select"
                        name="skema"
                        x-model="skema"
                        @change="applySchemeDefaults($event.target.value, true)"
                        required
                        class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    <template x-for="item in (jenis === 'pengabdian' ? skemaListPengabdian : skemaListPenelitian)" :key="item">
                        <option :value="item" x-text="item" :selected="item === skema"></option>
                    </template>
                </select>
            </div>

            <!-- Sumber Dana -->
            <div>
                <label for="sumber_dana_select" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Sumber Dana
                </label>
                <select id="sumber_dana_select"
                        name="sumber_dana"
                        x-model="sumberDana"
                        class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    @foreach($fundingSources as $fs)
                        <option value="{{ $fs }}">{{ $fs }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tahun Anggaran -->
            <div>
                <label for="tahun_anggaran_select" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Tahun Anggaran <span class="text-rose-600">*</span>
                </label>
                <select id="tahun_anggaran_select"
                        name="tahun_anggaran"
                        required
                        class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    @foreach($tahunOptions as $yr)
                        <option value="{{ $yr }}" {{ (int) old('tahun_anggaran', $proposal?->tahun_anggaran ?? date('Y')) === $yr ? 'selected' : '' }}>
                            {{ $yr }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Program Studi Homebase -->
            <div>
                <label for="prodi_id_select" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Program Studi Homebase <span class="text-rose-600">*</span>
                </label>
                <select id="prodi_id_select"
                        name="prodi_id"
                        required
                        class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->id }}" {{ (int) old('prodi_id', $proposal?->prodi_id ?? $user->prodi_id) === $prodi->id ? 'selected' : '' }}>
                            {{ $prodi->jenjang }} {{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Lama Kegiatan -->
            <div>
                <label for="lama_kegiatan_select" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Lama Kegiatan (Tahun)
                </label>
                <select id="lama_kegiatan_select"
                        name="lama_kegiatan_tahun"
                        x-model="lamaKegiatanTahun"
                        class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    @for($t = 1; $t <= 3; $t++)
                        <option value="{{ $t }}">{{ $t }} Tahun</option>
                    @endfor
                </select>
            </div>

            <!-- Judul Usulan -->
            <div class="sm:col-span-2">
                <label for="judul_input" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Judul Usulan Kegiatan <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="judul_input"
                       name="judul"
                       value="{{ old('judul', $proposal?->judul) }}"
                       required
                       maxlength="500"
                       placeholder="Tuliskan judul kegiatan secara lengkap dan jelas"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
            </div>

            <!-- Ringkasan / Abstrak -->
            <div class="sm:col-span-2">
                <label for="abstrak_input" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Ringkasan / Abstrak Usulan (Maksimal 500 kata)
                </label>
                <textarea id="abstrak_input"
                          name="abstrak"
                          rows="4"
                          placeholder="Ringkasan latar belakang, metode, dan target luaran kegiatan..."
                          class="w-full p-4 border border-slate-300 rounded-xl text-xs leading-5 focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">{{ old('abstrak', $proposal?->abstrak) }}</textarea>
            </div>

            <!-- Kata Kunci -->
            <div>
                <label for="kata_kunci_input" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Kata Kunci
                </label>
                <input type="text"
                       id="kata_kunci_input"
                       name="kata_kunci"
                       value="{{ old('kata_kunci', $proposal?->kata_kunci) }}"
                       placeholder="Contoh: keselamatan jalan, sensor pengereman, vokasi"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
            </div>

            <!-- Bidang Fokus -->
            <div>
                <label for="bidang_fokus_input" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Bidang Fokus Prioritas
                </label>
                <input type="text"
                       id="bidang_fokus_input"
                       name="bidang_fokus"
                       value="{{ old('bidang_fokus', $proposal?->bidang_fokus ?? 'Keselamatan & Rekayasa Transportasi') }}"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
            </div>

            <!-- Topik Spesifik -->
            <div>
                <label for="topik_kegiatan_input" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Topik Spesifik Kegiatan
                </label>
                <input type="text"
                       id="topik_kegiatan_input"
                       name="topik_kegiatan"
                       value="{{ old('topik_kegiatan', $proposal?->topik_kegiatan) }}"
                       placeholder="Sub-topik kajian atau sasaran pengabdian"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
            </div>

            <!-- Lokasi Pelaksanaan -->
            <div>
                <label for="lokasi_kegiatan_input" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Lokasi / Lokus Pelaksanaan
                </label>
                <input type="text"
                       id="lokasi_kegiatan_input"
                       name="lokasi_kegiatan"
                       value="{{ old('lokasi_kegiatan', $proposal?->lokasi_kegiatan ?? 'PKTJ Tegal') }}"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
            </div>

            <!-- Estimasi Usulan Biaya -->
            <div class="sm:col-span-2">
                <label for="usulan_biaya_input" class="block text-xs font-bold text-slate-700 mb-2 leading-4">
                    Estimasi Usulan Biaya (Rp)
                </label>
                <input type="number"
                       id="usulan_biaya_input"
                       name="usulan_biaya"
                       x-model="usulanBiayaInput"
                       min="0"
                       step="1000"
                       class="w-full min-h-[44px] px-4 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                <p class="text-xs text-slate-500 mt-1 leading-4">
                    Total biaya akan otomatis mengikuti rincian RAB saat Anda mengisi item RAB pada Langkah 4.
                </p>
            </div>
        </div>

        <!-- Ringkasan Rekening Penerima Dana dari Profil Dosen -->
        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
            <div class="space-y-1">
                <span class="font-bold text-[#0B2A59] block leading-4">Rekening Penerima Dana Hibah (Otomatis dari Profil Dosen)</span>
                @if($user->hasBankAccount())
                    <div class="text-slate-700 leading-5">
                        <strong>{{ $user->bank_nama }}</strong> &bull;
                        <span class="font-mono font-semibold text-slate-900">{{ $user->bank_rekening }}</span> &bull;
                        <span>a.n. {{ $user->resolvedBankPemilik() }}</span>
                    </div>
                @else
                    <p class="text-amber-800 leading-4">
                        Rekening bank belum dilengkapi di Profil Dosen. Anda dapat mengisinya sekali di menu <strong>Profil &amp; Rekening</strong> tanpa perlu mengulang per proposal.
                    </p>
                @endif
            </div>
            <a href="{{ route('dosen.profile.edit') }}" target="_blank"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-[#0B2A59] font-semibold leading-4 whitespace-nowrap">
                Kelola Rekening di Profil
            </a>
        </div>
    </div>

    <!-- Bilah Aksi Langkah 1 -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <button type="submit" name="action_type" value="draft" formnovalidate
                class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
            Simpan Draf
        </button>
        <button type="button" @click="step = 2"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
            <span>Lanjut: Anggota Tim</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </div>
</div>
