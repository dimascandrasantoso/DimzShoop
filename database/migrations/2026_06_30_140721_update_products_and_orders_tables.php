<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('stock')->default(0)->after('price');
            $table->text('description')->nullable()->after('stock');
        });

        Schema::table('joki_orders', function (Blueprint $table) {
            $table->string('payment_proof')->nullable()->after('status');
            $table->timestamp('confirmed_at')->nullable()->after('payment_proof');
            $table->text('rejection_reason')->nullable()->after('confirmed_at');
        });

        Schema::table('topup_orders', function (Blueprint $table) {
            $table->string('payment_proof')->nullable()->after('status');
            $table->timestamp('confirmed_at')->nullable()->after('payment_proof');
            $table->text('rejection_reason')->nullable()->after('confirmed_at');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock', 'description']);
        });

        Schema::table('joki_orders', function (Blueprint $table) {
            $table->dropColumn(['payment_proof', 'confirmed_at', 'rejection_reason']);
        });

        Schema::table('topup_orders', function (Blueprint $table) {
            $table->dropColumn(['payment_proof', 'confirmed_at', 'rejection_reason']);
        });
    }
};
