# Laporan Audit & Penyelarasan Modul Belum Ditugaskan & Penugasan Reviewer Penelitian

Tanggal: 8 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 3: No. 2 SI Admin - Belum Ditugaskan & Penugasan) & `audit.md` (Baris 350–351)

---

## 1. Ringkasan Eksekutif

Audit dan penyelarasan fungsi **Role Admin Halaman Penelitian** pada **Menu 2: Belum Ditugaskan** dengan **Sub Menu: Penugasan** telah selesai diimplementasikan secara komprehensif sesuai spesifikasi dokumen acuan.

Fitur ini menjawab mandat:
1. **Daftar File Penelitian Sudah Masuk dalam Jangka Waktu Lama tapi Belum Menerima Reviewer**:
   - Sistem menyaring usulan penelitian baru yang belum ditugaskan (`status` in `['diajukan', 'verifikasi_administrasi']` dan belum memiliki penilai).
   - Diurutkan dengan memprioritaskan berkas yang paling lama menunggu di antrean (`oldest('created_at')`).
   - Setiap baris usulan dilengkapi penanda durasi waktu tunggu dinamis (contoh: *Menunggu 4 hari di antrean*) dengan lencana perhatian bagi usulan yang telah menunggu 3 hari atau lebih.
2. **Alur Interaksi 2 Langkah Terstruktur**:
   - **Langkah 1**: Administrator mengklik **Judul Usulan** pada tabel untuk membuka panel modal pratinjau yang memuat identitas pengusul, program studi (D4 RSTJ, D4 TRO, D3 TO), anggaran, tanggal pengajuan, durasi tunggu antrean, serta kelengkapan status dan tautan unduh **Tiga Jenis Berkas (Proposal Penelitian, Monev, dan Laporan Kegiatan)**.
   - **Langkah 2**: Pada panel pratinjau tersebut, administrator menekan tombol **"Lakukan Penugasan Reviewer"** yang secara mulus beralih ke formulir penugasan reviewer.
3. **Penunjukan Berkas & Batas Waktu ke Reviewer**:
   - Formulir penugasan menyajikan **Lembar Penunjukan 3 Berkas** (*Proposal Penelitian untuk penilaian rubrik awal, Berkas Monev untuk pemantauan progres, dan Laporan Kegiatan untuk evaluasi capaian akhir*).
   - Menyediakan pilihan reviewer aktif dari 3 program studi PKTJ, kolom tanggal batas waktu penilaian (*Review Deadline*, default 14 hari kalender), serta catatan instruksi admin.
   - Saat dikonfirmasi, reviewer menerima penugasan, status usulan berpindah ke *Sedang Ditugaskan*, dan batas waktu tersimpan ke basis data.

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Komponen / Alur | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Menu Belum Ditugaskan** | Menampilkan berkas penelitian yang belum menerima reviewer | Tab `belum_ditugaskan` dengan sub-label `Penugasan` dan penghitung badge jumlah antrean. Dilengkapi banner panduan operasional admin. | **Sesuai** |
| **Kriteria Jangka Waktu Lama** | Usulan masuk dalam jangka waktu lama belum ada reviewer | Antrean diurutkan dari usulan tertua (`oldest('created_at')`) disertai badge durasi tunggu (*Menunggu X hari*) dengan aksen perhatian untuk antrean $\ge 3$ hari. | **Sesuai** |
| **Langkah 1: Klik Judul** | Klik judul yang akan dilakukan penugasan | Mengklik judul memicu modal pratinjau (`detailModalOpen`) menampilkan ringkasan data, durasi antrean, dan kesiapan 3 jenis berkas (Proposal, Monev, Laporan). | **Sesuai** |
| **Langkah 2: Klik Penugasan** | Lalu klik penugasan | Tombol jelas *"Lakukan Penugasan Reviewer"* pada modal detail membuka lembar penugasan reviewer (`assignModalOpen`). | **Sesuai** |
| **Pilihan Reviewer** | Muncul opsi pilihan reviewer | Dropdown daftar reviewer aktif di lingkungan PKTJ lengkap dengan keterangan program studi (D4 RSTJ, D4 TRO, D3 TO). | **Sesuai** |
| **Menujukan 3 Berkas** | Langsung menujukan proposal, monev, dan laporan ke reviewer | Kartu penunjukan 3 jenis berkas yang mengonfirmasi bahwa reviewer ditugaskan meninjau Proposal, Monev, dan Laporan Kegiatan, dilengkapi batas waktu (*deadline*). | **Sesuai** |
| **Standar UI & Kepatuhan Proyek** | Grid 4px, font minimal 12px (`text-xs`), zero-emoji, tanpa kata "resmi" | Mengeliminasi seluruh kelas non-4px (`gap-1.5`, `px-2.5`) menjadi `gap-2`, `px-3`, ukuran font minimal `text-xs` (12px), ikon SVG fungsional tanpa emoji, dan tanpa kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`{"tool":"pint","result":"passed"}`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tanpa galat (76.63 kB CSS, 316.83 kB JS).
- **Rangkaian Pengujian Fitur (`php artisan test`)**:
  - `AdminWorkflowTest`: 13 pengujian fitur lulus 100% (termasuk verifikasi alur 2 langkah klik judul -> penugasan, penunjukan 3 berkas, batas waktu review, durasi tunggu antrean, dan filter tab).
  - `AdminCmsTest`: 7 pengujian fitur lulus 100%.
  - **Seluruh Rangkaian Tes Aplikasi**: 227 pengujian lulus 100% dengan total 1.160+ asersi valid.

