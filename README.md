<div align="center">
  <img src="public/img/identitas/logo-kota-bandar-lampung-transparan.webp" alt="Lambang Kota Bandar Lampung" width="112">
  <h1>Jelajah Desa Wisata Bandar Lampung</h1>
  <p>Kenali cerita, budaya, dan pengalaman wisata dari desa-desa di Bandar Lampung.</p>
</div>

## Tentang proyek

**Jelajah Desa** adalah website informasi pariwisata yang membantu pengunjung mengenal tiga destinasi di Bandar Lampung: Sumberagung, Lengkung Langit, dan Negeri Olok Gading. Beranda menjadi pintu masuk ke setiap destinasi; halaman desa menyajikan profil dan informasi lokal dalam satu tampilan yang mudah dijelajahi.

Website ini menonjolkan identitas Lampung melalui aksen motif Tapis dan palet merah, emas, serta warna gelap, tanpa mengubah susunan utama halaman.

## Jelajahi destinasi

<p align="center">
  <img src="public/img/desa/sumberagung/camp-sonok.jpg" alt="Camp Sonok di Sumberagung" width="31%">
  <img src="public/img/desa/lengkung-langit/panorama-lengkung-langit.webp" alt="Panorama Lengkung Langit" width="31%">
  <img src="public/img/desa/negeri-olok-gading/rumah-adat.webp" alt="Rumah adat Negeri Olok Gading" width="31%">
</p>

| Destinasi | Hal yang dapat dikenal |
| --- | --- |
| **Sumberagung** | Alam kaki Gunung Betung, kebun kopi, gula aren, trekking, dan Camp Sonok. |
| **Lengkung Langit** | Panorama perbukitan dan kota, spot foto, serta area kuliner. |
| **Negeri Olok Gading** | Sejarah kampung tua dan warisan budaya Lamban Dalom. |

## Isi dan fitur

- Katalog beranda dengan kartu foto desa yang dapat dipilih.
- Halaman khusus untuk setiap desa dengan profil, keunggulan, sejarah, serta budaya dan produk lokal.
- Alamat, petunjuk akses, kontak yang tersedia, dan pratinjau peta Google Maps di halaman.
- Informasi yang belum terverifikasi tidak ditampilkan sebagai fakta.
- Tata letak responsif, animasi ringan, dan dukungan pengurangan animasi perangkat.

## Teknologi

- **Laravel 11** dan PHP 8.2+
- **Blade** untuk halaman dan komponen
- **Vite**, Tailwind CSS, dan JavaScript untuk aset frontend

Konten desa disimpan sebagai berkas PHP. Website ini tidak menggunakan database atau panel admin untuk mengelola informasi desa.

## Struktur konten

- `resources/data/desa/` — data untuk setiap desa.
- `config/desa.php` — daftar dan slug desa yang ditampilkan.
- `resources/views/home.blade.php` — katalog beranda.
- `resources/views/desa/show.blade.php` — template bersama halaman detail.
- `public/img/desa/` — foto dan aset lokal tiap desa.

Untuk memperbarui informasi desa, edit berkas yang sesuai di `resources/data/desa/`. Untuk menambah desa, tambahkan data dan daftarkan slug-nya di `config/desa.php`.

## Halaman website

- `/` — katalog desa wisata.
- `/desa/sumberagung` — Desa Wisata Sumberagung.
- `/desa/lengkung-langit` — Desa Wisata Lengkung Langit.
- `/desa/negeri-olok-gading` — Desa Wisata Negeri Olok Gading.

## Pengujian dan build

```sh
php artisan test
npm run build
```

## Instalasi dan menjalankan secara lokal

**Persyaratan:** PHP 8.2 atau lebih baru, Composer, dan Node.js dengan npm.

```sh
composer install
npm install
```

Buat berkas `.env`, lalu buat application key.

PowerShell:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
```

macOS/Linux:

```sh
cp .env.example .env
php artisan key:generate
```

Build aset dan jalankan server lokal:

```sh
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Konten desa tidak memerlukan database atau migration.
