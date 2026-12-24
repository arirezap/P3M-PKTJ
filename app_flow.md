# Dokumentasi Alur, Menu, dan Fitur Aplikasi Website & SIM P3M PKTJ

Dokumen ini merangkum alur kerja menyeluruh (*end-to-end flow*), struktur peran, seluruh menu navigasi, serta rincian fitur yang aktif pada aplikasi **Website & Sistem Informasi Manajemen (SIM) P3M Politeknik Keselamatan Transportasi Jalan (PKTJ) Tegal**.

---

## 1. Gambaran Umum & Struktur Peran

### 1.1 Cakupan Program Studi PKTJ
Seluruh pendataan dosen, usulan, riset, pengabdian, luaran, dan statistik hanya menggunakan 3 Program Studi di lingkungan PKTJ Tegal:
1. **D4 RSTJ** (Rekayasa Sistem Transportasi Jalan)
2. **D4 TRO** (Teknologi Rekayasa Otomotif)
3. **D3 TO** (Teknologi Otomotif)

### 1.2 Peran Pengguna & Perpindahan Peran
| Peran | Akses Utama | Keterangan |
| :--- | :--- | :--- |
| **Pengunjung Publik** | `/` dan seluruh menu Portal Publik | Melihat profil kelembagaan, statistik dan katalog riset/pengabdian, pusat dokumen, serta tautan jurnal tanpa perlu masuk sistem. |
| **Dosen / Peneliti** | `/dosen/*` | Mengajukan usulan Penelitian dan Pengabdian (PkM), menyusun RAB, memantau status, mengunggah revisi, mengisi Monev 14 butir, mengirim Laporan Akhir, dan mengelola profil serta rekening bank. |
| **Penilai (Reviewer)** | `/reviewer/*` | Mengonfirmasi atau menolak penugasan penilaian, menelaah berkas pada layar terbelah, mengisi rubrik skor baku 6 tingkat, mengunggah catatan revisi, serta melihat riwayat penilaian. |
| **Administrator P3M** | `/admin/*` | Mengelola antrean usulan, menugaskan 1 atau 2 penilai, menetapkan keputusan final, mengelola skema/periode hibah, rubrik penilaian dinamis, akun multi-peran, laporan statistik, serta seluruh konten CMS Portal Publik. |

- **Dukungan Multi-Peran:** Satu akun pengguna dapat memiliki kombinasi peran (misalnya Dosen sekaligus Penilai, atau Admin sekaligus Dosen). Pengguna multi-peran dapat berpindah antarmuka secara langsung melalui tombol **Pindah Peran** (`/switch-role/{role}`) tanpa keluar sistem.
- **Autentikasi:** Halaman masuk tersedia di `/login` (dilengkapi pembatasan percobaan masuk), dan keluar sistem melalui `/logout`.
- **Pusat Pemberitahuan Terpadu:** Seluruh pengguna yang masuk sistem memiliki ikon lonceng pemberitahuan pada bilah atas (menampilkan jumlah belum dibaca, 6 pemberitahuan terbaru, serta tombol **Tandai Semua Dibaca**) dan halaman riwayat lengkap di `/pemberitahuan`.

---

## 2. Alur Kerja Utama Aplikasi (End-to-End Flow)

### 2.1 Siklus Hidup Hibah Penelitian & Pengabdian

```mermaid
flowchart TD
    A["Admin Atur Skema, Plafon, Periode, & Rubrik (100%)"] --> B["Dosen Lengkapi Profil & Rekening Bank"]
    B --> C["Dosen Buat Usulan & RAB 6 Kategori"]
    C --> D{"Simpan Draf atau Kirim Usulan?"}
    D -->|Draf| C
    D -->|Kirim Saat Periode Buka & RAB Memenuhi Plafon| E["Antrean Admin: Belum Ditugaskan (Proposal)"]
    E --> F["Admin Tugaskan 1-2 Penilai (Cek Konflik Kepentingan)"]
    F --> G{"Konfirmasi Penilai"}
    G -->|"Tolak Penugasan (Wajib Alasan)"| E
    G -->|Setujui Kesediaan| H["Penilaian Layar Terbelah (Rubrik Dinamis, Skor 1-7 Tanpa 4)"]
    H -->|"Simpan Draf"| H
    H -->|"Kirim Penilaian (Semua Penilai Selesai)"| I["Antrean Admin: Menunggu Keputusan"]
    I --> J{"Keputusan Final Admin"}
    J -->|Ditolak| K["Selesai: Usulan Ditolak"]
    J -->|"Revisi (Wajib Batas Waktu)"| L["Dosen Unggah Revisi Proposal"]
    L --> E
    J -->|Diterima| M["Tahap Pelaksanaan Kegiatan"]
    M --> N["Periode Monev Buka: Dosen Isi 14 Butir & Bukti Luaran"]
    N --> O["Pola 4 Langkah Monev (Pengiriman -> Penugasan -> Penilaian -> Keputusan Admin)"]
    O -->|Revisi Monev| N
    O -->|Diterima| P["Periode Laporan Akhir Buka: Dosen Unggah Laporan, SPJ, & Luaran"]
    P --> Q["Pola 4 Langkah Laporan Akhir (Pengiriman -> Penugasan -> Penilaian -> Keputusan Admin)"]
    Q -->|Revisi Laporan Akhir| P
    Q -->|Diterima| R["Arsip Otomatis & Sinkronisasi ke Portal Publik"]
```

### 2.2 Pola 4 Langkah Seragam di Tiga Tahap
Tahap **Proposal**, **Pemantauan dan Evaluasi (Monev)**, dan **Laporan Akhir** mengikuti alur seragam yang konsisten:
1. **Pengiriman (Dosen):** Dosen mengirim berkas saat jadwal periode tahap terkait sedang dibuka. Sistem mengirim pemberitahuan ke Admin.
2. **Penugasan (Admin):** Admin menugaskan 1 atau 2 Penilai beserta batas waktu penilaian. Sistem memblokir penilai yang terdaftar sebagai ketua/anggota tim (proteksi konflik kepentingan) dan mengirim pemberitahuan ke Penilai. Jika Penilai menolak saat status masih *Menunggu Konfirmasi* (wajib alasan), penugasan dikembalikan ke antrean *Belum Ditugaskan* Admin.
3. **Penilaian (Penilai):** Penilai menyetujui kesediaan, lalu menilai di layar terbelah (dokumen PDF/jawaban di kiri, borang rubrik dinamis di kanan). Penilai dapat menyimpan draf parsial lalu mengirim penilaian final beserta rekomendasi dan komentar.
4. **Keputusan Final (Admin):** Setelah seluruh Penilai aktif pada tahap tersebut selesai menilai, berkas berpindah ke antrean **Menunggu Keputusan** di Meja Kerja Admin. Admin melihat rangkuman skor dan rekomendasi seluruh Penilai lalu menetapkan keputusan final (**Diterima**, **Revisi** beserta batas waktu revisi, atau **Ditolak**).

---

## 3. Portal Publik (Tanpa Login)

Bilah navigasi atas Portal Publik terdiri dari **6 menu baku** ditambah **1 menu ekstra opsional** dari pengaturan CMS, serta tombol **Login SIM P3M** di bilah atas.

| No | Menu Utama | Sub-Menu | Rute / URL | Ringkasan Fitur |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **Beranda** | - | `/` | Profil singkat P3M, video profil institusi, statistik ringkas riset & pengabdian per prodi, berita/pengumuman terbaru, dan akses cepat layanan. |
| 2 | **Profil** | Visi, Misi & Tujuan | `/profil/visi-misi` | Tampilan visi, misi, sasaran, dan tujuan lembaga yang dikelola dari CMS. |
| | | Struktur Organisasi & SDM | `/profil/sdm` | Susunan pejabat dan staf P3M sesuai urutan dan status aktif di CMS. |
| | | Profil Peneliti & Dosen | `/profil/peneliti`, `/profil/peneliti/{user}` | Direktori peneliti PKTJ dengan filter prodi/pencarian serta halaman profil detail (bidang keahlian, tautan SINTA/Google Scholar/ORCID, daftar riset, pengabdian, dan publikasi). |
| | *(Tautan langsung)* | Rencana Strategis & Roadmap | `/profil/rencana-strategis`, `/profil/roadmap-penelitian` | Tampilan informasi Renstra dan Roadmap beserta berkas unduhan PDF. |
| 3 | **Riset** | Kegiatan & Statistik | `/riset/penelitian` | Grafik statistik riset per prodi & tahun, katalog riset dengan filter prodi/tahun/sumber dana/skema, serta unduh laporan (`/riset/penelitian/{research}/unduh`). |
| | | Luaran (Publikasi, HKI, Produk) | `/riset/luaran` | Katalog luaran penelitian (Jurnal Nasional, Jurnal Internasional, HKI, Produk/Jasa) beserta filter dan unduh bukti (`/riset/luaran/{output}/unduh`). |
| | | Kerjasama | `/riset/kerjasama` | Daftar kemitraan riset beserta filter dan unduh dokumen kerjasama (`/riset/kerjasama/{collaboration}/unduh`). |
| 4 | **Pengabdian** | Kegiatan & Statistik | `/pengabdian/pkm` | Grafik statistik PkM per prodi & tahun, katalog kegiatan pengabdian dengan filter, dan unduh laporan (`/pengabdian/pkm/{communityService}/unduh`). |
| | | Luaran & Dampak | `/pengabdian/luaran` | Katalog luaran dan dampak PkM bagi mitra sasaran beserta unduh bukti (`/pengabdian/luaran/{communityServiceOutput}/unduh`). |
| | | Kerjasama | `/pengabdian/kerjasama` | Daftar kemitraan pengabdian kepada masyarakat beserta unduh dokumen (`/pengabdian/kerjasama/{collaboration}/unduh`). |
| 5 | **Pusat Dokumen** | Semua Dokumen | `/pusat-dokumen` | Pusat unduhan dokumen terpadu dengan tab kategori: `Renstra & Roadmap`, `Panduan & Pedoman`, `SOP Penelitian`, dan `SOP Pengabdian`, dilengkapi pencarian serta tombol unduh (`/dokumen/{document}/unduh`). Rute lama `/layanan/panduan-pedoman` dan `/layanan/sop` terhubung rapi ke katalog yang sama. |
| 6 | **Jurnal** | - | `/jurnal` (tautan eksternal OJS PKTJ) | Pengalihan langsung ke portal jurnal ilmiah berkala PKTJ (`https://ktj.pktj.ac.id/` atau URL yang diatur di CMS). |
| 7 | **Menu Ekstra** *(Opsional)* | - | Sesuai pengaturan CMS | Tampil otomatis bila label dan tautan diisi pada menu *Header, Footer & Kampus* di Panel Admin. |

---

## 4. Portal Dosen / Peneliti (`/dosen/*`)

Sidebar Portal Dosen disederhanakan menjadi **5 menu utama** dengan lencana jumlah kegiatan yang memerlukan tindak lanjut.

| No | Menu Sidebar | Rute / URL | Fitur Utama |
| :---: | :--- | :--- | :--- |
| 1 | **Beranda** | `/dosen/dashboard` | Pengumuman periode hibah aktif (jadwal buka-tutup Proposal, Monev, dan Laporan Akhir), ringkasan jumlah kegiatan, daftar kegiatan dengan **tombol aksi cepat kontekstual** (misalnya *Lanjutkan Draf*, *Unggah Revisi*, *Isi Monev*, *Kirim Laporan Akhir*), serta akses buat usulan baru yang otomatis terkunci di luar jadwal periode. |
| 2 | **Usulan & Kegiatan Saya** | `/dosen/kegiatan` | Ruang kerja terpadu seluruh usulan Penelitian dan Pengabdian milik dosen (sebagai ketua maupun anggota) dengan filter bidang/status/pencarian, tab progres per kegiatan, dan pintasan menuju setiap tahap: |
| | *a. Pengajuan Usulan & RAB* | `/dosen/proposals/create`, `/dosen/proposals/{proposal}`, `/dosen/proposals/{proposal}/edit`, `/dosen/proposals/{proposal}/submit` | Formulir pengajuan bertahap: identitas usulan, pilihan skema & sumber dana dinamis (dengan info plafon dana, syarat mitra, dan luaran wajib), anggota tim (pencarian dosen internal + anggota eksternal/taruna), unggah berkas proposal PDF, dan penyusunan **RAB 6 kategori** dengan kalkulasi total otomatis di server serta peringatan/blokir kirim jika melebihi plafon skema. Data rekening bank otomatis terisi dari Profil Dosen. |
| | *b. Progres & Revisi Proposal* | `/dosen/review-proposal/progres`, `/dosen/review-proposal/revisi` | Memantau riwayat tahapan, melihat skor & komentar penilai, mengunduh berkas catatan revisi penilai, melihat batas waktu revisi, dan mengunggah naskah perbaikan proposal. |
| | *c. Pemantauan & Evaluasi (Monev)* | `/dosen/monev`, `/dosen/monev/{proposal}`, `/dosen/review-monev/progres` | Pengisian identitas monev, instrumen **14 butir** (7 capaian kinerja pilihan ganda + 7 uraian pelaksanaan lapangan), unggah berkas bukti luaran, pengiriman saat periode Monev dibuka, serta pemantauan hasil evaluasi penilai & keputusan Admin. |
| | *d. Laporan Akhir Kegiatan* | `/dosen/laporan-kegiatan`, `/dosen/laporan-kegiatan/{proposal}` | Pengisian identitas laporan, editor langsung perubahan susunan anggota tim (Dosen Internal, Dosen Eksternal, Taruna PKTJ) beserta catatan alasannya, keterangan nama berkas & unggah Laporan Akhir PDF, daftar capaian luaran beserta unggah berkas bukti hasil luaran (PDF/ZIP/RAR maks. 20 MB opsional), tabel pembanding realisasi serapan anggaran dengan tombol tambah pos belanja baru & peringatan selisih, unggah bukti SPJ, pengiriman saat periode Laporan Akhir dibuka, serta unggah revisi laporan akhir jika diminta. |
| 3 | **Publikasi Saya** | `/dosen/publikasi` | Kumpulan luaran Penelitian (publikasi, HKI, produk) dan luaran Pengabdian yang terhubung dengan akun dosen yang sedang masuk, terisolasi dari data pengguna lain. |
| 4 | **Panduan & Templat** | `/dosen/panduan`, `/dosen/panduan/{document}/unduh` | Daftar dokumen panduan, templat proposal/laporan, dan SOP internal yang dapat langsung diunduh oleh dosen. |
| 5 | **Profil & Rekening** | `/dosen/profil` | Pembaruan identitas akademik (NIDN/NIP, prodi, jabatan, bidang keahlian, tautan SINTA/Scholar/ORCID) serta data **Rekening Bank** (nama bank, nomor rekening, nama pemilik rekening) yang tersimpan terpusat agar tidak perlu diisi berulang pada setiap pengajuan proposal. |

---

## 5. Portal Penilai / Reviewer (`/reviewer/*`)

Sidebar Portal Penilai terdiri dari **3 menu utama** dengan lencana jumlah penugasan yang menunggu konfirmasi kesediaan.

| No | Menu Sidebar | Rute / URL | Fitur Utama |
| :---: | :--- | :--- | :--- |
| 1 | **Beranda Penilai** | `/reviewer/dashboard` | Ringkasan statistik beban tugas, pengingat tenggat penilaian terdekat, dan pratinjau cepat daftar penugasan aktif. |
| 2 | **Daftar Penugasan** | `/reviewer/penugasan` | Daftar penugasan penilaian lintas bidang (`Penelitian` & `Pengabdian`) dan lintas tahap (`Proposal`, `Monev`, `Laporan Akhir`) dengan filter bidang, tahap, status, dan pencarian. |
| | *a. Konfirmasi & Tolak Penugasan (Tahap Permintaan)* | `POST /reviewer/reviews/{review}/agree`, `POST /reviewer/reviews/{review}/reject` | Kartu identitas menampilkan lengkap 3 tanggal jadwal (*Tanggal Penugasan Admin*, *Tanggal Respon Penilai*, dan *Batas Waktu Penilaian*). Saat status masih *Menunggu Konfirmasi*, panel kiri (pratinjau PDF & ringkasan) tetap dapat dibaca untuk pengecekan konflik kepentingan sementara panel kanan (borang rubrik) terkunci di tampilan maupun server. Penilai mencentang pernyataan kesediaan objektif lalu klik **Setujui Penugasan** untuk membuka lembar penilaian, atau memilih **Tolak Penugasan** (wajib alasan minimal 10 karakter) agar dikembalikan ke antrean Admin. |
| | *b. Lembar Penilaian Layar Terbelah* | `/reviewer/reviews/{review}`, `/reviewer/reviews/{review}/monev`, `/reviewer/reviews/{review}/laporan-akhir` | Tata letak layar terbelah responsif: **panel kiri** menampilkan pratinjau PDF tertanam (proposal, revisi, laporan akhir, SPJ), ringkasan data & RAB, atau 14 jawaban Monev; **panel kanan** menampilkan borang **rubrik dinamis** (skala baku 6 tingkat: `1, 2, 3, 5, 6, 7` tanpa skor 4) dengan kalkulasi skor terbobot otomatis, pilihan rekomendasi tegas (`Diterima`, `Revisi`, `Ditolak`), komentar penilai, unggah berkas catatan revisi, tombol **Simpan Draf**, dan tombol **Kirim Penilaian**. Penilaian yang sudah selesai mengunci rekaman rubrik saat itu agar riwayat nilai tidak berubah bila Admin memperbarui rubrik aktif. |
| 3 | **Riwayat Review** | `/reviewer/riwayat` | Arsip seluruh penilaian yang telah **Selesai** maupun penugasan yang **Ditolak** khusus milik penilai bersangkutan, lengkap dengan ringkasan jumlah, rata-rata skor, filter bidang/tahap/hasil, dan akses lihat ulang lembar penilaian. |

---

## 6. Portal Admin P3M (`/admin/*`)

Sidebar Portal Admin dikelompokkan dalam **5 kelompok menu** yang terstruktur.

### Kelompok 1: Menu Utama
| Menu | Rute / URL | Fitur Utama |
| :--- | :--- | :--- |
| **Dasbor Utama** | `/admin/dashboard` | Ringkasan statistik menyeluruh (usulan masuk, antrean belum ditugaskan, menunggu keputusan, kegiatan berjalan, arsip selesai, pengguna, dan data riset/PkM). |

### Kelompok 2: Manajemen Usulan (SIM)
| Menu | Rute / URL | Fitur Utama |
| :--- | :--- | :--- |
| **Pengelolaan Usulan & Penugasan** | `/admin/proposals` *(juga tersedia tampilan terfilter di `/admin/penelitian` dan `/admin/pengabdian-masyarakat`)* | Meja kerja terpadu Penelitian & Pengabdian dengan lencana jumlah berkas *Belum Ditugaskan*, filter bidang/jenis berkas/pencarian, dan 4 antrean operasional: (1) **Belum Ditugaskan** (menampilkan lama tunggu & riwayat penolakan penilai sebelumnya), (2) **Sedang Ditugaskan** (menampilkan penanda warna merah bila melewati batas waktu penilaian), (3) **Menunggu Keputusan** (rangkuman nilai & rekomendasi 1–2 penilai + formulir penetapan keputusan final: `Diterima`, `Revisi` wajib batas waktu, atau `Ditolak`), dan (4) **Selesai / Arsip** (arsip, pulihkan, dan cetak ringkasan `/admin/proposals/{proposal}/print`). |
| **Pengguna & Peran** | `/admin/users` (alias `/admin/settings/users`) | Pengelolaan satu pintu seluruh akun (Admin, Dosen/Peneliti, Penilai), tambah/edit profil dosen (terhubung ke direktori peneliti publik & pencarian tim usulan), pengaturan centang **Multi-Peran**, aktivasi/nonaktif akun (dilengkapi proteksi agar Admin tidak dapat mencabut peran admin atau menonaktifkan akunnya sendiri). |
| **Laporan & Statistik** | `/admin/laporan-statistik`, `/admin/laporan-statistik/ekspor-csv` | Rekapitulasi kinerja hibah per tahun anggaran, bidang, 3 prodi PKTJ, skema, serapan anggaran, dan status tahapan, dilengkapi fitur **Unduh Laporan CSV**. |

### Kelompok 3: Database Riset & PkM
| Menu | Rute / URL | Fitur Utama |
| :--- | :--- | :--- |
| **Data Riset per Prodi** | `/admin/researches` | Tambah, ubah, hapus data riset publik per prodi (`D4 RSTJ`, `D4 TRO`, `D3 TO`), unggah berkas laporan, serta **Impor massal CSV** (`/admin/researches/import`). |
| **Luaran Riset (Publikasi & HKI)** | `/admin/outputs` | Kelola data luaran penelitian (Jurnal Nasional, Jurnal Internasional, HKI, Produk/Jasa) beserta tautan dan dokumen bukti. |
| **Kerjasama Riset & PkM** | `/admin/collaborations` | Kelola data kemitraan penelitian dan pengabdian kepada masyarakat beserta dokumen perjanjian. |
| **Data Pengabdian (PkM)** | `/admin/community-services` | Tambah, ubah, hapus data kegiatan pengabdian per prodi, unggah berkas laporan, serta **Impor massal CSV** (`/admin/community-services/import`). |
| **Luaran Pengabdian** | `/admin/community-service-outputs` | Kelola data luaran & dampak pengabdian beserta **Impor massal CSV** (`/admin/community-service-outputs/import`). |

### Kelompok 4: Publikasi & Dokumen
| Menu | Rute / URL | Fitur Utama |
| :--- | :--- | :--- |
| **Berita & Pengumuman** | `/admin/posts` | Kelola artikel berita, kegiatan, dan pengumuman portal publik dengan editor teks kaya. |
| **Dokumen, SOP & Panduan** | `/admin/documents` | Unggah dan kelola dokumen Renstra, Roadmap, Panduan/Pedoman, SOP Penelitian, SOP Pengabdian, dan templat berkas untuk Portal Publik maupun Portal Dosen. |

### Kelompok 5: Profil & Pengaturan Portal
| Menu | Rute / URL | Fitur Utama |
| :--- | :--- | :--- |
| **Skema & Periode Hibah** | `/admin/settings/skema-periode` | Tab **Skema Hibah**: tambah, ubah, aktif/nonaktifkan, atau hapus skema (dilindungi jika sudah dipakai usulan) lengkap dengan jenis kegiatan, sumber dana bawaan, plafon anggaran, syarat mitra wajib, dan daftar luaran wajib. Tab **Periode Hibah**: atur tahun anggaran, jadwal buka-tutup tahap `Proposal`, `Monev`, dan `Laporan Akhir`, teks pengumuman Beranda Dosen, serta status periode aktif (hanya 1 periode aktif dalam satu waktu). |
| **Rubrik Penilaian** | `/admin/settings/rubrik-penilaian` | Kelola paket kriteria dan bobot persentase penilaian per tahap (`Proposal`, `Monev`, `Laporan Akhir`) dan jenis kegiatan (`Penelitian`, `Pengabdian`). Menyediakan ringkasan 6 paket, tambah/ubah/hapus/atur urutan baris kriteria, penjumlah bobot otomatis (wajib tepat `100%` agar dapat disimpan), serta tombol **Kembalikan Standar Baku** per paket. |
| **Beranda & Video Profil** | `/admin/settings/profile` | Pengaturan konten utama Beranda publik dan tautan video profil lembaga. |
| **Visi, Misi & Sasaran** | `/admin/settings/visi-misi` | Penyuntingan narasi Visi, Misi, Sasaran, dan Tujuan P3M PKTJ. |
| **Struktur Organisasi (SDM)** | `/admin/organization` | Kelola bagan/pengaturan SDM, tambah/ubah/hapus anggota struktur organisasi, atur urutan tampil, dan status aktif. |
| **Rencana Strategis** | `/admin/settings/renstra` | Penyuntingan halaman Renstra dan unggah berkas PDF Renstra. |
| **Roadmap Penelitian** | `/admin/settings/roadmap` | Penyuntingan halaman Roadmap Penelitian dan unggah berkas PDF Roadmap. |
| **Header, Footer & Kampus** | `/admin/settings/header-footer` | Pengaturan teks bilah atas, label menu navigasi, tautan Jurnal, menu ekstra opsional, alamat kampus, kontak, dan tautan footer Portal Publik. |

---

## 7. Pemberitahuan, Aturan Bisnis Utama, & Utilitas Sistem

### 7.1 Tujuh Pemicu Pemberitahuan Dalam Aplikasi
| No | Kejadian Pemicu | Penerima | Mekanisme |
| :---: | :--- | :--- | :--- |
| 1 | Dokumen baru terkirim (Proposal, Monev, atau Laporan Akhir) | Seluruh Admin aktif | Terkirim seketika saat Dosen mengirim dokumen. |
| 2 | Penilai ditugaskan pada suatu tahap | Penilai terkait | Terkirim seketika saat Admin menugaskan penilai. |
| 3 | Batas waktu penilaian tinggal 1–2 hari (H-2) | Penilai terkait | Penjadwalan harian otomatis (`p3m:dispatch-reminders`), maksimal 1 kali per batas waktu (`dedup_key`). |
| 4 | Penilaian selesai dikirim Penilai | Seluruh Admin aktif | Terkirim seketika saat Penilai mengirim penilaian final. |
| 5 | Keputusan final ditetapkan Admin (`Diterima`, `Revisi`, atau `Ditolak`) | Dosen pengusul | Terkirim seketika saat Admin menyimpan keputusan. |
| 6 | Batas waktu revisi tinggal 1–2 hari (H-2) | Dosen pengusul | Penjadwalan harian otomatis (`p3m:dispatch-reminders`), maksimal 1 kali per batas waktu (`dedup_key`). |
| 7 | Periode Monev atau Laporan Akhir dibuka | Dosen dengan kegiatan aktif | Terkirim saat Admin mengaktifkan periode yang jadwalnya terbuka hari ini dan dicek ulang secara harian tanpa duplikasi. |

### 7.2 Referensi Skema, Sumber Dana, & Kategori Belanja RAB
- **4 Sumber Pendanaan Baku:** `DIPA PKTJ`, `Kemdiktisaintek`, `Mitra Industri`, `Mandiri / Swadana`.
- **7 Skema Bawaan P3M PKTJ** *(dapat ditambah atau diubah melalui menu Skema & Periode Hibah)*:
  1. Penelitian Terapan Vokasi Keselamatan Transportasi (Plafon Rp 25.000.000)
  2. Penelitian Dosen Pemula (PDP) (Plafon Rp 15.000.000)
  3. Penelitian Unggulan Manajemen Rekayasa Lalu Lintas (Plafon Rp 25.000.000)
  4. Penelitian Kerjasama Industri Otomotif (Plafon Rp 25.000.000, wajib mitra)
  5. Pengabdian Kemitraan Masyarakat (PKM) (Plafon Rp 15.000.000, wajib mitra)
  6. Pemberdayaan Desa Binaan Vokasi Transportasi (Plafon Rp 15.000.000, wajib mitra)
  7. Sosialisasi & Edukasi Budaya Keselamatan Jalan (Plafon Rp 10.000.000)
- **6 Kategori Belanja RAB:** `Honorarium`, `Bahan Habis Pakai`, `Biaya Perjalanan`, `Biaya Sewa / Peralatan`, `Publikasi / HKI`, dan `Operasional & Lainnya`. Total RAB selalu dihitung ulang di server untuk mencegah selisih kalkulasi.

### 7.3 Sinkronisasi Otomatis ke Portal Publik
Ketika Admin menetapkan keputusan **Diterima** pada tahap **Laporan Akhir** (atau mengarsipkan kegiatan selesai), data kegiatan, laporan akhir, dan luaran terkait disinkronkan secara otomatis ke katalog Portal Publik (`Riset` atau `Pengabdian`) tanpa perlu entri ulang manual.

### 7.4 Perintah Utilitas & Penjadwalan Sistem (`routes/console.php`)
- `php artisan p3m:dispatch-reminders` — Menjalankan pengiriman pengingat tenggat H-2 (Penilai & Revisi Dosen) serta pemberitahuan pembukaan periode Monev/Laporan Akhir. Terjadwal otomatis setiap hari pukul `07:00`.
- `php artisan data:backup {filename?}` — Mencadangkan basis data MySQL ke folder `database/backups/`.
- `php artisan data:clear-dummy` — Mengosongkan data operasional contoh dengan membuat cadangan terlebih dahulu sambil mempertahankan akun master, 3 prodi PKTJ, dan pengaturan situs.
- `php artisan data:restore-dummy {filename?}` — Memulihkan kembali data contoh dari berkas cadangan SQL atau seeder bawaan.
