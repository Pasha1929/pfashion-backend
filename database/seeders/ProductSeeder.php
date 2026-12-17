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
        'name' => 'Laptop ideapad',
        'description' => 'Laptop bisnis peforma tinggi',
        'price' => 12500000,
        'stock' => 100,
        'created_at' => now(),
        'updated_at' => now(),
        ],
        [
        'name' => 'Asus ROG',
        'description' => 'Laptop gaming peforma badas',
        'price' => 22500000,
        'stock' => 100,
        'created_at' => now(),
        'updated_at' => now(),
        ],
        [
        'name' => 'Laptop HP',
        'description' => 'Laptop bisnis peforma tinggi',
        'price' => 10000000,
        'stock' => 100,
        'created_at' => now(),
        'updated_at' => now(),
        ],
        ]);   
    }
}
