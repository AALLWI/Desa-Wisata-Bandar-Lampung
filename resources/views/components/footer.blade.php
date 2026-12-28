<footer class="site-footer border-t border-rule">
    <div class="site-container grid gap-10 py-10 md:grid-cols-[minmax(0,1.4fr)_minmax(0,0.6fr)] md:py-12">
        <div class="max-w-2xl">
            <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-3" aria-label="Jelajah Desa, beranda">
                <img class="h-9 w-9 shrink-0 object-contain" src="{{ asset('img/identitas/logo-kota-bandar-lampung-transparan.webp') }}" alt="" width="48" height="48">
                <span class="text-xl font-semibold text-ink">Jelajah Desa</span>
            </a>
            <p class="mt-4 leading-7 text-ink-2">Portal informasi untuk mengenal profil, budaya, wisata, dan produk lokal dari berbagai desa.</p>
            <p class="mt-3 text-sm text-muted">Informasi desa wisata di Bandar Lampung.</p>
        </div>
        <div>
            <h2 class="text-lg font-semibold tracking-normal">Jelajahi desa</h2>
            <ul class="mt-3 space-y-1">
                @foreach (config('desa') as $slug => $desa)
                    <li><a href="{{ route('desa.show', ['slug' => $slug]) }}" class="inline-flex min-h-11 items-center font-semibold">{{ $desa['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</footer>
