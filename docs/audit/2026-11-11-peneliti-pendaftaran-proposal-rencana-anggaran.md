# Laporan Audit & Pemenuhan Fitur: Role Peneliti - Halaman Pendaftaran Proposal: Sub Menu 5 (Rencana Anggaran)

**Tanggal**: 11 November 2026  
**Modul**: Portal Dosen / Peneliti - Pendaftaran Proposal Usulan  
**Sub Menu**: 5. Rencana Anggaran (RAB)  
**Dokumen Acuan**:
- `Kebutuhan Website P3M rev.xlsx` (Halaman 6): Sub Menu 5 Rencana Anggaran
- `PRD.md`: Bagian Modul Pengusulan Proposal Penelitian & Pengabdian (Poin 5)
- `audit.md`: Sistem Informasi Peneliti / Dosen - Pendaftaran Proposal (Rencana Anggaran 4 jenis belanja)
- `AGENTS.md`: Mandat Standar Kualitas Antarmuka Multi-Device, Skala Spasial Grid Kelipatan 4px, Larangan Emoji, dan Kepatuhan Kebijakan Tanpa Kata Terlarang

---

## 1. Ringkasan Eksekutif

Audit dan sinkronisasi fitur pada **Role Peneliti (Dosen) - Halaman Pendaftaran Proposal: Sub Menu 5 (Rencana Anggaran)** telah berhasil diimplementasikan secara komprehensif. Implementasi ini memenuhi seluruh spesifikasi tampilan dan pemenuhan operasional akademik:
1. **Penyajian Tabel Rencana Anggaran**:
   - Kolom `Jenis Pembelanjaan`: 4 kategori belanja baku (*Honorarium*, *Bahan Habis Pakai*, *Biaya Perjalanan*, *Biaya Sewa*).
   - Kolom `Tahun ke-`: Urutan tahun anggaran berlaku (Th. 1, Th. 2, dst. disesuaikan dengan durasi kegiatan).
   - Kolom `Nama item`: Nama spesifik barang atau kebutuhan.
   - Kolom `Detail item`: Spesifikasi teknis, satuan, atau durasi (misal: *2 Orang x 4 Jam*, *5 Rim Kertas A4 80gr*, *Rental Mobil 3 Hari*).
   - Kolom `Biaya satuan`: Nominal harga per satuan unit dalam Rupiah.
   - Kolom `Total`: Perhitungan total subtotal biaya (Volume $\times$ Biaya Satuan) secara otomatis.
   - Kolom `Aksi`: Tombol edit (memuat kembali data ke modal form) dan tombol hapus baris.
2. **Form Input Rencana Anggaran (Modal Dialog Interaktif)**:
   - Terbuka melalui tombol **"+ Tambah Rencana Anggaran"**.
   - Dilengkapi petunjuk teknis multi-tahun: *"Pertama isikan urutan tahun anggaran tersebut berlaku. Jika anggaran tersebut berlaku untuk lebih dari satu tahun, maka masukkan anggaran yang sama lebih dari satu kali dengan urutan tahun yang berbeda."*
   - Urutan field form: Urutan Tahun Anggaran, Jenis Anggaran (4 pilihan baku), Penggunaan (peruntukan kegiatan), Nama Item, Detail Item, Biaya Satuan, Volume/Kuantitas, dan Total kalkulasi otomatis.
3. **Penyimpanan Otomatis Tanpa Beban Manual (*Seamless Auto-Save*)**:
   - Data anggaran terikat secara reaktif dengan formulir proposal dan tersimpan otomatis ke basis data saat berpindah sub-menu atau menyimpan draf usulan.
   - Indikator status sistem menampilkan *"Rencana Anggaran Tersimpan Otomatis"*.
4. **Rekapitulasi 4 Kategori Belanja**:
   - Kartu ringkasan subtotal per kategori belanja (Honorarium, Bahan Habis Pakai, Biaya Perjalanan, Biaya Sewa) dan total keseluruhan anggaran usulan.

---

## 2. Struktur Data & Migrasi Basis Data

Penambahan kolom terstruktur pada tabel `proposal_budgets` melalui migrasi:
- **Berkas Migrasi**: `database/migrations/2026_11_11_000002_add_detailed_fields_to_proposal_budgets_table.php`
- **Atribut Baru**:
  - `detail_item` (`string`, nullable): Menyimpan spesifikasi teknis atau rincian satuan.
  - `penggunaan` (`string`, nullable): Menyimpan keterangan peruntukan atau keperluan belanja kegiatan.
- **Model** `app/Models/ProposalBudget.php`:
  - Menambahkan atribut baru ke properti `$fillable`.
  - Menambahkan *accessor* `kategori_label` untuk penyajian label formal 4 kategori belanja.

---

## 3. Berkas-Berkas yang Diperbarui

1. `database/migrations/2026_11_11_000002_add_detailed_fields_to_proposal_budgets_table.php`
2. `app/Models/ProposalBudget.php`
3. `app/Http/Controllers/Dosen/ProposalController.php`
4. `resources/views/dosen/proposals/create.blade.php`
5. `resources/views/dosen/proposals/edit.blade.php`
6. `resources/views/dosen/proposals/show.blade.php`
7. `tests/Feature/DosenProposalTest.php`

---

## 4. Hasil Pengujian & Jaminan Kualitas

- **Feature Tests (`DosenProposalTest`)**: 25/25 lulus (256 *assertions*).
- **Full Test Suite (`php artisan test`)**: 258/258 lulus (1.508 *assertions*).
- **Gaya Kode (`vendor/bin/pint --test`)**: 100% lulus tanpa pelanggaran.
- **Kompilasi Aset (`npm run build`)**: Berhasil dikompilasi tanpa galat.
- **Kebijakan Proyek**: 0 penggunaan kata terlarang "resmi", 0 emoji, dan kepatuhan sistem spasial grid kelipatan 4px.

