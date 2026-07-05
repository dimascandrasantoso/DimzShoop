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
        // 1. Tabel Master Produk Joki
        Schema::create('joki_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price_per_star');
            $table->string('icon_class')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Transaksi Joki
        Schema::create('joki_orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_id')->unique();
            $table->string('moonton_email');
            $table->string('moonton_password');
            $table->string('login_via')->default('Moonton');
            $table->string('nickname_request_hero')->nullable();
            $table->string('from_rank');
            $table->integer('from_tier')->nullable();
            $table->integer('from_star');
            $table->string('to_rank');
            $table->integer('to_tier')->nullable();
            $table->integer('to_star');
            $table->integer('total_price');
            $table->string('payment_method');
            $table->string('status')->default('pending'); // pending, processing, completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joki_orders');
        Schema::dropIfExists('joki_products');
    }
};