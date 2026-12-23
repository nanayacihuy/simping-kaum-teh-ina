{{-- Galeri foto. Data dari PageController@gallery. --}}
@extends('layouts.public')
@section('title', 'Galeri')

@section('content')
    <section class="muncul-scroll mx-auto max-w-7xl px-5 py-14 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="text-xs font-bold tracking-[0.2em] text-terra">GALERI</span>
            <h1 class="mt-4 font-display text-4xl font-semibold sm:text-5xl">Galeri Simping Kaum</h1>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($galleries as $item)
                <figure class="overflow-hidden rounded-2xl border border-[#E6DCCD] bg-white">
                    @include('partials.gallery-media', ['item' => $item, 'class' => 'aspect-[4/3] w-full object-cover'])
                    <figcaption class="p-4">
                        <p class="font-display text-lg font-semibold">{{ $item->title }}</p>
                        @if ($item->caption)<p class="mt-1 text-xs text-warmgray">{{ $item->caption }}</p>@endif
                    </figcaption>
                </figure>
            @empty
                <p class="col-span-full text-center text-sm text-warmgray">Galeri belum tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection
