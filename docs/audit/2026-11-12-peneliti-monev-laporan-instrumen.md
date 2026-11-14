# Laporan Audit & Implementasi: Role Peneliti (Dosen) - Halaman Monev (Sub Menu 2. Laporan Monev)

**Tanggal:** 12 November 2026  
**Modul:** Portal Dosen / Peneliti (SIM P3M PKTJ)  
**Halaman:** Monev (Pemantauan dan Evaluasi)  
**Sub Menu:** 2. Laporan Monev  
**Dasar Kebutuhan:** Dokumen Kebutuhan Sistem P3M PKTJ, PRD.md (Poin 4.3 Monev), dan audit.md (Baris 370)

---

## 1. Ringkasan Kebutuhan & Hasil Konfirmasi Pengguna

Berdasarkan dokumen spesifikasi kebutuhan `Kebutuhan Website P3M rev.xlsx` (Halaman 7–8 & 12) dan keputusan wawancara terarah:
1. **Sub Menu 2: Laporan Monev**:
   - Pemenuhan: *"Pelaporan monev dilakukan langsung melalui sistem informasi dengan menjawab pertanyaan yang tersedia."*
   - Instrumen disusun dalam 2 kelompok utama:
     - **Pertanyaan Pilihan Ganda (1–7)**:
       1. Capaian Penelitian
       2. Publikasi Ilmiah
       3. Sebagai pemakalah dalam pertemuan ilmiah
       4. Hak Kekayaan Intelektual
       5. Teknologi Tepat Guna
       6. Produk/model/purwarupa/desain/Karya seni/rekayasa sosial
       7. Buku ajar
     - **Pertanyaan Esai (8–14)**:
       8. Uraikan kegiatan penelitian yang sudah dilaksanakan sampai dengan saat ini
       9. Kesesuaian Waktu Penelitian (berikan alasan bila tidak sesuai)
       10. Kesesuaian Metode atau Rancangan Penelitian (berikan alasan bila tidak sesuai)
       11. Kesesuaian Personalia (berikan alasan bila tidak sesuai)
       12. Kesesuaiaan Anggaran/ Biaya Penelitian (berikan alasan bila tidak sesuai)
       13. Kesesuaian Sarana dan Prasarana (berikan alasan bila tidak sesuai)
       14. Kesesuaian Pelaksanaan dengan Usulan Penelitian (berikan alasan bila tidak sesuai)
     - **Upload berkas bukti luaran (bila sudah ada)**: Dokumen lampiran fisik luaran sementara (format PDF, ZIP, RAR maksimal 20 MB).
     - **Klik lanjut**: Tombol aksi *"Simpan Laporan & Lanjut ke Konfirmasi"* yang memvalidasi isian Sub Menu 2, menyimpannya ke basis data, dan mengarahkan pengusul ke Sub Menu 3 (Konfirmasi).

2. **Format Pilihan Ganda (Skala Capaian Riset Vokasi)**:
   - Disajikan dengan kartu radio bertingkat 4 skala terstandarisasi untuk memudahkan dosen memilih status riil (Belum Ada / Proses / Diterima / Terbit).

3. **Format Butir Pertanyaan Esai**:
   - Setiap butir pertanyaan 8 s.d 14 disajikan dalam wadah kartu tersendiri dengan label jelas, penanda wajib diisi, dan panduan isian kontekstual.

---

## 2. Rincian Teknis Implementasi

### A. Rute Web (`routes/web.php`)
- Ditambahkan rute POST untuk penyimpanan khusus instrumen Sub Menu 2:
  ```php
  Route::post('monev/{proposal}/laporan', [DosenMonevController::class, 'updateLaporan'])->name('monev.update-laporan');
  ```

### B. Kontroler: `App\Http\Controllers\Dosen\MonevController`
- **Method `updateLaporan(Request $request, Proposal $proposal)`**:
  - Memverifikasi hak akses usulan (`$proposal->user_id === Auth::id()`).
  - Memverifikasi status usulan memenuhi syarat pelaporan monev (`diterima`, `pelaksanaan`, `laporan_akhir`, atau `archive`).
  - Memvalidasi 7 pertanyaan pilihan ganda, 7 pertanyaan esai, dan opsional berkas bukti luaran (mimes: pdf, zip, rar, maks 20 MB).
  - Mengunggah berkas bukti luaran sementara ke direktori `storage/app/public/monev_bukti`.
  - Menyimpan atau memperbarui rekam jejak pada tabel `proposal_monevs` dengan model `App\Models\ProposalMonev`.
  - Mengalihkan pengusul ke Sub Menu 3 (`sub=3`) dengan status tersimpan sebagai draf dan kilasan pesan sukses.

### C. Antarmuka Pengguna (`resources/views/dosen/monev/create.blade.php`)
- **Struktur Sub Menu 2**:
  - Bagian A: 7 Butir Pilihan Ganda Capaian Penelitian dengan layout kartu responsif 4 kolom (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3`).
  - Bagian B: 7 Butir Pertanyaan Esai Evaluasi Pelaksanaan Kegiatan dengan area teks terukur tinggi kelipatan 4px (`h-24` atau `h-32`) dan placeholder formal.
  - Wadah Unggah Bukti Luaran Sementara: Komponen `input type="file"` mendukung format PDF, ZIP, RAR hingga 20 MB disertai indikator berkas tersimpan sebelumnya dan tautan unduh.
  - Bilah Tombol Aksi Bawah:
    - Tombol *"Kembali: Sub Menu 1 (Identitas)"* (`@click="step = 1"`).
    - Tombol *"Simpan Laporan & Lanjut ke Konfirmasi"* (`formaction` ke rute `dosen.monev.update-laporan`).

---

## 3. Hasil Pengujian & Verifikasi Kualitas

1. **Pengujian Unit & Fitur Otomatis (`php artisan test`)**:
   - Berkas uji baru: [`tests/Feature/DosenMonevLaporanTest.php`](file:///c:/laragon/www/p3m/tests/Feature/DosenMonevLaporanTest.php) (9 pengujian, 58 asersi):
     - Memastikan tamu (*guest*) tidak dapat mengakses rute simpan laporan monev.
     - Memastikan dosen dapat melihat 7 pertanyaan PG, 7 pertanyaan esai, dan kotak unggah bukti luaran.
     - Memastikan dosen berhasil menyimpan Sub Menu 2 dan dialihkan ke Sub Menu 3 (`sub=3`).
     - Memastikan pengunggahan berkas bukti luaran (PDF/ZIP/RAR) tersimpan di storage disk publik.
     - Memastikan validasi wajib untuk seluruh butir PG (1–7) dan esai (8–14).
     - Memastikan validasi ekstensi dan batas ukuran berkas bukti luaran (maks 20 MB).
     - Memastikan isolasi keamanan (dosen lain tidak dapat mengubah monev pengusul).
     - Memastikan usulan berstatus draf tidak dapat memperbarui instrumen monev.
     - Memastikan data instrumen yang tersimpan tetap terpelihara (*pre-filled*) saat halaman diakses kembali.
   - Seluruh rangkaian uji monev:
     - `DosenMonevIdentitasTest`: 7 lolos (49 asersi)
     - `DosenMonevAndFinalReportTest`: 9 lolos (31 asersi)
     - `DosenMonevLaporanTest`: 9 lolos (58 asersi)
     - Total monev: 25 pengujian lolos (138 asersi).
   - Seluruh suite tes proyek: **309 lolos (1.797 asersi, 100% lulus)** tanpa regresi.

2. **Kepatuhan Kebijakan Proyek**:
   - **Zero Emoji**: 0 emotikon ditemukan di seluruh berkas controller, view, dan test.
   - **Zero Kata 'Resmi'**: 0 penggunaan kata terlarang.
   - **Grid Spasial 4px**: Seluruh kelas ukuran, padding, margin, dan radius memenuhi kelipatan 4 pixel.
   - **Kerapian HTML/Blade**: Keseimbangan tag div terverifikasi presisi (`diff = 0`).
   - **Kompilasi Aset**: Berhasil dikompilasi melalui `npm run build` tanpa peringatan.

