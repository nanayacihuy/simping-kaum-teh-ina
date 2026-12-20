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
    public function create(array $data, string $source, ?int $userId = null): Order
    {
        return DB::transaction(function () use ($data, $source, $userId) {
            // Gabungkan baris produk yang sama.
            $lines = collect($data['items'])
                ->groupBy(fn ($row) => (int) $row['product_id'])
                ->map(fn ($rows) => (int) $rows->sum(fn ($r) => (int) $r['quantity']));

            // Harga selalu dibaca dari database, bukan dari input pengguna.
            $products = Product::active()->whereNotNull('price')->whereIn('id', $lines->keys())->get()->keyBy('id');

            if ($products->count() !== $lines->count()) {
                throw ValidationException::withMessages(['items' => 'Ada produk yang tidak tersedia atau belum memiliki harga. Muat ulang halaman lalu pilih kembali.']);
            }

            $total = 0.0;
            $rows = [];
            foreach ($lines as $productId => $qty) {
                $product = $products[$productId];
                $price = round((float) $product->price, 2);
                $subtotal = round($price * $qty, 2);
                $total += $subtotal;
                $rows[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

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

            $order->update(['order_number' => sprintf('SMP-%s-%04d', $order->ordered_at->format('Ymd'), $order->id)]);
            $order->items()->createMany($rows);

            return $order;
        });
    }
}
