<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Master Produk Diamond
        Schema::create('topup_products', function (Blueprint $table) {
            $table->id();
            $table->string('diamond_package');
            $table->integer('price');
            $table->timestamps();
        });

        // 2. Tabel Transaksi Induk Topup
        Schema::create('topup_orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_id')->unique();
            $table->string('user_id_game');
            $table->string('zone_id_game');
            $table->integer('total_price');
            $table->string('payment_method');
            $table->string('status')->default('pending'); // pending, completed
            $table->timestamps();
        });

        // 3. Tabel Detail Item Belanja (Pivot)
        Schema::create('topup_order_items', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel induk topup_orders
            $table->foreignId('topup_order_id')->constrained('topup_orders')->onDelete('cascade');
            // Menghubungkan ke tabel produk katalog topup_products
            $table->foreignId('topup_product_id')->constrained('topup_products')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->integer('price_snapshot');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus tabel anak terlebih dahulu untuk menghindari error foreign key constraint
        Schema::dropIfExists('topup_order_items');
        Schema::dropIfExists('topup_orders');
        Schema::dropIfExists('topup_products');
    }
};