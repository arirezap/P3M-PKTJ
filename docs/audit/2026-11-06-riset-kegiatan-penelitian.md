# Audit: Halaman & Fungsi Riset > Kegiatan Penelitian SIM P3M PKTJ

- Tanggal       : 2026-11-08 (Pembaruan & Penyelarasan Pasca-Eliminasi Eyebrow Pill)
- Auditor       : AI Antigravity
- Commit/Branch : main (uncommitted per instruksi pengguna)
- Acuan Kebutuhan: **[Kebutuhan Website P3M rev.xlsx](file:///c:/laragon/www/p3m/Kebutuhan%20Website%20P3M%20rev.xlsx)** (Baris 10: Menu Riset, Sub Menu Kegiatan Penelitian)
- Cakupan       : 
  - Route Publik        : `GET /riset/penelitian` (`riset.penelitian`), `GET /riset/penelitian/{research}/unduh` (`riset.penelitian.unduh`)
  - Route CMS Admin     : `admin.researches.*`, `admin.researches.import`
  - Controller Publik   : `app/Http/Controllers/PublicResearchController.php`
  - Controller CMS Admin: `app/Http/Controllers/Admin/ResearchController.php`
  - View Publik         : `resources/views/riset/penelitian.blade.php`
  - View CMS Admin      : `resources/views/admin/researches/index.blade.php`, `create.blade.php`, `edit.blade.php`
  - Model & Relasi      : `app/Models/Research.php`, `app/Models/Prodi.php`, `app/Models/User.php`
  - Feature Tests       : `tests/Feature/PublicResearchPageTest.php` (10 skenario pengujian)
- File terkait          : `graphify query "kegiatan penelitian riset"` -> `penelitian.blade.php`, `PublicResearchController.php`, `PublicResearchPageTest.php`, `ResearchController.php`

---

## Ringkasan Skor

| Bagian | Item Lulus | Item Gagal | N/A | Catatan |
| :--- | :--- | :--- | :--- | :--- |
| A1 Clean Code | 10 | 0 | 0 | Blade view bersih tanpa baris kosong berlebih; kode lulus Laravel Pint (`pint app/Http/Controllers/PublicResearchController.php`). |
| A2 SOLID | 5 | 0 | 0 | SRP terpenuhi: `PublicResearchController` menangani penyajian publik & metrik, `Admin\ResearchController` mengelola CMS. |
| A3 Self-Documenting | 9 | 0 | 0 | Variabel dan method deskriptif (`$researchesByYear`, `$tabCounts`, `$yearlyStats`, `$prodiStats`). |
| A4 Testable | 10 | 0 | 0 | 10 tes fitur di `PublicResearchPageTest` mencakup seluruh klausul Excel, unduh PDF, CMS, dan filter (100% PASS). |
| A5 Performa & Skala | 6 | 0 | 0 | Eager loading relasi `prodi` dan `user` mencegah query N+1; agregasi metrik in-memory efisien. |
| A6 Keamanan | 8 | 0 | 0 | Data PHP ke Alpine.js menggunakan `@js($r)` (aman dari attribute quote-injection); unduh berkas PDF tervalidasi `Storage::disk('public')->exists()`; CMS dilindungi otentikasi role `admin`. |
| A7 Database | 5 | 0 | 0 | Relasi `belongsTo(Prodi)` dan `belongsTo(User)` terindeks optimal; foreign key konsisten. |
| A8 Error & Log | 4 | 0 | 0 | Kondisi data pencarian kosong (*empty state*) menyediakan tombol reset filter yang jelas dan ramah pengguna. |
| A9 Anti Over-Engineering | 6 | 0 | 0 | Visualisasi grafik Chart.js dimuat secara terarah tanpa bloatware dependensi berlebih. |
| B1 Konsistensi Desain | 8 | 0 | 0 | Mengadopsi palet identitas Maritim Modern PKTJ (`#0B2A59`, kuning PKTJ, emerald, slate). Tipografi Chart.js menggunakan Google Fonts `'Poppins', sans-serif`. |
| B2 Responsif | 7 | 0 | 0 | Multi-device fluid: Smartphone (`<640px`), Tablet (`640-1023px`), Laptop (`1024-1279px`), Desktop (`≥1280px`). |
| B3 Aksesibilitas | 8 | 0 | 0 | Seluruh input filter dan tombol aksi memenuhi standar tap target 44px (`h-11`); fokus ring tegas. |
| B4 Status Tampilan | 6 | 0 | 0 | Modal detail interaktif menyajikan ringkasan abstrak, tim, skema, nominal anggaran, dan target luaran. |
| B5 Bahasa & Teks | 7 | 0 | 0 | Bahasa Indonesia akademik baku tanpa istilah asing membingungkan: *Sumber Pendanaan*, *Program Studi*, *Tahun Anggaran*. |
| B6 Anti-AI Slop (Impeccable) | 8 | 0 | 0 | Desain fungsional; tidak ada eyebrow pill melayang di atas judul; font Chart.js bebas font klise Inter; 0 temuan dari `npx impeccable detect`. |
| C1 Mandat AGENTS.md | 10 | 0 | 0 | 100% Zero-Emoji, 100% Zero-Resmi, 100% patuh Sistem Grid 4px (`w-4 h-4`, `py-3`, `px-4`, `gap-2`). |
| C2 Dokumen Kebutuhan Excel | 6 | 0 | 0 | **Sesuai 100%**: Memenuhi seluruh klausul Baris 10 [Kebutuhan Website P3M rev.xlsx]. |

---

## Matriks Evaluasi Pemenuhan Dokumen Kebutuhan Excel (Baris 10)

| Klausul Dokumen Excel | Spesifikasi Pemenuhan | Status Implementasi & Verifikasi |
| :--- | :--- | :--- |
| **Daftar kegiatan bidang penelitian** | Menyajikan seluruh daftar judul penelitian terapan dosen dan taruna PKTJ. | **LULUS**: Tabel dan kartu riset tersaji lengkap dengan nomor urut, judul penelitian, cuplikan abstrak, ketua peneliti, anggota, prodi, dan anggaran. |
| **Data pendukung riset** | Informasi komprehensif pendukung penelitian serta berkas laporan. | **LULUS**: Modal detail interaktif (skema hibah, target luaran, abstrak lengkap), tautan unduh berkas laporan penelitian PDF, dan tautan profil dosen peneliti aktif di direktori. |
| **Berdasarkan sumber dana** | Pengelompokan riset berdasarkan sumber pendanaan. | **LULUS**: 5 Tab Kategori (*Semua*, *DIPA PKTJ / Kemenhub*, *Kemdiktisaintek / Nasional*, *Mitra Industri / Eksternal*, *Mandiri / Swadana*) dengan lencana hitung dinamis dan badge warna per baris tabel. |
| **Tersusun per tahun** | Kronologi kegiatan riset dikelompokkan terurut per tahun anggaran. | **LULUS**: Pengelompokan menurun (*descending*) per tahun anggaran (2026, 2025, dst) lengkap dengan kartu header tahun dan rekapitulasi total alokasi dana per tahun. |
| **Tampilan statistik grafik** | Visualisasi data interaktif capaian riset. | **LULUS**: 1) *Stacked Bar Chart* tren riset per tahun berdasarkan 4 sumber dana, 2) *Doughnut Chart* proporsi riset pada 3 prodi PKTJ. Konfigurasi font Chart.js mengunci Google Fonts `'Poppins', sans-serif`. |
| **Tabel bisa difilter per prodi & tahun** | Fleksibilitas penyaringan data bagi pengguna. | **LULUS**: Formulir filter terpadu mencakup dropdown Program Studi (D4 RSTJ, D4 TRO, D3 TO), dropdown Tahun Anggaran, dan pencarian kata kunci yang mempertahankan parameter tab sumber dana aktif. |

---

## Temuan Audit & Perbaikan yang Diterapkan

1. **Eliminasi Eyebrow Pill Badge AI-Slop**:
   - Menghapus kapsul melayang (*eyebrow pill badge*) di atas judul utama halaman `h1` dan judul seksi grafik `h2` pada [`penelitian.blade.php`](file:///c:/laragon/www/p3m/resources/views/riset/penelitian.blade.php), sehingga judul tampil bersih, tegas, dan berwibawa sesuai arahan pengguna.
2. **Standardisasi Tipografi Chart.js (Anti AI-Slop `[overused-font]`)**:
   - Mengganti pengaturan font `family: 'Inter'` pada tooltip dan legenda Chart.js menjadi `family: "'Poppins', sans-serif"` agar selaras 100% dengan pedoman tipografi institusi di [`design.md`](file:///c:/laragon/www/p3m/design.md).
3. **Penyempurnaan Keamanan Data Passing Alpine.js (`audit.md` A6)**:
   - Mengganti interpolasi `openDetail({{ json_encode($r) }})` menjadi fungsi Blade yang aman dari injeksi kutip HTML: `openDetail(@js($r))` pada judul riset dan tombol detail.
4. **Normalisasi Sistem Spasial Grid 4px (Strict 4px Multiples Rule)**:
   - Memastikan seluruh margin, padding, gap, lebar, dan tinggi elemen berpatokan pada kelipatan 4px (`w-4 h-4`, `py-3`, `px-4`, `gap-2`).
5. **Kepatuhan Kebijakan Zero-Emoji & Zero-'Resmi'**:
   - 0 emoji di seluruh kode dan antarmuka.
   - 0 kata "resmi" di seluruh judul, teks, badge, maupun kode program (menggunakan "3 Program Studi di Lingkungan PKTJ", "Portal P3M PKTJ", dsb).

---

## Hasil Pemeriksaan Otomatis

- `php artisan test` : **201 lulus (100% PASS, 1031 assertions)**
- `npm run build`    : **Sukses dibangun dalam 2.77s** (Vite v5.4.21, CSS 74.16 kB, JS 316.83 kB)
- `npx impeccable`   : **0 anti-pattern**
- `vendor\bin\pint`  : **Format kode bersih & rapi**
- Pemindaian Regex   : **0 emoji, 0 kata 'resmi', 0 kelas non-kelipatan 4px, 0 unescaped raw HTML**

---

## Keputusan Audit
- **Hasil**: **Lulus Mutlak (Full Pass)**
- **Kesimpulan**: Halaman dan fungsi **Riset > Kegiatan Penelitian** telah 100% selaras dengan dokumen [Kebutuhan Website P3M rev.xlsx](file:///c:/laragon/www/p3m/Kebutuhan%20Website%20P3M%20rev.xlsx) baris 10, mematuhi checklist [audit.md](file:///c:/laragon/www/p3m/audit.md), serta bebas dari seluruh elemen AI slop.
