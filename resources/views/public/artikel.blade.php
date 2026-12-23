{{-- Daftar artikel, pencarian, dan kategori. Data dari PageController@articles. --}}
@extends('layouts.public')
@section('title', 'Artikel')

@section('content')
    <section class="muncul-scroll mx-auto max-w-7xl px-5 py-14 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="text-xs font-bold tracking-[0.2em] text-terra">BERITA &amp; ARTIKEL</span>
            <h1 class="mt-4 font-display text-4xl font-semibold sm:text-5xl">Cerita dari Kampung Kaum</h1>
        </div>

        <form method="GET" action="{{ route('artikel.index') }}" class="mx-auto mt-10 flex max-w-3xl flex-col gap-3 sm:flex-row">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari artikel..." class="w-full rounded-xl border border-[#E6DCCD] bg-white px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
            <select name="category" class="rounded-xl border border-[#E6DCCD] bg-white px-4 py-3 text-sm outline-none focus:border-terra">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($activeCategory === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="rounded-xl bg-terra px-6 py-3 text-sm font-semibold text-white hover:bg-[#a93d28] transition duration-300 hover:-translate-y-1 hover:shadow-lg" type="submit">Cari</button>
        </form>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $article)
                <a href="{{ route('artikel.show', $article->slug) }}" class="block overflow-hidden rounded-2xl border border-[#E6DCCD] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <div class="overflow-hidden"><img class="aspect-[16/9] w-full object-cover transition duration-500 hover:scale-105" src="{{ $article->image_url }}" alt="{{ $article->image_alt ?: $article->title }}" loading="lazy"></div>
                    <div class="p-5">
                        <span class="text-[10px] font-bold uppercase tracking-wide text-terra">{{ $article->category->name }}</span>
                        <h2 class="mt-2 font-display text-xl font-semibold">{{ $article->title }}</h2>
                        <p class="mt-2 text-sm text-warmgray">{{ $article->excerpt }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-sm text-warmgray">Tidak ada artikel yang ditemukan.</p>
            @endforelse
        </div>
        <div class="mt-10">{{ $articles->links() }}</div>
    </section>
@endsection
