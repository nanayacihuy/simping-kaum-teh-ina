{{-- Kerangka panel: menu samping sesuai role dan isi halaman. --}}
<!DOCTYPE html>
<html lang="id" class="w-full overflow-x-hidden">
<head>
    @include('partials.head')
    <title>@yield('title') — Panel {{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }} Simping Kaum</title>
    <style>
        body { background: #F7F5F1; }
        .a-card { background: #fff; border: 1px solid #E8E4DC; border-radius: 1rem; padding: 1.25rem; }
        .a-label { display: block; margin-bottom: .35rem; font-size: .75rem; font-weight: 600; color: #2C1E16; }
        .a-input { width: 100%; border: 1px solid #E6DCCD; background: #FAF6F0; border-radius: .75rem; padding: .6rem .8rem; font-size: .85rem; outline: none; }
        .a-input:focus { border-color: #C84B31; box-shadow: 0 0 0 3px rgba(200,75,49,.15); }
        .a-btn { display: inline-block; background: #C84B31; color: #fff; border-radius: .75rem; padding: .65rem 1.1rem; font-size: .75rem; font-weight: 600; }
        .a-btn:hover { background: #a93d28; }
        .a-link { font-size: .75rem; font-weight: 600; color: #C84B31; cursor: pointer; }
        .a-link:hover { text-decoration: underline; }
        .a-table { width: 100%; font-size: .8rem; border-collapse: collapse; }
        .a-table th { text-align: left; font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; color: #5C4D43; padding: .6rem; border-bottom: 1px solid #EEEAE3; }
        .a-table td { padding: .7rem .6rem; border-bottom: 1px solid #F1EEE8; vertical-align: top; }
        .nav-link { display: flex; align-items: center; gap: .5rem; width: 100%; border-radius: .75rem; padding: .65rem .75rem; font-size: .85rem; color: #5C4D43; }
        .nav-link:hover { background: #EFE6D8; color: #C84B31; }
        .nav-link.active { background: #C84B3114; color: #C84B31; font-weight: 600; }
    </style>
</head>
<body class="w-full overflow-x-hidden font-sans antialiased">
@php
    $user = auth()->user();
    $unread = \App\Models\Message::where('is_read', false)->count();
    // Format: [label, pola route aktif (string/array), url, badge]
    $items = [
        ['Dashboard', 'admin.dashboard', route('admin.dashboard'), null],
        ['Katalog / Daftar Menu', 'admin.products.*', route('admin.products.index'), null],
        ['Review', 'admin.reviews.*', route('admin.reviews.index'), $unread],
    ];
    if ($user->isAdmin()) {
        $items[] = ['Pemesanan', 'admin.orders.*', route('admin.orders.index'), \App\Models\Order::where('status', 'baru')->count()];
        $items[] = ['Laporan Penjualan', 'admin.reports.*', route('admin.reports.sales'), null];
    } else {
        $items[] = ['Artikel', ['admin.posts.*', 'admin.categories.*'], route('admin.posts.index'), null];
        $items[] = ['Galeri', 'admin.galleries.*', route('admin.galleries.index'), null];
        $items[] = ['Profil Perusahaan', 'admin.profile*', route('admin.profile'), null];
        $items[] = ['Pengaturan Web', 'admin.settings.*', route('admin.settings.edit'), null];
        $items[] = ['Manajemen User', 'admin.users.*', route('admin.users.index'), null];
    }
@endphp
<div class="min-h-screen w-full overflow-x-clip lg:flex">
    <div id="overlay" class="fixed inset-0 z-40 hidden bg-cocoa/40 lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col border-r border-[#E8E4DC] bg-white transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="flex h-[76px] items-center justify-between border-b border-[#EEEAE3] px-5">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                @include('partials.logo', ['size' => 'h-10 w-10'])
                <span>
                    <span class="block font-display text-sm font-bold text-terra">SIMPING KAUM</span>
                    <span class="mt-0.5 block text-[10px] uppercase tracking-[0.18em] text-warmgray">{{ $user->isAdmin() ? 'Admin Toko' : 'Editor Konten' }}</span>
                </span>
            </a>
            <button id="sidebar-close" type="button" class="rounded-lg p-2 text-warmgray hover:bg-sand lg:hidden" aria-label="Tutup menu">×</button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Menu panel">
            @foreach ($items as [$label, $pattern, $url, $badge])
                <a href="{{ $url }}" class="nav-link {{ request()->routeIs(...(array) $pattern) ? 'active' : '' }}">
                    <span>{{ $label }}</span>
                    @if ($badge)<span class="ml-auto rounded-full bg-terra px-2 py-0.5 text-[10px] text-white">{{ $badge }}</span>@endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-[#EEEAE3] p-4">
            <a href="{{ route('beranda') }}" class="nav-link" target="_blank" rel="noopener">Lihat Website</a>
            <div class="mt-3 rounded-xl bg-sand/70 p-3">
                <p class="truncate text-xs font-semibold">{{ $user->name }}</p>
                <p class="mt-0.5 text-[10px] text-warmgray">{{ $user->isAdmin() ? 'Admin' : 'Editor' }}</p>
            </div>
            <form class="mt-2" method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link" type="submit">Keluar</button></form>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-30 flex h-[76px] items-center gap-3 border-b border-[#E8E4DC] bg-white/95 px-4 backdrop-blur sm:px-7 lg:px-9">
            <button id="sidebar-open" type="button" class="rounded-xl border border-[#E8E4DC] p-2 text-cocoa lg:hidden" aria-label="Buka menu">☰</button>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-warmgray">Simping Kaum Teh Ina</p>
                <p class="text-sm font-semibold">@yield('title')</p>
            </div>
        </header>

        <main class="w-full mx-auto max-w-[1500px] px-4 py-6 sm:px-7 sm:py-8 lg:px-9">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
<script>
    (() => {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const toggle = (open) => {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay.classList.toggle('hidden', !open);
        };
        document.getElementById('sidebar-open').addEventListener('click', () => toggle(true));
        document.getElementById('sidebar-close').addEventListener('click', () => toggle(false));
        overlay.addEventListener('click', () => toggle(false));
    })();

    // Cek ukuran foto sebelum dikirim agar tidak gagal diam-diam di server.
    document.addEventListener('change', (e) => {
        const input = e.target;
        if (!(input instanceof HTMLInputElement) || input.type !== 'file' || !input.dataset.maxKb) return;
        const file = input.files && input.files[0];
        if (file && file.size > Number(input.dataset.maxKb) * 1024) {
            alert('Ukuran foto ' + (file.size / 1048576).toFixed(1) + ' MB melebihi batas ' + (input.dataset.maxKb / 1024).toFixed(1) + ' MB. Pilih foto yang lebih kecil.');
            input.value = '';
        }
    });
</script>
</body>
</html>
