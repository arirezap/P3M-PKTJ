# Laporan Audit & Penyelarasan Modul Pendaftaran Proposal (Sub Menu: Anggota Tim Pengusul)

Tanggal: 11 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 5: SI Peneliti - Pendaftaran Proposal, Sub Menu 2: Anggota) & `audit.md` (Baris 366)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Peneliti (Dosen) Halaman Pendaftaran Proposal** pada **Sub Menu 2: Anggota** telah selesai diimplementasikan secara menyeluruh sesuai spesifikasi dokumen acuan kebutuhan sistem dan hasil klarifikasi pengguna (*Grilling Interview*).

Modul ini menjawab seluruh mandat operasional yang dipersyaratkan:
1. **Pemisahan 3 Kelompok Anggota yang Rapi & Terstruktur**:
   - **1) Anggota Dosen Internal**:
     - *No*: Nomor urut terstruktur. Baris pertama (No 1) otomatis terisi akun Ketua Tim Pengusul (dosen yang sedang login atau pemilik proposal) yang tidak dapat dihapus (*locked primary row*). Baris berikutnya (No 2, dst) adalah anggota dosen internal tambahan.
     - *NIDN*: Nomor Induk Dosen Nasional internal PKTJ.
     - *NIP/NIK*: Nomor Induk Pegawai / Nomor Induk Kependudukan.
     - *Nama*: Nama lengkap beserta gelar akademik. Dilengkapi fitur *dropdown quick-select* dari master dosen aktif PKTJ yang otomatis mengisi NIDN, NIP, nama, jabatan fungsional, dan prodi secara instan namun tetap dapat diedit manual.
     - *Jabatan Fungsional*: Jabatan fungsional dosen (Asisten Ahli, Lektor, dsb).
     - *Prodi Homebase*: Pilihan terstandarisasi dari 3 Program Studi PKTJ: `D4 RSTJ`, `D4 TRO`, dan `D3 TO`.
     - *Peran*: Ketua Pengusul (otomatis baris 1) / Dosen Anggota.
     - *Status*: Penanda status kelembagaan ("Dosen Internal PKTJ").
   - **2) Anggota Dosen Eksternal**:
     - Bagian ini disediakan khusus apabila terdapat keterlibatan dosen atau peneliti dari luar PKTJ (kampus, politeknik, atau lembaga riset eksternal).
     - Disajikan dalam tabel panel terpisah dengan kolom: *No*, *NIP/NIK*, *Nama*, *Asal Instansi/Institusi*, *Fakultas/Prodi*, dan *Negara*.
   - **3) Anggota Taruna/Mahasiswa**:
     - Bagian ini disediakan khusus apabila penelitian/pengabdian melibatkan taruna/mahasiswa PKTJ.
     - Disajikan dalam tabel panel terpisah dengan kolom: *No*, *Notar* (Nomor Taruna / NIM), *Nama*, *Prodi* (pilihan D4 RSTJ, D4 TRO, atau D3 TO), dan *Angkatan* (misal: "Angkatan 64").
2. **Penyimpanan Basis Data Terstruktur & Fleksibel**:
   - Dibuat migrasi basis data `2026_11_11_000001_add_detailed_fields_to_proposal_members_table.php` untuk menambahkan kolom: `nip_nik`, `jabatan_fungsional`, `prodi`, `fakultas_prodi`, `angkatan`, dan `status_anggota` pada tabel `proposal_members`.
   - Controller (`app/Http/Controllers/Dosen/ProposalController.php`) diperbarui untuk memvalidasi dan memetakan array anggota ke dalam model `ProposalMember` secara presisi.
3. **Penyelarasan Seluruh Alur Antarmuka**:
   - **Formulir Pendaftaran Proposal Baru** (`create.blade.php`): 3 tabel panel dinamis berbasis Alpine.js dengan komputasi indeks terisolasi (`internalMembers`, `externalMembers`, `tarunaMembers`) yang langsung terikat ke payload array formulir Laravel. Dilengkapi tombol aksi *"Simpan Draf Usulan"*.
   - **Formulir Ubah Draf Proposal** (`edit.blade.php`): Menyajikan data anggota eksisting yang terisi otomatis ke dalam masing-masing panel kategori dengan kemampuan menambah, memilih cepat dosen, maupun menghapus baris anggota, serta tombol *"Simpan Pembaruan Draf"*.
   - **Tampilan Rincian Usulan** (`show.blade.php`): Menampilkan 3 tabel ringkasan anggota secara terpisah, rapi, dan informatif bagi dosen maupun reviewer.
4. **Kepatuhan Desain & Kode**:
   - Skala spasial Tailwind CSS kelipatan 4px murni (*Strict 4px Spatial Grid*).
   - Bebas sepenuhnya dari emoji (*Strict Zero-Emoji Policy*).
   - Bebas dari penggunaan kata "resmi" (*Strict Prohibited 'Resmi' Policy*).
   - Program Studi di lingkungan PKTJ terbatas pada 3 prodi: D4 RSTJ, D4 TRO, dan D3 TO.

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Butir Acuan | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **1) Dosen Internal PKTJ** | No, NIDN, NIP/NIK, Nama, Jabatan Fungsional, Prodi Homebase, Peran, Status | Panel tabel tersendiri; Baris 1 otomatis Ketua Tim; Baris 2+ anggota dosen internal dengan *quick-select* dari data master dosen PKTJ. | **Sesuai** |
| **2) Dosen Eksternal** | No, NIP/NIK, Nama, Asal Instansi/Institusi, Fakultas/Prodi, Negara | Panel tabel tersendiri; Formulir isian dosen luar PKTJ lengkap beserta asal instansi, fakultas/prodi luar, dan negara. | **Sesuai** |
| **3) Taruna/Mahasiswa** | No, Notar, Nama, Prodi, Angkatan | Panel tabel tersendiri; Formulir isian taruna PKTJ dengan Notar, Nama, pilihan 3 prodi PKTJ, dan Angkatan. | **Sesuai** |
| **Logika Urutan Pengisian** | Dosen internal dahulu, kemudian dosen eksternal, lalu taruna | Struktur 3 panel tersusun berurutan secara logis dari atas ke bawah pada Sub Menu 2. | **Sesuai** |
| **Simpan Draf Mandiri** | Dosen dapat menyimpan draf kapan saja | Tombol aksi "Simpan Draf Usulan" / "Simpan Pembaruan Draf" tersedia langsung di Sub Menu 2. | **Sesuai** |
| **Kepatuhan 3 Prodi PKTJ** | Hanya D4 RSTJ, D4 TRO, D3 TO | Dropdown prodi pada anggota internal dan taruna terkunci hanya pada 3 prodi PKTJ. | **Sesuai** |
| **Standar Kualitas & Desain** | Grid 4px, zero-emoji, tanpa kata "resmi" | Semua margin/padding kelipatan 4px, bebas emoji, tanpa kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi Mutu

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`vendor/bin/pint --test`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tuntas tanpa galat (`npm run build`).
- **Rangkaian Tes Fungsional (`php artisan test`)**:
  - `DosenProposalTest`: 15 pengujian lulus 100% (139 asersi valid), termasuk verifikasi render 3 kategori tabel anggota, persistensi basis data kolom rinci anggota (`nip_nik`, `jabatan_fungsional`, `prodi`, `fakultas_prodi`, `angkatan`, `status_anggota`), dan tampilan detail terpisah pada `show.blade.php`.
  - **Seluruh Rangkaian Tes Sistem**: 248 pengujian lulus 100% dengan total 1.391 asersi valid tanpa regresi (*zero regression*).

