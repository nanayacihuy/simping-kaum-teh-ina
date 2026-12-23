{{-- Tautan media sosial. --}}
@extends('layouts.public')
@section('title', 'Media Sosial')

@section('content')
    @php
        $waUrl = wa_url($site);
        $waNumber = wa_display($site);
        $instagramUrl = site_value($site, 'instagram');
        $instagramHandle = config('site.instagram_handle');
    @endphp
    <section class="muncul-scroll mx-auto max-w-5xl px-5 py-14 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-bold tracking-[0.2em] text-terra">MEDIA SOSIAL</span>
            <h1 class="mt-4 font-display text-4xl font-semibold sm:text-5xl">Terhubung dengan kami</h1>
            <p class="mt-5 text-sm leading-7 text-warmgray sm:text-base">
                Ada yang ingin Anda ketahui? Jangan ragu untuk bertanya apa saja lewat WhatsApp — mulai dari info produk,
                pilihan varian rasa, ketersediaan stok, hingga cara pemesanan. Kami senang membantu Anda.
            </p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            {{-- WhatsApp --}}
            <article class="flex flex-col rounded-2xl border border-[#CFC6B8] bg-white p-6 text-center shadow-sm sm:p-8 transition duration-300 hover:-translate-y-1 hover:shadow-md">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-terra/10 text-terra">@include('partials.icon', ['name' => 'whatsapp', 'class' => 'h-7 w-7'])</span>
                <h2 class="mt-4 font-display text-2xl font-semibold">WhatsApp</h2>
                <p class="mt-2 text-lg font-bold text-terra">{{ $waNumber }}</p>
                <p class="mt-3 flex-1 text-sm leading-6 text-warmgray">Tanya-tanya langsung seputar produk, varian rasa, stok, dan pemesanan. Admin kami siap membalas.</p>
                <div class="mt-6">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex rounded-full bg-terra px-6 py-3 text-sm font-semibold text-white hover:bg-[#a93d28] transition duration-300 hover:-translate-y-1 hover:shadow-lg">Tanya via WhatsApp</a>
                </div>
            </article>

            {{-- Instagram --}}
            <article class="flex flex-col rounded-2xl border border-[#CFC6B8] bg-white p-6 text-center shadow-sm sm:p-8 transition duration-300 hover:-translate-y-1 hover:shadow-md">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-terra/10 text-terra">@include('partials.icon', ['name' => 'instagram', 'class' => 'h-7 w-7'])</span>
                <h2 class="mt-4 font-display text-2xl font-semibold">Instagram</h2>
                <p class="mt-2 text-lg font-bold text-terra">{{ $instagramHandle }}</p>
                <p class="mt-3 flex-1 text-sm leading-6 text-warmgray">Lihat update produk terbaru, promo, dan kegiatan kami sehari-hari, atau bertanya lewat DM.</p>
                <div class="mt-6">
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex rounded-full border-2 border-terra px-6 py-3 text-sm font-semibold text-terra transition hover:bg-terra hover:text-white">Kunjungi Instagram</a>
                </div>
            </article>
        </div>
    </section>
@endsection
