{{-- Profil. Data dari PageController@profile. --}}
@extends('layouts.public')
@section('title', 'Profil')

@section('content')
    <section class="muncul-scroll mx-auto max-w-4xl px-5 py-14 sm:py-20 lg:px-8">
        <div class="text-center">
            <span class="text-xs font-bold tracking-[0.2em] text-terra">PROFIL PERUSAHAAN</span>
            <h1 class="mt-4 font-display text-4xl font-semibold sm:text-5xl">{{ $profile?->history_title ?? 'Profil Simping Kaum Teh Ina' }}</h1>
        </div>
        @if ($profile)
            <p class="mt-8 whitespace-pre-line text-sm leading-8 text-warmgray sm:text-base">{{ $profile->history }}</p>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach (['Tujuan' => $profile->purpose, 'Visi' => $profile->vision, 'Misi' => $profile->mission] as $label => $text)
                    <div class="rounded-2xl border border-[#E6DCCD] bg-white p-6">
                        <h2 class="font-display text-xl font-semibold text-terra">{{ $label }}</h2>
                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-warmgray">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-8 text-center text-sm text-warmgray">Profil perusahaan belum diisi.</p>
        @endif
    </section>
@endsection
