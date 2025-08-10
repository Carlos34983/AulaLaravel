<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run()
    {
        Product::create(['name' => 'Mouse', 'price' => 99.90]);
        Product::create(['name' => 'Teclado', 'price' => 199.90]);
        Product::create(['name' => 'Monitor', 'price' => 850]);
        Product::create(['name' => 'Headset', 'price' => 350]);
    }
}
