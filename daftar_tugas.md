# Daftar Tugas Penataan Ulang & Penyelarasan Aplikasi Website dan SIM P3M PKTJ

**Dokumen Acuan Utama:** `kebutuhan aplikasi.md` (hasil audit sinkronisasi 20 halaman `Kebutuhan Website P3M rev.pdf`)  
**Metode Pengerjaan:** Penataan ulang bertahap di tempat (*in-place evolution*) — dikerjakan **1 tugas per 1 tugas**, setiap tugas diakhiri pengujian otomatis lulus 100% sebelum lanjut ke tugas berikutnya.

---

## Ketentuan Baku (Wajib Dipatuhi di Setiap Tugas)

1. **Hanya 3 Program Studi PKTJ:** `D4 RSTJ` (Rekayasa Sistem Transportasi Jalan), `D4 TRO` (Teknologi Rekayasa Otomotif), dan `D3 TO` (Teknologi Otomotif).
2. **Responsif Multi-Perangkat & Grid 4 px:** Rapi pada ponsel, tablet, laptop, dan komputer kerja; tanpa gulir horizontal tak disengaja; area sentuh minimal 44x44 px; seluruh ukuran spasial kelipatan 4 px.
3. **Bebas Emoji & Bahasa Akademik Lugas:** Dilarang menggunakan emoji (gunakan ikon SVG minimalis kelipatan 4 px), patuhi seluruh larangan kata pada `AGENTS.md`, dan hindari jargon teknis komputer yang membingungkan dosen pada teks antarmuka.
4. **Pengaman Migrasi & Transisi:** Perubahan basis data bersifat menambah (*additive*) terlebih dahulu dan rute lama dialihkan aman selama transisi agar tidak merusak fitur yang sudah berjalan.
5. **Verifikasi Wajib Tiap Tugas Selesai:** Jalankan `php artisan test`, `npm run build` (bila ada perubahan tampilan), `vendor\bin\pint --test` pada berkas PHP yang disentuh, perbarui tanda `[x]` pada berkas ini, dan jalankan `python -m graphify update .`.

---

## Ringkasan Fondasi yang Sudah Terbangun & Dipertahankan

- [x] Otentikasi 1 pintu (`/login`) dan pengalih peran instan (`RoleSwitchController`) untuk akun multi-peran.
- [x] Basis data & 17 model inti (`Proposal`, `ProposalMember`, `ProposalBudget`, `ProposalMonev`, `ProposalFinalReport`, `ProposalReview`, `User`, `Prodi`, dll.) beserta 329 pengujian otomatis awal.
- [x] Panel CMS Admin untuk konten Portal Publik (Berita, Dokumen, Riset, Luaran, Kerjasama, Pengabdian, Visi Misi, Renstra, Roadmap, Struktur Organisasi, Pengaturan Header & Footer).
- [x] Standar skala penilaian baku `1, 2, 3, 5, 6, 7` (tanpa skor 4) dan rubrik berbobot dasar.

---

## Daftar Tugas Eksekusi (Kerjakan 1 per 1)

### Fase 1 — Fondasi Data, Aturan Bisnis, & Sinkronisasi Portal Publik

- [x] **Tugas 1.1 — Penyelarasan Skema, Sumber Dana, Tahun Anggaran, & RAB Otomatis**
  - Lengkapi pilihan `Skema / Sumber Dana` (beserta aturan luaran wajib & kewajiban mitra) dan pastikan `Tahun Anggaran` selalu tercatat secara dinamis sejak `Identitas Usulan`.
  - Hitung otomatis `total_anggaran` (`Usulan Biaya`) di server dari penjumlahan rincian RAB (`volume x harga_satuan`), dengan cadangan estimasi manual hanya saat draf belum memiliki item RAB.
  - Seragamkan 6 kategori belanja RAB pada `ProposalBudget` (`Honorarium`, `Bahan Habis Pakai`, `Biaya Perjalanan`, `Biaya Sewa / Peralatan`, `Publikasi / HKI`, dan `Operasional & Lainnya`) pada formulir, modal, dan ringkasan.
  - *Target Selesai:* Validasi, kalkulasi otomatis, dan uji fitur terkait lulus 100% (`335 passed`, `2034 assertions`).

- [x] **Tugas 1.2 — Proteksi Konflik Kepentingan, Penugasan Bertahap, & Fitur Tolak Penugasan Penilai**
  - Tambah kolom opsional pada `proposal_reviews` (`tahap_review` [`proposal`, `monev`, `laporan_akhir`], `alasan_penolakan`, `ditolak_review_at`).
  - Cegah Admin menugaskan dosen sebagai Penilai pada usulan yang ia ketuai atau ikuti sebagai anggota tim (`proposal_members`).
  - Tambah aksi **`Tolak Penugasan` (wajib isi alasan)** di sisi Penilai agar usulan otomatis kembali ke antrean `Belum Ditugaskan` dan alasan tercatat di sisi Admin.
  - *Target Selesai:* Penugasan berkonflik ditolak sistem, alur penolakan penugasan tercatat rapi, dan uji fitur lulus 100% (`342 passed`, `2114 assertions`).

- [x] **Tugas 1.3 — Sinkronisasi Otomatis Arsip SIM -> Portal Publik (Penelitian & Pengabdian)**
  - Perbaiki pengambilan nominal dana pada `Proposal::syncWithCommunityService()` agar memakai realisasi anggaran Laporan Akhir (`total_realisasi_anggaran` bila > 0) dengan cadangan `total_anggaran` RAB (bukan kolom usang).
  - Tambahkan `Proposal::syncWithResearch()`, `Proposal::syncWithResearchOutputs()`, dan `Proposal::syncToPublicPortal()` yang otomatis dijalankan saat Admin mengarsipkan/memulihkan/menetapkan status kegiatan maupun saat Penilai menerima Laporan Akhir (setara untuk Penelitian & Pengabdian).
  - *Target Selesai:* Kegiatan Penelitian maupun Pengabdian yang disinkronkan otomatis memperbarui grafik, daftar kegiatan, dan luaran di Portal Publik tanpa duplikasi; terverifikasi lewat uji fitur (`346 passed`, `2168 assertions`).

---

### Fase 2 — Penataan Ulang UI/UX Peran Peneliti (Ruang Kerja 3 Fase)

- [x] **Tugas 2.1 — Penyederhanaan Sidebar Peneliti (3 Menu) & Daftar `Usulan & Kegiatan Saya`**
  - Ringkas sidebar Peneliti (`layouts/dashboard.blade.php`) menjadi **3 menu utama**: `Beranda`, `Usulan & Kegiatan Saya` (daftar terpadu dengan filter `Semua / Penelitian / Pengabdian`, fase, tahun, pencarian), dan `Panduan & Templat` (`/dosen/panduan`).
  - Arahkan rute lama (`review-proposal/progres`, `review-proposal/revisi`, `monev`, `review-monev/progres`, `laporan-kegiatan`) secara aman ke halaman terpadu agar tidak ada tautan mati.
  - *Target Selesai:* Sidebar bersih 3 menu dengan lencana notifikasi akurat, responsif di seluruh perangkat, dan uji fitur lulus 100% (`350 passed`, `2220 assertions`).

- [x] **Tugas 2.2 — Ruang Kerja 1 Kegiatan dengan 3 Tab Fase (`Proposal`, `Monev`, `Laporan Kegiatan`)**
  - Tata ulang `dosen/proposals/show.blade.php` menjadi Ruang Kerja terpadu 3 tab fase (`1. Proposal`, `2. Monev`, `3. Laporan Kegiatan`).
  - Terapkan urutan status baku tanpa nomor lompat (`1..4` Proposal, `1..3` Monev, `1..4` Laporan), tampilkan hitung mundur tenggat revisi, tombol **Unduh Berkas Catatan Revisi Penilai**, serta form unggah revisi langsung di dalam tab fase terkait.
  - *Target Selesai:* Seluruh pemantauan progres, hasil nilai/catatan (sesuai aturan kunci selesai), dan unggah revisi berjalan mulus dari 1 ruang kerja (`356 passed`, `2263 assertions`).

- [x] **Tugas 2.3 — Ringkas Formulir Proposal (`8` -> `5` Langkah) + Simpan Draf & Kotak Centang Konfirmasi**
  - Padatkan formulir Proposal menjadi 5 langkah berurutan: (1) Identitas & Skema, (2) Anggota Tim *(ketua otomatis + pencarian dosen PKTJ auto-fill)*, (3) Berkas Proposal & Luaran Target, (4) RAB & Jadwal, (5) Mitra, Ringkasan & Kirim.
  - Ganti pilihan radio `Setuju / Tidak Setuju` menjadi **kotak centang pernyataan pertanggungjawaban** + 2 tombol eksplisit: `Simpan Draf` (bebas blokir validasi ketat) dan `Kirim Proposal`.
  - *Target Selesai:* Alur 5 langkah nyaman di ponsel hingga desktop, data draf tersimpan aman, uji fitur lulus (`360 passed`, `2272 assertions`).

- [x] **Tugas 2.4 — Penyeragaman Formulir Monev (`3` -> `2` Langkah) untuk Penelitian & Pengabdian**
  - Ringkas formulir Monev menjadi 2 langkah: (1) Verifikasi Identitas *(terisi otomatis dari Proposal)* + 7 Pertanyaan Pilihan Ganda terstandar + 7 Esai Kesesuaian + Unggah Bukti Luaran opsional, (2) Ringkasan & Kirim Monev.
  - Samakan mekanisme Monev untuk Penelitian dan Pengabdian, serta ganti radio `Setuju / Tidak Setuju` dengan kotak centang + `Simpan Draf` / `Kirim Monev`.
  - *Target Selesai:* Alur Monev Penelitian & Pengabdian 100% seragam dan tersambung ke Penilai; uji fitur lulus (`363 passed`, `2290 assertions`).

- [x] **Tugas 2.5 — Ringkas Formulir Laporan Kegiatan (`6` -> `4` Langkah) dengan Pewarisan Data Proposal**
  - Ringkas formulir Laporan Akhir menjadi 4 langkah: (1) Verifikasi Identitas *(+ Abstrak)* & Pemutakhiran Anggota, (2) Berkas Laporan Akhir & Bukti Luaran Terealisasi, (3) Realisasi Anggaran 100% *(dengan tampilan pembanding RAB awal)*, (4) Ringkasan & Kirim Laporan.
  - Bersihkan seluruh label agar dinamis mengikuti jenis kegiatan (`Penelitian` / `Pengabdian`), gunakan kotak centang + `Simpan Draf` / `Kirim Laporan`.
  - *Target Selesai:* Data Proposal otomatis terwarisi, realisasi terbanding jelas dengan RAB awal, uji fitur lulus (`366 passed`, `2311 assertions`).

---

### Fase 3 — Penataan Ulang UI/UX Peran Penilai (*Split-View*)

- [x] **Tugas 3.1 — Daftar Penugasan Terpadu & Modal Konfirmasi Kesediaan (`Setujui / Tolak`)**
  - Tata ulang `reviewer/dashboard` menjadi `Daftar Penugasan` terpadu dengan filter Bidang (`Penelitian / Pengabdian`), Tahap (`Proposal / Monev / Laporan`), dan Status (`Menunggu Konfirmasi / Sedang Dinilai / Selesai`).
  - Jadikan konfirmasi kesediaan berupa modal/kartu cepat langsung dari daftar dengan tombol `Setujui Penugasan` dan `Tolak Penugasan` *(wajib isi alasan)*.
  - *Target Selesai:* Penilai tidak perlu memilih cabang menu ganda; konfirmasi dan penolakan bekerja lancar dan teruji (`370 passed`, `2341 assertions`).

- [x] **Tugas 3.2 — Lembar Penilaian Layar Terbelah (*Split-View*) untuk Proposal, Monev, & Laporan**
  - Ubah 3 layar penilaian (`Proposal`, `Monev`, `Laporan Akhir`) ke tata letak **Layar Terbelah** (desktop: kiri pratinjau PDF atau 14 jawaban Monev, kanan borang rubrik skor `1, 2, 3, 5, 6, 7` dengan hitung otomatis + `Komentar Penilai` wajib + unggah catatan revisi & rekomendasi tegas + kotak centang & tombol `Simpan Draf` / `Kirim Penilaian`).
  - Lengkapi seluruh rubrik Pengabdian (Proposal 6 kriteria + Komentar, Monev 7 kriteria, Laporan 4 kriteria) dan bersihkan sisa teks salah salin-tempel.
  - *Target Selesai:* Ketiga lembar penilaian seragam, responsif di seluruh perangkat, bebas rekomendasi bentrok, dan lolos uji fitur (`374 passed`, `2400 assertions`).

---

### Fase 4 — Konsolidasi Meja Kerja Admin & Perapian Portal Publik

- [x] **Tugas 4.1 — Penyatuan Meja Kerja `Pengelolaan Usulan & Penugasan` Admin**
  - Satukan pengalaman pengelolaan usulan Penelitian & Pengabdian ke 1 ruang kerja terpadu dengan pengalih bidang (`Semua / Penelitian / Pengabdian`), filter jenis berkas (`Proposal / Monev / Laporan`), dan 4 tab kerja (`Semua Masuk`, `Belum Ditugaskan`, `Sedang Ditugaskan`, `Arsip + Cetak Rekapitulasi`).
  - Tampilkan usia antrean pada `Belum Ditugaskan`, tampilkan riwayat penolakan penilai bila ada, dan pensiunkan tampilan lama `AdminProposalController` yang tumpang tindih.
  - *Target Selesai:* Admin mengelola seluruh usulan & penugasan bertahap dari 1 meja kerja bersih; uji fitur lulus (`377 passed`, `2423 assertions`).

- [x] **Tugas 4.2 — Kelengkapan Profil Dosen pada Menu `Pengguna & Peran` Admin**
  - Pastikan menu `Pengguna & Peran` menyediakan tambah/ubah profil dosen lengkap (NIDN, NIP/NIK, Jabatan Fungsional, Prodi `D4 RSTJ`/`D4 TRO`/`D3 TO`, status aktif) di samping tabel kotak centang multi-peran (`Admin`, `Penilai`, `Peneliti`).
  - Pastikan data profil dosen terhubung konsisten ke `Profil Peneliti` Portal Publik dan pencarian `Anggota Internal` Peneliti.
  - *Target Selesai:* Seluruh data personil dosen dikelola dari 1 pintu Admin dan teruji (`379 passed`, `2468 assertions`).

- [x] **Tugas 4.3 — Perapian Navigasi Portal Publik, Simetri `Riset`/`Pengabdian`, & `Pusat Dokumen`**
  - Rapikan bilah navigasi publik menjadi **5 menu utama** (`Beranda`, `Profil`, `Riset`, `Pengabdian`, `Pusat Dokumen`) + tautan `Jurnal` + tombol aksi **`Masuk SIM P3M`**.
  - Samakan struktur sub-menu `Riset` dan `Pengabdian` (`Kegiatan & Statistik`, `Luaran` 3 tab + ringkasan dampak masyarakat untuk Pengabdian, `Kerjasama`).
  - Gabungkan `Renstra`, `Roadmap`, `Panduan/Pedoman`, dan `SOP` ke halaman **Pusat Dokumen** bertab dengan pencarian dan pratinjau PDF di layar (pertahankan rute lama sebagai pengalihan ke tab terkait).
  - *Target Selesai:* Portal publik ramping, simetris, bebas penomoran ganda, responsif, dan seluruh uji halaman publik lulus (`383 passed`, `2502 assertions`).

---

### Fase 5 — Pembersihan & Verifikasi Menyeluruh

- [x] **Tugas 5.1 — Pembersihan Berkas Tampilan & Rute Usang**
  - Hapus berkas view Blade, kontroler duplikat, dan kode tak terpakai setelah seluruh transisi fase 1–4 stabil.
  - *Target Selesai:* Basis kode bersih tanpa file yatim maupun duplikasi logika (`383 passed`, `2502 assertions`).

- [x] **Tugas 5.2 — Audit Akhir & Verifikasi Penuh**
  - Jalankan verifikasi menyeluruh: `php artisan test` (lulus 100%), `npm run build`, `vendor\bin\pint --test`, pemindaian bebas emoji / kata terlarang / grid 4 px, pembaruan `audit.md`, dan `python -m graphify update .`.
  - *Target Selesai:* Seluruh rangkaian pengujian dan standar mutu lulus bersih (`383 passed`, `2502 assertions`; laporan audit pada `docs/audit/2026-12-15-audit-akhir-fase-1-5.md`).

---

### Fase 6 — Penyelarasan Acuan Terbaru Kanit IT (`Flow Aplikasi SI P3M PKTJ.docx`)

*Catatan cakupan: Fase 6 hanya mencakup peningkatan yang dapat dibangun langsung secara mandiri di dalam aplikasi. Integrasi dengan sistem/layanan luar tidak dicantumkan pada rencana ini.*

- [x] **Tugas 6.1 — Antrean `Menunggu Keputusan` Admin & Pemisahan Rekomendasi Penilai**
  - Pisahkan hasil penilaian Penilai dari keputusan final kegiatan: setelah Penilai mengirim skor dan rekomendasi, berkas masuk ke antrean `Menunggu Keputusan` di Meja Kerja Admin yang menampilkan rangkuman nilai serta rekomendasi seluruh Penilai (1 atau 2 penilai).
  - Tambahkan penanda warna merah pada antrean `Sedang Ditugaskan` bila melewati batas waktu penilaian, serta aksi penetapan keputusan final Admin (`Diterima`, `Revisi` beserta batas waktu revisi, atau `Ditolak`) dengan tetap mempertahankan fitur `Tolak Penugasan` (wajib alasan) di sisi Penilai.
  - *Target Selesai:* Pola 4 langkah seragam (*Pengiriman -> Penugasan -> Penilaian -> Keputusan Admin*) berjalan mulus pada Proposal, Monev, dan Laporan Akhir; seluruh uji fitur lulus 100% (`387 passed`, `2555 assertions`).

- [x] **Tugas 6.2 — Pengaturan Skema, Plafon Dana, & Periode Hibah Dinamis oleh Admin**
  - Sediakan menu pengelolaan `Skema & Periode` di Pengaturan Admin untuk menambah dan mengubah skema hibah (plafon anggaran, luaran wajib, syarat mitra) serta jadwal buka-tutup tahap `Proposal`, `Monev`, dan `Laporan Akhir`.
  - Tampilkan pengumuman periode hibah yang sedang dibuka pada Beranda Dosen, aktifkan/kunci tombol pengajuan sesuai jadwal periode, dan tampilkan peringatan otomatis bila total RAB usulan melebihi plafon skema.
  - *Target Selesai:* Skema dan jadwal periode dikelola penuh dari panel Admin dengan tetap menjaga kompatibilitas data usulan yang sudah ada; uji fitur lulus 100% (`392 passed`, `2595 assertions`).

- [x] **Tugas 6.3 — Pemindahan Rekening Bank ke Profil Dosen & Halaman Pendukung Peran**
  - Pindahkan pengelolaan data rekening bank dosen (`nama bank`, `nomor rekening`, `nama pemilik`) ke halaman `Profil Dosen` agar cukup diisi sekali dan tidak diulang pada setiap pengajuan proposal.
  - Lengkapi tampilan pendukung sesuai acuan Kanit IT: tombol aksi cepat kontekstual pada kartu kegiatan Beranda Dosen, halaman `Publikasi Saya` untuk Dosen, menu/tampilan `Riwayat Review` untuk Penilai, serta halaman `Laporan & Statistik` khusus Admin.
  - *Target Selesai:* Data rekening tersimpan terpusat di profil dosen, seluruh halaman pendukung peran terhubung konsisten dan responsif di semua perangkat; uji fitur lulus 100% (`397 passed`, `2630 assertions`).

- [x] **Tugas 6.4 — Notifikasi Dalam Aplikasi & Pengingat Tenggat H-2 Otomatis**
  - Bangun pusat pemberitahuan di dalam aplikasi untuk 7 kejadian utama: dokumen baru terkirim (Admin), penilai ditugaskan (Penilai), batas waktu penilaian tinggal 2 hari (Penilai), penilaian selesai (Admin), keputusan ditetapkan (Dosen), batas waktu revisi tinggal 2 hari (Dosen), dan periode Monev atau Laporan Akhir dibuka (Dosen dengan kegiatan aktif).
  - Tambahkan tugas penjadwalan harian otomatis untuk menerbitkan pengingat H-2 tanpa duplikasi pemberitahuan.
  - *Target Selesai:* Seluruh 7 pemicu pemberitahuan tampil akurat dengan penanda belum dibaca dan terverifikasi lewat uji otomatis (`401 passed`, `2658 assertions`).

- [x] **Tugas 6.5 — Pengaturan Rubrik Penilaian Dinamis oleh Admin & Verifikasi Akhir Fase 6**
  - Sediakan menu `Rubrik Penilaian` di Pengaturan Admin untuk mengelola kriteria dan bobot (wajib berjumlah 100%) per tahap (`Proposal`, `Monev`, `Laporan Akhir`) dan jenis kegiatan (`Penelitian`, `Pengabdian`), dengan data awal lengkap mengikuti rubrik Penelitian dan Pengabdian saat ini.
  - Pastikan lembar penilaian layar terbelah membaca rubrik dinamis dengan aman tanpa mengubah riwayat skor penilaian yang sudah selesai, lalu jalankan verifikasi akhir penuh (`php artisan test`, `npm run build`, `vendor\bin\pint --test`, pemindaian grid 4 px / bebas emoji / kata terlarang, pembaruan laporan audit, dan `python -m graphify update .`).
  - *Target Selesai:* Rubrik penilaian dapat dikelola mandiri oleh Admin dan seluruh rangkaian verifikasi akhir lulus bersih (`406 passed`, `2706 assertions`; laporan audit pada `docs/audit/2026-12-17-audit-akhir-fase-6.md`).
