# Laporan Audit & Implementasi: Role Peneliti - Halaman Pendaftaran Proposal: Sub Menu 8 (Konfirmasi)

Tanggal: 11 November 2026  
Status: Selesai (Lolos Verifikasi 100%)  
Referensi: `Kebutuhan Website P3M rev.xlsx` (Halaman 7 / 12), `audit.md` (Baris 366), dan `PRD.md` (Poin 8)

---

## 1. Ringkasan Kebutuhan & Hasil Implementasi

Berdasarkan panduan dokumen kebutuhan P3M PKTJ halaman 7 / 12:
> **Sub Menu 8. Konfirmasi**:
> Berisikan isian:
> - Setuju / Tidak Setuju
> - Klik Simpan
>
> **Pemenuhan**:
> *"Isian terakhir pada pengusulan proposal adalah Konfirmasi. Pada bagian ini, pengusul cukup memilih setuju untuk menyetuji ketentuan yang ada, dan memilih untuk menyelesaikan proses pengusulan."*

---

## 2. Rincian Teknis Pekerjaan

### A. Basis Data & Model Eloquent
- Tabel `proposals` telah memiliki kolom `persetujuan_konfirmasi` bertipe `boolean` (default `false`).
- Kolom telah terdaftar dalam properti `$fillable` dan `$casts` (`'persetujuan_konfirmasi' => 'boolean'`) pada model `App\Models\Proposal`.

### B. Validasi & Kontroler (`ProposalController.php`)
1. **Metode `store()` dan `update()`**:
   - Menetapkan aturan validasi:
     - `persetujuan_konfirmasi`: `nullable|boolean`
     - Ketika pengusul melakukan finalisasi pengajuan (`action_type === 'diajukan'`), klausul persetujuan wajib bernilai `accepted` (`$rules['persetujuan_konfirmasi'] = 'required|accepted'`).
   - Menyediakan pesan galat kustom berbahasa Indonesia:
     - `'persetujuan_konfirmasi.accepted' => 'Anda wajib memilih Setuju untuk menyetujui ketentuan yang ada sebelum menyelesaikan pengusulan proposal.'`
     - `'persetujuan_konfirmasi.required' => 'Pernyataan persetujuan konfirmasi wajib dipilih.'`
   - Menyimpan status nilai boolean `persetujuan_konfirmasi` secara presisi menggunakan `$request->boolean('persetujuan_konfirmasi')`.
   - Mengarahkan pengusul ke halaman detail proposal (`show.blade.php`) dengan pesan sukses sesuai aksi yang dipilih (draf atau usulan terkirim).

### C. Antarmuka Formulir Pengusul (`create.blade.php` & `edit.blade.php`)
1. **Header Sub Menu 8**:
   - Label: `SUB MENU 8`
   - Judul: `8. Konfirmasi`
   - Narasi pengantar: *"Isian terakhir pada pengusulan proposal adalah Konfirmasi. Pada bagian ini, pengusul cukup memilih setuju untuk menyetuji ketentuan yang ada, dan memilih untuk menyelesaikan proses pengusulan."*
2. **Panel Rekapitulasi Pra-Pengiriman 7 Sub-Menu**:
   - Menampilkan ringkasan menyeluruh data yang telah diinputkan pada 7 sub-menu sebelumnya:
     - Jenis & Skema Usulan Kegiatan
     - Susunan Tim Pengusul (Ketua + Jumlah Anggota)
     - Target Luaran & Jumlah Agenda Jadwal Tahapan
     - Total Rencana Anggaran Biaya (RAB) terformat Rupiah
3. **Pilihan Radio Persetujuan & Penanda Visual Interaktif**:
   - **Opsi Setuju**: Berlatar `blue-50/40`, ring penegas `#0B2A59`, menyatakan komitmen kebenaran data dan kesediaan mematuhi kode etik akademik.
   - **Opsi Tidak Setuju**: Berlatar `rose-50/40`, ring penegas `rose-400`, menyatakan belum dapat menyetujui ketentuan sehingga usulan hanya dapat disimpan sebagai draf sementara.
4. **Bilah Tombol Aksi**:
   - Tombol `"Kembali: Sub Menu 7"` untuk meninjau kembali kelengkapan mitra.
   - Tombol `"Simpan sebagai Draf Usulan"` (`action_type = draft`), selalu aktif baik opsi Setuju maupun Tidak Setuju dipilih.
   - Tombol `"Kirimkan Usulan ke P3M PKTJ"` (`action_type = diajukan`), aktif jika opsi Setuju dipilih dan otomatis abu-abu dinonaktifkan jika memilih Tidak Setuju.

### D. Tampilan Rincian Usulan (`show.blade.php`)
- Menambahkan kartu **`Sub Menu 8: Konfirmasi & Status Pengusulan`** tepat setelah Sub Menu 7.
- Menyajikan status persetujuan dengan lencana hijau (*"Telah Disetujui Pengusul"*) atau kuning (*"Belum Dikonfirmasi (Draf)"*), klausul integritas pengusulan, nama dosen pengusul, lencana status alur usulan, dan waktu pemutakhiran data.

---

## 3. Hasil Pengujian & Kepatuhan Standar

1. **Uji Fitur (`DosenProposalTest`)**:
   - 40 pengujian unit & fitur lolos 100% (344 asersi, 1.79 detik).
   - Pengujian mencakup:
     - Tampilan antarmuka Sub Menu 8, teks narasi pemenuhan, dan kartu rekapitulasi.
     - Kemampuan menyimpan draf saat memilih Tidak Setuju.
     - Penolakan pengajuan final jika pengusul memilih Tidak Setuju.
     - Keberhasilan pengajuan usulan saat pengusul memilih Setuju.
     - Penampilan status konfirmasi persetujuan pada halaman rincian usulan (`show.blade.php`).
2. **Uji Menyeluruh Sistem**:
   - 273 pengujian seluruh modul aplikasi lolos 100% tanpa galat (1.596 asersi).
3. **Kerapian Kode & Kompilasi Aset**:
   - Laravel Pint: 0 pelanggaran gaya penulisan kode.
   - Kompilasi Vite (`npm run build`): Sukses tanpa galat (`app.css` 79.50 kB, `app.js` 316.83 kB).
   - Tag Balancing: Seluruh file Blade (`create`, `edit`, `show`, `layouts/dashboard`, `layouts/admin`) 100% seimbang (`diff = 0`).
   - Kepatuhan Kebijakan: 0 emoji dan 0 penggunaan kata "resmi" di seluruh berkas.

