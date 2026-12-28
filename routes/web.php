<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['desaList' => config('desa')]);
})->name('home');

Route::get('/desa/{slug}', function (string $slug) {
    $desaList = config('desa', []);

    abort_unless(array_key_exists($slug, $desaList) && view()->exists("desa.{$slug}"), 404);

    return view("desa.{$slug}");
})->name('desa.show');

Route::redirect('/profil_lengkap_desa', '/desa/sumberagung');
Route::redirect('/daftar_wisata', '/desa/sumberagung#potensi');
Route::redirect('/paket_wisata', '/desa/sumberagung#produk');
Route::redirect('/kontak', '/desa/sumberagung#kontak');
Route::redirect('/wisata', '/desa/sumberagung#potensi');
