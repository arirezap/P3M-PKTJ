# Laporan Audit & Penyelarasan Modul Pendaftaran Proposal (Sub Menu: Atribut Usulan)

Tanggal: 11 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 5: SI Peneliti - Pendaftaran Proposal, Sub Menu 3: Atribut Usulan) & `audit.md` (Baris 366)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Peneliti (Dosen) Halaman Pendaftaran Proposal** pada **Sub Menu 3: Atribut Usulan** telah selesai diimplementasikan secara komprehensif sesuai spesifikasi dokumen acuan kebutuhan sistem dan hasil klarifikasi pengguna (*Grilling Interview*).

Modul ini menjawab seluruh mandat operasional yang dipersyaratkan:
1. **Pemenuhan Pemicu "Upload File Proposal" & Form Unggah Berkas**:
   - Menampilkan kartu aksi pemicu **"Upload File Proposal"** yang dilengkapi ikon dokumen dan deskripsi panduan yang lugas.
   - Ketika tombol pemicu diklik, sistem memunculkan **Form upload file proposal** secara interaktif berbasis Alpine.js.
   - Form upload file proposal memuat:
     - **Keterangan Nama File** (`nama_berkas_proposal`): Kolom input teks untuk mencatat penamaan file proposal demi memudahkan pengarsipan dokumen di sistem P3M. Jika dikosongkan, sistem secara otomatis mengisinya dengan nama asli berkas (*original client filename*).
     - **Pilih File Proposal** (`file_proposal`): Dropzone pemilihan berkas lokal dari komputer dengan validasi format wajib `.pdf` dan batas ukuran maksimal 10 MB. Dilengkapi pembacaan berkas lokal reaktif yang langsung menampilkan nama file dan ukuran file (KB/MB) saat file dipilih.
     - **Simpan Berkas**: Tombol aksi *"Simpan Berkas ke Draf"* di dalam blok form untuk langsung mengamankan berkas ke server storage disk `public/proposals` dan mencatat data ke basis data.
2. **Kartu Status & Pratinjau Berkas Terunggah**:
   - Setelah berkas dipilih atau tersimpan di server, sistem menyajikan kartu informasi berkas dengan penanda status (*badge* "Berkas Terpilih" / "Terunggah"), ukuran file, tautan unduh/pratinjau naskah PDF, serta tombol cepat *"Ganti File Proposal"*.
3. **Penyelarasan Tampilan Ubah & Detail Usulan**:
   - **Formulir Ubah Draf Usulan** (`edit.blade.php`): Menyajikan kartu berkas proposal eksisting lengkap dengan tautan unduh, tombol pemicu pembaruan berkas, serta form penggantian berkas dan tombol *"Simpan Pembaruan Draf"*.
   - **Tampilan Rincian Usulan** (`show.blade.php`): Menyediakan seksi khusus `Sub Menu 3: Atribut Usulan (Berkas Proposal)` yang menyajikan nama berkas, status ketersediaan di server, dan tombol unduh naskah proposal PDF bagi dosen maupun reviewer.
4. **Kepatuhan Desain & Kode**:
   - Mengikuti sistem spasial kelipatan 4px murni (*Strict 4px Spatial Grid*).
   - Bebas sepenuhnya dari emoji (*Strict Zero-Emoji Policy*).
   - Bebas dari penggunaan kata "resmi" (*Strict Prohibited 'Resmi' Policy*).
   - Pengujian visual dilakukan secara mandiri oleh pengguna (*No Autonomous Browser Launch*).

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Butir Acuan | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Sub Menu 3** | Atribut Usulan | Header badge Sub Menu 3 dan judul Atribut Usulan terpasang konsisten di formulir tambah, ubah, dan detail usulan. | **Sesuai** |
| **Isi Tampilan** | Upload File Proposal | Tombol dan kartu aksi pemicu "Upload File Proposal" terpampang jelas dengan ikon SVG minimalis. | **Sesuai** |
| **Interaksi Klik Pemicu** | Klik pada Upload File Proposal untuk memunculkan Form upload file proposal | Klik tombol "Upload File Proposal" membuka blok formulir interaktif `Form Upload File Proposal` via Alpine.js. | **Sesuai** |
| **Keterangan Nama File** | Isikan keterangan nama file | Kolom isian teks `nama_berkas_proposal` dengan fallback otomatis nama file asli jika dikosongkan. | **Sesuai** |
| **Pilih File Proposal** | Pilih file proposal | File input dengan dropzone drag-and-drop / klik pilih file, format `.pdf`, maksimal 10 MB. | **Sesuai** |
| **Unggah & Simpan** | Unggah file proposal, kemudian klik Simpan | Tombol simpan berkas ke draf usulan langsung di Sub Menu 3 dan tersimpan aman di server storage. | **Sesuai** |
| **Standar Kualitas & Desain** | Grid 4px, zero-emoji, tanpa kata "resmi" | Semua margin/padding kelipatan 4px, bebas emoji, tanpa kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi Mutu

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`vendor/bin/pint --test`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tuntas tanpa galat (`npm run build`).
- **Rangkaian Tes Fungsional (`php artisan test`)**:
  - `DosenProposalTest`: 19 pengujian lulus 100% (170 asersi valid), termasuk verifikasi render pemicu dan form upload file proposal, pengujian simpan draf dengan file proposal, pengujian update file proposal dan nama berkas, serta pengujian detail usulan.
  - **Seluruh Rangkaian Tes Sistem**: 252 pengujian lulus 100% dengan total 1.422 asersi valid tanpa regresi (*zero regression*).

