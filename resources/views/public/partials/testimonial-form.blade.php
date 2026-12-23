{{-- Form ulasan di Beranda, dikirim ke MessageController@store. --}}
{{-- #form-review di action: setelah redirect (sukses atau error), layar tetap di form. --}}
<form id="form-review" method="POST" action="{{ route('pesan.store') }}#form-review" class="space-y-4" autocomplete="off">
    @csrf
    <input type="hidden" name="_form" value="review">
    <input type="hidden" name="subject" value="Review">

    @if (session('pesan_terkirim'))
        <p class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('pesan_terkirim') }}</p>
    @endif
    @if ($errors->any() && old('_form') === 'review')
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <input name="name" value="{{ old('name') }}" required maxlength="255" placeholder="Nama" aria-label="Nama" class="w-full rounded-lg border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
    <input name="phone" type="tel" value="{{ old('phone') }}" maxlength="40" placeholder="Nomor Telepon (opsional)" aria-label="Nomor Telepon (opsional)" class="w-full rounded-lg border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
    <textarea name="message" rows="4" required maxlength="5000" placeholder="Pesan Ulasan" aria-label="Pesan Ulasan" class="w-full rounded-lg border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">{{ old('message') }}</textarea>
    <button type="submit" class="w-full rounded-lg bg-terra px-6 py-3.5 text-sm font-semibold text-white transition duration-300 hover:bg-[#a93d28]">Kirim Review</button>
</form>
