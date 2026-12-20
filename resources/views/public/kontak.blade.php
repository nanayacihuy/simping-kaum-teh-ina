@extends('layouts.public')
@section('title', 'Kontak')

@section('content')
    @php
        $address = site_value($site, 'address');
        $phone = wa_display($site);
        $waNumber = wa_number();
        $waUrl = wa_url($site);
        $mapsUrl = config('site.maps_url');
        $mapsEmbed = 'https://maps.google.com/maps?q='.urlencode(config('site.maps_query')).'&hl=id&z=16&output=embed';
    @endphp
    <section class="mx-auto max-w-6xl px-5 py-14 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="text-xs font-bold tracking-[0.2em] text-terra">KONTAK</span>
            <h1 class="mt-4 font-display text-4xl font-semibold sm:text-5xl">Hubungi Kami</h1>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-2">
            {{-- Informasi Kontak --}}
            <div class="flex flex-col rounded-2xl border border-[#CFC6B8] bg-white p-6 sm:p-8">
                <h2 class="font-display text-xl font-semibold">Informasi Kontak</h2>

                <div class="mt-6">
                    <p class="text-sm font-semibold">Alamat</p>
                    <p class="mt-1 text-sm leading-6 text-warmgray">{{ $address }}</p>
                </div>

                <div class="relative mt-4 overflow-hidden rounded-2xl border border-[#E6DCCD] bg-sand">
                    <iframe src="{{ $mapsEmbed }}" title="Lokasi Simping Kaum Teh Ina di Google Maps" class="block h-56 w-full sm:h-64" style="border:0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-1 self-start text-xs font-semibold text-terra hover:underline">Buka di Google Maps →</a>

                <div class="mt-5">
                    <p class="text-sm font-semibold">Telpon/WhatsApp</p>
                    <a href="tel:+{{ preg_replace('/\D+/', '', $waNumber) }}" class="mt-1 inline-block text-sm text-warmgray hover:text-terra">{{ $phone }}</a>
                </div>

                <div class="mt-5">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex rounded-lg bg-terra px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#a93d28]">Hubungi Sekarang</a>
                    <a href="{{ site_value($site, 'instagram') }}" target="_blank" rel="noopener noreferrer" class="ml-2 inline-flex rounded-lg border border-terra px-5 py-2.5 text-xs font-semibold text-terra transition hover:bg-terra hover:text-white">Instagram</a>
                </div>
            </div>

            {{-- Formulir Pesan / Review --}}
            <div class="rounded-2xl border border-[#CFC6B8] bg-white p-6 sm:p-8">
                <h2 class="font-display text-xl font-semibold">Kirim Pesan/Review</h2>
                <div class="mt-6">@include('public.partials.review-form', ['withSubject' => true])</div>
            </div>
        </div>

        {{-- Pemesanan Online --}}
        <div class="mt-8">@include('public.partials.order-form')</div>
    </section>
@endsection
