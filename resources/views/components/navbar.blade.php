<nav class="site-header" aria-label="Navigasi utama" x-data="{ isOpen: false }">
    <div class="site-container flex min-h-16 items-center justify-between gap-6 py-3">
        <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3" aria-label="Jelajah Wisata Bandar Lampung, beranda">
            <img class="h-10 w-10 shrink-0 object-contain" src="{{ asset('img/identitas/logo-kota-bandar-lampung-transparan.webp') }}" alt="" width="48" height="48">
            <span class="text-lg font-semibold">Jelajah Wisata</span>
        </a>

        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ route('home') }}" class="min-h-11 py-2 font-semibold" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('home') }}#daftar-desa" class="min-h-11 py-2 font-semibold">Jelajahi destinasi</a>
        </div>

        <button type="button" @click="isOpen = !isOpen" :aria-expanded="isOpen.toString()"
            aria-controls="mobile-menu" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-[10px] border border-rule px-2 md:hidden">
            <span class="visually-hidden" x-text="isOpen ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div x-show="isOpen" x-cloak id="mobile-menu" class="mobile-menu border-t border-paper-3 px-4 py-3 md:hidden">
        <a href="{{ route('home') }}" class="flex min-h-11 items-center px-3" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
        <a href="{{ route('home') }}#daftar-desa" class="mt-1 flex min-h-11 items-center px-3">Jelajahi destinasi</a>
    </div>
    <div class="tapis-ribbon" aria-hidden="true"></div>
</nav>
