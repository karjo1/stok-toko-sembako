# Stok Toko Sembako

Aplikasi web untuk mengelola persediaan barang toko sembako. Dibuat dengan Laravel 13, MySQL, Blade, dan Dompdf.

## Fitur

- Login dan logout admin
- Ringkasan jumlah barang, stok menipis/habis, dan transaksi terbaru
- Tambah, ubah, cari, dan hapus data barang
- Catat transaksi stok masuk dan keluar; transaksi keluar tidak dapat melebihi stok tersedia
- Ubah dan hapus transaksi dengan penyesuaian stok otomatis
- Laporan stok berdasarkan rentang tanggal dan unduh PDF

## Persyaratan

- PHP 8.4.1 atau lebih baru dengan ekstensi `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, dan `zip`
- Composer
- MySQL 8+

## Menjalankan aplikasi

1. Buat database MySQL:

   ```sql
   CREATE DATABASE stok_toko_sembako CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Salin `.env.example` menjadi `.env`, lalu sesuaikan pengaturan database.
3. Jalankan dari folder proyek:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

4. Buka `http://127.0.0.1:8000`.

## Akun awal

- Username: `admin`
- Password: `admin123`

Ganti password awal sebelum aplikasi digunakan bersama atau dipublikasikan.
