# Sistem Informasi OMK Paroki

Situs informasi Orang Muda Katolik: halaman publik untuk jemaat + panel admin untuk pengelola.
Dibangun dengan Laravel 12, Filament 3, MySQL, Blade, Tailwind CSS 4, dan Alpine.js.

## Kebutuhan

- PHP 8.2 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `gd` atau `imagick`)
- Composer 2
- Node.js 20+ dan npm
- MySQL 8 atau MariaDB 10.4+

## Pemasangan

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Sesuaikan koneksi basis data di `.env`:

```env
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=omk
DB_USERNAME=root
DB_PASSWORD=
```

Buat basis data, lalu jalankan migrasi:

```bash
mysql -u root -e "CREATE DATABASE omk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate
php artisan storage:link
npm install
npm run build
```

## Akun pengelola

```bash
php artisan omk:admin "Nama Pengelola" pengelola@example.com
```

Kata sandi diminta secara interaktif (minimal 8 karakter). Bila email sudah terdaftar,
perintah menolak menimpa; gunakan `--reset` untuk menyetel ulang kata sandi.
Bisa juga non-interaktif: `php artisan omk:admin "Nama" email@example.com --password=rahasia123`.

Panel admin tersedia di `/admin`.

## Data contoh (opsional)

```bash
php artisan db:seed
```

`DemoSeeder` mengisi 4 lingkungan, 40 anggota, 8 berita, 8 agenda, 7 pengumuman,
4 dokumentasi, dan 7 evaluasi. Semua isinya fiktif dan diberi label "Contoh".
Akun demo: `admin@omk.test` / `password`. **Jangan dijalankan di produksi** —
`DatabaseSeeder` otomatis melewati seeding ketika `APP_ENV=production`.

## Pengujian dan format kode

```bash
php artisan test          # Pest, 48 tes
./vendor/bin/pint         # perapian gaya kode
```

## Struktur penting

| Bagian | Lokasi |
| --- | --- |
| Halaman publik | `resources/views/public/`, dikendalikan `app/Http/Controllers/PublicController.php` |
| Panel admin | `app/Filament/Resources`, `app/Filament/Widgets`, `app/Filament/Pages/ManageSettings.php` |
| Kebijakan akses | `app/Policies/` (semua pengelola harus `is_active`) |
| Model & scope publik | `app/Models/` — `News::visible()`, `Announcement::active()`, `Event::upcoming()` |
| Enum | `app/Enums/` — status, prioritas, kategori evaluasi |
| Utilitas | `app/Support/` — `Whatsapp`, `Ics`, `IdDate` |
| Tabel | `database/migrations/2025_01_01_000002_create_omk_tables.php` |
| Desain | `resources/css/app.css` — token warna hutan/ivory/emas, font Lora + Plus Jakarta Sans |

## Halaman publik

`/` beranda · `/berita` · `/agenda` (daftar + kalender `?tampilan=kalender`) ·
`/agenda/{slug}/unduh.ics` · `/pengumuman` · `/dokumentasi` · `/tentang` · `/evaluasi` ·
`/sitemap.xml` · `/robots.txt`

Semua isi dibaca langsung dari basis data; tidak ada data tiruan di dalam view.

## Unggah berkas

Gambar (sampul berita, poster agenda, sampul dokumentasi) disimpan di disk `public`
lewat `php artisan storage:link`. Jalankan perintah tersebut sekali setelah pemasangan.

## Produksi

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Pastikan `APP_DEBUG=false`, `APP_ENV=production`, dan `APP_URL` memakai HTTPS.
Jalankan penjadwal Laravel (`* * * * * php artisan schedule:run`) bila penjadwalan
dipakai, dan arahkan document root web server ke direktori `public/`.

## Catatan keamanan dependensi

`composer audit` melaporkan 19 advisory. Seluruhnya berasal dari Filament 3.3 dan
paket pendukungnya (dompdf, guzzle, livewire, symfony/*) yang tidak dapat dinaikkan
tanpa PHP 8.3, sedangkan lingkungan ini berjalan di PHP 8.2.12. Pemeriksaan advisory
Composer dimatikan di `composer.json` (`config.policy.advisories.block = false`).
Setelah server memakai PHP 8.3+, naikkan ke Filament 4, aktifkan kembali pemeriksaan
advisory, lalu jalankan `composer audit` sampai bersih.
