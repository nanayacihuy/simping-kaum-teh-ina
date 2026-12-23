{{-- Katalog. Data dari PageController@catalog. --}}
@extends('layouts.public')
@section('title', 'Katalog')
@section('description', 'Katalog varian Simping Kaum Teh Ina lengkap dengan harga.')

@section('content')
    <section class="muncul-scroll mx-auto max-w-7xl px-5 py-14 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="inline-flex rounded-full border border-terra/20 bg-terra/10 px-4 py-2 text-[10px] font-bold tracking-[0.16em] text-terra sm:text-xs">PILIHAN CITA RASA</span>
            <h1 class="mt-5 font-display text-4xl font-semibold sm:text-5xl">Katalog Simping Kaum</h1>
            <p class="mt-5 text-sm leading-7 text-warmgray sm:text-base">Temukan rasa favorit keluarga. Setiap varian dibuat dengan kerenyahan simping khas Kampung Kaum, Purwakarta.</p>
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($products as $product)
                @include('public.partials.product-card', ['product' => $product, 'showOrder' => true])
            @empty
                <p class="col-span-full text-center text-sm text-warmgray">Katalog sedang disiapkan.</p>
            @endforelse
        </div>
    </section>
@endsection
