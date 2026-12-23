{{-- Beranda. Data dari PageController@home. --}}
@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
    {{-- Hero --}}
    <section class="muncul-scroll mx-auto grid max-w-7xl items-center gap-10 px-5 py-14 sm:py-20 lg:grid-cols-2 lg:px-8">
        <div>
            <span class="inline-flex rounded-full border border-terra/20 bg-terra/10 px-4 py-2 text-[10px] font-bold tracking-[0.16em] text-terra sm:text-xs">KULINER WARISAN KHAS PURWAKARTA</span>
            <h1 class="mt-5 font-display text-4xl font-semibold leading-tight sm:text-5xl">Warisan Rasa Otentik Purwakarta Sejak 1903</h1>
            <p class="mt-5 text-sm leading-7 text-warmgray sm:text-base">Nikmati simping renyah khas Kampung Kaum, Cipaisan, Purwakarta. Dipanggang menggunakan cetakan tanah liat tradisional tanpa minyak.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('katalog') }}" class="rounded-full bg-terra px-7 py-3.5 text-sm font-semibold text-white hover:bg-[#a93d28] transition duration-300 hover:-translate-y-1 hover:shadow-lg">Lihat Katalog</a>
                <a href="{{ route('kontak') }}" class="rounded-full border border-cocoa/20 px-7 py-3.5 text-sm font-semibold transition hover:border-terra hover:text-terra">Hubungi Kami</a>
            </div>
        </div>
        {{-- Logo hero mengambang --}}
        <div class="animasi-melayang flex justify-center">
            @include('partials.logo', ['size' => 'h-64 w-64 sm:h-80 sm:w-80 shadow-xl'])
        </div>
    </section>

    {{-- Keunggulan --}}
    <section class="muncul-scroll bg-sand/60 px-5 py-14 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Tanpa Minyak', 'Dipanggang, bukan digoreng.'],
                ['Cetakan Tanah Liat', 'Proses pemanggangan tradisional.'],
                ['Resep Sejak 1903', 'Diwariskan lintas generasi.'],
                ['Perajin Lokal', 'Dibuat dengan teliti di Kampung Kaum.'],
            ] as [$title, $text])
                <div class="rounded-2xl border border-[#E6DCCD] bg-white p-6 text-center">
                    <h2 class="font-display text-lg font-semibold text-terra">{{ $title }}</h2>
                    <p class="mt-2 text-sm text-warmgray">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Preview katalog --}}
    <section class="muncul-scroll mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-bold tracking-[0.2em] text-terra">KATALOG</span>
            <h2 class="mt-3 font-display text-3xl font-semibold sm:text-4xl">Varian Simping Kaum</h2>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($products as $product)
                @include('public.partials.product-card', ['product' => $product])
            @empty
                <p class="col-span-full text-center text-sm text-warmgray">Katalog sedang disiapkan.</p>
            @endforelse
        </div>
        <div class="mt-9 text-center"><a href="{{ route('katalog') }}" class="font-semibold text-terra hover:text-[#a93d28]">Lihat Semua Varian →</a></div>
    </section>

    {{-- Artikel terbaru --}}
    @if ($articles->isNotEmpty())
        <section class="muncul-scroll border-t border-[#E6DCCD] bg-sand/60 px-5 py-16 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex items-end justify-between gap-4">
                    <h2 class="font-display text-3xl font-semibold">Artikel Terbaru</h2>
                    <a href="{{ route('artikel.index') }}" class="text-sm font-semibold text-terra hover:underline">Semua Artikel →</a>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($articles as $article)
                        <a href="{{ route('artikel.show', $article->slug) }}" class="block overflow-hidden rounded-2xl bg-cream shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                            <div class="overflow-hidden"><img class="aspect-[16/9] w-full object-cover transition duration-500 hover:scale-105" src="{{ $article->image_url }}" alt="{{ $article->image_alt ?: $article->title }}" loading="lazy"></div>
                            <div class="p-5">
                                <span class="text-[10px] font-bold uppercase tracking-wide text-terra">{{ $article->category->name }}</span>
                                <h3 class="mt-2 font-display text-xl font-semibold">{{ $article->title }}</h3>
                                <p class="mt-2 text-sm text-warmgray">{{ \Illuminate\Support\Str::limit($article->excerpt, 120) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Galeri pilihan --}}
    @if ($galleries->isNotEmpty())
        <section class="muncul-scroll mx-auto max-w-7xl px-5 py-16 lg:px-8">
            <div class="mb-8 flex items-end justify-between gap-4">
                <h2 class="font-display text-3xl font-bold text-cocoa">Galeri Pilihan</h2>
                <a href="{{ route('galeri') }}" class="shrink-0 text-sm font-semibold text-terra hover:underline">Lihat Galeri →</a>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($galleries as $item)
                    <div class="group aspect-[4/3] overflow-hidden rounded-xl bg-sand shadow-sm transition duration-300 hover:shadow-lg">
                        @if ($item->isVideo())
                            <video class="h-full w-full object-cover" src="{{ $item->image_url }}" controls preload="metadata" playsinline></video>
                        @else
                            <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $item->image_url }}" alt="{{ $item->alt_text ?: $item->title }}" loading="lazy">
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Testimoni (8 kolom) dan form ulasan (4 kolom), berdampingan mulai lebar 1024px --}}
    <section id="review" class="muncul-scroll border-t border-[#E6DCCD] bg-[#F3E8D7] px-5 py-16 sm:py-20 lg:px-8">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-stretch gap-8 lg:grid-cols-12">
            <div class="flex min-w-0 flex-col lg:col-span-8">
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-terra">KATA MEREKA</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-cocoa sm:text-4xl">Cerita dari Penikmat Simping Kaum</h2>

                <div class="mt-8 grid flex-1 grid-cols-1 gap-4 md:grid-cols-3">
                    @forelse ($reviews as $review)
                        <article class="flex min-w-0 flex-col justify-between gap-6 break-words rounded-xl border border-[#E6DCCD] bg-[#FBF9F5] p-6">
                            <p class="text-sm leading-7 text-warmgray">“{{ \Illuminate\Support\Str::limit($review->message, 220) }}”</p>
                            <p class="text-sm font-semibold text-cocoa">— {{ $review->name }}</p>
                        </article>
                    @empty
                        <p class="col-span-full text-sm text-warmgray">Belum ada review. Jadilah yang pertama berbagi pengalaman Anda.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-[#E6DCCD] bg-white p-6 shadow-sm lg:col-span-4">
                <h3 class="mb-5 font-display text-xl font-bold text-cocoa">Bagikan Pengalaman Anda</h3>
                @include('public.partials.testimonial-form')
            </div>
        </div>
    </section>
@endsection
