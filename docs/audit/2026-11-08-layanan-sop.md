# Laporan Audit & Implementasi: Layanan > Standar Operasional Prosedur (SOP) & CMS Admin

**Tanggal**: 8 November 2026  
**Referensi**: 
- `Kebutuhan Website P3M rev.xlsx` Baris 19 (Menu: `Layanan`, Sub Menu: `Standar Operasional Prosedur (SOP)`, Isi: *"Dibedakan antara SOP Penelitian dan SOP Pengabdian. upload file pdf"*).
- `audit.md` Baris 345: *"Standar Operasional Prosedur (SOP Penelitian dan SOP Pengabdian)"*.

---

## 1. Ringkasan Pekerjaan

Telah diselesaikan audit teknis, penyempurnaan fitur, dan standardisasi antarmuka untuk modul **Layanan > Standar Operasional Prosedur (SOP)** dan **CMS Admin Dokumen** dengan pemenuhan penuh terhadap kebutuhan pemangku kepentingan:

1. **Pemisahan Baku SOP Penelitian vs SOP Pengabdian (PkM)**:
   - Antarmuka publik (`/layanan/sop`) menyajikan pemisahan tegas antara kelompok berkas SOP Bidang Penelitian (beraksen Biru Navy `#0B2A59`) dan SOP Bidang Pengabdian (beraksen Emerald `#065F46`).
   - Dilengkapi tab navigasi pemisah ("Semua SOP", "SOP Bidang Penelitian", "SOP Bidang Pengabdian") dan formulir pencarian kata kunci judul/tahun.
   - Dilengkapi 4 kartu ringkasan metrik statistik (*SOP Penelitian*, *SOP Pengabdian*, *Total Berkas SOP*, *Total Unduhan Kumulatif*).

2. **Seksi Visualisasi Alur Prosedur Baku (Infografis Alur SOP)**:
   - Menambahkan diagram alur terpadu 4 fase tata laksana pelaksanaan Tridharma sebelum katalog berkas:
     - **Alur SOP Penelitian**: (01) Pengusulan & Seleksi Administrasi, (02) Penilaian Reviewer & Kontrak, (03) Pelaksanaan & Monitoring Evaluasi, (04) Laporan Akhir & Hilirisasi Luaran.
     - **Alur SOP Pengabdian (PkM)**: (01) Pemetaan & Kesepakatan Mitra, (02) Pengusulan & Verifikasi Sasaran, (03) Pendampingan & Monitoring Lapang, (04) Serah Terima & Laporan Kemanfaatan.

3. **Penampil Berkas PDF Interaktif Tersemat (*Embedded PDF Viewer*)**:
   - Modal pratinjau diperbesar hingga `sm:max-w-3xl lg:max-w-4xl` dengan penampil `<iframe>` PDF interaktif tersemat (tinggi `h-[480px] sm:h-[560px]`).
   - Memungkinkan pembacaan langsung isi SOP di peramban tanpa harus mengunduh terlebih dahulu, dilengkapi tombol unduh berkas PDF langsung dan pencatatan akumulasi unduhan.

4. **Validasi Ketat Format PDF Khusus Kategori SOP di CMS Admin**:
   - Controller CMS `app/Http/Controllers/Admin/DocumentController.php` memberlakukan validasi `mimes:pdf` wajib khusus kategori `sop_penelitian` dan `sop_pengabdian` dengan pesan galat kontekstual dalam Bahasa Indonesia.
   - Formulir tambah dan ubah berkas (`create.blade.php` dan `edit.blade.php`) secara reaktif menyesuaikan atribut `:accept` dan menampilkan instruksi pembatasan format berkas PDF (maksimal 20 MB).

5. **Diferensiasi Visual & Sub-Filter di CMS Admin**:
   - Menambahkan bilah sub-filter pada tab SOP di CMS (`/admin/documents?kategori=sop`) untuk menyaring cepat "Semua SOP", "SOP Bidang Penelitian", dan "SOP Bidang Pengabdian".
   - Pembedaan warna lencana status: Biru Navy Kemenhub untuk `sop_penelitian` dan Emerald untuk `sop_pengabdian`.

6. **Kelengkapan Berkas Fisik Dummy**:
   - Menyediakan berkas dummy PDF fisik untuk seluruh entri SOP di `storage/app/public/documents/` (`sop_penelitian_dipa.pdf`, `sop_pengabdian_masyarakat.pdf`, `sop_monev_laporan_penelitian.pdf`, `sop_monev_luaran_pkm.pdf`) dan tersinkronisasi via tautan simbolik ke `public/storage/documents/`.

---

## 2. Kepatuhan Desain & Kode Bersih (*Clean Code & Anti-Slop*)

- **Strict 4px Spatial Grid**: Seluruh margin, padding, tinggi modal, dan jarak spasial mengunci kelipatan 4px Tailwind CSS (`p-3`=12px, `p-4`=16px, `p-6`=24px, `p-8`=32px, `h-[480px]`, `h-[560px]`, `gap-2`=8px, `gap-4`=16px). Tidak ada kelas ganjil atau pecahan.
- **Strict Zero-Emoji Policy**: Bebas emoji di seluruh antarmuka, komentar kode, dan pesan status.
- **Strict Prohibited 'Resmi' Policy**: Tidak menggunakan kata "resmi" di mana pun pada tampilan publik maupun CMS admin.
- **3 Program Studi PKTJ**: Tetap konsisten pada D4 RSTJ, D4 TRO, D3 TO.

---

## 3. Hasil Pengujian (*Verification & Tests*)

- **Pengujian Fitur Dokumen**: Seluruh 19 skenario pada `PublicGuidelinePageTest.php` lulus 100% (79 asersi).
- **Rangkaian Pengujian Menyeluruh Aplikasi**: `php artisan test` menghasilkan **218 tes lulus (1.108 asersi, 0 kegagalan)**.
- **Inspeksi Standar Kode**: `vendor\bin\pint --test` lulus tanpa catatan.
- **Kompilasi Aset**: `npm run build` sukses menghasilkan bundel aset Vite bersih.

