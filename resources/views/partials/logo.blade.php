{{-- Logo Simping Kaum: public/images/logosimping.png (atau logo dari Pengaturan), fallback placeholder agar tidak broken image. --}}
@php($logoSrc = $site->logo_path ? media_url($site->logo_path) : asset('images/logosimping.png'))
<span class="{{ $size ?? 'h-11 w-11' }} inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-terra bg-cream">
    <img src="{{ $logoSrc }}" alt="Logo Simping Kaum" class="h-full w-full scale-[1.3] object-cover" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'">
</span>
