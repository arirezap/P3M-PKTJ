@extends('layouts.dashboard')

@section('title', 'Profil & Rekening Bank Dosen')
@section('portal_name', 'Portal Dosen & Peneliti SIM P3M')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs">
        <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">Profil Akademik &amp; Rekening Bank</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-5">
            Simpan informasi rekening pencairan hibah dan identitas peneliti satu kali di sini. Data rekening akan otomatis digunakan pada setiap pengajuan proposal.
        </p>
    </div>

    <!-- Identitas Kelembagaan (Baca-Saja dari Master Admin) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-3">Identitas Kelembagaan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-500 block">Nama Lengkap</span>
                <strong class="text-slate-900 text-sm leading-5">{{ $user->name }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-500 block">NIDN / NIP</span>
                <strong class="text-slate-900 font-mono text-sm leading-5">{{ $user->nidn_nip ?? '-' }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-500 block">Program Studi</span>
                <strong class="text-slate-900 text-sm leading-5">{{ $user->prodi ? trim(($user->prodi->jenjang ? $user->prodi->jenjang . ' ' : '') . $user->prodi->kode_prodi . ' - ' . $user->prodi->nama_prodi) : '-' }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-500 block">Jabatan Fungsional</span>
                <strong class="text-slate-900 text-sm leading-5">{{ $user->jabatan_fungsional ?? '-' }}</strong>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 sm:col-span-2">
                <span class="text-slate-500 block">Email Institusi</span>
                <strong class="text-slate-900 text-sm leading-5">{{ $user->email }}</strong>
            </div>
        </div>
    </div>

    <!-- Form Rekening Bank & Profil Peneliti -->
    <form method="POST" action="{{ route('dosen.profile.update') }}" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-6 text-xs">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-3">Rekening Bank Pencairan Dana Hibah</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="bank_nama" class="block font-semibold text-slate-700 mb-1 leading-4">Nama Bank</label>
                    <input id="bank_nama" type="text" name="bank_nama" value="{{ old('bank_nama', $user->bank_nama) }}"
                           placeholder="Contoh: BRI / Mandiri / BNI"
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4">
                    @error('bank_nama') <p class="text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="bank_rekening" class="block font-semibold text-slate-700 mb-1 leading-4">Nomor Rekening</label>
                    <input id="bank_rekening" type="text" name="bank_rekening" value="{{ old('bank_rekening', $user->bank_rekening) }}"
                           placeholder="Masukkan nomor rekening aktif"
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4 font-mono">
                    @error('bank_rekening') <p class="text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="bank_pemilik" class="block font-semibold text-slate-700 mb-1 leading-4">Nama Pemilik Rekening</label>
                    <input id="bank_pemilik" type="text" name="bank_pemilik" value="{{ old('bank_pemilik', $user->bank_pemilik ?? $user->name) }}"
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4">
                    @error('bank_pemilik') <p class="text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="space-y-4 pt-4 border-t border-slate-100">
            <h2 class="text-sm font-bold text-[#0B2A59] leading-5 border-b border-slate-100 pb-3">Profil Akademik &amp; Tautan Indeksasi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="keahlian" class="block font-semibold text-slate-700 mb-1 leading-4">Bidang Keahlian</label>
                    <input id="keahlian" type="text" name="keahlian" value="{{ old('keahlian', $user->keahlian) }}"
                           placeholder="Contoh: Keselamatan Transportasi Jalan"
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4">
                </div>
                <div>
                    <label for="no_telp" class="block font-semibold text-slate-700 mb-1 leading-4">Nomor Telepon / Kontak</label>
                    <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4">
                </div>
                <div>
                    <label for="sinta_id" class="block font-semibold text-slate-700 mb-1 leading-4">SINTA ID</label>
                    <input id="sinta_id" type="text" name="sinta_id" value="{{ old('sinta_id', $user->sinta_id) }}"
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4">
                </div>
                <div>
                    <label for="scopus_id" class="block font-semibold text-slate-700 mb-1 leading-4">Scopus ID</label>
                    <input id="scopus_id" type="text" name="scopus_id" value="{{ old('scopus_id', $user->scopus_id) }}"
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4">
                </div>
                <div class="sm:col-span-2">
                    <label for="google_scholar" class="block font-semibold text-slate-700 mb-1 leading-4">Tautan Google Scholar</label>
                    <input id="google_scholar" type="text" name="google_scholar" value="{{ old('google_scholar', $user->google_scholar) }}"
                           placeholder="https://scholar.google.com/..."
                           class="w-full min-h-[44px] px-3 py-2 border border-slate-300 rounded-xl text-xs leading-4">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button type="submit" class="min-h-[44px] px-6 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white font-semibold text-xs leading-4">
                Simpan Profil &amp; Rekening
            </button>
        </div>
    </form>
</div>
@endsection
