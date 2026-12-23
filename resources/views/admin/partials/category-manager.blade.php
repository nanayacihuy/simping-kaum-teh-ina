{{-- Panel kelola Kategori Artikel (tambah / ubah / hapus). Dipakai di halaman Artikel. --}}
<details class="mt-6" @if (session('open_categories') || old('_form') === 'category') open @endif>
    <summary class="a-btn cursor-pointer">Kelola Kategori ({{ $categories->count() }})</summary>
    <div class="a-card mt-4">
        <form class="grid gap-4 sm:grid-cols-[1fr_1.5fr_auto] sm:items-end" method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <input type="hidden" name="_form" value="category">
            <div><label class="a-label" for="c-name">Nama Kategori</label><input class="a-input" id="c-name" name="name" required></div>
            <div><label class="a-label" for="c-desc">Deskripsi</label><input class="a-input" id="c-desc" name="description"></div>
            <button class="a-btn" type="submit">+ Tambah</button>
        </form>

        <div class="mt-5 w-full overflow-x-auto">
            <table class="a-table">
                <thead><tr><th>Nama</th><th>Artikel</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td><span class="font-semibold">{{ $category->name }}</span><span class="block text-[11px] text-warmgray">{{ $category->description }}</span></td>
                        <td>
                            @if ($category->posts_count)
                                <a class="a-link" href="{{ route('admin.posts.index', ['kategori' => $category->slug]) }}">{{ $category->posts_count }} artikel</a>
                            @else
                                0
                            @endif
                        </td>
                        <td class="min-w-[16rem]">
                            <details>
                                <summary class="a-link">Ubah</summary>
                                <form class="mt-3 grid gap-2" method="POST" action="{{ route('admin.categories.update', $category) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="_form" value="category">
                                    <input class="a-input" name="name" value="{{ $category->name }}" required aria-label="Nama kategori">
                                    <input class="a-input" name="description" value="{{ $category->description }}" aria-label="Deskripsi">
                                    <button class="a-btn" type="submit">Simpan</button>
                                </form>
                            </details>
                            <form class="mt-2" method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-700 hover:underline" type="submit">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada kategori.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</details>
