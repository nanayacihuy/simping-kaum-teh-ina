@extends('layouts.admin')
@section('title', 'Pemesanan')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-semibold">Pemesanan</h1>
            <p class="mt-2 text-sm text-warmgray">Pesanan online (dari halaman Kontak) dan offline (dicatat manual) dalam satu daftar.</p>
        </div>
        <a href="{{ route('admin.orders.create') }}" class="a-btn">+ Tambah Pesanan Offline</a>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="a-card mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7">
        <div class="xl:col-span-2">
            <label class="a-label" for="f-q">Cari</label>
            <input class="a-input" id="f-q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="No. pesanan / nama / telepon">
        </div>
        <div>
            <label class="a-label" for="f-from">Dari tanggal</label>
            <input class="a-input" id="f-from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div>
            <label class="a-label" for="f-to">Sampai tanggal</label>
            <input class="a-input" id="f-to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        </div>
        <div>
            <label class="a-label" for="f-source">Sumber</label>
            <select class="a-input" id="f-source" name="source">
                <option value="">Semua</option>
                @foreach (\App\Models\Order::SOURCES as $k => $v)<option value="{{ $k }}" @selected(($filters['source'] ?? '') === $k)>{{ $v }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="a-label" for="f-status">Status</label>
            <select class="a-input" id="f-status" name="status">
                <option value="">Semua</option>
                @foreach (\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $v }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="a-label" for="f-pay">Pembayaran</label>
            <select class="a-input" id="f-pay" name="payment_status">
                <option value="">Semua</option>
                @foreach (\App\Models\Order::PAYMENT_STATUSES as $k => $v)<option value="{{ $k }}" @selected(($filters['payment_status'] ?? '') === $k)>{{ $v }}</option>@endforeach
            </select>
        </div>
        <div class="flex items-end gap-3 sm:col-span-2 lg:col-span-4 xl:col-span-7">
            <button class="a-btn" type="submit">Terapkan Filter</button>
            <a class="a-link" href="{{ route('admin.orders.index') }}">Atur ulang</a>
        </div>
    </form>

    <div class="a-card mt-6 overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Sumber</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="whitespace-nowrap font-semibold"><a class="text-terra hover:underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                    <td>
                        <span class="font-semibold">{{ $order->customer_name }}</span>
                        @if ($order->customer_phone)<span class="block text-[11px] text-warmgray">{{ $order->customer_phone }}</span>@endif
                    </td>
                    <td class="whitespace-nowrap">{{ $order->ordered_at?->format('d/m/Y H:i') }}</td>
                    <td><span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $order->source === 'online' ? 'bg-sky-100 text-sky-800' : 'bg-stone-200 text-stone-700' }}">{{ $order->source_label }}</span></td>
                    <td class="whitespace-nowrap font-semibold">{{ \App\Models\Order::rupiah($order->total) }}</td>
                    <td>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $order->payment_class }}">{{ $order->payment_label }}</span>
                        @if ($order->payment_method_label)<span class="mt-1 block text-[11px] text-warmgray">{{ $order->payment_method_label }}</span>@endif
                    </td>
                    <td><span class="whitespace-nowrap rounded-full px-2 py-0.5 text-[10px] font-bold {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                    <td><a class="a-link" href="{{ route('admin.orders.show', $order) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8">Belum ada pesanan{{ collect($filters)->filter()->isNotEmpty() ? ' yang cocok dengan filter' : '' }}.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
