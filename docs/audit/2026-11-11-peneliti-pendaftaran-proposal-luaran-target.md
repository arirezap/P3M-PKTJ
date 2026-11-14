# Laporan Audit & Penyelarasan Modul Pendaftaran Proposal (Sub Menu: Luaran & Target)

Tanggal: 11 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 5: SI Peneliti - Pendaftaran Proposal, Sub Menu 4: Luaran & Target) & `audit.md` (Baris 366)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Peneliti (Dosen) Halaman Pendaftaran Proposal** pada **Sub Menu 4: Luaran & Target** telah selesai diimplementasikan secara komprehensif sesuai spesifikasi dokumen acuan kebutuhan sistem dan arahan pengguna (*Grilling Interview*).

Modul ini menjawab seluruh mandat operasional yang dipersyaratkan:
1. **Pemenuhan Kolom Tampilan Standar Dokumen Acuan**:
   - **a. No**: Nomor urut luaran (1, 2, dst) yang terstruktur rapi.
   - **b. Jenis Luaran**: Pilihan utama terstandarisasi yang mencakup 4 kategori acuan:
     1. `Jurnal Nasional`
     2. `Jurnal Internasional`
     3. `HKI` (Hak Kekayaan Intelektual)
     4. `Produk/Jasa`
   - **Deskripsi / Target Kualifikasi Spesifik**: Kolom input teks untuk menguraikan target capaian luaran secara spesifik (misal: terindeks Sinta 2, Paten Terdaftar, Purwarupa TRL 6, dsb).
   - **Status Luaran**: Penanda status luaran (*Wajib Skema* untuk luaran bawaan vs *Tambahan* untuk luaran yang ditambahkan manual oleh pengusul).
   - **Aksi**: Tombol hapus baris yang hanya aktif untuk luaran tambahan guna mencegah terhapusnya luaran wajib bawaan skema secara tidak sengaja.
2. **Pemunculan Otomatis Luaran Wajib Skema**:
   - Sesuai pemenuhan dokumen acuan: *"Luaran yang disyaratkan oleh skema akan muncul secara otomatis."*
   - Saat formulir dibuka, sistem secara otomatis menginisialisasi butir luaran wajib:
     - *Skema Penelitian*: Otomatis memuat `Jurnal Nasional` (Artikel Ilmiah terakreditasi Sinta 2 / Sinta 3) dan `HKI` (Pencatatan Hak Cipta / Paten Sederhana / Panduan Vokasi).
     - *Skema Pengabdian*: Otomatis memuat `Produk/Jasa` (Penerapan teknologi tepat guna atau purwarupa teruji bagi mitra sasaran) dan `Jurnal Nasional` (Publikasi artikel pengabdian kepada masyarakat / media massa).
3. **Penyimpanan Otomatis Tanpa Klik Manual (Seamless Auto-Save)**:
   - Mengikuti instruksi eksplisit pengguna (*"simpan dilakukan secara otomatis jangan click agar seamless"*), seluruh data luaran target terikat secara reaktif (*reactive binding*) ke dalam formulir usulan.
   - Dosen tidak diwajibkan mengeklik tombol simpan manual yang kaku. Setiap penambahan luaran atau peralihan sub-menu (misal mengeklik *"Lanjut: Sub Menu 5"*), data otomatis tersimpan dan terjaga aman dalam draf usulan.
   - Disediakan banner indikator status visual: *"Luaran wajib skema dimuat otomatis. Seluruh penambahan dan perubahan luaran tersimpan secara seamless dalam formulir usulan."* dengan lencana *"Tersimpan Otomatis"*.
4. **Penyelarasan Tampilan Ubah & Detail Usulan**:
   - **Formulir Ubah Draf Usulan** (`edit.blade.php`): Menyajikan tabel luaran target yang memuat data eksisting tersimpan, otomatis mengisi luaran wajib jika draf sebelumnya belum memiliki luaran, serta menyediakan tombol *"+ Tambah Luaran"* dan auto-save seamless.
   - **Tampilan Rincian Usulan** (`show.blade.php`): Menyediakan seksi khusus `Sub Menu 4: Luaran & Target yang Direncanakan` yang menyajikan tabel ringkasan butir luaran lengkap dengan nomor, jenis luaran, target spesifik, dan status luaran (*Wajib Skema* / *Tambahan*).
5. **Kepatuhan Desain & Kode**:
   - Mengikuti sistem spasial kelipatan 4px murni (*Strict 4px Spatial Grid*).
   - Bebas sepenuhnya dari emoji (*Strict Zero-Emoji Policy*).
   - Bebas dari penggunaan kata "resmi" (*Strict Prohibited 'Resmi' Policy*).
   - Pengujian visual dilakukan secara mandiri oleh pengguna (*No Autonomous Browser Launch*).

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Butir Acuan | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Sub Menu 4** | Luaran & Target | Header badge Sub Menu 4 dan judul Luaran & Target terpasang konsisten di formulir tambah, ubah, dan detail usulan. | **Sesuai** |
| **Kolom a. No** | Nomor urut | Kolom nomor urut reaktif (1, 2, dst) pada tabel luaran. | **Sesuai** |
| **Kolom b. Jenis Luaran** | Pilihan: Jurnal Nasional, Jurnal Internasional, HKI, Produk/Jasa | Pilihan dropdown terstandarisasi mencakup 4 jenis luaran dokumen acuan. | **Sesuai** |
| **Otomatisasi Skema** | Luaran yang disyaratkan oleh skema akan muncul secara otomatis | Luaran wajib otomatis dimuat saat formulir dibuka (Penelitian: Jurnal Nasional & HKI; Pengabdian: Produk/Jasa & Jurnal Pengabdian). | **Sesuai** |
| **Tambah Luaran** | Klik Tambah Luaran untuk menambahkan luaran lainnya | Tombol "+ Tambah Luaran" menambahkan baris baru dengan jenis luaran yang dapat dipilih bebas. | **Sesuai** |
| **Seamless Auto-Save** | Simpan otomatis tanpa klik manual | Data otomatis terikat dan tersimpan dalam draf usulan saat beralih sub-menu tanpa paksaan klik simpan manual. | **Sesuai** |
| **Standar Kualitas & Desain** | Grid 4px, zero-emoji, tanpa kata "resmi" | Semua margin/padding kelipatan 4px, bebas emoji, tanpa kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi Mutu

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`vendor/bin/pint --test`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tuntas tanpa galat (`npm run build`).
- **Rangkaian Tes Fungsional (`php artisan test`)**:
  - `DosenProposalTest`: 22 pengujian lulus 100% (203 asersi valid), mencakup pengujian inisialisasi otomatis luaran wajib skema, penambahan 4 jenis luaran standar, penyimpanan draf dengan array luaran target, serta tampilan detail usulan.
  - **Seluruh Rangkaian Tes Sistem**: 255 pengujian lulus 100% dengan total 1.455 asersi valid tanpa regresi (*zero regression*).

