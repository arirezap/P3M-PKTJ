# Laporan Audit & Implementasi: Role Peneliti (Dosen) - Halaman Review Monev (Sub Menu 1. Progres Monev)

**Tanggal:** 14 November 2026  
**Modul:** Portal Dosen / Peneliti, Portal Reviewer, dan CMS Admin P3M  
**Halaman:** Review Monev  
**Sub Menu:** 1. Progres Monev (Sub Menu Tunggal)  
**Dasar Kebutuhan:** `Kebutuhan Website P3M rev.xlsx`, `PRD.md` (Poin 4.4 Review Monev), dan `audit.md`

---

## 1. Ringkasan Kebutuhan & Keputusan Klarifikasi Pengguna

Berdasarkan dokumen spesifikasi kebutuhan (`Kebutuhan Website P3M rev.xlsx` dan `PRD.md`):
- **Struktur Menu**: `Review Monev` hanya memiliki **1 submenu**, yaitu **`1. Progres Monev`**.
- **Isi Tampilan (3 Tahap)**:
  1. `1.) Terkirim`
  2. `2.) Proses Penilaian`
  3. `3.) Selesai`
- **Pemenuhan**:
  - Proses pengiriman Monev dapat dipantau langsung oleh pengusul.
  - Dosen PKTJ dapat menjadi penilai untuk menentukan status Monev yang diserahkan.
  - Nilai hasil Monev dan catatan penilai baru muncul apabila proses penilaian telah mencapai tahap **Selesai**.

Berdasarkan wawancara klarifikasi terstruktur (`ask_question`) sebelum implementasi:
1. **Pemicu Perubahan Status ke `2.) Proses Penilaian`**: Berpindah otomatis dari `terkirim` / `diajukan` ke `proses_penilaian` saat Admin P3M menugaskan reviewer pada usulan yang sudah mengirim Monev, dan bertahan di `proses_penilaian` jika reviewer memilih *Tunda Penyerahan* (`tidak_setuju`).
2. **Penanganan Laporan Monev Berstatus Draf (`draft`)**: Halaman `1. Progres Monev` hanya menampilkan laporan Monev yang sudah dikirim (`terkirim`, `proses_penilaian`, `selesai` / `dinilai`), dilengkapi banner pengingat apabila masih terdapat draf Monev yang belum diselesaikan/dikirim.
3. **Kunci Nilai & Akses Peran Ganda PKTJ**: Nilai hasil Monev (`total_skor_monev`) dan catatan penilai (`catatan_reviewer`) terkunci penuh pada tahap `1.) Terkirim` dan `2.) Proses Penilaian`, dan hanya ditampilkan setelah status mencapai **`3.) Selesai`**. Halaman `1. Progres Monev` juga menyertakan kartu akses peran ganda Dosen PKTJ sebagai penilai Monev menuju Portal Reviewer.

---

## 2. Rincian Perubahan Teknis

### A. Portal Peneliti (Dosen)
- [`routes/web.php`](file:///c:/laragon/www/p3m/routes/web.php): Menambahkan rute `dosen.monev.progress` (`GET /dosen/review-monev/progres`) dan `dosen.monev.progress.show` (`GET /dosen/review-monev/progres/{proposal}`).
- [`resources/views/layouts/dashboard.blade.php`](file:///c:/laragon/www/p3m/resources/views/layouts/dashboard.blade.php): Menambahkan kelompok menu `Review Monev` dengan submenu tunggal `1. Progres Monev` dan badge jumlah laporan yang sedang berjalan, serta memperketat kondisi sorot menu `1. Identitas Laporan Monev` agar tidak bertumpukan.
- [`app/Http/Controllers/Dosen/MonevProgressController.php`](file:///c:/laragon/www/p3m/app/Http/Controllers/Dosen/MonevProgressController.php): Kontroler terdedikasi berisi pemetaan seragam 3 tahapan (`resolveStage()`, `stageLabel()`, `STAGE_STATUSES`), filter tab/jenis/pencarian, hitung draf untuk banner pengingat, deteksi peran ganda `isReviewer()`, otorisasi kepemilikan usulan (`403`), serta penguncian nilai dan catatan hingga tahap `3.) Selesai`.
- [`resources/views/dosen/monev/progress/index.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/progress/index.blade.php) & [`resources/views/dosen/monev/progress/show.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/progress/show.blade.php): Tampilan responsif lintas perangkat (kartu bertumpuk pada mobile dan tabel pada tablet/desktop, target sentuh `min-h-[44px]`, kelipatan grid 4px, nol emoji, nol kata terlarang, tanpa eyebrow pill di atas heading).
- [`resources/views/dosen/monev/show.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/show.blade.php) & [`resources/views/dosen/monev/index.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/index.blade.php): Menyelaraskan penguncian skor/catatan hanya pada tahap `3.) Selesai` dan dukungan status `proses_penilaian` beserta tautan pintas ke halaman `1. Progres Monev`.

### B. Sinkronisasi Model, CMS Admin & Portal Reviewer
- [`app/Models/ProposalMonev.php`](file:///c:/laragon/www/p3m/app/Models/ProposalMonev.php) & [`app/Models/User.php`](file:///c:/laragon/www/p3m/app/Models/User.php): Menambahkan konstanta `PENDING_ASSESSMENT_STATUSES`, metode `startAssessmentIfSubmitted()`, dan scope `scopeActiveReviewers()` yang mencakup dosen multi-peran (`roles` JSON berisi `'reviewer'`).
- [`app/Http/Controllers/Admin/ResearchProposalController.php`](file:///c:/laragon/www/p3m/app/Http/Controllers/Admin/ResearchProposalController.php), [`app/Http/Controllers/Admin/CommunityServiceProposalController.php`](file:///c:/laragon/www/p3m/app/Http/Controllers/Admin/CommunityServiceProposalController.php), & [`app/Http/Controllers/Admin/ProposalController.php`](file:///c:/laragon/www/p3m/app/Http/Controllers/Admin/ProposalController.php):
  - Memperluas pilihan penilai pada `User::activeReviewers()`.
  - Memicu `startAssessmentIfSubmitted()` ketika admin menugaskan penilai pada usulan yang sudah mengirim Monev, tanpa menurunkan status usulan tahap lanjut (`diterima`, `pelaksanaan`, `archive`).
  - Memperluas filter antrean `sedang_ditugaskan` mencakup `terkirim` dan `proses_penilaian`.
- [`resources/views/admin/penelitian/index.blade.php`](file:///c:/laragon/www/p3m/resources/views/admin/penelitian/index.blade.php), [`resources/views/admin/pengabdian/index.blade.php`](file:///c:/laragon/www/p3m/resources/views/admin/pengabdian/index.blade.php), & [`resources/views/admin/proposals/print.blade.php`](file:///c:/laragon/www/p3m/resources/views/admin/proposals/print.blade.php): Menyinkronkan label tahapan `status_monev`, tautan `file_bukti_luaran`, skor evaluasi, dan `catatan_reviewer`.
- [`app/Http/Controllers/Reviewer/ProposalReviewController.php`](file:///c:/laragon/www/p3m/app/Http/Controllers/Reviewer/ProposalReviewController.php), [`app/Http/Controllers/Reviewer/DashboardController.php`](file:///c:/laragon/www/p3m/app/Http/Controllers/Reviewer/DashboardController.php), [`resources/views/reviewer/dashboard.blade.php`](file:///c:/laragon/www/p3m/resources/views/reviewer/dashboard.blade.php), [`resources/views/reviewer/reviews/show.blade.php`](file:///c:/laragon/www/p3m/resources/views/reviewer/reviews/show.blade.php), & [`resources/views/reviewer/reviews/monev.blade.php`](file:///c:/laragon/www/p3m/resources/views/reviewer/reviews/monev.blade.php):
  - Pilihan `tidak_setuju` (*Tunda Penyerahan*) pada `monevUpdate` menyimpan progres evaluasi penilai tetap pada `proses_penilaian`, sedangkan `setuju` menyelesaikannya ke `dinilai` (`3.) Selesai`).
  - Menghitung `monev_antrean` hanya untuk laporan Monev yang telah dikirim (bukan draf) dan menampilkan label tahap yang konsisten.

---

## 3. Hasil Pengujian & Verifikasi Kualitas

1. **Rangkaian Uji Fitur Baru (`tests/Feature/DosenMonevProgressTest.php`)**:
   - **6 pengujian lolos (70 asersi)**:
     - `test_dosen_sees_review_monev_menu_and_three_stages_on_progres_monev`
     - `test_other_dosen_cannot_view_another_researchers_monev_progress`
     - `test_draft_monev_shows_reminder_banner_and_is_not_listed_in_submitted_progress`
     - `test_admin_assign_reviewer_automatically_transitions_submitted_monev_to_proses_penilaian`
     - `test_score_and_notes_remain_locked_until_selesai_then_appear_after_final_approval`
     - `test_dual_role_pktj_dosen_sees_reviewer_card_and_filters_work`
2. **Rangkaian Uji Penuh Aplikasi (`php artisan test`)**:
   - **322 pengujian lolos (1899 asersi, 100% PASS)**.
3. **Kualitas Kode & Aset**:
   - **Pint (`.\vendor\bin\pint --test` pada seluruh berkas PHP yang dibuat/diubah)**: Lulus (`passed`).
   - **Build Vite (`npm run build`)**: Sukses membangun 63 modul dalam 5.86 detik.
   - **Audit Blade**: `div` seimbang pada seluruh file (`diff=0`), nol emoji pada seluruh file baru/diubah, nol penggunaan kata terlarang, serta sistem spasial kelipatan 4px pada view baru.
