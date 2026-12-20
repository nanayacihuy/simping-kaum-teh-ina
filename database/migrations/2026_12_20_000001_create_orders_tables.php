<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambah tabel pemesanan. Hanya MENAMBAH tabel baru; tabel lama tidak disentuh.
 * Aman dijalankan ulang: tabel yang sudah ada dilewati.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number', 40)->unique();
                $table->string('customer_name');
                $table->string('customer_phone', 40)->nullable();
                $table->text('address')->nullable();
                $table->string('source', 10)->index();                       // online | offline
                $table->string('status', 20)->default('baru')->index();      // baru | dikonfirmasi | diproses | siap | selesai | dibatalkan
                $table->string('payment_status', 20)->default('belum_dibayar')->index(); // belum_dibayar | sudah_dibayar
                $table->string('payment_method', 20)->nullable();            // tunai | transfer | qris
                $table->text('notes')->nullable();
                $table->decimal('total', 14, 2)->default(0);
                $table->timestamp('ordered_at')->nullable()->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->string('product_name');                  // salinan nama saat transaksi
                $table->decimal('price', 12, 2);                 // salinan harga saat transaksi (riwayat)
                $table->unsignedInteger('quantity');
                $table->decimal('subtotal', 14, 2);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
