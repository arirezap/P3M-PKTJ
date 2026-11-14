# Audit Peran Peneliti: Laporan Kegiatan — 1. Identitas Laporan & Sinkronisasi CMS

**Tanggal:** 14 November 2026
**Rujukan Dokumen:** `Kebutuhan Website P3M rev.xlsx`, `PRD.md` (Bagian 4.5), `audit.md`, `design.md`

---

## 1. Ringkasan Pemenuhan Kebutuhan

1. **Menu & Akses Terdedikasi Peran Peneliti**
   - Kelompok menu `Laporan Kegiatan` -> submenu `1. Identitas Laporan` ditambahkan ke sidebar dashboard (`resources/views/layouts/dashboard.blade.php`) lengkap dengan penghitung `$sidebarLaporanCount` untuk usulan berstatus `diterima`, `pelaksanaan`, `laporan_akhir`, atau `archive` yang belum memiliki laporan akhir selain `'draft'`.
   - Rute `dosen.final-reports.index`, `dosen.final-reports.create`, `dosen.final-reports.update-identitas`, `dosen.final-reports.store`, `dosen.final-reports.show`, dan `dosen.final-reports.revision` terdaftar pada `routes/web.php` dengan rute lama `dosen.proposals.final-report.*` tetap dipertahankan.
2. **Delapan Elemen Isian Umum `1. Identitas Laporan`**
   - Seluruh 8 isian wajib tersedia dan divalidasi pada `FinalReportController::updateIdentitas()`:
     1. `Jenis Kegiatan` (`Penelitian` / `Pengabdian kepada Masyarakat`)
     2. `Judul`
     3. `Abstrak`
     4. `Kata kunci`
     5. `Bidang fokus`
     6. `Topik kegiatan`
     7. `Tahun`
     8. `Lokasi Penelitian`
3. **Penyimpanan Draf & Sinkronisasi Lintas Peran (Admin CMS & Penilai)**
   - Penyimpanan Sub Menu 1 membuat/memperbarui draf pada tabel `proposal_final_reports` (`file_laporan_akhir` nullable saat `'draft'`) sekaligus menyinkronkan ke-8 atribut ke tabel `proposals`.
   - CMS Admin `Penelitian` (`admin/penelitian/index.blade.php`), CMS Admin `Pengabdian` (`admin/pengabdian/index.blade.php`), komponen modal `admin/partials/final-report-identitas-modal.blade.php`, lembar cetak (`admin/proposals/print.blade.php`), dan panel Penilai (`reviewer/reviews/final-report.blade.php`) menampilkan `1. Identitas Laporan` beserta label status terpetakan (`ProposalFinalReport::STATUS_LABELS`).
   - Filter CMS Admin `berkas=laporan` pada `ResearchProposalController` dan `CommunityServiceProposalController` mengecualikan laporan berstatus `'draft'`.

---

## 2. Berkas yang Ditambahkan dan Diubah

- **Migrasi & Model:** `database/migrations/2026_11_14_000001_add_identitas_fields_to_proposal_final_reports_table.php`, `app/Models/ProposalFinalReport.php`
- **Rute & Kontroler:** `routes/web.php`, `app/Http/Controllers/Dosen/FinalReportController.php`, `app/Http/Controllers/Admin/ResearchProposalController.php`, `app/Http/Controllers/Admin/CommunityServiceProposalController.php`
- **Antarmuka Blade:** `resources/views/layouts/dashboard.blade.php`, `resources/views/dosen/final-reports/{index,create,show}.blade.php`, `resources/views/dosen/proposals/show.blade.php`, `resources/views/admin/partials/final-report-identitas-modal.blade.php`, `resources/views/admin/{penelitian,pengabdian}/index.blade.php`, `resources/views/admin/proposals/print.blade.php`, `resources/views/reviewer/reviews/final-report.blade.php`
- **Pengujian & Checklist:** `tests/Feature/DosenLaporanKegiatanIdentitasTest.php`, `audit.md`

---

## 3. Verifikasi & Hasil Uji

- **Uji Fitur Target (`php artisan test tests/Feature/DosenLaporanKegiatanIdentitasTest.php`):** `7 passed (76 assertions)`.
- **Seluruh Uji Otomatis (`php artisan test`):** `329 passed (1975 assertions)` dalam `208.88s`.
- **Kompilasi Aset (`npm run build`):** Berhasil (`exit code 0`, 63 modul terkompilasi dalam `6.92s`).
- **Pemeriksaan Gaya Kode (`vendor\bin\pint --test` pada 7 berkas PHP tugas ini):** `passed` (pemeriksaan menyeluruh repo hanya menyisakan 1 catatan prakonvensi EOF pada `tests\Feature\DosenMonevKonfirmasiTest.php` yang berada di luar tugas ini).
- **Kepatuhan UI & Bahasa:** Pemindaian statis & `npx impeccable detect --no-advisory` pada berkas view baru (`resources/views/dosen/final-reports` dan `resources/views/admin/partials`) lolos tanpa temuan (`exit code 0`; catatan alat: pemindaian regex pada `.php`, inspeksi visual langsung dilakukan oleh pengguna sesuai `AGENTS.md`).
