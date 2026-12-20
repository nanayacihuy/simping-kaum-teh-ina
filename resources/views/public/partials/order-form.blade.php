@php $products = \App\Services\OrderService::orderableProducts(); @endphp
<div id="pesan-online" class="rounded-2xl border border-[#CFC6B8] bg-white p-6 sm:p-8">
    <span class="text-xs font-bold tracking-[0.2em] text-terra">PEMESANAN</span>
    <h2 class="mt-2 font-display text-xl font-semibold">Pesan Online</h2>
    <p class="mt-2 text-sm leading-6 text-warmgray">Pilih varian dan jumlah, isi data pengiriman/pengambilan, lalu kirim. Kami akan menghubungi Anda lewat WhatsApp untuk konfirmasi dan pembayaran.</p>

    @if (session('pesanan_berhasil'))
        <div class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
            <p class="font-semibold">Pesanan berhasil dikirim!</p>
            <p class="mt-1">Nomor pesanan Anda: <strong>{{ session('pesanan_berhasil') }}</strong>. Simpan nomor ini; kami akan segera menghubungi Anda lewat WhatsApp.</p>
        </div>
    @endif
    @if ($errors->any() && old('_form') === 'order')
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pesanan.store') }}" class="mt-6 space-y-5" autocomplete="off">
        @csrf
        <input type="hidden" name="_form" value="order">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold" for="o-name">Nama Pelanggan</label>
                <input id="o-name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="255" class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold" for="o-phone">Nomor WhatsApp</label>
                <input id="o-phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" required maxlength="40" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
            </div>
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold" for="o-address">Alamat Pengiriman / Pengambilan</label>
            <textarea id="o-address" name="address" rows="3" required maxlength="1000" placeholder="Tulis alamat lengkap, atau &quot;Ambil di toko&quot;" class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">{{ old('address') }}</textarea>
        </div>
        <div>
            <p class="mb-2 text-sm font-semibold">Pilihan Produk</p>
            @include('partials.order-items', ['products' => $products, 'variant' => 'public'])
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold" for="o-notes">Catatan Tambahan <span class="font-normal text-warmgray">(opsional)</span></label>
            <textarea id="o-notes" name="notes" rows="3" maxlength="1000" class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">{{ old('notes') }}</textarea>
        </div>
        @if ($products->isNotEmpty())
            <button type="submit" class="rounded-full bg-terra px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-[#a93d28]">Kirim Pesanan</button>
        @endif
    </form>
</div>
