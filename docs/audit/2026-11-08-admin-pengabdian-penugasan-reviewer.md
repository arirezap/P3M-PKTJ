# Laporan Audit & Penyelarasan Modul Belum Ditugaskan & Penugasan Reviewer Pengabdian kepada Masyarakat (PkM)

Tanggal: 10 November 2026  
Status: **Selesai & Terverifikasi (100% Lulus)**  
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` / `Kebutuhan Website P3M rev.pdf` (Halaman 3–4: No. 2 SI Admin - Pengabdian kepada Masyarakat: Belum Ditugaskan & Penugasan) & `audit.md` (Baris 350–351)

---

## 1. Ringkasan Eksekutif

Audit dan implementasi fungsi **Role Admin Halaman Pengabdian kepada Masyarakat (PkM)** pada **Menu 2: Belum Ditugaskan** dengan **Sub Menu: Penugasan** telah selesai dilaksanakan secara komprehensif sesuai spesifikasi dokumen acuan.

Fitur ini menjawab mandat:
1. **Daftar File PKM Sudah Masuk dalam Jangka Waktu Lama tapi Belum Menerima Reviewer**:
   - Sistem menyaring usulan PKM baru yang belum ditugaskan (`status` in `['diajukan', 'verifikasi_administrasi']` dan belum memiliki reviewer).
   - Diurutkan dengan memprioritaskan berkas yang paling lama menunggu di antrean (`reorder()->oldest('created_at')`).
   - Setiap baris usulan dilengkapi penanda durasi waktu tunggu dinamis (contoh: *Menunggu 4 hari di antrean*) dengan lencana perhatian bagi usulan yang telah menunggu 3 hari atau lebih ($\ge 3$ hari).
   - Banner panduan khusus menyajikan arahan operasional admin untuk antrean usulan belum ditugaskan.
2. **Alur Interaksi 2 Langkah Terstruktur**:
   - **Langkah 1**: Administrator mengklik **Judul Usulan** pada tabel untuk membuka panel modal pratinjau yang memuat identitas pengusul, program studi (D4 RSTJ, D4 TRO, D3 TO), skema, sumber dana, total biaya, tanggal pengajuan, durasi tunggu antrean, serta kelengkapan status dan tautan unduh **Tiga Jenis Berkas (Proposal Pengabdian, Berkas Monev Lapangan, dan Laporan Kegiatan & SPJ 100%)**.
   - **Langkah 2**: Pada panel pratinjau tersebut, administrator menekan tombol **"Lakukan Penugasan Reviewer"** yang secara mulus beralih ke formulir penugasan reviewer.
3. **Penunjukan Berkas & Batas Waktu ke Reviewer**:
   - Formulir penugasan menyajikan **Lembar Penunjukan 3 Berkas** (*Proposal Pengabdian untuk penilaian kelayakan & kemitraan, Berkas Monev Lapangan untuk pemantauan progres, dan Laporan Kegiatan untuk evaluasi capaian akhir & SPJ 100%*).
   - Menyediakan pilihan reviewer aktif dari lingkungan PKTJ (D4 RSTJ, D4 TRO, D3 TO), kolom tanggal batas waktu penilaian (*Review Deadline*, default 14 hari kalender), serta catatan instruksi admin.
   - Saat dikonfirmasi, reviewer menerima penugasan, status usulan berpindah ke *Sedang Ditugaskan*, dan batas waktu tersimpan ke basis data.

---

## 2. Rincian Pemenuhan Mandat Kebutuhan

| Komponen / Alur | Spesifikasi Dokumen Acuan | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Menu Belum Ditugaskan** | Menampilkan berkas PKM yang belum menerima reviewer | Tab `belum_ditugaskan` dengan sub-label `(Penugasan)` dan penghitung badge jumlah antrean. Dilengkapi banner panduan operasional admin. | **Sesuai** |
| **Kriteria Jangka Waktu Lama** | Usulan masuk dalam jangka waktu lama belum ada reviewer | Antrean diurutkan dari usulan tertua (`oldest('created_at')`) disertai badge durasi tunggu (*Menunggu X hari di antrean*) dengan aksen perhatian untuk antrean $\ge 3$ hari. | **Sesuai** |
| **Langkah 1: Klik Judul** | Klik judul yang akan dilakukan penugasan | Mengklik judul memicu modal pratinjau (`detailModalOpen`) menampilkan ringkasan data, durasi antrean, dan kesiapan 3 jenis berkas (Proposal, Monev, Laporan). | **Sesuai** |
| **Langkah 2: Klik Penugasan** | Lalu klik penugasan | Tombol jelas *"Lakukan Penugasan Reviewer"* pada modal detail membuka lembar penugasan reviewer (`assignModalOpen`). | **Sesuai** |
| **Pilihan Reviewer** | Muncul opsi pilihan reviewer | Dropdown daftar reviewer aktif di lingkungan PKTJ lengkap dengan keterangan program studi (D4 RSTJ, D4 TRO, D3 TO). | **Sesuai** |
| **Menujukan 3 Berkas** | Langsung menujukan proposal, monev, dan laporan ke reviewer | Kartu penunjukan 3 jenis berkas yang mengonfirmasi bahwa reviewer ditugaskan meninjau Proposal, Monev, dan Laporan Kegiatan, dilengkapi batas waktu (*deadline*). | **Sesuai** |
| **Standar UI & Kepatuhan Proyek** | Grid 4px, font minimal 12px (`text-xs`), zero-emoji, tanpa kata "resmi" | Dimensi padding/margin kelipatan 4px (`p-4`, `p-6`, `gap-2`, `gap-3`), ukuran font minimal `text-xs` (12px), ikon SVG fungsional tanpa emoji, dan tanpa kata "resmi". | **Sesuai** |

---

## 3. Hasil Pengujian & Verifikasi

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`{"tool":"pint","result":"passed"}`).
- **Vite Build**: Kompilasi aset CSS dan JavaScript berhasil tanpa galat (77.09 kB CSS, 316.83 kB JS).
- **Rangkaian Pengujian Fitur (`php artisan test`)**:
  - `AdminWorkflowTest`: 18 pengujian fitur lulus 100% (termasuk verifikasi alur 2 langkah klik judul -> penugasan, penunjukan 3 berkas, batas waktu review, durasi tunggu antrean, dan filter tab untuk pengabdian).
  - **Seluruh Rangkaian Tes Aplikasi**: 232 pengujian lulus 100% dengan total 1.236 asersi valid.

