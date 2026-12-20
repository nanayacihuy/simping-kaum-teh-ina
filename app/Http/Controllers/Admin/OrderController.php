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
    public function index(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'source' => ['nullable', Rule::in(array_keys(Order::SOURCES))],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['nullable', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
        ]);

        $orders = Order::query()
            ->when(filled($f['q'] ?? null), fn ($q) => $q->where(fn ($w) => $w
                ->where('order_number', 'like', '%'.$f['q'].'%')
                ->orWhere('customer_name', 'like', '%'.$f['q'].'%')
                ->orWhere('customer_phone', 'like', '%'.$f['q'].'%')))
            ->when(filled($f['from'] ?? null), fn ($q) => $q->where('ordered_at', '>=', Carbon::parse($f['from'])->startOfDay()))
            ->when(filled($f['to'] ?? null), fn ($q) => $q->where('ordered_at', '<=', Carbon::parse($f['to'])->endOfDay()))
            ->when(filled($f['source'] ?? null), fn ($q) => $q->where('source', $f['source']))
            ->when(filled($f['status'] ?? null), fn ($q) => $q->where('status', $f['status']))
            ->when(filled($f['payment_status'] ?? null), fn ($q) => $q->where('payment_status', $f['payment_status']))
            ->latest('ordered_at')->latest('id')
            ->paginate(15)->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'filters' => $f]);
    }

    public function create()
    {
        return view('admin.orders.create', ['products' => OrderService::orderableProducts()]);
    }

    public function store(Request $request, OrderService $service)
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'ordered_at' => ['required', 'date', 'before_or_equal:tomorrow'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'payment_method' => ['nullable', 'required_if:payment_status,sudah_dibayar', Rule::in(array_keys(Order::PAYMENT_METHODS))],
        ] + OrderService::itemRules(), [
            'customer_phone.regex' => 'Nomor telepon tidak valid (8–20 digit).',
            'payment_method.required_if' => 'Pilih metode pembayaran untuk pesanan yang sudah dibayar.',
            'items.required' => 'Tambahkan minimal satu varian produk.',
            'ordered_at.before_or_equal' => 'Tanggal pesanan tidak boleh lebih dari besok.',
        ]);

        $data['customer_name'] = filled($data['customer_name'] ?? null) ? $data['customer_name'] : 'Pelanggan Offline';
        if ($data['payment_status'] !== Order::PAID) {
            $data['payment_method'] = null;
        }

        $order = $service->create($data, Order::SOURCE_OFFLINE, $request->user()->id);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Pesanan offline '.$order->order_number.' berhasil disimpan.');
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'creator')]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        $order->update($data);

        return back()->with('success', 'Status pesanan diperbarui menjadi "'.$order->status_label.'".');
    }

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
}
