# Analisis Ketidaksinkronan & Rancangan Kebutuhan Aplikasi Website dan SIM P3M PKTJ

**Sumber Tunggal yang Dianalisis:** `Kebutuhan Website P3M rev.pdf` (20 Halaman: `Web P3M` Hal. 1–2, `SI Admin` Hal. 3–4, `SI Peneliti` Hal. 5–14, `SI Reviewer` Hal. 15–20)

**Tujuan Dokumen:**
Mengaudit seluruh ketidaksinkronan, duplikasi, dan kesalahan salin-tempel di dalam `Kebutuhan Website P3M rev.pdf`, lalu merumuskan penyederhanaan struktur serta perbaikan UI/UX agar aplikasi konsisten, ringkas, dan mudah digunakan oleh civitas akademika PKTJ.

---

## 1. Gambaran Besar Masalah dalam Dokumen

Secara fungsional, `Kebutuhan Website P3M rev.pdf` sudah menggambarkan 4 bagian besar (Portal Publik, Admin, Peneliti, dan Penilai/Reviewer). Namun, saat seluruh halaman 1–20 dibaca sebagai satu kesatuan sistem, terdapat **4 sumber masalah utama**:

1. **Kontradiksi Alur Antarperan**: Apa yang diinput Peneliti tidak selalu cocok dengan apa yang diperiksa Penilai atau ditugaskan Admin (contoh paling fatal: Monev Pengabdian di sisi Peneliti berupa unggah berkas, tetapi di sisi Penilai berupa pemeriksaan jawaban pertanyaan tanpa rubrik bobot).
2. **Data Terputus antara Portal Publik dan SIM**: Portal Publik mensyaratkan grafik dan filter berdasarkan *Sumber Dana*, *Tahun*, dan *Program Studi*, serta SIM Peneliti mensyaratkan aturan otomatis berbasis *Skema*, tetapi formulir `Identitas Usulan` tidak menyediakan kolom *Skema*, *Sumber Dana*, maupun *Tahun Anggaran*.
3. **Duplikasi Cabang Penelitian & Pengabdian yang Penuh Salah Salin-Tempel**: Struktur Penelitian dan Pengabdian diulang dua kali di Admin, Peneliti, dan Penilai, lalu menghasilkan banyak kesalahan teks, kolom yang tertinggal, opsi rekomendasi yang bentrok, hingga nomor tahapan yang melompat.
4. **Navigasi Berbelit & Kelelahan Klik (*Click Fatigue*)**: Satu usulan dipecah menjadi 6 menu dan 22 sub-menu di sisi Peneliti, 4 sub-menu per berkas di sisi Penilai, 3 halaman masuk terpisah untuk pengguna multi-peran, pengisian ulang data identitas hingga 3 kali, dan halaman konfirmasi radio *Setuju/Tidak Setuju* di setiap ujung proses.

---

## 2. Audit Lengkap Ketidaksinkronan (Halaman 1–20 PDF)

### 2.1 Bagian Portal Publik (`Web P3M` — Hal. 1–2)

| No | Halaman | Temuan Ketidaksinkronan | Dampak | Perbaikan |
|:---:|:---:|---|---|---|
| **1** | Hal. 1–2 | Penomoran menu utama ganda: nomor **4** dipakai dua kali (`4. Pengabdian` dan `4. Layanan`), sehingga total menu atas menjadi 7 butir. Selain itu, 13 dari 18 baris tidak memiliki isi di kolom `Pemenuhan`. | Bilah navigasi atas terlalu sesak dan kriteria tampilan (pratinjau dokumen, filter tabel kerjasama) menjadi tidak jelas. | Ringkas bilah navigasi menjadi 5–6 menu rapi + 1 tombol aksi `Masuk SIM P3M`, dengan standar tampilan yang tegas di tiap halaman. |
| **2** | Hal. 1–2 | Struktur `Riset` dan `Pengabdian` tidak simetris: pada `Riset`, sub-menu bernama `Kegiatan Penelitian` dan `Luaran Penelitian` (dirinci: *Publikasi, HKI, Produk/Jasa*); pada `Pengabdian`, sub-menu mengulang nama induk (`Pengabdian Kepada Masyarakat`) dan `Luaran` hanya ditulis umum *"Hasil analisis terhadap luaran Pengabdian kepada Masyarakat"*. | Tidak konsisten dengan SIM Peneliti yang menggunakan jenis luaran yang sama untuk Penelitian maupun Pengabdian (*Jurnal Nasional, Jurnal Internasional, HKI, Produk/Jasa*). | Samakan struktur sub-menu `Riset` dan `Pengabdian`: `Daftar Kegiatan & Statistik`, `Luaran (Publikasi, HKI, Produk/Jasa)`, dan `Kerjasama`, dengan tambahan ringkasan dampak masyarakat pada Luaran Pengabdian. |
| **3** | Hal. 2 | Baris `6. Login` menulis Sub Menu terlalu panjang (`Sistem Informasi Pendaftaran Penelitian dan Pengabdian Kepada Masyarakat`) dan Isi Tampilan hanya **`Form Pendaftaran Penelitian`**. | Tidak mencerminkan akses Pengabdian, pemantauan progres, peran Admin, maupun peran Penilai. | Jadikan tombol aksi tunggal **`Masuk SIM P3M`** di pojok kanan header yang mengarah ke 1 pintu otentikasi untuk semua peran. |
| **4** | Hal. 1–2 vs Hal. 5 | Portal Publik mewajibkan filter dan grafik menurut **Sumber Dana**, **Program Studi**, dan **Tahun**, tetapi `Identitas Usulan` Peneliti (Hal. 5) tidak memiliki kolom *Sumber Dana* dan *Tahun Anggaran*. | Statistik Portal Publik terputus dari data pengajuan SIM. | Wajib tambahkan `Skema / Sumber Dana` dan `Tahun Anggaran` sejak `Identitas Usulan`, serta ambil `Program Studi` otomatis dari profil Ketua Peneliti (`D4 RSTJ`, `D4 TRO`, `D3 TO`). |

### 2.2 Bagian Administrator (`SI Admin` — Hal. 3–4)

| No | Halaman | Temuan Ketidaksinkronan | Dampak | Perbaikan |
|:---:|:---:|---|---|---|
| **5** | Hal. 3, 5, 15 vs Hal. 4 | Terdapat **3 halaman Login terpisah** (Admin, Peneliti, Reviewer), padahal Hal. 4 (`User & Roles`) dan Hal. 7 menegaskan **satu pengguna dapat memiliki lebih dari satu peran (*multi-role*)**. | Dosen PKTJ yang merangkap Peneliti dan Penilai harus keluar-masuk akun di alamat berbeda. | Gunakan **1 halaman masuk terpadu** (`Email / NIDN / Nama Pengguna` + `Kata Sandi`) + **Pengalih Peran Instan** di bilah navigasi. |
| **6** | Hal. 3 | Penugasan `Belum Ditugaskan` menyebut *"Daftar file ... sudah masuk **dalam jangka waktu lama**"* dan saat ditugaskan *"langsung menujukan **proposal, monev, dan laporan** ke reviewer"*. | Tidak logis secara kronologis: Monev dan Laporan belum ada saat Proposal baru masuk. Berkas baru juga tidak boleh menunggu "lama" untuk bisa ditugaskan. | Seluruh berkas baru langsung masuk antrean `Belum Ditugaskan` (dilengkapi penanda usia antrean), dan penugasan dilakukan **bertahap sesuai fase berkas yang masuk** (Proposal -> Monev -> Laporan). |
| **7** | Hal. 3 | Pada `Home`, Sub Menu memuat `Pengaturan`, tetapi kolom Pemenuhan lupa menyebutkannya. Pada tabel `PKM` baris 1, kolom Pemenuhan salah salin-tempel tertulis **`proposal penelitian`**. | Menimbulkan ketidakkonsistenan label di modul Pengabdian. | Gabungkan ruang kerja Pengelolaan Usulan menjadi 1 tempat dengan pengalih bidang (`Semua / Penelitian / Pengabdian`) agar tidak ada duplikasi teks dan logika. |
| **8** | Hal. 3–4 | `SI Admin` sama sekali tidak mencantumkan pengelolaan konten **Portal Publik** (Berita, Video Profil, Renstra, Roadmap, Visi Misi, SDM, Panduan, SOP, Kerjasama) dan tidak menyediakan pengelolaan profil dosen (tambah akun, NIDN, Prodi, Jabatan Fungsional) pada `User & Roles`. | Pengelola P3M tidak bisa memperbarui isi website publik maupun melengkapi data dasar dosen yang dibutuhkan `Profil Peneliti` dan `Anggota Internal`. | Tambahkan modul **CMS Portal Publik** dan lengkapi `Pengguna & Peran` dengan tambah/ubah data profil dosen (NIDN, NIP, Jabatan Fungsional, Prodi, status aktif) selain tabel kotak centang multi-peran. |

### 2.3 Bagian Peneliti / Dosen (`SI Peneliti` — Hal. 5–14)

| No | Halaman | Temuan Ketidaksinkronan | Dampak | Perbaikan |
|:---:|:---:|---|---|---|
| **9** | Hal. 5, 7, 8, 10, 12 | Di `Home`, Peneliti disuruh memilih cabang `Penelitian` atau `Pengabdian`, tetapi di dalam formulir `Identitas Usulan`, `Identitas Monev`, dan `Identitas Laporan` disuruh memilih lagi dropdown `Jenis Kegiatan (Penelitian / Pengabdian)`. | Pilihan ganda yang mubazir dan rawan usulan masuk ke kategori yang keliru. | Hilangkan pemisahan cabang menu di beranda; cukup 1 menu `Usulan & Kegiatan Saya` dengan filter `Penelitian / Pengabdian`, dan pilih `Jenis Kegiatan` sekali saja saat membuat usulan. |
| **10** | Hal. 5–7 | Hal. 6 (`Luaran & Target`) dan Hal. 7 (`Kelengkapan Lain`) bergantung pada **Skema** (*"Luaran yang disyaratkan oleh skema muncul otomatis"*, *"Jika skema mewajibkan mitra..."*), tetapi **kolom `Skema` tidak ada di `Identitas Usulan`** (Hal. 5). | Aturan otomatis luaran wajib dan kewajiban mitra tidak bisa dijalankan oleh sistem. | Tambahkan pilihan `Skema Kegiatan` (yang terhubung dengan `Sumber Dana`, aturan luaran wajib, dan status kewajiban mitra) di langkah pertama pengajuan. |
| **11** | Hal. 5–6 | `Usulan Biaya` diketik manual di `Identitas Usulan`, terpisah dari tabel `Rencana Anggaran (RAB)`. Di tabel RAB tidak ada kolom **Volume & Satuan**, ada typo `Jenis Pemebelanjaan`, dan kolom Pemenuhan menyebut isian `penggunaan` yang tidak ada pada daftar kolom. Selain itu, `Dana Rekening` diminta di awal sebelum proposal lolos. | Total RAB rawan tidak cocok dengan `Usulan Biaya` dan perhitungan biaya satuan tidak transparan. | Hitung `Usulan Biaya` otomatis dari total RAB, lengkapi tabel RAB dengan `Volume` & `Satuan`, dan simpan data rekening di profil dosen (atau baru wajib saat proposal dinyatakan diterima). |
| **12** | Hal. 7, 8, 9, 10, 12, 13 | Data 8 kolom identitas diulang di **3 tahap** (`Proposal` -> `Monev` -> `Laporan Kegiatan`), begitu juga `Anggota`, `Luaran`, dan `Anggaran` yang muncul ulang pada `Laporan Kegiatan`. | Dosen harus mengetik data yang sama berulang kali dan rawan terjadi perbedaan data antar tahap. | Terapkan **pewarisan data otomatis (*pre-fill*)** dari Proposal ke Monev dan Laporan Kegiatan; dosen cukup memeriksa dan memperbarui bagian yang berubah saja. |
| **13** | Hal. 7 vs Hal. 16 | Di `Revisi Proposal` (Hal. 7), Peneliti hanya diminta mengunggah *"file tambah proposal"*, tanpa fasilitas mengunduh **berkas tabel catatan revisi** yang diunggah Penilai pada Hal. 16. | Peneliti tidak dapat melihat detail koreksi Penilai langsung dari layar revisi. | Tampilkan catatan kualitatif dan tombol **Unduh Berkas Catatan Revisi Penilai** tepat di atas form unggah revisi, lengkap dengan hitung mundur batas waktu. |
| **14** | Hal. 8 vs Hal. 12 vs Hal. 19 | **Kontradiksi Besar Monev Pengabdian**: Monev Penelitian (Hal. 8) memakai 7 pertanyaan pilihan ganda (tanpa rincian opsi jawaban di PDF) + 7 esai di sistem. Monev Pengabdian (Hal. 12) berubah total menjadi `Atribut Usulan -> Upload File Monev`. Namun Penilai Pengabdian (Hal. 19) tetap diminta memeriksa `Jawaban monev review`. | Alur Monev Pengabdian tidak nyambung antara Peneliti dan Penilai. | Samakan mekanisme Monev Penelitian dan Pengabdian menggunakan formulir instrumen sistem (7 indikator capaian dengan opsi jawaban terstandar + 7 esai kesesuaian + unggah bukti luaran opsional). |
| **15** | Hal. 9, 10–14 | Banyak kesalahan salin-tempel pada Laporan Kegiatan & cabang Pengabdian: (a) `Progress Laporan` (Hal. 9 & 13) melompat dari **`3.) Revisi/Tanpa Revisi` ke `5.) Selesai`** (nomor 4 hilang); (b) `Atribut Laporan` (Hal. 9 & 13) tertulis *"pilih **file proposal**, dan unggah file laporan"*; (c) Hal. 10–11 masih menulis *"Lokasi Penelitian"*, *"anggaran penelitian"*, *"skema penelitian"*; (d) Hal. 14 pada `6. Review Laporan` Pengabdian tertulis **`Revisi Proposal` -> `Upload file revisi Proposal`**. | Mengacaukan label antarmuka dan nomor status progres. | Gunakan satu pola antarmuka dinamis yang menyesuaikan istilah (`Penelitian` / `Pengabdian`) secara otomatis dan benahi urutan tahapan status tanpa nomor lompat. |

### 2.4 Bagian Penilai / Reviewer (`SI Reviewer` — Hal. 15–20)

| No | Halaman | Temuan Ketidaksinkronan | Dampak | Perbaikan |
|:---:|:---:|---|---|---|
| **16** | Hal. 15–19 | Tahap `Permintaan` (diulang 3 kali: Proposal, Monev, Laporan) hanya menyediakan tombol **`Setujui review`** tanpa opsi menolak penugasan dan tanpa aturan pencegahan konflik kepentingan. | Dosen yang berhalangan atau ternyata menjadi anggota tim pada usulan tersebut tidak bisa menolak penugasan secara tercatat di sistem. | Tambahkan tombol **`Tolak Penugasan` (wajib isi alasan)** agar kembali ke antrean Admin, serta cegah Admin menugaskan dosen pada usulan yang diikutinya. |
| **17** | Hal. 16 & 19 | Rekomendasi hasil telaah Proposal bentrok: `1.) Revisi`, **`2.) Diterima/Ditolak`**, `3.) Ditolak`. | Opsi 2 bertabrakan dengan opsi 3; keputusan sistem menjadi ambigu. | Perbaiki menjadi 3 pilihan tegas: **`1. Diterima`**, **`2. Revisi`**, **`3. Ditolak`**. |
| **18** | Hal. 18 & 19 | Pada cabang **Pengabdian**: (a) kolom **`Komentar Penilai`** hilang pada Rubrik Proposal (Hal. 18) dan Laporan (Hal. 19); (b) daftar kriteria & bobot **Monev Pengabdian** dan **Laporan Pengabdian** (Hal. 19) **kosong total**; (c) nama kategori biaya pada kriteria 6 Proposal Pengabdian (*Bahan Habis, Peralatan, Perjalanan, Lain-lain*) berbeda dengan 4 kategori RAB Peneliti (*Honorarium, Bahan Habis Pakai, Perjalanan, Sewa*). | Nilai Monev & Laporan Pengabdian tidak dapat dihitung otomatis dan Penilai tidak punya ruang memberi catatan pada Proposal/Laporan Pengabdian. | Lengkapi rubrik bobot Monev (7 kriteria) & Laporan (4 kriteria) Pengabdian agar setara dengan Penelitian, wajibkan kolom `Komentar Penilai` di semua rubrik, dan selaraskan 4 kategori belanja RAB. |
| **19** | Hal. 17–20 | Di `Review Laporan` (Hal. 17 & 19) tombol bertuliskan **`Klik simpan`** padahal masih lanjut ke `Atribut Revisi` (`Klik lanjut`) dan `Konfirmasi` (`Klik Simpan`). Di `Laporan -> Konfirmasi` (Hal. 18 & 20) teks pemenuhan salah tulis **`review proposal`**. | Memicu salah paham seolah penilaian sudah terkirim sebelum masuk ke rekomendasi revisi. | Satukan alur `Review + Atribut Revisi + Konfirmasi` ke dalam **1 Lembar Penilaian Layar Terbelah (*Split-View*)** dengan 2 tombol jelas: `Simpan Draf` dan `Kirim Penilaian`. |

---

## 3. Apa yang Bisa Disingkat agar UI/UX Jauh Lebih Ringkas & Nyaman

### 3.1 Portal Publik (`Web P3M`)
- **Dari 7 menu (bernomor ganda) -> 5 menu utama + 1 tautan eksternal + 1 tombol aksi**:
  1. **Beranda**: Profil singkat P3M PKTJ, angka statistik kinerja langsung dari SIM, video profil 16:9, berita terkini.
  2. **Profil**: `Visi, Misi & Tujuan`, `Struktur Organisasi & SDM`, `Profil Peneliti` (pencarian + filter 3 prodi: `D4 RSTJ`, `D4 TRO`, `D3 TO` + rekam jejak riset & publikasi tiap dosen).
  3. **Riset**: `Kegiatan & Statistik` (grafik + tabel filter Tahun, Prodi, Sumber Dana), `Luaran` (tab: Publikasi, HKI, Produk/Jasa), `Kerjasama`.
  4. **Pengabdian**: `Kegiatan & Statistik`, `Luaran & Analisis Dampak` (tab: Publikasi, HKI, Produk/Jasa + ringkasan dampak masyarakat), `Kerjasama`.
  5. **Pusat Dokumen** *(menggabungkan Renstra, Roadmap, Panduan/Pedoman, dan SOP yang sebelumnya terpisah di `Profil` dan `Layanan`)*: 1 halaman bertab (`Renstra & Roadmap`, `Panduan & Pedoman`, `SOP Penelitian`, `SOP Pengabdian`) dengan pencarian judul, **pratinjau PDF di layar**, tombol unduh, dan penghitung unduhan.
  6. **Jurnal**: Tautan langsung ke portal jurnal P3M (`https://ktj.pktj.ac.id/`).
  - **Kanan Atas**: Tombol kontras tinggi **`Masuk SIM P3M`**.

### 3.2 SIM Peneliti (Penyusutan Paling Besar: dari 22+ Sub-Menu x 2 Cabang -> 1 Ruang Kerja Kegiatan)
- **Hilangkan pemisahan menu `Pendaftaran` vs `Review/Progres` dan cabang ganda `Penelitian` vs `Pengabdian`**:
  - Sidebar Peneliti cukup **3 menu**: `Beranda`, `Usulan & Kegiatan Saya` (filter tab: *Semua / Penelitian / Pengabdian*), dan `Panduan & Templat`.
  - Mengklik 1 judul kegiatan membuka **Ruang Kerja 3 Fase** (`Fase 1: Proposal` -> `Fase 2: Monev` -> `Fase 3: Laporan Kegiatan`). Progres tahapan, catatan/berkas penilai, dan form unggah revisi langsung tampil di fase masing-masing tanpa bolak-balik menu.
- **Ringkas jumlah langkah formulir per fase**:
  - **Proposal (`8` -> `5` langkah)**:
    1. `Identitas & Skema` *(Jenis Kegiatan, Skema/Sumber Dana, Tahun Anggaran, Judul, Ringkasan, Kata Kunci, Bidang Fokus, Lama Kegiatan, Topik, Lokasi)*
    2. `Anggota Tim` *(Ketua otomatis dari akun masuk; Dosen Internal pilih lewat pencarian direktori PKTJ agar NIDN/NIP/Prodi/Jafung terisi otomatis; tambah Dosen Eksternal & Taruna jika ada)*
    3. `Berkas Proposal & Luaran Target` *(Unggah PDF maks 10 MB + luaran wajib muncul otomatis dari Skema + tambah luaran opsional)*
    4. `Rencana Anggaran (RAB) & Jadwal` *(4 kategori seragam + Volume x Biaya Satuan -> total otomatis menjadi Usulan Biaya + matriks jadwal tahunan)*
    5. `Mitra, Ringkasan & Kirim` *(Mitra & dokumen pendukung bila disyaratkan skema + ringkasan isi + kotak centang pernyataan + tombol `Simpan Draf` / `Kirim Proposal`)*
  - **Monev (`3` -> `2` langkah, seragam Penelitian & Pengabdian)**:
    1. `Verifikasi Identitas & Instrumen Monev` *(Identitas terisi otomatis dari Proposal + 7 pertanyaan pilihan ganda terstandar + 7 esai kesesuaian pelaksanaan + unggah bukti luaran sementara opsional)*
    2. `Ringkasan & Kirim Monev` *(kotak centang pernyataan + tombol `Simpan Draf` / `Kirim Monev`)*
  - **Laporan Kegiatan (`6` -> `4` langkah)**:
    1. `Verifikasi Identitas & Anggota` *(Identitas terisi otomatis, lengkapi Abstrak; daftar anggota dari Proposal ditampilkan untuk diubah hanya bila ada perubahan)*
    2. `Berkas Laporan & Bukti Luaran` *(Unggah PDF Laporan Akhir maks 10 MB + daftar luaran dari Proposal untuk diisi status capaian & unggah bukti)*
    3. `Realisasi Anggaran (100%)` *(Menampilkan perbandingan langsung dengan RAB Proposal awal agar pengisian realisasi cepat dan akurat)*
    4. `Ringkasan & Kirim Laporan` *(kotak centang pernyataan + tombol `Simpan Draf` / `Kirim Laporan`)*

### 3.3 SIM Penilai / Reviewer (dari 4 Sub-Menu per Berkas -> 2 Tahap)
- **Sidebar Penilai cukup 2 menu**: `Beranda Penilai` dan `Daftar Penugasan` (filter bidang `Penelitian / Pengabdian`, tahap `Proposal / Monev / Laporan`, dan status `Menunggu Konfirmasi / Sedang Dinilai / Selesai`).
- **Alur kerja 2 tahap**:
  1. **Konfirmasi Kesediaan** (kartu/modal langsung dari daftar): tampilkan judul, jenis berkas, tanggal tugas, dan tenggat -> klik **`Setujui Penugasan`** atau **`Tolak Penugasan`** *(wajib isi alasan)*.
  2. **Lembar Penilaian Layar Terbelah (*Split-View*)**:
     - *Panel Kiri*: Pratinjau berkas PDF Proposal/Laporan atau seluruh jawaban 14 butir Monev & bukti luaran.
     - *Panel Kanan*: Rubrik penilaian skala baku `1, 2, 3, 5, 6, 7` (nilai `Bobot x Skor` dan total terhitung langsung), kolom `Komentar Penilai`, unggah berkas catatan revisi & rekomendasi tegas *(khusus Proposal & Laporan)*, serta kotak centang pernyataan + tombol `Simpan Draf` / `Kirim Penilaian`.

### 3.4 SIM Admin P3M (Diperkuat dengan CMS & Penugasan Bertahap)
- **4 Menu Utama**:
  1. **Beranda Admin**: Ringkasan antrean berkas, penugasan mendekati tenggat, dan grafik kinerja per tahun & 3 prodi PKTJ.
  2. **Pengelolaan Usulan & Penugasan**: 1 ruang kerja dengan pengalih bidang (`Semua / Penelitian / Pengabdian`), filter jenis berkas (`Proposal / Monev / Laporan`), dan 4 tab status (`Semua Masuk`, `Belum Ditugaskan`, `Sedang Ditugaskan`, `Arsip + Cetak Rekapitulasi`). Penugasan menyaring otomatis dosen yang berkonflik kepentingan (ketua/anggota usulan terkait).
  3. **CMS Portal Publik**: Kelola Berita, Video Profil, Visi Misi, Struktur Organisasi & SDM, Pusat Dokumen (Renstra, Roadmap, Panduan, SOP), Data Historis & Kerjasama, serta Header/Footer 2 Kampus PKTJ.
  4. **Pengguna & Peran**: Kelola profil dosen/staf (NIDN, NIP, Jabatan Fungsional, Prodi `D4 RSTJ` / `D4 TRO` / `D3 TO`) dan penetapan multi-peran berbasis kotak centang (`Admin`, `Penilai`, `Peneliti`).

---

## 4. Standarisasi Alur, Status, & Aturan Bisnis Terpadu

### 4.1 Diagram Alur Terpadu (SIM ke Portal Publik)

```mermaid
flowchart LR
    A["Peneliti: Ajukan Proposal (Draf -> Terkirim)"] --> B["Admin: Tugaskan Penilai Proposal"]
    B --> C["Penilai: Konfirmasi & Nilai Proposal (Skala 1-7)"]
    C -->|Revisi| D["Peneliti: Unduh Catatan & Unggah Revisi"]
    D --> C
    C -->|Ditolak| E["Keputusan: Ditolak"]
    C -->|Diterima| F["Pelaksanaan & Peneliti: Isi Monev (7 PG + 7 Esai)"]
    F --> G["Admin: Tugaskan Penilai Monev"]
    G --> H["Penilai: Nilai Monev (7 Kriteria)"]
    H --> I["Peneliti: Susun Laporan Akhir & Realisasi"]
    I --> J["Admin: Tugaskan Penilai Laporan"]
    J --> K["Penilai: Nilai Laporan Akhir (4 Kriteria)"]
    K -->|Revisi| L["Peneliti: Unduh Catatan & Unggah Revisi Laporan"]
    L --> K
    K -->|Diterima| M["Admin: Verifikasi & Arsip Kegiatan"]
    M --> N["Tampil Otomatis di Statistik & Luaran Portal Publik"]
```

### 4.2 Urutan Status Baku (Tanpa Nomor Lompat & Tanpa Status Ambigu)

| Tahap Kegiatan | Urutan Status Baku | Keterangan |
|---|---|---|
| **Proposal** | `Draf` -> `1. Terkirim` -> `2. Proses Penilaian` -> `3. Revisi` *(bila diminta)* -> `4. Keputusan (Diterima / Ditolak)` | Status `Diterima` membuka akses pengisian Monev & Laporan Kegiatan serta pencatatan rekening pencairan; status `Ditolak` mengakhiri usulan. |
| **Monev** | `Draf` -> `1. Terkirim` -> `2. Proses Penilaian` -> `3. Selesai` | Nilai hasil Monev dan catatan Penilai baru terbuka bagi Peneliti saat status `3. Selesai`. |
| **Laporan Kegiatan** | `Draf` -> `1. Terkirim` -> `2. Proses Penilaian` -> `3. Revisi` *(bila diminta)* -> `4. Selesai (Diarsipkan)` | Menghapus lompatan nomor `3 -> 5` dari PDF Hal. 9 & 13. Status `4. Selesai` memasukkan kegiatan ke `Arsip` dan menyinkronkannya ke Portal Publik. |

### 4.3 Standarisasi Skala Penilaian, Rubrik, & Berkas

- **Skala Skor Tunggal (`1, 2, 3, 5, 6, 7` — skor `4` ditiadakan; Nilai = `Bobot x Skor`)**:
  `1` = Buruk, `2` = Sangat Kurang, `3` = Kurang, `5` = Cukup, `6` = Baik, `7` = Sangat Baik.
- **Rubrik Penilaian Lengkap (Seragam dan Tidak Ada Bagian Kosong)**:
  - **Proposal Penelitian (5 Kriteria, 100%)**: Perumusan masalah & peta jalan (`15%`), Luaran proses & produk (`35%`), Tinjauan pustaka (`15%`), Metode penelitian (`20%`), Kelayakan jadwal/personalia/biaya/sarpras (`15%`) + `Komentar Penilai` + Rekomendasi (`Diterima`, `Revisi`, `Ditolak`).
  - **Proposal Pengabdian (6 Kriteria, 100%)**: Analisis situasi mitra (`20%`), Permasalahan prioritas & solusi (`15%`), Target luaran (`15%`), Ketepatan metode & partisipasi mitra (`20%`), Kelayakan perguruan tinggi & tim (`10%`), Kelayakan biaya (`20%`) + **`Komentar Penilai`** + Rekomendasi (`Diterima`, `Revisi`, `Ditolak`).
  - **Monev Penelitian & Pengabdian (7 Kriteria, 100%)**: Capaian kegiatan (`25%`), Publikasi ilmiah (`20%`), Pemakalah pertemuan ilmiah (`10%`), HKI (`5%`), Teknologi tepat guna (`10%`), Produk/model/purwarupa/desain/rekayasa sosial (`20%`), Buku ajar (`10%`) + `Komentar Penilai`.
  - **Laporan Akhir Penelitian & Pengabdian (4 Kriteria, 100%)**: Kesesuaian hasil dengan tujuan (`30%`), Realisasi capaian luaran (`30%`), Tingkat pemanfaatan hasil (`25%`), Kesiapan & kemampuan presentasi (`15%`) + `Komentar Penilai` + Rekomendasi (`Diterima`, `Revisi`).
- **4 Kategori Belanja RAB Seragam (Peneliti & Penilai)**:
  `Honorarium`, `Bahan Habis Pakai`, `Biaya Perjalanan`, dan `Biaya Sewa / Peralatan`.
- **Standar Format & Batas Ukuran Berkas**:
  - Naskah Proposal, Revisi Proposal, Laporan Akhir, Revisi Laporan: **PDF**, maks **10 MB**.
  - Bukti Luaran (Monev & Laporan Akhir): **PDF / ZIP / RAR**, maks **20 MB**.
  - Berkas Catatan Revisi Penilai: **PDF / DOCX**, maks **10 MB**.
- **Pola Konfirmasi yang Jelas**:
  - Hapus radio `Setuju / Tidak Setuju` di seluruh halaman konfirmasi. Ganti dengan **kotak centang pernyataan pertanggungjawaban** untuk mengaktifkan tombol **`Kirim`**, didampingi tombol **`Simpan Draf`** yang selalu aktif tanpa memblokir pengguna.

---

## 5. Prinsip UI/UX untuk Implementasi

1. **Tampilan Kontekstual & Bebas Pengulangan**: Gunakan pewarisan data otomatis dari Proposal ke Monev dan Laporan, serta pencarian direktori dosen untuk pengisian Anggota Internal agar mengurangi ketik manual.
2. **Kejelasan Status & Tenggat**: Setiap usulan dan tugas penilaian menampilkan status berwarna kontras, *stepper* kemajuan, lencana jumlah tugas menunggu di sidebar, serta hitung mundur sisa hari batas waktu revisi/penilaian.
3. **Layar Terbelah (*Split-View*) untuk Penilai & Pratinjau PDF di Tempat**: Memungkinkan Penilai membaca berkas/jawaban sambil mengisi skor di layar yang sama tanpa mengunduh dan berganti tab terus-menerus.
4. **Responsif & Ergonomis di Semua Perangkat**: Tata letak rapi pada ponsel, tablet, laptop, dan komputer tanpa gulir horizontal; jarak spasial kelipatan 4 px; tombol dan input berukuran minimal 44x44 px.
5. **Bahasa Akademik Bersih & Konsisten**: Bebas emoji (gunakan ikon vektor fungsional), bebas istilah teknis komputer yang rumit, dan data program studi terkunci pada 3 prodi PKTJ (**D4 RSTJ**, **D4 TRO**, **D3 TO**).

---

## 6. Matriks Ringkas Spesifikasi Aplikasi Final

| Ruang Lingkup | Pengguna | Fitur & Alur Final |
|---|---|---|
| **Portal Publik** | Umum / Civitas | Beranda, Profil (Visi Misi, SDM, Profil Peneliti), Riset (Kegiatan & Statistik, Luaran, Kerjasama), Pengabdian (Kegiatan & Statistik, Luaran & Dampak, Kerjasama), Pusat Dokumen (Renstra & Roadmap, Panduan/Pedoman, SOP), Jurnal, Tombol `Masuk SIM P3M`. |
| **Otentikasi Terpadu** | Admin, Peneliti, Penilai | 1 halaman masuk (`Email / NIDN / Nama Pengguna` + `Kata Sandi`) dengan **Pengalih Peran Instan** bagi pengguna multi-peran. |
| **SIM Peneliti** | Dosen PKTJ | Beranda + Pengingat Tenggat, `Usulan & Kegiatan Saya` (1 pintu Penelitian & Pengabdian), Ruang Kerja 3 Fase: Proposal (5 langkah + Progres & Revisi), Monev (2 langkah seragam + Progres & Nilai), Laporan Akhir (4 langkah + Progres & Revisi), Panduan & Templat. |
| **SIM Penilai** | Dosen Penilai PKTJ | Beranda + `Daftar Penugasan` terpadu, Konfirmasi Kesediaan (`Setujui / Tolak dengan Alasan`), Lembar Penilaian Layar Terbelah (Proposal 5/6 kriteria, Monev 7 kriteria, Laporan 4 kriteria) skala `1, 2, 3, 5, 6, 7`. |
| **SIM Admin P3M** | Administrator P3M | Beranda Statistik, `Pengelolaan Usulan & Penugasan` (4 tab kerja + penugasan bertahap anti-konflik kepentingan + Arsip & Cetak Rekapitulasi), `CMS Portal Publik`, dan `Pengguna & Peran` (profil dosen + tabel kotak centang multi-peran). |
