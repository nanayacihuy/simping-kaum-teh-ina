<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/** Khusus Admin (dijaga middleware role:admin di routes/web.php). */
class OrderController extends Controller
{
    /** Daftar pesanan beserta filter dan ringkasan pemasukan. */
    public function index(Request $request)
    {
        // Filter dari form pencarian
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'source' => ['nullable', Rule::in(array_keys(Order::SOURCES))],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['nullable', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
        ]);

        $orders = $this->filteredOrders($filters)
            ->latest('ordered_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => $filters,
            'income' => $this->calculateIncome($filters),
        ]);
    }

    /** Query pesanan sesuai filter. Selalu membuat query baru setiap dipanggil. */
    private function filteredOrders(array $filters)
    {
        $query = Order::query();

        // Kata kunci: cari di nomor pesanan, nama, atau telepon
        if (filled($filters['q'] ?? null)) {
            $keyword = '%'.$filters['q'].'%';
            $query->where(function ($group) use ($keyword) {
                $group->where('order_number', 'like', $keyword)
                    ->orWhere('customer_name', 'like', $keyword)
                    ->orWhere('customer_phone', 'like', $keyword);
            });
        }

        // Rentang tanggal
        if (filled($filters['from'] ?? null)) {
            $query->where('ordered_at', '>=', Carbon::parse($filters['from'])->startOfDay());
        }
        if (filled($filters['to'] ?? null)) {
            $query->where('ordered_at', '<=', Carbon::parse($filters['to'])->endOfDay());
        }

        // Sumber, status pesanan, dan status pembayaran
        foreach (['source', 'status', 'payment_status'] as $column) {
            if (filled($filters[$column] ?? null)) {
                $query->where($column, $filters[$column]);
            }
        }

        return $query;
    }

    /** Pemasukan hanya dari pesanan yang sudah dibayar dan tidak dibatalkan. */
    private function calculateIncome(array $filters): array
    {
        $onlineOrders = $this->filteredOrders($filters)->counted()->where('source', Order::SOURCE_ONLINE);
        $offlineOrders = $this->filteredOrders($filters)->counted()->where('source', Order::SOURCE_OFFLINE);

        // Belum dibayar (tidak termasuk yang dibatalkan): ditampilkan terpisah
        $pendingOrders = $this->filteredOrders($filters)
            ->where('payment_status', '!=', Order::PAID)
            ->where('status', '!=', Order::STATUS_CANCELLED);

        $onlineRevenue = (float) $onlineOrders->sum('total');
        $offlineRevenue = (float) $offlineOrders->sum('total');

        return [
            'online' => $onlineRevenue,
            'offline' => $offlineRevenue,
            'total' => $onlineRevenue + $offlineRevenue,
            'online_count' => $onlineOrders->count(),
            'offline_count' => $offlineOrders->count(),
            'pending_amount' => (float) $pendingOrders->sum('total'),
            'pending_count' => $pendingOrders->count(),
        ];
    }

    /** Form pesanan offline. */
    public function createOffline()
    {
        return $this->showOrderForm(Order::SOURCE_OFFLINE);
    }

    /** Form pesanan online. */
    public function createOnline()
    {
        return $this->showOrderForm(Order::SOURCE_ONLINE);
    }

    /** Simpan pesanan offline. */
    public function storeOffline(Request $request, OrderService $orderService)
    {
        return $this->saveOrder($request, $orderService, Order::SOURCE_OFFLINE);
    }

    /** Simpan pesanan online. */
    public function storeOnline(Request $request, OrderService $orderService)
    {
        return $this->saveOrder($request, $orderService, Order::SOURCE_ONLINE);
    }

    /** Detail satu pesanan. */
    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'creator')]);
    }

    /** Ubah status pesanan. */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        $order->update($data);

        return back()->with('success', 'Status pesanan diperbarui menjadi "'.$order->status_label.'".');
    }

    /** Ubah status dan metode pembayaran. */
    public function updatePayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'payment_method' => ['nullable', 'required_if:payment_status,sudah_dibayar', Rule::in(array_keys(Order::PAYMENT_METHODS))],
        ], ['payment_method.required_if' => 'Pilih metode pembayaran untuk pesanan yang sudah dibayar.']);

        if ($data['payment_status'] !== Order::PAID) {
            $data['payment_method'] = null;
        }
        $order->update($data);

        return back()->with('success', 'Status pembayaran diperbarui menjadi "'.$order->payment_label.'".');
    }

    /** Form input pesanan (satu view, dua varian: offline / online). */
    private function showOrderForm(string $source)
    {
        return view('admin.orders.create', [
            'source' => $source,
            'products' => OrderService::orderableProducts(),
        ]);
    }

    /**
     * Simpan pesanan ke tabel orders/order_items yang sama; pembeda hanya kolom `source`.
     * Offline: nama/telepon/alamat boleh kosong. Online (pesanan WhatsApp): nama, nomor WhatsApp, dan alamat wajib.
     */
    private function saveOrder(Request $request, OrderService $orderService, string $source)
    {
        $online = $source === Order::SOURCE_ONLINE;
        $required = $online ? 'required' : 'nullable';

        $data = $request->validate([
            'customer_name' => [$required, 'string', 'max:255'],
            'customer_phone' => [$required, 'string', 'max:40', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'address' => [$required, 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'ordered_at' => ['required', 'date', 'before_or_equal:tomorrow'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'payment_method' => ['nullable', 'required_if:payment_status,sudah_dibayar', Rule::in(array_keys(Order::PAYMENT_METHODS))],
        ] + OrderService::itemRules(), [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_phone.regex' => 'Nomor WhatsApp tidak valid (8–20 digit, boleh diawali + atau 0).',
            'address.required' => 'Alamat pengiriman/pengambilan wajib diisi.',
            'payment_method.required_if' => 'Pilih metode pembayaran untuk pesanan yang sudah dibayar.',
            'items.required' => 'Tambahkan minimal satu varian produk.',
            'items.*.product_id.required' => 'Pilih varian produk pada setiap baris.',
            'items.*.quantity.required' => 'Jumlah wajib diisi pada setiap baris.',
            'items.*.quantity.min' => 'Jumlah minimal 1.',
            'ordered_at.before_or_equal' => 'Tanggal pesanan tidak boleh lebih dari besok.',
        ]);

        // Pelanggan offline boleh tanpa nama
        if (! $online) {
            $data['customer_name'] = filled($data['customer_name'] ?? null) ? $data['customer_name'] : 'Pelanggan Offline';
        }
        if ($data['payment_status'] !== Order::PAID) {
            $data['payment_method'] = null;
        }

        $order = $orderService->createOrder($data, $source, $request->user()->id);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pesanan '.($online ? 'online' : 'offline').' '.$order->order_number.' berhasil disimpan.');
    }
}
