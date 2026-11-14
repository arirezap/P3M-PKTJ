# Laporan Audit & Implementasi: Role Peneliti (Dosen) - Halaman Review Proposal (Sub Menu 2. Revisi Proposal)

**Tanggal:** 12 November 2026  
**Modul:** Portal Dosen / Peneliti (SIM P3M PKTJ)  
**Halaman:** Review Proposal  
**Sub Menu:** 2. Revisi Proposal  
**Dasar Kebutuhan:** Dokumen Kebutuhan Sistem P3M PKTJ, PRD.md (Poin 4.2 sub 2: Review Proposal), dan audit.md (Baris 368)

---

## 1. Ringkasan Kebutuhan & Hasil Konfirmasi Pengguna

Berdasarkan dokumen spesifikasi dan konfirmasi terarah bersama pengguna:
1. **Navigasi Halaman Mandiri**:
   - Disediakan sub-menu khusus **"2. Revisi Proposal"** di bawah kelompok menu **"Review Proposal"** pada sidebar SIM P3M (`layouts/dashboard.blade.php`).
   - Dilengkapi lencana (*badge*) angka dinamis pada sidebar jika terdapat usulan aktif milik dosen yang berstatus `revisi` dan memerlukan tindakan perbaikan segera.
   - Rute daftar usulan revisi: `GET /dosen/review-proposal/revisi` (`route('dosen.proposals.revisi.index')`).
   - Rute formulir unggah revisi per usulan: `GET /dosen/review-proposal/revisi/{proposal}` (`route('dosen.proposals.revisi.show', $proposal)`).
   - Rute penyimpanan berkas naskah revisi: `POST /dosen/review-proposal/revisi/{proposal}` (`route('dosen.proposals.revisi.store', $proposal)`).
2. **Pemenuhan Ketentuan Revisi Proposal**:
   - *"Apabila pengajuan proposal terdapat revisi dari reviewer, maka pengusul wajib unggah file tambah proposal, kemudian klik simpan dalam batas waktu yang ditentukan."*
   - Isian utama: **Unggah file revisi proposal** (format PDF, ukuran maksimal 10 MB).
   - Isian pendukung: Ringkasan perbaikan / tanggapan ringkas dari dosen pengusul (opsional, teks hingga 1000 karakter).
3. **Pengelolaan Batas Waktu (*Deadline*) & Hitung Mundur**:
   - Menghitung tenggat waktu perbaikan dari `batas_waktu_review` catatan reviewer, atau default 7 hari kalender sejak status revisi ditetapkan.
   - Menyajikan informasi tanggal batas waktu lengkap beserta indikator hitung mundur (*countdown*) sisa hari:
     - Sisa waktu normal (biru): "Sisa X Hari".
     - Sisa waktu mendesak (kuning/amber): "Perhatian: Segera Unggah (Sisa <= 2 Hari / Hari Ini)".
     - Terlewat batas waktu (merah): "Batas Waktu Terlewat / Kedaluwarsa".
4. **Alur Transisi Status & Akses Dokumen**:
   - Dosen dapat mengunduh naskah proposal awal dan berkas koreksi reviewer (`file_catatan_revisi`) sebagai acuan perbaikan.
   - Penyimpanan berkas revisi proposal secara otomatis mengalihkan status usulan dari `revisi` menjadi `sedang_direview`, sehingga usulan masuk kembali ke antrean penilaian tim reviewer.
   - Pemisahan tab daftar: Tab `Perlu Revisi` (usulan aktif yang menunggu perbaikan) dan Tab `Riwayat Revisi Terkirim` (usulan yang perbaikannya telah dikirimkan).

---

## 2. Rincian Teknis Implementasi

### A. Kontroler Baru: `App\Http\Controllers\Dosen\ProposalRevisionController`
- `index(Request $request)`:
  - Mengambil daftar usulan milik dosen pengusul dengan filter tab:
    - `perlu_revisi`: usulan berstatus `revisi`.
    - `riwayat`: usulan yang memiliki `file_revisi` dan status selain `revisi`.
  - Melakukan komputasi deadline dan sisa hari pada setiap usulan.
  - Menghitung statistik usulan untuk badge dan kartu ringkasan.
- `show(Proposal $proposal)`:
  - Memverifikasi otorisasi kepemilikan (`$proposal->user_id === Auth::id()`).
  - Memvalidasi bahwa usulan benar-benar berstatus `revisi` (jika bukan, dialihkan ke indeks dengan pesan informasi).
  - Menghitung batas waktu, status kedaluwarsa, dan sisa hari.
  - Memuat relasi data penelaahan (`reviews.reviewer`, prodi).
- `store(Request $request, Proposal $proposal)`:
  - Memvalidasi berkas revisi naskah proposal: format wajib PDF (`mimes:pdf`), ukuran maksimal 10 MB (`max:10240`), dan catatan pengusul (opsional, maks 1000 karakter).
  - Menyimpan berkas fisik ke direktori `storage/app/public/proposals_revisi/`.
  - Menghapus berkas revisi lama jika ada penggantian berkas.
  - Memperbarui status usulan menjadi `sedang_direview` dan menambahkan catatan dosen pengusul ke riwayat catatan.
  - Mengalihkan pengguna kembali ke indeks dengan pesan sukses formal.
- `authorizeAccess(Proposal $proposal)`:
  - Memastikan hanya pemilik usulan yang berhak membuka formulir dan mengunggah perbaikan (mencegah *insecure direct object references* / IDOR).

### B. Antarmuka Pengguna (Blade Views)
1. [`resources/views/dosen/proposals/revisi/index.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/proposals/revisi/index.blade.php):
   - Header halaman formal tanpa eyebrow badge AI-slop.
   - 2 kartu ringkasan: *Perlu Revisi Segera* dan *Riwayat Revisi Terkirim*.
   - Tab navigasi interaktif dengan badge hitungan data.
   - Tabel usulan responsif dengan kolom: Usulan Kegiatan (Kode, Jenis, Prodi, Tahun Anggaran), Judul & Skema, Batas Waktu & Sisa Hari (indikator status), Catatan Penilai/Reviewer (lengkap dengan tautan berkas koreksi reviewer), dan Tombol Tindakan *"Unggah Revisi"*.
2. [`resources/views/dosen/proposals/revisi/show.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/proposals/revisi/show.blade.php):
   - Banner status batas waktu perbaikan terintegrasi dengan hitung mundur hari.
   - Kolom kiri: Catatan evaluasi tim reviewer, tautan unduh berkas koreksi reviewer, dan riwayat dokumen usulan (naskah awal & revisi terdahulu).
   - Kolom kanan: Formulir mandiri unggah naskah revisi berformat PDF (maksimal 10 MB), textarea catatan penjelasan perbaikan dari pengusul, petunjuk pemenuhan, dan tombol aksi *"Simpan Berkas Revisi Proposal"*.
3. Navigasi Sidebar SIM P3M ([`resources/views/layouts/dashboard.blade.php`](file:///c:/laragon/www/p3m/resources/views/layouts/dashboard.blade.php)):
   - Menambahkan menu `2. Revisi Proposal` di bawah kelompok *Review Proposal*.
   - Badge angka dinamis `$sidebarRevisiCount` yang tampil otomatis jika terdapat usulan berstatus `revisi`.

---

## 3. Hasil Pengujian Otomatis (Automated Testing)

File pengujian baru: [`tests/Feature/DosenProposalRevisionTest.php`](file:///c:/laragon/www/p3m/tests/Feature/DosenProposalRevisionTest.php)

| No | Nama Skenario Uji | Status |
|---|---|---|
| 1 | `test_guest_cannot_access_proposal_revision_pages` | Lulus (Redirect ke login) |
| 2 | `test_dosen_can_view_revisi_index_page_with_active_proposals` | Lulus (Tampil data usulan, catatan reviewer, sisa hari) |
| 3 | `test_dosen_can_view_revisi_index_riwayat_tab` | Lulus (Tampil tab riwayat usulan perbaikan) |
| 4 | `test_dosen_can_view_show_revision_page_for_own_proposal_in_revisi_status` | Lulus (Formulir mandiri & catatan evaluasi tampil) |
| 5 | `test_dosen_is_redirected_if_proposal_is_not_in_revisi_status` | Lulus (Redirect ke indeks bila status bukan revisi) |
| 6 | `test_dosen_cannot_access_revision_page_of_another_lecturer` | Lulus (Status 403 Forbidden / isolasi akses) |
| 7 | `test_dosen_can_upload_pdf_revision_file_within_deadline` | Lulus (File tersimpan di storage, status berubah ke `sedang_direview`) |
| 8 | `test_dosen_cannot_upload_invalid_file_extension` | Lulus (Validasi format PDF bekerja) |
| 9 | `test_dosen_cannot_upload_file_exceeding_10mb` | Lulus (Validasi batas maksimal 10 MB bekerja) |
| 10 | `test_sidebar_shows_active_revision_badge` | Lulus (Badge angka muncul pada menu sidebar) |

Hasil eksekusi seluruh pengujian aplikasi: **293 tests passed (1,690 assertions)** tanpa kegagalan.

---

## 4. Kepatuhan Standar Desain & Aturan Proyek

- **Aturan Bebas Emoji (Zero-Emoji Policy)**: Seluruh antarmuka, formulir, pesan status, kode sumber, dan dokumentasi 100% bebas dari karakter emoji.
- **Aturan Bebas Kata 'Resmi'**: Tidak terdapat kata "resmi" pada seluruh teks antarmuka dan label sistem.
- **Sistem Spasial Grid 4px**: Seluruh kelas tata letak Tailwind CSS menggunakan kelipatan 4 pixel (`p-4`, `p-6`, `space-y-6`, `h-10`, `rounded-xl`, `leading-4`, dst).
- **Responsivitas Multi-Device**: Teruji rapi pada layar Smartphone (`< 640px`), Tablet (`640px - 1023px`), Laptop, dan Desktop tanpa horizontal overflow.
- **Standar Format Kode**: 100% lulus audit Laravel Pint (`vendor/bin/pint --test`).
- **Kompilasi Aset**: 100% lulus kompilasi Vite (`npm run build`).

