# Laporan Audit & Penyelarasan Otentikasi Role Peneliti Halaman Login (SIM P3M)

Tanggal: 10 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 5: No. 1 SI Peneliti - Login, Sub Menu Masuk) & `audit.md` (Baris 380–385)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Peneliti pada Halaman Login** telah selesai diimplementasikan secara komprehensif sesuai spesifikasi dokumen acuan kebutuhan sistem dan hasil klarifikasi pengguna (*Grilling Interview*).

Modul ini menjawab seluruh mandat operasional:
1. **Sub Menu Masuk**:
   - Menampilkan navigasi formal **"Sub Menu: Masuk"** dengan lencana institusional **"Role Dosen Peneliti"** pada kartu utama formulir login.
   - Antarmuka menegaskan fungsinya sebagai pintu masuk tunggal Sistem Informasi Manajemen Penelitian dan Pengabdian kepada Masyarakat (SIM P3M).
2. **Isi Tampilan Nama Pengguna dan Kata Sandi**:
   - **Nama Pengguna**: Label masukan eksplisit `Nama Pengguna (Email Kedinasan atau NIDN / NIP)` yang mendukung fleksibilitas otentikasi via surel institusi (`@pktj.ac.id`) maupun 10 digit nomor induk dosen (NIDN/NIP).
   - **Kata Sandi**: Label masukan eksplisit `Kata Sandi` yang terlindungi enkripsi, dilengkapi tombol fungsional interaktif untuk menampilkan/menyembunyikan teks sandi (*show/hide toggle*).
3. **Pemenuhan Mandat: Sistem Hanya Bisa Diakses oleh Dosen Internal PKTJ**:
   - Menerapkan **validasi ganda** terpadu:
     1. *Tingkat Antarmuka (UI)*: Menampilkan kotak panduan institusional bertuliskan *"Akses Khusus Dosen Internal PKTJ - Sistem hanya bisa diakses oleh dosen internal PKTJ (Program Studi D4 RSTJ, D4 TRO, dan D3 TO) yang terdaftar aktif untuk pengajuan usulan, monev, dan pelaporan kegiatan."*
     2. *Tingkat Server-Side (`LoginController` & `CheckRole` Middleware)*:
        - Memvalidasi bahwa akun terdaftar aktif (`status_aktif = true`).
        - Menolak akses akun non-aktif atau di luar basis data dosen internal PKTJ.
        - Memastikan dosen internal PKTJ yang berhasil terotentikasi langsung dialihkan secara otomatis ke meja kerja dasbor dosen (`/dosen/dashboard`).
4. **Pencegahan Akses Ilegal & Pembatasan Frekuensi (Rate Limiting)**:
   - Formulir otentikasi dilindungi pembatasan percobaan akses (*throttle: 15 request/menit*) dan regenerasi token sesi CSRF untuk mencegah serangan tebakan berulang (*brute-force*).
5. **Standar Desain, Spasial, & Kebijakan Nol-Emoji**:
   - Seluruh dimensi ruang, padding, margin, dan border radius tunduk ketat pada kelipatan 4px (Sistem Spasial Grid 4px).
   - Bebas sepenuhnya dari emoji di seluruh antarmuka (*Strict Zero-Emoji Policy*).
   - Bebas dari penggunaan kata terlarang ("resmi").

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Komponen / Alur | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Menu Login** | Pintu masuk otentikasi sistem | Halaman `/login` responsif multi-device untuk akses seluruh civitas akademika. | **Sesuai** |
| **Sub Menu Masuk** | Sub menu "Masuk" untuk Role Peneliti | Elemen tab navigasi `Sub Menu: Masuk` dengan lencana `Role Dosen Peneliti`. | **Sesuai** |
| **Isi Tampilan: Nama Pengguna** | Nama Pengguna | Input field dengan label `Nama Pengguna (Email Kedinasan atau NIDN / NIP)` mendukung email institusi dan nomor NIDN/NIP. | **Sesuai** |
| **Isi Tampilan: Kata Sandi** | Kata Sandi | Input field dengan label `Kata Sandi`, placeholder formal, dan tombol interaktif tampilkan/sembunyikan sandi. | **Sesuai** |
| **Pemenuhan Akses Internal** | Sistem hanya bisa diakses oleh dosen internal PKTJ | Validasi ganda: Banner panduan kelembagaan akses khusus dosen internal 3 Prodi PKTJ (D4 RSTJ, D4 TRO, D3 TO) + validasi server-side status aktif dan peranan dosen/peneliti. | **Sesuai** |
| **Pengalihan Pasca Login** | Mengarahkan ke modul kerja dosen | Dosen internal yang berhasil login langsung dialihkan ke `/dosen/dashboard` untuk mengakses menu pengajuan usulan dan pemantauan kegiatan. | **Sesuai** |
| **Kepatuhan Spasial & Bahasa** | Grid 4px, zero-emoji, tanpa kata terlarang | Semua margin/padding kelipatan 4px, touch target tombol minimal 48px, ikon SVG fungsional tanpa emoji, tanpa kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`vendor/bin/pint --test`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tuntas tanpa galat.
- **Rangkaian Tes Fungsional (`php artisan test`)**:
  - `AuthenticationTest`: 14 pengujian lulus 100% (48 asersi valid), termasuk verifikasi render Sub Menu Masuk, panduan dosen internal PKTJ, login via email dan NIDN/NIP, proteksi akun non-aktif, dan pengalihan ke dasbor dosen.
  - `AdminWorkflowTest`: 21 pengujian fitur lulus 100% (213 asersi valid).
  - **Seluruh Rangkaian Tes Sistem**: 237 pengujian lulus 100% dengan total 1.289 asersi valid tanpa regresi (*zero regression*).

