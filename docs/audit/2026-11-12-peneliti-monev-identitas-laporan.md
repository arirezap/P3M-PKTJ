# Laporan Audit & Implementasi: Role Peneliti (Dosen) - Halaman Monev (Sub Menu 1. Identitas Laporan Monev)

**Tanggal:** 12 November 2026  
**Modul:** Portal Dosen / Peneliti (SIM P3M PKTJ)  
**Halaman:** Monev (Pemantauan dan Evaluasi)  
**Sub Menu:** 1. Identitas Laporan Monev  
**Dasar Kebutuhan:** Dokumen Kebutuhan Sistem P3M PKTJ, PRD.md (Poin 4.3 Monev), dan audit.md (Baris 369)

---

## 1. Ringkasan Kebutuhan & Hasil Konfirmasi Pengguna

Berdasarkan dokumen spesifikasi kebutuhan `Kebutuhan Website P3M rev.xlsx` (Halaman 7–8 & 12) dan wawancara terarah:
1. **Navigasi Modul Monev & Lencana Sidebar**:
   - Disediakan kelompok menu baru **"Monev"** pada sidebar navigasi SIM P3M ([dashboard.blade.php](file:///c:/laragon/www/p3m/resources/views/layouts/dashboard.blade.php)).
   - Sub-menu: `1. Identitas Laporan Monev` yang mengarah ke halaman indeks pemantauan usulan siap monev (`GET /dosen/monev`).
   - Lencana (*badge*) angka dinamis yang otomatis menghitung jumlah usulan kegiatan berstatus didanai (`diterima` atau `pelaksanaan`) yang belum melaporkan instrumen Monev.
2. **Sub Menu 1: Identitas Laporan Monev**:
   - Pemenuhan: *"berisi isian umum identitas usulan monev"*
   - 8 Isian Data:
     1. **Jenis Kegiatan**: Pilihan radio 1) Penelitian; 2) Pengabdian kepada Masyarakat.
     2. **Judul**: Isian judul usulan kegiatan.
     3. **Ringkasan**: Isian intisari usulan dan progres kemajuan kegiatan.
     4. **Kata Kunci**: Isian kata kunci dipisahkan koma atau titik koma.
     5. **Bidang Fokus**: Isian bidang fokus riset atau peminatan keahlian.
     6. **Topik Kegiatan**: Isian tema spesifik kegiatan pelaksanaan.
     7. **Tahun**: Isian tahun pelaksanaan (4 digit angka, misal: 2026).
     8. **Lokasi Penelitian**: Isian tempat pelaksanaan atau pengambilan data lapangan.
3. **Karakteristik Pengisian Otomatis (*Pre-filled*) & Pembaruan**:
   - Seluruh 8 isian otomatis terisi dari data usulan proposal yang telah disahkan institusi.
   - Dosen peneliti dapat meninjau dan memperbarui isian jika terdapat penyesuaian lapangan sebelum melanjutkan ke instrumen capaian.
   - Tombol *"Simpan Identitas & Lanjut"* menyimpan data pembaruan identitas langsung ke database melalui rute `POST /dosen/monev/{proposal}/identitas`.
4. **Navigasi Stepper 3 Sub-Menu**:
   - Menampilkan bilah stepper horizontal 3 tahapan terstruktur:
     - `1. Identitas Laporan Monev` (Aktif / Formulir identitas 8 butir).
     - `2. Laporan Monev` (Instrumen 7 Butir PG Capaian & 7 Butir Esai Evaluasi Pelaksanaan).
     - `3. Konfirmasi` (Unggah bukti luaran sementara, pernyataan kebenaran data, dan tombol kirim).

---

## 2. Rincian Teknis Implementasi

### A. Kontroler: `App\Http\Controllers\Dosen\MonevController`
- `index(Request $request)`:
  - Mengambil daftar usulan milik dosen berstatus `diterima`, `pelaksanaan`, `laporan_akhir`, atau `archive`.
  - Menghitung statistik usulan siap monev, usulan menunggu pengisian, dan monev yang telah dilaporkan.
  - Mengembalikan tampilan `resources/views/dosen/monev/index.blade.php`.
- `create(Proposal $proposal, Request $request)`:
  - Memverifikasi otorisasi kepemilikan usulan (`$proposal->user_id === Auth::id()`).
  - Memvalidasi status usulan (hanya usulan yang telah disetujui yang dapat mengakses monev).
  - Mengatur sub-menu aktif (`sub=1` untuk identitas, `sub=2` untuk instrumen, `sub=3` untuk konfirmasi).
- `updateIdentitas(Request $request, Proposal $proposal)`:
  - Validasi lengkap 8 elemen isian Sub Menu 1 dengan pesan kesalahan formal berbahasa Indonesia.
  - Memperbarui atribut usulan proposal pada basis data: `jenis`, `judul`, `abstrak`, `kata_kunci`, `bidang_fokus`, `topik_kegiatan`, `tahun_anggaran`, `lokasi_kegiatan`.
  - Mengalihkan pengguna ke Sub Menu 2 (`sub=2`) dengan notifikasi sukses.

### B. Antarmuka Pengguna (Blade Views)
1. [`resources/views/dosen/monev/index.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/index.blade.php):
   - Header halaman formal tanpa eyebrow badge AI-slop.
   - 3 kartu ringkasan: *Usulan Lolos Didanai*, *Menunggu Pengisian*, dan *Monev Dilaporkan*.
   - Tabel usulan responsif dengan kolom: Usulan Kegiatan (Kode, Jenis, Prodi, Tahun Anggaran), Judul & Skema, Status Usulan, Status Monev, dan Tombol Tindakan *"Isi Monev"* / *"Detail Monev"*.
2. [`resources/views/dosen/monev/create.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/create.blade.php):
   - Stepper tab horizontal interaktif 3 sub-menu dengan nomor dan deskripsi.
   - Panel Sub Menu 1 memuat 8 elemen formulir lengkap dengan petunjuk pengisian, validasi kesalahan, tombol *"Simpan Identitas & Lanjut"*, serta tombol kembali.
   - Panel Sub Menu 2 dan 3 terintegrasi rapi dengan alur instrumen capaian, esai, dan konfirmasi.

---

## 3. Hasil Pengujian Otomatis (Automated Testing)

File pengujian baru: [`tests/Feature/DosenMonevIdentitasTest.php`](file:///c:/laragon/www/p3m/tests/Feature/DosenMonevIdentitasTest.php)

| No | Skenario Pengujian | Status |
|---|---|---|
| 1 | `test_guest_cannot_access_monev_pages` | Lulus (Redirect ke login) |
| 2 | `test_dosen_can_view_monev_index_with_approved_proposals` | Lulus (Tampil data usulan didanai, status, tombol isi) |
| 3 | `test_dosen_can_view_sub_menu_1_identitas_laporan_monev_with_prefilled_data` | Lulus (8 data identitas terisi otomatis dari proposal) |
| 4 | `test_dosen_cannot_access_monev_of_another_lecturer` | Lulus (Status 403 Forbidden / isolasi akses data) |
| 5 | `test_dosen_can_update_identitas_laporan_monev_and_redirect_to_sub_menu_2` | Lulus (Data identitas tersimpan, redirect ke sub=2) |
| 6 | `test_update_identitas_validates_required_fields` | Lulus (Validasi 8 elemen isian bekerja presisi) |
| 7 | `test_sidebar_renders_monev_menu_with_badge` | Lulus (Menu Monev dan lencana angka tampil di sidebar) |

Hasil eksekusi seluruh pengujian aplikasi: **300 tests passed (1.739 assertions)** tanpa kegagalan (100% kelulusan).

---

## 4. Kepatuhan Standar Desain & Aturan Proyek

- **Aturan Bebas Emoji (Zero-Emoji Policy)**: Seluruh antarmuka, pesan sistem, kode sumber, dan dokumentasi 100% bebas emoji.
- **Aturan Bebas Kata 'Resmi'**: Tidak menggunakan kata "resmi" di mana pun pada sistem.
- **Sistem Spasial Grid 4px**: Seluruh kelas tata letak Tailwind CSS menggunakan kelipatan 4 pixel (`p-4`, `p-6`, `space-y-6`, `h-10`, `rounded-xl`, `leading-4`).
- **Responsivitas Multi-Device**: Teruji rapi pada layar Smartphone (`< 640px`), Tablet (`640px - 1023px`), Laptop, dan Desktop tanpa horizontal overflow.
- **Touch Ergonomics**: Seluruh tombol interaktif dan input memiliki tinggi minimal 44px.
- **Format Kode**: 100% lulus audit Laravel Pint (`vendor/bin/pint --test`).
- **Kompilasi Aset**: 100% lulus kompilasi Vite (`npm run build`).

