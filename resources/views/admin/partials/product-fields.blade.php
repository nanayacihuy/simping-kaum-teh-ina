{{-- Isian form produk (tambah dan ubah). $k = pembeda id HTML. --}}
<div><label class="a-label" for="p-name-{{ $k }}">Nama Menu</label><input class="a-input" id="p-name-{{ $k }}" name="name" value="{{ $product?->name }}" required></div>
<div><label class="a-label" for="p-badge-{{ $k }}">Label / Badge</label><input class="a-input" id="p-badge-{{ $k }}" name="badge" value="{{ $product?->badge }}"></div>
<div>
    <label class="a-label" for="p-price-{{ $k }}">Harga (Rp)</label>
    <input class="a-input" id="p-price-{{ $k }}" name="price" type="number" min="0" step="1" inputmode="numeric" value="{{ $product?->price !== null ? (int) $product->price : '' }}" placeholder="Kosongkan jika belum ditentukan" autocomplete="off">
</div>
<div>
    <label class="a-label" for="p-active-{{ $k }}">Status</label>
    <select class="a-input" id="p-active-{{ $k }}" name="is_active" required>
        <option value="1" @selected($product?->is_active ?? true)>Aktif di website</option>
        <option value="0" @selected($product && ! $product->is_active)>Tidak aktif</option>
    </select>
</div>
<div><label class="a-label" for="p-desc-{{ $k }}">Deskripsi Singkat</label><textarea class="a-input" id="p-desc-{{ $k }}" name="description" rows="3" required>{{ $product?->description }}</textarea></div>
<div><label class="a-label" for="p-detail-{{ $k }}">Informasi Tambahan</label><textarea class="a-input" id="p-detail-{{ $k }}" name="detail" rows="3">{{ $product?->detail }}</textarea></div>
<div>
    <label class="a-label" for="p-img-{{ $k }}">Foto (JPG/PNG/WEBP, maks. {{ round(upload_limit_kb() / 1024, 1) }} MB)@if ($product?->image_path) — kosongkan jika tidak diganti @endif</label>
    <input class="a-input" id="p-img-{{ $k }}" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-max-kb="{{ upload_limit_kb() }}">
    @if ($product?->image_path)
        <div class="mt-2 flex items-center gap-3">
            <img class="h-12 w-12 rounded-lg object-cover" src="{{ $product->image_url }}" alt="Foto saat ini">
            <label class="flex items-center gap-2 text-xs text-warmgray"><input type="checkbox" name="remove_image" value="1"> Hapus foto</label>
        </div>
    @endif
</div>
<div><label class="a-label" for="p-alt-{{ $k }}">Teks Alternatif Gambar</label><input class="a-input" id="p-alt-{{ $k }}" name="image_alt" value="{{ $product?->image_alt }}"></div>
