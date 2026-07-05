<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('joki_products', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('icon_class');
        });
    }

    public function down(): void
    {
        Schema::table('joki_products', function (Blueprint $table) {
            $table->dropColumn('logo');
        });
    }
};
