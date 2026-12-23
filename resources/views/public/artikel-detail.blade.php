{{-- Isi satu artikel. Data dari PageController@article. --}}
@extends('layouts.public')
@section('title', $article->title)
@section('description', $article->excerpt)

@section('content')
    <article class="mx-auto max-w-3xl px-5 py-14 sm:py-20 lg:px-8">
        <a href="{{ route('artikel.index') }}" class="text-sm font-semibold text-terra hover:underline">← Semua artikel</a>
        <span class="mt-6 block text-xs font-bold uppercase tracking-wide text-terra">{{ $article->category->name }}</span>
        <h1 class="mt-3 font-display text-4xl font-semibold leading-tight">{{ $article->title }}</h1>
        <p class="mt-3 text-xs text-warmgray">{{ $article->published_at?->translatedFormat('d F Y') }}</p>
        <img class="mt-8 w-full rounded-2xl object-cover" src="{{ $article->image_url }}" alt="{{ $article->image_alt ?: $article->title }}">
        <div class="mt-8 space-y-5 text-sm leading-8 text-warmgray sm:text-base">
            @foreach (preg_split('/\R{2,}/', $article->body) as $paragraph)
                <p>{!! nl2br(e($paragraph)) !!}</p>
            @endforeach
        </div>
    </article>
@endsection
