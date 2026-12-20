@extends('layouts.admin')
@section('title', 'Tambah Pesanan Offline')

@section('content')
    <a class="a-link" href="{{ route('admin.orders.index') }}">← Kembali ke daftar pesanan</a>
    <h1 class="mt-3 font-display text-3xl font-semibold">Tambah Pesanan Offline</h1>
    <p class="mt-2 text-sm text-warmgray">Catat penjualan langsung di toko. Harga, subtotal, dan total dihitung otomatis dari data Katalog.</p>

    <form class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem]" method="POST" action="{{ route('admin.orders.store') }}" autocomplete="off">
        @csrf
        <div class="space-y-6">
            <section class="a-card">
                <h2 class="font-display text-lg font-semibold">Pelanggan</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="a-label" for="c-name">Nama pelanggan <span class="font-normal text-warmgray">(kosong = "Pelanggan Offline")</span></label>
                        <input class="a-input" id="c-name" name="customer_name" value="{{ old('customer_name') }}" maxlength="255">
                    </div>
                    <div>
                        <label class="a-label" for="c-phone">No. telepon / WhatsApp <span class="font-normal text-warmgray">(opsional)</span></label>
                        <input class="a-input" id="c-phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" maxlength="40">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="a-label" for="c-address">Alamat <span class="font-normal text-warmgray">(opsional)</span></label>
                        <textarea class="a-input" id="c-address" name="address" rows="2" maxlength="1000">{{ old('address') }}</textarea>
                    </div>
                </div>
            </section>

            <section class="a-card">
                <h2 class="font-display text-lg font-semibold">Produk</h2>
                <div class="mt-4">@include('partials.order-items', ['products' => $products, 'variant' => 'admin'])</div>
            </section>

            <section class="a-card">
                <label class="a-label" for="c-notes">Catatan <span class="font-normal text-warmgray">(opsional)</span></label>
                <textarea class="a-input" id="c-notes" name="notes" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
            </section>
        </div>

        <aside class="a-card h-fit space-y-4">
            <h2 class="font-display text-lg font-semibold">Transaksi</h2>
            <div>
                <label class="a-label" for="c-date">Tanggal pesanan</label>
                <input class="a-input" id="c-date" type="datetime-local" name="ordered_at" value="{{ old('ordered_at', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div>
                <label class="a-label" for="c-status">Status pesanan</label>
                <select class="a-input" id="c-status" name="status" required>
                    @foreach (\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', 'selesai') === $k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="a-label" for="c-pay">Status pembayaran</label>
                <select class="a-input" id="c-pay" name="payment_status" required>
                    @foreach (\App\Models\Order::PAYMENT_STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('payment_status', 'sudah_dibayar') === $k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="a-label" for="c-method">Metode pembayaran</label>
                <select class="a-input" id="c-method" name="payment_method">
                    <option value="">— Belum ada —</option>
                    @foreach (\App\Models\Order::PAYMENT_METHODS as $k => $v)<option value="{{ $k }}" @selected(old('payment_method', 'tunai') === $k)>{{ $v }}</option>@endforeach
                </select>
                <p class="mt-1 text-[11px] text-warmgray">Wajib diisi bila status pembayaran "Sudah Dibayar".</p>
            </div>
            <button class="a-btn w-full text-center" type="submit">Simpan Pesanan</button>
        </aside>
    </form>
@endsection
