<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Jelajahi informasi desa wisata, budaya, produk lokal, dan potensi desa di Bandar Lampung.">
    <title>Jelajah Desa | Informasi Desa Wisata</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-paper font-body text-ink-2">
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>
    <x-navbar />

    <main id="main-content" class="main-content">
        <section class="py-12 sm:py-14 lg:py-16">
            <div class="site-container grid min-w-0 items-center gap-8 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] lg:gap-16">
                <div class="max-w-2xl">
                    <h1 class="display-s">Jelajah desa wisata Bandar Lampung</h1>
                    <p class="lead mt-5">Temukan profil, budaya, wisata, dan produk lokal dari desa-desa pilihan.</p>
                    <a href="#daftar-desa" class="primary-link mt-7">Telusuri daftar desa</a>
                </div>

                <div class="grid grid-cols-3 gap-3" aria-label="Foto dari desa wisata di Bandar Lampung">
                    @foreach ($desaList as $desa)
                        @php($photo = $desa['gallery_images'][0] ?? null)
                        @if ($photo)
                            <figure class="min-w-0">
                                <div class="media-frame aspect-[3/4]">
                                    <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] }}" width="900" height="1200" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                                </div>
                                <figcaption class="media-caption text-xs">{{ $desa['name'] }}</figcaption>
                            </figure>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>

        <section id="daftar-desa" class="border-t border-rule py-12 sm:py-16">
            <div class="site-container">
                <div class="max-w-2xl">
                    <h2>Jelajahi desa</h2>
                    <p class="mt-4 max-w-2xl leading-7 text-ink-2">Buka profil untuk melihat sejarah, potensi, dan informasi kunjungan.</p>
                </div>

                <div class="mt-8">
                    @foreach ($desaList as $slug => $desa)
                        <article class="directory-row py-6">
                            <div class="grid min-w-0 gap-4 md:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)_auto] md:items-center md:gap-8">
                                <div class="min-w-0">
                                    <h3 class="text-2xl">
                                        <a id="desa-{{ $slug }}" href="{{ route('desa.show', ['slug' => $slug]) }}" class="site-link">{{ $desa['name'] }}</a>
                                    </h3>
                                    <p class="mt-2 text-sm leading-6 text-muted">{{ $desa['location'] }}</p>
                                </div>
                                <p class="leading-7 text-ink-2">{{ $desa['summary'] }}</p>
                                <a href="{{ route('desa.show', ['slug' => $slug]) }}" class="site-link inline-flex min-h-11 items-center self-start md:self-center">Lihat halaman desa</a>
                            </div>

                            @if (count($desa['gallery_images']) > 1)
                                <div class="mt-5 grid min-w-0 grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" aria-label="Galeri {{ $desa['name'] }}">
                                    @foreach (array_slice($desa['gallery_images'], 1) as $photo)
                                        <figure class="min-w-0">
                                            <div class="media-frame">
                                                <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] }}" width="1200" height="900" loading="lazy">
                                            </div>
                                            <figcaption class="media-caption">{{ $photo['caption'] }}</figcaption>
                                        </figure>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <x-footer />
</body>

</html>
