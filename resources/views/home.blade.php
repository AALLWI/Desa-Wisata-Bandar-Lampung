<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Jelajahi informasi destinasi wisata alam, budaya, buatan, dan hiburan di Bandar Lampung.">
    <title>Destinasi Wisata Daerah Bandar Lampung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            @php
                $featuredDesa = $desaList['negeri-olok-gading'] ?? reset($desaList);
                $featuredPhoto = $featuredDesa['gallery_images'][0] ?? null;
                $featuredSlug = array_key_exists('negeri-olok-gading', $desaList) ? 'negeri-olok-gading' : array_key_first($desaList);
                $otherDesaList = array_slice(
                    array_diff_key($desaList, $featuredSlug ? [$featuredSlug => true] : []),
                    0,
                    3,
                    true
                );
            @endphp
            <div class="site-container grid min-w-0 items-center gap-8 lg:grid-cols-[minmax(0,0.78fr)_minmax(0,1.22fr)] lg:gap-12">
                <div class="max-w-2xl">
                    <p class="hero-kicker mb-4">Bandar Lampung · Kota Kain Tapis</p>
                    <h1 class="display-s">Destinasi wisata di daerah Bandar Lampung</h1>
                    <p class="lead mt-5">Telusuri destinasi alam, budaya, buatan, dan hiburan di Kota Bandar Lampung.</p>
                    <a href="#daftar-desa" class="tapis-button mt-7">Telusuri daftar destinasi</a>
                </div>

                @if ($featuredPhoto)
                    <div class="home-showcase" role="group" aria-label="Pilih destinasi wisata untuk melihat profilnya" data-card-selector data-reveal>
                        <a href="{{ route('desa.show', ['slug' => $featuredSlug]) }}" class="home-showcase__card is-active" data-selection-card>
                            <img src="{{ asset($featuredPhoto['image']) }}" alt="{{ $featuredPhoto['alt'] }}" width="1200" height="1000" fetchpriority="high">
                            <span class="home-showcase__caption">
                                <span class="home-showcase__detail">{{ $featuredPhoto['caption'] }}</span>
                                <span class="home-showcase__title">{{ $featuredDesa['name'] }}</span>
                            </span>
                        </a>
                        @foreach ($otherDesaList as $slug => $desa)
                            @php($photo = $desa['gallery_images'][0] ?? null)
                            @if ($photo)
                                <a href="{{ route('desa.show', ['slug' => $slug]) }}" class="home-showcase__card" data-selection-card>
                                    <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] }}" width="1200" height="1000" loading="lazy">
                                    <span class="home-showcase__caption">
                                        <span class="home-showcase__detail">{{ $photo['caption'] }}</span>
                                        <span class="home-showcase__title">{{ $desa['name'] }}</span>
                                    </span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="daftar-desa" class="border-t border-rule py-12 sm:py-16">
            <div class="site-container">
                <div class="max-w-2xl">
                    <h2>Daftar destinasi wisata</h2>
                    <div class="tapis-ribbon mt-5 max-w-48" aria-hidden="true"></div>
                    <p class="mt-4 max-w-2xl leading-7 text-ink-2">Buka profil untuk melihat sejarah, potensi, dan informasi kunjungan.</p>
                </div>

                <div class="mt-8">
                    @foreach ($desaList as $slug => $desa)
                        <article class="directory-row py-6" data-reveal>
                            <div class="grid min-w-0 gap-4 md:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)_auto] md:items-center md:gap-8">
                                <div class="min-w-0">
                                    <h3 class="text-2xl">
                                        <a id="desa-{{ $slug }}" href="{{ route('desa.show', ['slug' => $slug]) }}" class="site-link">{{ $desa['name'] }}</a>
                                    </h3>
                                    <p class="mt-2 text-sm leading-6 text-muted">{{ $desa['location'] }}</p>
                                </div>
                                <p class="leading-7 text-ink-2">{{ $desa['summary'] }}</p>
                                <a href="{{ route('desa.show', ['slug' => $slug]) }}" class="tapis-button self-start md:self-center">Lihat halaman desa</a>
                            </div>

                            @if (count($desa['gallery_images']) > 0)
                                <div class="mt-5 grid min-w-0 grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" aria-label="Galeri {{ $desa['name'] }}">
                                    @foreach ($desa['gallery_images'] as $photo)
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
