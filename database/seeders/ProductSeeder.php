<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = DB::table('categories')
            ->where('slug', 'elektronik')
            ->value('id');

        $pakaian = DB::table('categories')
            ->where('slug', 'pakaian')
            ->value('id');

        DB::table('products')->insert([
            [
                'name' => 'Laptop ASUS',
                'description' => 'Laptop untuk kebutuhan kerja dan kuliah',
                'price' => 7500000,
                'stock' => 10,
                'category_id' => $elektronik,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kaos Polos',
                'description' => 'Kaos polos berbahan katun',
                'price' => 75000,
                'stock' => 20,
                'category_id' => $pakaian,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}