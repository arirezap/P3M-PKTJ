@php
    $isEdit = $proposal !== null;
    $defaultJenis = old('jenis', $proposal?->jenis ?? 'penelitian');
    $defaultSkema = old('skema', $proposal?->skema ?? 'Penelitian Terapan Vokasi Keselamatan Transportasi');
    $defaultSumberDana = old('sumber_dana', $proposal?->sumber_dana ?? 'DIPA PKTJ');
    $defaultMitraWajib = old('mitra_wajib', ($proposal?->mitra_wajib ?? false) ? '1' : '0');
    $defaultPersetujuan = (bool) old('persetujuan_konfirmasi', $proposal?->persetujuan_konfirmasi ?? false);

    $initialMembers = old('members');
    if ($initialMembers === null && $proposal) {
        $initialMembers = $proposal->members->map(fn ($m) => [
            'nama' => $m->nama,
            'peran' => $m->peran,
            'kategori_anggota' => $m->kategori_anggota ?? ($m->peran === 'mahasiswa' ? 'taruna' : 'internal'),
            'asal_instansi' => $m->asal_instansi ?? '',
            'negara' => $m->negara ?? 'Indonesia',
            'nidn_nim' => $m->nidn_nim ?? '',
            'nip_nik' => $m->nip_nik ?? '',
            'jabatan_fungsional' => $m->jabatan_fungsional ?? '',
            'prodi' => $m->prodi ?? '',
            'fakultas_prodi' => $m->fakultas_prodi ?? '',
            'angkatan' => $m->angkatan ?? '',
            'status_anggota' => $m->status_anggota ?? '',
            'tugas' => $m->tugas ?? '',
        ])->values()->all();
    }

    $initialLuaran = old('luaran_target');
    if ($initialLuaran === null && $proposal && ! empty($proposal->luaran_target)) {
        $initialLuaran = $proposal->luaran_target;
    }
    if ($initialLuaran === null) {
        $initialLuaran = \App\Models\Proposal::defaultLuaranForScheme($defaultSkema, $defaultJenis);
    }

    $initialBudgets = old('budgets');
    if ($initialBudgets === null && $proposal) {
        $initialBudgets = $proposal->budgets->map(fn ($b) => [
            'kategori_belanja' => $b->kategori_belanja,
            'tahun_ke' => (int) ($b->tahun_ke ?? 1),
            'uraian' => $b->uraian,
            'detail_item' => $b->detail_item ?? ($b->satuan ?? ''),
            'penggunaan' => $b->penggunaan ?? '',
            'volume' => (float) ($b->volume ?? 1),
            'satuan' => $b->satuan ?? 'Paket',
            'harga_satuan' => (float) ($b->harga_satuan ?? 0),
        ])->values()->all();
    }

    $initialJadwal = old('jadwal_kegiatan');
    if ($initialJadwal === null && $proposal && ! empty($proposal->jadwal_kegiatan)) {
        $initialJadwal = $proposal->jadwal_kegiatan;
    }

    $collabOptions = $activeCollaborations->map(fn ($c) => [
        'id' => $c->id,
        'nama' => $c->nama_mitra,
        'nomor' => $c->nomor_mou_pks,
        'tahun' => $c->tahun,
    ])->values()->all();
@endphp

<div class="space-y-6"
     @keydown.escape.window="showRabModal = false; showJadwalModal = false"
     x-data="{
        step: 1,
        totalSteps: 5,
        jenis: @js($defaultJenis),
        schemeCatalog: @js($schemeCatalog),
        skema: @js($defaultSkema),
        sumberDana: @js($defaultSumberDana),
        mitraWajib: @js((string) $defaultMitraWajib),
        persetujuan: @js($defaultPersetujuan),
        lamaKegiatanTahun: {{ (int) old('lama_kegiatan_tahun', $proposal?->lama_kegiatan_tahun ?? 1) }},
        usulanBiayaInput: {{ (float) old('usulan_biaya', $proposal?->total_anggaran ?? 0) }},

        get skemaListPenelitian() {
            return Object.keys(this.schemeCatalog).filter(k => this.schemeCatalog[k].jenis === 'penelitian');
        },
        get skemaListPengabdian() {
            return Object.keys(this.schemeCatalog).filter(k => this.schemeCatalog[k].jenis === 'pengabdian');
        },
        onJenisChange() {
            const list = this.jenis === 'pengabdian' ? this.skemaListPengabdian : this.skemaListPenelitian;
            if (list.length > 0 && !list.includes(this.skema)) {
                this.skema = list[0];
            }
            this.applySchemeDefaults(this.skema, true);
        },
        applySchemeDefaults(selectedSkema, updateLuaran = false) {
            const cfg = this.schemeCatalog[selectedSkema];
            if (!cfg) return;
            this.sumberDana = cfg.default_sumber_dana || 'DIPA PKTJ';
            this.mitraWajib = cfg.mitra_wajib ? '1' : '0';
            if (updateLuaran && Array.isArray(cfg.luaran_wajib)) {
                this.luaran = cfg.luaran_wajib.map(item => ({ ...item }));
            }
        },

        // Langkah 2: Anggota Tim & Direktori Dosen PKTJ
        dosenDirectory: @js($dosenDirectory),
        dosenSearch: '',
        members: @js(array_values($initialMembers ?? [])),
        get filteredDosenDirectory() {
            const q = this.dosenSearch.trim().toLowerCase();
            if (!q) return this.dosenDirectory.slice(0, 8);
            return this.dosenDirectory.filter(d =>
                (d.name || '').toLowerCase().includes(q) ||
                (d.nidn_nip || '').toLowerCase().includes(q) ||
                (d.nip_nik || '').toLowerCase().includes(q) ||
                (d.jabatan_fungsional || '').toLowerCase().includes(q) ||
                (d.prodi_kode || '').toLowerCase().includes(q) ||
                (d.prodi_label || '').toLowerCase().includes(q)
            ).slice(0, 10);
        },
        get internalMembers() {
            return this.members.map((m, idx) => ({ ...m, globalIndex: idx })).filter(m => m.kategori_anggota === 'internal');
        },
        get externalMembers() {
            return this.members.map((m, idx) => ({ ...m, globalIndex: idx })).filter(m => m.kategori_anggota === 'eksternal');
        },
        get tarunaMembers() {
            return this.members.map((m, idx) => ({ ...m, globalIndex: idx })).filter(m => m.kategori_anggota === 'taruna');
        },
        isDosenAdded(dosen) {
            return this.members.some(m =>
                m.kategori_anggota === 'internal' &&
                ((dosen.nidn_nip && m.nidn_nim === dosen.nidn_nip) || m.nama === dosen.name)
            );
        },
        addInternalDosenFromDirectory(dosen) {
            if (this.isDosenAdded(dosen)) return;
            this.members.push({
                nama: dosen.name || '',
                peran: 'dosen_anggota',
                kategori_anggota: 'internal',
                asal_instansi: 'Politeknik Keselamatan Transportasi Jalan',
                negara: 'Indonesia',
                nidn_nim: dosen.nidn_nip || '',
                nip_nik: dosen.nip_nik || dosen.nidn_nip || '',
                jabatan_fungsional: dosen.jabatan_fungsional || 'Tenaga Pengajar',
                prodi: dosen.prodi_label || dosen.prodi_kode || 'PKTJ',
                fakultas_prodi: '',
                angkatan: '',
                status_anggota: 'Dosen Internal PKTJ',
                tugas: ''
            });
            this.dosenSearch = '';
        },
        addMember(kategori = 'internal') {
            const peran = (kategori === 'taruna') ? 'mahasiswa' : 'dosen_anggota';
            const instansi = (kategori === 'eksternal') ? '' : 'Politeknik Keselamatan Transportasi Jalan';
            const status = (kategori === 'internal') ? 'Dosen Internal PKTJ' : ((kategori === 'eksternal') ? 'Dosen Eksternal' : 'Taruna PKTJ');
            this.members.push({
                nama: '',
                peran: peran,
                kategori_anggota: kategori,
                asal_instansi: instansi,
                negara: 'Indonesia',
                nidn_nim: '',
                nip_nik: '',
                jabatan_fungsional: (kategori === 'internal') ? 'Tenaga Pendidik' : '',
                prodi: '',
                fakultas_prodi: '',
                angkatan: '',
                status_anggota: status,
                tugas: ''
            });
        },
        removeMember(index) {
            this.members.splice(index, 1);
        },

        // Langkah 3: Berkas Proposal & Luaran Target
        selectedFileName: '',
        selectedFileSize: '',
        handleProposalFile(event) {
            const file = event.target.files[0];
            if (file) {
                this.selectedFileName = file.name;
                this.selectedFileSize = file.size > 1024 * 1024
                    ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                    : (file.size / 1024).toFixed(1) + ' KB';
                const inputKeterangan = document.getElementById('nama_berkas_proposal_input');
                if (inputKeterangan && !inputKeterangan.value) {
                    inputKeterangan.value = file.name;
                }
            } else {
                this.selectedFileName = '';
                this.selectedFileSize = '';
            }
        },
        luaran: @js(array_values($initialLuaran ?? [])),
        addLuaran() {
            this.luaran.push({
                jenis: 'Jurnal Nasional',
                keterangan: '',
                kategori_status: 'tambahan'
            });
        },
        removeLuaran(idx) {
            this.luaran.splice(idx, 1);
        },

        // Langkah 4: RAB & Jadwal Kegiatan
        budgets: @js(array_values($initialBudgets ?? [])),
        showRabModal: false,
        editingRabIndex: null,
        rabForm: {
            kategori_belanja: 'bahan_habis_pakai',
            tahun_ke: 1,
            uraian: '',
            detail_item: '',
            penggunaan: '',
            volume: 1,
            satuan: 'Unit',
            harga_satuan: 0
        },
        openAddRabModal() {
            this.editingRabIndex = null;
            this.rabForm = {
                kategori_belanja: 'bahan_habis_pakai',
                tahun_ke: 1,
                uraian: '',
                detail_item: '',
                penggunaan: '',
                volume: 1,
                satuan: 'Unit',
                harga_satuan: 0
            };
            this.showRabModal = true;
        },
        openEditRabModal(idx) {
            this.editingRabIndex = idx;
            const b = this.budgets[idx];
            this.rabForm = {
                kategori_belanja: b.kategori_belanja,
                tahun_ke: b.tahun_ke || 1,
                uraian: b.uraian || '',
                detail_item: b.detail_item || '',
                penggunaan: b.penggunaan || '',
                volume: b.volume || 1,
                satuan: b.satuan || 'Unit',
                harga_satuan: b.harga_satuan || 0
            };
            this.showRabModal = true;
        },
        saveRabModal() {
            if (!this.rabForm.uraian || !this.rabForm.uraian.trim()) {
                alert('Nama item belanja wajib diisi.');
                return;
            }
            const item = {
                kategori_belanja: this.rabForm.kategori_belanja,
                tahun_ke: parseInt(this.rabForm.tahun_ke) || 1,
                uraian: this.rabForm.uraian.trim(),
                detail_item: (this.rabForm.detail_item || '').trim() || (this.rabForm.satuan || 'Paket'),
                penggunaan: (this.rabForm.penggunaan || '').trim(),
                volume: parseFloat(this.rabForm.volume) || 1,
                satuan: (this.rabForm.satuan || '').trim() || 'Paket',
                harga_satuan: parseFloat(this.rabForm.harga_satuan) || 0
            };
            if (this.editingRabIndex !== null) {
                this.budgets[this.editingRabIndex] = item;
            } else {
                this.budgets.push(item);
            }
            this.showRabModal = false;
            this.syncUsulanBiaya();
        },
        removeBudget(index) {
            this.budgets.splice(index, 1);
            this.syncUsulanBiaya();
        },
        syncUsulanBiaya() {
            if (this.budgets.length > 0) {
                this.usulanBiayaInput = this.grandTotal;
            }
        },
        get grandTotal() {
            return this.budgets.reduce((sum, item) => {
                const vol = parseFloat(item.volume) || 1;
                const price = parseFloat(item.harga_satuan) || 0;
                return sum + (vol * price);
            }, 0);
        },
        get activeSchemePlafon() {
            const cfg = this.schemeCatalog[this.skema];
            if (!cfg || cfg.plafon_anggaran === null || cfg.plafon_anggaran === undefined) return null;
            const val = parseFloat(cfg.plafon_anggaran);
            return (!isNaN(val) && val > 0) ? val : null;
        },
        get effectiveBudgetTotal() {
            return this.budgets.length > 0 ? this.grandTotal : (parseFloat(this.usulanBiayaInput) || 0);
        },
        get isOverBudgetCeiling() {
            return this.activeSchemePlafon !== null && this.effectiveBudgetTotal > this.activeSchemePlafon;
        },
        getCategoryTotal(catKey) {
            return this.budgets
                .filter(b => b.kategori_belanja === catKey)
                .reduce((sum, item) => sum + ((parseFloat(item.volume) || 1) * (parseFloat(item.harga_satuan) || 0)), 0);
        },
        getKategoriLabel(val) {
            const labels = @js($kategoriBelanja);
            return labels[val] || val;
        },
        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num || 0);
        },

        jadwal: @js(array_values($initialJadwal ?? [])),
        showJadwalModal: false,
        editingJadwalIndex: null,
        jadwalForm: {
            tahun: 1,
            nama_kegiatan: '',
            tanggal_mulai: '',
            tanggal_selesai: ''
        },
        openAddJadwalModal() {
            this.editingJadwalIndex = null;
            this.jadwalForm = { tahun: 1, nama_kegiatan: '', tanggal_mulai: '', tanggal_selesai: '' };
            this.showJadwalModal = true;
        },
        openEditJadwalModal(idx) {
            this.editingJadwalIndex = idx;
            const j = this.jadwal[idx];
            this.jadwalForm = {
                tahun: j.tahun || 1,
                nama_kegiatan: j.nama_kegiatan || '',
                tanggal_mulai: j.tanggal_mulai || '',
                tanggal_selesai: j.tanggal_selesai || ''
            };
            this.showJadwalModal = true;
        },
        saveJadwalModal() {
            if (!this.jadwalForm.nama_kegiatan || !this.jadwalForm.nama_kegiatan.trim()) {
                alert('Nama kegiatan jadwal wajib diisi.');
                return;
            }
            if (this.jadwalForm.tanggal_mulai && this.jadwalForm.tanggal_selesai && this.jadwalForm.tanggal_selesai < this.jadwalForm.tanggal_mulai) {
                alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
                return;
            }
            const item = {
                tahun: parseInt(this.jadwalForm.tahun) || 1,
                nama_kegiatan: this.jadwalForm.nama_kegiatan.trim(),
                tanggal_mulai: this.jadwalForm.tanggal_mulai,
                tanggal_selesai: this.jadwalForm.tanggal_selesai
            };
            if (this.editingJadwalIndex !== null) {
                this.jadwal[this.editingJadwalIndex] = item;
            } else {
                this.jadwal.push(item);
            }
            this.showJadwalModal = false;
        },
        removeJadwal(idx) {
            this.jadwal.splice(idx, 1);
        },
        formatTanggalIndo(dateStr) {
            if (!dateStr) return '-';
            const parts = dateStr.split('-');
            if (parts.length !== 3) return dateStr;
            return `${parts[2]}/${parts[1]}/${parts[0]}`;
        },

        // Langkah 5: Mitra & Konfirmasi
        collabId: @js((string) old('collaboration_id', $proposal?->collaboration_id ?? '')),
        collabs: @js($collabOptions),
        onCollabSelect(val) {
            this.collabId = val;
            const found = this.collabs.find(c => String(c.id) === String(val));
            if (found) {
                const nameInput = document.getElementById('proposal_input_nama_mitra');
                if (nameInput) nameInput.value = found.nama;
            }
        }
    }">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Beranda</a>
                <span>/</span>
                <a href="{{ route('dosen.activities.index') }}" class="hover:text-[#0B2A59] hover:underline">Usulan &amp; Kegiatan Saya</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $isEdit ? 'Ubah Usulan: ' . $proposal->kode_usulan : 'Pengajuan Proposal Baru' }}</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0B2A59] leading-8 mt-1">
                {{ $isEdit ? 'Ubah Usulan Proposal: ' . $proposal->kode_usulan : 'Formulir Pengajuan Proposal Usulan' }}
            </h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">
                Lengkapi 5 langkah berurutan berikut. Anda dapat menyimpan draf kemajuan kapan saja dari setiap langkah.
            </p>
        </div>

        <a href="{{ $isEdit ? route('dosen.proposals.show', $proposal) : route('dosen.activities.index') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    <!-- Alert Galat Validasi -->
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs leading-5 space-y-1">
            <div class="font-bold">Terdapat isian yang perlu diperbaiki:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs leading-5 font-medium">
            {{ session('error') }}
        </div>
    @endif

    <!-- Indikator Navigasi 5 Langkah -->
    <div class="bg-white border border-slate-200 rounded-2xl p-3 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
            @php
                $stepNavs = [
                    1 => '1. Identitas & Skema',
                    2 => '2. Anggota Tim',
                    3 => '3. Berkas & Luaran',
                    4 => '4. RAB & Jadwal',
                    5 => '5. Mitra & Kirim',
                ];
            @endphp
            @foreach($stepNavs as $sNum => $sLabel)
                <button type="button"
                        @click="step = {{ $sNum }}"
                        :class="step === {{ $sNum }} ? 'bg-[#0B2A59] text-white border-[#0B2A59]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                        class="min-h-[44px] px-3 py-2 rounded-xl border text-xs font-bold text-left transition-colors flex items-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                    <span :class="step === {{ $sNum }} ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'"
                          class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">
                        {{ $sNum }}
                    </span>
                    <span class="truncate">{{ preg_replace('/^\d+\.\s*/', '', $sLabel) }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Formulir Utama 5 Langkah -->
    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        @include('dosen.proposals.partials.step-1-identitas')
        @include('dosen.proposals.partials.step-2-anggota')
        @include('dosen.proposals.partials.step-3-berkas-luaran')
        @include('dosen.proposals.partials.step-4-rab-jadwal')
        @include('dosen.proposals.partials.step-5-konfirmasi')
    </form>
</div>
