# Laporan Audit & Penyelarasan Login Role Admin & CMS Manajemen Pengguna

Tanggal: 8 November 2026
Status: **Selesai & Terverifikasi (100% Lulus)**
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` (Role Admin, Menu Login) & `audit.md` (Baris 352)

---

## 1. Ringkasan Eksekutif

Penyelarasan fungsi otentikasi **Role Admin pada Halaman Login serta CMS Manajemen Pengguna dan Peran** telah berhasil diselesaikan sesuai spesifikasi dokumen acuan:
1. **Otentikasi Aman Administrator**: Halaman masuk `/login` menyediakan form masukan *Nama Pengguna* (mendukung fleksibel baik alamat surel `admin@pktj.ac.id` maupun nomor NIDN/NIP admin) dan *Kata Sandi*, dilindungi pembatasan frekuensi percobaan (*rate-limiting* 15 request/menit via middleware throttle) dan regenerasi token sesi.
2. **Isolasi Penuh Hak Akses Admin (`/admin/*`)**:
   - Seluruh rute administratif dilindungi oleh middleware `['auth', 'role:admin']`.
   - Tamu (*guest*) yang berupaya mengakses rute admin secara otomatis dialihkan ke halaman `/login`.
   - Pengguna non-admin (dosen peneliti biasa atau reviewer murni) yang mencoba membuka rute admin dilarang masuk dan langsung dialihkan secara aman ke dasbor perannya masing-masing (`/dosen/dashboard` atau `/reviewer/dashboard`) tanpa merusak sesi pengguna.
3. **Pengelolaan Peran & Pengguna pada CMS Admin (`/admin/users`)**:
   - Administrator (pemilik sistem) dapat memantau seluruh pengguna dan mengubah penugasan peran (*Admin, Reviewer, Peneliti*) secara dinamis melalui tabel kotak centang (*multi-role checkbox table*).
   - Pengguna dapat memiliki multi-peran secara simultan (misalnya seorang Dosen Peneliti yang juga ditugaskan menjadi Reviewer atau Admin).
4. **Proteksi Anti-Lockout Akun Administrator**:
   - Sistem secara ketat melarang administrator yang sedang aktif untuk mencabut peran admin dari akunnya sendiri (`updateRoles` & `update`).
   - Sistem melarang administrator menonaktifkan status akunnya sendiri (`toggleStatus`), memastikan kelangsungan akses pengelola institusi tetap terjaga.

---

## 2. Rincian Pemenuhan Mandat Proyek

| Kebutuhan Acuan | Spesifikasi Mandat | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Formulir Login Admin** | Nama Pengguna dan Sandi | Halaman `/login` menerima Email institusi atau NIDN/NIP beserta kata sandi, mengarahkan admin terverifikasi langsung ke `/admin/dashboard`. | **Sesuai** |
| **Akses Khusus Admin** | Halaman admin hanya bisa diakses oleh pemilik atau pengguna yang memiliki nama pengguna dan kata sandi untuk admin | Rute `/admin/*` terlindungi middleware `CheckRole` (`role:admin`). Non-admin dan tamu dicegah masuk 100%. | **Sesuai** |
| **Anti Brute-Force** | Perlindungan keamanan dari tebakan kata sandi berulang | Penerapan middleware `throttle:15,1` pada rute `POST /login` dan regenerasi sesi saat login berhasil. | **Sesuai** |
| **CMS Pengguna & Multi-Role** | Pengaturan hak akses peran (Admin, Reviewer, Peneliti) | Modul `/admin/users` dengan sub-menu filter peran, ringkasan statistik personil, dan checkbox multi-role instan. | **Sesuai** |
| **Proteksi Anti-Lockout** | Menjaga akses pemilik institusi tidak terputus | Pengecekan server-side: admin dilarang mencabut peran admin sendiri atau menonaktifkan akun sendiri. | **Sesuai** |
| **Standar Spasial & Tipografi** | Grid 4px murni & tipografi minimal 12px | Seluruh arbitrary class sub-12px (`text-[10px]`, `text-[11px]`) dan jarak non-kelipatan 4px (`gap-1.5`, `px-2.5`, `py-2.5`) dinormalisasi ke `text-xs`, `gap-2`, `px-3`, `py-2`. | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`{"tool":"pint","result":"passed"}`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tanpa galat (75.95 kB CSS, 316.83 kB JS).
- **Rangkaian Tes Fungsional (Feature Test)**:
  - `AdminWorkflowTest`: 11 tes lulus (termasuk verifikasi login admin via email & NIDN/NIP, proteksi non-admin, dan antrean pipeline).
  - `UserMultiRoleTest`: 8 tes lulus (termasuk multi-role checkbox, filter sub-menu, proteksi anti-lockout peran dan status).
  - `AuthenticationTest`: 13 tes lulus (termasuk validasi form login, rate-limiting, pengalihan berdasarkan peran).

