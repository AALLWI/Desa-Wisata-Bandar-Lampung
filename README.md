# Jelajah Desa

Portal informasi beberapa desa wisata. Halaman utama menampilkan daftar desa; setiap desa memiliki halaman detail dengan struktur seragam untuk profil, keunggulan, sejarah, wisata dan produk, serta lokasi dan kontak.

Setiap desa memiliki file konten sendiri di `resources/data/desa` dan file halaman Blade dengan slug yang sama di `resources/views/desa`. Semua halaman memakai struktur bersama di `resources/views/desa/show.blade.php`; ubah file data desa untuk memperbarui informasinya tanpa mengubah struktur halaman. Daftar data didaftarkan di `config/desa.php`. Aplikasi tidak memakai database, login, dashboard admin, atau fitur pengelolaan konten.

## Menjalankan secara lokal

Persyaratan: PHP 8.2 atau lebih baru, Composer, dan Node.js/npm.

```sh
composer install
copy .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Tidak perlu membuat database atau menjalankan migration.

## Halaman

- `/` — Katalog desa wisata
- `/desa/sumberagung` — Desa Wisata Sumberagung
- `/desa/lengkung-langit` — Desa Wisata Lengkung Langit
- `/desa/negeri-olok-gading` — Desa Wisata Negeri Olok Gading

Informasi rinci untuk Lengkung Langit dan Negeri Olok Gading perlu dilengkapi pada file masing-masing di `resources/data/desa`; halaman menandai bagian yang belum memiliki data daripada menampilkan informasi rekaan.
