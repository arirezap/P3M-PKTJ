@extends('layouts.dashboard')

@section('title', 'Formulir Laporan Kegiatan - ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Peneliti & Pelaksana')

@section('content')
@php
    $finalReport = $proposal->finalReport;
    $resolvedIdentitas = $finalReport
        ? $finalReport->resolvedIdentitas($proposal)
        : [
            'jenis' => $proposal->jenis,
            'judul' => $proposal->judul,
            'abstrak' => $proposal->abstrak,
            'kata_kunci' => $proposal->kata_kunci,
            'bidang_fokus' => $proposal->bidang_fokus,
            'topik_kegiatan' => $proposal->topik_kegiatan,
            'tahun' => $proposal->tahun_anggaran,
            'lokasi_penelitian' => $proposal->lokasi_kegiatan,
        ];

    $selectedJenis = old('jenis', $resolvedIdentitas['jenis']);
    $isPkm = $selectedJenis === 'pengabdian';
    $jenisLabel = $isPkm ? 'Pengabdian kepada Masyarakat' : 'Penelitian';

    $existingLuaran = $finalReport?->capaian_luaran ?? [];
    $initialLuaranItems = old('luaran_items');
    if (!is_array($initialLuaranItems) || $initialLuaranItems === []) {
        $initialLuaranItems = $finalReport
            ? $finalReport->normalizedLuaranItems($proposal)
            : (is_array($proposal->luaran_target) && count($proposal->luaran_target) > 0
                ? collect($proposal->luaran_target)->values()->map(fn ($target) => [
                    'jenis' => (string) ($target['jenis'] ?? 'Jurnal Nasional'),
                    'keterangan' => (string) ($target['keterangan'] ?? ''),
                    'status_capaian' => 'proses',
                    'tautan' => '',
                    'file_bukti' => null,
                ])->all()
                : [[
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => '',
                    'status_capaian' => 'proses',
                    'tautan' => '',
                    'file_bukti' => null,
                ]]);
    } else {
        $initialLuaranItems = collect($initialLuaranItems)->values()->map(fn ($item) => [
            'jenis' => (string) ($item['jenis'] ?? 'Jurnal Nasional'),
            'keterangan' => (string) ($item['keterangan'] ?? ''),
            'status_capaian' => (string) ($item['status_capaian'] ?? 'proses'),
            'tautan' => (string) ($item['tautan'] ?? ''),
            'file_bukti' => !empty($item['existing_file']) ? (string) $item['existing_file'] : null,
        ])->all();
    }

    $initialMembers = old('members');
    if (!is_array($initialMembers)) {
        $initialMembers = $proposal->members->map(fn ($m) => [
            'kategori_anggota' => $m->kategori_anggota ?: ($m->peran === 'mahasiswa' ? 'taruna' : 'internal'),
            'peran' => $m->peran ?: ($m->kategori_anggota === 'taruna' ? 'mahasiswa' : 'dosen_anggota'),
            'nama' => $m->nama,
            'nidn_nim' => $m->nidn_nim ?? '',
            'nip_nik' => $m->nip_nik ?? '',
            'jabatan_fungsional' => $m->jabatan_fungsional ?? '',
            'prodi' => $m->prodi ?? '',
            'asal_instansi' => $m->asal_instansi ?? '',
            'fakultas_prodi' => $m->fakultas_prodi ?? '',
            'negara' => $m->negara ?? 'Indonesia',
            'angkatan' => $m->angkatan ?? '',
            'tugas' => $m->tugas ?? '',
        ])->values()->all();
    }

    $kategoriOptions = $kategoriBelanja ?? \App\Models\ProposalBudget::CATEGORIES;
    $existingRealisasi = is_array($finalReport?->rincian_realisasi) ? $finalReport->rincian_realisasi : [];
    $existingRealisasiByUraian = collect($existingRealisasi)->keyBy('uraian');

    $budgetRows = $proposal->budgets->values()->map(function ($b, $idx) use ($existingRealisasiByUraian, $kategoriOptions) {
        $savedRow = $existingRealisasiByUraian->get($b->uraian);
        $defaultRealisasi = old('realisasi.' . $idx . '.realisasi', $savedRow['realisasi'] ?? $b->total_harga);

        return [
            'kategori' => $b->kategori_belanja,
            'kategori_label' => $kategoriOptions[$b->kategori_belanja] ?? ucwords(str_replace('_', ' ', $b->kategori_belanja)),
            'uraian' => $b->uraian,
            'anggaran_usulan' => (float) $b->total_harga,
            'realisasi' => (float) $defaultRealisasi,
            'keterangan' => old('realisasi.' . $idx . '.keterangan', $savedRow['keterangan'] ?? 'Sesuai nota kuitansi'),
            'is_tambahan' => false,
        ];
    })->all();

    $existingProposalUraians = $proposal->budgets->pluck('uraian')->all();
    foreach ($existingRealisasi as $row) {
        $isExtra = !empty($row['is_tambahan']) || (!empty($row['uraian']) && !in_array($row['uraian'], $existingProposalUraians, true));
        if ($isExtra) {
            $kat = (string) ($row['kategori'] ?? 'lainnya');
            $budgetRows[] = [
                'kategori' => $kat,
                'kategori_label' => $kategoriOptions[$kat] ?? ucwords(str_replace('_', ' ', $kat)),
                'uraian' => (string) ($row['uraian'] ?? ''),
                'anggaran_usulan' => (float) ($row['anggaran_usulan'] ?? 0),
                'realisasi' => (float) ($row['realisasi'] ?? 0),
                'keterangan' => (string) ($row['keterangan'] ?? ''),
                'is_tambahan' => true,
            ];
        }
    }

    $initialStep = (int) request('sub', $currentStep ?? 1);
    if ($errors->hasAny(['file_laporan_akhir', 'nama_berkas_laporan', 'ringkasan_hasil', 'luaran', 'luaran_items', 'luaran_files', 'luaran_files.*'])) {
        $initialStep = 2;
    } elseif ($errors->hasAny(['realisasi', 'total_realisasi_anggaran', 'file_bukti_spj'])) {
        $initialStep = 3;
    } elseif ($errors->has('pernyataan_keaslian')) {
        $initialStep = 4;
    }
    $initialStep = min(4, max(1, $initialStep));
@endphp

<div class="space-y-6"
     x-data="{
        step: {{ $initialStep }},
        editIdentity: false,
        adaPerubahanAnggota: {{ old('ada_perubahan_anggota') ? 'true' : 'false' }},
        members: @js($initialMembers),
        dosenDirectory: @js($dosenDirectory ?? []),
        kategoriOptions: @js($kategoriOptions),
        luaranItems: @js($initialLuaranItems),
        integritasChecked: {{ old('pernyataan_keaslian') ? 'true' : 'false' }},
        selectedReportFile: '',
        selectedSpjFile: '',
        totalRabAwal: {{ (float) $proposal->total_anggaran }},
        realisasiRows: @js($budgetRows),
        manualRealisasi: {{ (float) old('total_realisasi_anggaran', $finalReport?->total_realisasi_anggaran ?? $proposal->total_anggaran) }},
        addMember(kategori) {
            this.members.push({
                kategori_anggota: kategori,
                peran: kategori === 'taruna' ? 'mahasiswa' : 'dosen_anggota',
                nama: '',
                nidn_nim: '',
                nip_nik: '',
                jabatan_fungsional: '',
                prodi: '',
                asal_instansi: kategori === 'eksternal' ? '' : 'Politeknik Keselamatan Transportasi Jalan',
                fakultas_prodi: '',
                negara: 'Indonesia',
                angkatan: '',
                tugas: ''
            });
        },
        removeMember(idx) {
            this.members.splice(idx, 1);
        },
        selectInternalDosen(idx, userId) {
            const found = this.dosenDirectory.find(d => String(d.id) === String(userId));
            if (!found) return;
            this.members[idx].nama = found.name;
            this.members[idx].nidn_nim = found.nidn_nip || '';
            this.members[idx].nip_nik = found.nip_nik || '';
            this.members[idx].jabatan_fungsional = found.jabatan_fungsional || '';
            this.members[idx].prodi = found.prodi_code || '';
        },
        addLuaranItem() {
            this.luaranItems.push({
                jenis: 'Jurnal Nasional',
                keterangan: '',
                status_capaian: 'proses',
                tautan: '',
                file_bukti: null
            });
        },
        removeLuaranItem(idx) {
            if (this.luaranItems.length <= 1) return;
            this.luaranItems.splice(idx, 1);
        },
        addRealisasiRow() {
            this.realisasiRows.push({
                kategori: 'lainnya',
                kategori_label: this.kategoriOptions['lainnya'] || 'Operasional & Lainnya',
                uraian: '',
                anggaran_usulan: 0,
                realisasi: 0,
                keterangan: '',
                is_tambahan: true
            });
        },
        removeRealisasiRow(idx) {
            if (!this.realisasiRows[idx] || !this.realisasiRows[idx].is_tambahan) return;
            this.realisasiRows.splice(idx, 1);
        },
        get hasBudgets() {
            return this.realisasiRows.length > 0;
        },
        get totalRealisasiLive() {
            if (!this.hasBudgets) {
                return parseFloat(this.manualRealisasi) || 0;
            }
            return this.realisasiRows.reduce((sum, r) => sum + (parseFloat(r.realisasi) || 0), 0);
        },
        get isOverBudget() {
            return this.totalRabAwal > 0 && this.totalRealisasiLive > this.totalRabAwal;
        },
        get persentaseSerapan() {
            if (this.totalRabAwal <= 0) return 0;
            return Math.round((this.totalRealisasiLive / this.totalRabAwal) * 100);
        },
        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num || 0);
        }
     }">

    <!-- Breadcrumb & Header Halaman -->
    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Beranda</a>
                <span>/</span>
                <a href="{{ route('dosen.activities.index', ['fase' => 'laporan']) }}" class="hover:text-[#0B2A59] hover:underline">Usulan &amp; Kegiatan Saya</a>
                <span>/</span>
                <a href="{{ route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'laporan']) }}" class="hover:text-[#0B2A59] hover:underline">{{ $proposal->kode_usulan }}</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Formulir Laporan Kegiatan</span>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">
                    Penyampaian Laporan Akhir Kegiatan ({{ $jenisLabel }})
                </h1>
                <span class="px-3 py-1 rounded-full text-xs font-semibold capitalize {{ $isPkm ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-[#0B2A59] border border-blue-200' }} leading-4">
                    {{ $jenisLabel }}
                </span>
            </div>

            <p class="text-xs text-slate-600 leading-5 max-w-4xl">
                Lengkapi 4 langkah pelaporan berikut. Data identitas, tim pelaksana, target luaran, dan RAB awal telah diwarisi otomatis dari Proposal.
            </p>
        </div>

        <a href="{{ route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'laporan']) }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4 self-start">
            Kembali ke Ruang Kerja
        </a>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs leading-5 font-medium">
            {{ session('success') }}
        </div>
    @endif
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

    <!-- Indikator Navigasi 4 Langkah -->
    <div class="bg-white border border-slate-200 rounded-2xl p-3 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
            @foreach([
                1 => '1. Identitas & Anggota',
                2 => '2. Berkas & Luaran',
                3 => '3. Realisasi Anggaran',
                4 => '4. Ringkasan & Kirim',
            ] as $sNum => $sLabel)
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

    <!-- Formulir Tunggal 4 Langkah -->
    <form method="POST" action="{{ route('dosen.proposals.final-report.store', $proposal) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- ==================== LANGKAH 1: VERIFIKASI IDENTITAS (+ ABSTRAK) & ANGGOTA ==================== -->
        <div x-show="step === 1" class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-[#0B2A59] leading-6">1. Verifikasi Identitas, Abstrak &amp; Anggota Tim</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-4">Data identitas dan susunan tim diwarisi dari Proposal. Sempurnakan abstrak akhir atau klik Ubah Identitas jika ada penyesuaian.</p>
                    </div>
                    <button type="button"
                            @click="editIdentity = !editIdentity"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 border border-blue-200 self-start sm:self-auto">
                        <span x-text="editIdentity ? 'Tutup Ubah Identitas' : 'Ubah Identitas'">Ubah Identitas</span>
                    </button>
                </div>

                <!-- Ringkasan Otomatis 7 Atribut Identitas -->
                <div x-show="!editIdentity" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Jenis Kegiatan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $jenisLabel }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Tahun Pelaksanaan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['tahun'] }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Bidang Fokus</span>
                        <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['bidang_fokus'] ?: '-' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Lokasi Pelaksanaan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['lokasi_penelitian'] ?: '-' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 sm:col-span-2">
                        <span class="text-slate-500 block">Topik Kegiatan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['topik_kegiatan'] ?: '-' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 sm:col-span-2">
                        <span class="text-slate-500 block">Kata Kunci</span>
                        <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['kata_kunci'] ?: '-' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 sm:col-span-2 lg:col-span-4">
                        <span class="text-slate-500 block">Judul Laporan Kegiatan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $resolvedIdentitas['judul'] }}</strong>
                    </div>
                </div>

                <!-- Panel Edit 7 Atribut Identitas (Lipat) -->
                <div x-show="editIdentity" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kegiatan</label>
                        <select name="jenis" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                            <option value="penelitian" {{ $selectedJenis === 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                            <option value="pengabdian" {{ $selectedJenis === 'pengabdian' ? 'selected' : '' }}>Pengabdian kepada Masyarakat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Pelaksanaan</label>
                        <input type="number" name="tahun_anggaran" value="{{ old('tahun_anggaran', $resolvedIdentitas['tahun']) }}" min="2020" max="2099"
                               class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Laporan Kegiatan</label>
                        <input type="text" name="judul" value="{{ old('judul', $resolvedIdentitas['judul']) }}" maxlength="500"
                               class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kata Kunci</label>
                        <input type="text" name="kata_kunci" value="{{ old('kata_kunci', $resolvedIdentitas['kata_kunci']) }}"
                               class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Fokus</label>
                        <input type="text" name="bidang_fokus" value="{{ old('bidang_fokus', $resolvedIdentitas['bidang_fokus']) }}"
                               class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Topik Kegiatan</label>
                        <input type="text" name="topik_kegiatan" value="{{ old('topik_kegiatan', $resolvedIdentitas['topik_kegiatan']) }}"
                               class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Pelaksanaan</label>
                        <input type="text" name="lokasi_kegiatan" value="{{ old('lokasi_kegiatan', $resolvedIdentitas['lokasi_penelitian']) }}"
                               class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                    </div>
                </div>

                <!-- Kolom Abstrak Laporan (Selalu Terbuka) -->
                <div class="space-y-2">
                    <label for="identitas_abstrak" class="block text-xs font-bold text-slate-900 leading-4">
                        Abstrak Laporan Kegiatan
                    </label>
                    <p class="text-xs text-slate-500 leading-4">Sempurnakan abstrak akhir yang mencakup tujuan, metode, temuan utama, dan kesimpulan {{ strtolower($jenisLabel) }}.</p>
                    <textarea id="identitas_abstrak"
                              name="abstrak"
                              rows="4"
                              class="w-full rounded-xl border border-slate-300 p-3 text-xs text-slate-800 leading-5 focus:outline-none focus:ring-2 focus:ring-[#0B2A59]/20 focus:border-[#0B2A59]">{{ old('abstrak', $resolvedIdentitas['abstrak']) }}</textarea>
                </div>

                <!-- Susunan Anggota Tim (Pewarisan Proposal + Editor Perubahan Terstruktur) -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 leading-5">Susunan Tim Pelaksana (Otomatis dari Proposal)</h3>
                            <p class="text-xs text-slate-500 mt-1">Daftar personalia yang tercatat pada usulan awal. Aktifkan perubahan di bawah bila terdapat pergantian anggota.</p>
                        </div>
                        <label class="inline-flex items-center gap-2 px-3 py-2 min-h-[44px] rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-800 cursor-pointer flex-shrink-0">
                            <input type="checkbox"
                                   name="ada_perubahan_anggota"
                                   value="1"
                                   x-model="adaPerubahanAnggota"
                                   class="w-4 h-4 rounded border-slate-300 text-[#0B2A59] focus:ring-[#0B2A59]">
                            <span>Terdapat perubahan anggota tim</span>
                        </label>
                    </div>

                    <div x-show="!adaPerubahanAnggota" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                        <div class="p-3 rounded-xl border border-blue-200 bg-blue-50/40 space-y-1">
                            <div class="font-bold text-[#0B2A59]">{{ $proposal->ketua?->name ?? 'Ketua Pelaksana' }}</div>
                            <div class="text-slate-600">Ketua Pelaksana</div>
                            <div class="text-slate-500">NIDN/NIP: {{ $proposal->ketua?->nidn_nip ?? '-' }}</div>
                        </div>
                        @foreach($proposal->members as $member)
                            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-1">
                                <div class="font-bold text-slate-900">{{ $member->nama_anggota ?? $member->nama }}</div>
                                <div class="text-slate-600 capitalize">{{ str_replace('_', ' ', $member->peran) }}</div>
                                @if($member->nidn_nim)
                                    <div class="text-slate-500">NIDN/Notar: {{ $member->nidn_nim }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Editor Perubahan Anggota Tim Terstruktur -->
                    <div x-show="adaPerubahanAnggota" x-cloak class="p-4 sm:p-5 rounded-2xl border border-blue-200 bg-blue-50/30 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-bold text-[#0B2A59]">Editor Susunan Anggota Tim Terbaru (Ketua tetap: {{ $proposal->ketua?->name ?? '-' }})</span>
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" @click="addMember('internal')"
                                        class="min-h-[44px] px-3 py-2 rounded-xl border border-[#0B2A59] bg-white hover:bg-blue-50 text-xs font-semibold text-[#0B2A59] cursor-pointer">
                                    + Dosen Internal
                                </button>
                                <button type="button" @click="addMember('eksternal')"
                                        class="min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                    + Dosen Eksternal
                                </button>
                                <button type="button" @click="addMember('taruna')"
                                        class="min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                    + Taruna PKTJ
                                </button>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(m, idx) in members" :key="idx">
                                <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3 text-xs">
                                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2">
                                        <span class="font-bold text-[#0B2A59]"
                                              x-text="(idx + 1) + '. ' + (m.kategori_anggota === 'eksternal' ? 'Dosen Eksternal' : (m.kategori_anggota === 'taruna' ? 'Taruna / Mahasiswa PKTJ' : 'Dosen Internal PKTJ'))"></span>
                                        <button type="button" @click="removeMember(idx)"
                                                class="min-h-[44px] px-3 py-1 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 font-semibold hover:bg-rose-100 cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>

                                    <input type="hidden" :name="`members[${idx}][kategori_anggota]`" x-model="m.kategori_anggota">
                                    <input type="hidden" :name="`members[${idx}][peran]`" x-model="m.peran">

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <template x-if="m.kategori_anggota === 'internal'">
                                            <div>
                                                <label class="block font-semibold text-slate-700 mb-1">Pilih dari Direktori Dosen PKTJ</label>
                                                <select @change="selectInternalDosen(idx, $event.target.value)"
                                                        class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                                    <option value="">-- Pilih Dosen Internal --</option>
                                                    <template x-for="d in dosenDirectory" :key="d.id">
                                                        <option :value="d.id" x-text="d.name + (d.prodi_code ? ' (' + d.prodi_code + ')' : '')"></option>
                                                    </template>
                                                </select>
                                            </div>
                                        </template>

                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-600">*</span></label>
                                            <input type="text" :name="`members[${idx}][nama]`" x-model="m.nama" :required="adaPerubahanAnggota"
                                                   class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                        </div>

                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1" x-text="m.kategori_anggota === 'taruna' ? 'Notar / NIM' : 'NIDN / NIP'"></label>
                                            <input type="text" :name="`members[${idx}][nidn_nim]`" x-model="m.nidn_nim"
                                                   class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                        </div>

                                        <template x-if="m.kategori_anggota === 'eksternal'">
                                            <div>
                                                <label class="block font-semibold text-slate-700 mb-1">Asal Instansi</label>
                                                <input type="text" :name="`members[${idx}][asal_instansi]`" x-model="m.asal_instansi"
                                                       class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                            </div>
                                        </template>

                                        <template x-if="m.kategori_anggota !== 'eksternal'">
                                            <div>
                                                <label class="block font-semibold text-slate-700 mb-1">Program Studi</label>
                                                <select :name="`members[${idx}][prodi]`" x-model="m.prodi"
                                                        class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                                    <option value="">-- Pilih Prodi PKTJ --</option>
                                                    @foreach(($prodis ?? []) as $p)
                                                        @php $pLabel = trim(($p->jenjang ? $p->jenjang.' ' : '').$p->kode_prodi); @endphp
                                                        <option value="{{ $pLabel }}">{{ $pLabel }} - {{ $p->nama_prodi }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </template>

                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Peran / Tugas di Tim</label>
                                            <input type="text" :name="`members[${idx}][tugas]`" x-model="m.tugas"
                                                   placeholder="Contoh: Pengujian lapangan"
                                                   class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <div x-show="members.length === 0" class="p-4 rounded-xl border border-dashed border-slate-300 bg-white text-xs text-slate-500 text-center">
                                Belum ada anggota tambahan tercatat. Klik tombol di atas untuk menambah anggota tim.
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs">
                        <label for="perubahan_anggota" class="font-bold text-slate-800 leading-4 block">
                            Catatan Perubahan Anggota Tim (Opsional)
                        </label>
                        <textarea id="perubahan_anggota"
                                  name="perubahan_anggota"
                                  rows="2"
                                  placeholder="Kosongkan jika susunan tim tetap sesuai proposal awal..."
                                  class="w-full rounded-xl border border-slate-300 p-3 text-xs leading-5">{{ old('perubahan_anggota', $finalReport?->perubahan_anggota) }}</textarea>
                    </div>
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
                    <span>Lanjut: Berkas &amp; Luaran</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- ==================== LANGKAH 2: BERKAS LAPORAN AKHIR & BUKTI LUARAN TEREALISASI ==================== -->
        <div x-show="step === 2" x-cloak class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">2. Berkas Laporan Akhir &amp; Bukti Luaran Terealisasi</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">Unggah naskah Laporan Akhir (PDF maks. 20 MB), ringkasan hasil, dan mutakhirkan capaian luaran kegiatan.</p>
                </div>

                <!-- Unggah Naskah Laporan Akhir & Keterangan Nama Berkas -->
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-4">
                    <div class="space-y-1">
                        <label for="nama_berkas_laporan" class="block text-xs font-bold text-slate-800 leading-4">
                            Keterangan / Nama Berkas Laporan (Opsional)
                        </label>
                        <input id="nama_berkas_laporan"
                               type="text"
                               name="nama_berkas_laporan"
                               value="{{ old('nama_berkas_laporan', $finalReport?->nama_berkas_laporan) }}"
                               maxlength="255"
                               placeholder="Contoh: Laporan Akhir Riset Keselamatan Jalan 2026"
                               class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <label class="block text-xs font-bold text-slate-900 leading-4">
                            Berkas Laporan Akhir Lengkap (PDF, Maks. 20 MB) <span class="text-rose-600">*</span>
                        </label>
                        @if($finalReport?->file_laporan_akhir)
                            <a href="{{ asset('storage/' . $finalReport->file_laporan_akhir) }}" target="_blank"
                               class="text-xs font-bold text-[#0B2A59] hover:underline">
                                Unduh Berkas Saat Ini
                            </a>
                        @endif
                    </div>

                    <input type="file"
                           name="file_laporan_akhir"
                           accept=".pdf"
                           @change="selectedReportFile = $event.target.files[0] ? $event.target.files[0].name : ''"
                           class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">
                    @error('file_laporan_akhir')
                        <p class="text-xs text-rose-700 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ringkasan Hasil -->
                <div class="space-y-2 text-xs">
                    <label for="ringkasan_hasil" class="font-bold text-slate-800 leading-4 block">
                        Ringkasan Hasil Kegiatan / Kesimpulan Akhir
                    </label>
                    <textarea id="ringkasan_hasil"
                              name="ringkasan_hasil"
                              rows="3"
                              placeholder="Uraikan temuan utama atau dampak pelaksanaan kegiatan..."
                              class="w-full rounded-xl border border-slate-300 p-3 text-xs leading-5">{{ old('ringkasan_hasil', $finalReport?->ringkasan_hasil) }}</textarea>
                </div>

                <!-- Acuan Target Luaran dari Proposal -->
                @if(!empty($proposal->luaran_target))
                    <div class="p-4 rounded-xl border border-blue-200 bg-blue-50/40 space-y-2 text-xs">
                        <div class="font-bold text-[#0B2A59]">Acuan Target Luaran yang Dijanjikan di Proposal:</div>
                        <ul class="list-disc list-inside space-y-1 text-slate-700">
                            @foreach($proposal->luaran_target as $lt)
                                <li>
                                    <strong>{{ $lt['jenis'] ?? '-' }}</strong>: {{ $lt['keterangan'] ?? '-' }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Daftar Capaian Luaran & Unggah Berkas Bukti Hasil Luaran -->
                <div class="space-y-4 pt-2 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-[#0B2A59] leading-5">Capaian Luaran &amp; Berkas Bukti Hasil Luaran</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-4">Mutakhirkan status tiap luaran dan unggah berkas bukti hasil luaran (PDF, ZIP, atau RAR maks. 20 MB, opsional jika masih dalam proses).</p>
                        </div>
                        <button type="button" @click="addLuaranItem()"
                                class="min-h-[44px] px-4 py-2 rounded-xl border border-[#0B2A59] bg-white hover:bg-blue-50 text-xs font-bold text-[#0B2A59] cursor-pointer flex-shrink-0">
                            Tambah Luaran
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(item, idx) in luaranItems" :key="idx">
                            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 space-y-3 text-xs">
                                <div class="flex items-center justify-between gap-2 border-b border-slate-200 pb-2">
                                    <span class="font-bold text-[#0B2A59]" x-text="'Luaran ' + (idx + 1)"></span>
                                    <button type="button"
                                            @click="removeLuaranItem(idx)"
                                            :disabled="luaranItems.length <= 1"
                                            class="min-h-[44px] px-3 py-1 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 font-semibold hover:bg-rose-100 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                                        Hapus
                                    </button>
                                </div>

                                <input type="hidden" :name="`luaran_items[${idx}][existing_file]`" x-model="item.file_bukti">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">Jenis Luaran <span class="text-rose-600">*</span></label>
                                        <select :name="`luaran_items[${idx}][jenis]`" x-model="item.jenis" required
                                                class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                                            @foreach(\App\Models\ProposalFinalReport::OUTPUT_TYPES as $outType)
                                                <option value="{{ $outType }}">{{ $outType }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">Status Capaian</label>
                                        <select :name="`luaran_items[${idx}][status_capaian]`" x-model="item.status_capaian"
                                                class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                                            @foreach(\App\Models\ProposalFinalReport::OUTPUT_STATUSES as $stKey => $stLabel)
                                                <option value="{{ $stKey }}">{{ $stLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">Judul / Nomor / Keterangan Capaian</label>
                                        <input type="text"
                                               :name="`luaran_items[${idx}][keterangan]`"
                                               x-model="item.keterangan"
                                               placeholder="Contoh: Artikel terbit di Jurnal Keselamatan Transportasi"
                                               class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">Tautan DOI / URL (Opsional)</label>
                                        <input type="text"
                                               :name="`luaran_items[${idx}][tautan]`"
                                               x-model="item.tautan"
                                               placeholder="https://..."
                                               class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                                    </div>

                                    <div class="md:col-span-2 space-y-2">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <label class="block font-semibold text-slate-700">Unggah Berkas Bukti Hasil Luaran (PDF / ZIP / RAR, Maks. 20 MB, Opsional)</label>
                                            <template x-if="item.file_bukti">
                                                <a :href="'{{ asset('storage') }}/' + item.file_bukti" target="_blank"
                                                   class="text-xs font-bold text-[#0B2A59] hover:underline">
                                                    Unduh Bukti Tersimpan
                                                </a>
                                            </template>
                                        </div>
                                        <input type="file"
                                               :name="`luaran_files[${idx}]`"
                                               accept=".pdf,.zip,.rar"
                                               class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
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
                    <span>Lanjut: Realisasi Anggaran</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- ==================== LANGKAH 3: REALISASI ANGGARAN 100% (PEMBANDING RAB AWAL) ==================== -->
        <div x-show="step === 3" x-cloak class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">3. Realisasi Anggaran 100% (Perbandingan RAB Awal)</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">Bandingkan langsung realisasi belanja terhadap rencana anggaran (RAB) Proposal dan unggah rekapitulasi SPJ.</p>
                </div>

                <!-- Kartu Perbandingan Langsung RAB Awal vs Realisasi -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Total RAB Awal (Proposal)</span>
                        <strong class="text-base font-bold text-slate-900 mt-1 block" x-text="formatRupiah(totalRabAwal)"></strong>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                        <span class="text-emerald-800 block">Total Realisasi Dilaporkan</span>
                        <strong class="text-base font-bold text-emerald-900 mt-1 block" x-text="formatRupiah(totalRealisasiLive)"></strong>
                    </div>
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-200">
                        <span class="text-[#0B2A59] block">Persentase Serapan</span>
                        <strong class="text-base font-bold text-[#0B2A59] mt-1 block" x-text="persentaseSerapan + '%'"></strong>
                    </div>
                </div>

                <!-- Peringatan Otomatis Jika Total Realisasi Melebihi RAB Awal -->
                <div x-show="isOverBudget" x-cloak class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 text-xs leading-5">
                    <strong>Perhatian Selisih Anggaran:</strong> Total realisasi yang Anda laporkan melebihi total RAB awal Proposal. Pengiriman laporan tetap diperbolehkan; pastikan seluruh pos tambahan disertai bukti SPJ yang sah.
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <span class="text-xs font-bold text-slate-700">Rincian Realisasi Belanja per Pos</span>
                    <button type="button" @click="addRealisasiRow()"
                            class="min-h-[44px] px-4 py-2 rounded-xl border border-[#0B2A59] bg-white hover:bg-blue-50 text-xs font-bold text-[#0B2A59] cursor-pointer self-start sm:self-auto">
                        Tambah Pos Realisasi
                    </button>
                </div>

                <div x-show="hasBudgets" class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                                <th class="py-3 px-4">Kategori Belanja</th>
                                <th class="py-3 px-4">Uraian Kebutuhan</th>
                                <th class="py-3 px-4 text-right">RAB Awal</th>
                                <th class="py-3 px-4 text-right w-44">Realisasi (Rp)</th>
                                <th class="py-3 px-4 text-right">Selisih</th>
                                <th class="py-3 px-4 w-56">Keterangan / Bukti</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <template x-for="(row, index) in realisasiRows" :key="index">
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-4 font-semibold text-slate-700 whitespace-nowrap">
                                        <template x-if="!row.is_tambahan">
                                            <div>
                                                <span x-text="row.kategori_label"></span>
                                                <input type="hidden" :name="`realisasi[${index}][kategori]`" x-model="realisasiRows[index].kategori">
                                            </div>
                                        </template>
                                        <template x-if="row.is_tambahan">
                                            <select :name="`realisasi[${index}][kategori]`"
                                                    x-model="realisasiRows[index].kategori"
                                                    class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-2 py-1 text-xs">
                                                @foreach($kategoriOptions as $katKey => $katLabel)
                                                    <option value="{{ $katKey }}">{{ $katLabel }}</option>
                                                @endforeach
                                            </select>
                                        </template>
                                    </td>
                                    <td class="py-3 px-4 text-slate-800">
                                        <template x-if="!row.is_tambahan">
                                            <span x-text="row.uraian"></span>
                                        </template>
                                        <template x-if="row.is_tambahan">
                                            <input type="text"
                                                   :name="`realisasi[${index}][uraian]`"
                                                   x-model="realisasiRows[index].uraian"
                                                   placeholder="Nama pos belanja tambahan"
                                                   required
                                                   class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                                        </template>
                                        <template x-if="!row.is_tambahan">
                                            <input type="hidden" :name="`realisasi[${index}][uraian]`" x-model="realisasiRows[index].uraian">
                                        </template>
                                        <input type="hidden" :name="`realisasi[${index}][anggaran_usulan]`" x-model="realisasiRows[index].anggaran_usulan">
                                        <input type="hidden" :name="`realisasi[${index}][is_tambahan]`" :value="row.is_tambahan ? 1 : 0">
                                    </td>
                                    <td class="py-3 px-4 text-right font-medium text-slate-700 whitespace-nowrap" x-text="formatRupiah(row.anggaran_usulan)"></td>
                                    <td class="py-2 px-4 text-right">
                                        <input type="number"
                                               :name="`realisasi[${index}][realisasi]`"
                                               x-model="realisasiRows[index].realisasi"
                                               min="0"
                                               step="1000"
                                               class="w-full min-h-[44px] rounded-xl border border-slate-300 text-right text-xs px-3 py-2">
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap font-semibold text-slate-600"
                                        x-text="formatRupiah((parseFloat(row.anggaran_usulan) || 0) - (parseFloat(row.realisasi) || 0))"></td>
                                    <td class="py-2 px-4">
                                        <input type="text"
                                               :name="`realisasi[${index}][keterangan]`"
                                               x-model="realisasiRows[index].keterangan"
                                               placeholder="Keterangan nota/SPJ"
                                               class="w-full min-h-[44px] rounded-xl border border-slate-300 text-xs px-3 py-2">
                                    </td>
                                    <td class="py-2 px-4 text-center">
                                        <template x-if="row.is_tambahan">
                                            <button type="button" @click="removeRealisasiRow(index)"
                                                    class="min-h-[44px] px-3 py-1 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 font-semibold hover:bg-rose-100 cursor-pointer">
                                                Hapus
                                            </button>
                                        </template>
                                        <template x-if="!row.is_tambahan">
                                            <span class="text-slate-400">-</span>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div x-show="!hasBudgets" x-cloak class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                    <label class="block font-bold text-slate-800">Total Serapan Anggaran (Rp)</label>
                    <input type="number"
                           name="total_realisasi_anggaran"
                           x-model="manualRealisasi"
                           min="0"
                           step="1000"
                           class="w-full max-w-sm min-h-[44px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                </div>

                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <label class="block text-xs font-bold text-slate-800 leading-4">
                            Berkas Rekapitulasi SPJ / Bukti Belanja (PDF / ZIP / RAR, Maks. 20 MB)
                        </label>
                        @if($finalReport?->file_bukti_spj)
                            <a href="{{ asset('storage/' . $finalReport->file_bukti_spj) }}" target="_blank"
                               class="text-xs font-bold text-[#0B2A59] hover:underline">
                                Unduh SPJ Saat Ini
                            </a>
                        @endif
                    </div>
                    <input type="file"
                           name="file_bukti_spj"
                           accept=".pdf,.zip,.rar"
                           @change="selectedSpjFile = $event.target.files[0] ? $event.target.files[0].name : ''"
                           class="block w-full min-h-[44px] text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B2A59] file:text-white hover:file:bg-blue-900 border border-slate-300 rounded-xl bg-white p-1">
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
                    <span>Lanjut: Ringkasan &amp; Kirim</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- ==================== LANGKAH 4: RINGKASAN & KIRIM LAPORAN ==================== -->
        <div x-show="step === 4" x-cloak class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">4. Ringkasan &amp; Kirim Laporan Kegiatan</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-4">Periksa kembali ringkasan pelaporan akhir dan centang pernyataan pertanggungjawaban sebelum mengirim ke P3M PKTJ.</p>
                </div>

                <!-- Rekapitulasi Pra-Pengiriman -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Jenis Kegiatan</span>
                        <strong class="text-slate-900 mt-1 block">{{ $jenisLabel }}</strong>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Berkas Laporan Akhir</span>
                        <strong class="text-slate-900 mt-1 block" x-text="selectedReportFile || (@js((bool) $finalReport?->file_laporan_akhir) ? 'Berkas PDF Tersimpan' : 'Belum Dipilih')"></strong>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">RAB Awal vs Realisasi</span>
                        <strong class="text-[#0B2A59] mt-1 block" x-text="formatRupiah(totalRealisasiLive) + ' (' + persentaseSerapan + '%)'"></strong>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 block">Berkas SPJ</span>
                        <strong class="text-slate-900 mt-1 block" x-text="selectedSpjFile || (@js((bool) $finalReport?->file_bukti_spj) ? 'Berkas SPJ Tersimpan' : 'Opsional')"></strong>
                    </div>
                </div>

                <!-- Kotak Centang Pernyataan Pertanggungjawaban -->
                <div class="p-5 rounded-xl border border-slate-200 bg-white space-y-2">
                    <label class="flex items-start gap-3 cursor-pointer min-h-[44px]">
                        <input type="checkbox"
                               name="pernyataan_keaslian"
                               value="1"
                               x-model="integritasChecked"
                               class="mt-1 w-5 h-5 rounded border-slate-300 text-[#0B2A59] focus:ring-[#0B2A59]">
                        <span class="text-xs text-slate-800 leading-5">
                            <strong class="block text-slate-900 mb-1">Pernyataan Pertanggungjawaban Laporan Kegiatan</strong>
                            Saya menyatakan bahwa naskah laporan akhir ini disusun dengan menjunjung tinggi kode etik akademik, bebas dari fabrikasi data dan plagiarisme, serta seluruh pembukuan realisasi belanja 100% didukung bukti pengeluaran sah.
                        </span>
                    </label>
                    @error('pernyataan_keaslian')
                        <p class="text-xs text-rose-700 font-medium leading-4">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Bilah Aksi Langkah 4 -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" @click="step = 3"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Sebelumnya</span>
                </button>

                <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                    <button type="submit" name="action_type" value="draft" formnovalidate
                            class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-6 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors leading-4">
                        Simpan Draf
                    </button>
                    <button type="submit" name="action_type" value="terkirim" :disabled="!integritasChecked"
                            :class="integritasChecked ? 'bg-[#0B2A59] hover:bg-blue-900 text-white shadow-sm' : 'bg-slate-200 text-slate-500 cursor-not-allowed'"
                            class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-6 py-2 rounded-xl text-xs font-bold transition-colors leading-4">
                        Kirim Laporan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
