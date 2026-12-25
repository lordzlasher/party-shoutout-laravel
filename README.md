# Party Shoutout — Laravel + MySQL

Migrasi dari Netlify Functions/Blobs ke Laravel 12 dan MySQL. Tampilan publik, admin, serta LED display mempertahankan aset desain versi sebelumnya.

## Fitur
- Public shoutout tanpa akun.
- Cookie browser token + hash token di database untuk cooldown pengunjung.
- Cooldown dapat diatur admin (0 = nonaktif).
- Admin yang login melalui Laravel **selalu bebas cooldown**, termasuk saat mengirim melalui halaman publik `/` pada browser/session yang sama.
- Admin dapat mengedit nama dan isi pesan, display, delete, clear all, dan mengubah pengaturan LED.
- Perubahan pesan aktif langsung terlihat di LED melalui polling 1 detik.
- Admin API dilindungi middleware `auth`, form/API mutasi menggunakan CSRF.

## Kebutuhan
- PHP 8.2+ dengan `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl`.
- Composer 2.
- MySQL/MariaDB.
- Laravel 12.

## Instalasi lokal
1. `composer install`
2. `cp .env.example .env` lalu isi konfigurasi MySQL dan kredensial admin.
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve`
6. Buka `/`, `/admin`, atau `/display`.

**Penting:** Ubah `ADMIN_PASSWORD` pada `.env` menjadi password acak yang kuat sebelum menjalankan seeder. Seeder membuat akun admin hanya jika username belum ada. Jangan gunakan password contoh.

## Deploy Hostinger
1. Upload seluruh isi proyek (termasuk `vendor` jika Composer tidak tersedia) ke folder privat di luar `public_html`.
2. Arahkan document root domain ke folder `public` Laravel. Jika paket hosting tidak mengizinkan document root khusus, ikuti panduan Hostinger untuk Laravel dan letakkan hanya isi folder `public` di `public_html`, lalu sesuaikan path `index.php` ke folder proyek privat. Jangan letakkan `.env`, `app`, `vendor`, atau `storage` di area publik.
3. Buat database MySQL dan user melalui hPanel, isi `.env` dengan detail tersebut.
4. Jalankan `php artisan migrate --seed` (Terminal/SSH Hostinger) dan `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
5. Aktifkan SSL dan pastikan `APP_URL` memakai HTTPS serta `SESSION_SECURE_COOKIE=true`.
6. Pastikan `storage` dan `bootstrap/cache` dapat ditulis oleh PHP.

## Routes
- `GET /` public form
- `POST /messages` submit; authenticated admin bypasses visitor cooldown
- `GET /admin` admin login/dashboard
- `GET /display` LED
- Admin API berada di `/admin/*` dan memerlukan login
- `GET /display/data` read-only LED data

## Catatan cooldown
Browser token dibuat pada cookie HttpOnly `party_visitor`; database hanya menyimpan SHA-256 hash. Pengunjung yang menghapus cookie, memakai browser/perangkat lain, atau menggunakan mode privat baru dapat memperoleh token baru. Ini adalah batasan desain tanpa akun/OTP. IP tidak dipakai sebagai identitas agar orang-orang pada Wi-Fi event yang sama tidak saling memblokir.
