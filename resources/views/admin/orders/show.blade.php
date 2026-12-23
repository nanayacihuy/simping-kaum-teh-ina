{{-- Detail pesanan, ubah status dan pembayaran. --}}
@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')
    <a class="a-link" href="{{ route('admin.orders.index') }}">← Kembali ke daftar pesanan</a>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-semibold">{{ $order->order_number }}</h1>
        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $order->status_class }}">{{ $order->status_label }}</span>
        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $order->payment_class }}">{{ $order->payment_label }}</span>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <section class="a-card">
                <h2 class="font-display text-lg font-semibold">Informasi Pesanan</h2>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="a-label">Pelanggan</dt><dd>{{ $order->customer_name }}</dd></div>
                    <div>
                        <dt class="a-label">Telepon / WhatsApp</dt>
                        <dd>
                            {{ $order->customer_phone ?: '-' }}
                            @if ($order->whatsapp)<a class="a-link ml-2" href="https://wa.me/{{ $order->whatsapp }}" target="_blank" rel="noopener noreferrer">Chat WhatsApp</a>@endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2"><dt class="a-label">Alamat pengiriman / pengambilan</dt><dd class="whitespace-pre-line">{{ $order->address ?: '-' }}</dd></div>
                    <div><dt class="a-label">Tanggal pesanan</dt><dd>{{ $order->ordered_at?->format('d/m/Y H:i') }}</dd></div>
                    <div><dt class="a-label">Sumber</dt><dd>{{ $order->source_label }}@if ($order->creator) <span class="text-warmgray">· dicatat oleh {{ $order->creator->name }}</span>@endif</dd></div>
                    <div class="sm:col-span-2"><dt class="a-label">Catatan</dt><dd class="whitespace-pre-line">{{ $order->notes ?: '-' }}</dd></div>
                </dl>
            </section>

            <section class="a-card w-full overflow-x-auto">
                <h2 class="font-display text-lg font-semibold">Rincian Produk</h2>
                <table class="a-table mt-3">
                    <thead><tr><th>Varian</th><th class="text-right">Harga</th><th class="text-right">Jumlah</th><th class="text-right">Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="font-semibold">{{ $item->product_name }}</td>
                            <td class="whitespace-nowrap text-right">{{ \App\Models\Order::rupiah($item->price) }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="whitespace-nowrap text-right">{{ \App\Models\Order::rupiah($item->subtotal) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot><tr><td colspan="3" class="px-2.5 py-3 text-right text-sm font-semibold">Total</td><td class="whitespace-nowrap py-3 text-right text-base font-bold text-terra">{{ \App\Models\Order::rupiah($order->total) }}</td></tr></tfoot>
                </table>
                <p class="mt-2 text-[11px] text-warmgray">Harga adalah harga saat transaksi; perubahan harga di Katalog tidak mengubah pesanan ini.</p>
            </section>
        </div>

        <aside class="space-y-6">
            <form class="a-card space-y-3" method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf @method('PATCH')
                <h2 class="font-display text-lg font-semibold">Status Pesanan</h2>
                <select class="a-input" name="status" aria-label="Status pesanan">
                    @foreach (\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected($order->status === $k)>{{ $v }}</option>@endforeach
                </select>
                <button class="a-btn" type="submit">Simpan Status</button>
            </form>

            <form class="a-card space-y-3" method="POST" action="{{ route('admin.orders.payment', $order) }}">
                @csrf @method('PATCH')
                <h2 class="font-display text-lg font-semibold">Pembayaran</h2>
                <div>
                    <label class="a-label" for="p-status">Status pembayaran</label>
                    <select class="a-input" id="p-status" name="payment_status">
                        @foreach (\App\Models\Order::PAYMENT_STATUSES as $k => $v)<option value="{{ $k }}" @selected($order->payment_status === $k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="a-label" for="p-method">Metode pembayaran</label>
                    <select class="a-input" id="p-method" name="payment_method">
                        <option value="">— Belum ada —</option>
                        @foreach (\App\Models\Order::PAYMENT_METHODS as $k => $v)<option value="{{ $k }}" @selected($order->payment_method === $k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <button class="a-btn" type="submit">Simpan Pembayaran</button>
                <p class="text-[11px] leading-5 text-warmgray">Pesanan dihitung sebagai pemasukan hanya bila pembayaran <strong>Sudah Dibayar</strong> dan pesanan tidak <strong>Dibatalkan</strong>.</p>
            </form>
        </aside>
    </div>
@endsection
