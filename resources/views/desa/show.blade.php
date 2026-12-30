<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $desa['summary'] }}">
    <title>{{ $desa['name'] }} | Destinasi Wisata Bandar Lampung</title>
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
        <section class="py-10 sm:py-12 lg:py-16">
            <div class="site-container">
                <a href="{{ route('home') }}" class="site-link inline-flex min-h-11 items-center">Kembali ke daftar destinasi</a>
                <div class="mt-6 grid min-w-0 items-center gap-8 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] lg:gap-16">
                    <div class="max-w-2xl">
                        <h1 class="display-s">{{ $desa['name'] }}</h1>
                        <p class="mt-4 text-sm leading-6 text-muted">{{ $desa['location'] }}</p>
                        <p class="lead mt-5">{{ $desa['summary'] }}</p>
                        <a href="#informasi" class="site-link mt-7 inline-flex min-h-11 items-center">Kenali desa</a>
                    </div>
                    @if ($desa['hero_image'])
                        <figure class="media-frame hero-frame">
                            <img src="{{ asset($desa['hero_image']) }}" alt="{{ $desa['gallery_images'][0]['alt'] ?? 'Pemandangan ' . $desa['name'] }}" width="1200" height="900" fetchpriority="high">
                        </figure>
                    @endif
                </div>
            </div>
        </section>

        @if ($desa['content_note'])
            <aside class="content-note px-4 py-5 sm:px-6" aria-label="Catatan informasi">
                <div class="site-container leading-7">
                    <strong class="font-semibold text-ink">Informasi belum lengkap.</strong> {{ $desa['content_note'] }}
                </div>
            </aside>
        @endif

        <section id="informasi" class="py-12 sm:py-16 lg:py-20">
            <div class="site-container grid min-w-0 gap-6 md:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] md:items-start md:gap-12">
                <h2>Tentang desa</h2>
                <p class="lead max-w-3xl text-ink-2">{{ $desa['description'] }}</p>
            </div>
        </section>

        <section class="bg-paper-2 py-12 sm:py-16 lg:py-20">
            <div class="site-container">
                <h2>Keunggulan</h2>
                <div class="mt-8 grid min-w-0 gap-8 @if ($desa['image']) md:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] @endif md:items-start lg:gap-16">
                    @if ($desa['image'])
                        <figure class="media-frame">
                            <img src="{{ asset($desa['image']) }}" alt="Suasana {{ $desa['name'] }}" width="1200" height="900" loading="lazy">
                        </figure>
                    @else
                        <p class="leading-7 text-muted">Foto dan dokumentasi {{ $desa['name'] }} akan ditampilkan di sini setelah tersedia.</p>
                    @endif

                    @if (count($desa['advantages']))
                        <div class="ruled-list">
                            @foreach ($desa['advantages'] as $advantage)
                                <article class="py-5">
                                    <h3>{{ $advantage['title'] }}</h3>
                                    <p class="mt-2 leading-7 text-ink-2">{{ $advantage['description'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="leading-7 text-ink-2">Informasi keunggulan khusus desa ini akan ditambahkan setelah data dari pengelola tersedia.</p>
                    @endif
                </div>
            </div>
        </section>

        <section class="py-12 sm:py-16 lg:py-20">
            <div class="site-container">
                <h2>Sejarah dan cerita</h2>
                @if (count($desa['history']))
                    <div class="ruled-list mt-8 max-w-4xl">
                        @foreach ($desa['history'] as $story)
                            <p class="py-5 leading-8 text-ink-2">{{ $story }}</p>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 max-w-4xl leading-7 text-ink-2">Informasi sejarah {{ $desa['name'] }} akan dilengkapi setelah tersedia.</p>
                @endif
            </div>
        </section>

        <section id="produk" class="border-y border-rule bg-paper-2 py-12 sm:py-16 lg:py-20">
            <div class="site-container">
                <div class="max-w-2xl">
                    <h2>Budaya, wisata, dan produk lokal</h2>
                    <p class="mt-4 leading-7 text-ink-2">Kenali pengalaman dan karya yang memang ditawarkan oleh masyarakat setempat.</p>
                </div>
                @if (count($desa['products']))
                    <div id="potensi" class="mt-8 grid min-w-0 gap-x-8 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($desa['products'] as $product)
                            <article class="product-card min-w-0 pt-5" data-reveal>
                                @if ($product['image'])
                                    <figure class="product-image">
                                        <img src="{{ asset($product['image']) }}" alt="" width="1200" height="900" loading="lazy">
                                    </figure>
                                @endif
                                <div class="mt-5">
                                    <h3 class="mt-2">{{ $product['name'] }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-muted">{{ $product['category'] }}</p>
                                    <p class="mt-3 leading-7 text-ink-2">{{ $product['description'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p id="potensi" class="mt-8 border-t border-rule pt-5 leading-7 text-ink-2">Informasi tempat wisata dan produk lokal akan ditampilkan setelah data desa tersedia.</p>
                @endif
            </div>
        </section>

        <section id="kontak" class="py-12 sm:py-16 lg:py-20">
            <div class="site-container">
                <h2>Lokasi dan kontak</h2>
                <div class="mt-8 grid min-w-0 gap-8 md:grid-cols-2 md:gap-12">
                    <div class="space-y-4">
                        @if ($desa['address'])
                            <p class="leading-7 text-ink-2">{{ $desa['address'] }}</p>
                        @endif
                        @if ($desa['phone'])
                            <p><span class="font-semibold text-ink">Telepon:</span> <a href="tel:{{ preg_replace('/\s+/', '', $desa['phone']) }}" class="site-link">{{ $desa['phone'] }}</a></p>
                        @endif
                        @if ($desa['email'])
                            <p><span class="font-semibold text-ink">Email:</span> <a href="mailto:{{ $desa['email'] }}" class="site-link">{{ $desa['email'] }}</a></p>
                        @endif
                        @if ($desa['contact_note'])
                            <p class="text-sm leading-6 text-muted">{{ $desa['contact_note'] }}</p>
                        @endif
                        @if (!$desa['address'] && !$desa['phone'] && !$desa['email'])
                            <p class="text-sm leading-6 text-muted">Perkiraan alamat dapat dicari melalui nama destinasi pada peta; rincian akses dapat berubah.</p>
                        @endif
                    </div>
                    <div class="border-t border-rule pt-5 md:border-l md:border-t-0 md:pl-8 md:pt-0">
                        <p class="text-xl font-semibold leading-7 text-ink">{{ $desa['location'] }}</p>
                        <p class="mt-3 leading-7 text-ink-2">Alamat dan petunjuk akses tersedia di halaman ini.</p>
                        <p class="mt-3 leading-7 text-ink-2">{{ $desa['route_details'] }}</p>
                    </div>
                </div>
                @if ($desa['visitor_info']['facilities'] || $desa['visitor_info']['opening_hours'] || $desa['visitor_info']['ticket'] || $desa['visitor_info']['parking'])
                    <div class="mt-8 border-t border-rule pt-6">
                        <h3>Fasilitas dan akses kunjungan</h3>
                        <dl class="mt-5 grid gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-4">
                            @if ($desa['visitor_info']['opening_hours'])
                                <div>
                                    <dt class="font-semibold text-ink">Jam kunjungan</dt>
                                    <dd class="mt-2 leading-7 text-ink-2">{{ $desa['visitor_info']['opening_hours'] }}</dd>
                                </div>
                            @endif
                            @if ($desa['visitor_info']['parking'])
                                <div>
                                    <dt class="font-semibold text-ink">Parkir</dt>
                                    <dd class="mt-2 leading-7 text-ink-2">{{ $desa['visitor_info']['parking'] }}</dd>
                                </div>
                            @endif
                            @if ($desa['visitor_info']['facilities'])
                                <div class="sm:col-span-2 lg:col-span-1">
                                    <dt class="font-semibold text-ink">Fasilitas</dt>
                                    <dd class="mt-2">
                                        <ul class="grid gap-2 leading-7 text-ink-2">
                                            @foreach ($desa['visitor_info']['facilities'] as $facility)
                                                <li class="border-b border-rule pb-2">{{ $facility }}</li>
                                            @endforeach
                                        </ul>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                        @if ($desa['visitor_info']['notice'])
                            <p class="mt-5 text-sm leading-6 text-muted">{{ $desa['visitor_info']['notice'] }}</p>
                        @endif
                    </div>
                @endif
                <div class="mt-8 overflow-hidden rounded-2xl border border-rule bg-paper">
                    <iframe
                        class="h-[360px] w-full border-0 sm:h-[440px]"
                        src="https://www.google.com/maps?q={{ urlencode($desa['map_query']) }}&amp;output=embed"
                        title="Peta lokasi {{ $desa['name'] }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </section>
    </main>

    <x-footer />
</body>

</html>
