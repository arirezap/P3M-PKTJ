# Laporan Audit & Penyelarasan Halaman Utama (Home) Dasbor Administrator SIM P3M

Tanggal: 8 November 2026
Status: **Selesai & Terverifikasi (100% Lulus)**
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` (Role Admin, Halaman Home) & `audit.md` (Baris 350-351)

---

## 1. Ringkasan Eksekutif

Penyelarasan tampilan dan arsitektur fungsi pada **Halaman Utama Dasbor Administrator SIM P3M PKTJ** (`/admin/dashboard`) telah selesai dilakukan secara menyeluruh sesuai dengan dokumen spesifikasi kebutuhan sistem. Halaman utama ini berfungsi sebagai pusat kendali operasional kegiatan penelitian dan pengabdian masyarakat di lingkungan Politeknik Keselamatan Transportasi Jalan (PKTJ).

Tiga pilar utama yang diwujudkan:
1. **Penyajian 3 Sub-Menu Utama**:
   - **Sub-Menu 1: Penelitian** (`admin.penelitian.index`): Mengarahkan administrator untuk mengelola usulan penelitian, pemantauan berkas, penugasan penilai/reviewer, verifikasi catatan revisi, hingga arsip capaian luaran. Dilengkapi ringkasan statistik jumlah usulan dan berkas yang membutuhkan tindakan.
   - **Sub-Menu 2: Pengabdian Kepada Masyarakat** (`admin.pengabdian.index`): Memfasilitasi pengelolaan usulan kegiatan pengabdian kepada masyarakat (PkM), verifikasi mitra desa binaan maupun bengkel mitra, penugasan reviewer PkM, dan pemantauan pelaksanaan. Dilengkapi ringkasan statistik usulan PkM aktif dan berkas mendesak.
   - **Sub-Menu 3: Pengaturan**: Menyediakan navigasi ganda yang jelas untuk tata kelola sistem:
     - *Kelola Pengguna & Peran* (`admin.users.index`): Manajemen akun dosen dan penetapan multi-peran (Admin, Reviewer, Peneliti) berbasis tabel kotak centang.
     - *Pengaturan Konten Portal* (`admin.settings.profile`): Konfigurasi profil lembaga, video profil 16:9, narasi institusi, dan tata kelola informasi publik.
2. **Visualisasi Pipeline Siklus Hidup Usulan (Submission hingga Arsip Selesai)**:
   - Menghadirkan visualisasi terstruktur 7 tahapan proses kerja: *1. Submission Masuk*, *2. Seleksi Berkas*, *3. Dalam Penilaian*, *4. Perbaikan Revisi*, *5. Didanai / Lolos*, *6. Pelaksanaan*, dan *7. Arsip Selesai*.
   - Setiap kartu tahapan menampilkan jumlah usulan terkini secara dinamis dan indikator status berkas.
3. **Tabel Tindakan Pengajuan Masuk & Penugasan Reviewer**:
   - Menampilkan daftar usulan baru yang masuk dan membutuhkan tindakan admin dengan tombol fungsional *"Tugaskan Reviewer"* yang mengarah langsung ke modul terkait.
   - Tampilan telah dinormalisasi mengikuti standar sistem spasial kelipatan 4 pixel, tipografi minimal 12px (`text-xs`), ikon SVG fungsional tanpa emoji, dan tanpa penggunaan kata yang dilarang ("resmi").

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Modul / Komponen | Kebutuhan Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Sub-Menu 1: Penelitian** | Akses ke modul pengelolaan usulan penelitian | Kartu navigasi utama menuju `/admin/penelitian` dengan metrik usulan aktif, berkas butuh tindakan, dan tombol aksi terstandarisasi. | **Sesuai** |
| **Sub-Menu 2: Pengabdian Kepada Masyarakat** | Akses ke modul pengelolaan usulan PkM | Kartu navigasi utama menuju `/admin/pengabdian-masyarakat` dengan metrik usulan PkM aktif, berkas butuh tindakan, dan tombol aksi terstandarisasi. | **Sesuai** |
| **Sub-Menu 3: Pengaturan** | Akses ke modul pengaturan akun, hak akses peran, dan konfigurasi sistem | Kartu navigasi terpadu dengan navigasi ganda: tombol utama *Kelola Pengguna & Peran* (`/admin/users`) dan tombol pendukung *Pengaturan Konten Portal* (`/admin/settings/profile`). | **Sesuai** |
| **Tahapan Pipeline** | Pemantauan progres usulan dari submission hingga archive | Grid 7 tahapan siklus usulan (`submission`, `verifikasi`, `review`, `revisi`, `diterima`, `pelaksanaan`, `archive`) dengan perhitungan data dinamis dari basis data. | **Sesuai** |
| **Tabel Pengajuan Mendesak** | Daftar usulan yang memerlukan tindakan admin / penugasan reviewer | Tabel responsif menyajikan kode usulan, judul, bidang, pengusul, prodi (D4 RSTJ, D4 TRO, D3 TO), tahun anggaran, status, dan tombol aksi berikon SVG. | **Sesuai** |
| **Pintasan CMS Pendukung** | Pintasan ke pengelolaan konten portal publik | 3 kartu pintasan CMS publik: Berita & Agenda, Dokumen/Panduan/SOP, dan Data Rekap 3 Prodi PKTJ. | **Sesuai** |
| **Standar Spasial Grid 4px** | Seluruh margin, padding, gap kelipatan 4px | Menghilangkan kelas sembarang non-4px (`py-3.5`, `px-2.5`, `py-1.5`, `gap-1.5`) dan menggantinya dengan kelipatan 4 murni (`py-4`, `px-3`, `py-2`, `gap-2`). | **Sesuai** |
| **Kebijakan Tipografi & Ikon** | Ukuran font minimal 12px, zero-emoji, tanpa kata "resmi" | Mengeliminasi font sub-12px (`text-[10px]`, `text-[11px]`) menjadi `text-xs`, panah teks dikonversi menjadi ikon SVG presisi, dan tidak ada kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`{"tool":"pint","result":"passed"}`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil dengan ukuran 76.20 kB CSS dan 316.83 kB JS.
- **Rangkaian Pengujian Fitur (`php artisan test`)**:
  - `AdminWorkflowTest`: 11 pengujian lulus 100%, memverifikasi fungsi 3 sub-menu (Penelitian, Pengabdian, Pengaturan), alur pipeline 7 tahapan, penugasan reviewer, dan manajemen filter tab.
  - `AdminCmsTest`: 7 pengujian lulus 100%, memverifikasi proteksi rute dasbor admin dan navigasi sidebar.
  - **Seluruh Tes Unit & Fitur Aplikasi**: 225 tes lulus 100% dengan total 1.139 asersi.

