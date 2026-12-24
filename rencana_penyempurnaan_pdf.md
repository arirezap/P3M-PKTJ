# Rencana Penyempurnaan Penuh Sesuai Dokumen `Kebutuhan Website P3M rev.pdf` (20 Halaman)

Dokumen ini merinci rencana pengerjaan untuk menutup **5 butir parsial terakhir** antara aplikasi saat ini ([app_flow.md](app_flow.md)) dengan acuan kebutuhan dasar pada [Kebutuhan Website P3M rev.pdf](Kebutuhan%20Website%20P3M%20rev.pdf) (Hal. 1–20) dan [kebutuhan aplikasi.md](kebutuhan%20aplikasi.md).

Target akhir: **100% pemenuhan fungsional terhadap seluruh 20 halaman PDF** tanpa merusak kompatibilitas data eksisting maupun seluruh 406 pengujian otomatis yang sudah lulus.

---

## Ringkasan 5 Butir Pekerjaan (Dibagi Menjadi 2 Tugas Berurutan)

| Tugas | Cakupan | Acuan Halaman PDF | Status |
| :--- | :--- | :--- | :--- |
| **Tugas 7.1** | Penyempurnaan Formulir Laporan Akhir Peneliti: Unggah Berkas & Status Capaian Luaran, Ubah Langsung Daftar Anggota Tim, Keterangan Nama Berkas Laporan, serta Tambah Baris Realisasi Anggaran | `SI Peneliti` Hal. 9 & 13 | `[x]` Selesai (`410 passed`, `2732 assertions`) |
| **Tugas 7.2** | Penyempurnaan Tahap `Permintaan` Penilai: Tampilan Lengkap 3 Tanggal Jadwal Penilaian & Penguncian Lembar Penilaian Sebelum Persetujuan Kesediaan | `SI Reviewer` Hal. 15–19 | `[x]` Selesai (`413 passed`, `2767 assertions`) |

---

## Tugas 7.1 — Penyempurnaan Formulir Laporan Akhir Peneliti (PDF Hal. 9 & 13)

### A. Arsitektur Basis Data & Model
1. **Migrasi Additive Baru:** `database/migrations/2026_12_18_100000_add_report_attribute_columns_to_proposal_final_reports_table.php`
   - Menambahkan kolom opsional `nama_berkas_laporan` (`string(255)`, nullable) pada tabel `proposal_final_reports` untuk menyimpan *keterangan nama berkas laporan* (selaras dengan `nama_berkas_proposal` pada Proposal).
   - Kolom `capaian_luaran` (`json/array`) dan `rincian_realisasi` (`json/array`) yang sudah ada diperkaya strukturnya secara kompatibel mundur:
     - `capaian_luaran['items']`: daftar baris luaran dinamis berisi `jenis` (`Jurnal Nasional`, `Jurnal Internasional`, `HKI`, `Produk/Jasa`), `keterangan`, `status_capaian` (`rencana`, `proses`, `tercapai`), `tautan` (URL/DOI opsional), dan `file_bukti` (path berkas unggahan PDF/ZIP/RAR maks 20 MB), sambil tetap menjaga kunci lama (`jurnal`, `hki`, `prosiding`, `produk`) agar tidak merusak data atau tampilan riwayat lama.
     - `rincian_realisasi`: tetap menampung baris pembanding dari RAB Proposal sekaligus menerima baris belanja tambahan (`is_tambahan: true`, `tahun_ke`, `kategori`, `uraian`, `detail_item`, `biaya_satuan`, `realisasi`, `keterangan`).
2. **Pembaruan Model:** [ProposalFinalReport.php](app/Models/ProposalFinalReport.php)
   - Menambahkan `nama_berkas_laporan` ke `$fillable`.
   - Menambahkan helper `normalizedLuaranItems(Proposal $proposal): array` yang mewarisi target luaran dari `$proposal->luaran_target` secara otomatis jika belum pernah disimpan, lalu menggabungkannya dengan status capaian dan berkas bukti yang diunggah dosen.

### B. Rute & Kontroler
- **Pembaruan Kontroler:** [FinalReportController.php](app/Http/Controllers/Dosen/FinalReportController.php)
  - **`create()`:** Memuat daftar direktori dosen internal PKTJ (`User::where(...)`) dan daftar 3 Prodi (`D4 RSTJ`, `D4 TRO`, `D3 TO`) untuk kebutuhan tambah/ubah anggota bila dosen mengaktifkan saklar perubahan anggota.
  - **`store()`:**
    - Memvalidasi dan menyimpan `nama_berkas_laporan` (opsional, maks 255 karakter).
    - Memvalidasi dan menyimpan daftar `luaran_items.*` beserta berkas bukti unggahan (`luaran_files.*`, format `pdf,zip,rar`, maks `20480` KB / 20 MB) ke disk `public` folder `final_reports_outputs`, tetap menjaga berkas lama jika dosen hanya menyunting teks tanpa mengunggah ulang.
    - Jika saklar `ada_perubahan_anggota` dicentang, memvalidasi daftar `members.*` (3 kategori baku: *Dosen Internal*, *Dosen Eksternal*, *Taruna/Mahasiswa*) dan menyinkronkannya ke tabel `proposal_members` dalam transaksi basis data, sembari tetap menyimpan ringkasan teks pada `perubahan_anggota`.
    - Menerima baris baru pada `realisasi.*` (baik baris warisan RAB awal maupun baris tambahan baru) dan menghitung ulang `total_realisasi_anggaran` di server secara akurat.

### C. Alur Antarmuka Pengguna (UI/UX)
- **Pembaruan Formulir 4 Langkah:** [create.blade.php](resources/views/dosen/final-reports/create.blade.php)
  - **Langkah 1 (`Identitas & Anggota`):**
    - Menampilkan daftar anggota dari Proposal sebagai tampilan awal yang bersih.
    - Menambahkan kotak centang/tombol **`Terdapat perubahan anggota tim`** yang saat diaktifkan membuka editor baris anggota terstruktur (Dosen Internal lewat pencarian direktori PKTJ, Dosen Eksternal, dan Taruna/Mahasiswa dengan pilihan prodi terkunci `D4 RSTJ`, `D4 TRO`, `D3 TO`).
  - **Langkah 2 (`Berkas & Luaran`):**
    - Menambahkan isian **`Keterangan / Nama Berkas Laporan`** di atas unggah PDF Laporan Akhir.
    - Mengubah bagian target luaran menjadi daftar interaktif yang mewarisi target luaran dari Proposal: setiap baris memiliki pilihan `Jenis Luaran` (`Jurnal Nasional`, `Jurnal Internasional`, `HKI`, `Produk/Jasa`), `Status Capaian` (`Dalam Proses`, `Tercapai`, `Belum Tercapai`), `Keterangan / Nomor / Tautan`, dan **input unggah berkas hasil luaran** (PDF/ZIP/RAR maks 20 MB) lengkap dengan tautan unduh bila berkas sudah tersimpan, plus tombol **`Tambah Luaran`** jika ada luaran tambahan.
  - **Langkah 3 (`Realisasi Anggaran`):**
    - Mempertahankan tabel pembanding langsung *RAB Awal vs Realisasi* serta menambahkan tombol **`Tambah Pos Realisasi`** (memilih kategori belanja RAB, tahun ke-, uraian, biaya satuan, nilai realisasi, dan keterangan nota) dengan kalkulasi total dan persentase serapan otomatis.
- **Pembaruan Tampilan Detail & Panel Penilai:**
  - [tab-laporan.blade.php](resources/views/dosen/proposals/partials/tab-laporan.blade.php) & [show.blade.php](resources/views/dosen/final-reports/show.blade.php): menampilkan nama berkas laporan, daftar capaian luaran beserta tautan unduh berkas bukti luaran, dan rincian realisasi lengkap.
  - [final-report.blade.php](resources/views/reviewer/reviews/final-report.blade.php): menampilkan berkas bukti hasil luaran di panel kiri (tab *Ringkasan & Realisasi*) agar Penilai dapat langsung memeriksa bukti luaran saat menilai kriteria *Realisasi Capaian Luaran Definitif*.

### D. Skenario Pengujian (Tugas 7.1)
- Uji fitur baru `tests/Feature/DosenFinalReportPdfComplianceTest.php`:
  1. Dosen menyimpan `nama_berkas_laporan` serta mengunggah berkas bukti hasil luaran (`PDF/ZIP`) per item luaran beserta status capaiannya, dan berkas tersebut tampil di halaman detail Dosen serta panel kiri Penilai.
  2. Dosen mengaktifkan perubahan anggota pada Laporan Akhir (menambah Dosen Eksternal / Taruna dan mengubah daftar anggota) dan perubahan tersimpan rapi di `proposal_members`.
  3. Dosen menambahkan pos realisasi baru di luar RAB awal dan `total_realisasi_anggaran` dihitung ulang secara akurat di server.
  4. Validasi menolak berkas bukti luaran di luar format `pdf/zip/rar` atau melebihi 20 MB.

---

## Tugas 7.2 — Penyempurnaan Tahap `Permintaan` Penilai (PDF Hal. 15–19)

### A. Aturan Bisnis & Kontroler
- **Pembaruan Kontroler Penilai:** [ProposalReviewController.php](app/Http/Controllers/Reviewer/ProposalReviewController.php)
  - Pada `update()`, `monevUpdate()`, dan `finalReportUpdate()`:
    - Menambahkan penjagaan tegas apabila `$review->disetujui_review_at === null` (penugasan masih berstatus *Menunggu Konfirmasi*): menolak penyimpanan draf maupun pengiriman nilai dan mengarahkan kembali ke halaman penugasan dengan pesan jelas agar Penilai menekan **`Setujui Penugasan`** terlebih dahulu (atau **`Tolak Penugasan`** bila berhalangan / ada konflik kepentingan).
    - Tetap mengizinkan Penilai membaca metadata usulan serta pratinjau/tautan berkas dokumen pada tahap *Permintaan* agar Penilai dapat memeriksa potensi konflik kepentingan sebelum menyetujui.

### B. Alur Antarmuka Pengguna (UI/UX)
- **Pembaruan Kartu Header & Permintaan:** [split-header.blade.php](resources/views/reviewer/reviews/partials/split-header.blade.php)
  - Melengkapi ringkasan jadwal penilaian menjadi **3 tanggal lengkap** sesuai PDF Hal. 15–19:
    1. **Tanggal Penugasan Admin** (`created_at`)
    2. **Tanggal Respon Penilai** (`disetujui_review_at` atau `ditolak_review_at`, tampil `Menunggu Respon` jika belum dijawab)
    3. **Batas Waktu Penilaian** (`batas_waktu_review`)
  - Pada kartu `Konfirmasi Kesediaan Menilai` (saat `disetujui_review_at === null`), menyertakan kotak centang pernyataan kesediaan objektif (`persetujuan_komitmen`) yang mengaktifkan tombol **`Setujui Penugasan`**, berdampingan dengan tombol **`Tolak Penugasan`** (wajib alasan minimal 10 karakter) serta tautan cepat membuka berkas usulan/monev/laporan untuk pengecekan awal.
- **Pembaruan 3 Layar Penilaian Penilai:**
  - [show.blade.php](resources/views/reviewer/reviews/show.blade.php)
  - [monev.blade.php](resources/views/reviewer/reviews/monev.blade.php)
  - [final-report.blade.php](resources/views/reviewer/reviews/final-report.blade.php)
  - Menyembunyikan/mengunci panel borang rubrik penilaian selama `$review->disetujui_review_at === null` (hanya menampilkan kartu `Permintaan` + ringkasan dokumen untuk pengecekan konflik kepentingan), dan langsung membuka penuh tampilan layar terbelah begitu Penilai menyetujui penugasan.

### C. Skenario Pengujian (Tugas 7.2)
- Uji fitur baru `tests/Feature/ReviewerRequestStageComplianceTest.php`:
  1. Penugasan baru (`disetujui_review_at === null`) menampilkan lengkap 3 tanggal jadwal (*Tanggal Penugasan Admin*, *Tanggal Respon Penilai*, *Batas Waktu Penilaian*), kartu konfirmasi dengan kotak centang kesediaan, dan mengunci formulir penilaian sebelum disetujui.
  2. Upaya mengirim skor (`PUT`) sebelum menyetujui penugasan ditolak dan diarahkan kembali dengan pesan peringatan pada ketiga tahap (`Proposal`, `Monev`, `Laporan Akhir`).
  3. Setelah Penilai mencentang kotak persetujuan dan mengirim `POST agree`, tanggal respon tercatat dan layar terbelah rubrik penilaian langsung terbuka penuh untuk penilaian.
  4. Verifikasi kompatibilitas seluruh uji fitur lama (`ReviewerReviewTest`, `ReviewerSplitViewAssessmentTest`, `AdminDecisionQueueTest`, dll.).

---

## Standar Mutu & Verifikasi Penutup (Wajib Setiap Tugas)

Setiap tugas di atas mengikuti aturan kerja [AGENTS.md](AGENTS.md) dan [design.md](design.md):
1. **Standar Antarmuka:** Grid kelipatan 4 px murni (tanpa kelas setengah langkah atau piksel ganjil), target sentuh minimal `44x44px`, responsif dari ponsel hingga desktop tanpa gulir horizontal, bebas emoji, bebas jargon teknis membingungkan, bebas kata terlarang, tanpa eyebrow pill AI-slop, dan hanya 3 prodi PKTJ (`D4 RSTJ`, `D4 TRO`, `D3 TO`).
2. **Verifikasi Otomatis Penuh:**
   - Menjalankan uji fitur baru dan `php artisan test` secara menyeluruh (wajib lulus 100%).
   - Menjalankan `vendor\bin\pint --test` pada seluruh berkas PHP.
   - Menjalankan `npm run build` untuk memastikan kompilasi aset bersih.
   - Memperbarui [app_flow.md](app_flow.md) bila ada tambahan alur/kolom, mencatat progres pada [daftar_tugas.md](daftar_tugas.md), dan mengeksekusi `python -m graphify update .`.
