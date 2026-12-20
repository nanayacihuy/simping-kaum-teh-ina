<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\XlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Laporan penjualan online + offline.
 * Pendapatan HANYA dari pesanan berstatus Selesai dan pembayaran Sudah Dibayar (Order::counted()).
 * Tanggal acuan = tanggal pesanan (ordered_at).
 */
class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.reports', $this->build($request));
    }

    /** Unduh Excel (.xlsx): ringkasan, rekap harian/mingguan/bulanan, produk terlaris, dan detail transaksi sesuai filter tanggal. */
    public function export(Request $request, XlsxWriter $xlsx)
    {
        $d = $this->build($request);
        $rp = fn ($v) => [(float) $v, 'rp'];
        $head = fn (array $cols) => array_map(fn ($c) => [$c, 'head'], $cols);
        $periodRows = function (string $period) use ($d, $rp, $head) {
            $rows = [$head(['Periode', 'Transaksi', 'Produk Terjual', 'Online', 'Offline', 'Pendapatan'])];
            foreach ($this->rowsFor($d['orders'], $period) as $r) {
                $rows[] = [$r['label'], $r['transactions'], $r['items'], $rp($r['online']), $rp($r['offline']), $rp($r['revenue'])];
            }
            $rows[] = [['Total', 'bold'], [$d['summary']['transactions'], 'bold'], [$d['summary']['items'], 'bold'], [(float) $d['bySource']['online']['revenue'], 'rpbold'], [(float) $d['bySource']['offline']['revenue'], 'rpbold'], [$d['summary']['revenue'], 'rpbold']];

            return $rows;
        };

        $sheets = [];
        $sheets['Ringkasan'] = [
            [['Laporan Penjualan Simping Kaum Teh Ina', 'title']],
            ['Rentang tanggal', $d['from']->format('d/m/Y').' - '.$d['to']->format('d/m/Y')],
            ['Dibuat', now()->format('d/m/Y H:i')],
            ['Catatan', 'Hanya pesanan berstatus Selesai dan Sudah Dibayar yang dihitung.'],
            [],
            $head(['Ringkasan', 'Nilai']),
            ['Total transaksi', $d['summary']['transactions']],
            ['Produk terjual', $d['summary']['items']],
            ['Pendapatan', $rp($d['summary']['revenue'])],
            [],
            $head(['Sumber', 'Transaksi', 'Produk Terjual', 'Pendapatan']),
        ];
        foreach ($d['bySource'] as $s) {
            $sheets['Ringkasan'][] = [$s['label'], $s['transactions'], $s['items'], $rp($s['revenue'])];
        }
        $sheets['Rekap Harian'] = $periodRows('harian');
        $sheets['Rekap Mingguan'] = $periodRows('mingguan');
        $sheets['Rekap Bulanan'] = $periodRows('bulanan');

        $top = [$head(['No', 'Produk', 'Jumlah Terjual', 'Pendapatan'])];
        foreach ($d['topProducts'] as $i => $p) {
            $top[] = [$i + 1, $p->name, (int) $p->qty, $rp($p->revenue)];
        }
        $sheets['Produk Terlaris'] = $top;

        $detail = [$head(['No. Pesanan', 'Tanggal', 'Pelanggan', 'Sumber', 'Metode Pembayaran', 'Produk', 'Total'])];
        foreach ($d['orders'] as $o) {
            $detail[] = [$o->order_number, $o->ordered_at->format('d/m/Y H:i'), $o->customer_name, $o->source_label, $o->payment_method_label ?? '-',
                $o->items->map(fn ($i) => $i->product_name.' x'.$i->quantity)->implode(', '), $rp($o->total)];
        }
        $sheets['Detail Transaksi'] = $detail;

        $path = $xlsx->build($sheets);
        $name = 'laporan-penjualan-'.$d['from']->format('Ymd').'-'.$d['to']->format('Ymd').'.xlsx';

        return response()->download($path, $name, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend(true);
    }

    private function build(Request $request): array
    {
        $f = $request->validate([
            'period' => ['nullable', 'in:harian,mingguan,bulanan'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $period = $f['period'] ?? 'harian';
        $from = Carbon::parse($f['from'] ?? now()->startOfMonth())->startOfDay();
        $to = Carbon::parse($f['to'] ?? now())->endOfDay();

        $orders = Order::counted()
            ->whereBetween('ordered_at', [$from, $to])
            ->with('items')
            ->withSum('items as items_qty', 'quantity')
            ->orderBy('ordered_at')->orderBy('id')
            ->get();

        // Ringkasan total
        $summary = [
            'transactions' => $orders->count(),
            'items' => (int) $orders->sum('items_qty'),
            'revenue' => (float) $orders->sum('total'),
        ];

        // Perbandingan online vs offline
        $bySource = [];
        foreach (Order::SOURCES as $key => $label) {
            $subset = $orders->where('source', $key);
            $bySource[$key] = [
                'label' => $label,
                'transactions' => $subset->count(),
                'items' => (int) $subset->sum('items_qty'),
                'revenue' => (float) $subset->sum('total'),
            ];
        }

        $rows = $this->rowsFor($orders, $period);

        // Produk terlaris (dari nama & harga yang tersimpan di transaksi)
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', Order::STATUS_DONE)
            ->where('orders.payment_status', Order::PAID)
            ->whereBetween('orders.ordered_at', [$from, $to])
            ->groupBy('order_items.product_name')
            ->selectRaw('order_items.product_name as name, SUM(order_items.quantity) as qty, SUM(order_items.subtotal) as revenue')
            ->orderByDesc('qty')->orderBy('name')
            ->limit(10)->get();

        // Pesanan di rentang yang sama tetapi tidak dihitung (transparansi)
        $excluded = Order::whereBetween('ordered_at', [$from, $to])
            ->where(fn ($q) => $q->where('status', '!=', Order::STATUS_DONE)->orWhere('payment_status', '!=', Order::PAID))
            ->count();

        return compact('period', 'from', 'to', 'orders', 'summary', 'bySource', 'rows', 'topProducts', 'excluded');
    }

    /** Rekap pendapatan per hari / minggu (Senin–Minggu) / bulan. */
    private function rowsFor($orders, string $period)
    {
        return $orders->groupBy(function (Order $o) use ($period) {
            $d = $o->ordered_at;

            return match ($period) {
                'mingguan' => $d->copy()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'),
                'bulanan' => $d->format('Y-m'),
                default => $d->format('Y-m-d'),
            };
        })->map(function ($group, $key) use ($period) {
            $label = match ($period) {
                'mingguan' => ($start = Carbon::parse($key))->format('d/m/Y').' – '.$start->copy()->endOfWeek(Carbon::SUNDAY)->format('d/m/Y'),
                'bulanan' => Carbon::parse($key.'-01')->locale('id')->translatedFormat('F Y'),
                default => Carbon::parse($key)->locale('id')->translatedFormat('d F Y'),
            };

            return [
                'key' => $key,
                'label' => $label,
                'transactions' => $group->count(),
                'items' => (int) $group->sum('items_qty'),
                'online' => (float) $group->where('source', Order::SOURCE_ONLINE)->sum('total'),
                'offline' => (float) $group->where('source', Order::SOURCE_OFFLINE)->sum('total'),
                'revenue' => (float) $group->sum('total'),
            ];
        })->sortKeys()->values();
    }
}
