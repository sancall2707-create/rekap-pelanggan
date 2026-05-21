# Rekap Pelanggan

Aplikasi Rekapitulasi Pelanggan berbasis Laravel 11 untuk mengelola data pelanggan dan rekapitulasi transaksi.

## Persyaratan Sistem

- **PHP** >= 8.2
- **Composer** >= 2.x
- **Node.js** >= 18.x & NPM
- **Laragon** (sudah termasuk PHP, MySQL, Apache/Nginx)

## Teknologi yang Digunakan

- Laravel 11
- Tailwind CSS 3
- Vite
- Maatwebsite Excel (import/export Excel)
- Laravel DomPDF (export PDF)
- SQLite (default) / MySQL

---

## Panduan Instalasi di Laragon

### 1. Clone / Download Project

Letakkan project di folder `C:\laragon\www\`:

```bash
cd C:\laragon\www
git clone <url-repository> rekap-pelanggan
```

Atau jika sudah ada, pastikan folder project berada di `C:\laragon\www\rekap-pelanggan`.

### 2. Install Dependency PHP (Composer)

Buka **Laragon Terminal** lalu jalankan:

```bash
cd C:\laragon\www\rekap-pelanggan
composer install
```

### 3. Install Dependency JavaScript (NPM)

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

#### Opsi A: SQLite (Default - Tanpa Konfigurasi Tambahan)

Project ini sudah dikonfigurasi menggunakan SQLite secara default. File database sudah tersedia di `database/database.sqlite`. Tidak perlu mengubah apapun di `.env`.

#### Opsi B: MySQL (via Laragon)

Jika ingin menggunakan MySQL, buka file `.env` dan ubah konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rekap_pelanggan
DB_USERNAME=root
DB_PASSWORD=
```

Lalu buat database `rekap_pelanggan` melalui:
- **HeidiSQL** (klik kanan Laragon tray > MySQL > HeidiSQL), atau
- **phpMyAdmin** (akses `http://localhost/phpmyadmin`)

### 6. Jalankan Migrasi Database

```bash
php artisan migrate
```

### 7. Jalankan Seeder (Data Awal)

```bash
php artisan db:seed
```

Ini akan membuat akun default:

| Role | Username | Email | Password |
|------|----------|-------|----------|
| Admin | `admin` | admin@panhead.com | `admin1234` |
| Manager | `manager` | manager@panhead.com | `manager1234` |

### 8. Build Asset Frontend

Untuk development (dengan hot-reload):

```bash
npm run dev
```

Untuk production:

```bash
npm run build
```

### 9. Jalankan Aplikasi

#### Cara 1: Menggunakan Laragon (Rekomendasi)

1. Buka Laragon
2. Klik **"Start All"** untuk menjalankan Apache/Nginx & MySQL
3. Akses aplikasi di browser: **http://rekap-pelanggan.test**

> Laragon secara otomatis membuat virtual host untuk setiap folder di `C:\laragon\www\`.

#### Cara 2: Menggunakan PHP Artisan Serve

```bash
php artisan serve
```

Akses di browser: **http://localhost:8000**

---

## Perintah Berguna

| Perintah | Keterangan |
|----------|------------|
| `php artisan migrate` | Jalankan migrasi database |
| `php artisan migrate:fresh --seed` | Reset database & isi data awal |
| `php artisan db:seed` | Jalankan seeder saja |
| `npm run dev` | Jalankan Vite dev server |
| `npm run build` | Build asset untuk production |
| `php artisan cache:clear` | Bersihkan cache aplikasi |
| `php artisan route:list` | Lihat daftar semua route |

---

## Troubleshooting

### Virtual Host Tidak Berfungsi

1. Klik kanan icon Laragon di system tray
2. Pilih **Apache** > **sites-enabled** > periksa apakah `rekap-pelanggan.test` sudah ada
3. Jika belum, klik **Menu** > **Laragon** > **Reload**
4. Atau restart Laragon

### Error "Class not found"

```bash
composer dump-autoload
```

### Error Permission / Storage

```bash
php artisan storage:link
```

### Error saat Import Excel

Pastikan ekstensi PHP berikut aktif di Laragon:
1. Klik kanan Laragon > **PHP** > **extensions**
2. Centang: `php_zip`, `php_gd2`, `php_fileinfo`
3. Restart Laragon

---

## Struktur Fitur

- **Dashboard** - Ringkasan data pelanggan & rekapitulasi
- **Manajemen Pelanggan** - CRUD data pelanggan, import/export Excel
- **Rekapitulasi** - Input & kelola rekapitulasi transaksi per periode
- **Laporan** - Generate laporan dalam format PDF/Excel
- **Manajemen User** - Kelola akun pengguna (Admin only)

---

## Lisensi

Project ini menggunakan framework [Laravel](https://laravel.com) yang berlisensi [MIT](https://opensource.org/licenses/MIT).
