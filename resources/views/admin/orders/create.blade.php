{{-- Form tambah pesanan, dipakai untuk offline dan online. --}}
@extends('layouts.admin')
@php
    $isOnline = $source === \App\Models\Order::SOURCE_ONLINE;
    $title = $isOnline ? 'Tambah Pesanan Online' : 'Tambah Pesanan Offline';
    $action = $isOnline ? route('admin.orders.store.online') : route('admin.orders.store.offline');
    // Bawaan form: offline = selesai & lunas tunai (beli langsung); online = baru & belum dibayar (menunggu pembayaran).
    $defaultStatus = $isOnline ? 'baru' : 'selesai';
    $defaultPayment = $isOnline ? 'belum_dibayar' : 'sudah_dibayar';
    $defaultMethod = $isOnline ? '' : 'tunai';
@endphp
@section('title', $title)

@section('content')
    <a class="a-link" href="{{ route('admin.orders.index') }}">← Kembali ke daftar pesanan</a>
    <h1 class="mt-3 font-display text-2xl font-semibold sm:text-3xl">{{ $title }}</h1>
    <p class="mt-2 text-sm text-warmgray">
        @if ($isOnline)
            Catat pesanan pembeli yang masuk lewat WhatsApp. Isi data pesanan secara manual; harga, subtotal, dan total dihitung otomatis dari data Katalog.
        @else
            Catat pembelian langsung di toko. Harga, subtotal, dan total dihitung otomatis dari data Katalog.
        @endif
    </p>

    @if ($errors->any())
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]" method="POST" action="{{ $action }}" autocomplete="off">
        @csrf
        <div class="min-w-0 space-y-6">
            <section class="a-card">
                <h2 class="font-display text-lg font-semibold">Pelanggan</h2>
                {{-- Nama & Nomor WhatsApp: sejajar satu baris di layar sedang ke atas (laptop/tablet), bertumpuk di HP. Label & petunjuk dibuat seragam agar kedua input selalu rata. --}}
                <div class="mt-4 grid grid-cols-1 items-start gap-4 md:grid-cols-2">
                    <div class="min-w-0">
                        <label class="a-label" for="c-name">Nama Pelanggan @if ($isOnline)<span class="text-terra" aria-hidden="true">*</span>@endif</label>
                        <input class="a-input" id="c-name" name="customer_name" value="{{ old('customer_name') }}" maxlength="255" @required($isOnline) @if ($isOnline) placeholder="Nama pembeli" @endif>
                        @unless ($isOnline)<p class="mt-1 text-[11px] text-warmgray">Kosongkan untuk "Pelanggan Offline".</p>@endunless
                    </div>
                    <div class="min-w-0">
                        <label class="a-label" for="c-phone">Nomor WhatsApp @if ($isOnline)<span class="text-terra" aria-hidden="true">*</span>@endif</label>
                        <input class="a-input" id="c-phone" type="tel" inputmode="tel" name="customer_phone" value="{{ old('customer_phone') }}" maxlength="40" placeholder="08xxxxxxxxxx" @required($isOnline)>
                        @unless ($isOnline)<p class="mt-1 text-[11px] text-warmgray">Opsional.</p>@endunless
                    </div>
                    <div class="min-w-0 md:col-span-2">
                        <label class="a-label" for="c-address">{{ $isOnline ? 'Alamat Pengiriman / Pengambilan' : 'Alamat' }} @if ($isOnline)<span class="text-terra" aria-hidden="true">*</span>@endif</label>
                        <textarea class="a-input" id="c-address" name="address" rows="2" maxlength="1000" @required($isOnline) @if ($isOnline) placeholder='Tulis alamat lengkap, atau "Ambil di toko"' @endif>{{ old('address') }}</textarea>
                        @unless ($isOnline)<p class="mt-1 text-[11px] text-warmgray">Opsional.</p>@endunless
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

        <aside class="a-card h-fit min-w-0 space-y-4">
            <h2 class="font-display text-lg font-semibold">Transaksi</h2>
            <div>
                <label class="a-label" for="c-date">Tanggal pesanan</label>
                <input class="a-input" id="c-date" type="datetime-local" name="ordered_at" value="{{ old('ordered_at', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div>
                <label class="a-label" for="c-status">Status pesanan</label>
                <select class="a-input" id="c-status" name="status" required>
                    @foreach (\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $defaultStatus) === $k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="a-label" for="c-pay">Status pembayaran</label>
                <select class="a-input" id="c-pay" name="payment_status" required>
                    @foreach (\App\Models\Order::PAYMENT_STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('payment_status', $defaultPayment) === $k)>{{ $v }}</option>@endforeach
                </select>
                <p class="mt-1 text-[11px] text-warmgray">Hanya pesanan "Sudah Dibayar" yang dihitung sebagai pemasukan.</p>
            </div>
            <div>
                <label class="a-label" for="c-method">Metode pembayaran</label>
                <select class="a-input" id="c-method" name="payment_method">
                    <option value="">— Belum ada —</option>
                    @foreach (\App\Models\Order::PAYMENT_METHODS as $k => $v)<option value="{{ $k }}" @selected(old('payment_method', $defaultMethod) === $k)>{{ $v }}</option>@endforeach
                </select>
                <p class="mt-1 text-[11px] text-warmgray">Wajib diisi bila status pembayaran "Sudah Dibayar".</p>
            </div>
            <button class="a-btn w-full text-center" type="submit">Simpan Pesanan</button>
        </aside>
    </form>
@endsection
