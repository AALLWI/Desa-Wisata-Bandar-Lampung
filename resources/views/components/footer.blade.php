<div class="tapis-ribbon" aria-hidden="true"></div>
<footer class="site-footer border-t border-rule">
    <div class="site-container grid gap-10 py-10 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)_minmax(0,1fr)] md:py-12">
        <div class="max-w-2xl">
            <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-3" aria-label="Jelajah Wisata Bandar Lampung, beranda">
                <img class="h-9 w-9 shrink-0 object-contain" src="{{ asset('img/identitas/logo-kota-bandar-lampung-transparan.webp') }}" alt="" width="48" height="48">
                <span class="text-xl font-semibold text-ink">Jelajah Wisata</span>
            </a>
            <p class="mt-4 leading-7 text-ink-2">Portal informasi untuk mengenal profil, budaya, wisata, dan destinasi pilihan di Bandar Lampung.</p>
            <p class="mt-3 text-sm text-muted">Informasi destinasi wisata di Bandar Lampung.</p>
        </div>
        <div>
            <h2 class="text-lg font-semibold tracking-normal">Jelajahi destinasi</h2>
            <ul class="mt-3 space-y-1">
                @foreach (config('desa') as $slug => $desa)
                    <li><a href="{{ route('desa.show', ['slug' => $slug]) }}" class="inline-flex min-h-11 items-center font-semibold">{{ $desa['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="text-lg font-semibold tracking-normal">Kontak &amp; sumber foto</h2>
            <p class="mt-3 leading-7 text-ink-2">Alamat dan kontak pengelola tersedia di halaman masing-masing desa.</p>
            <a href="{{ route('home') }}#daftar-desa" class="site-link mt-2 inline-flex min-h-11 items-center">Lihat kontak desa</a>
            <p class="photo-source-note mt-3">Foto berasal dari galeri resmi atau sumber terbuka. Perkiraan kredit fotografer belum dicantumkan.</p>
        </div>
    </div>
</footer>
