@if ($item->isVideo())
    <video class="{{ $class }}" src="{{ $item->image_url }}" controls preload="metadata" playsinline></video>
@else
    {{-- Foto membesar halus saat disentuh kursor --}}
    <div class="overflow-hidden rounded-2xl">
        <img class="{{ $class }} transition duration-500 hover:scale-105" src="{{ $item->image_url }}" alt="{{ $item->alt_text ?: $item->title }}" loading="lazy">
    </div>
@endif
