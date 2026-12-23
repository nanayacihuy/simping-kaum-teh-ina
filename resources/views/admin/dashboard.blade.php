{{-- Dashboard. Kartu yang tampil tergantung role. --}}
@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <p class="text-xs font-semibold text-terra">{{ now()->translatedFormat('l, d F Y') }}</p>
    <h1 class="mt-2 font-display text-3xl font-semibold">Selamat datang, {{ auth()->user()->name }}</h1>

    @php
        $isAdmin = auth()->user()->isAdmin();
        $cards = [
            ['Produk (Katalog)', $stats['products'], $stats['activeProducts'].' aktif · '.$stats['unpriced'].' belum berharga', route('admin.products.index')],
            ['Review', $stats['reviews'], $stats['unreadReviews'].' belum dibaca', route('admin.reviews.index')],
        ];
        if ($isAdmin) {
            array_push($cards,
                ['Pesanan Baru', $orderStats['new'], 'menunggu konfirmasi', route('admin.orders.index', ['status' => 'baru'])],
                ['Pesanan Hari Ini', $orderStats['today'], 'online + offline', route('admin.orders.index', ['from' => today()->format('Y-m-d'), 'to' => today()->format('Y-m-d')])],
                ['Belum Dibayar', $orderStats['unpaid'], 'pesanan aktif', route('admin.orders.index', ['payment_status' => 'belum_dibayar'])],
                ['Pendapatan Bulan Ini', \App\Models\Order::rupiah($orderStats['monthRevenue']), 'selesai & sudah dibayar', route('admin.reports.sales')],
            );
        } else {
            array_splice($cards, 1, 0, [
                ['Artikel', $contentStats['publishedPosts'], $contentStats['draftPosts'].' draft', route('admin.posts.index')],
                ['Galeri', $contentStats['galleries'], 'foto tersimpan', route('admin.galleries.index')],
            ]);
        }
    @endphp

    <div class="mt-7 grid gap-4 sm:grid-cols-2 {{ $isAdmin ? 'xl:grid-cols-3' : 'xl:grid-cols-4' }}">
        @foreach ($cards as [$label, $value, $note, $url])
            <a href="{{ $url }}" class="a-card block transition hover:border-terra">
                <span class="text-xs font-medium text-warmgray">{{ $label }}</span>
                <p class="mt-3 text-3xl font-bold">{{ $value }}</p>
                <p class="mt-2 text-[11px] text-warmgray">{{ $note }}</p>
            </a>
        @endforeach
    </div>

    @if ($isAdmin)
        <section class="a-card mt-6 w-full overflow-x-auto">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-semibold">Pesanan Terbaru</h2>
                <a class="a-link" href="{{ route('admin.orders.index') }}">Lihat semua</a>
            </div>
            <table class="a-table mt-3">
                <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Sumber</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="whitespace-nowrap font-semibold"><a class="text-terra hover:underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->source_label }}</td>
                        <td class="whitespace-nowrap">{{ \App\Models\Order::rupiah($order->total) }}</td>
                        <td><span class="whitespace-nowrap rounded-full px-2 py-0.5 text-[10px] font-bold {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pesanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </section>
    @endif

    <section class="a-card mt-6">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-xl font-semibold">Review Terbaru</h2>
            <a class="a-link" href="{{ route('admin.reviews.index') }}">Lihat semua</a>
        </div>
        <div class="mt-4 space-y-4">
            @forelse ($recentReviews as $review)
                <div class="border-b border-[#EEEAE3] pb-4 last:border-b-0 last:pb-0">
                    <p class="text-xs font-semibold">{{ $review->name }} <span class="ml-2 font-normal text-warmgray">{{ $review->created_at->diffForHumans() }}</span></p>
                    <p class="mt-1 text-xs text-warmgray">{{ \Illuminate\Support\Str::limit($review->message, 140) }}</p>
                </div>
            @empty
                <p class="text-xs text-warmgray">Belum ada review.</p>
            @endforelse
        </div>
    </section>
@endsection
