<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Topup Diamond
            ['name' => '86 Diamonds', 'category' => 'Topup Diamond', 'price' => 19500, 'stock' => 100, 'description' => 'Paket 86 Diamond MLBB', 'status' => 'active'],
            ['name' => '172 Diamonds', 'category' => 'Topup Diamond', 'price' => 38000, 'stock' => 100, 'description' => 'Paket 172 Diamond MLBB', 'status' => 'active'],
            ['name' => '257 Diamonds', 'category' => 'Topup Diamond', 'price' => 57000, 'stock' => 100, 'description' => 'Paket 257 Diamond MLBB', 'status' => 'active'],
            ['name' => '344 Diamonds', 'category' => 'Topup Diamond', 'price' => 76000, 'stock' => 100, 'description' => 'Paket 344 Diamond MLBB', 'status' => 'active'],
            ['name' => '429 Diamonds', 'category' => 'Topup Diamond', 'price' => 95000, 'stock' => 100, 'description' => 'Paket 429 Diamond MLBB', 'status' => 'active'],
            ['name' => '514 Diamonds + 35 Bonus', 'category' => 'Topup Diamond', 'price' => 114000, 'stock' => 100, 'description' => 'Paket 514 Diamond + 35 Bonus MLBB', 'status' => 'active'],
            ['name' => '706 Diamonds', 'category' => 'Topup Diamond', 'price' => 152000, 'stock' => 100, 'description' => 'Paket 706 Diamond MLBB', 'status' => 'active'],
            ['name' => '1050 Diamonds', 'category' => 'Topup Diamond', 'price' => 228000, 'stock' => 100, 'description' => 'Paket 1050 Diamond MLBB', 'status' => 'active'],
            ['name' => '2194 Diamonds', 'category' => 'Topup Diamond', 'price' => 465000, 'stock' => 100, 'description' => 'Paket 2194 Diamond MLBB', 'status' => 'active'],
            // Jasa Joki
            ['name' => 'Grandmaster - Epic', 'category' => 'Jasa Joki', 'price' => 50000, 'stock' => 10, 'description' => 'Jasa joki dari Grandmaster ke Epic', 'status' => 'active'],
            ['name' => 'Epic - Legend', 'category' => 'Jasa Joki', 'price' => 100000, 'stock' => 10, 'description' => 'Jasa joki dari Epic ke Legend', 'status' => 'active'],
            ['name' => 'Legend - Mythic', 'category' => 'Jasa Joki', 'price' => 150000, 'stock' => 10, 'description' => 'Jasa joki dari Legend ke Mythic', 'status' => 'active'],
            ['name' => 'Mythic - Mythic Honor', 'category' => 'Jasa Joki', 'price' => 200000, 'stock' => 10, 'description' => 'Jasa joki dari Mythic ke Mythic Honor', 'status' => 'active'],
            ['name' => 'Mythic Glory - Mythical Immortal', 'category' => 'Jasa Joki', 'price' => 350000, 'stock' => 10, 'description' => 'Jasa joki dari Mythic Glory ke Mythical Immortal', 'status' => 'active'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Products seeded successfully!');
    }
}
