{{-- Isian form artikel. $k = pembeda id HTML. --}}
<div class="md:col-span-2"><label class="a-label" for="a-title-{{ $k }}">Judul</label><input class="a-input" id="a-title-{{ $k }}" name="title" value="{{ $post?->title }}" required></div>
<div><label class="a-label" for="a-slug-{{ $k }}">Slug URL (opsional)</label><input class="a-input" id="a-slug-{{ $k }}" name="slug" value="{{ $post?->slug }}" placeholder="otomatis dari judul"></div>
<div>
    <label class="a-label" for="a-cat-{{ $k }}">Kategori</label>
    <select class="a-input" id="a-cat-{{ $k }}" name="category_id" required>
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(($post?->category_id ?? ($defaultCategory ?? null)) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
</div>
<div class="md:col-span-2"><label class="a-label" for="a-excerpt-{{ $k }}">Ringkasan</label><textarea class="a-input" id="a-excerpt-{{ $k }}" name="excerpt" rows="2" required>{{ $post?->excerpt }}</textarea></div>
<div class="md:col-span-2"><label class="a-label" for="a-body-{{ $k }}">Isi Artikel</label><textarea class="a-input" id="a-body-{{ $k }}" name="body" rows="8" required>{{ $post?->body }}</textarea></div>
<div>
    <label class="a-label" for="a-img-{{ $k }}">Foto Sampul (maks. {{ round(upload_limit_kb() / 1024, 1) }} MB)@if ($post?->image_path) — kosongkan jika tidak diganti @endif</label>
    <input class="a-input" id="a-img-{{ $k }}" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-max-kb="{{ upload_limit_kb() }}">
    @if ($post?->image_path)
        <div class="mt-2 flex items-center gap-3">
            <img class="h-12 w-12 rounded-lg object-cover" src="{{ $post->image_url }}" alt="Foto saat ini">
            <label class="flex items-center gap-2 text-xs text-warmgray"><input type="checkbox" name="remove_image" value="1"> Hapus foto</label>
        </div>
    @endif
</div>
<div><label class="a-label" for="a-alt-{{ $k }}">Teks Alternatif Gambar</label><input class="a-input" id="a-alt-{{ $k }}" name="image_alt" value="{{ $post?->image_alt }}"></div>
<div>
    <label class="a-label" for="a-status-{{ $k }}">Status</label>
    <select class="a-input" id="a-status-{{ $k }}" name="status" required>
        <option value="draft" @selected(($post?->status ?? 'draft') === 'draft')>Draft</option>
        <option value="published" @selected($post?->status === 'published')>Terbit</option>
    </select>
</div>
