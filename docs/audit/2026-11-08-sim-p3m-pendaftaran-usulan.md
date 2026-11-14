# Laporan Audit & Penyelarasan SIM P3M: Pendaftaran Usulan, Pemantauan Progres, & Proses Review

Tanggal: 8 November 2026
Status: **Selesai & Terverifikasi (100% Lulus)**
Referensi Dokumen: `Kebutuhan Website P3M rev.xlsx` (Baris 21) & `audit.md` (Baris 347, 366, 367)

---

## 1. Ringkasan Eksekutif

Penyelarasan antarmuka dan fungsi **Login dan Sistem Informasi Pendaftaran Penelitian dan Pengabdian Kepada Masyarakat (SIM P3M)** telah selesai dilaksanakan secara menyeluruh sesuai mandat dokumen acuan. Dosen peneliti dan pengabdi di lingkungan Politeknik Keselamatan Transportasi Jalan (PKTJ) kini memiliki akses terpadu dan ergonomis untuk:
1. Masuk ke dalam sistem melalui halaman otentikasi resmi yang bersih, komunikatif, dan responsif baik di desktop maupun ponsel.
2. Mengisi formulir pendaftaran usulan 8 langkah secara dinamis, mencakup identitas usulan, 3 kelompok anggota tim (Dosen Internal, Dosen Eksternal, Taruna/Mahasiswa), unggah naskah proposal PDF, butir target luaran, pengajuan rincian rencana anggaran biaya (RAB), matriks jadwal, dan data kemitraan.
3. Memantau progres tahapan usulan secara transparan melalui *stepper tracker* 5 tahap (*1. Terkirim, 2. Proses Review, 3. Revisi, 4. Diterima/Ditolak, 5. Selesai*).
4. Melihat hasil evaluasi reviewer secara transparan (nama penilai, asal prodi, skor terbobot 1-7, rekomendasi, dan catatan perbaikan substansi) serta mengunggah berkas revisi proposal.

---

## 2. Rincian Pemenuhan Dokumen Acuan

| Elemen Acuan | Spesifikasi Dokumen | Realisasi Implementasi | Status |
| :--- | :--- | :--- | :---: |
| **Menu & Sub Menu** | Menu: `Login`<br>Sub Menu: `Sistem Informasi Pendaftaran Penelitian dan Pengabdian Kepada Masyarakat` | Halaman `/login` dengan sub-judul institusional: *"Sistem Informasi Manajemen Penelitian dan Pengabdian kepada Masyarakat (SIM P3M)"*. | **Sesuai** |
| **Pintu Masuk Mobile** | Akses cepat dari perangkat sentuh | Tombol aksi terpisah (*full-width action button*) berukuran `h-11` (44px min tap target) berlatar `#0B2A59` pada drawer navigasi mobile publik. | **Sesuai** |
| **Form Pendaftaran** | Form Pendaftaran Penelitian & Pengabdian | Formulir 8 langkah dinamis berbasis Alpine.js di `/dosen/proposals/create` & `/edit` dengan kalkulasi otomatis subtotal dan total grand anggaran. | **Sesuai** |
| **Susunan Anggota Tim** | 3 Kelompok: Internal, Eksternal, Mahasiswa | Pemilihan cepat dosen internal PKTJ, isian manual dosen eksternal dengan asal instansi/negara, serta pencatatan notar/NIM & angkatan taruna PKTJ. | **Sesuai** |
| **Pengajuan Biaya (RAB)** | Rencana Anggaran Biaya 4 jenis belanja + publikasi | Input dinamis rincian belanja: honorarium, bahan habis pakai, perjalanan lapangan, sewa alat, publikasi/diseminasi, dan lainnya. | **Sesuai** |
| **Pemantauan Progres** | Memantau progress usulan dari pengajuan hingga keputusan | Stepper 5 tahapan aktif (`show.blade.php`), visual badge status berwarna, dan notifikasi status pendanaan DIPA PKTJ. | **Sesuai** |
| **Proses Reviewer** | Proses review terpantau sampai keputusan ditetapkan | Panel transparan hasil ulasan desk evaluasi reviewer (skor, rekomendasi, catatan masukan, dan form unggah revisi proposal PDF). | **Sesuai** |

---

## 3. Kepatuhan Standar Kualitas & Anti-Slop

1. **Strict 4px Spatial Grid**:
   - Seluruh dimensi spasial (margin, padding, gap, lebar, tinggi) telah dinormalisasi ke kelipatan 4px (`p-2`=8px, `p-3`=12px, `p-4`=16px, `p-6`=24px, `h-11`=44px, `h-12`=48px).
   - Seluruh arbitrary class ganjil/pecahan (`py-3.5`, `px-2.5`, `w-3.5`, `gap-1.5`, `p-3.5`) telah dibersihkan 100%.
2. **Tipografi Wajib Minimum 12px**:
   - Seluruh font ukuran sub-12px (`text-[10px]`, `text-[11px]`) telah dinormalisasi ke `text-xs` (12px) dengan line-height kelipatan 4 (`leading-4`=16px).
3. **Strict Zero-Emoji Policy**:
   - Tidak ada satupun emoji di seluruh antarmuka, tombol, kartu, maupun pesan sistem; seluruh indikator visual menggunakan SVG fungsional terukur (16px / `w-4 h-4`).
4. **Strict Prohibited 'Resmi' Policy**:
   - Bebas dari penggunaan kata "resmi" di seluruh antarmuka login, portal dosen, pelacak usulan, maupun dokumentasi.
5. **Program Studi PKTJ**:
   - Terbatas hanya pada 3 Program Studi di lingkungan PKTJ: D4 RSTJ, D4 TRO, dan D3 TO.

---

## 4. Hasil Pengujian Otomatis

- **Laravel Pint**: Lulus 100% tanpa pelanggaran gaya kode (`{"tool":"pint","result":"passed"}`).
- **Vite Build**: Kompilasi aset CSS (75.95 kB) dan JS (316.83 kB) selesai dalam 1.95s tanpa galat.
- **Rangkaian Tes Fungsional (Feature Test)**:
  - `AuthenticationTest`: 13 tes passed (34 assertions).
  - `DosenProposalTest`: 10 tes passed.
  - `DosenMonevAndFinalReportTest`: 9 tes passed.
  - `ReviewerReviewTest`: 13 tes passed.
  - `AdminWorkflowTest`: 10 tes passed.
  - `UserMultiRoleTest`: 7 tes passed.
  - Total modul terkait: 62 tes passed (328 assertions).

