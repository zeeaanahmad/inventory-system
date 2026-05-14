<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        
Product::create([
    'title' => 'iPhone 15',
    'description' => 'Apple smartphone',
    'price' => 1000,
    'category' => 'electronics'
]);

Product::create([
    'title' => 'Office Chair',
    'description' => 'Comfortable chair',
    'price' => 200,
    'category' => 'furniture'
]);
    }
}
