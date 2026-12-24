# Panduan Deploy Website & SIM P3M PKTJ ke cPanel Git Version Control

Panduan ringkas untuk mengirim perubahan dari komputer lokal ke Git (`origin`: `https://github.com/arirezap/P3M-PKTJ.git`) dan menayangkannya di server cPanel melalui **Git Version Control**.

---

## 1. Persiapan & Push dari Komputer Lokal

Pastikan build aset frontend (`public/build`) sudah mutakhir dan tidak ada berkas sensitif yang ikut ter-stage.

```powershell
# 1. Periksa status berkas (pastikan .env, daftar_kredensial_testing.md, dan *.docx TIDAK muncul)
git status

# 2. Pastikan aset CSS/JS terbaru sudah terbangun
npm run build

# 3. Simpan perubahan ke commit
git add .
git commit -m "Hapus login instan, rapikan gitignore, dan siapkan deploy cPanel"

# 4. Kirim ke repositori remote
git push origin main
```

---

## 2. Pengaturan Repositori di cPanel Git Version Control

1. Masuk ke **cPanel -> Git Version Control**.
2. Klik **Create**:
   - **Clone URL:** `https://github.com/arirezap/P3M-PKTJ.git` *(atau gunakan URL SSH jika repositori bersifat privat)*
   - **Repository Path:** `/home/<username_cpanel>/repositories/P3M-PKTJ`
   - **Repository Name:** `P3M-PKTJ`
3. Buka repositori yang sudah dibuat -> tab **Pull or Deploy**:
   - Klik **Update from Remote** (bila sudah pernah di-clone sebelumnya).
   - Klik **Deploy HEAD Commit** untuk menyalin berkas sesuai konfigurasi [.cpanel.yml](.cpanel.yml) ke folder `~/p3m-app/`.
   - *Catatan:* Ubah nilai `DEPLOYPATH` pada `.cpanel.yml` bila lokasi folder aplikasi di server Anda berbeda.

---

## 3. Pengaturan Domain & Document Root

- Pada menu **cPanel -> Domains** (atau **Subdomains**), arahkan **Document Root** domain/subdomain langsung ke folder:
  ```text
  /home/<username_cpanel>/p3m-app/public
  ```
- Pastikan versi PHP pada **MultiPHP Manager** menggunakan **PHP 8.2 atau 8.3**.

---

## 4. Konfigurasi `.env` & Instalasi Awal di Terminal cPanel

Buka **cPanel -> Terminal**, lalu jalankan langkah berikut:

```bash
cd ~/p3m-app

# 1. Salin berkas konfigurasi lingkungan (hanya pada deploy pertama)
cp .env.example .env
nano .env
```

Atur nilai penting berikut pada `.env` server:

```env
APP_NAME="P3M PKTJ"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.ac.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<nama_db_cpanel>
DB_USERNAME=<user_db_cpanel>
DB_PASSWORD=<password_db_cpanel>
```

Lanjutkan dengan perintah instalasi:

```bash
# 2. Pasang dependensi PHP produksi
composer install --no-dev --optimize-autoloader

# 3. Buat kunci enkripsi aplikasi (hanya deploy pertama)
php artisan key:generate

# 4. Jalankan migrasi & data asli produksi (tanpa data dummy, hanya bila basis data masih kosong)
php artisan migrate --force
php artisan db:seed --class=ProductionRealDataSeeder --force

# 5. Buat tautan penyimpanan berkas publik
php artisan storage:link

# 6. Segarkan cache untuk performa produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 5. Penjadwalan Pengingat Harian H-2 (Cron Job)

Agar pengingat batas waktu penilaian Penilai dan revisi Dosen (`p3m:dispatch-reminders`) berjalan otomatis setiap hari pukul `07:00`, tambahkan entri berikut pada **cPanel -> Cron Jobs** (interval: *Once Per Minute* / `* * * * *`):

```bash
/usr/local/bin/php /home/<username_cpanel>/p3m-app/artisan schedule:run >> /dev/null 2>&1
```

*(Sesuaikan path PHP `/usr/local/bin/php` dengan versi PHP yang aktif pada server cPanel Anda).*

---

## 6. Prosedur Pembaruan Berikutnya (Update Rutin)

Setiap kali ada pembaruan kode baru:
1. Lokal: `npm run build` -> `git add .` -> `git commit -m "..."` -> `git push origin main`
2. cPanel Git Version Control: klik **Update from Remote** -> **Deploy HEAD Commit**
3. Terminal cPanel (bila ada migrasi baru):
   ```bash
   cd ~/p3m-app
   php artisan migrate --force
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
