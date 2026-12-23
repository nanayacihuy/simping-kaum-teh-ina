{{-- Isian form galeri. $k = pembeda id HTML. --}}
<div><label class="a-label" for="g-title-{{ $k }}">Judul</label><input class="a-input" id="g-title-{{ $k }}" name="title" value="{{ $gallery?->title }}" required></div>
<div><label class="a-label" for="g-photo-{{ $k }}">Foto/Video (JPG/PNG/WEBP maks. 5 MB, MP4/WEBM maks. {{ round(upload_limit_kb(20480) / 1024, 1) }} MB) @if ($gallery) — kosongkan jika tidak diganti @endif</label><input class="a-input" id="g-photo-{{ $k }}" name="photo" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" data-max-kb="{{ upload_limit_kb(20480) }}" @unless ($gallery) required @endunless></div>
<div><label class="a-label" for="g-caption-{{ $k }}">Keterangan</label><input class="a-input" id="g-caption-{{ $k }}" name="caption" value="{{ $gallery?->caption }}"></div>
<div><label class="a-label" for="g-alt-{{ $k }}">Teks Alternatif</label><input class="a-input" id="g-alt-{{ $k }}" name="alt_text" value="{{ $gallery?->alt_text }}"></div>
<label class="flex items-center gap-2 text-xs font-semibold"><input type="checkbox" name="is_featured" value="1" @checked($gallery?->is_featured ?? true)> Tampil di Beranda</label>
