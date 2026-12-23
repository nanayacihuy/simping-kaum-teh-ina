{{-- Laporan penjualan (ReportController). --}}
@extends('layouts.admin')
@section('title', 'Laporan Penjualan')

@section('content')
    @php
        $periods = ['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'];
        $rp = fn ($n) => \App\Models\Order::rupiah($n);
        $maxRevenue = max(1, $rows->max('revenue') ?? 0);
        $maxQty = max(1, (int) ($topProducts->max('qty') ?? 0));
    @endphp
    <h1 class="font-display text-3xl font-semibold">Laporan Penjualan</h1>
    <p class="mt-2 text-sm text-warmgray">Gabungan transaksi online dan offline. Pendapatan hanya dihitung dari pesanan dengan pembayaran <strong>Sudah Dibayar</strong> (pesanan dibatalkan tidak dihitung).</p>

    <form method="GET" action="{{ route('admin.reports.sales') }}" class="a-card mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label class="a-label" for="r-period">Rekap per</label>
            <select class="a-input" id="r-period" name="period">
                @foreach ($periods as $k => $v)<option value="{{ $k }}" @selected($period === $k)>{{ $v }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="a-label" for="r-from">Dari tanggal</label>
            <input class="a-input" id="r-from" type="date" name="from" value="{{ $from->format('Y-m-d') }}">
        </div>
        <div>
            <label class="a-label" for="r-to">Sampai tanggal</label>
            <input class="a-input" id="r-to" type="date" name="to" value="{{ $to->format('Y-m-d') }}">
        </div>
        <div class="flex items-end gap-3">
            <button class="a-btn" type="submit">Tampilkan</button>
            <a class="a-link" href="{{ route('admin.reports.sales') }}">Bulan ini</a>
        </div>
        <div class="sm:col-span-2 lg:col-span-4">
            <a class="a-btn" href="{{ route('admin.reports.export', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}">⬇ Unduh Excel (.xlsx)</a>
            <span class="ml-2 text-[11px] text-warmgray">Berisi rekap harian, mingguan, bulanan, produk terlaris, dan detail transaksi untuk rentang tanggal di atas.</span>
        </div>
    </form>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="a-card"><span class="text-xs font-medium text-warmgray">Total Transaksi</span><p class="mt-3 text-3xl font-bold">{{ number_format($summary['transactions'], 0, ',', '.') }}</p></div>
        <div class="a-card"><span class="text-xs font-medium text-warmgray">Produk Terjual</span><p class="mt-3 text-3xl font-bold">{{ number_format($summary['items'], 0, ',', '.') }}</p></div>
        <div class="a-card"><span class="text-xs font-medium text-warmgray">Pendapatan</span><p class="mt-3 text-3xl font-bold text-terra">{{ $rp($summary['revenue']) }}</p></div>
    </div>
    @if ($excluded > 0)
        <p class="mt-3 text-[11px] text-warmgray">{{ $excluded }} pesanan pada rentang ini belum dihitung (belum dibayar atau dibatalkan).</p>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="a-card">
            <h2 class="font-display text-lg font-semibold">Online vs Offline</h2>
            <div class="mt-4 space-y-5">
                @foreach ($bySource as $s)
                    @php $pct = $summary['revenue'] > 0 ? round($s['revenue'] / $summary['revenue'] * 100) : 0; @endphp
                    <div>
                        <div class="flex items-baseline justify-between text-sm">
                            <span class="font-semibold">{{ $s['label'] }}</span>
                            <span class="font-bold">{{ $rp($s['revenue']) }} <span class="text-xs font-normal text-warmgray">({{ $pct }}%)</span></span>
                        </div>
                        <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-[#F1EEE8]"><div class="h-full rounded-full bg-terra" style="width: {{ $pct }}%"></div></div>
                        <p class="mt-1 text-[11px] text-warmgray">{{ $s['transactions'] }} transaksi · {{ $s['items'] }} produk terjual</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="a-card">
            <h2 class="font-display text-lg font-semibold">Produk Paling Banyak Terjual</h2>
            <div class="mt-4 space-y-4">
                @forelse ($topProducts as $i => $p)
                    <div>
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="font-semibold">{{ $i + 1 }}. {{ $p->name }}</span>
                            <span class="whitespace-nowrap font-bold">{{ number_format($p->qty, 0, ',', '.') }} <span class="text-xs font-normal text-warmgray">terjual · {{ $rp($p->revenue) }}</span></span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-[#F1EEE8]"><div class="h-full rounded-full bg-terra/80" style="width: {{ round($p->qty / $maxQty * 100) }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-warmgray">Belum ada penjualan pada rentang ini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="a-card mt-6 w-full overflow-x-auto">
        <h2 class="font-display text-lg font-semibold">Rekap {{ $periods[$period] }}</h2>
        <table class="a-table mt-3">
            <thead><tr><th>Periode</th><th class="text-right">Transaksi</th><th class="text-right">Produk</th><th class="text-right">Online</th><th class="text-right">Offline</th><th class="text-right">Pendapatan</th></tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="whitespace-nowrap font-semibold">{{ $row['label'] }}</td>
                    <td class="text-right">{{ $row['transactions'] }}</td>
                    <td class="text-right">{{ $row['items'] }}</td>
                    <td class="whitespace-nowrap text-right">{{ $rp($row['online']) }}</td>
                    <td class="whitespace-nowrap text-right">{{ $rp($row['offline']) }}</td>
                    <td class="whitespace-nowrap text-right font-bold">{{ $rp($row['revenue']) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada transaksi yang dihitung pada rentang ini.</td></tr>
            @endforelse
            </tbody>
            @if ($rows->isNotEmpty())
                <tfoot><tr>
                    <td class="py-3 font-semibold">Total</td>
                    <td class="py-3 text-right font-semibold">{{ $summary['transactions'] }}</td>
                    <td class="py-3 text-right font-semibold">{{ $summary['items'] }}</td>
                    <td class="whitespace-nowrap py-3 text-right font-semibold">{{ $rp($bySource['online']['revenue']) }}</td>
                    <td class="whitespace-nowrap py-3 text-right font-semibold">{{ $rp($bySource['offline']['revenue']) }}</td>
                    <td class="whitespace-nowrap py-3 text-right font-bold text-terra">{{ $rp($summary['revenue']) }}</td>
                </tr></tfoot>
            @endif
        </table>
    </section>
@endsection
