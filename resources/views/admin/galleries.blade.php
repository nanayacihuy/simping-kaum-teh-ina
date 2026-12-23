{{-- Kelola galeri (GalleryController). --}}
@extends('layouts.admin')
@section('title', 'Galeri')

@section('content')
    <h1 class="font-display text-3xl font-semibold">Galeri Foto</h1>
    <p class="mt-2 text-sm text-warmgray">Foto bertanda "Tampil di Beranda" muncul pada Galeri Pilihan.</p>

    <details class="mt-6" @if ($errors->any()) open @endif>
        <summary class="a-btn cursor-pointer">+ Tambah Foto</summary>
        <form class="a-card mt-4 grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.partials.gallery-fields', ['gallery' => null, 'k' => 'new'])
            <div class="md:col-span-2"><button class="a-btn" type="submit">Simpan Foto</button></div>
        </form>
    </details>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @forelse ($galleries as $gallery)
            <article class="overflow-hidden rounded-2xl border border-[#E8E4DC] bg-white">
                @include('partials.gallery-media', ['item' => $gallery, 'class' => 'aspect-[4/3] w-full object-cover'])
                <div class="p-4">
                    <p class="text-sm font-semibold">{{ $gallery->title }}</p>
                    <p class="mt-1 text-[11px] text-warmgray">{{ $gallery->is_featured ? 'Tampil di Beranda' : 'Hanya di halaman Galeri' }}</p>
                    <details class="mt-3">
                        <summary class="a-link">Ubah</summary>
                        <form class="mt-3 grid gap-3" method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            @include('admin.partials.gallery-fields', ['gallery' => $gallery, 'k' => $gallery->id])
                            <button class="a-btn" type="submit">Simpan Perubahan</button>
                        </form>
                    </details>
                    <form class="mt-3 border-t border-[#F1EEE8] pt-2" method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-700 hover:underline" type="submit">Hapus</button></form>
                </div>
            </article>
        @empty
            <p class="text-sm text-warmgray">Belum ada foto.</p>
        @endforelse
    </div>
@endsection
