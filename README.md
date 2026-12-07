# KosManager

**Sistem Informasi Penyewaan dan Pembayaran Kos**

KosManager adalah proyek aplikasi berbasis web untuk mendukung pengelolaan informasi kos, penyewaan kamar, dan administrasi pembayaran.

Proyek ini dikembangkan menggunakan Laravel dan ditujukan sebagai proyek akademik yang juga memiliki potensi untuk dikembangkan lebih lanjut.

## Teknologi

- Laravel 13
- PHP 8.3 atau lebih baru
- MySQL atau MariaDB
- Composer
- Node.js dan npm

## Gambaran Proyek

Proyek ini sedang dalam tahap pengembangan. Struktur aplikasi dan sejumlah tampilan awal telah disiapkan sebagai dasar implementasi.

Area aplikasi yang direncanakan meliputi:

- Halaman publik.
- Dashboard administrator.
- Dashboard penyewa.
- Pengelolaan kamar dan fasilitas.
- Pengajuan dan pengelolaan penyewaan.
- Tagihan dan pembayaran.
- Laporan dan pengaturan aplikasi.

Daftar tersebut merupakan ruang lingkup pengembangan, bukan pernyataan bahwa seluruh fitur telah selesai atau siap digunakan.

## Persiapan Instalasi

Pastikan PHP, Composer, Node.js, npm, dan database telah tersedia.

1. Clone repositori ini.
2. Masuk ke direktori proyek.
3. Pasang dependensi PHP:

   ```bash
   composer install
   ```

4. Salin `.env.example` menjadi `.env`.

   ```bash
   cp .env.example .env
   ```

5. Sesuaikan konfigurasi database pada `.env` sebelum menjalankan migrasi.
6. Buat application key:

   ```bash
   php artisan key:generate
   ```

7. Pasang dependensi frontend:

   ```bash
   npm install
   npm run build
   ```

8. Jalankan migrasi database setelah konfigurasi database dipastikan benar:

   ```bash
   php artisan migrate
   ```

9. Jalankan server pengembangan:

   ```bash
   php artisan serve
   ```

## Pengembangan

Pengembangan dilakukan secara bertahap. Perubahan struktur database, proses bisnis, keamanan, dan tampilan akan disesuaikan dengan kebutuhan proyek.

## Keamanan

- Jangan mengunggah file `.env` ke repositori.
- Jangan memasukkan kata sandi, token, atau kunci API ke dalam kode publik.
- Gunakan `.env.example` sebagai contoh konfigurasi tanpa nilai rahasia.

## Status

KosManager masih dalam tahap pengembangan. Dokumentasi dan implementasi akan diperbarui mengikuti kemajuan proyek.
