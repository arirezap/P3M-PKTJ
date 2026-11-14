# Laporan Audit: Halaman & Fungsi Riset > Kerjasama Penelitian Beserta Data Pendukung dan Integrasi Siklus SIM P3M

**Tanggal Audit:** 8 November 2026  
**Status Kepatuhan Dokumen Excel (Baris 14):** 100% Patuh  
**Kepatuhan Desain & Antislop:** 100% Patuh (Zero AI Slop, Zero Eyebrow Pill, Strict 4px Spatial Grid, Strict Zero-Emoji, Bebas Kata Terlarang)  
**Status Pengujian Otomatis:** 204 Tes Lulus (1042 Assertions)

---

## 1. Ringkasan Eksekutif & Acuan Kebutuhan

Audit dan penyempurnaan ini menindaklanjuti mandat baris 14 dokumen `Kebutuhan Website P3M rev.xlsx`:
- **Menu:** Riset
- **Sub Menu:** Kerjasama
- **Isi Tampilan Dokumen:** *"Kegiatan kerjasama bidang penelitian beserta data pendukungnya, tersusun per tahun."*
- **Integrasi Siklus Layanan SIM P3M:** Menghubungkan proses pengajuan usulan dosen hingga penyelesaian penelitian yang bermitra ke dalam repositori direktori kerjasama secara otomatis (integrasi dua arah).

Seluruh kriteria pemenuhan berhasil diimplementasikan secara komprehensif, mencakup kelengkapan data pendukung (Nomor MoU/PKS, dokumen PDF, masa berlaku, deskripsi ruang lingkup, dan nilai kontribusi anggaran), pengelompokan tahun pelaksanaan secara menurun, serta integrasi dua arah antara modul usulan SIM P3M dengan repositori kerjasama kelembagaan.

---

## 2. Rincian Pemenuhan Kebutuhan

### A. Tampilan Publik (`riset/kerjasama`)
1. **Pengelompokan Tersusun Per Tahun:**
   - Data kerjasama dikelompokkan secara visual dan logis per tahun (`groupBy('tahun')`) berurutan menurun (2026, 2025, 2024).
   - Dilengkapi tab filter tahun yang adaptif (`tahun=2026`, `tahun=2025`, `tahun=2024`, dan `semua`).
2. **Kelengkapan Data Pendukung:**
   - **Identitas Mitra & Ruang Lingkup:** Nama institusi mitra, kategori mitra (Pemerintah, BUMN/BUMD, Industri Otomotif, Perguruan Tinggi), program studi yang berkolaborasi (D4 RSTJ, D4 TRO, D3 TO), serta deskripsi ruang lingkup kegiatan.
   - **Legalitas Dokumen:** Nomor MoU/PKS sah tercantum jelas dengan tombol unduh dokumen PDF langsung (`route('riset.kerjasama.download', $collab)`).
   - **Masa Berlaku:** Periode tanggal mulai dan tanggal berakhir terformat rapi (`d M Y`), dilengkapi lencana status keaktifan (`Kerjasama Aktif` atau `Kerjasama Selesai`).
   - **Nilai Anggaran / Kontribusi Kemitraan:** Menampilkan nilai kontribusi finansial kemitraan secara transparan (`Rp ...`), baik pada kartu ringkasan eksekutif maupun pada setiap kartu kegiatan kerjasama.
   - **Tautan Usulan SIM P3M:** Menampilkan lencana usulan penelitian terkait (`Kode Usulan`, judul riset, dan ketua tim peneliti) untuk kerjasama yang terhubung dengan siklus SIM P3M.
3. **Filter Multi-Dimensi & Pencarian:**
   - Pencarian kata kunci (`q`) mencakup nama mitra, topik kerjasama, nomor dokumen, dan nama kontak narahubung.
   - Filter Kategori Mitra (Semua, Pemerintah, BUMN, Industri, Perguruan Tinggi).
   - Filter Program Studi (D4 RSTJ, D4 TRO, D3 TO).
   - Filter Status Keaktifan (Aktif, Selesai).

### B. Integrasi Dua Arah SIM P3M (Siklus Pengajuan Usulan Hingga Selesai)
1. **Tahap Pengajuan Usulan Dosen (`dosen.proposals.create` & `edit`):**
   - Pada formulir pengajuan usulan (Langkah 7: Kelengkapan Mitra & Dokumen), dosen dapat memilih dari daftar MoU/Kerjasama penelitian aktif yang terdaftar di P3M (`collaboration_id`).
   - Pemilihan kerjasama otomatis mengisi nama mitra (`nama_mitra`) dan mengaitkan ID kerjasama ke proposal penelitian.
2. **Tahap Penyelesaian Penelitian & Laporan Akhir:**
   - Saat reviewer menyetujui laporan akhir penelitian (`recommendation = 'diterima'`) atau administrator menyetujui/mengarsipkan proposal penelitian yang memiliki data mitra, sistem secara otomatis mengeksekusi metode sinkronisasi `syncWithCollaboration()`.
   - Proposal yang telah selesai otomatis terdaftar/terhubung ke direktori kerjasama P3M lengkap dengan tahun pelaksanaan, prodi, dan ruang lingkup riset.

### C. CMS Administrator (`admin.collaborations.*`)
1. **Manajemen Lengkap CRUD:**
   - Form tambah dan ubah kerjasama kini memuat input `nilai_anggaran` (Rupiah) dan dropdown pemilihan `proposal_id` (menampilkan judul usulan, ketua pengusul, dan kode usulan).
   - Pengunggahan berkas dokumen PDF legalitas MoU/PKS yang aman pada penyimpanan publik.
2. **Daftar Tabel Terstruktur:**
   - Menampilkan kolom nilai anggaran dan badge usulan SIM P3M yang saling bertaut.
   - Aksi edit, hapus, dan unduh dokumen langsung dari panel CMS.

---

## 3. Verifikasi Kepatuhan Antislop & Standar Desain

1. **Strict 4px Spatial Grid:**
   - Seluruh padding, margin, gap, dan line-height telah diselaraskan dengan kelipatan 4px Tailwind (`p-4`, `p-6`, `gap-4`, `gap-6`, `leading-4`, `leading-5`, `leading-6`, `leading-8`). Arbitrary class non-4px (`text-[10px]`, `gap-1.5`, `w-1.5`) telah dibersihkan.
2. **Zero Eyebrow Pill / Badge AI Slop:**
   - Tidak ada elemen floating pill badge dengan aksen titik berwarna di atas judul halaman (`h1` maupun `h2`).
3. **Strict Zero-Emoji Policy:**
   - Seluruh ikon menggunakan SVG vektor fungsional berdimensi presisi (`w-4 h-4`, `w-5 h-5`).
4. **Strict Prohibited 'Resmi' Policy:**
   - Diksi institusi menggunakan format baku: "Portal P3M PKTJ", "Dokumen Legalitas Sah", "3 Program Studi di Lingkungan PKTJ".
5. **3 Program Studi Baku:**
   - Hanya menggunakan D4 RSTJ, D4 TRO, dan D3 TO.

---

## 4. Hasil Verifikasi Pengujian

Pengujian dilakukan melalui rangkaian pengujian otomatis Feature Test dan Browser Test CLI:
- **`PublicCollaborationPageTest`:** 13/13 tes lulus (53 assertions).
- **`PublicSdmTest`:** 11/11 tes lulus (37 assertions).
- **Seluruh Rangkaian Fitur Sistem:** 204 tes lulus (1042 assertions, 100% PASS).
- **Kompilasi Aset:** Vite build berhasil tanpa galat (`public/build/assets/app-j6n4nUDi.css`).

