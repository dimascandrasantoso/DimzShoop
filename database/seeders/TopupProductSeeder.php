<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TopupProduct;

class TopupProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['diamond_package' => '86 Diamond', 'price' => 19500],
            ['diamond_package' => '172 Diamond', 'price' => 38000],
            ['diamond_package' => '257 Diamond', 'price' => 57000],
            ['diamond_package' => '344 Diamond', 'price' => 75000],
            ['diamond_package' => '429 Diamond', 'price' => 94000],
            ['diamond_package' => '514 Diamond', 'price' => 112500],
            ['diamond_package' => '706 Diamond', 'price' => 151000],
            ['diamond_package' => '1412 Diamond', 'price' => 302000],
            ['diamond_package' => '2194 Diamond', 'price' => 465000],
        ];

        foreach ($products as $product) {
            TopupProduct::create($product);
        }
    }
}
