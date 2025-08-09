<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Oleo',
                'price' => 10.50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pao',
                'price' => 5.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Açucar',
                'price' => 2.10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
