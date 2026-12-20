@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
    {{-- Hero --}}
    <section class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-14 sm:py-20 lg:grid-cols-2 lg:px-8">
        <div>
            <span class="inline-flex rounded-full border border-terra/20 bg-terra/10 px-4 py-2 text-[10px] font-bold tracking-[0.16em] text-terra sm:text-xs">KULINER WARISAN KHAS PURWAKARTA</span>
            <h1 class="mt-5 font-display text-4xl font-semibold leading-tight sm:text-5xl">Warisan Rasa Otentik Purwakarta Sejak 1903</h1>
            <p class="mt-5 text-sm leading-7 text-warmgray sm:text-base">Nikmati simping renyah khas Kampung Kaum, Cipaisan, Purwakarta. Dipanggang menggunakan cetakan tanah liat tradisional tanpa minyak.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('katalog') }}" class="rounded-full bg-terra px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-[#a93d28]">Lihat Katalog</a>
                <a href="{{ route('kontak') }}" class="rounded-full border border-cocoa/20 px-7 py-3.5 text-sm font-semibold transition hover:border-terra hover:text-terra">Hubungi Kami</a>
            </div>
        </div>
        <div class="flex justify-center">
            @include('partials.logo', ['size' => 'h-64 w-64 sm:h-80 sm:w-80 shadow-xl'])
        </div>
    </section>

    {{-- Keunggulan --}}
    <section class="bg-sand/60 px-5 py-14 lg:px-8">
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
    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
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
        <section class="border-t border-[#E6DCCD] bg-sand/60 px-5 py-16 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex items-end justify-between gap-4">
                    <h2 class="font-display text-3xl font-semibold">Artikel Terbaru</h2>
                    <a href="{{ route('artikel.index') }}" class="text-sm font-semibold text-terra hover:underline">Semua Artikel →</a>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($articles as $article)
                        <a href="{{ route('artikel.show', $article->slug) }}" class="block overflow-hidden rounded-2xl bg-cream shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <img class="aspect-[16/9] w-full object-cover" src="{{ $article->image_url }}" alt="{{ $article->image_alt ?: $article->title }}" loading="lazy">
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
        <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
            <div class="mb-8 flex items-end justify-between gap-4">
                <h2 class="font-display text-3xl font-semibold">Galeri Pilihan</h2>
                <a href="{{ route('galeri') }}" class="text-sm font-semibold text-terra hover:underline">Lihat Galeri →</a>
            </div>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($galleries as $item)
                    <img class="aspect-square w-full rounded-2xl object-cover" src="{{ $item->image_url }}" alt="{{ $item->alt_text ?: $item->title }}" loading="lazy">
                @endforeach
            </div>
        </section>
    @endif

    {{-- Review pengunjung (tabel messages, subjek "Review") --}}
    <section id="review" class="border-t border-[#E6DCCD] bg-sand/60 px-5 py-16 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-xs font-bold tracking-[0.2em] text-terra">REVIEW</span>
                <h2 class="mt-3 font-display text-3xl font-semibold sm:text-4xl">Kata Mereka tentang Simping Kaum</h2>
            </div>
            @if ($reviews->isNotEmpty())
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($reviews as $review)
                        <article class="rounded-2xl border border-[#E6DCCD] bg-white p-6 shadow-sm">
                            <p class="text-sm leading-7 text-warmgray">“{{ \Illuminate\Support\Str::limit($review->message, 220) }}”</p>
                            <p class="mt-4 text-sm font-semibold">{{ $review->name }}</p>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-8 text-center text-sm text-warmgray">Belum ada review. Jadilah yang pertama berbagi pengalaman Anda.</p>
            @endif
        </div>
    </section>

    {{-- Form kirim review --}}
    <section class="mx-auto max-w-2xl px-5 py-16 lg:px-8">
        <h2 class="text-center font-display text-3xl font-semibold">Kirim Review Anda</h2>
        <p class="mt-3 text-center text-sm text-warmgray">Ceritakan pengalaman Anda menikmati Simping Kaum Teh Ina.</p>
        <div class="mt-8 rounded-3xl border border-[#E6DCCD] bg-white p-6 shadow-xl shadow-cocoa/5 sm:p-8">
            @include('public.partials.review-form')
        </div>
    </section>
@endsection
