<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesaPagesTest extends TestCase
{
    public function test_catalog_lists_all_configured_villages(): void
    {
        $this->assertCount(3, config('desa'));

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
            ->assertSee('Jelajah desa wisata Bandar Lampung');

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
            $this->assertTrue(view()->exists("desa.{$slug}"));

            $this->get("/desa/{$slug}")
                ->assertOk()
                ->assertSee('Keunggulan')
                ->assertSee('Sejarah dan cerita')
                ->assertSee('Wisata dan produk')
                ->assertSee('Lokasi dan kontak');
        }
    }

    public function test_unknown_village_slug_returns_not_found(): void
    {
        $this->get('/desa/tidak-ada')->assertNotFound();
    }
}
