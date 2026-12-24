@extends('layouts.admin')

@section('title', 'Pengaturan User & Roles')
@section('breadcrumb', 'Pengaturan / User & Roles')

@section('content')
<div class="space-y-6" x-data="{ userModalOpen: {{ $errors->any() ? 'true' : 'false' }} }" @keydown.escape.window="userModalOpen = false">
    
    <!-- Header Modul & Tombol Tambah Pengguna -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-[#0B2A59] leading-7">Pengaturan User &amp; Roles (Peran Pengguna)</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">Manajemen Akun Dosen & Reviewer: Kelola seluruh email atau username yang terdaftar dalam sistem dan tentukan roles (tugas) setiap pengguna melalui kotak centang peran (Admin, Reviewer, Peneliti). Satu pengguna dapat memiliki lebih dari satu role.</p>
        </div>
        <div>
            <button @click="userModalOpen = true" type="button" 
                    class="inline-flex items-center justify-center h-12 px-6 rounded-xl text-xs font-semibold text-white bg-[#0B2A59] hover:bg-blue-900 transition-all duration-150 shadow-xs active:scale-[0.98] leading-4">
                <span>+ Daftarkan Akun Baru</span>
            </button>
        </div>
    </div>

    <!-- Sub Menu Filter Peran Pengguna (Sesuai Dokumen Acuan: 1. Admin, 2. Reviewer, 3. Peneliti) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-2 shadow-xs">
        <nav class="flex space-x-2 overflow-x-auto text-xs font-semibold">
            <a href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'semua'])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition-colors whitespace-nowrap {{ $selectedRole === 'semua' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <span>Semua Pengguna</span>
                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $selectedRole === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $stats['total'] }}
                </span>
            </a>
            <a href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'admin'])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition-colors whitespace-nowrap {{ $selectedRole === 'admin' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <span>1. Admin</span>
                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $selectedRole === 'admin' ? 'bg-white/20 text-white' : 'bg-purple-100 text-purple-800' }}">
                    {{ $stats['admin'] }}
                </span>
            </a>
            <a href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'reviewer'])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition-colors whitespace-nowrap {{ $selectedRole === 'reviewer' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <span>2. Reviewer</span>
                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $selectedRole === 'reviewer' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $stats['reviewer'] }}
                </span>
            </a>
            <a href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'peneliti'])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition-colors whitespace-nowrap {{ $selectedRole === 'peneliti' ? 'bg-[#0B2A59] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                <span>3. Peneliti</span>
                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $selectedRole === 'peneliti' ? 'bg-white/20 text-white' : 'bg-blue-100 text-[#0B2A59]' }}">
                    {{ $stats['peneliti'] }}
                </span>
            </a>
        </nav>
    </div>

    <!-- Banner Panduan Multi-Role Sesuai Spesifikasi PRD & Dokumen Acuan -->
    <div class="bg-blue-50/80 border border-blue-200 rounded-2xl p-4 sm:p-5 text-xs text-blue-950 flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-[#0B2A59] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="space-y-1">
            <strong class="font-bold text-[#0B2A59] block text-sm leading-5">Penetapan Peran (Multi-Role) Pengguna Terdaftar</strong>
            <p class="leading-5 text-slate-700">
                Administrator dapat menentukan <em>roles</em> (tugas) dari setiap pengguna yang telah terdaftar dengan mencentang kotak peran (<strong>Admin</strong>, <strong>Reviewer</strong>, <strong>Peneliti</strong>) pada kolom penetapan peran, kemudian klik tombol <strong>Simpan</strong>. Satu pengguna dapat memiliki lebih dari satu role secara bersamaan (misalnya seorang dosen peneliti yang juga bertindak sebagai reviewer).
            </p>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <input type="hidden" name="role" value="{{ $selectedRole }}">
            <div>
                <label for="filter_prodi" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Program Studi PKTJ</label>
                <select id="filter_prodi" name="prodi" onchange="this.form.submit()" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs leading-4">
                    <option value="semua" {{ ($selectedProdi ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Prodi</option>
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->kode_prodi }}" {{ ($selectedProdi ?? 'semua') == $prodi->kode_prodi ? 'selected' : '' }}>
                            {{ $prodi->jenjang }} {{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3">
                <label for="search_user" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Cari Nama Pengguna / Email / NIDN / NIP / Jabatan</label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input id="search_user" type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama dosen, email, NIDN, NIP/NIK, atau jabatan fungsional..." class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs leading-4">
                    <div class="flex gap-2">
                        <button type="submit" class="min-h-[44px] px-6 bg-[#0B2A59] text-white text-xs font-semibold rounded-xl hover:bg-blue-900 leading-4">Cari</button>
                        @if(request()->filled('search') || (($selectedProdi ?? 'semua') !== 'semua'))
                            <a href="{{ route('admin.users.index', ['role' => $selectedRole]) }}" class="min-h-[44px] px-4 border border-slate-300 text-slate-600 text-xs font-medium rounded-xl hover:bg-slate-50 flex items-center leading-4">Reset</a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data Pengguna Terdaftar Sesuai Dokumen Acuan -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider leading-4">
                        <th class="py-4 px-4 min-w-[220px]">Nama Lengkap &amp; NIDN/NIP</th>
                        <th class="py-4 px-4 min-w-[200px]">Email / Nama Pengguna</th>
                        <th class="py-4 px-4 min-w-[320px]">Penetapan Roles (Multi-Role)</th>
                        <th class="py-4 px-4 min-w-[140px]">Program Studi</th>
                        <th class="py-4 px-4 min-w-[100px]">Status Akun</th>
                        <th class="py-4 px-4 text-right min-w-[140px]">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $usr)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    @if($usr->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($usr->avatar))
                                        <img src="{{ asset('storage/' . $usr->avatar) }}" alt="{{ $usr->name }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-[#0B2A59]/10 text-[#0B2A59] font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($usr->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900 leading-5">{{ $usr->name }}</div>
                                        @if($usr->jabatan_fungsional)
                                            <div class="text-xs font-semibold text-[#0B2A59] leading-4">{{ $usr->jabatan_fungsional }}</div>
                                        @endif
                                        <div class="text-xs text-slate-500 mt-1 leading-4">
                                            NIDN: {{ $usr->nidn_nip ?? '-' }}
                                            @if($usr->nip_nik)
                                                &bull; NIP/NIK: {{ $usr->nip_nik }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-medium">
                                <div class="font-semibold text-slate-900 leading-4">{{ $usr->email }}</div>
                                <div class="text-xs text-slate-400 mt-1 leading-4">ID: {{ $usr->nidn_nip ?? 'dosen-' . $usr->id }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <form method="POST" action="{{ route('admin.users.update-roles', $usr) }}" class="space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex flex-wrap items-center gap-3">
                                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                            <input type="checkbox" name="roles[]" value="admin" {{ $usr->hasRole('admin') ? 'checked' : '' }} class="w-4 h-4 text-purple-700 rounded border-slate-300 focus:ring-purple-600">
                                            <span class="text-xs font-semibold text-purple-900 leading-4">Admin</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                            <input type="checkbox" name="roles[]" value="reviewer" {{ $usr->hasRole('reviewer') ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded border-slate-300 focus:ring-amber-500">
                                            <span class="text-xs font-semibold text-amber-900 leading-4">Reviewer</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                            <input type="checkbox" name="roles[]" value="peneliti" {{ $usr->hasRole('peneliti') ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                            <span class="text-xs font-semibold text-blue-900 leading-4">Peneliti</span>
                                        </label>
                                        <button type="submit" class="h-8 px-3 bg-[#0B2A59] hover:bg-blue-900 text-white rounded-lg text-xs font-semibold transition-colors shadow-xs leading-4">
                                            Simpan
                                        </button>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 pt-1">
                                        @foreach($usr->getRolesList() as $r)
                                            <span class="px-2 py-1 rounded text-xs font-bold uppercase tracking-wider 
                                                {{ $r === 'admin' ? 'bg-purple-100 text-purple-800 border border-purple-200' : ($r === 'reviewer' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-blue-100 text-[#0B2A59] border border-blue-200') }}">
                                                {{ $r === 'peneliti' ? 'Peneliti' : ucfirst($r) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </form>
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-medium leading-4">
                                {{ $usr->prodiLabel() }}
                            </td>
                            <td class="py-4 px-4">
                                @if($usr->status_aktif)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 leading-4">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 leading-4">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.users.edit', $usr) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B2A59] hover:text-blue-900 transition-colors leading-4">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        <span>Sunting</span>
                                    </a>
                                    <span class="text-slate-300">|</span>
                                    @if($usr->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.toggle-status', $usr) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-semibold {{ $usr->status_aktif ? 'text-amber-600 hover:text-amber-800' : 'text-emerald-600 hover:text-emerald-800' }} transition-colors leading-4">
                                                {{ $usr->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 italic text-xs leading-4">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada akun pengguna yang ditemukan pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Akun Baru -->
    <div x-show="userModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="userModalOpen = false"></div>
        <div class="relative bg-white border border-slate-200 rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-xl my-8">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-base font-bold text-[#0B2A59] leading-6">Daftarkan Akun Pengguna Baru</h3>
                <button type="button" @click="userModalOpen = false" aria-label="Tutup Modal" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-slate-400 hover:text-slate-700 rounded-xl hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="new_name" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Nama Lengkap &amp; Gelar <span class="text-rose-500">*</span></label>
                    <input id="new_name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Dr. Ir. Budi Santoso, M.T." class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_email" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Email Pengguna <span class="text-rose-500">*</span></label>
                        <input id="new_email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@pktj.ac.id" class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs">
                    </div>
                    <div>
                        <label for="new_password" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Kata Sandi Awal <span class="text-rose-500">*</span></label>
                        <input id="new_password" type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2 leading-4">Peran Pengguna (Dapat Memilih Lebih dari Satu) <span class="text-rose-500">*</span></label>
                    <div class="flex flex-wrap items-center gap-4 p-3 rounded-xl border border-slate-200 bg-slate-50/50">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none min-h-[44px]">
                            <input type="checkbox" name="roles[]" value="peneliti" checked class="w-4 h-4 text-[#0B2A59] border-slate-300 rounded focus:ring-[#0B2A59]">
                            <span class="text-xs font-medium text-slate-700">Peneliti</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none min-h-[44px]">
                            <input type="checkbox" name="roles[]" value="reviewer" class="w-4 h-4 text-[#0B2A59] border-slate-300 rounded focus:ring-[#0B2A59]">
                            <span class="text-xs font-medium text-slate-700">Reviewer</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none min-h-[44px]">
                            <input type="checkbox" name="roles[]" value="admin" class="w-4 h-4 text-[#0B2A59] border-slate-300 rounded focus:ring-[#0B2A59]">
                            <span class="text-xs font-medium text-slate-700">Admin</span>
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_nidn" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">NIDN</label>
                        <input id="new_nidn" type="text" name="nidn_nip" value="{{ old('nidn_nip') }}" placeholder="Nomor Induk Dosen Nasional" class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs">
                    </div>
                    <div>
                        <label for="new_nip_nik" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">NIP / NIK</label>
                        <input id="new_nip_nik" type="text" name="nip_nik" value="{{ old('nip_nik') }}" placeholder="Nomor Induk Pegawai / NIK" class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_jabatan" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Jabatan Fungsional</label>
                        <select id="new_jabatan" name="jabatan_fungsional" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs">
                            <option value="">-- Pilih Jabatan Fungsional --</option>
                            @foreach(($jabatanOptions ?? \App\Models\User::JABATAN_FUNGSIONAL_OPTIONS) as $jabatan)
                                <option value="{{ $jabatan }}" {{ old('jabatan_fungsional') === $jabatan ? 'selected' : '' }}>{{ $jabatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="new_prodi" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Program Studi PKTJ</label>
                        <select id="new_prodi" name="prodi_id" class="w-full min-h-[44px] border-slate-300 rounded-xl text-xs">
                            <option value="">Non-Prodi / Umum</option>
                            @foreach($prodis as $prodi)
                                <option value="{{ $prodi->id }}" {{ old('prodi_id') == $prodi->id ? 'selected' : '' }}>{{ $prodi->jenjang }} {{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_telp" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">No. Kontak / WhatsApp</label>
                        <input id="new_telp" type="text" name="no_telp" value="{{ old('no_telp') }}" placeholder="0812xxxxxxxx" class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs">
                    </div>
                    <div>
                        <label for="new_keahlian" class="block text-xs font-semibold text-slate-700 mb-1 leading-4">Bidang Fokus / Kepakaran</label>
                        <input id="new_keahlian" type="text" name="keahlian" value="{{ old('keahlian') }}" placeholder="Contoh: Keselamatan Transportasi" class="w-full min-h-[44px] px-3 border-slate-300 rounded-xl text-xs">
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer min-h-[44px]">
                    <input type="hidden" name="status_aktif" value="0">
                    <input type="checkbox" name="status_aktif" value="1" checked class="w-4 h-4 text-[#0B2A59] border-slate-300 rounded focus:ring-[#0B2A59]">
                    <span class="text-xs font-semibold text-slate-700">Akun aktif &amp; tampil di Direktori Peneliti Publik</span>
                </label>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="userModalOpen = false" class="min-h-[44px] px-4 border border-slate-300 text-xs font-semibold text-slate-700 rounded-xl hover:bg-slate-50">Batal</button>
                    <button type="submit" class="min-h-[44px] px-6 bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold rounded-xl shadow-xs">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection