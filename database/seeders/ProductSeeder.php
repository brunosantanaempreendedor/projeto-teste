<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Notebook', 'code' => 'P001', 'price' => 3500],
            ['name' => 'Mouse', 'code' => 'P002', 'price' => 80],
            ['name' => 'Teclado', 'code' => 'P003', 'price' => 140],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['code' => $product['code']], $product + ['active' => true]);
        }
    }
}
