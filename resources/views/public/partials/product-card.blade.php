{{-- Kartu satu produk (dipakai Beranda dan Katalog). --}}
@php($waProduct = 'https://wa.me/'.wa_number().'?text='.rawurlencode('Halo Simping Kaum Teh Ina, saya ingin memesan simping varian '.$product->name.'.'))
<article class="flex flex-col overflow-hidden rounded-2xl border border-[#E6DCCD] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
    <div class="overflow-hidden"><img class="aspect-[4/3] w-full object-cover transition duration-500 hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->image_alt ?: $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'"></div>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-display text-xl font-semibold">{{ $product->name }}</h3>
            @if ($product->badge)<span class="shrink-0 rounded-full bg-terra/10 px-3 py-1 text-[10px] font-bold text-terra">{{ $product->badge }}</span>@endif
        </div>
        @if ($product->price_label)
            <p class="mt-2 text-lg font-bold text-terra">{{ $product->price_label }}</p>
        @else
            <p class="mt-2 text-xs font-medium text-warmgray">Hubungi kami untuk harga</p>
        @endif
        <p class="mt-3 text-sm leading-6 text-warmgray">{{ $product->description }}</p>
        @if (! empty($showOrder))
            @if ($product->detail)<p class="mt-2 text-xs leading-6 text-warmgray/90">{{ $product->detail }}</p>@endif
            <a href="{{ $waProduct }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center justify-center rounded-full bg-terra px-4 py-3 text-xs font-semibold text-white hover:bg-[#a93d28] transition duration-300 hover:-translate-y-1 hover:shadow-lg">Pesan via WhatsApp →</a>
        @endif
    </div>
</article>
