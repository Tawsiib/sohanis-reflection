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
        Product::create([
            'name' => 'Skincare Serum',
            'description' => 'A nourishing serum for all skin types.',
            'price' => 25.00,
            'image' => 'placeholder-product.jpg',
            'category_id' => 1,
        ]);

        Product::create([
            'name' => 'Moisturizing Cream',
            'description' => 'A rich cream to keep your skin hydrated.',
            'price' => 30.00,
            'image' => 'placeholder-product.jpg',
            'category_id' => 1,
        ]);

        Product::create([
            'name' => 'Lipstick',
            'description' => 'A vibrant lipstick in a variety of shades.',
            'price' => 15.00,
            'image' => 'placeholder-product.jpg',
            'category_id' => 2,
        ]);
    }
}