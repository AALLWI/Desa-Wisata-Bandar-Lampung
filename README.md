<div align="center">
  <img src="public/img/identitas/logo-kota-bandar-lampung-transparan.webp" alt="Lambang Kota Bandar Lampung" width="112">
  <h1>Destinasi Wisata di Daerah Bandar Lampung</h1>
  <p>Portal informasi untuk menjelajahi destinasi wisata, budaya, alam, dan hiburan di Kota Bandar Lampung.</p>
</div>

## Tentang proyek

**Jelajah Wisata** adalah website informasi pariwisata yang menampilkan 48 destinasi di Kota Bandar Lampung. Beranda menampilkan pilihan destinasi unggulan dan katalog lengkap, sedangkan halaman destinasi menyajikan deskripsi, galeri, fasilitas, alamat, rute perkiraan, dan peta lokasi dalam struktur yang konsisten.

Website menonjolkan identitas Lampung melalui aksen motif Tapis serta palet merah, emas, dan warna gelap. Data katalog dan fasilitas bersumber dari situs terbuka, terutama portal Dinas Pariwisata Kota Bandar Lampung dan sumber pendukung yang relevan.

## Jelajahi destinasi

<p align="center">
  <img src="public/img/desa/sumberagung/camp-sonok.jpg" alt="Camp Sonok di Sumberagung" width="31%">
  <img src="public/img/desa/lengkung-langit/panorama-lengkung-langit.webp" alt="Panorama Lengkung Langit" width="31%">
  <img src="public/img/desa/negeri-olok-gading/rumah-adat.webp" alt="Rumah adat Negeri Olok Gading" width="31%">
</p>

| Destinasi | Hal yang dapat dikenal |
| --- | --- |
| **Sumberagung** | Ekowisata kaki Gunung Betung, kebun kopi, gula aren, jungle trekking, dan Camp Sonok. |
| **Lengkung Langit** | Panorama perbukitan dan kota, spot foto, area taman, serta kuliner. |
| **Negeri Olok Gading** | Sejarah kampung tua dan warisan budaya Lamban Dalom. |
| **Destinasi Alam** | TAHURA, pantai, gunung, bukit, air terjun, taman, dan kawasan edukasi. |
| **Destinasi Buatan** | Museum, taman kota, masjid, bundaran, wahana, dan kawasan rekreasi. |
| **Destinasi Hiburan** | Taman rekreasi, spot panorama, wisata keluarga, dan ruang publik wisata. |

## Isi dan fitur

- Katalog beranda dengan showcase foto, daftar destinasi lengkap, dan galeri gambar.
- 48 destinasi yang dikelompokkan sebagai wisata alam, buatan, dan hiburan.
- Halaman detail untuk setiap destinasi dengan deskripsi, galeri, keunggulan, produk atau pengalaman, alamat perkiraan, rute, dan pratinjau Google Maps.
- Informasi fasilitas, jam kunjungan perkiraan, parkir, dan tarif perkiraan yang dapat berubah.
- Data yang belum tersedia ditulis sebagai perkiraan atau estimasi, bukan sebagai fakta pasti.
- Tautan eksternal tidak dibuka langsung dari halaman detail, sesuai pola navigasi proyek.
- Tata letak responsif untuk desktop dan perangkat mobile.
- Animasi ringan dengan dukungan pengurangan animasi perangkat.

## Teknologi

- Laravel 11 dan PHP 8.2+
- Blade untuk halaman dan komponen
- Vite, Tailwind CSS, dan JavaScript untuk aset frontend
- Tidak menggunakan database atau panel admin

Konten destinasi disimpan sebagai berkas PHP. Informasi dapat diperbarui tanpa migration atau proses panel admin.

## Struktur konten

- `resources/data/desa/destinasi.php` — data utama destinasi portal Dinas Pariwisata.
- `resources/data/desa/` — data tiga profil wisata desa beserta destinasi tambahan.
- `config/desa.php` — daftar dan slug semua destinasi yang ditampilkan.
- `resources/views/home.blade.php` — showcase dan katalog beranda.
- `resources/views/desa/show.blade.php` — template bersama halaman detail.
- `public/img/desa/` — foto profil tiga wisata desa.
- `public/img/destinasi/` — foto dan galeri destinasi.
- `tests/Feature/DesaPagesTest.php` — pengujian katalog, galeri, halaman, dan rute.

Untuk memperbarui informasi destinasi, edit berkas yang sesuai di `resources/data/desa/`. Untuk menambah destinasi baru, buat data lengkap dengan slug, galeri, fasilitas, lokasi, sumber, dan alur peta lalu daftarkan di `config/desa.php`.

## Halaman website

- `/` — halaman utama dan katalog destinasi.
- `/desa/{slug}` — halaman detail destinasi.
- `/desa/sumberagung` — profil Desa Wisata Sumberagung.
- `/desa/lengkung-langit` — profil Lengkung Langit.
- `/desa/negeri-olok-gading` — profil Negeri Olok Gading.

## Pengujian dan build

```sh
php artisan test
npm run build
```

Pengujian fitur utama meliputi jumlah katalog, keberadaan foto, halaman seluruh destinasi, struktur informasi, dan penanganan slug yang tidak ditemukan.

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
