# Laporan Audit & Penyelarasan Modul Sedang Ditugaskan & Pemantauan Tahapan Berkas Pengabdian kepada Masyarakat (PkM)

Tanggal: 10 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 3: No. 3 SI Admin Pengabdian Kepada Masyarakat - Sedang Ditugaskan) & `audit.md` (Baris 380–381)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Admin Halaman Pengabdian Kepada Masyarakat (PkM)** pada **Menu 3: Sedang Ditugaskan** telah selesai diimplementasikan secara komprehensif sesuai spesifikasi dokumen acuan dan hasil wawancara terstruktur (*Grilling Interview*).

Fitur ini menjawab mandat:
1. **Daftar File PKM yang Sedang dalam Proses Peninjauan oleh Reviewer**:
   - Sistem menyaring usulan pengabdian masyarakat yang sedang berada di tangan reviewer pada seluruh tahapan siklus:
     - Usulan dalam penilaian proposal awal (`status` = `sedang_direview`, atau dalam `verifikasi_administrasi` / `revisi` yang telah memiliki penugasan reviewer).
     - Usulan dalam pelaksanaan kegiatan yang sedang dievaluasi Monev lapangan (`status` = `pelaksanaan` dengan `status_monev` in `['diajukan', 'dalam_penilaian', 'revisi']`).
     - Usulan yang berkas laporan akhirnya sedang ditinjau reviewer (`status_laporan` in `['diajukan', 'dalam_review', 'revisi']`).
   - Menyediakan sinkronisasi jumlah data (*tab count badge*) pada navigasi meja kerja admin `admin/pengabdian-masyarakat?tab=sedang_ditugaskan`.
2. **Admin Dapat Memantau Tahapan Setiap File yang Diupload**:
   - **Mini-Stepper pada Baris Tabel**: Setiap baris usulan menyajikan status tahapan 3 berkas secara langsung (*1. Proposal: Selesai Dinilai / Sedang Dinilai; 2. Monev: Selesai Monev / Dalam Penilaian / Belum Diunggah; 3. Laporan Kegiatan: Disetujui / Sedang Direview / Belum Diunggah*).
   - **Panel Dialog Interaktif Pemantauan Berkas (`trackingModalOpen`)**: Administrator dapat mengklik tombol *"Pantau Tahapan Berkas"* untuk membuka modal komprehensif yang merinci:
     - Identitas ketua pengusul, program studi (D4 RSTJ, D4 TRO, D3 TO), skema kemitraan, tahun anggaran, dan total biaya.
     - Identitas penilai, batas waktu (*deadline*), sisa hari batas waktu pengerjaan (*deadline countdown*), dan status respon komitmen reviewer (*Telah Setuju Menilai* / *Menunggu Konfirmasi Reviewer*).
     - Rincian tahapan **Berkas 1 (Proposal Pengabdian)**: status review, skor kelayakan kemitraan, rekomendasi, tautan unduh proposal awal dan berkas revisi, serta catatan masukan penilai.
     - Rincian tahapan **Berkas 2 (Monev / Laporan Kemajuan Lapangan)**: status monev, skor capaian antara, tautan unduh laporan kemajuan dan berkas bukti luaran lapangan, serta catatan penilai monev.
     - Rincian tahapan **Berkas 3 (Laporan Kegiatan / Akhir & SPJ 100%)**: status laporan akhir, skor pertanggungjawaban luaran tuntas, tautan unduh berkas laporan akhir, berkas SPJ keuangan 100%, berkas perbaikan akhir, serta catatan reviewer.
3. **Kalkulasi Batas Waktu & Komitmen Reviewer**:
   - Perhitungan selisih hari batas waktu otomatis (*Sisa X hari* jika belum lewat, *Batas Hari ini* jika jatuh tempo hari ini, atau *Terlambat X hari* jika telah melampaui deadline) dengan skema warna hijau/kuning/merah.
   - Status komitmen reviewer ditampilkan transparan untuk memastikan admin mengetahui apakah reviewer telah menyatakan kesediaan menilai usulan.

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Komponen / Alur | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Menu Sedang Ditugaskan** | Menampilkan berkas PKM yang sedang dalam proses peninjauan reviewer | Tab `sedang_ditugaskan` dengan sub-label `(Pemantauan Berkas)` dan filter query controller siklus penuh peninjauan. | **Sesuai** |
| **Cakupan Peninjauan** | Seluruh proses review oleh reviewer | Menjangkau usulan pada penilaian proposal awal, monev pelaksanaan kemitraan lapangan, hingga peninjauan laporan kegiatan akhir & SPJ. | **Sesuai** |
| **Pemantauan Tahapan Setiap Berkas** | Admin dapat memantau tahapan setiap file yang diupload | Mini-stepper pada sel tabel dan panel dialog modal interaktif (`trackingModalOpen`) memecah progres 3 berkas kegiatan: Proposal, Monev, Laporan Kegiatan. | **Sesuai** |
| **Riwayat Skor & Evaluasi** | Memantau hasil nilai dan catatan penilai | Kartu modal menampilkan skor numerik rubrik, rekomendasi kelulusan, dan catatan evaluasi tertulis dari reviewer. | **Sesuai** |
| **Unduh Berkas Setiap Tahap** | Memantau berkas yang diunggah dosen | Tautan unduh langsung untuk proposal awal, revisi proposal, laporan kemajuan monev, bukti luaran lapangan, laporan akhir, berkas SPJ keuangan, dan berkas revisi laporan. | **Sesuai** |
| **Batas Waktu & Countdown** | Batas waktu review terpantau jelas | Indikator *countdown pill* (*Sisa X hari* / *Terlambat X hari*) dan badge konfirmasi kesediaan reviewer (*Telah Setuju Menilai* / *Menunggu Konfirmasi Reviewer*). | **Sesuai** |
| **Standar UI & Kepatuhan Proyek** | Grid 4px, font minimal 12px (`text-xs`), zero-emoji, tanpa kata terlarang | Seluruh margin/padding kelipatan 4px, ukuran font minimal `text-xs` (12px), line-height kelipatan 4px, ikon SVG fungsional tanpa emoji, dan tanpa kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`{"tool":"pint","result":"passed"}`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tanpa galat (`public/build/assets/app-Bzn3mh3V.css` 77.13 kB, `public/build/assets/app-Bm2kConZ.js` 316.83 kB).
- **Rangkaian Pengujian Fitur (`php artisan test`)**:
  - `AdminWorkflowTest`: 19 pengujian fitur lulus 100% (termasuk verifikasi `test_admin_can_view_pengabdian_sedang_ditugaskan_tab_with_file_stage_monitoring` yang menguji banner pemantauan berkas, tombol aksi pantau berkas, countdown deadline, status komitmen reviewer, dan rendering modal dialog 3 tahapan berkas).
  - **Seluruh Rangkaian Tes Aplikasi**: 233 pengujian lulus 100% dengan total 1.248 asersi valid tanpa ada kegagalan regresi.

