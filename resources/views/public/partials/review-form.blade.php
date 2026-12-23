{{-- Form review, dikirim ke MessageController@store. --}}
<form id="form-review" method="POST" action="{{ route('pesan.store') }}" class="space-y-5" autocomplete="off">
    @csrf
    @if (session('pesan_terkirim'))
        <p class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('pesan_terkirim') }}</p>
    @endif
    @if ($errors->any() && old('_form') === 'review')
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <input type="hidden" name="_form" value="review">
    @isset($withSubject)
        <div>
            <label class="mb-2 block text-sm font-semibold" for="f-subject">Perihal</label>
            <select id="f-subject" name="subject" required class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
                <option value="" disabled @selected(! old('subject'))>Pilih perihal</option>
                @foreach (\App\Models\Message::SUBJECTS as $subject)
                    <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                @endforeach
            </select>
        </div>
    @else
        <input type="hidden" name="subject" value="Review">
    @endisset
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-semibold" for="f-name">Nama</label>
            <input id="f-name" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold" for="f-phone">Nomor Telpon @unless (isset($withSubject))<span class="font-normal text-warmgray">(opsional)</span>@endunless</label>
            <input id="f-phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="40" class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
        </div>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold" for="f-message">{{ isset($withSubject) ? 'Pesan' : 'Review Anda' }}</label>
        <textarea id="f-message" name="message" rows="5" required maxlength="5000" class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">{{ old('message') }}</textarea>
    </div>
    <button type="submit" class="rounded-full bg-terra px-7 py-3.5 text-sm font-semibold text-white hover:bg-[#a93d28] transition duration-300 hover:-translate-y-1 hover:shadow-lg">{{ isset($withSubject) ? 'Kirim Pesan' : 'Kirim Review' }}</button>
</form>
