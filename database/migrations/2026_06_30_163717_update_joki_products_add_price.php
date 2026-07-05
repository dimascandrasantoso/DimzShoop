<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('joki_products', function (Blueprint $table) {
            $table->renameColumn('price_per_star', 'price');
        });

        DB::table('joki_products')->truncate();

        $tiers = [
            ['name' => 'Grandmaster', 'price' => 3000, 'icon_class' => 'fa-solid fa-shield'],
            ['name' => 'Epic', 'price' => 6000, 'icon_class' => 'fa-solid fa-star'],
            ['name' => 'Legend', 'price' => 7000, 'icon_class' => 'fa-solid fa-crown'],
            ['name' => 'Mythic', 'price' => 9000, 'icon_class' => 'fa-solid fa-dragon'],
            ['name' => 'Honor', 'price' => 11000, 'icon_class' => 'fa-solid fa-medal'],
            ['name' => 'Glory', 'price' => 14000, 'icon_class' => 'fa-solid fa-trophy'],
            ['name' => 'Immortal', 'price' => 17000, 'icon_class' => 'fa-solid fa-skull'],
        ];

        DB::table('joki_products')->insert($tiers);
    }

    public function down(): void
    {
        Schema::table('joki_products', function (Blueprint $table) {
            $table->renameColumn('price', 'price_per_star');
        });
    }
};
