<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Electronics
            [
                'category_id' => 1,
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => 'High-quality wireless headphones with noise cancellation',
                'price' => 149.99,
                'stock_quantity' => 50,
            ],
            [
                'category_id' => 1,
                'name' => 'Smartphone',
                'slug' => 'smartphone',
                'description' => 'Latest model smartphone with advanced features',
                'price' => 799.99,
                'stock_quantity' => 30,
            ],
            [
                'category_id' => 1,
                'name' => 'Laptop',
                'slug' => 'laptop',
                'description' => 'Powerful laptop for work and gaming',
                'price' => 1299.99,
                'stock_quantity' => 20,
            ],

            // Clothing
            [
                'category_id' => 2,
                'name' => 'Cotton T-Shirt',
                'slug' => 'cotton-t-shirt',
                'description' => 'Comfortable 100% cotton t-shirt',
                'price' => 19.99,
                'stock_quantity' => 100,
            ],
            [
                'category_id' => 2,
                'name' => 'Denim Jeans',
                'slug' => 'denim-jeans',
                'description' => 'Classic denim jeans for everyday wear',
                'price' => 49.99,
                'stock_quantity' => 75,
            ],
            [
                'category_id' => 2,
                'name' => 'Winter Jacket',
                'slug' => 'winter-jacket',
                'description' => 'Warm winter jacket with waterproof exterior',
                'price' => 129.99,
                'stock_quantity' => 40,
            ],

            // Books
            [
                'category_id' => 3,
                'name' => 'Laravel Best Practices',
                'slug' => 'laravel-best-practices',
                'description' => 'A comprehensive guide to Laravel development',
                'price' => 39.99,
                'stock_quantity' => 60,
            ],
            [
                'category_id' => 3,
                'name' => 'Clean Code',
                'slug' => 'clean-code',
                'description' => 'A handbook of agile software craftsmanship',
                'price' => 44.99,
                'stock_quantity' => 45,
            ],

            // Home & Kitchen
            [
                'category_id' => 4,
                'name' => 'Coffee Maker',
                'slug' => 'coffee-maker',
                'description' => 'Automatic drip coffee maker',
                'price' => 79.99,
                'stock_quantity' => 35,
            ],
            [
                'category_id' => 4,
                'name' => 'Blender',
                'slug' => 'blender',
                'description' => 'High-speed blender for smoothies and more',
                'price' => 59.99,
                'stock_quantity' => 50,
            ],

            // Sports
            [
                'category_id' => 5,
                'name' => 'Yoga Mat',
                'slug' => 'yoga-mat',
                'description' => 'Non-slip yoga mat with carrying strap',
                'price' => 29.99,
                'stock_quantity' => 80,
            ],
            [
                'category_id' => 5,
                'name' => 'Dumbbells Set',
                'slug' => 'dumbbells-set',
                'description' => 'Adjustable dumbbells set for home workouts',
                'price' => 89.99,
                'stock_quantity' => 25,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}