# Laporan Audit & Penyelarasan Modul Pendaftaran Proposal (Sub Menu: Identitas Usulan)

Tanggal: 10 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 5: SI Peneliti - Pendaftaran Proposal, Sub Menu 1: Identitas Usulan) & `audit.md` (Baris 380–385)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Peneliti Halaman Pendaftaran Proposal** pada **Sub Menu 1: Identitas Usulan** telah selesai diimplementasikan secara komprehensif sesuai spesifikasi dokumen acuan kebutuhan sistem dan hasil klarifikasi pengguna (*Grilling Interview*).

Modul ini menjawab seluruh mandat operasional yang dipersyaratkan:
1. **Pemenuhan 10 Butir Lengkap Identitas Usulan (Butir a s.d. j)**:
   - **a. Jenis Kegiatan**: Pilihan seleksi kartu radio interaktif: `1) Penelitian` (pengembangan rekayasa otomotif dan keselamatan transportasi jalan) atau `2) Pengabdian kepada Masyarakat (PKM)` (penerapan teknologi tepat guna, desa binaan, dan edukasi keselamatan lalu lintas).
   - **b. Judul**: Kolom textarea isian teks judul usulan kegiatan secara lengkap, spesifik, dan jelas.
   - **c. Ringkasan**: Kolom textarea isian ringkasan usulan (abstrak) yang menguraikan latar belakang masalah, urgensi riset, metodologi, dan target capaian utama dengan panduan maksimal 500 kata.
   - **d. Kata Kunci**: Kolom input isian kata kunci yang dipisahkan dengan tanda koma.
   - **e. Bidang Fokus**: Kolom input isian bidang fokus prioritas keselamatan dan rekayasa transportasi jalan.
   - **f. Lama Kegiatan**: Dropdown pilihan durasi pelaksanaan dalam tahun anggaran (1 Tahun Anggaran, 2 Tahun Jamak, 3 Tahun Jamak).
   - **g. Topik Kegiatan**: Kolom input isian topik kegiatan spesifik.
   - **h. Lokasi Penelitian**: Kolom input isian tempat pengujian / lokus pelaksanaan kegiatan.
   - **i. Usulan Biaya**: Input nominal mandiri `usulan_biaya` berformat mata uang Rupiah pada Sub Menu 1 yang tersinkronisasi dua arah (*two-way reactive binding*) dengan akumulasi rincian Rencana Anggaran Biaya (RAB) di Sub Menu 5. Jika dosen menyimpan draf awal sebelum mengisi RAB, sistem mencatat nominal usulan biaya ini sebagai nilai awal anggaran usulan.
   - **j. Dana Rekening**: Tiga kolom masukan penerima dana hibah terpadu:
     1. *Nama Bank* (`bank_nama`)
     2. *Nomor Rekening* (`bank_rekening`)
     3. *Nama Rekening* (`bank_pemilik`)
2. **Fleksibilitas Alur Simpan Draf Berkala**:
   - Dosen dapat menyimpan usulan sebagai draf secara berkala langsung dari Sub Menu 1 melalui tombol aksi fungsional **"Simpan Draf Usulan"** tanpa harus melengkapi seluruh 8 sub-menu sekaligus.
   - Dosen dapat melanjutkan pengisian sub-menu berikutnya kapan saja melalui dasbor dosen.
3. **Penyelarasan Tampilan Ubah Usulan & Detail Usulan**:
   - Formulir ubah draf usulan (`edit.blade.php`) dan tampilan detail usulan (`show.blade.php`) turut diselaraskan untuk menyajikan dan memperbarui seluruh 10 butir data identitas usulan secara konsisten.
4. **Kepatuhan Sistem Spasial Grid 4px, Kebijakan Nol-Emoji, & Tanpa Kata Terlarang**:
   - Seluruh dimensi margin, padding, tinggi tombol (`h-11` = 44px, `h-12` = 48px), celah kisi (`gap-2`, `gap-3`, `gap-4`), dan border radius berbasis kelipatan 4px murni.
   - Bebas sepenuhnya dari penggunaan emoji (*Strict Zero-Emoji Policy*) dan bebas dari penggunaan kata terlarang ("resmi").

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Butir Acuan | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **a. Jenis Kegiatan** | Pilihan: 1 Penelitian; 2) Pengabdian kepada Masyarakat | Pilihan kartu radio: `1) Penelitian` dan `2) Pengabdian kepada Masyarakat (PKM)` dengan penataan responsif. | **Sesuai** |
| **b. Judul** | Isian judul usulan kegiatan | Textarea input judul kegiatan lengkap, spesifik, dan jelas. | **Sesuai** |
| **c. Ringkasan** | Isian ringkasan usulan | Textarea abstrak usulan dilengkapi panduan teks maksimal 500 kata. | **Sesuai** |
| **d. Kata Kunci** | Isian kata kunci usulan | Input teks kata kunci dengan panduan pemisahan koma. | **Sesuai** |
| **e. Bidang Fokus** | Isian bidang fokus prioritas | Input teks prioritas keselamatan & rekayasa transportasi jalan. | **Sesuai** |
| **f. Lama Kegiatan** | Pilihan dalam tahun | Dropdown pilihan: 1 Tahun Anggaran, 2 Tahun, 3 Tahun. | **Sesuai** |
| **g. Topik Kegiatan** | Isian topik kegiatan | Input teks topik spesifik usulan kegiatan. | **Sesuai** |
| **h. Lokasi Penelitian** | Isian lokasi pelaksanaan kegiatan | Input teks lokasi penelitian / lokus kegiatan pengujian. | **Sesuai** |
| **i. Usulan Biaya** | Usulan biaya kegiatan | Input nominal mandiri `usulan_biaya` tersinkronisasi dua arah dengan tabel rincian RAB di Sub Menu 5. | **Sesuai** |
| **j. Dana Rekening** | Nama bank, no rekening, nama rekening | Tiga kolom isian terpadu: Nama Bank, Nomor Rekening, dan Nama Pemilik Rekening penerima hibah. | **Sesuai** |
| **Fitur Simpan Draf** | Fleksibilitas simpan bertahap | Tombol "Simpan Draf Usulan" tersedia langsung di Sub Menu 1. | **Sesuai** |
| **Standar Kualitas & Desain** | Grid 4px, zero-emoji, tanpa kata terlarang | Semua margin/padding kelipatan 4px, bebas emoji, tanpa kata terlarang ("resmi"). | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi Mutu

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`vendor/bin/pint --test`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tuntas tanpa galat (`npm run build`).
- **Rangkaian Tes Fungsional (`php artisan test`)**:
  - `DosenProposalTest`: 12 pengujian lulus 100% (98 asersi valid), termasuk verifikasi render 10 butir Identitas Usulan (a s.d. j) dan pengujian simpan draf langsung dari Sub Menu 1 dengan usulan biaya tersimpan rapi.
  - `AuthenticationTest`: 14 pengujian fitur login lulus 100% (48 asersi valid).
  - `AdminWorkflowTest`: 21 pengujian fitur lulus 100% (213 asersi valid).
  - **Seluruh Rangkaian Tes Sistem**: 237 pengujian lulus 100% dengan total 1.296 asersi valid tanpa regresi (*zero regression*).

