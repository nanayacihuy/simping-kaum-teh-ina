{{-- Kelola artikel (PostController). --}}
@extends('layouts.admin')
@section('title', 'Artikel')

@section('content')
    <h1 class="font-display text-3xl font-semibold">Berita &amp; Artikel</h1>
    <p class="mt-2 text-sm text-warmgray">Tulis, ubah, dan atur status publikasi artikel. Pisahkan paragraf dengan satu baris kosong.</p>

    @include('admin.partials.category-manager')

    {{-- Filter artikel per kategori --}}
    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Filter kategori artikel">
        <a href="{{ route('admin.posts.index') }}" class="rounded-full border px-3 py-1.5 text-xs font-semibold {{ $activeCategory ? 'border-[#E6DCCD] bg-white text-warmgray hover:text-terra' : 'border-terra bg-terra text-white' }}">Semua ({{ $totalPosts }})</a>
        @foreach ($categories as $category)
            <a href="{{ route('admin.posts.index', ['kategori' => $category->slug]) }}" class="rounded-full border px-3 py-1.5 text-xs font-semibold {{ $activeCategory?->id === $category->id ? 'border-terra bg-terra text-white' : 'border-[#E6DCCD] bg-white text-warmgray hover:text-terra' }}">{{ $category->name }} ({{ $category->posts_count }})</a>
        @endforeach
    </nav>

    <details class="mt-6" @if ($errors->any() && old('_form') !== 'category' && ! session('open_categories')) open @endif>
        <summary class="a-btn cursor-pointer">+ Tambah Artikel</summary>
        <form class="a-card mt-4 grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_form" value="post">
            @include('admin.partials.post-fields', ['post' => null, 'k' => 'new', 'defaultCategory' => $activeCategory?->id])
            <div class="md:col-span-2"><button class="a-btn" type="submit">Simpan Artikel</button></div>
        </form>
    </details>

    <div class="a-card mt-6 w-full overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td><span class="font-semibold">{{ $post->title }}</span><span class="block text-[11px] text-warmgray">/artikel/{{ $post->slug }}</span></td>
                    <td>{{ $post->category->name }}</td>
                    <td><span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{ $post->status === 'published' ? 'Terbit' : 'Draft' }}</span></td>
                    <td class="min-w-[18rem]">
                        <details>
                            <summary class="a-link">Ubah</summary>
                            <form class="mt-3 grid gap-3" method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
                                @csrf @method('PUT')
                                @include('admin.partials.post-fields', ['post' => $post, 'k' => $post->id])
                                <button class="a-btn" type="submit">Simpan Perubahan</button>
                            </form>
                        </details>
                        <form class="mt-2" method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-700 hover:underline" type="submit">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">{{ $activeCategory ? 'Belum ada artikel di kategori "'.$activeCategory->name.'".' : 'Belum ada artikel.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
