<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Product::create(['name' => 'Laptop', 'price' => 50000]);
        Product::create(['name' => 'Phone', 'price' => 20000]);
        Product::create(['name' => 'Headphone', 'price' => 3000]);
    }
}
