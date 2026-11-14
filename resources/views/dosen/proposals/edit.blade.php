@extends('layouts.dashboard')

@section('title', 'Ubah Usulan: ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Dosen & Pengusul')

@section('content')
<div class="space-y-6" x-data="{
    step: 1,
    totalSteps: 8,
    jenis: '{{ old('jenis', $proposal->jenis) }}',
    skemaListPenelitian: [
        'Penelitian Terapan Vokasi Keselamatan Transportasi',
        'Penelitian Dosen Pemula (PDP)',
        'Penelitian Unggulan Manajemen Rekayasa Lalu Lintas',
        'Penelitian Kerjasama Industri Otomotif'
    ],
    skemaListPengabdian: [
        'Pengabdian Kemitraan Masyarakat (PKM)',
        'Pemberdayaan Desa Binaan Vokasi Transportasi',
        'Sosialisasi & Edukasi Budaya Keselamatan Jalan'
    ],
    skema: '{{ old('skema', $proposal->skema) }}',
    lamaKegiatanTahun: {{ (int) old('lama_kegiatan_tahun', $proposal->lama_kegiatan_tahun ?? 1) }},
    usulanBiayaInput: {{ (float) old('usulan_biaya', $proposal->total_anggaran ?? 0) }},

    // Sub Menu 2: Anggota Tim Dinamis
    members: [
        @if(old('members'))
            @foreach(old('members') as $m)
                {
                    nama: '{{ addslashes($m['nama']) }}',
                    peran: '{{ $m['peran'] ?? 'dosen_anggota' }}',
                    kategori_anggota: '{{ $m['kategori_anggota'] ?? 'internal' }}',
                    asal_instansi: '{{ addslashes($m['asal_instansi'] ?? '') }}',
                    negara: '{{ addslashes($m['negara'] ?? 'Indonesia') }}',
                    nidn_nim: '{{ addslashes($m['nidn_nim'] ?? '') }}',
                    nip_nik: '{{ addslashes($m['nip_nik'] ?? '') }}',
                    jabatan_fungsional: '{{ addslashes($m['jabatan_fungsional'] ?? '') }}',
                    prodi: '{{ addslashes($m['prodi'] ?? '') }}',
                    fakultas_prodi: '{{ addslashes($m['fakultas_prodi'] ?? '') }}',
                    angkatan: '{{ addslashes($m['angkatan'] ?? '') }}',
                    status_anggota: '{{ addslashes($m['status_anggota'] ?? '') }}',
                    tugas: '{{ addslashes($m['tugas'] ?? '') }}'
                },
            @endforeach
        @else
            @foreach($proposal->members as $m)
                {
                    nama: '{{ addslashes($m->nama) }}',
                    peran: '{{ $m->peran }}',
                    kategori_anggota: '{{ $m->kategori_anggota ?? 'internal' }}',
                    asal_instansi: '{{ addslashes($m->asal_instansi ?? '') }}',
                    negara: '{{ addslashes($m->negara ?? 'Indonesia') }}',
                    nidn_nim: '{{ addslashes($m->nidn_nim ?? '') }}',
                    nip_nik: '{{ addslashes($m->nip_nik ?? '') }}',
                    jabatan_fungsional: '{{ addslashes($m->jabatan_fungsional ?? '') }}',
                    prodi: '{{ addslashes($m->prodi ?? '') }}',
                    fakultas_prodi: '{{ addslashes($m->fakultas_prodi ?? '') }}',
                    angkatan: '{{ addslashes($m->angkatan ?? '') }}',
                    status_anggota: '{{ addslashes($m->status_anggota ?? '') }}',
                    tugas: '{{ addslashes($m->tugas ?? '') }}'
                },
            @endforeach
        @endif
    ],
    get internalMembers() {
        return this.members.map((m, idx) => ({ ...m, globalIndex: idx })).filter(m => m.kategori_anggota === 'internal');
    },
    get externalMembers() {
        return this.members.map((m, idx) => ({ ...m, globalIndex: idx })).filter(m => m.kategori_anggota === 'eksternal');
    },
    get tarunaMembers() {
        return this.members.map((m, idx) => ({ ...m, globalIndex: idx })).filter(m => m.kategori_anggota === 'taruna');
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
    selectDosen(index, event) {
        const option = event.target.selectedOptions[0];
        if (option && option.value) {
            this.members[index].nama = option.dataset.name || '';
            this.members[index].nidn_nim = option.dataset.nidn || '';
            this.members[index].nip_nik = option.dataset.nip || option.dataset.nidn || '';
            this.members[index].kategori_anggota = 'internal';
            this.members[index].asal_instansi = 'Politeknik Keselamatan Transportasi Jalan';
            this.members[index].negara = 'Indonesia';
            this.members[index].prodi = option.dataset.prodi || '';
            this.members[index].jabatan_fungsional = option.dataset.fungsional || 'Tenaga Pendidik';
            this.members[index].status_anggota = 'Dosen Internal PKTJ';
        }
    },

    // Sub Menu 3: Atribut Usulan (Upload File Proposal)
    showUploadForm: false,
    selectedFileName: '',
    selectedFileSize: '',
    handleProposalFile(event) {
        const file = event.target.files[0];
        if (file) {
            this.selectedFileName = file.name;
            if (file.size > 1024 * 1024) {
                this.selectedFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            } else {
                this.selectedFileSize = (file.size / 1024).toFixed(1) + ' KB';
            }
            const inputKeterangan = document.getElementById('nama_berkas_proposal_edit_input');
            if (inputKeterangan && !inputKeterangan.value) {
                inputKeterangan.value = file.name;
            }
        } else {
            this.selectedFileName = '';
            this.selectedFileSize = '';
        }
    },

    // Sub Menu 4: Luaran & Target Dinamis
    luaran: [
        @if(old('luaran_target'))
            @foreach(old('luaran_target') as $l)
                {
                    jenis: '{{ addslashes($l['jenis']) }}',
                    keterangan: '{{ addslashes($l['keterangan'] ?? '') }}',
                    kategori_status: '{{ addslashes($l['kategori_status'] ?? 'tambahan') }}'
                },
            @endforeach
        @elseif(!empty($proposal->luaran_target))
            @foreach($proposal->luaran_target as $l)
                {
                    jenis: '{{ addslashes($l['jenis'] ?? 'Jurnal Nasional') }}',
                    keterangan: '{{ addslashes($l['keterangan'] ?? '') }}',
                    kategori_status: '{{ addslashes($l['kategori_status'] ?? 'tambahan') }}'
                },
            @endforeach
        @elseif($proposal->jenis === 'pengabdian')
            {
                jenis: 'Produk/Jasa',
                keterangan: 'Penerapan teknologi tepat guna atau purwarupa teruji bagi mitra sasaran',
                kategori_status: 'wajib'
            },
            {
                jenis: 'Jurnal Nasional',
                keterangan: 'Publikasi artikel pengabdian kepada masyarakat pada jurnal nasional atau media massa',
                kategori_status: 'wajib'
            }
        @else
            {
                jenis: 'Jurnal Nasional',
                keterangan: 'Artikel ilmiah pada jurnal nasional terakreditasi Sinta 2 / Sinta 3',
                kategori_status: 'wajib'
            },
            {
                jenis: 'HKI',
                keterangan: 'Pencatatan Hak Cipta perangkat lunak / paten sederhana / model panduan vokasi',
                kategori_status: 'wajib'
            }
        @endif
    ],
    addLuaran(jenis = 'Jurnal Nasional') {
        this.luaran.push({
            jenis: jenis,
            keterangan: '',
            kategori_status: 'tambahan'
        });
    },
    removeLuaran(index) {
        this.luaran.splice(index, 1);
    },

    // Sub Menu 5: Rencana Anggaran (RAB) Dinamis & Modal Form
    showBudgetModal: false,
    editingBudgetIndex: null,
    budgetForm: {
        kategori_belanja: 'honorarium',
        tahun_ke: 1,
        penggunaan: '',
        uraian: '',
        detail_item: '',
        volume: 1,
        satuan: '',
        harga_satuan: 0,
        total_harga: 0
    },
    openBudgetModal(index = null) {
        if (index !== null && this.budgets[index]) {
            this.editingBudgetIndex = index;
            const item = this.budgets[index];
            this.budgetForm = {
                kategori_belanja: item.kategori_belanja || 'honorarium',
                tahun_ke: item.tahun_ke || 1,
                penggunaan: item.penggunaan || '',
                uraian: item.uraian || '',
                detail_item: item.detail_item || item.satuan || '',
                volume: item.volume || 1,
                satuan: item.satuan || '',
                harga_satuan: item.harga_satuan || 0,
                total_harga: item.total_harga || ((parseFloat(item.volume) || 1) * (parseFloat(item.harga_satuan) || 0))
            };
        } else {
            this.editingBudgetIndex = null;
            this.budgetForm = {
                kategori_belanja: 'honorarium',
                tahun_ke: 1,
                penggunaan: '',
                uraian: '',
                detail_item: '',
                volume: 1,
                satuan: '',
                harga_satuan: 0,
                total_harga: 0
            };
        }
        this.showBudgetModal = true;
    },
    saveBudgetModal() {
        if (!this.budgetForm.uraian || !this.budgetForm.uraian.trim()) {
            alert('Silakan isikan nama item kebutuhan terlebih dahulu.');
            return;
        }
        const vol = parseFloat(this.budgetForm.volume) > 0 ? parseFloat(this.budgetForm.volume) : 1;
        const harga = parseFloat(this.budgetForm.harga_satuan) || 0;
        const total = vol * harga;
        const detail = (this.budgetForm.detail_item && this.budgetForm.detail_item.trim()) 
            ? this.budgetForm.detail_item.trim() 
            : ((this.budgetForm.satuan && this.budgetForm.satuan.trim()) ? this.budgetForm.satuan.trim() : 'Paket');

        const payload = {
            kategori_belanja: this.budgetForm.kategori_belanja,
            tahun_ke: parseInt(this.budgetForm.tahun_ke) || 1,
            penggunaan: (this.budgetForm.penggunaan || '').trim(),
            uraian: this.budgetForm.uraian.trim(),
            detail_item: detail,
            volume: vol,
            satuan: (this.budgetForm.satuan && this.budgetForm.satuan.trim()) ? this.budgetForm.satuan.trim() : detail,
            harga_satuan: harga,
            total_harga: total
        };

        if (this.editingBudgetIndex !== null) {
            this.budgets[this.editingBudgetIndex] = payload;
        } else {
            this.budgets.push(payload);
        }
        this.showBudgetModal = false;
    },
    budgets: [
        @if(old('budgets'))
            @foreach(old('budgets') as $b)
                {
                    kategori_belanja: '{{ $b['kategori_belanja'] }}',
                    tahun_ke: {{ (int) ($b['tahun_ke'] ?? 1) }},
                    penggunaan: '{{ addslashes($b['penggunaan'] ?? '') }}',
                    uraian: '{{ addslashes($b['uraian']) }}',
                    detail_item: '{{ addslashes($b['detail_item'] ?? ($b['satuan'] ?? '')) }}',
                    volume: {{ (float) ($b['volume'] ?? 1) }},
                    satuan: '{{ addslashes($b['satuan'] ?? '') }}',
                    harga_satuan: {{ (float) ($b['harga_satuan'] ?? 0) }},
                    total_harga: {{ (float) ($b['total_harga'] ?? ((float) ($b['volume'] ?? 1) * (float) ($b['harga_satuan'] ?? 0))) }}
                },
            @endforeach
        @elseif($proposal->budgets->isNotEmpty())
            @foreach($proposal->budgets as $b)
                {
                    kategori_belanja: '{{ $b->kategori_belanja }}',
                    tahun_ke: {{ (int) ($b->tahun_ke ?? 1) }},
                    penggunaan: '{{ addslashes($b->penggunaan ?? '') }}',
                    uraian: '{{ addslashes($b->uraian) }}',
                    detail_item: '{{ addslashes($b->detail_item ?? ($b->satuan ?? '')) }}',
                    volume: {{ (float) ($b->volume ?? 1) }},
                    satuan: '{{ addslashes($b->satuan ?? '') }}',
                    harga_satuan: {{ (float) ($b->harga_satuan ?? 0) }},
                    total_harga: {{ (float) ($b->total_harga ?? ((float) ($b->volume ?? 1) * (float) ($b->harga_satuan ?? 0))) }}
                },
            @endforeach
        @else
            {
                kategori_belanja: 'bahan_habis_pakai',
                tahun_ke: 1,
                penggunaan: 'Administrasi dan dokumentasi lapangan',
                uraian: 'Kertas HVS, Tinta & ATK Administrasi',
                detail_item: '1 Paket ATK',
                volume: 1,
                satuan: 'Paket',
                harga_satuan: 1500000,
                total_harga: 1500000
            },
            {
                kategori_belanja: 'perjalanan_lapangan',
                tahun_ke: 1,
                penggunaan: 'Survei dan observasi kondisi jalan',
                uraian: 'Survei dan Pengambilan Data Lapangan',
                detail_item: '2 Orang x 1 Hari',
                volume: 2,
                satuan: 'Hari',
                harga_satuan: 1200000,
                total_harga: 2400000
            }
        @endif
    ],
    removeBudget(index) {
        this.budgets.splice(index, 1);
    },
    calculateSubtotal(b) {
        const vol = parseFloat(b.volume) || 1;
        const harga = parseFloat(b.harga_satuan) || 0;
        return (parseFloat(b.total_harga) > 0) ? parseFloat(b.total_harga) : (vol * harga);
    },
    get grandTotal() {
        const rabTotal = this.budgets.reduce((total, b) => total + this.calculateSubtotal(b), 0);
        return rabTotal > 0 ? rabTotal : (parseFloat(this.usulanBiayaInput) || 0);
    },
    getKategoriBadge(kat) {
        switch(kat) {
            case 'honorarium': return { label: 'Honorarium', class: 'bg-amber-100 text-amber-900 border-amber-200' };
            case 'bahan_habis_pakai': return { label: 'Bahan Habis Pakai', class: 'bg-emerald-100 text-emerald-900 border-emerald-200' };
            case 'perjalanan_lapangan': return { label: 'Biaya Perjalanan', class: 'bg-sky-100 text-sky-900 border-sky-200' };
            case 'sewa_alat': return { label: 'Biaya Sewa', class: 'bg-purple-100 text-purple-900 border-purple-200' };
            case 'publikasi_diseminasi': return { label: 'Publikasi / HKI', class: 'bg-indigo-100 text-indigo-900 border-indigo-200' };
            default: return { label: 'Lainnya', class: 'bg-slate-100 text-slate-800 border-slate-200' };
        }
    },

    // Sub Menu 6: Jadwal Kegiatan Dinamis & Modal Dialog
    showJadwalModal: false,
    editingJadwalIndex: null,
    jadwalFormError: '',
    jadwalForm: {
        tahun: 1,
        nama_kegiatan: '',
        tanggal_mulai: '',
        tanggal_selesai: ''
    },
    jadwal: [
        @if(old('jadwal_kegiatan'))
            @foreach(old('jadwal_kegiatan') as $j)
                {
                    tahun: {{ (int) ($j['tahun'] ?? 1) }},
                    nama_kegiatan: '{{ addslashes($j['nama_kegiatan']) }}',
                    tanggal_mulai: '{{ $j['tanggal_mulai'] ?? '' }}',
                    tanggal_selesai: '{{ $j['tanggal_selesai'] ?? '' }}'
                },
            @endforeach
        @elseif(!empty($proposal->jadwal_kegiatan))
            @foreach($proposal->jadwal_kegiatan as $j)
                {
                    tahun: {{ (int) ($j['tahun'] ?? 1) }},
                    nama_kegiatan: '{{ addslashes($j['nama_kegiatan'] ?? '') }}',
                    tanggal_mulai: '{{ $j['tanggal_mulai'] ?? '' }}',
                    tanggal_selesai: '{{ $j['tanggal_selesai'] ?? '' }}'
                },
            @endforeach
        @endif
    ],
    openJadwalModal(index = null) {
        this.jadwalFormError = '';
        if (index !== null && this.jadwal[index]) {
            this.editingJadwalIndex = index;
            const item = this.jadwal[index];
            this.jadwalForm = {
                tahun: parseInt(item.tahun) || 1,
                nama_kegiatan: item.nama_kegiatan || '',
                tanggal_mulai: item.tanggal_mulai || '',
                tanggal_selesai: item.tanggal_selesai || ''
            };
        } else {
            this.editingJadwalIndex = null;
            this.jadwalForm = {
                tahun: 1,
                nama_kegiatan: '',
                tanggal_mulai: '',
                tanggal_selesai: ''
            };
        }
        this.showJadwalModal = true;
    },
    saveJadwalModal() {
        this.jadwalFormError = '';
        if (!this.jadwalForm.nama_kegiatan || !this.jadwalForm.nama_kegiatan.trim()) {
            this.jadwalFormError = 'Silakan isikan nama kegiatan terlebih dahulu.';
            return;
        }
        if (this.jadwalForm.tanggal_mulai && this.jadwalForm.tanggal_selesai) {
            if (this.jadwalForm.tanggal_selesai < this.jadwalForm.tanggal_mulai) {
                this.jadwalFormError = 'Tanggal selesai pada jadwal kegiatan tidak boleh lebih awal dari tanggal mulai.';
                return;
            }
        }

        const payload = {
            tahun: parseInt(this.jadwalForm.tahun) || 1,
            nama_kegiatan: this.jadwalForm.nama_kegiatan.trim(),
            tanggal_mulai: this.jadwalForm.tanggal_mulai || '',
            tanggal_selesai: this.jadwalForm.tanggal_selesai || ''
        };

        if (this.editingJadwalIndex !== null) {
            this.jadwal[this.editingJadwalIndex] = payload;
        } else {
            this.jadwal.push(payload);
        }
        this.showJadwalModal = false;
    },
    removeJadwal(index) {
        this.jadwal.splice(index, 1);
    },
    formatDateIndo(dateStr) {
        if (!dateStr) return '-';
        const parts = dateStr.split('-');
        if (parts.length === 3) {
            return parts[2] + '/' + parts[1] + '/' + parts[0];
        }
        return dateStr;
    },

    // Sub Menu 7: Kelengkapan Lain & Kewajiban Mitra
    mitraWajib: '{{ old('mitra_wajib', ($proposal->mitra_wajib ?? false) ? '1' : '0') }}',

    // Sub Menu 8: Konfirmasi
    persetujuan: '{{ old('persetujuan_konfirmasi', $proposal->persetujuan_konfirmasi ? '1' : '1') }}',

    formatRupiah(num) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);
    }
}">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Dasbor Usulan</a>
                <span>/</span>
                <a href="{{ route('dosen.proposals.show', $proposal) }}" class="hover:text-[#0B2A59] hover:underline">{{ $proposal->kode_usulan }}</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Ubah Usulan</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0B2A59] mt-1 leading-8">Ubah Data Usulan: {{ $proposal->kode_usulan }}</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">Perbarui isian 8 sub-menu usulan kegiatan ilmiah sebelum proses telaah dilanjutkan.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('dosen.proposals.show', $proposal) }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                Batal & Kembali
            </a>
        </div>
    </div>

    <!-- Stepper 8 Sub-Menu (PDF Hal. 5-7 & 10-12) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm overflow-x-auto">
        <div class="flex items-center gap-2 min-w-max">
            @php
                $submenus = [
                    1 => ['title' => 'Identitas Usulan', 'desc' => 'Skema, judul, data rekening'],
                    2 => ['title' => 'Anggota Tim', 'desc' => 'Internal, eksternal, taruna'],
                    3 => ['title' => 'Atribut Usulan', 'desc' => 'Unggah naskah proposal'],
                    4 => ['title' => 'Luaran & Target', 'desc' => 'Jurnal, HKI, produk/jasa'],
                    5 => ['title' => 'Rencana Anggaran', 'desc' => 'Rincian anggaran belanja'],
                    6 => ['title' => 'Jadwal Kegiatan', 'desc' => 'Matriks jadwal tahapan'],
                    7 => ['title' => 'Kelengkapan Lain', 'desc' => 'Mitra & dana tambahan'],
                    8 => ['title' => 'Konfirmasi', 'desc' => 'Persetujuan & pengiriman'],
                ];
            @endphp

            @foreach($submenus as $sNum => $sData)
                <button type="button" @click="step = {{ $sNum }}"
                        :class="step === {{ $sNum }} ? 'border-[#0B2A59] bg-blue-50/60 text-[#0B2A59] ring-1 ring-[#0B2A59]' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        class="p-3 rounded-xl border text-left transition-colors flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg flex items-center justify-center font-bold text-xs"
                         :class="step === {{ $sNum }} ? 'bg-[#0B2A59] text-white' : 'bg-slate-200 text-slate-700'">
                        {{ $sNum }}
                    </div>
                    <div class="hidden md:block">
                        <div class="text-xs font-bold leading-4 whitespace-nowrap">{{ $sData['title'] }}</div>
                        <div class="text-xs text-slate-400 leading-4 whitespace-nowrap">{{ $sData['desc'] }}</div>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Formulir Utama Edit Usulan -->
    <form method="POST" action="{{ route('dosen.proposals.update', $proposal) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- ==================== SUB MENU 1: IDENTITAS USULAN ==================== -->
        <div x-show="step === 1" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-200 pb-4">
                    <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 1</span>
                    <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Identitas Usulan Kegiatan</h2>
                    <p class="text-xs text-slate-500 leading-4">Isian umum identitas usulan proposal dan data rekening penampung dana hibah (Butir a s.d. j).</p>
                </div>

                <!-- a. Jenis Kegiatan (Penelitian / Pengabdian kepada Masyarakat) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">a. Jenis Kegiatan <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="p-4 rounded-xl border cursor-pointer transition-all flex items-start gap-3"
                               :class="jenis === 'penelitian' ? 'border-[#0B2A59] bg-blue-50/40 ring-2 ring-[#0B2A59]' : 'border-slate-200 hover:bg-slate-50'">
                            <input type="radio" name="jenis" value="penelitian" x-model="jenis" class="mt-1 text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-sm font-bold text-slate-900 leading-5">1) Penelitian</div>
                                <p class="text-xs text-slate-500 mt-1 leading-4">Pengembangan teknologi rekayasa otomotif dan keselamatan transportasi jalan.</p>
                            </div>
                        </label>

                        <label class="p-4 rounded-xl border cursor-pointer transition-all flex items-start gap-3"
                               :class="jenis === 'pengabdian' ? 'border-[#0B2A59] bg-blue-50/40 ring-2 ring-[#0B2A59]' : 'border-slate-200 hover:bg-slate-50'">
                            <input type="radio" name="jenis" value="pengabdian" x-model="jenis" class="mt-1 text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-sm font-bold text-slate-900 leading-5">2) Pengabdian kepada Masyarakat (PKM)</div>
                                <p class="text-xs text-slate-500 mt-1 leading-4">Penerapan teknologi tepat guna, desa binaan, dan edukasi keselamatan lalu lintas.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- b. Judul Usulan Kegiatan -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">b. Judul Usulan Kegiatan <span class="text-rose-500">*</span></label>
                    <textarea name="judul" rows="3" required placeholder="Tuliskan judul usulan secara lengkap, spesifik, dan jelas..." class="w-full p-4 border-slate-300 rounded-xl text-xs leading-5 focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">{{ old('judul', $proposal->judul) }}</textarea>
                </div>

                <!-- c. Ringkasan Usulan Kegiatan (Maksimal 500 kata) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">c. Ringkasan Usulan Kegiatan (Maksimal 500 kata)</label>
                    <textarea name="abstrak" rows="5" placeholder="Uraikan latar belakang masalah, urgensi riset, metodologi pelaksanaan, dan target capaian utama..." class="w-full p-4 border-slate-300 rounded-xl text-xs leading-5 focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">{{ old('abstrak', $proposal->abstrak) }}</textarea>
                    <span class="text-xs text-slate-400 mt-1 block leading-4">Isian teks ringkasan maksimal 500 kata.</span>
                </div>

                <!-- d. Kata Kunci -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">d. Kata Kunci</label>
                    <input type="text" name="kata_kunci" value="{{ old('kata_kunci', $proposal->kata_kunci) }}" placeholder="Contoh: keselamatan jalan, pengereman otomatis, sensor cerdas" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    <span class="text-xs text-slate-400 mt-1 block leading-4">Pisahkan setiap kata kunci dengan tanda koma.</span>
                </div>

                <!-- Grid Atribut Identitas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- e. Bidang Fokus Prioritas -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">e. Bidang Fokus Prioritas</label>
                        <input type="text" name="bidang_fokus" value="{{ old('bidang_fokus', $proposal->bidang_fokus) }}" placeholder="Prioritas keselamatan transportasi" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    </div>

                    <!-- f. Lama Kegiatan (Pilihan dalam Tahun) -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">f. Lama Kegiatan (Pilihan dalam Tahun) <span class="text-rose-500">*</span></label>
                        <select name="lama_kegiatan_tahun" x-model.number="lamaKegiatanTahun" class="w-full h-11 px-3 border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                            <option value="1">1 Tahun Anggaran</option>
                            <option value="2">2 Tahun (Tahun Jamak)</option>
                            <option value="3">3 Tahun (Tahun Jamak)</option>
                        </select>
                    </div>

                    <!-- g. Topik Kegiatan -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">g. Topik Kegiatan</label>
                        <input type="text" name="topik_kegiatan" value="{{ old('topik_kegiatan', $proposal->topik_kegiatan) }}" placeholder="Contoh: Pengujian sensor blind spot armada bus perkotaan" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    </div>

                    <!-- h. Lokasi Penelitian / Lokus -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">h. Lokasi Penelitian / Lokus Pelaksanaan</label>
                        <input type="text" name="lokasi_kegiatan" value="{{ old('lokasi_kegiatan', $proposal->lokasi_kegiatan) }}" placeholder="Lokus pelaksanaan kegiatan" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    </div>

                    <!-- Skema Pendanaan -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Skema Kegiatan <span class="text-rose-500">*</span></label>
                        <select name="skema" x-model="skema" required class="w-full h-11 px-3 border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                            <template x-if="jenis === 'penelitian'">
                                <template x-for="item in skemaListPenelitian" :key="item">
                                    <option :value="item" x-text="item"></option>
                                </template>
                            </template>
                            <template x-if="jenis === 'pengabdian'">
                                <template x-for="item in skemaListPengabdian" :key="item">
                                    <option :value="item" x-text="item"></option>
                                </template>
                            </template>
                        </select>
                    </div>

                    <!-- Program Studi (Hanya 3 Prodi PKTJ) -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Program Studi Homebase <span class="text-rose-500">*</span></label>
                        <select name="prodi_id" required class="w-full h-11 px-3 border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                            @foreach($prodis as $prodi)
                                <option value="{{ $prodi->id }}" {{ (old('prodi_id', $proposal->prodi_id) == $prodi->id) ? 'selected' : '' }}>
                                    {{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tahun Anggaran -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Tahun Anggaran <span class="text-rose-500">*</span></label>
                        <select name="tahun_anggaran" required class="w-full h-11 px-3 border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                            <option value="2026" {{ old('tahun_anggaran', $proposal->tahun_anggaran) == '2026' ? 'selected' : '' }}>Tahun 2026</option>
                            <option value="2027" {{ old('tahun_anggaran', $proposal->tahun_anggaran) == '2027' ? 'selected' : '' }}>Tahun 2027</option>
                        </select>
                    </div>

                    <!-- Sumber Dana -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Sumber Pendanaan</label>
                        <input type="text" name="sumber_dana" value="{{ old('sumber_dana', $proposal->sumber_dana) }}" required placeholder="Contoh: DIPA PKTJ, Kerjasama Industri" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    </div>

                    <!-- i. Usulan Biaya (Input Mandiri & Sinkronisasi Dua Arah RAB) -->
                    <div class="md:col-span-3 p-4 rounded-xl bg-blue-50/50 border border-blue-200 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <label for="usulan_biaya" class="text-xs font-bold text-[#0B2A59] block leading-4">
                                    i. Usulan Biaya (Total Anggaran yang Diajukan) <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-xs text-slate-500 leading-4">
                                    Masukkan nominal estimasi biaya usulan atau lengkapi rincian Rencana Anggaran Biaya (RAB) di Sub Menu 5.
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-medium text-slate-500 block leading-4">Total Terakumulasi:</span>
                                <div class="text-lg sm:text-xl font-bold text-[#0B2A59] leading-6" x-text="formatRupiah(grandTotal)"></div>
                            </div>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-xs font-bold text-slate-500">Rp</span>
                            <input type="number" 
                                   id="usulan_biaya"
                                   name="usulan_biaya" 
                                   x-model="usulanBiayaInput"
                                   min="0"
                                   step="1000"
                                   placeholder="Contoh: 25000000" 
                                   class="w-full h-11 pl-12 pr-4 border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        </div>
                    </div>
                </div>

                <!-- j. Dana Rekening (Nama Bank, Nomor Rekening, Nama Rekening) -->
                <div class="pt-4 border-t border-slate-200">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3 leading-4">j. Dana Rekening Penerima Hibah</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Nama Bank</label>
                            <input type="text" name="bank_nama" value="{{ old('bank_nama', $proposal->bank_nama) }}" placeholder="Contoh: Bank BRI / Bank BNI" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Nomor Rekening</label>
                            <input type="text" name="bank_rekening" value="{{ old('bank_rekening', $proposal->bank_rekening) }}" placeholder="Contoh: 0123-01-000123-50-1" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Nama Rekening</label>
                            <input type="text" name="bank_pemilik" value="{{ old('bank_pemilik', $proposal->bank_pemilik) }}" placeholder="Sesuai buku tabungan" class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2">
                <button type="submit" 
                        name="action_type" 
                        value="draft"
                        class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors shadow-xs leading-4">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <span>Simpan Pembaruan Draf</span>
                </button>

                <button type="button" @click="step = 2" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4">
                    <span>Lanjut: Sub Menu 2 (Anggota Tim)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- ==================== SUB MENU 2: ANGGOTA ==================== -->
        <div x-show="step === 2" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-8 shadow-sm">
                <!-- Header Sub Menu 2 -->
                <div class="border-b border-slate-200 pb-4">
                    <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 2</span>
                    <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Anggota Tim Pengusul</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-0.5">Kelola susunan anggota pengusul proposal: 1) Anggota Dosen Internal, 2) Anggota Dosen Eksternal, dan 3) Anggota Taruna/Mahasiswa.</p>
                </div>

                <!-- ==================== 1) ANGGOTA DOSEN INTERNAL ==================== -->
                <div class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 leading-5">1) Anggota Dosen Internal PKTJ</h3>
                            <p class="text-xs text-slate-500 leading-4">Dosen internal PKTJ yang terlibat dalam penelitian/pengabdian. Ketua Tim otomatis tercantum pada nomor 1.</p>
                        </div>
                        <button type="button" @click="addMember('internal')" class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors shadow-2xs leading-4 flex-shrink-0 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>+ Tambah Anggota Dosen Internal</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-xs text-left text-slate-700">
                            <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-3 w-12 text-center">No</th>
                                    <th class="py-3 px-3 min-w-[130px]">NIDN</th>
                                    <th class="py-3 px-3 min-w-[130px]">NIP/NIK</th>
                                    <th class="py-3 px-3 min-w-[220px]">Nama Dosen</th>
                                    <th class="py-3 px-3 min-w-[160px]">Jabatan Fungsional</th>
                                    <th class="py-3 px-3 min-w-[140px]">Prodi Homebase</th>
                                    <th class="py-3 px-3 min-w-[120px]">Peran</th>
                                    <th class="py-3 px-3 min-w-[140px]">Status</th>
                                    <th class="py-3 px-3 w-16 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                <!-- Baris 1: Ketua Tim Pengusul (Otomatis dari Akun Pengusul Proposal) -->
                                <tr class="bg-blue-50/40">
                                    <td class="py-3 px-3 font-bold text-center text-[#0B2A59]">1</td>
                                    <td class="py-3 px-3 font-medium text-slate-900">{{ $proposal->ketua?->nidn_nip ?? $user->nidn_nip ?? '-' }}</td>
                                    <td class="py-3 px-3 text-slate-700">{{ $proposal->ketua?->nidn_nip ?? $user->nidn_nip ?? '-' }}</td>
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-slate-900 leading-4">{{ $proposal->ketua?->name ?? $user->name }}</div>
                                        <span class="text-[10px] text-slate-400">Pengusul Utama</span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-700">{{ ($proposal->ketua ?? $user)->keahlian ? 'Dosen Tetap' : 'Tenaga Pendidik' }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded font-bold text-[11px] bg-slate-100 text-slate-800">
                                            {{ $proposal->prodi?->kode_prodi ?? ($proposal->ketua ?? $user)->prodi?->kode_prodi ?? 'PKTJ' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded font-bold text-[11px] bg-blue-100 text-[#0B2A59]">Ketua Pengusul</span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded font-medium text-[11px] bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Dosen Internal PKTJ
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-center text-slate-400 italic text-[11px]">Ketua</td>
                                </tr>

                                <!-- Baris Anggota Dosen Internal Tambahan -->
                                <template x-for="(item, localIndex) in internalMembers" :key="item.globalIndex">
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-3 px-3 text-center font-semibold text-slate-600" x-text="localIndex + 2"></td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][nidn_nim]'" x-model="members[item.globalIndex].nidn_nim" placeholder="NIDN Dosen" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][nip_nik]'" x-model="members[item.globalIndex].nip_nik" placeholder="NIP/NIK" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3 space-y-1.5">
                                            <!-- Pilih Cepat dari Dropdown Dosen PKTJ -->
                                            <select @change="selectDosen(item.globalIndex, $event)" class="w-full h-8 px-2 border-slate-200 bg-slate-50 text-[11px] rounded-lg text-slate-600">
                                                <option value="">-- Pilih Cepat Dosen PKTJ --</option>
                                                @foreach($dosenList as $dosen)
                                                    <option value="{{ $dosen->id }}"
                                                            data-name="{{ $dosen->name }}"
                                                            data-nidn="{{ $dosen->nidn_nip }}"
                                                            data-nip="{{ $dosen->nidn_nip }}"
                                                            data-prodi="{{ $dosen->prodi?->kode_prodi }}"
                                                            data-fungsional="{{ $dosen->keahlian ? 'Dosen Tetap' : 'Tenaga Pendidik' }}">
                                                        {{ $dosen->name }} (NIDN: {{ $dosen->nidn_nip ?? '-' }} - {{ $dosen->prodi?->kode_prodi ?? '-' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="text" :name="'members[' + item.globalIndex + '][nama]'" x-model="members[item.globalIndex].nama" required placeholder="Nama Lengkap & Gelar" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][jabatan_fungsional]'" x-model="members[item.globalIndex].jabatan_fungsional" placeholder="Asisten Ahli / Lektor" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <select :name="'members[' + item.globalIndex + '][prodi]'" x-model="members[item.globalIndex].prodi" class="w-full h-9 px-2 border-slate-300 rounded-lg text-xs">
                                                <option value="">-- Prodi Homebase --</option>
                                                <option value="D4 RSTJ">D4 RSTJ</option>
                                                <option value="D4 TRO">D4 TRO</option>
                                                <option value="D3 TO">D3 TO</option>
                                            </select>
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="px-2 py-0.5 rounded font-semibold text-[11px] bg-slate-100 text-slate-800">Anggota</span>
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][peran]'" value="dosen_anggota">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][kategori_anggota]'" value="internal">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][asal_instansi]'" value="Politeknik Keselamatan Transportasi Jalan">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][negara]'" value="Indonesia">
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="px-2 py-0.5 rounded font-medium text-[11px] bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Dosen Internal PKTJ
                                            </span>
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][status_anggota]'" value="Dosen Internal PKTJ">
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <button type="button" @click="removeMember(item.globalIndex)" class="p-1 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Anggota">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ==================== 2) ANGGOTA DOSEN EKSTERNAL ==================== -->
                <div class="space-y-4 pt-6 border-t border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 leading-5">2) Anggota Dosen Eksternal</h3>
                            <p class="text-xs text-slate-500 leading-4">Isikan bagian ini jika ada anggota kegiatan yang merupakan dosen/peneliti non-PKTJ (dari perguruan tinggi atau institusi lain).</p>
                        </div>
                        <button type="button" @click="addMember('eksternal')" class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors shadow-2xs leading-4 flex-shrink-0 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>+ Tambah Anggota Dosen Eksternal</span>
                        </button>
                    </div>

                    <template x-if="externalMembers.length === 0">
                        <div class="p-5 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                            Belum ada anggota dosen eksternal yang didaftarkan. Klik tombol di atas jika ada dosen dari luar PKTJ yang terlibat.
                        </div>
                    </template>

                    <div x-show="externalMembers.length > 0" class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-xs text-left text-slate-700">
                            <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-3 w-12 text-center">No</th>
                                    <th class="py-3 px-3 min-w-[140px]">NIP/NIK</th>
                                    <th class="py-3 px-3 min-w-[220px]">Nama Lengkap</th>
                                    <th class="py-3 px-3 min-w-[200px]">Asal Instansi/Institusi</th>
                                    <th class="py-3 px-3 min-w-[180px]">Fakultas/Prodi</th>
                                    <th class="py-3 px-3 min-w-[120px]">Negara</th>
                                    <th class="py-3 px-3 w-16 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                <template x-for="(item, localIndex) in externalMembers" :key="item.globalIndex">
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-3 px-3 text-center font-semibold text-slate-600" x-text="localIndex + 1"></td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][nip_nik]'" x-model="members[item.globalIndex].nip_nik" placeholder="NIP/NIK/NIDN" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][nama]'" x-model="members[item.globalIndex].nama" required placeholder="Nama Lengkap Dosen Luar" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][asal_instansi]'" x-model="members[item.globalIndex].asal_instansi" required placeholder="Universitas / Politeknik / Lembaga" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][fakultas_prodi]'" x-model="members[item.globalIndex].fakultas_prodi" placeholder="Fakultas Teknik / Prodi" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][negara]'" x-model="members[item.globalIndex].negara" placeholder="Indonesia" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][kategori_anggota]'" value="eksternal">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][peran]'" value="dosen_anggota">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][status_anggota]'" value="Dosen Eksternal">
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <button type="button" @click="removeMember(item.globalIndex)" class="p-1 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Anggota Eksternal">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ==================== 3) ANGGOTA TARUNA / MAHASISWA ==================== -->
                <div class="space-y-4 pt-6 border-t border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 leading-5">3) Anggota Taruna / Mahasiswa PKTJ</h3>
                            <p class="text-xs text-slate-500 leading-4">Isikan bagian ini jika kegiatan melibatkan taruna/mahasiswa PKTJ dalam pelaksanaan riset atau pengabdian.</p>
                        </div>
                        <button type="button" @click="addMember('taruna')" class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors shadow-2xs leading-4 flex-shrink-0 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>+ Tambah Anggota Taruna/Mahasiswa</span>
                        </button>
                    </div>

                    <template x-if="tarunaMembers.length === 0">
                        <div class="p-5 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                            Belum ada anggota taruna/mahasiswa yang didaftarkan. Klik tombol di atas jika melibatkan taruna PKTJ.
                        </div>
                    </template>

                    <div x-show="tarunaMembers.length > 0" class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-xs text-left text-slate-700">
                            <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-3 w-12 text-center">No</th>
                                    <th class="py-3 px-3 min-w-[140px]">Notar</th>
                                    <th class="py-3 px-3 min-w-[220px]">Nama Taruna / Mahasiswa</th>
                                    <th class="py-3 px-3 min-w-[160px]">Prodi (D4 RSTJ / D4 TRO / D3 TO)</th>
                                    <th class="py-3 px-3 min-w-[140px]">Angkatan</th>
                                    <th class="py-3 px-3 w-16 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                <template x-for="(item, localIndex) in tarunaMembers" :key="item.globalIndex">
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-3 px-3 text-center font-semibold text-slate-600" x-text="localIndex + 1"></td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][nidn_nim]'" x-model="members[item.globalIndex].nidn_nim" placeholder="Nomor Taruna (Notar)" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][nama]'" x-model="members[item.globalIndex].nama" required placeholder="Nama Lengkap Taruna" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                        </td>
                                        <td class="py-3 px-3">
                                            <select :name="'members[' + item.globalIndex + '][prodi]'" x-model="members[item.globalIndex].prodi" required class="w-full h-9 px-2 border-slate-300 rounded-lg text-xs">
                                                <option value="">-- Pilih Prodi PKTJ --</option>
                                                <option value="D4 RSTJ">D4 RSTJ</option>
                                                <option value="D4 TRO">D4 TRO</option>
                                                <option value="D3 TO">D3 TO</option>
                                            </select>
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" :name="'members[' + item.globalIndex + '][angkatan]'" x-model="members[item.globalIndex].angkatan" placeholder="Contoh: Angkatan 64" class="w-full h-9 px-2.5 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59]">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][kategori_anggota]'" value="taruna">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][peran]'" value="mahasiswa">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][status_anggota]'" value="Taruna PKTJ">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][asal_instansi]'" value="Politeknik Keselamatan Transportasi Jalan">
                                            <input type="hidden" :name="'members[' + item.globalIndex + '][negara]'" value="Indonesia">
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <button type="button" @click="removeMember(item.globalIndex)" class="p-1 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Anggota Taruna">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tombol Navigasi Sub Menu 2 -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
                <button type="button" @click="step = 1" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali: Sub Menu 1 (Identitas Usulan)</span>
                </button>
                <div class="flex items-center gap-2">
                    <button type="submit" name="action_type" value="draft" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4 cursor-pointer">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>Simpan Pembaruan Draf</span>
                    </button>
                    <button type="button" @click="step = 3" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                        <span>Lanjut: Sub Menu 3 (Atribut Usulan)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- ==================== SUB MENU 3: ATRIBUT USULAN ==================== -->
        <div x-show="step === 3" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <!-- Header Sub Menu 3 -->
                <div class="border-b border-slate-200 pb-4">
                    <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 3</span>
                    <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Atribut Usulan</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-0.5">
                        Atribut usulan digunakan untuk mengupload file terkait proposal, termasuk file proposal itu sendiri. Klik pada Upload File Proposal untuk memunculkan Form upload file proposal.
                    </p>
                </div>

                @if($proposal->file_proposal)
                    <!-- Kartu Berkas Proposal Eksisting -->
                    <div class="p-5 rounded-2xl border border-blue-200 bg-blue-50/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xs flex-shrink-0 shadow-xs">
                                PDF
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-900 leading-4">
                                        {{ $proposal->nama_berkas_proposal ?? basename($proposal->file_proposal) }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                        Terunggah
                                    </span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    Berkas naskah proposal tersimpan di server P3M PKTJ.
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <a href="{{ Storage::url($proposal->file_proposal) }}" 
                               target="_blank" 
                               class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl text-xs font-semibold text-[#0B2A59] bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Lihat Berkas</span>
                            </a>
                            <button type="button" 
                                    @click="showUploadForm = !showUploadForm" 
                                    class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span>Perbarui / Upload File Proposal</span>
                            </button>
                        </div>
                    </div>
                @else
                    <!-- Kartu Aksi Pemicu: Upload File Proposal -->
                    <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-11 h-11 rounded-xl bg-[#0B2A59] text-white flex items-center justify-center flex-shrink-0 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 leading-5">Upload File Proposal</h3>
                                <p class="text-xs text-slate-500 leading-4 mt-0.5">
                                    Klik tombol di samping untuk memunculkan formulir unggah berkas proposal. Isikan keterangan nama file dan pilih file naskah proposal (PDF, maks. 10 MB).
                                </p>
                            </div>
                        </div>
                        <button type="button" 
                                @click="showUploadForm = true" 
                                class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 flex-shrink-0 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Upload File Proposal</span>
                        </button>
                    </div>
                @endif

                <!-- Kartu Status Berkas Terpilih Baru (Jika Ada Berkas Pengganti yang Dipilih) -->
                <template x-if="selectedFileName !== ''">
                    <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                PDF
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-emerald-950" x-text="selectedFileName"></span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-200 text-emerald-900">Berkas Baru Terpilih</span>
                                </div>
                                <div class="text-[11px] text-emerald-700 mt-0.5" x-text="'Ukuran: ' + selectedFileSize + ' • Berkas siap menggantikan naskah sebelumnya saat disimpan'"></div>
                            </div>
                        </div>
                        <button type="button" 
                                @click="showUploadForm = true; $nextTick(() => document.getElementById('file_proposal_edit').click())"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-800 hover:text-emerald-950 hover:underline cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Ganti File Proposal</span>
                        </button>
                    </div>
                </template>

                <!-- ==================== FORM UPLOAD FILE PROPOSAL (MUNCUL KETIKA KLIK UPLOAD FILE PROPOSAL) ==================== -->
                <div x-show="showUploadForm" x-cloak class="p-6 rounded-2xl border border-blue-200 bg-blue-50/30 space-y-5 transition-all">
                    <div class="flex items-center justify-between border-b border-blue-100 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#0B2A59]"></span>
                            <h3 class="text-sm font-bold text-[#0B2A59] leading-5">Form Upload File Proposal</h3>
                        </div>
                        <button type="button" @click="showUploadForm = false" class="text-xs font-semibold text-slate-500 hover:text-slate-700 cursor-pointer">
                            Tutup Form
                        </button>
                    </div>

                    <!-- 1. Keterangan Nama File -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Keterangan Nama File <span class="text-slate-400 font-normal">(Otomatis dari nama berkas jika tidak diisi)</span>
                        </label>
                        <input type="text" 
                               name="nama_berkas_proposal" 
                               id="nama_berkas_proposal_edit_input"
                               value="{{ old('nama_berkas_proposal', $proposal->nama_berkas_proposal) }}" 
                               placeholder="Contoh: Proposal_Penelitian_Sistem_Rem_Vokasi_2026.pdf" 
                               class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        <span class="text-xs text-slate-400 mt-1 block">Isikan keterangan nama file untuk memudahkan penelusuran dan arsip dokumen proposal.</span>
                    </div>

                    <!-- 2. Pilih File Proposal -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Pilih File Proposal (Format .PDF, Maksimal 10 MB)
                        </label>
                        <div class="border-2 border-dashed border-slate-300 bg-white rounded-2xl p-6 text-center hover:border-[#0B2A59] transition-colors space-y-3">
                            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <div class="text-xs text-slate-600">
                                <label for="file_proposal_edit" class="font-bold text-[#0B2A59] hover:underline cursor-pointer">Pilih berkas baru</label> jika ingin mengganti naskah proposal
                            </div>
                            <input id="file_proposal_edit" 
                                   type="file" 
                                   name="file_proposal" 
                                   accept=".pdf" 
                                   @change="handleProposalFile($event)"
                                   class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-[#0B2A59] hover:file:bg-slate-200 cursor-pointer">
                            <p class="text-xs text-slate-400">Berkas wajib berformat <strong>.PDF</strong> dengan batas ukuran maksimal <strong>10 MB</strong>.</p>
                        </div>
                    </div>

                    <!-- Aksi Form Upload -->
                    <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 border-t border-blue-100">
                        <span class="text-xs text-slate-500">
                            Setelah memilih file proposal, klik tombol di sebelah kanan untuk memperbarui berkas.
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="showUploadForm = false" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-xs font-semibold text-slate-600 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" name="action_type" value="draft" class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                <span>Simpan Berkas ke Draf</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigasi Bawah Sub Menu 3 -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
                <button type="button" @click="step = 2" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali: Sub Menu 2 (Anggota Tim)</span>
                </button>
                <div class="flex items-center gap-2">
                    <button type="submit" name="action_type" value="draft" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4 cursor-pointer">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>Simpan Pembaruan Draf</span>
                    </button>
                    <button type="button" @click="step = 4" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                        <span>Lanjut: Sub Menu 4 (Luaran & Target)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- ==================== SUB MENU 4: LUARAN & TARGET ==================== -->
        <div x-show="step === 4" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <!-- Header Sub Menu 4 -->
                <div class="border-b border-slate-200 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 4</span>
                        <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">Luaran & Target</h2>
                        <p class="text-xs text-slate-500 leading-4 mt-0.5">
                            Luaran & Target menunjukkan hasil luaran yang akan dihasilkan oleh kegiatan tersebut. Luaran yang disyaratkan oleh skema muncul secara otomatis. Jika ada luaran lain bisa ditambahkan di sini.
                        </p>
                    </div>
                    <button type="button" 
                            @click="addLuaran()" 
                            class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4 shadow-sm cursor-pointer flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>+ Tambah Luaran</span>
                    </button>
                </div>

                <!-- Banner Status Penyimpanan Otomatis (Seamless Auto-Save) -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2.5 text-slate-600">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse flex-shrink-0"></span>
                        <span>Luaran wajib skema dimuat otomatis. Seluruh penambahan dan perubahan luaran tersimpan secara seamless dalam formulir usulan.</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200 flex-shrink-0 self-start sm:self-auto">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Tersimpan Otomatis</span>
                    </span>
                </div>

                <!-- Tabel Butir Luaran & Target -->
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold leading-4">
                                <th class="py-3 px-3 w-12 text-center">a. No</th>
                                <th class="py-3 px-3 min-w-[200px] w-64">b. Jenis Luaran</th>
                                <th class="py-3 px-3 min-w-[280px]">Deskripsi / Target Kualifikasi Spesifik</th>
                                <th class="py-3 px-3 min-w-[130px] w-36">Status Luaran</th>
                                <th class="py-3 px-3 w-16 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <template x-for="(item, idx) in luaran" :key="idx">
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-3 px-3 text-center font-bold text-slate-600" x-text="idx + 1"></td>
                                    <td class="py-3 px-3">
                                        <select :name="'luaran_target[' + idx + '][jenis]'" 
                                                x-model="item.jenis" 
                                                required 
                                                class="w-full h-10 px-3 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                                            <option value="Jurnal Nasional">Jurnal Nasional</option>
                                            <option value="Jurnal Internasional">Jurnal Internasional</option>
                                            <option value="HKI">HKI</option>
                                            <option value="Produk/Jasa">Produk/Jasa</option>
                                        </select>
                                    </td>
                                    <td class="py-3 px-3">
                                        <input type="text" 
                                               :name="'luaran_target[' + idx + '][keterangan]'" 
                                               x-model="item.keterangan" 
                                               placeholder="Contoh: Terbit pada jurnal Sinta 2 / Sertifikat Hak Cipta perangkat lunak / Prototype TRL 6" 
                                               class="w-full h-10 px-3 border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                                        <input type="hidden" :name="'luaran_target[' + idx + '][kategori_status]'" :value="item.kategori_status || 'tambahan'">
                                    </td>
                                    <td class="py-3 px-3">
                                        <template x-if="item.kategori_status === 'wajib'">
                                            <span class="px-2 py-0.5 rounded font-bold text-[10px] uppercase bg-blue-100 text-[#0B2A59] border border-blue-200 inline-block">
                                                Wajib Skema
                                            </span>
                                        </template>
                                        <template x-if="item.kategori_status !== 'wajib'">
                                            <span class="px-2 py-0.5 rounded font-semibold text-[10px] uppercase bg-slate-100 text-slate-700 inline-block">
                                                Tambahan
                                            </span>
                                        </template>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <template x-if="item.kategori_status === 'wajib'">
                                            <span class="text-[11px] text-slate-400 italic">Bawaan</span>
                                        </template>
                                        <template x-if="item.kategori_status !== 'wajib'">
                                            <button type="button" 
                                                    @click="removeLuaran(idx)" 
                                                    class="p-1 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer" 
                                                    title="Hapus Luaran">
                                                <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Navigasi Bawah Sub Menu 4 (Seamless Auto-Save) -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
                <button type="button" @click="step = 3" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali: Sub Menu 3 (Atribut Usulan)</span>
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" @click="step = 5" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                        <span>Lanjut: Sub Menu 5 (Rencana Anggaran)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- ==================== SUB MENU 5: RENCANA ANGGARAN ==================== -->
        <div x-show="step === 5" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-200 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 5</span>
                        <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">5. Rencana Anggaran</h2>
                        <p class="text-xs text-slate-500 leading-4">Pada Rencana Anggaran dapat ditambahkan anggaran penelitian secara detail. Klik Tambah Rencana Anggaran untuk memunculkan Form input rencana anggaran.</p>
                    </div>
                    <button type="button" 
                            @click="openBudgetModal()" 
                            class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4 shadow-sm cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Rencana Anggaran</span>
                    </button>
                </div>

                <!-- Banner Informasi Alur Isian Rencana Anggaran -->
                <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#0B2A59] text-white flex items-center justify-center flex-shrink-0 font-bold text-xs mt-0.5">
                        RAB
                    </div>
                    <div class="text-xs text-slate-700 leading-5">
                        <p class="font-semibold text-[#0B2A59]">Petunjuk Pengisian Rencana Anggaran:</p>
                        <p class="text-slate-600 mt-0.5">
                            Pertama isikan urutan tahun anggaran tersebut berlaku. Jika anggaran tersebut berlaku untuk lebih dari satu tahun, maka masukkan anggaran yang sama lebih dari satu kali dengan urutan tahun yang berbeda. Kemudian pilih jenis anggaran (honorarium, bahan habis pakai, biaya perjalanan, dan biaya sewa). Selanjutnya isikan penggunaan, nama item, detail item, biaya satuan, serta total.
                        </p>
                    </div>
                </div>

                <!-- Tabel Rencana Anggaran -->
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                                <th class="py-3 px-3 w-40">Jenis Pembelanjaan</th>
                                <th class="py-3 px-3 w-24 text-center">Tahun Ke-</th>
                                <th class="py-3 px-3 min-w-[200px]">Nama Item</th>
                                <th class="py-3 px-3 min-w-[160px]">Detail Item</th>
                                <th class="py-3 px-3 w-36 text-right">Biaya Satuan</th>
                                <th class="py-3 px-3 w-36 text-right">Total</th>
                                <th class="py-3 px-3 w-24 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <template x-for="(budget, bIdx) in budgets" :key="bIdx">
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <!-- Jenis Pembelanjaan -->
                                    <td class="py-3 px-3 align-top">
                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border inline-block"
                                              :class="getKategoriBadge(budget.kategori_belanja).class"
                                              x-text="getKategoriBadge(budget.kategori_belanja).label">
                                        </span>
                                        <!-- Hidden Inputs Binding -->
                                        <input type="hidden" :name="'budgets[' + bIdx + '][kategori_belanja]'" :value="budget.kategori_belanja">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][tahun_ke]'" :value="budget.tahun_ke">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][uraian]'" :value="budget.uraian">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][penggunaan]'" :value="budget.penggunaan">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][detail_item]'" :value="budget.detail_item">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][volume]'" :value="budget.volume">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][satuan]'" :value="budget.satuan">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][harga_satuan]'" :value="budget.harga_satuan">
                                        <input type="hidden" :name="'budgets[' + bIdx + '][total_harga]'" :value="calculateSubtotal(budget)">
                                    </td>

                                    <!-- Tahun ke- -->
                                    <td class="py-3 px-3 text-center align-top">
                                        <span class="px-2 py-0.5 rounded font-bold text-xs bg-slate-100 text-slate-800" x-text="'Th. ' + budget.tahun_ke"></span>
                                    </td>

                                    <!-- Nama item & Penggunaan -->
                                    <td class="py-3 px-3 align-top">
                                        <div class="font-bold text-slate-900 leading-4" x-text="budget.uraian"></div>
                                        <template x-if="budget.penggunaan && budget.penggunaan.trim() !== ''">
                                            <div class="text-[11px] text-slate-500 mt-1 leading-4 flex items-center gap-1.5">
                                                <span class="font-medium text-slate-600">Penggunaan:</span>
                                                <span x-text="budget.penggunaan"></span>
                                            </div>
                                        </template>
                                    </td>

                                    <!-- Detail item -->
                                    <td class="py-3 px-3 align-top text-slate-700">
                                        <div class="font-medium" x-text="budget.detail_item || budget.satuan || '-'"></div>
                                        <div class="text-[11px] text-slate-400 mt-0.5" x-text="'Volume: ' + budget.volume + ' ' + (budget.satuan || '')"></div>
                                    </td>

                                    <!-- Biaya satuan -->
                                    <td class="py-3 px-3 text-right align-top text-slate-700 font-medium" x-text="formatRupiah(budget.harga_satuan)"></td>

                                    <!-- Total -->
                                    <td class="py-3 px-3 text-right align-top font-bold text-[#0B2A59]" x-text="formatRupiah(calculateSubtotal(budget))"></td>

                                    <!-- Aksi -->
                                    <td class="py-3 px-3 text-center align-top">
                                        <div class="flex items-center justify-center gap-1">
                                            <button type="button" 
                                                    @click="openBudgetModal(bIdx)" 
                                                    class="p-1 rounded text-slate-600 hover:text-[#0B2A59] hover:bg-slate-100 transition-colors cursor-pointer" 
                                                    title="Sunting Rincian Anggaran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button type="button" 
                                                    @click="removeBudget(bIdx)" 
                                                    class="p-1 rounded text-rose-600 hover:text-rose-800 hover:bg-rose-50 transition-colors cursor-pointer" 
                                                    title="Hapus Baris Anggaran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template x-if="budgets.length === 0">
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">
                                        Belum ada rincian rencana anggaran. Klik tombol <strong>Tambah Rencana Anggaran</strong> untuk menambahkan.
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 border-t-2 border-slate-300 font-bold text-xs text-slate-900">
                                <td colspan="5" class="py-3 px-4 text-right">TOTAL USULAN BIAYA ANGGARAN (RAB):</td>
                                <td class="py-3 px-4 text-right text-sm text-[#0B2A59]" x-text="formatRupiah(grandTotal)"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Ringkasan Rekapitulasi per 4 Kategori Belanja Acuan Dokumen -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                    <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/50">
                        <span class="text-[11px] font-bold text-amber-900 block leading-4">1. Honorarium</span>
                        <div class="text-sm font-bold text-amber-950 mt-1" 
                             x-text="formatRupiah(budgets.filter(b => b.kategori_belanja === 'honorarium').reduce((t, b) => t + calculateSubtotal(b), 0))">
                        </div>
                    </div>
                    <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50">
                        <span class="text-[11px] font-bold text-emerald-900 block leading-4">2. Bahan Habis Pakai</span>
                        <div class="text-sm font-bold text-emerald-950 mt-1" 
                             x-text="formatRupiah(budgets.filter(b => b.kategori_belanja === 'bahan_habis_pakai').reduce((t, b) => t + calculateSubtotal(b), 0))">
                        </div>
                    </div>
                    <div class="p-4 rounded-xl border border-sky-200 bg-sky-50/50">
                        <span class="text-[11px] font-bold text-sky-900 block leading-4">3. Biaya Perjalanan</span>
                        <div class="text-sm font-bold text-sky-950 mt-1" 
                             x-text="formatRupiah(budgets.filter(b => b.kategori_belanja === 'perjalanan_lapangan').reduce((t, b) => t + calculateSubtotal(b), 0))">
                        </div>
                    </div>
                    <div class="p-4 rounded-xl border border-purple-200 bg-purple-50/50">
                        <span class="text-[11px] font-bold text-purple-900 block leading-4">4. Biaya Sewa</span>
                        <div class="text-sm font-bold text-purple-950 mt-1" 
                             x-text="formatRupiah(budgets.filter(b => b.kategori_belanja === 'sewa_alat').reduce((t, b) => t + calculateSubtotal(b), 0))">
                        </div>
                    </div>
                </div>

                <!-- Indikator Status Penyimpanan Otomatis (Seamless Auto-Save) -->
                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="font-semibold text-slate-800">Rencana Anggaran Tersimpan Otomatis</span>
                        <span class="text-slate-400">• Seluruh rincian item anggaran terikat dengan formulir usulan.</span>
                    </div>
                    <span class="text-[11px] text-slate-400">Total Akumulasi: <strong class="text-[#0B2A59]" x-text="formatRupiah(grandTotal)"></strong></span>
                </div>
            </div>

            <!-- Navigasi Bawah Sub Menu 5 -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
                <button type="button" @click="step = 4" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali: Sub Menu 4 (Luaran & Target)</span>
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" @click="step = 6" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                        <span>Lanjut: Sub Menu 6 (Jadwal Kegiatan)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- ==================== MODAL FORM INPUT RENCANA ANGGARAN ==================== -->
            <div x-show="showBudgetModal" 
                 x-cloak 
                 @keydown.escape.window="showBudgetModal = false"
                 class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                <div @click.away="showBudgetModal = false" 
                     class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-200 transform transition-all">
                    
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#0B2A59]"></span>
                            <h3 class="text-base font-bold text-[#0B2A59] leading-6" x-text="editingBudgetIndex !== null ? 'Sunting Rencana Anggaran' : 'Form Input Rencana Anggaran'">
                                Form Input Rencana Anggaran
                            </h3>
                        </div>
                        <button type="button" @click="showBudgetModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-900 leading-5">
                        <strong>Ketentuan Pengisian:</strong> Pertama isikan urutan tahun anggaran tersebut berlaku. Jika anggaran tersebut berlaku untuk lebih dari satu tahun, maka masukkan anggaran yang sama lebih dari satu kali dengan urutan tahun yang berbeda.
                    </div>

                    <div class="space-y-4 text-xs">
                        <!-- 1. Urutan Tahun Anggaran & 2. Jenis Anggaran -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1 leading-4">
                                    Urutan Tahun Anggaran Berlaku <span class="text-rose-500">*</span>
                                </label>
                                <select x-model.number="budgetForm.tahun_ke" class="w-full h-11 px-3 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                                    <template x-for="t in Math.max(lamaKegiatanTahun, 1)" :key="t">
                                        <option :value="t" x-text="'Tahun ke-' + t + ' (Th. ' + t + ')'"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1 leading-4">
                                    Jenis Anggaran / Pembelanjaan <span class="text-rose-500">*</span>
                                </label>
                                <select x-model="budgetForm.kategori_belanja" class="w-full h-11 px-3 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                                    <option value="honorarium">Honorarium</option>
                                    <option value="bahan_habis_pakai">Bahan Habis Pakai</option>
                                    <option value="perjalanan_lapangan">Biaya Perjalanan</option>
                                    <option value="sewa_alat">Biaya Sewa</option>
                                </select>
                            </div>
                        </div>

                        <!-- 3. Penggunaan -->
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1 leading-4">
                                Penggunaan <span class="text-slate-400 font-normal">(Peruntukan / keperluan belanja)</span>
                            </label>
                            <input type="text" 
                                   x-model="budgetForm.penggunaan" 
                                   placeholder="Contoh: Honor narasumber workshop, Pengujian laboratorium emisi gas buang, Pengambilan sampel jalan" 
                                   class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        </div>

                        <!-- 4. Nama Item -->
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1 leading-4">
                                Nama Item <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" 
                                   x-model="budgetForm.uraian" 
                                   required 
                                   placeholder="Contoh: Honorarium Pengolah Data, Kertas HVS & Tinta Printer, Sewa Alat Uji Emisi" 
                                   class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        </div>

                        <!-- 5. Detail Item -->
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1 leading-4">
                                Detail Item <span class="text-slate-400 font-normal">(Spesifikasi teknis, satuan, atau durasi)</span>
                            </label>
                            <input type="text" 
                                   x-model="budgetForm.detail_item" 
                                   placeholder="Contoh: 2 Orang x 4 Jam / 5 Rim Kertas A4 80gr / Rental Mobil 3 Hari" 
                                   class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                        </div>

                        <!-- 6. Volume & Biaya Satuan -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1 leading-4">
                                    Volume / Kuantitas <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" 
                                       step="0.01" 
                                       min="0.01" 
                                       x-model.number="budgetForm.volume" 
                                       required 
                                       class="w-full h-11 px-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] text-right">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1 leading-4">
                                    Biaya Satuan (Rp) <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs text-slate-400 font-bold">Rp</span>
                                    <input type="number" 
                                           step="1000" 
                                           min="0" 
                                           x-model.number="budgetForm.harga_satuan" 
                                           required 
                                           class="w-full h-11 pl-10 pr-4 border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] text-right font-medium">
                                </div>
                            </div>
                        </div>

                        <!-- 7. Total Kalkulasi -->
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-700 block leading-4">Total Biaya Item:</span>
                                <span class="text-[11px] text-slate-500 leading-4">Volume × Biaya Satuan</span>
                            </div>
                            <div class="text-base font-extrabold text-[#0B2A59]" 
                                 x-text="formatRupiah((parseFloat(budgetForm.volume) || 1) * (parseFloat(budgetForm.harga_satuan) || 0))">
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Modal -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" 
                                @click="showBudgetModal = false" 
                                class="inline-flex items-center justify-center h-10 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                            Batal
                        </button>
                        <button type="button" 
                                @click="saveBudgetModal()" 
                                class="inline-flex items-center justify-center gap-2 h-10 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="editingBudgetIndex !== null ? 'Perbarui Anggaran' : 'Simpan ke Rencana Anggaran'">Simpan ke Rencana Anggaran</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== SUB MENU 6: JADWAL KEGIATAN ==================== -->
        <div x-show="step === 6" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                
                <!-- Header Sub Menu 6 -->
                <div class="border-b border-slate-200 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 6</span>
                        <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">6. Jadwal Kegiatan</h2>
                        <p class="text-xs text-slate-500 leading-4 mt-0.5">Untuk menambahkan jadwal kegiatan pertama-tama isikan Tahun ke berapa, kemudian isikan nama kegiatan, kemudian pilih tanggal mulai dan tanggal selesai.</p>
                    </div>
                    <button type="button" 
                            @click="openJadwalModal()" 
                            class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4 shadow-sm cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Jadwal Kegiatan</span>
                    </button>
                </div>

                <!-- Status Banner Otomatis -->
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center justify-between leading-4 shadow-2xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-medium">Status Pengisian: Seluruh agenda jadwal kegiatan tersimpan otomatis ke dalam usulan proposal.</span>
                    </div>
                    <span class="font-bold text-emerald-700" x-text="jadwal.length + ' Agenda'"></span>
                </div>

                <!-- Hidden Inputs untuk Penyimpanan Data Proposal -->
                <template x-for="(j, jIdx) in jadwal" :key="'hidden-jadwal-' + jIdx">
                    <div>
                        <input type="hidden" :name="'jadwal_kegiatan[' + jIdx + '][tahun]'" :value="j.tahun">
                        <input type="hidden" :name="'jadwal_kegiatan[' + jIdx + '][nama_kegiatan]'" :value="j.nama_kegiatan">
                        <input type="hidden" :name="'jadwal_kegiatan[' + jIdx + '][tanggal_mulai]'" :value="j.tanggal_mulai">
                        <input type="hidden" :name="'jadwal_kegiatan[' + jIdx + '][tanggal_selesai]'" :value="j.tanggal_selesai">
                    </div>
                </template>

                <!-- Tabel Data Jadwal Kegiatan -->
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                                <th class="py-3 px-4 w-12 text-center">No</th>
                                <th class="py-3 px-4 min-w-[240px]">Nama Kegiatan</th>
                                <th class="py-3 px-4 w-32 text-center">Urutan Tahun</th>
                                <th class="py-3 px-4 w-36 text-center">Tanggal Mulai</th>
                                <th class="py-3 px-4 w-36 text-center">Tanggal Selesai</th>
                                <th class="py-3 px-4 w-28 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(j, jIdx) in jadwal" :key="jIdx">
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="p-3 text-center font-bold text-slate-600 leading-4" x-text="jIdx + 1"></td>
                                    <td class="p-3">
                                        <div class="font-bold text-slate-900 leading-4" x-text="j.nama_kegiatan"></div>
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-50 text-blue-800 border border-blue-200 leading-3" 
                                              x-text="'Tahun ke-' + (j.tahun || 1)"></span>
                                    </td>
                                    <td class="p-3 text-center text-slate-700 font-medium leading-4" x-text="formatDateIndo(j.tanggal_mulai)"></td>
                                    <td class="p-3 text-center text-slate-700 font-medium leading-4" x-text="formatDateIndo(j.tanggal_selesai)"></td>
                                    <td class="p-3 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" 
                                                    @click="openJadwalModal(jIdx)" 
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 text-[11px] font-semibold transition-colors leading-4 cursor-pointer" 
                                                    title="Edit Kegiatan">
                                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                <span>Edit</span>
                                            </button>
                                            <button type="button" 
                                                    @click="removeJadwal(jIdx)" 
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer" 
                                                    title="Hapus Kegiatan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="jadwal.length === 0">
                                <td colspan="6" class="p-8 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-xs font-semibold text-slate-600 leading-4">Belum ada agenda jadwal kegiatan yang ditambahkan.</p>
                                        <p class="text-[11px] text-slate-400 leading-4">Klik tombol Tambah Jadwal Kegiatan di atas untuk menambahkan tahapan pelaksanaan usulan.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Navigasi Bawah Sub Menu 6 -->
            <div class="flex items-center justify-between">
                <button type="button" @click="step = 5" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali: Sub Menu 5</span>
                </button>
                <button type="button" @click="step = 7" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                    <span>Lanjut: Sub Menu 7 (Kelengkapan Lain)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- ==================== MODAL FORM INPUT JADWAL KEGIATAN ==================== -->
        <div x-show="showJadwalModal" 
             x-cloak 
             class="fixed inset-0 z-50 overflow-y-auto" 
             @keydown.escape.window="showJadwalModal = false">
            <div class="min-h-screen px-4 flex items-center justify-center py-12">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
                     @click="showJadwalModal = false"></div>
                
                <div class="relative bg-white rounded-2xl max-w-xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-200 z-10">
                    
                    <!-- Header Modal -->
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#0B2A59]">Sub Menu 6</span>
                            <h3 class="text-base font-bold text-[#0B2A59] mt-1 leading-6">Form Input Jadwal Kegiatan</h3>
                            <p class="text-xs text-slate-500 leading-4 mt-0.5">Isikan data tahapan pelaksanaan usulan penelitian atau pengabdian masyarakat.</p>
                        </div>
                        <button type="button" 
                                @click="showJadwalModal = false" 
                                class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Notifikasi Error Validasi Modal -->
                    <div x-show="jadwalFormError" 
                         x-cloak 
                         class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 flex items-center gap-2 leading-4">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-text="jadwalFormError"></span>
                    </div>

                    <!-- Isi Form Modal (Urutan Wajib: Tahun ke berapa -> Nama Kegiatan -> Tanggal Mulai -> Tanggal Selesai) -->
                    <div class="space-y-4 text-xs">
                        
                        <!-- 1. Urutan Tahun -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 leading-4">
                                1. Urutan Tahun / Tahun ke berapa <span class="text-rose-600">*</span>
                            </label>
                            <select x-model.number="jadwalForm.tahun" 
                                    class="w-full h-11 px-3 border border-slate-300 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-[#0B2A59] focus:border-transparent bg-white">
                                <template x-for="t in parseInt(lamaKegiatanTahun) || 1" :key="t">
                                    <option :value="t" x-text="'Tahun ke-' + t"></option>
                                </template>
                                <option value="1" x-show="!lamaKegiatanTahun">Tahun ke-1</option>
                            </select>
                            <p class="text-[11px] text-slate-500 mt-1 leading-4">Pilih urutan tahun pelaksanaan untuk tahapan kegiatan ini.</p>
                        </div>

                        <!-- 2. Nama Kegiatan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 leading-4">
                                2. Nama Kegiatan <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" 
                                   x-model="jadwalForm.nama_kegiatan" 
                                   placeholder="Contoh: Pengujian laboratorium sensor rem cerdas kendaraan" 
                                   class="w-full h-11 px-3 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-transparent">
                            <p class="text-[11px] text-slate-500 mt-1 leading-4">Uraikan nama tahapan atau agenda kegiatan usulan.</p>
                        </div>

                        <!-- 3 & 4. Tanggal Mulai dan Tanggal Selesai -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 leading-4">
                                    3. Tanggal Mulai
                                </label>
                                <input type="date" 
                                       x-model="jadwalForm.tanggal_mulai" 
                                       class="w-full h-11 px-3 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-transparent">
                                <p class="text-[11px] text-slate-500 mt-1 leading-4">Tanggal dimulainya tahapan kegiatan.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 leading-4">
                                    4. Tanggal Selesai
                                </label>
                                <input type="date" 
                                       x-model="jadwalForm.tanggal_selesai" 
                                       :min="jadwalForm.tanggal_mulai"
                                       class="w-full h-11 px-3 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-transparent">
                                <p class="text-[11px] text-slate-500 mt-1 leading-4">Tanggal berakhirnya tahapan kegiatan.</p>
                            </div>
                        </div>

                    </div>

                    <!-- Footer Tombol Modal -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" 
                                @click="showJadwalModal = false" 
                                class="inline-flex items-center justify-center h-10 px-5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                            Batal
                        </button>
                        <button type="button" 
                                @click="saveJadwalModal()" 
                                class="inline-flex items-center justify-center gap-2 h-10 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="editingJadwalIndex !== null ? 'Perbarui Jadwal' : 'Simpan ke Jadwal Kegiatan'">Simpan ke Jadwal Kegiatan</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- ==================== SUB MENU 7: KELENGKAPAN LAIN ==================== -->
        <div x-show="step === 7" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-200 pb-4">
                    <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 7</span>
                    <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">7. Kelengkapan Lain</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">Pada bagian kelengkapan lain ada isian tambah mitra, tambah dana mitra, tambah dana tambahan dan tambah dokumen pendukung. Jika skema penelitian yang akan diajukan mewajibkan untuk ada mitra beserta dana mitra, maka isian tersebut wajib diisikan di bagian ini. Jika tidak ada syarat mitra dan dana mitra, maka isian pada bagian ini tidak wajib untuk diisi.</p>
                </div>

                <!-- Kotak Penentu Kewajiban Mitra Sesuai Skema Usulan -->
                <div class="p-5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-xs font-bold text-slate-800 leading-4 block">Ketentuan Kewajiban Mitra pada Skema Usulan</span>
                            <p class="text-xs text-slate-500 leading-4 mt-0.5">Tentukan apakah skema kegiatan yang dipilih mewajibkan mitra dan dana mitra dari luar.</p>
                        </div>
                        <div>
                            <span x-show="mitraWajib === '1'" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                Wajib Diisi (Ketentuan Skema)
                            </span>
                            <span x-show="mitraWajib === '0'" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-700 border border-slate-300">
                                Opsional (Skema Mandiri)
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <label class="p-3.5 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white"
                               :class="mitraWajib === '0' ? 'border-[#0B2A59] ring-2 ring-[#0B2A59]/20 shadow-xs' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="mitra_wajib" value="0" x-model="mitraWajib" class="mt-0.5 text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">Tidak Mewajibkan Mitra (Skema Mandiri)</div>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-4">Isian mitra, dana mitra, dan dokumen pendukung bersifat opsional / sukarela jika ada.</p>
                            </div>
                        </label>

                        <label class="p-3.5 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white"
                               :class="mitraWajib === '1' ? 'border-[#0B2A59] ring-2 ring-[#0B2A59]/20 shadow-xs' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="mitra_wajib" value="1" x-model="mitraWajib" class="mt-0.5 text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">Wajib Menyertakan Mitra & Dana Luar</div>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-4">Skema mewajibkan input nama mitra, dana mitra, dan unggah dokumen pendukung PDF saat finalisasi.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Form Isian 4 Komponen Kelengkapan Lain -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6" x-data="{
                    collabId: '{{ old('collaboration_id', $proposal->collaboration_id ?? '') }}',
                    collabs: {{ $activeCollaborations->map(fn($c) => ['id' => $c->id, 'nama' => $c->nama_mitra, 'nomor' => $c->nomor_mou_pks, 'tahun' => $c->tahun])->toJson() }},
                    onCollabSelect(val) {
                        this.collabId = val;
                        const found = this.collabs.find(c => c.id == val);
                        if (found) {
                            const nameInput = document.getElementById('edit_input_nama_mitra');
                            if (nameInput) nameInput.value = found.nama;
                        }
                    }
                }">
                    <!-- Integrasi Kerjasama MoU P3M -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Pilih Kerjasama Terdaftar di P3M (Opsional)
                        </label>
                        <select name="collaboration_id" x-model="collabId" @change="onCollabSelect($event.target.value)" class="w-full h-11 px-4 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] bg-white">
                            <option value="">-- Kemitraan Baru / Input Manual Mandiri --</option>
                            @foreach ($activeCollaborations as $ac)
                                <option value="{{ $ac->id }}" {{ old('collaboration_id', $proposal->collaboration_id) == $ac->id ? 'selected' : '' }}>
                                    {{ $ac->nama_mitra }} ({{ $ac->nomor_mou_pks ?? 'Tahun ' . $ac->tahun }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1 leading-4">Pilih jika usulan ini terhubung dengan kesepakatan kerjasama (MoU/PKS) yang telah ada di P3M.</p>
                    </div>

                    <!-- 1. Kelengkapan Lain (Mitra Kerjasama) -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Nama Mitra Kerjasama <span x-show="mitraWajib === '1'" class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="edit_input_nama_mitra" name="nama_mitra" value="{{ old('nama_mitra', $proposal->nama_mitra) }}" placeholder="Contoh: PT Trans Industri / Dinas Perhubungan" class="w-full h-11 px-4 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] @error('nama_mitra') border-rose-500 ring-1 ring-rose-500 @enderror">
                        @error('nama_mitra')
                            <p class="text-xs text-rose-600 mt-1.5 leading-4 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Bentuk Kontribusi Partisipasi Mitra
                        </label>
                        <input type="text" name="kontribusi_mitra" value="{{ old('kontribusi_mitra', $proposal->kontribusi_mitra) }}" placeholder="Contoh: Penyediaan sarana pengujian dan fasilitas lapangan" class="w-full h-11 px-4 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59]">
                    </div>

                    <!-- 2. Dana Mitra (dari luar) -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Dana Mitra (Dari Luar Rp) <span x-show="mitraWajib === '1'" class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-500">Rp</span>
                            <input type="number" step="1000" min="0" name="dana_mitra" value="{{ old('dana_mitra', $proposal->dana_mitra) }}" placeholder="0" class="w-full h-11 pl-10 pr-4 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] @error('dana_mitra') border-rose-500 ring-1 ring-rose-500 @enderror">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1 leading-4">Nominal dukungan dana segar (*in-cash*) dari pihak mitra.</p>
                        @error('dana_mitra')
                            <p class="text-xs text-rose-600 mt-1.5 leading-4 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 3. Dana Tambahan -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Dana Tambahan (Pendamping Rp)
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-500">Rp</span>
                            <input type="number" step="1000" min="0" name="dana_tambahan" value="{{ old('dana_tambahan', $proposal->dana_tambahan) }}" placeholder="0" class="w-full h-11 pl-10 pr-4 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] @error('dana_tambahan') border-rose-500 ring-1 ring-rose-500 @enderror">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1 leading-4">Dana pendamping dari sumber sah lainnya (jika ada).</p>
                        @error('dana_tambahan')
                            <p class="text-xs text-rose-600 mt-1.5 leading-4 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 4. Dokumen Pendukung -->
                    <div class="sm:col-span-2">
                        @if($proposal->file_mitra)
                            <div class="mb-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="text-slate-700">Berkas surat kesediaan mitra saat ini tersimpan: <strong>{{ basename($proposal->file_mitra) }}</strong></span>
                                </div>
                                <a href="{{ asset('storage/' . $proposal->file_mitra) }}" target="_blank" class="inline-flex items-center gap-1.5 font-bold text-[#0B2A59] hover:underline">
                                    <span>Unduh Dokumen</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        @endif
                        <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            {{ $proposal->file_mitra ? 'Perbarui Dokumen Kesediaan Mitra (Opsional)' : 'Dokumen Pendukung / Surat Kesediaan Mitra' }} <span x-show="mitraWajib === '1' && !'{{ $proposal->file_mitra }}'" class="text-rose-500">*</span>
                        </label>
                        <input type="file" name="file_mitra" accept=".pdf" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59]/10 file:text-[#0B2A59] hover:file:bg-[#0B2A59]/20 cursor-pointer border border-slate-300 rounded-xl p-1.5 @error('file_mitra') border-rose-500 ring-1 ring-rose-500 @enderror">
                        <p class="text-[11px] text-slate-500 mt-1 leading-4">Unggah surat pernyataan kesediaan mitra atau berkas MoU/PKS pendukung (Format PDF, maksimal 10 MB). {{ $proposal->file_mitra ? 'Kosongkan jika tidak ingin mengubah berkas yang ada.' : '' }}</p>
                        @error('file_mitra')
                            <p class="text-xs text-rose-600 mt-1.5 leading-4 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <button type="button" @click="step = 6" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali: Sub Menu 6</span>
                </button>
                <button type="button" @click="step = 8" class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors shadow-sm leading-4 cursor-pointer">
                    <span>Lanjut: Sub Menu 8 (Konfirmasi)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- ==================== SUB MENU 8: KONFIRMASI ==================== -->
        <div x-show="step === 8" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-200 pb-4">
                    <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#0B2A59] text-white">Sub Menu 8</span>
                    <h2 class="text-base font-bold text-[#0B2A59] mt-2 leading-6">8. Konfirmasi</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">Isian terakhir pada pengusulan proposal adalah Konfirmasi. Pada bagian ini, pengusul cukup memilih setuju untuk menyetuji ketentuan yang ada, dan memilih untuk menyelesaikan proses pengusulan.</p>
                </div>

                <!-- Panel Rekapitulasi Pra-Pengiriman 7 Sub-Menu -->
                <div class="p-5 rounded-xl bg-slate-50/80 border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-2.5">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">Rekapitulasi Pra-Pengiriman Usulan Kegiatan</span>
                        <span class="text-[11px] font-semibold text-slate-500 leading-3">Tahap 8 dari 8</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs leading-5">
                        <div class="p-3 bg-white rounded-lg border border-slate-200/80">
                            <span class="text-slate-500 block text-[11px] leading-4">Jenis &amp; Skema:</span>
                            <strong class="text-slate-900 capitalize block truncate mt-0.5" x-text="jenis + ' - ' + skema"></strong>
                        </div>

                        <div class="p-3 bg-white rounded-lg border border-slate-200/80">
                            <span class="text-slate-500 block text-[11px] leading-4">Susunan Tim Pengusul:</span>
                            <strong class="text-slate-900 block truncate mt-0.5" x-text="(members.length + 1) + ' Orang (1 Ketua, ' + members.length + ' Anggota)'"></strong>
                        </div>

                        <div class="p-3 bg-white rounded-lg border border-slate-200/80">
                            <span class="text-slate-500 block text-[11px] leading-4">Target Luaran &amp; Jadwal:</span>
                            <strong class="text-slate-900 block truncate mt-0.5" x-text="luaran.length + ' Luaran • ' + jadwal.length + ' Agenda Tahapan'"></strong>
                        </div>

                        <div class="p-3 bg-white rounded-lg border border-slate-200/80">
                            <span class="text-slate-500 block text-[11px] leading-4">Total Anggaran (RAB):</span>
                            <strong class="text-[#0B2A59] text-sm font-bold block truncate mt-0.5" x-text="formatRupiah(grandTotal)"></strong>
                        </div>
                    </div>

                    <div class="text-[11px] text-slate-500 pt-1 leading-4 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Pastikan seluruh berkas usulan proposal dan kelengkapan dokumen telah ditinjau sebelum melakukan pengiriman usulan.</span>
                    </div>
                </div>

                <!-- Pilihan Setuju / Tidak Setuju Sesuai Dokumen Acuan -->
                <div class="p-5 rounded-xl border border-slate-200 bg-white space-y-3">
                    <label class="block text-xs font-bold text-slate-800 leading-4">
                        Pernyataan Persetujuan &amp; Konfirmasi Pengusulan <span class="text-rose-500">*</span>
                    </label>
                    <div class="space-y-3 pt-1">
                        <!-- Opsi 1: Setuju -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition-all"
                               :class="persetujuan === '1' ? 'border-[#0B2A59] bg-blue-50/40 ring-2 ring-[#0B2A59]/20 shadow-xs' : 'border-slate-200 hover:bg-slate-50'">
                            <input type="radio" name="persetujuan_konfirmasi" value="1" x-model="persetujuan" class="mt-0.5 text-[#0B2A59] focus:ring-[#0B2A59]">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">Setuju (Menyetujui Ketentuan Pengusulan P3M PKTJ)</div>
                                <p class="text-[11px] text-slate-600 mt-1 leading-5">
                                    Saya menyetujui seluruh ketentuan pengusulan yang berlaku di lingkungan P3M Politeknik Keselamatan Transportasi Jalan, menyatakan kebenaran data personalia dan anggaran yang diajukan, serta bersedia mematuhi kode etik akademik.
                                </p>
                            </div>
                        </label>

                        <!-- Opsi 2: Tidak Setuju -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition-all"
                               :class="persetujuan === '0' ? 'border-rose-400 bg-rose-50/40 ring-2 ring-rose-400/20 shadow-xs' : 'border-slate-200 hover:bg-slate-50'">
                            <input type="radio" name="persetujuan_konfirmasi" value="0" x-model="persetujuan" class="mt-0.5 text-rose-600 focus:ring-rose-600">
                            <div>
                                <div class="text-xs font-bold text-slate-900 leading-4">Tidak Setuju (Belum Dapat Menyetujui Ketentuan)</div>
                                <p class="text-[11px] text-slate-600 mt-1 leading-5">
                                    Belum dapat menyetujui ketentuan (usulan hanya dapat disimpan sebagai draf sementara dan belum dapat diajukan ke P3M).
                                </p>
                            </div>
                        </label>
                    </div>

                    @error('persetujuan_konfirmasi')
                        <p class="text-xs text-rose-600 mt-2 leading-4 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Aksi: Simpan Draf vs Kirim Usulan -->
                <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <button type="button" @click="step = 7" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Kembali: Sub Menu 7</span>
                    </button>

                    <div class="flex items-center gap-3 w-full sm:w-auto flex-col sm:flex-row">
                        <!-- Simpan Draf (Selalu Aktif) -->
                        <button type="submit" name="action_type" value="draft" class="w-full sm:w-auto inline-flex items-center justify-center h-11 px-6 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors leading-4 cursor-pointer">
                            Simpan sebagai Draf Usulan
                        </button>

                        <!-- Kirim Usulan (Aktif jika Setuju) -->
                        <button type="submit" name="action_type" value="diajukan" :disabled="persetujuan !== '1'"
                                :class="persetujuan === '1' ? 'bg-[#0B2A59] hover:bg-blue-900 text-white cursor-pointer shadow-sm' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                                class="w-full sm:w-auto inline-flex items-center justify-center h-11 px-6 rounded-xl text-xs font-semibold transition-all leading-4">
                            Kirimkan Usulan ke P3M PKTJ
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </form>

</div>
@endsection
