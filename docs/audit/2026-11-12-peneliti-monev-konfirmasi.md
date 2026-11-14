# Laporan Audit & Implementasi: Role Peneliti (Dosen) - Halaman Monev (Sub Menu 3. Konfirmasi)

**Tanggal:** 12 November 2026  
**Modul:** Portal Dosen / Peneliti (SIM P3M PKTJ)  
**Halaman:** Monev (Pemantauan dan Evaluasi)  
**Sub Menu:** 3. Konfirmasi  
**Dasar Kebutuhan:** Dokumen Kebutuhan Sistem P3M PKTJ, PRD.md (Poin 4.3 Monev), dan audit.md (Baris 371)

---

## 1. Ringkasan Kebutuhan & Hasil Konfirmasi Pengguna

Berdasarkan dokumen spesifikasi kebutuhan `Kebutuhan Website P3M rev.xlsx` (Halaman 8 & 12) dan keputusan wawancara terarah:
1. **Sub Menu 3: Konfirmasi**:
   - Berisikan isian:
     - Setuju / Tidak Setuju
     - Klik Simpan
   - **Pemenuhan**:
     *"Pengirim cukup memilih Setuju untuk menyetujui ketentuan yang ada dan menyelesaikan kegiatan Monev yang dilakukan"*

2. **Keputusan Perancangan Terarah (Wawancara Pengguna)**:
   - **Perilaku Opsi 'Tidak Setuju'**: Jika pengusul memilih opsi *Tidak Setuju*, sistem tetap menyimpan isian instrumen yang telah dimasukkan namun dengan status draf evaluasi (`status_monev: draft`, `konfirmasi_hasil: tidak_setuju`), disertai pesan peringatan bahwa pelaporan monev belum dikirimkan ke P3M PKTJ dan dapat dilanjutkan kemudian.
   - **Panel Rekapitulasi Pra-Pengiriman**: Disertakan panel ringkasan data menyeluruh dari Sub Menu 1 (Identitas Usulan Kegiatan: jenis, judul, fokus, topik, lokasi) dan Sub Menu 2 (Instrumen Capaian: status 7 PG, status 7 esai, dan status berkas bukti luaran) di atas opsi pilihan persetujuan agar pengusul dapat meninjau kembali isian sebelum finalisasi.
   - **Kartu Hasil Konfirmasi pada Halaman Detail**: Pada halaman rincian usulan monev (`show.blade.php`), ditambahkan kartu khusus *"Sub Menu 3: Konfirmasi Pelaporan Monev"* yang menyajikan lencana status persetujuan (*"Telah Disetujui Pengusul"*), waktu persetujuan konfirmasi, nama dosen pengusul, dan teks klausul persetujuan ketentuan integritas.

---

## 2. Rincian Teknis Implementasi

### A. Kontroler: `App\Http\Controllers\Dosen\MonevController`
- **Pembaruan Metode `store(Request $request, Proposal $proposal)`**:
  - Validasi masukan:
    - `konfirmasi`: `nullable|in:setuju,tidak_setuju` (default `'setuju'`).
    - `pernyataan_integritas`: Wajib dicentang bila pengusul memilih `setuju` untuk menyelesaikan monev.
    - 7 PG dan 7 Esai: Divalidasi wajib jika pengusul memilih `setuju` dan belum pernah menyimpan instrumen sebelumnya.
  - Alur Penyelesaian (`konfirmasi === 'setuju'`):
    - Menyimpan instrumen pada tabel `proposal_monevs`.
    - Memperbarui `status_monev` menjadi `'terkirim'`.
    - Menyimpan `konfirmasi_hasil = 'setuju'`.
    - Mencatat `tanggal_monev = now()`.
    - Memperbarui status usulan proposal menjadi `'pelaksanaan'` (jika sebelumnya `'diterima'`).
    - Mengalihkan pengusul ke halaman detail `dosen.proposals.monev.show` dengan pesan sukses: *"Instrumen pemantauan dan evaluasi (Monev) berhasil dikonfirmasi dan diselesaikan."*
  - Alur Simpan Draf (`konfirmasi === 'tidak_setuju'`):
    - Menyimpan instrumen pada tabel `proposal_monevs`.
    - Memperbarui `status_monev` menjadi `'draft'`.
    - Menyimpan `konfirmasi_hasil = 'tidak_setuju'`.
    - Mengalihkan pengusul kembali ke formulir Monev Sub Menu 3 (`sub=3`) dengan notifikasi peringatan: *"Isian instrumen Monev disimpan sebagai draf sementara karena Anda memilih Tidak Setuju terhadap ketentuan monev."*

### B. Antarmuka Pengguna (Blade Views)
1. [`resources/views/dosen/monev/create.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/create.blade.php):
   - **Inisialisasi Reaktif Alpine.js**: `konfirmasiChoice: '{{ old('konfirmasi', $proposal->monev?->konfirmasi_hasil ?? 'setuju') }}'`.
   - **Header Sub Menu 3**: Judul formal dengan narasi pemenuhan spesifikasi.
   - **Panel Rekapitulasi Pra-Pengiriman Data Monev**: Menampilkan kartu ringkasan Sub Menu 1 & Sub Menu 2 lengkap dengan tombol pintas *"Ubah Isian"* untuk kembali ke tab terkait.
   - **Kartu Radio Opsi Setuju / Tidak Setuju**: Menggunakan border dinamis `#0B2A59` (Setuju) dan `amber-400` (Tidak Setuju).
   - **Checkbox Pernyataan Integritas Data**: Hanya muncul dan wajib dicentang saat opsi Setuju dipilih.
   - **Tombol Aksi Bawah**:
     - Tombol kembali: *"Kembali: Sub Menu 2 (Laporan Monev)"*.
     - Tombol simpan: *"Simpan dan Selesaikan Monev"* (saat Setuju) atau *"Simpan sebagai Draf Monev"* (saat Tidak Setuju).
2. [`resources/views/dosen/monev/show.blade.php`](file:///c:/laragon/www/p3m/resources/views/dosen/monev/show.blade.php):
   - Menambahkan kartu **"Sub Menu 3: Konfirmasi Pelaporan Monev"** dengan badge status persetujuan, waktu konfirmasi berformat bahasa Indonesia, identitas pengirim, dan teks pernyataan ketentuan monev.

---

## 3. Hasil Pengujian & Verifikasi Kualitas

1. **Rangkaian Uji Fitur Terdedikasi**:
   - Berkas uji: [`tests/Feature/DosenMonevKonfirmasiTest.php`](file:///c:/laragon/www/p3m/tests/Feature/DosenMonevKonfirmasiTest.php) (7 pengujian, 32 asersi):
     - `test_guest_cannot_submit_monev_konfirmasi`: Tamu dicegah mengakses rute simpan monev.
     - `test_dosen_can_view_monev_sub_menu_3_with_rekap_and_options`: Tampilan Sub Menu 3 memuat rekapitulasi, opsi Setuju/Tidak Setuju, dan tombol simpan.
     - `test_dosen_submits_monev_with_setuju_completes_monev`: Memilih Setuju berhasil memfinalisasi monev ke status `terkirim` dan proposal ke `pelaksanaan`.
     - `test_dosen_submits_monev_with_tidak_setuju_saves_draft`: Memilih Tidak Setuju menyimpan draf tanpa mengubah status ke P3M.
     - `test_monev_submission_validates_konfirmasi_and_integritas_when_setuju`: Validasi integritas saat opsi Setuju dipilih.
     - `test_dosen_can_view_konfirmasi_status_on_show_page`: Halaman detail menampilkan kartu status konfirmasi yang disepakati.
     - `test_dosen_cannot_submit_konfirmasi_for_another_lecturer`: Otorisasi akses antar dosen terisolasi aman.
   - **Hasil Uji Seluruh Modul Monev**: 32 pengujian lolos (170 asersi, 100% PASS).
   - **Hasil Uji Seluruh Aplikasi**: **316 pengujian lolos (1.829 asersi, 100% PASS)** tanpa regresi.

2. **Kepatuhan Kebijakan Proyek**:
   - **Zero Emoji**: 0 emotikon ditemukan di seluruh berkas view, controller, test, dan dokumentasi.
   - **Zero Kata 'Resmi'**: 0 penggunaan kata terlarang.
   - **Sistem Spasial Grid 4px**: Seluruh kelas tata letak dan ukuran elemen tunduk pada kelipatan 4 pixel.
   - **Keseimbangan HTML**: Tag div seimbang sempurna (`create.blade.php`: open=114, close=114; `show.blade.php`: open=39, close=39).
   - **Gaya Kode**: Lolos formatting `vendor\bin\pint --test`.
   - **Kompilasi Aset**: Eksekusi `npm run build` sukses tanpa galat.

