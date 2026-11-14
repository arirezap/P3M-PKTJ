# Laporan Audit & Penyelarasan Modul Pengaturan User & Roles (Admin CMS)

Tanggal: 10 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 4: SI Admin - Pengaturan No. 1 User & roles) & `audit.md` (Baris 380–385)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Admin Halaman Pengaturan** pada **Sub Menu 1: User & roles** telah selesai diimplementasikan secara komprehensif sesuai spesifikasi dokumen acuan kebutuhan sistem dan hasil klarifikasi pengguna (*Grilling Interview*).

Modul ini menjawab mandat operasional utama:
1. **Sub Menu 3 Peran Utama**:
   - Menyediakan filter tab bernomor eksplisit sesuai dokumen kebutuhan:
     - `Semua Pengguna` (seluruh akun terdaftar)
     - `1. Admin` (menyaring akun dengan hak akses Administrator P3M)
     - `2. Reviewer` (menyaring akun dengan penugasan Penilai / Reviewer)
     - `3. Peneliti` (menyaring akun dengan peran Peneliti / Dosen Pengusul)
   - Setiap tab dilengkapi dengan lencana jumlah pengguna aktif secara *real-time*.
2. **Tampilan Seluruh Email atau Username Terdaftar**:
   - Tabel menampilkan daftar seluruh pengguna terdaftar dengan identitas nama lengkap, NIDN/NIP sebagai *username login*, alamat email kedinasan, program studi (D4 RSTJ, D4 TRO, D3 TO), dan status keaktifan akun.
   - Kolom identitas email dan username disajikan secara transparan dan mudah dicari melalui filter pencarian global.
3. **Penetapan Roles (Multi-Role) Mandiri oleh Admin via Checkbox & Tombol Simpan**:
   - Kolom penetapan peran menyajikan 3 kotak centang (*checkbox*): `Admin`, `Reviewer`, dan `Peneliti`.
   - Admin dapat menetapkan satu atau lebih dari satu peran untuk setiap pengguna secara fleksibel (misalnya seorang dosen dapat menjadi Dosen Peneliti sekaligus Reviewer).
   - Setiap baris pengguna dilengkapi tombol aksi mandiri bertuliskan **"Simpan"** untuk menyimpan perubahan peran secara instan.
4. **Proteksi Keamanan Mandiri (Self-Protection Guard)**:
   - Admin yang sedang masuk (*logged-in admin*) tidak dapat mencabut peran admin dari dirinya sendiri untuk mencegah penguncian sistem (*lockout*).
   - Admin tidak dapat menonaktifkan akun miliknya sendiri.
5. **Akses Ganda & Penyelarasan Navigasi Sidebar**:
   - Modul ini dapat diakses melalui rute `/admin/users` maupun rute alias `/admin/settings/users`.
   - Sidebar navigasi admin menyertakan tautan aktif di **Kelompok SIM (Akun Pengguna & Peran)** dan di **Kelompok Pengaturan Portal (User & Roles / Pengaturan Peran)**.
6. **Penyempurnaan Responsivitas & Standar Spasial Grid 4px**:
   - Seluruh tab navigasi dan elemen tabel bebas dari pecahan ganjil (`py-0.5`, `mt-0.5`, `space-y-0.5`, `gap-1.5` telah dinormalisasi ke `py-1`, `mt-1`, `space-y-1`, `gap-2`).
   - Tab navigasi meja kerja pada modul penelitian dan pengabdian juga dinormalisasi menggunakan tata letak grid adaptif multi-device untuk mengeliminasi pergeseran horizontal (*zero horizontal scrollbar*).

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Komponen / Alur | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Menu Pengaturan: 1. User & roles** | Terdapat sub menu 1. Admin, 2. Reviewer, 3. Peneliti | Tab filter navigasi bernomor: `1. Admin`, `2. Reviewer`, `3. Peneliti`, serta tab master `Semua Pengguna`. | **Sesuai** |
| **Isi Tampilan** | Seluruh email atau username yang telah terdaftar dalam sistem | Menampilkan tabel akun pengguna lengkap dengan Nama, NIDN/NIP (*username login*), Email, dan Program Studi. | **Sesuai** |
| **Penetapan Roles** | Admin dapat menentukan roles setiap pengguna dengan mengklik kotak lalu klik simpan | Checkbox multi-pilihan `Admin`, `Reviewer`, `Peneliti` pada setiap baris pengguna dengan tombol aksi bertuliskan **Simpan**. | **Sesuai** |
| **Multi-Role Capability** | Satu pengguna dapat memiliki lebih dari satu role | Pengguna dapat memiliki kombinasi peran (misal Dosen + Reviewer) yang terintegrasi pada model, middleware peran, dan hak akses meja kerja. | **Sesuai** |
| **Keamanan Sistem** | Mencegah lockout dan deaktivasi diri sendiri | Validasi `AdminUserController` melarang admin mencabut peran admin dirinya sendiri atau menonaktifkan status akunnya. | **Sesuai** |
| **Akses Rute Pengaturan** | Terintegrasi dengan modul Pengaturan | Rute alias `/admin/settings/users` (`route('admin.settings.users')`) dan tautan aktif pada kelompok navigasi sidebar pengaturan. | **Sesuai** |
| **Kepatuhan Desain & Spasial** | Grid 4px, responsif multi-device, zero-emoji, tanpa kata terlarang | Seluruh margin, padding, border-radius, dan line-height berbasis kelipatan 4px, bebas emoji, tanpa kata terlarang ("resmi"). | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`vendor/bin/pint --test`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tuntas tanpa galat.
- **Rangkaian Pengujian Fitur (`php artisan test`)**:
  - `UserMultiRoleTest`: 9 pengujian lulus 100% (47 asersi valid).
  - `AdminWorkflowTest`: 21 pengujian fitur alur kerja lulus 100% (213 asersi valid).
  - `AdminCmsTest`: 7 pengujian modul CMS admin lulus 100% (42 asersi valid).
  - **Seluruh Rangkaian Tes Sistem**: 236 pengujian lulus 100% dengan total 1.282 asersi valid tanpa ada kegagalan regresi (*zero regression*).

