# UrbanGreen Bandar Lampung

Aplikasi ini menggunakan **CodeIgniter 4**, PHP 8.2+, dan MySQL/MariaDB.

## Menjalankan secara lokal

1. Install PHP 8.2+ dengan ekstensi `intl`, `mbstring`, `mysqli`, `pdo_mysql`, `fileinfo`, dan `gd`, serta Composer 2.
2. Jalankan `composer install`.
3. Salin `env` menjadi `.env`, lalu isi `app.baseURL`, konfigurasi database, dan `encryption.key`.
4. Buat database MySQL sesuai nama pada `.env`.
5. Jalankan migrasi dan seeder:

   ```bash
   php spark migrate
   php spark db:seed UrbanGreenSeeder
   ```

6. Jalankan server lokal:

   ```bash
   php spark serve
   ```

Buka `http://localhost:8080`.

## Deploy ke GitHub dan Vercel

Repository ini sudah dilengkapi `Dockerfile.vercel` untuk Vercel Container Runtime berbasis FrankenPHP. File `.env` **tidak boleh** diunggah ke GitHub. Vercel akan membangun image dari Dockerfile tersebut.

1. Buat repository GitHub baru dan upload seluruh isi folder project (bukan folder pembungkus ZIP).
2. Pastikan `.env` tidak ikut ter-commit. Jika pernah ter-commit, hapus dari riwayat Git dan rotasi semua kredensial yang pernah ada di dalamnya.
3. Import repository tersebut di Vercel. Jika project sudah terhubung dengan framework lain, pilih preset **Container** pada pengaturan project.
4. Tambahkan Environment Variables berikut di Vercel (Production dan Preview sesuai kebutuhan):

   | Variable | Keterangan |
   |---|---|
   | `CI_ENVIRONMENT` | `production` |
   | `APP_BASE_URL` | URL domain Vercel, contoh `https://nama-project.vercel.app` |
   | `ENCRYPTION_KEY` | Kunci acak rahasia. Buat dengan `php -r "echo 'hex2bin:'.bin2hex(random_bytes(32)), PHP_EOL;"` |
   | `DB_HOST` | Host database MySQL yang bisa diakses dari internet |
   | `DB_PORT` | Port database, biasanya `3306` |
   | `DB_DATABASE` | Nama database |
   | `DB_USERNAME` | Username database |
   | `DB_PASSWORD` | Password database |
   | `DB_DRIVER` | `MySQLi` |
   | `DB_DEBUG` | `false` |
   | `DB_SSL` | `true` jika provider database mewajibkan TLS, selain itu `false` |
   | `DB_SSL_VERIFY` | `true` untuk verifikasi sertifikat TLS |
   | `DB_SSL_CA` | Path CA certificate jika provider memerlukannya dan file disediakan dalam image |
   | `STORAGE_DRIVER` | `s3` untuk penyimpanan upload persisten |
   | `S3_ENDPOINT` | Endpoint layanan S3-compatible, misalnya Cloudflare R2 |
   | `S3_REGION` | Region bucket, untuk R2 biasanya `auto` |
   | `S3_BUCKET` | Nama bucket |
   | `S3_ACCESS_KEY` | Access key bucket |
   | `S3_SECRET_KEY` | Secret key bucket |
   | `S3_PUBLIC_URL` | URL publik bucket/CDN |
   | `S3_PATH_STYLE` | `true` bila endpoint menggunakan path-style |
   | `S3_ACL` | Kosongkan untuk Cloudflare R2; isi `public-read` hanya jika provider mendukung ACL |

5. Pastikan database MySQL sudah dibuat. Jalankan migrasi dan seeder **satu kali** dari lingkungan PHP yang memiliki akses ke database produksi:

   ```bash
   php spark migrate
   php spark db:seed UrbanGreenSeeder
   ```

6. Deploy dari Vercel. Setelah deployment, periksa halaman utama dan login.

### Catatan penting untuk Vercel

- Container Vercel bersifat stateless. Folder `/tmp` dan filesystem container tidak boleh dijadikan penyimpanan permanen.
- Aplikasi memakai database untuk session (`ci_sessions`). Pastikan migrasi tabel tersebut sudah dijalankan.
- Untuk foto laporan dan RTH, gunakan storage S3-compatible (`STORAGE_DRIVER=s3`). Untuk Cloudflare R2, biarkan `S3_ACL` kosong dan atur akses publik melalui bucket/custom domain. Jangan gunakan `local` untuk produksi Vercel karena file lokal dapat hilang saat instance diganti dan tidak dibagi antar-instance.
- Database dan bucket harus mengizinkan koneksi dari deployment Vercel. Jangan menaruh kredensial di source code atau GitHub.
- `ENCRYPTION_KEY` harus stabil antar deployment. Menggantinya dapat membuat data terenkripsi lama tidak bisa dibuka.

## Pemeriksaan kode

Semua file PHP di `app/` dan `public/` harus lolos `php -l`. Jalankan juga pengujian aplikasi pada lingkungan PHP yang sudah memasang ekstensi wajib dan Composer dependencies.
