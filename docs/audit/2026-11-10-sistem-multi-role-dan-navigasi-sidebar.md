# Laporan Implementasi & Audit: Arsitektur Multi-Role & Tata Letak Navigasi Sidebar Terpadu

Tanggal: 10 November 2026  
Status: Berhasil Diimplementasikan & Lulus Pengujian 100%  
Dokumen Acuan: `Kebutuhan Website P3M rev.xlsx` (Halaman 5 & Pengaturan Hak Akses) & `audit.md`

---

## 1. Latar Belakang Masalah

Pada evaluasi penggunaan sistem, akun dosen/pengguna seperti NIDN `0612108101` (Naomi Srie Kusumastutie, S.T., M.T.) telah memiliki ketiga peran aktif di dalam basis data:
- `admin` (Administrator P3M)
- `reviewer` (Penelaah Usulan Riset & Pengabdian)
- `peneliti` (Dosen Pengusul Proposal)

Namun pada implementasi awal:
1. Alur login memprioritaskan peran administrator secara langsung ke `/admin/dashboard`.
2. Pada panel admin, sidebar hanya menyajikan tautan administratif internal P3M tanpa visualisasi saklar peran yang jelas di sidebar.
3. Portal Dosen dan Portal Reviewer belum memiliki sidebar kiri mandiri (hanya top header), sehingga pengalaman navigasi pengguna tidak konsisten dan tidak seragam antar peran.

---

## 2. Resolusi & Arsitektur Implementasi

### A. Model `User` (`app/Models/User.php`)
- Menambahkan metode `getActiveRole()` yang membaca peran aktif dari sesi `session('active_role')` atau menentukan peran bawaan berbasis hak akses pengguna.
- Menambahkan metode `setActiveRole(string $role)` yang memvalidasi hak akses peran pengguna sebelum menyimpan sesi.

### B. Kontroler & Rute Pengalihan Peran (`RoleSwitchController`)
- Menambahkan kontroler `App\Http\Controllers\Auth\RoleSwitchController` dengan metode `switch(Request $request, string $role)`.
- Rute terdaftar: `Route::match(['GET', 'POST'], '/switch-role/{role}', [RoleSwitchController::class, 'switch'])->name('role.switch');`.
- Rute ini memvalidasi hak akses peran: jika pengguna mencoba berpindah ke peran yang tidak mereka miliki, sistem menolak dan menampilkan pesan peringatan.
- Setelah berpindah, pengguna langsung dialihkan ke dasbor yang sesuai:
  - Administrator -> `/admin/dashboard`
  - Reviewer -> `/reviewer/dashboard`
  - Dosen / Peneliti -> `/dosen/dashboard`

### C. Standardisasi Tata Letak Sidebar Navigasi
1. **`resources/views/layouts/admin.blade.php`**:
   - Menambahkan kartu identitas pengguna dan **Saklar Peran Terpadu (Role Switcher)** di bagian atas sidebar (tepat di bawah logo PKTJ) dan menyelaraskan saklar peran pada header atas.
   - Menyediakan tombol beralih ke Portal Dosen / Peneliti dan Portal Reviewer dalam 1 kali klik.
2. **`resources/views/layouts/dashboard.blade.php`**:
   - Ditransformasikan secara penuh menggunakan struktur sidebar profesional (lebar 256px / kelipatan 4px, sticky viewport-locked, mobile responsive drawer).
   - Sidebar secara cerdas dan otomatis menyajikan grup menu sesuai portal peran yang sedang dibuka:
     - **Mode Dosen / Peneliti**: Menu Dasbor Peneliti, Pendaftaran Proposal (Buat Usulan Baru, Usulan Penelitian, Usulan Pengabdian, Riwayat Usulan Saya), serta Pedoman & SOP.
     - **Mode Reviewer**: Menu Dasbor Reviewer, Penelaahan Usulan (Telaah Penelitian, Telaah Pengabdian, Seluruh Penugasan), serta Panduan Rubrik Penilaian.
     - **Saklar Peran Terpadu di Sidebar & Header**: Memungkinkan pengguna multi-peran langsung berpindah ke panel Admin, Reviewer, atau Dosen kapan saja.

---

## 3. Hasil Pengujian Terotomasi

1. **Uji Fitur Multi-Role (`tests/Feature/RoleSwitchTest.php`)**:
   - `guest cannot switch role`: Berhasil (dialihkan ke login).
   - `multi role user can switch to peneliti`: Berhasil (sesi aktif tersimpan, menu dosen ditampilkan).
   - `multi role user can switch to reviewer`: Berhasil (sesi aktif tersimpan, menu reviewer ditampilkan).
   - `multi role user can switch to admin`: Berhasil (sesi aktif tersimpan, menu admin ditampilkan).
   - `user cannot switch to unassigned role`: Berhasil (ditolak dengan peringatan).
   - `single role user does not see pindah peran button`: Berhasil (elemen switcher tersembunyi bagi pengguna peran tunggal).
2. **Uji Keseluruhan Sistem**:
   - Seluruh 245 pengujian fitur dan unit lulus 100% tanpa regresi.

---

## 4. Kepatuhan Standar

- **Sistem Grid Spasial 4px**: 100% patuh kelipatan 4 pixel pada seluruh margin, padding, gap, tinggi, dan lebar elemen.
- **Kebijakan Nol Emoji**: 100% bebas emoji, menggunakan ikon SVG fungsional yang tajam dan minimalis.
- **Larangan Kata 'Resmi'**: 100% bersih dari penggunaan kata yang dilarang.
- **Program Studi PKTJ**: Mengacu presisi pada D4 RSTJ, D4 TRO, dan D3 TO.

