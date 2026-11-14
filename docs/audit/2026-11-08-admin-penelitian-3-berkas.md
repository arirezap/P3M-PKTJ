# Laporan Audit & Penyelarasan Halaman Admin Penelitian (SIM P3M PKTJ)

Tanggal: 8 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 3: SI Admin - Penelitian) & `audit.md` (Baris 350–351)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Admin Halaman Penelitian** (`/admin/penelitian`) telah selesai diimplementasikan secara komprehensif sesuai dengan dokumen acuan `Kebutuhan Website P3M rev.xlsx` dan `Kebutuhan Website P3M rev.pdf` (Halaman 3).

Halaman ini menjalankan dua tugas pokok administrator institusi:
1. **Memberikan Tugas Kepada Reviewer**: Mengalokasikan penilai independen untuk setiap usulan penelitian yang masuk melalui modal dialog interaktif dengan opsi pemilihan reviewer aktif per program studi dan pengiriman catatan penugasan.
2. **Memantau Seluruh Progres Kegiatan (Submission hingga Archive)**: Menghadirkan visualisasi bar siklus terintegrasi 7 tahapan proses kerja (*1. Submission Masuk, 2. Verifikasi Berkas, 3. Penilaian Reviewer, 4. Perbaikan Revisi, 5. Didanai/Lolos SK, 6. Pelaksanaan & Monev, 7. Arsip Selesai*).

### Pemenuhan Tiga Jenis Berkas Penelitian:
Setiap baris data penelitian kini menyajikan kolom terpadu **"Tiga Jenis Berkas"** yang secara transparan menampilkan status ketersediaan dan pranala aksi berkas:
- **1. Proposal Penelitian**: Berkas proposal pengajuan awal (`file_proposal`) serta berkas revisi proposal (`file_revisi`) bila ada perbaikan dari reviewer.
- **2. Monev (Laporan Kemajuan)**: Berkas laporan kemajuan pelaksanaan riset (`file_laporan_kemajuan`) beserta indikator kelengkapan instrumen monev.
- **3. Laporan Kegiatan (Laporan Akhir)**: Berkas laporan tuntas akhir kegiatan (`file_laporan_akhir`) dan berkas pertanggungjawaban anggaran SPJ 100% (`file_spj`).

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Menu / Komponen | Kebutuhan Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Daftar Proposal dan Laporan Masuk** | Seluruh file terkait penelitian yang masuk, terdapat 3 jenis file (proposal, monev, laporan kegiatan) | Tab `masuk` menyajikan seluruh usulan penelitian dengan kolom rincian terpadu 3 jenis berkas (Proposal, Monev, Laporan Kegiatan) lengkap dengan status dan tombol unduh/pratinjau SVG. | **Sesuai** |
| **Belum Ditugaskan - Penugasan** | Daftar file penelitian yang sudah masuk tapi belum menerima reviewer | Tab `belum_ditugaskan` menyaring usulan baru tanpa reviewer. Mengklik judul usulan atau tombol *"Tugaskan Reviewer"* memunculkan modal pop-up interaktif untuk memilih reviewer aktif dan mengirim instruksi penugasan. | **Sesuai** |
| **Sedang Ditugaskan** | Daftar file penelitian dalam proses peninjauan oleh reviewer | Tab `sedang_ditugaskan` memantau usulan yang sedang dinilai reviewer, status review (menunggu, disetujui, selesai), serta nilai skor penilaian terstandarisasi. | **Sesuai** |
| **Arsip** | Seluruh file terkait penelitian yang telah selesai | Tab `arsip` memuat seluruh kegiatan penelitian yang telah tuntas pelaporan akhirnya dan diarsipkan ke dalam status *archive*, terintegrasi dengan sinkronisasi ke tabel kerjasama/luaran. | **Sesuai** |
| **Pipeline 7 Tahapan** | Pemantauan alur kegiatan dari submission s.d. archive | Bar visual interaktif 7 tahapan di atas tabel (*Submission, Verifikasi, Penilaian, Revisi, Didanai, Pelaksanaan, Arsip*) dengan penghitungan dinamis dan filter klik langsung. | **Sesuai** |
| **Filter Kelengkapan Berkas** | Kemampuan memfilter berdasarkan jenis file terunggah | Dropdown filter baru pada bar pencarian (*Semua Jenis Berkas, Hanya Berkas Proposal, Sudah Unggah Monev, Sudah Laporan Kegiatan*). | **Sesuai** |
| **Modal Dialog Penugasan** | Penugasan reviewer interaktif via pop-up | Modal Alpine.js menampilkan ringkasan usulan, kesiapan 3 berkas, pilihan reviewer aktif beserta prodi (D4 RSTJ, D4 TRO, D3 TO), dan kolom catatan admin. | **Sesuai** |
| **Standar UI & Kepatuhan Proyek** | Grid 4px, minimal font 12px, zero-emoji, tanpa kata "resmi" | Mengeliminasi seluruh kelas sembarang non-4px (`py-3.5`, `px-3.5`, `px-2.5`, `py-1.5`, `gap-1.5`, `w-3.5 h-3.5`) dan sub-12px (`text-[10px]`, `text-[11px]`) menjadi `text-xs`, `py-4`, `px-3`, `w-4 h-4`, `gap-2`. | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`{"tool":"pint","result":"passed"}`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tanpa galat (76.55 kB CSS, 316.83 kB JS).
- **Rangkaian Pengujian Fitur (`php artisan test`)**:
  - `AdminWorkflowTest`: 12 pengujian lulus 100%, memverifikasi fungsi 4 menu tab utama, filter 3 jenis berkas, pipeline 7 tahapan, penugasan reviewer via modal/catatan admin, pembaruan status, dan pengarsipan.
  - `AdminCmsTest`: 7 pengujian lulus 100%.
  - **Seluruh Rangkaian Tes Aplikasi**: 226 tes lulus 100% dengan total 1.144+ asersi valid.

