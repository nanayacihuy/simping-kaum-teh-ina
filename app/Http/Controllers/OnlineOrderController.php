<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

/** Form pemesanan online di halaman Kontak → tabel orders & order_items. */
class OnlineOrderController extends Controller
{
    public function store(Request $request, OrderService $service)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ] + OrderService::itemRules(), [
            'customer_name.required' => 'Nama wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_phone.regex' => 'Nomor WhatsApp tidak valid (8–20 digit, boleh diawali + atau 0).',
            'address.required' => 'Alamat pengiriman/pengambilan wajib diisi.',
            'items.required' => 'Pilih minimal satu varian produk.',
            'items.min' => 'Pilih minimal satu varian produk.',
            'items.*.product_id.required' => 'Pilih varian produk pada setiap baris.',
            'items.*.quantity.required' => 'Jumlah wajib diisi pada setiap baris.',
            'items.*.quantity.min' => 'Jumlah minimal 1.',
        ]);

        $order = $service->create($data, Order::SOURCE_ONLINE);

        return redirect()->to(route('kontak').'#pesan-online')
            ->with('pesanan_berhasil', $order->order_number);
    }
}
