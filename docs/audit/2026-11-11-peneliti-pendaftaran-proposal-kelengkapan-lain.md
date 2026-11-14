# Laporan Audit & Implementasi: Role Peneliti - Halaman Pendaftaran Proposal: Sub Menu 7 (Kelengkapan Lain)

Tanggal: 11 November 2026  
Status: Selesai (Lolos Verifikasi 100%)  
Referensi: `Kebutuhan Website P3M rev.xlsx` (Halaman 6), `audit.md` (Baris 366), dan `PRD.md` (Poin 7)

---

## 1. Ringkasan Kebutuhan & Hasil Implementasi

Berdasarkan panduan dokumen kebutuhan P3M PKTJ halaman 6:
> **Sub Menu 7. Kelengkapan Lain**:
> Berisikan isian:
> 1. Kelengkapan Lain (Mitra Kerjasama)
> 2. Dana Mitra (dari luar)
> 3. Dana Tambahan
> 4. Dokumen Pendukung
>
> **Pemenuhan**:
> "Pada bagian kelengkapan lain ada isian tambah mitra, tambah dana mitra, tambah dana tambahan dan tambah dokumen pendukung. Jika skema penelitian yang akan diajukan mewajibkan untuk ada mitra beserta dana mitra, maka isian tersebut wajib diisikan di bagian ini. Jika tidak ada syarat mitra dan dana mitra, maka isian pada bagian ini tidak wajib untuk diisi."

---

## 2. Rincian Teknis Pekerjaan

### A. Basis Data & Model Eloquent
1. **Migrasi Baru**: `database/migrations/2026_11_11_000003_add_mitra_wajib_to_proposals_table.php`
   - Menambahkan kolom `mitra_wajib` bertipe boolean (default `false`) setelah `dana_tambahan`.
2. **Model `App\Models\Proposal`**:
   - Menambahkan `'mitra_wajib'` ke dalam `$fillable`.
   - Menambahkan `'mitra_wajib' => 'boolean'` ke dalam metode `casts()`.

### B. Validasi & Logika Kontroler (`ProposalController.php`)
1. **Metode `store()` dan `update()`**:
   - Mendefinisikan aturan dasar untuk isian kemitraan:
     - `mitra_wajib`: `nullable|boolean`
     - `collaboration_id`: `nullable|exists:collaborations,id`
     - `nama_mitra`: `nullable|string|max:255`
     - `kontribusi_mitra`: `nullable|string|max:255`
     - `dana_mitra`: `nullable|numeric|min:0`
     - `dana_tambahan`: `nullable|numeric|min:0`
     - `file_mitra`: `nullable|file|mimes:pdf|max:10240`
   - **Logika Bersyarat Ketentuan Skema**:
     - Pada mode draf (`action_type === 'draft'`), seluruh isian mitra tetap opsional agar peneliti leluasa menyimpan progres kerja meski belum mendapat surat kesediaan mitra.
     - Pada pengajuan akhir (`action_type === 'diajukan'`), jika `mitra_wajib` bernilai `true`, sistem memberlakukan validasi ketat: `nama_mitra`, `dana_mitra`, dan `file_mitra` (PDF maks 10 MB) wajib diisi.
   - Pesan galat kustom berbahasa Indonesia yang lugas dan informatif.

### C. Antarmuka Formulir Pengusul (`create.blade.php` & `edit.blade.php`)
1. **Kotak Pilihan Ketentuan Kewajiban Mitra**:
   - Saklar interaktif dengan radio:
     - `0`: Tidak Mewajibkan Mitra (Skema Mandiri - Isian Opsional)
     - `1`: Wajib Menyertakan Mitra & Dana Luar (Skema Kemitraan)
   - Lencana status dinamis: *"Wajib Diisi (Ketentuan Skema)"* berlatar kuning/amber vs *"Opsional (Skema Mandiri)"* berlatar abu-abu netral.
2. **4 Komponen Kelengkapan Lain**:
   - **Kelengkapan Lain (Mitra Kerjasama)**:
     - Dropdown integrasi MoU P3M yang terdaftar (`collaboration_id`) dengan fitur auto-fill nama mitra.
     - Input teks nama mitra kerjasama (`nama_mitra`) dengan penanda asteris merah `*` jika wajib.
     - Input bentuk kontribusi partisipasi mitra (`kontribusi_mitra`).
   - **Dana Mitra (dari luar)**:
     - Input nominal numerik dengan awalan (*prefix*) Rp dan penanda asteris merah `*` jika wajib.
   - **Dana Tambahan**:
     - Input nominal numerik dana pendamping sah lainnya di luar DIPA dan dana mitra.
   - **Dokumen Pendukung**:
     - Input unggah berkas surat kesediaan mitra / naskah MoU pendukung (format PDF, maks 10 MB) dengan penanda asteris merah `*` jika wajib.
     - Pada halaman `edit.blade.php`, berkas yang tersimpan ditampilkan dengan tautan unduh dan opsi perbarui berkas.

### D. Tampilan Rincian Usulan (`show.blade.php`)
- Menambahkan seksi mandiri berformat kartu: **`Sub Menu 7: Kelengkapan Lain (Mitra & Dokumen Pendukung)`**.
- Menyajikan status ketentuan skema (Wajib Mitra vs Bebas Mitra), identitas mitra kerjasama, bentuk kontribusi, status integrasi MoU P3M, rincian nominal dana mitra (luar) & dana tambahan, serta tombol unduh surat kesediaan mitra berformat PDF.

---

## 3. Hasil Pengujian & Kepatuhan Standar

1. **Uji Fitur (`DosenProposalTest`)**:
   - 35 pengujian unit & fitur lolos 100% (323 asersi, 1.67 detik).
   - Pengujian mencakup:
     - Tampilan formulir Sub Menu 7 dan komponen penentu kewajiban mitra.
     - Penyimpanan draf dengan skema mandiri (`mitra_wajib = 0`).
     - Fleksibilitas draf saat skema kemitraan (`mitra_wajib = 1`) namun data mitra belum lengkap.
     - Penolakan pengajuan final jika `mitra_wajib = 1` tetapi data mitra atau berkas PDF belum diisi.
     - Kelulusan pengajuan final jika seluruh data kemitraan lengkap.
     - Penataan tampilan Sub Menu 7 pada halaman rincian proposal (`show.blade.php`).
2. **Uji Menyeluruh Sistem**:
   - 268 pengujian seluruh sistem lolos 100% tanpa kegagalan (1.575 asersi).
3. **Kerapian Kode & Kompilasi Aset**:
   - Laravel Pint: 0 pelanggaran gaya penulisan kode.
   - Kompilasi Vite (`npm run build`): Sukses tanpa galat (`app.css` 78.97 kB, `app.js` 316.83 kB).
   - Tag Balancing: Seluruh file Blade (`create`, `edit`, `show`, `layouts/dashboard`, `layouts/admin`) seimbang 100% (`diff = 0`).
   - Kepatuhan Kebijakan: 0 emoji dan 0 penggunaan kata "resmi" di seluruh berkas.

