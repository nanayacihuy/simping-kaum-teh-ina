{{-- Kerangka halaman publik: navbar, isi (@yield), footer. --}}
<!DOCTYPE html>
<html lang="id" class="w-full overflow-x-hidden">
<head>
    @include('partials.head')
    <title>@yield('title', 'Simping Kaum Teh Ina') — Purwakarta</title>
    <meta name="description" content="@yield('description', 'Simping Kaum Teh Ina, kuliner warisan khas Purwakarta sejak 1903, dipanggang tanpa minyak.')">
</head>
<body class="w-full overflow-x-hidden font-sans antialiased">
@php
    $waUrl = wa_url($site);
    $mapsUrl = config('site.maps_url');
    $address = site_value($site, 'address');
    $instagramUrl = site_value($site, 'instagram');
    $instagramHandle = config('site.instagram_handle');
    $menu = [
        ['Beranda', 'beranda', route('beranda')],
        ['Katalog', 'katalog', route('katalog')],
        ['Profil', 'profil', route('profil')],
        ['Artikel', 'artikel.*', route('artikel.index')],
        ['Galeri', 'galeri', route('galeri')],
        ['Kontak', 'kontak', route('kontak')],
        ['Media Sosial', 'media-sosial', route('media-sosial')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-[#E6DCCD] bg-cream/95 backdrop-blur">
    <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-5 lg:px-8" aria-label="Navigasi utama">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3" aria-label="Simping Kaum Teh Ina">
            @include('partials.logo', ['size' => 'h-11 w-11'])
            <span>
                <span class="block font-display text-base font-bold leading-tight text-terra">SIMPING KAUM</span>
                <span class="block text-[10px] uppercase tracking-[0.18em] text-warmgray">Teh Ina · Purwakarta</span>
            </span>
        </a>

        <div class="hidden items-center gap-6 lg:flex">
            @foreach ($menu as [$label, $pattern, $url])
                <a href="{{ $url }}" class="text-sm transition hover:text-terra {{ request()->routeIs($pattern) ? 'font-semibold text-terra' : 'text-cocoa' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-full bg-terra px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#a93d28]">Pesan Sekarang</a>
        </div>

        <button id="nav-toggle" type="button" class="rounded-lg border border-[#E6DCCD] p-2 text-xl leading-none lg:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-mobile">☰</button>
    </nav>
    <div id="nav-mobile" class="hidden border-t border-[#E6DCCD] bg-cream px-5 pb-5 lg:hidden">
        @foreach ($menu as [$label, $pattern, $url])
            <a href="{{ $url }}" class="block border-l-4 py-3 pl-3 text-sm {{ request()->routeIs($pattern) ? 'border-terra font-semibold text-terra' : 'border-transparent text-cocoa' }}">{{ $label }}</a>
        @endforeach
        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 block rounded-full bg-terra px-5 py-3 text-center text-sm font-semibold text-white">Pesan Sekarang</a>
    </div>
</header>

<main class="w-full overflow-x-clip">@yield('content')</main>

<footer class="bg-terra px-5 pb-6 pt-14 text-cream lg:px-8">
    <div class="mx-auto grid max-w-7xl gap-10 sm:grid-cols-2 lg:grid-cols-[1.5fr_1.4fr_1.2fr_1fr] lg:gap-8">
        <div>
            <p class="font-display text-xl font-semibold leading-snug">{{ $site->company_name }}<br>— PURWAKARTA</p>
            <p class="mt-4 max-w-xs text-sm leading-7 text-cream/85">Kuliner warisan panggang tanpa minyak sejak 1903 dari Kampung Kaum, Cipaisan, Purwakarta.</p>
        </div>
        <nav aria-label="Menu footer">
            <h2 class="text-sm font-bold tracking-wide">Menu</h2>
            @php($footerMenu = [
                [['Beranda', route('beranda')], ['Profil', route('profil')], ['Galeri', route('galeri')], ['Media Sosial', route('media-sosial')]],
                [['Katalog', route('katalog')], ['Artikel', route('artikel.index')], ['Kontak', route('kontak')]],
            ])
            <div class="mt-4 grid grid-cols-2 gap-x-6 text-sm text-cream/85">
                @foreach ($footerMenu as $column)
                    <ul class="space-y-3">
                        @foreach ($column as [$label, $url])
                            <li><a class="hover:text-white hover:underline" href="{{ $url }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </nav>
        <div>
            <h2 class="text-sm font-bold tracking-wide">Lokasi</h2>
            <address class="mt-4 text-sm not-italic leading-6 text-cream/85">
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline" title="Buka lokasi di Google Maps">{{ $address }}</a>
            </address>
        </div>
        <div>
            <h2 class="text-sm font-bold tracking-wide">Media Sosial</h2>
            <ul class="mt-4 space-y-3 text-sm text-cream/85">
                <li>
                    <a class="inline-flex items-center gap-2 hover:text-white hover:underline" href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">
                        @include('partials.icon', ['name' => 'whatsapp', 'class' => 'h-3.5 w-3.5']) {{ wa_display($site) }}
                    </a>
                </li>
                <li>
                    <a class="inline-flex items-center gap-2 hover:text-white hover:underline" href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer">
                        @include('partials.icon', ['name' => 'instagram', 'class' => 'h-3.5 w-3.5']) {{ $instagramHandle }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="mx-auto mt-10 flex max-w-7xl flex-col gap-2 border-t border-cream/40 pt-5 text-xs text-cream/85 sm:flex-row sm:items-center sm:justify-between">
        <p>© {{ date('Y') }} {{ $site->company_name }}. Hak cipta dilindungi.</p>
        <a href="{{ route('login') }}" class="hover:text-white hover:underline">Login Pengelola</a>
    </div>
</footer>

<script>
    (() => {
        const btn = document.getElementById('nav-toggle');
        const menu = document.getElementById('nav-mobile');
        btn?.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    })();
</script>
<script>
// Animasi muncul saat di-scroll
const elemen = document.querySelectorAll('.muncul-scroll');
if ('IntersectionObserver' in window) {
    const pengamat = new IntersectionObserver((daftar) => {
        daftar.forEach((item) => {
            if (!item.isIntersecting) return; // belum terlihat
            item.target.classList.remove('opacity-0', 'translate-y-6');
            item.target.classList.add('opacity-100', 'translate-y-0');
            pengamat.unobserve(item.target); // cukup sekali
        });
    });
    // Disembunyikan lewat JS, jadi konten tetap tampil kalau JS mati
    elemen.forEach((el) => { el.classList.add('opacity-0', 'translate-y-6', 'transition', 'duration-700'); pengamat.observe(el); });
}
</script>
</body>
</html>
