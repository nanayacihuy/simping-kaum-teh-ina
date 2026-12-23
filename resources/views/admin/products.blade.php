{{-- Kelola katalog (ProductController). --}}
@extends('layouts.admin')
@section('title', 'Katalog / Daftar Menu')

@section('content')
    <h1 class="font-display text-3xl font-semibold">Katalog / Daftar Menu</h1>
    <p class="mt-2 text-sm text-warmgray">Kelola varian Simping beserta harga. Menu berstatus Aktif tampil di Beranda dan Katalog. Harga yang dikosongkan tampil sebagai "Hubungi kami untuk harga".</p>

    <details class="mt-6" @if ($errors->any()) open @endif>
        <summary class="a-btn cursor-pointer">+ Tambah Menu</summary>
        <form class="a-card mt-4 grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.partials.product-fields', ['product' => null, 'k' => 'new'])
            <div class="md:col-span-2"><button class="a-btn" type="submit">Simpan Menu</button></div>
        </form>
    </details>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @forelse ($products as $product)
            <article class="flex flex-col overflow-hidden rounded-2xl border border-[#E8E4DC] bg-white">
                <img class="aspect-[4/3] w-full object-cover" src="{{ $product->image_url }}" alt="{{ $product->image_alt ?: $product->name }}" loading="lazy">
                <div class="flex flex-1 flex-col p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold">{{ $product->name }}</p>
                            @if ($product->badge)<p class="mt-1 text-[10px] font-semibold uppercase tracking-wide text-terra">{{ $product->badge }}</p>@endif
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <p class="mt-2 text-sm font-bold text-terra">{{ $product->price_label ?? 'Harga belum diisi' }}</p>
                    <p class="mt-2 line-clamp-2 text-xs leading-5 text-warmgray">{{ $product->description }}</p>

                    <details class="mt-4">
                        <summary class="a-link">Ubah Menu</summary>
                        <form class="mt-3 grid gap-3" method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            @include('admin.partials.product-fields', ['product' => $product, 'k' => $product->id])
                            <button class="a-btn" type="submit">Simpan Perubahan</button>
                        </form>
                    </details>
                    <form class="mt-3 border-t border-[#F1EEE8] pt-2" method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus menu {{ e($product->name) }}?')">
                        @csrf @method('DELETE')<button class="text-xs font-semibold text-red-700 hover:underline" type="submit">Hapus Menu</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="text-sm text-warmgray">Belum ada menu.</p>
        @endforelse
    </div>
@endsection
