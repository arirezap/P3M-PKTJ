<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk SIM P3M - Politeknik Keselamatan Transportasi Jalan</title>

    <!-- Favicon / Shortcut Icon (Logo PKTJ) -->
    <link rel="icon" type="image/png" href="{{ asset('images/logoPKTJ.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logoPKTJ.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logoPKTJ.png') }}">

    <!-- Meta SEO -->
    <meta name="description" content="Halaman masuk Sistem Informasi Manajemen Penelitian dan Pengabdian kepada Masyarakat (SIM P3M) Politeknik Keselamatan Transportasi Jalan (PKTJ) Tegal.">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-700 antialiased font-sans min-h-screen flex flex-col justify-between"
      x-data="{
          showPassword: false
      }">

    <!-- Top Mini Bar (Identitas Kementerian Perhubungan) -->
    <div class="bg-[#0B2A59] text-blue-100 text-xs py-1 px-4 sm:px-6 lg:px-8 border-b border-yellow-500/30 leading-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <div class="flex items-center gap-2 min-w-0">
                <span class="font-medium tracking-wide text-blue-100 truncate">Kementerian Perhubungan RI</span>
                <span class="text-blue-200 hidden sm:inline" aria-hidden="true">|</span>
                <span class="text-blue-200 hidden sm:inline truncate">BPSDM Perhubungan</span>
            </div>
            <a href="/"
               class="text-yellow-300 hover:underline inline-flex items-center gap-2 font-medium min-h-[44px] px-2 rounded-lg flex-shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Portal Publik</span>
            </a>
        </div>
    </div>

    <!-- Main Container -->
    <main class="flex-1 flex items-center justify-center py-6 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-4">

            <!-- Card Utama Formulir Login -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8 space-y-5">

                <!-- Identitas Kampus & Lembaga -->
                <div class="text-center space-y-2">
                    <a href="/"
                       aria-label="Kembali ke Beranda Portal P3M PKTJ"
                       class="inline-flex justify-center p-1 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                        <img src="{{ asset('images/logoPKTJ.png') }}" alt="Logo PKTJ" class="h-12 w-auto object-contain mx-auto">
                    </a>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] tracking-tight leading-8">
                            SIM P3M PKTJ
                        </h1>
                        <p class="text-xs text-slate-600 mt-1 leading-4">
                            Sistem Informasi Manajemen Penelitian dan Pengabdian kepada Masyarakat
                        </p>
                    </div>
                </div>

                <!-- Notifikasi Status / Pesan -->
                @if (session('status'))
                    <div role="status" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 leading-5">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Notifikasi Kesalahan Validasi -->
                @if ($errors->any())
                    <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1 leading-5">
                        <div class="font-semibold">Perhatian:</div>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulir Masuk -->
                <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                    @csrf

                    <!-- Input Nama Pengguna (Email atau NIDN/NIP) -->
                    <div>
                        <label for="login" class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Nama Pengguna <span class="text-slate-600 font-normal">(Email atau NIDN / NIP)</span>
                        </label>
                        <input id="login"
                               name="login"
                               type="text"
                               value="{{ old('login', '') }}"
                               autocomplete="username"
                               required
                               autofocus
                               placeholder="nama@pktj.ac.id atau 10 digit NIDN"
                               class="w-full h-12 px-4 rounded-xl border border-slate-300 text-sm text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] transition-colors leading-5">
                    </div>

                    <!-- Input Kata Sandi -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-2 leading-4">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input id="password"
                                   name="password"
                                   :type="showPassword ? 'text' : 'password'"
                                   autocomplete="current-password"
                                   required
                                   placeholder="Masukkan kata sandi akun Anda"
                                   class="w-full h-12 pl-4 pr-12 rounded-xl border border-slate-300 text-sm text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#0B2A59] focus:border-[#0B2A59] transition-colors leading-5">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    :aria-pressed="showPassword.toString()"
                                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    :title="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute inset-y-0 right-0 w-12 h-12 flex items-center justify-center text-slate-600 hover:text-[#0B2A59] rounded-r-xl cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59]">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Pilihan Ingat Saya -->
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 min-h-[44px] cursor-pointer select-none">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   class="w-4 h-4 text-[#0B2A59] border-slate-300 rounded focus:ring-[#0B2A59]">
                            <span class="text-xs text-slate-600 leading-4">Ingat Saya di Perangkat Ini</span>
                        </label>
                    </div>

                    <!-- Tombol Masuk Utama -->
                    <div>
                        <button type="submit"
                                class="w-full h-12 bg-[#0B2A59] hover:bg-blue-900 active:scale-[0.98] text-white text-sm font-semibold rounded-xl transition-colors duration-150 shadow-sm cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#0B2A59] flex items-center justify-center leading-5">
                            <span>Masuk ke SIM P3M</span>
                        </button>
                    </div>
                </form>

            </div>

            <!-- Catatan Bantuan Akses -->
            <div class="text-center text-xs text-slate-600 space-y-1 leading-4">
                <p>Mengalami kendala saat masuk akun? Hubungi Pengelola P3M PKTJ:</p>
                <p>Email: <a href="mailto:p3m@pktj.ac.id" class="text-[#0B2A59] font-medium hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B2A59] rounded px-1">p3m@pktj.ac.id</a> | Kampus Tegal</p>
            </div>

        </div>
    </main>

    <!-- Footer Bawah Hak Cipta -->
    <footer class="py-4 px-4 text-center text-xs text-slate-600 border-t border-slate-200 bg-white leading-4">
        &copy; {{ date('Y') }} P3M Politeknik Keselamatan Transportasi Jalan (PKTJ). Hak Cipta Dilindungi.
    </footer>

</body>
</html>
