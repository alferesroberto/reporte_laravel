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
        DB::table('products')->insert(
        ['name' => 'Manzana', 'price' => 0.5, 'quantity' => 100, 'created_at' => now(), 'updated_at' => now() ]);
         DB::table('products')->insert(
        ['name' => 'Pan', 'price' => 0.3, 'quantity' => 50, 'created_at' => now(), 'updated_at' => now() ]);
         DB::table('products')->insert(
        ['name' => 'Leche', 'price' => 1.2, 'quantity' => 20, 'created_at' => now(), 'updated_at' => now() ]);
    }
}
