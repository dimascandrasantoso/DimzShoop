<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topup_order_items', function (Blueprint $table) {
            $table->dropForeign(['topup_product_id']);
            $table->unsignedBigInteger('product_id')->nullable()->after('topup_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('topup_order_items', function (Blueprint $table) {
            $table->dropColumn('product_id');
            $table->foreign('topup_product_id')->references('id')->on('topup_products')->onDelete('cascade');
        });
    }
};
