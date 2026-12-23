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
 * Pendapatan HANYA dari pesanan Sudah Dibayar dan tidak dibatalkan (Order::counted()); online & offline dihitung terpisah.
 * Tanggal acuan = tanggal pesanan (ordered_at).
 */
class ReportController extends Controller
{
    /** Halaman laporan penjualan. */
    public function index(Request $request)
    {
        return view('admin.reports', $this->buildReport($request));
    }

    /** Unduh laporan sebagai file Excel (.xlsx). Satu method per sheet. */
    public function export(Request $request, XlsxWriter $xlsx)
    {
        $report = $this->buildReport($request);

        // Kunci array = nama sheet di Excel
        $sheets = [
            'Ringkasan' => $this->summarySheet($report),
            'Rekap Harian' => $this->periodSheet($report, 'harian'),
            'Rekap Mingguan' => $this->periodSheet($report, 'mingguan'),
            'Rekap Bulanan' => $this->periodSheet($report, 'bulanan'),
            'Produk Terlaris' => $this->topProductSheet($report),
            'Detail Transaksi' => $this->detailSheet($report),
        ];

        $path = $xlsx->build($sheets);
        $fileName = 'laporan-penjualan-'.$report['from']->format('Ymd').'-'.$report['to']->format('Ymd').'.xlsx';

        return response()
            ->download($path, $fileName, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
            ->deleteFileAfterSend(true);
    }

    /** Sel Excel berformat Rupiah. */
    private function money($value, string $style = 'rp'): array
    {
        return [(float) $value, $style];
    }

    /** Baris judul kolom Excel. */
    private function headerRow(array $titles): array
    {
        $cells = [];
        foreach ($titles as $title) {
            $cells[] = [$title, 'head'];
        }

        return $cells;
    }

    private function summarySheet(array $report): array
    {
        $rows = [
            [['Laporan Penjualan Simping Kaum Teh Ina', 'title']],
            ['Rentang tanggal', $report['from']->format('d/m/Y').' - '.$report['to']->format('d/m/Y')],
            ['Dibuat', now()->format('d/m/Y H:i')],
            ['Catatan', 'Hanya pesanan Sudah Dibayar (tidak dibatalkan) yang dihitung.'],
            [],
            $this->headerRow(['Ringkasan', 'Nilai']),
            ['Total transaksi', $report['summary']['transactions']],
            ['Produk terjual', $report['summary']['items']],
            ['Pendapatan', $this->money($report['summary']['revenue'])],
            [],
            $this->headerRow(['Sumber', 'Transaksi', 'Produk Terjual', 'Pendapatan']),
        ];

        foreach ($report['bySource'] as $source) {
            $rows[] = [$source['label'], $source['transactions'], $source['items'], $this->money($source['revenue'])];
        }

        return $rows;
    }

    private function periodSheet(array $report, string $period): array
    {
        $rows = [$this->headerRow(['Periode', 'Transaksi', 'Produk Terjual', 'Online', 'Offline', 'Pendapatan'])];

        foreach ($this->groupByPeriod($report['orders'], $period) as $row) {
            $rows[] = [$row['label'], $row['transactions'], $row['items'], $this->money($row['online']), $this->money($row['offline']), $this->money($row['revenue'])];
        }

        // Baris total di bagian bawah
        $rows[] = [
            ['Total', 'bold'],
            [$report['summary']['transactions'], 'bold'],
            [$report['summary']['items'], 'bold'],
            $this->money($report['bySource']['online']['revenue'], 'rpbold'),
            $this->money($report['bySource']['offline']['revenue'], 'rpbold'),
            [$report['summary']['revenue'], 'rpbold'],
        ];

        return $rows;
    }

    private function topProductSheet(array $report): array
    {
        $rows = [$this->headerRow(['No', 'Produk', 'Jumlah Terjual', 'Pendapatan'])];

        foreach ($report['topProducts'] as $index => $product) {
            $rows[] = [$index + 1, $product->name, (int) $product->qty, $this->money($product->revenue)];
        }

        return $rows;
    }

    private function detailSheet(array $report): array
    {
        $rows = [$this->headerRow(['No. Pesanan', 'Tanggal', 'Pelanggan', 'Sumber', 'Metode Pembayaran', 'Produk', 'Total'])];

        foreach ($report['orders'] as $order) {
            // Gabungkan produk menjadi satu teks, mis. "Simping Keju x2, Simping Kencur x1"
            $productNames = [];
            foreach ($order->items as $item) {
                $productNames[] = $item->product_name.' x'.$item->quantity;
            }

            $rows[] = [
                $order->order_number,
                $order->ordered_at->format('d/m/Y H:i'),
                $order->customer_name,
                $order->source_label,
                $order->payment_method_label ?? '-',
                implode(', ', $productNames),
                $this->money($order->total),
            ];
        }

        return $rows;
    }

    /** Kumpulkan semua data laporan. Dipakai halaman web dan ekspor Excel. */
    private function buildReport(Request $request): array
    {
        $filters = $request->validate([
            'period' => ['nullable', 'in:harian,mingguan,bulanan'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        // Bawaan: rekap harian dari tanggal 1 bulan ini sampai hari ini
        $period = $filters['period'] ?? 'harian';
        $from = Carbon::parse($filters['from'] ?? now()->startOfMonth())->startOfDay();
        $to = Carbon::parse($filters['to'] ?? now())->endOfDay();

        // Hanya pesanan yang dihitung sebagai pemasukan
        $orders = Order::counted()
            ->whereBetween('ordered_at', [$from, $to])
            ->with('items')
            ->withSum('items as items_qty', 'quantity')
            ->orderBy('ordered_at')
            ->orderBy('id')
            ->get();

        // Ringkasan total
        $summary = [
            'transactions' => $orders->count(),
            'items' => (int) $orders->sum('items_qty'),
            'revenue' => (float) $orders->sum('total'),
        ];

        // Perbandingan online dan offline
        $bySource = [];
        foreach (Order::SOURCES as $key => $label) {
            $sourceOrders = $orders->where('source', $key);
            $bySource[$key] = [
                'label' => $label,
                'transactions' => $sourceOrders->count(),
                'items' => (int) $sourceOrders->sum('items_qty'),
                'revenue' => (float) $sourceOrders->sum('total'),
            ];
        }

        $rows = $this->groupByPeriod($orders, $period);
        $topProducts = $this->topProducts($from, $to);

        // Jumlah pesanan yang TIDAK dihitung (dibatalkan atau belum dibayar)
        $excluded = Order::whereBetween('ordered_at', [$from, $to])
            ->where(function ($group) {
                $group->where('status', Order::STATUS_CANCELLED)
                    ->orWhere('payment_status', '!=', Order::PAID);
            })
            ->count();

        // compact() membuat array dari nama variabel: ['period' => $period, ...]
        return compact('period', 'from', 'to', 'orders', 'summary', 'bySource', 'rows', 'topProducts', 'excluded');
    }

    /** 10 produk terlaris pada rentang tanggal (gabungan tabel order_items dan orders). */
    private function topProducts(Carbon $from, Carbon $to)
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', Order::PAID)
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('orders.ordered_at', [$from, $to])
            ->groupBy('order_items.product_name')
            ->selectRaw('order_items.product_name as name, SUM(order_items.quantity) as qty, SUM(order_items.subtotal) as revenue')
            ->orderByDesc('qty')
            ->orderBy('name')
            ->limit(10)
            ->get();
    }

    /** Rekap pendapatan per hari / minggu (Senin–Minggu) / bulan. */
    private function groupByPeriod($orders, string $period)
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
