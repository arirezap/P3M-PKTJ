# Laporan Audit & Penyelarasan Modul Pendaftaran Proposal (Sub Menu: Jadwal Kegiatan)

Tanggal: 11 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 6: SI Peneliti - Pendaftaran Proposal, Sub Menu 6: Jadwal) & `PRD.md` (Poin 6)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Peneliti (Dosen) Halaman Pendaftaran Proposal** pada **Sub Menu 6: Jadwal Kegiatan** telah diselesaikan secara menyeluruh sesuai dokumen spesifikasi kebutuhan sistem dan hasil klarifikasi pengguna (*Grilling Interview*).

Modul ini menjawab seluruh mandat operasional yang dipersyaratkan:
1. **Struktur Tabel Jadwal Kegiatan Sesuai Dokumen**:
   - Kolom `No`: Penomoran urut otomatis (1, 2, dst.).
   - Kolom `Nama Kegiatan`: Uraian judul agenda atau tahapan pelaksanaan kegiatan penelitian/pengabdian.
   - Kolom `Urutan Tahun`: Lencana penanda tahun ke berlakunya tahapan kegiatan (Tahun ke-1, Tahun ke-2, dst.).
   - Kolom `Tanggal Mulai`: Format tanggal pelaksanaan awal (`dd/mm/yyyy`).
   - Kolom `Tanggal Selesai`: Format tanggal pelaksanaan akhir (`dd/mm/yyyy`).
   - Kolom `Aksi`: Tombol sunting/edit interaktif untuk memuat kembali isian ke modal dan tombol hapus agenda kegiatan.
2. **Form Input Jadwal Kegiatan (Modal Dialog Interaktif)**:
   - Terbuka saat peneliti mengklik tombol **"+ Tambah Jadwal Kegiatan"**.
   - Urutan isian formulir mengunci urutan persis sesuai dokumen kebutuhan:
     1. **Urutan Tahun / Tahun ke berapa**: Pilihan dropdown tahun ke berlakunya kegiatan (Tahun ke-1 s.d. `lamaKegiatanTahun`).
     2. **Nama Kegiatan**: Isian teks deskripsi tahapan pelaksanaan kegiatan.
     3. **Tanggal Mulai**: Pemilih tanggal (*date input*).
     4. **Tanggal Selesai**: Pemilih tanggal (*date input*).
   - Dilengkapi validasi tanggal logis di sisi peramban (Alpine.js) dan di sisi backend (Laravel validation `after_or_equal:jadwal_kegiatan.*.tanggal_mulai`), mencegah tanggal selesai lebih awal dari tanggal mulai.
   - Tampilan proposal baru diawali dengan tabel bersih kosong murni (*clean empty table*) tanpa sisa data draf usang.
3. **Penyimpanan Berkelanjutan & Otomatis**:
   - Terikat langsung ke kolom JSON `jadwal_kegiatan` pada tabel `proposals`.
   - Data otomatis tersimpan saat berpindah tahapan atau menekan tombol simpan draf usulan.
   - Dilengkapi lencana status *"Status Pengisian: Seluruh agenda jadwal kegiatan tersimpan otomatis ke dalam usulan proposal."*.
4. **Penyelarasan Seluruh Alur Tampilan**:
   - **Formulir Pendaftaran Proposal Baru** (`create.blade.php`): Tabel responsif, modal input terstruktur, validasi tanggal real-time, empty state bersih, navigasi antar sub menu.
   - **Formulir Ubah Draf Proposal** (`edit.blade.php`): Memuat kembali jadwal eksisting, modal input identik, kemampuan ubah/tambah/hapus agenda.
   - **Tinjauan Detail Proposal** (`show.blade.php`): Menampilkan tabel Sub Menu 6 secara elegan dengan urutan tahun, tanggal terformat rapi, dan penempatan kronologis tepat setelah Sub Menu 5 (RAB).
5. **Kepatuhan Desain & Kode**:
   - Skala spasial Tailwind CSS kelipatan 4px murni (*Strict 4px Spatial Grid*).
   - Bebas sepenuhnya dari emoji (*Strict Zero-Emoji Policy*).
   - Bebas dari penggunaan kata "resmi" (*Strict Prohibited 'Resmi' Policy*).
   - Keseimbangan tag HTML `<div>` 100% presisi (`diff=0` di semua berkas antarmuka).

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Butir Acuan | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Tabel Jadwal** | No, Nama Kegiatan, Urutan Tahun, Tanggal Mulai, Tanggal Selesai | Tabel presisi 6 kolom (No, Nama Kegiatan, Urutan Tahun, Tanggal Mulai, Tanggal Selesai, Aksi) | **Sesuai** |
| **Modal Input** | Form interaktif muncul saat klik Tambah Jadwal Kegiatan | Modal dialog interaktif Alpine.js dengan aksesibilitas keyboard dan backdrop blur | **Sesuai** |
| **Urutan Input** | 1. Tahun ke berapa $\rightarrow$ 2. Nama kegiatan $\rightarrow$ 3. Tanggal mulai $\rightarrow$ 4. Tanggal selesai | Urutan elemen form modal mengunci urutan persis: Tahun ke- $\rightarrow$ Nama Kegiatan $\rightarrow$ Tgl Mulai $\rightarrow$ Tgl Selesai | **Sesuai** |
| **Validasi Tanggal** | Tanggal selesai tidak boleh mendahului tanggal mulai | Validasi ganda: alert reaktif pada modal form & rule Laravel `after_or_equal:jadwal_kegiatan.*.tanggal_mulai` | **Sesuai** |
| **Kondisi Awal** | Tabel bersih untuk usulan baru | Inisialisasi tabel kosong murni (`[]`) pada form usulan baru | **Sesuai** |
| **Penyimpanan** | Tersimpan otomatis tanpa beban manual | Kolom `jadwal_kegiatan` (JSON array) pada model `Proposal` | **Sesuai** |
| **Kepatuhan Desain** | Grid 4px, zero-emoji, tanpa kata "resmi" | Margin/padding kelipatan 4px murni, SVG minimalis, zero-emoji, zero 'resmi' | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi Mutu

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`vendor/bin/pint --test`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tuntas tanpa galat (`npm run build`).
- **Rangkaian Tes Fungsional (`php artisan test`)**:
  - `DosenProposalTest`: 29 pengujian lulus 100% (293 asersi valid).
  - **Seluruh Rangkaian Tes Sistem**: 262 pengujian lulus 100% dengan total 1.545 asersi valid tanpa satu pun kegagalan (*zero regression*).

