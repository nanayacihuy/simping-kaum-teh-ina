<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Satu-satunya tempat pesanan dibuat (online & offline) agar harga & total selalu dihitung server dari database. */
class OrderService
{
    /** Aturan validasi daftar produk (dipakai form online dan form offline admin). */
    public static function itemRules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ];
    }

    /** Produk yang boleh dipesan: aktif dan sudah punya harga. */
    public static function orderableProducts()
    {
        return Product::active()->whereNotNull('price')->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'price']);
    }

    /**
     * @param  array  $data  customer_name, customer_phone, address, notes, status, payment_status, payment_method, ordered_at, items[]
     */
    public function createOrder(array $data, string $source, ?int $userId = null): Order
    {
        // Transaksi database: jika satu langkah gagal, semua penyimpanan dibatalkan.
        return DB::transaction(function () use ($data, $source, $userId) {
            // 1. Gabungkan baris produk yang sama. Hasilnya: [id produk => jumlah]
            $quantities = [];
            foreach ($data['items'] as $item) {
                $productId = (int) $item['product_id'];
                $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $item['quantity'];
            }

            // 2. Harga selalu dibaca dari database, bukan dari input pengguna.
            $products = Product::active()->whereNotNull('price')->whereIn('id', array_keys($quantities))->get()->keyBy('id');

            if ($products->count() !== count($quantities)) {
                throw ValidationException::withMessages(['items' => 'Ada produk yang tidak tersedia atau belum memiliki harga. Muat ulang halaman lalu pilih kembali.']);
            }

            $total = 0.0;
            $rows = [];

            // 3. Hitung subtotal tiap produk dan total pesanan
            foreach ($quantities as $productId => $quantity) {
                $product = $products[$productId];
                $price = round((float) $product->price, 2);
                $subtotal = round($price * $quantity, 2);
                $total += $subtotal;
                $rows[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            // 4. Simpan pesanan. Nomor sementara dipakai karena ID belum ada.
            $order = Order::create([
                'order_number' => 'TMP-'.Str::uuid(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'address' => $data['address'] ?? null,
                'source' => $source,
                'status' => $data['status'] ?? 'baru',
                'payment_status' => $data['payment_status'] ?? 'belum_dibayar',
                'payment_method' => $data['payment_method'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total' => round($total, 2),
                'ordered_at' => isset($data['ordered_at']) ? Carbon::parse($data['ordered_at']) : now(),
                'created_by' => $userId,
            ]);

            // 5. Buat nomor pesanan resmi (SMP-tanggal-ID), lalu simpan rincian produk
            $order->update(['order_number' => sprintf('SMP-%s-%04d', $order->ordered_at->format('Ymd'), $order->id)]);
            $order->items()->createMany($rows);

            return $order;
        });
    }
}
