<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesaPagesTest extends TestCase
{
    public function test_catalog_lists_all_configured_villages(): void
    {
        $this->assertGreaterThanOrEqual(48, config('desa'));

        $response = $this->get('/');

        $response->assertOk();

        foreach (config('desa') as $desa) {
            $response->assertSee($desa['name']);
        }
    }

    public function test_homepage_shows_every_configured_village_photo(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Destinasi wisata di daerah Bandar Lampung')
            ->assertSee('Daftar destinasi wisata')
            ->assertSee(asset('img/desa/negeri-olok-gading/rumah-adat.webp'), false);

        foreach (config('desa') as $desa) {
            foreach ($desa['gallery_images'] as $photo) {
                $response->assertSee(asset($photo['image']), false);
            }
        }
    }

    public function test_configured_village_image_files_exist(): void
    {
        $paths = [];

        foreach (config('desa') as $desa) {
            $paths[] = $desa['hero_image'];
            $paths[] = $desa['image'];

            foreach ($desa['gallery_images'] as $photo) {
                $paths[] = $photo['image'];
            }

            foreach ($desa['products'] as $product) {
                if ($product['image']) {
                    $paths[] = $product['image'];
                }
            }
        }

        $paths[] = 'img/identitas/logo-kota-bandar-lampung-transparan.webp';

        foreach (array_unique($paths) as $path) {
            $this->assertFileExists(public_path($path), $path);
        }
    }

    public function test_each_village_has_the_shared_information_sections(): void
    {
        foreach (array_keys(config('desa')) as $slug) {
            $this->get("/desa/{$slug}")
                ->assertOk()
                ->assertSee('Keunggulan')
                ->assertSee('Sejarah dan cerita')
                ->assertSee('Budaya, wisata, dan produk lokal')
                ->assertSee('Lokasi dan kontak')
                ->assertSee('Peta lokasi')
                ->assertDontSee('Sumber dan izin foto')
                ->assertDontSee('Informasi kunjungan')
                ->assertDontSee('Tempat wisata dan kegiatan');
        }
    }

    public function test_village_pages_keep_local_tourism_details_without_product_prices(): void
    {
        $this->get('/desa/sumberagung')
            ->assertOk()
            ->assertSee('Paket agroforestry kopi')
            ->assertSee('0895 6098 38717')
            ->assertDontSee('Penjual/pengelola:')
            ->assertDontSee('Harga:')
            ->assertDontSee('Rp85.000')
            ->assertDontSee('Rp15.000');

        $this->get('/desa/lengkung-langit')
            ->assertOk()
            ->assertSee('Foodcourt & kuliner lokal')
            ->assertDontSee('Rp10.000');

        $this->get('/desa/263-tahura-wan-abdul-racman')
            ->assertOk()
            ->assertSee('Fasilitas dan akses kunjungan')
            ->assertSee('Area parkir')
            ->assertSee('Toilet');

        $this->get('/desa/negeri-olok-gading')
            ->assertOk()
            ->assertSee('telah berdiri sejak 1638')
            ->assertDontSee('Eka Febriani / Lampung Geh')
            ->assertDontSee('Sumber asli, pemilik/fotografer, dan izin penggunaan foto lokal di proyek ini belum tercatat.');
    }

    public function test_village_pages_do_not_link_to_external_websites(): void
    {
        foreach (array_keys(config('desa')) as $slug) {
            $this->get("/desa/{$slug}")
                ->assertOk()
                ->assertDontSee('target="_blank"')
                ->assertDontSee('Buka peta')
                ->assertDontSee('Lihat sumber produk')
                ->assertSee('https://www.google.com/maps?q=', false)
                ->assertSee('output=embed', false);
        }
    }

    public function test_unknown_village_slug_returns_not_found(): void
    {
        $this->get('/desa/tidak-ada')->assertNotFound();
    }
}
