@extends('layouts.admin')

@section('title', 'Pengaturan Skema & Periode Hibah')
@section('breadcrumb', 'Pengaturan / Skema & Periode Hibah')

@section('content')
<div class="space-y-6"
     @keydown.escape.window="schemeModalOpen = false; periodModalOpen = false;"
     x-data="{
        schemeModalOpen: false,
        periodModalOpen: false,
        schemeMode: 'create',
        periodMode: 'create',
        schemeAction: '{{ route('admin.settings.schemes.store') }}',
        periodAction: '{{ route('admin.settings.periods.store') }}',
        schemeForm: {
            nama_skema: '',
            jenis: 'penelitian',
            default_sumber_dana: 'DIPA PKTJ',
            plafon_anggaran: '',
            mitra_wajib: false,
            status_aktif: true,
            deskripsi: '',
            luaran_wajib: [{ jenis: 'Jurnal Nasional', keterangan: '' }]
        },
        periodForm: {
            nama_periode: '',
            tahun_anggaran: '{{ date('Y') }}',
            proposal_buka: '',
            proposal_tutup: '',
            monev_buka: '',
            monev_tutup: '',
            laporan_buka: '',
            laporan_tutup: '',
            pengumuman: '',
            status_aktif: true
        },
        openCreateScheme() {
            this.schemeMode = 'create';
            this.schemeAction = '{{ route('admin.settings.schemes.store') }}';
            this.schemeForm = {
                nama_skema: '',
                jenis: 'penelitian',
                default_sumber_dana: 'DIPA PKTJ',
                plafon_anggaran: '15000000',
                mitra_wajib: false,
                status_aktif: true,
                deskripsi: '',
                luaran_wajib: [{ jenis: 'Jurnal Nasional', keterangan: '' }]
            };
            this.schemeModalOpen = true;
        },
        openEditScheme(s) {
            this.schemeMode = 'edit';
            this.schemeAction = '{{ url('admin/settings/skema') }}/' + s.id;
            this.schemeForm = {
                nama_skema: s.nama_skema || '',
                jenis: s.jenis || 'penelitian',
                default_sumber_dana: s.default_sumber_dana || 'DIPA PKTJ',
                plafon_anggaran: s.plafon_anggaran ? String(Math.round(Number(s.plafon_anggaran))) : '',
                mitra_wajib: Boolean(s.mitra_wajib),
                status_aktif: Boolean(s.status_aktif),
                deskripsi: s.deskripsi || '',
                luaran_wajib: Array.isArray(s.luaran_wajib) && s.luaran_wajib.length > 0
                    ? s.luaran_wajib.map(l => ({ jenis: l.jenis || 'Jurnal Nasional', keterangan: l.keterangan || '' }))
                    : [{ jenis: 'Jurnal Nasional', keterangan: '' }]
            };
            this.schemeModalOpen = true;
        },
        addLuaranRow() {
            this.schemeForm.luaran_wajib.push({ jenis: 'Jurnal Nasional', keterangan: '' });
        },
        removeLuaranRow(idx) {
            if (this.schemeForm.luaran_wajib.length > 1) {
                this.schemeForm.luaran_wajib.splice(idx, 1);
            }
        },
        openCreatePeriod() {
            this.periodMode = 'create';
            this.periodAction = '{{ route('admin.settings.periods.store') }}';
            this.periodForm = {
                nama_periode: 'Hibah Penelitian & PkM TA {{ date('Y') }}',
                tahun_anggaran: '{{ date('Y') }}',
                proposal_buka: '',
                proposal_tutup: '',
                monev_buka: '',
                monev_tutup: '',
                laporan_buka: '',
                laporan_tutup: '',
                pengumuman: '',
                status_aktif: true
            };
            this.periodModalOpen = true;
        },
        openEditPeriod(p) {
            this.periodMode = 'edit';
            this.periodAction = '{{ url('admin/settings/periode') }}/' + p.id;
            this.periodForm = {
                nama_periode: p.nama_periode || '',
                tahun_anggaran: p.tahun_anggaran || '{{ date('Y') }}',
                proposal_buka: p.proposal_buka || '',
                proposal_tutup: p.proposal_tutup || '',
                monev_buka: p.monev_buka || '',
                monev_tutup: p.monev_tutup || '',
                laporan_buka: p.laporan_buka || '',
                laporan_tutup: p.laporan_tutup || '',
                pengumuman: p.pengumuman || '',
                status_aktif: Boolean(p.status_aktif)
            };
            this.periodModalOpen = true;
        }
     }">

    <!-- Header -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">
                Pengaturan Skema, Plafon Dana, &amp; Periode Hibah
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 max-w-3xl leading-5">
                Kelola daftar skema hibah beserta batas plafon anggaran dan luaran wajib, serta atur jadwal buka-tutup pengajuan Proposal, Monev, dan Laporan Akhir.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="openCreateScheme()"
                    class="min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold inline-flex items-center gap-2 leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Skema</span>
            </button>
            <button type="button" @click="openCreatePeriod()"
                    class="min-h-[44px] px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold inline-flex items-center gap-2 leading-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Tambah Periode</span>
            </button>
        </div>
    </div>

    <!-- Tab Navigasi -->
    <div class="bg-white border border-slate-200 rounded-2xl p-2 shadow-sm">
        <nav class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-semibold" aria-label="Tab Skema dan Periode">
            <a href="{{ route('admin.settings.schemes-periods.index', ['tab' => 'skema']) }}"
               class="flex items-center justify-between px-4 py-3 rounded-xl min-h-[44px] transition-colors {{ $activeTab === 'skema' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                <span>1. Katalog Skema &amp; Plafon Dana</span>
                <span class="px-2 py-1 rounded-full text-xs font-bold {{ $activeTab === 'skema' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $schemes->count() }}</span>
            </a>
            <a href="{{ route('admin.settings.schemes-periods.index', ['tab' => 'periode']) }}"
               class="flex items-center justify-between px-4 py-3 rounded-xl min-h-[44px] transition-colors {{ $activeTab === 'periode' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                <span>2. Jadwal Periode Hibah</span>
                <span class="px-2 py-1 rounded-full text-xs font-bold {{ $activeTab === 'periode' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $periods->count() }}</span>
            </a>
        </nav>
    </div>

    @if($activeTab === 'skema')
        <!-- TAB 1: DAFTAR SKEMA HIBAH -->
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-4 px-4 min-w-[240px]">Nama Skema &amp; Bidang</th>
                            <th class="py-4 px-4 min-w-[140px]">Sumber Dana</th>
                            <th class="py-4 px-4 min-w-[140px]">Plafon Dana</th>
                            <th class="py-4 px-4 min-w-[200px]">Luaran Wajib &amp; Mitra</th>
                            <th class="py-4 px-4 min-w-[100px]">Status</th>
                            <th class="py-4 px-4 text-right min-w-[200px]">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($schemes as $scheme)
                            @php
                                $usageCount = (int) ($schemeUsageCounts[$scheme->nama_skema] ?? 0);
                                $schemePayload = [
                                    'id' => $scheme->id,
                                    'nama_skema' => $scheme->nama_skema,
                                    'jenis' => $scheme->jenis,
                                    'default_sumber_dana' => $scheme->default_sumber_dana,
                                    'plafon_anggaran' => $scheme->plafon_anggaran,
                                    'mitra_wajib' => $scheme->mitra_wajib,
                                    'status_aktif' => $scheme->status_aktif,
                                    'deskripsi' => $scheme->deskripsi,
                                    'luaran_wajib' => $scheme->luaran_wajib ?? [],
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 align-top">
                                <td class="py-4 px-4 space-y-1">
                                    <div class="font-bold text-slate-900 text-sm leading-5">{{ $scheme->nama_skema }}</div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $scheme->jenis === 'pengabdian' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-[#0B2A59] border border-blue-200' }}">
                                            {{ $scheme->jenis === 'pengabdian' ? 'Pengabdian' : 'Penelitian' }}
                                        </span>
                                        <span class="text-slate-500">{{ $usageCount }} usulan terkait</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-700 font-semibold">{{ $scheme->default_sumber_dana }}</td>
                                <td class="py-4 px-4 font-bold text-[#0B2A59]">{{ $scheme->formattedPlafon() }}</td>
                                <td class="py-4 px-4 space-y-1">
                                    <div>
                                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $scheme->mitra_wajib ? 'bg-purple-50 text-purple-800 border border-purple-200' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $scheme->mitra_wajib ? 'Mitra Wajib' : 'Mitra Opsional' }}
                                        </span>
                                    </div>
                                    <div class="text-slate-600 leading-4">
                                        {{ count($scheme->luaran_wajib ?? []) }} luaran wajib:
                                        {{ collect($scheme->luaran_wajib ?? [])->pluck('jenis')->implode(', ') ?: '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold leading-4 {{ $scheme->status_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $scheme->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right space-y-2">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <button type="button" @click='openEditScheme(@json($schemePayload))'
                                                class="min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs leading-4">
                                            Ubah
                                        </button>
                                        <form method="POST" action="{{ route('admin.settings.schemes.toggle', $scheme) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="min-h-[44px] px-3 py-2 rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 font-semibold text-xs leading-4">
                                                {{ $scheme->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        @if($usageCount === 0)
                                            <form method="POST" action="{{ route('admin.settings.schemes.destroy', $scheme) }}" onsubmit="return confirm('Hapus skema hibah ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="min-h-[44px] px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-800 font-semibold text-xs leading-4">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 px-4 text-center text-slate-500 text-sm">Belum ada data skema hibah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- TAB 2: JADWAL PERIODE HIBAH -->
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                            <th class="py-4 px-4 min-w-[220px]">Periode &amp; Tahun</th>
                            <th class="py-4 px-4 min-w-[180px]">Jadwal Proposal</th>
                            <th class="py-4 px-4 min-w-[180px]">Jadwal Monev</th>
                            <th class="py-4 px-4 min-w-[180px]">Jadwal Laporan Akhir</th>
                            <th class="py-4 px-4 min-w-[100px]">Status</th>
                            <th class="py-4 px-4 text-right min-w-[200px]">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($periods as $period)
                            @php
                                $periodPayload = [
                                    'id' => $period->id,
                                    'nama_periode' => $period->nama_periode,
                                    'tahun_anggaran' => $period->tahun_anggaran,
                                    'proposal_buka' => $period->proposal_buka?->format('Y-m-d'),
                                    'proposal_tutup' => $period->proposal_tutup?->format('Y-m-d'),
                                    'monev_buka' => $period->monev_buka?->format('Y-m-d'),
                                    'monev_tutup' => $period->monev_tutup?->format('Y-m-d'),
                                    'laporan_buka' => $period->laporan_buka?->format('Y-m-d'),
                                    'laporan_tutup' => $period->laporan_tutup?->format('Y-m-d'),
                                    'pengumuman' => $period->pengumuman,
                                    'status_aktif' => $period->status_aktif,
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 align-top">
                                <td class="py-4 px-4 space-y-1">
                                    <div class="font-bold text-slate-900 text-sm leading-5">{{ $period->nama_periode }}</div>
                                    <div class="text-slate-600 font-semibold">TA {{ $period->tahun_anggaran }}</div>
                                    @if($period->pengumuman)
                                        <p class="text-slate-500 leading-4">{{ \Illuminate\Support\Str::limit($period->pengumuman, 90) }}</p>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-700 leading-5">
                                    {{ $period->proposal_buka ? $period->proposal_buka->translatedFormat('d M Y') : '-' }}
                                    <span class="block text-slate-400">s.d.</span>
                                    {{ $period->proposal_tutup ? $period->proposal_tutup->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-4 text-slate-700 leading-5">
                                    {{ $period->monev_buka ? $period->monev_buka->translatedFormat('d M Y') : '-' }}
                                    <span class="block text-slate-400">s.d.</span>
                                    {{ $period->monev_tutup ? $period->monev_tutup->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-4 text-slate-700 leading-5">
                                    {{ $period->laporan_buka ? $period->laporan_buka->translatedFormat('d M Y') : '-' }}
                                    <span class="block text-slate-400">s.d.</span>
                                    {{ $period->laporan_tutup ? $period->laporan_tutup->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold leading-4 {{ $period->status_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $period->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <button type="button" @click='openEditPeriod(@json($periodPayload))'
                                                class="min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs leading-4">
                                            Ubah
                                        </button>
                                        <form method="POST" action="{{ route('admin.settings.periods.toggle', $period) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="min-h-[44px] px-3 py-2 rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 font-semibold text-xs leading-4">
                                                {{ $period->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.settings.periods.destroy', $period) }}" onsubmit="return confirm('Hapus periode hibah ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="min-h-[44px] px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-800 font-semibold text-xs leading-4">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 px-4 text-center text-slate-500 text-sm">
                                    Belum ada jadwal periode hibah. Tanpa periode aktif, seluruh pengajuan dosen terbuka secara bawaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- MODAL TAMBAH / UBAH SKEMA -->
    <div x-show="schemeModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div x-show="schemeModalOpen" class="fixed inset-0 bg-slate-900/60" @click="schemeModalOpen = false"></div>
        <div class="min-h-screen px-4 flex items-center justify-center p-4">
            <div x-show="schemeModalOpen" class="relative bg-white rounded-2xl max-w-2xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-5 my-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="text-base font-bold text-[#0B2A59] leading-6" x-text="schemeMode === 'create' ? 'Tambah Skema Hibah Baru' : 'Ubah Skema Hibah'"></h3>
                    <button type="button" @click="schemeModalOpen = false" aria-label="Tutup Modal Skema" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="schemeAction" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <template x-if="schemeMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label for="skema_nama" class="block font-semibold text-slate-700 mb-1 leading-4">Nama Skema <span class="text-rose-500">*</span></label>
                        <input id="skema_nama" type="text" name="nama_skema" x-model="schemeForm.nama_skema" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="skema_jenis" class="block font-semibold text-slate-700 mb-1 leading-4">Bidang <span class="text-rose-500">*</span></label>
                            <select id="skema_jenis" name="jenis" x-model="schemeForm.jenis" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                                <option value="penelitian">Penelitian</option>
                                <option value="pengabdian">Pengabdian</option>
                            </select>
                        </div>
                        <div>
                            <label for="skema_sumber" class="block font-semibold text-slate-700 mb-1 leading-4">Sumber Dana Bawaan <span class="text-rose-500">*</span></label>
                            <select id="skema_sumber" name="default_sumber_dana" x-model="schemeForm.default_sumber_dana" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                                @foreach($fundingSources as $fs)
                                    <option value="{{ $fs }}">{{ $fs }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="skema_plafon" class="block font-semibold text-slate-700 mb-1 leading-4">Plafon Dana (Rp)</label>
                            <input id="skema_plafon" type="number" min="0" step="100000" name="plafon_anggaran" x-model="schemeForm.plafon_anggaran" placeholder="Kosong = tanpa batas" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-6">
                        <label class="inline-flex items-center gap-2 min-h-[44px] cursor-pointer">
                            <input type="checkbox" name="mitra_wajib" value="1" x-model="schemeForm.mitra_wajib" class="rounded border-slate-300 text-[#0B2A59]">
                            <span class="font-semibold text-slate-700">Wajib Menyertakan Mitra</span>
                        </label>
                        <label class="inline-flex items-center gap-2 min-h-[44px] cursor-pointer">
                            <input type="checkbox" name="status_aktif" value="1" x-model="schemeForm.status_aktif" class="rounded border-slate-300 text-[#0B2A59]">
                            <span class="font-semibold text-slate-700">Aktif Ditawarkan ke Dosen</span>
                        </label>
                    </div>

                    <div class="space-y-2 border-t border-slate-100 pt-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-800 leading-4">Daftar Luaran Wajib</span>
                            <button type="button" @click="addLuaranRow()" class="min-h-[44px] px-3 rounded-xl bg-blue-50 text-[#0B2A59] hover:bg-blue-100 font-semibold">
                                + Tambah Luaran
                            </button>
                        </div>
                        <template x-for="(item, idx) in schemeForm.luaran_wajib" :key="idx">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                <div class="sm:col-span-4">
                                    <select name="luaran_jenis[]" x-model="item.jenis" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                                        @foreach($outputTypes as $ot)
                                            <option value="{{ $ot }}">{{ $ot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="sm:col-span-7">
                                    <input type="text" name="luaran_keterangan[]" x-model="item.keterangan" placeholder="Keterangan target luaran..." class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                                </div>
                                <div class="sm:col-span-1 flex justify-end">
                                    <button type="button" @click="removeLuaranRow(idx)" aria-label="Hapus Luaran" class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-xl text-rose-600 hover:bg-rose-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-between gap-3">
                        <button type="button" @click="schemeModalOpen = false" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold">Batal</button>
                        <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold">Simpan Skema</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH / UBAH PERIODE -->
    <div x-show="periodModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div x-show="periodModalOpen" class="fixed inset-0 bg-slate-900/60" @click="periodModalOpen = false"></div>
        <div class="min-h-screen px-4 flex items-center justify-center p-4">
            <div x-show="periodModalOpen" class="relative bg-white rounded-2xl max-w-2xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-5 my-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="text-base font-bold text-[#0B2A59] leading-6" x-text="periodMode === 'create' ? 'Tambah Periode Hibah Baru' : 'Ubah Jadwal Periode Hibah'"></h3>
                    <button type="button" @click="periodModalOpen = false" aria-label="Tutup Modal Periode" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="periodAction" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <template x-if="periodMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label for="per_nama" class="block font-semibold text-slate-700 mb-1 leading-4">Nama Periode <span class="text-rose-500">*</span></label>
                            <input id="per_nama" type="text" name="nama_periode" x-model="periodForm.nama_periode" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                        <div>
                            <label for="per_tahun" class="block font-semibold text-slate-700 mb-1 leading-4">Tahun Anggaran <span class="text-rose-500">*</span></label>
                            <input id="per_tahun" type="number" min="2020" max="2099" name="tahun_anggaran" x-model="periodForm.tahun_anggaran" required class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div>
                            <label for="per_prop_buka" class="block font-semibold text-slate-700 mb-1 leading-4">1. Proposal Buka</label>
                            <input id="per_prop_buka" type="date" name="proposal_buka" x-model="periodForm.proposal_buka" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                        <div>
                            <label for="per_prop_tutup" class="block font-semibold text-slate-700 mb-1 leading-4">1. Proposal Tutup</label>
                            <input id="per_prop_tutup" type="date" name="proposal_tutup" x-model="periodForm.proposal_tutup" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                        <div>
                            <label for="per_monev_buka" class="block font-semibold text-slate-700 mb-1 leading-4">2. Monev Buka</label>
                            <input id="per_monev_buka" type="date" name="monev_buka" x-model="periodForm.monev_buka" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                        <div>
                            <label for="per_monev_tutup" class="block font-semibold text-slate-700 mb-1 leading-4">2. Monev Tutup</label>
                            <input id="per_monev_tutup" type="date" name="monev_tutup" x-model="periodForm.monev_tutup" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                        <div>
                            <label for="per_lap_buka" class="block font-semibold text-slate-700 mb-1 leading-4">3. Laporan Akhir Buka</label>
                            <input id="per_lap_buka" type="date" name="laporan_buka" x-model="periodForm.laporan_buka" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                        <div>
                            <label for="per_lap_tutup" class="block font-semibold text-slate-700 mb-1 leading-4">3. Laporan Akhir Tutup</label>
                            <input id="per_lap_tutup" type="date" name="laporan_tutup" x-model="periodForm.laporan_tutup" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                        </div>
                    </div>

                    <div>
                        <label for="per_pengumuman" class="block font-semibold text-slate-700 mb-1 leading-4">Pengumuman untuk Beranda Dosen</label>
                        <textarea id="per_pengumuman" name="pengumuman" rows="2" x-model="periodForm.pengumuman" placeholder="Informasi singkat periode hibah berjalan..." class="w-full border-slate-300 rounded-xl text-xs leading-4 p-3"></textarea>
                    </div>

                    <label class="inline-flex items-center gap-2 min-h-[44px] cursor-pointer">
                        <input type="checkbox" name="status_aktif" value="1" x-model="periodForm.status_aktif" class="rounded border-slate-300 text-emerald-700">
                        <span class="font-semibold text-slate-700">Jadikan Periode Aktif Saat Ini</span>
                    </label>

                    <div class="pt-3 border-t border-slate-100 flex justify-between gap-3">
                        <button type="button" @click="periodModalOpen = false" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold">Batal</button>
                        <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold">Simpan Periode</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
