# Laporan Audit & Implementasi: Role Peneliti (Dosen) - Halaman Review Proposal (Sub Menu 1. Progres Proposal)

**Tanggal:** 11 November 2026  
**Modul:** Portal Dosen / Peneliti (SIM P3M PKTJ)  
**Halaman:** Review Proposal  
**Sub Menu:** 1. Progres Proposal  
**Dasar Kebutuhan:** Dokumen Kebutuhan Sistem P3M PKTJ, PRD.md (Poin 4.2 sub 2: Review Proposal), dan audit.md (Baris 367)

---

## 1. Ringkasan Kebutuhan & Hasil Wawancara Pengguna

Berdasarkan dokumen spesifikasi dan konfirmasi terarah bersama pengguna:
1. **Navigasi Halaman Mandiri**:
   - Disediakan grup menu khusus **"Review Proposal"** dengan sub-menu **"Progres Proposal"** pada sidebar SIM P3M (`layouts/dashboard.blade.php`).
   - Rute daftar pemantauan usulan: `GET /dosen/review-proposal/progres` (`route('dosen.proposals.progress')`).
   - Rute rincian pemantauan per usulan: `GET /dosen/review-proposal/progres/{proposal}` (`route('dosen.proposals.progress.show', $proposal)`).
2. **Pemenuhan 5 Tahapan Progres Usulan**:
   - `1.) Terkirim`: Usulan terkirim masuk ke sistem P3M PKTJ dan pemeriksaan kelengkapan berkas administrasi.
   - `2.) Proses Review`: Penilaian substansi dan rubrik terbobot oleh tim penilai/reviewer yang ditugaskan.
   - `3.) Revisi`: Rekomendasi perbaikan usulan berdasarkan catatan tim penilai beserta formulir unggah naskah perbaikan format PDF.
   - `4.) Diterima / Ditolak`: Penetapan keputusan hasil seleksi pendanaan oleh tim penilai dan pimpinan institusi.
   - `5.) Selesai`: Pelaksanaan kontrak kegiatan, penyerahan laporan kemajuan/akhir, dan pengarsipan.
3. **Alur Kerja Pengunggahan Naskah Revisi**:
   - Panel formulir unggah berkas revisi naskah proposal (format PDF, maksimal 10 MB) dan catatan penjelasan perbaikan dari pengusul tersedia langsung di halaman pemantauan usulan tahap 3 (Revisi).
   - Pengiriman berkas revisi otomatis mengembalikan usulan ke Tahap 2 (Proses Review) untuk dinilai kembali oleh tim penilai.
4. **Pemenuhan Ketentuan Peran Ganda**:
   - *"Proses pengajuan proposal dapat dipantau oleh yang mengajukan. Dosen PKTJ dapat menjadi reviewer proposal dan sebagai yang mengajukan proposal."*
   - Kartu informasi peran ganda ditampilkan di bagian atas halaman **hanya jika akun dosen tersebut memiliki peran Reviewer**.
   - Kartu memuat informasi penugasan review aktif dan tombol instan *"Beralih ke Portal Reviewer"*, memungkinkan dosen memantau usulan miliknya sekaligus menilai usulan dosen lain tanpa perlu berganti akun.

---

## 2. Rincian Teknis Implementasi

### A. Kontroler Baru: `App\Http\Controllers\Dosen\ProposalProgressController`
- `index(Request $request)`:
  - Mengambil data seluruh usulan milik dosen yang sedang masuk.
  - Menghitung statistik usulan untuk masing-masing dari 5 tahapan progres (`terkirim`, `proses_review`, `revisi`, `diterima_ditolak`, `selesai`).
  - Memfilter daftar usulan sesuai tab tahapan yang dipilih.
  - Memeriksa hak akses reviewer (`$user->isReviewer()`) dan menghitung jumlah penugasan review yang menanti telaah.
- `show(Proposal $proposal)`:
  - Memvalidasi otorisasi kepemilikan usulan (`user_id === Auth::id()`).
  - Memetakan status usulan ke nomor tahap aktif (1 s.d. 5).
  - Menyajikan riwayat catatan reviewer, berkas catatan koreksi, tautan unduh naskah proposal awal dan revisi, serta formulir pengunggahan naskah revisi jika status usulan berada pada tahap 'Revisi'.
- `uploadRevision(Request $request, Proposal $proposal)`:
  - Memvalidasi berkas naskah revisi (wajib format PDF, maksimal 10 MB) dan catatan penjelasan pengusul.
  - Menyimpan berkas ke direktori penyimpanan (`public/proposals_revisi`).
  - Memperbarui status usulan menjadi `sedang_direview` (kembali ke Tahap 2: Proses Review).

### B. Antarmuka Pengguna (Blade Views)
1. [`resources/views/dosen/proposals/progress/index.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/proposals/progress/index.blade.php):
   - Kartu Peran Ganda bersyarat (*Dual-Role Banner*) dengan tombol *"Beralih ke Portal Reviewer"*.
   - 5 kartu ringkasan statistik tahapan progres (Terkirim, Proses Review, Revisi, Keputusan, Selesai).
   - Bilah navigasi tab filter interaktif.
   - Tabel usulan responsif dengan lencana (*badge*) bertingkat 5 tahap dan tombol *"Pantau Progres"*.
2. [`resources/views/dosen/proposals/progress/show.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/proposals/progress/show.blade.php):
   - Stepper horizontal visual 5 tahap (centang hijau untuk tahap yang telah dilalui, ring biru untuk tahap aktif, dan abu-abu untuk tahap menunggu).
   - Panel khusus tahap 3 (Revisi) dengan catatan tim penilai dan formulir unggah berkas perbaikan proposal PDF langsung.
   - Kartu penetapan status tahap 4 (Diterima / Ditolak) dan tahap 5 (Selesai).
   - Kartu ringkasan identitas usulan, susunan tim, dan berkas naskah awal & revisi.
3. [`resources/views/layouts/dashboard.blade.php`](file:///c:/laragon/www/p3m/resources/views/layouts/dashboard.blade.php):
   - Penambahan kelompok menu `Review Proposal` dengan tautan `Progres Proposal` di bilah navigasi samping (*sidebar*).

---

## 3. Hasil Pengujian Fitur Otomatis

Seluruh skenario pengujian diimplementasikan pada [`tests/Feature/DosenProposalProgressTest.php`](file:///c:/laragon/www/p3m/tests/Feature/DosenProposalProgressTest.php):

| No | Kasus Pengujian | Hasil |
|:--:|---|:---:|
| 1 | Pengguna tanpa autentikasi dialihkan ke halaman masuk (*login*) | LULUS |
| 2 | Dosen dapat mengakses halaman indeks Progres Proposal (5 tahap) | LULUS |
| 3 | Dosen dengan peran ganda (*reviewer*) melihat kartu informasi peran dan tombol alih peran | LULUS |
| 4 | Dosen murni (*bukan reviewer*) tidak melihat kartu informasi peran ganda | LULUS |
| 5 | Filter tab tahapan (terkirim, proses review, revisi, diterima/ditolak, selesai) berfungsi presisi | LULUS |
| 6 | Dosen dapat melihat halaman detail progres usulan dengan visual stepper 5 tahap | LULUS |
| 7 | Isolasi data: dosen tidak dapat mengakses halaman pemantauan progres milik dosen lain (403 Forbidden) | LULUS |
| 8 | Dosen dapat mengunggah berkas revisi PDF saat usulan berstatus 'Revisi' dan status beralih ke 'sedang_direview' | LULUS |
| 9 | Unggah revisi ditolak jika status usulan bukan 'Revisi' | LULUS |
| 10 | Validasi penolakan unggah berkas selain PDF atau melebihi batas ukuran 10 MB | LULUS |

**Status Pengujian Keseluruhan Sistem:**
- `DosenProposalProgressTest`: 10/10 lulus (51 asersi)
- `DosenProposalTest`: 40/40 lulus (344 asersi)
- Total Keseluruhan Pengujian Sistem: **283 lulus dari 283 tes (1.647 asersi)**

---

## 4. Kepatuhan Standar Desain & Kebijakan Institusi
- **Sistem Spasial Grid 4px**: Seluruh elemen margin, padding, gap, dan tinggi komponen menggunakan kelipatan 4 pixel presisi.
- **Kebijakan Nol Emoji (*Strict Zero-Emoji*)**: 100% menggunakan ikon SVG minimalis kelipatan 4 (`w-4 h-4`, `w-5 h-5`).
- **Larangan Kata "Resmi"**: 0 kata "resmi" pada seluruh teks antarmuka dan kode program.
- **Larangan Jargon Komputer Rumit**: Menggunakan terminologi akademik formal yang komunikatif (usulan, tim penilai, naskah perbaikan, pendanaan).
- **Multi-Device Responsif**: Rapi di smartphone, tablet, laptop, dan layar monitor desktop.

