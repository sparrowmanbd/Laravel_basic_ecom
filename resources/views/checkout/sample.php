<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Delete all existing products and categories to start fresh
        Product::truncate();
        Category::truncate();

        // Create some sample categories
        $electronics = Category::create(['name' => 'Electronics']);
        $books = Category::create(['name' => 'Books']);
        $clothing = Category::create(['name' => 'Clothing']);

        // Create products for the 'Electronics' category
        $electronics->products()->create([
            'name' => 'Laptop',
            'description' => 'A high-performance laptop with a fast processor and 16GB of RAM.',
            'price' => 1200.00,
            'image' => 'https://placehold.co/400x300/60a5fa/ffffff?text=Laptop',
        ]);
        $electronics->products()->create([
            'name' => 'Smartphone',
            'description' => 'The latest smartphone with an incredible camera and long-lasting battery.',
            'price' => 899.99,
            'image' => 'https://placehold.co/400x300/34d399/ffffff?text=Smartphone',
        ]);
        $electronics->products()->create([
            'name' => 'Wireless Headphones',
            'description' => 'Noise-cancelling headphones for an immersive audio experience.',
            'price' => 199.50,
            'image' => 'https://placehold.co/400x300/a78bfa/ffffff?text=Headphones',
        ]);

        // Create products for the 'Books' category
        $books->products()->create([
            'name' => 'The Hitchhiker\'s Guide to the Galaxy',
            'description' => 'A comedic science fiction series by Douglas Adams.',
            'price' => 15.75,
            'image' => 'https://placehold.co/400x300/fca5a5/ffffff?text=Book',
        ]);
        $books->products()->create([
            'name' => 'Dune',
            'description' => 'An epic science fiction novel by Frank Herbert.',
            'price' => 22.00,
            'image' => 'https://placehold.co/400x300/f87171/ffffff?text=Dune',
        ]);

        // Create products for the 'Clothing' category
        $clothing->products()->create([
            'name' => 'T-Shirt',
            'description' => 'A comfortable and stylish cotton t-shirt.',
            'price' => 25.00,
            'image' => 'https://placehold.co/400x300/fdba74/ffffff?text=T-Shirt',
        ]);
        $clothing->products()->create([
            'name' => 'Jeans',
            'description' => 'Classic fit denim jeans for everyday wear.',
            'price' => 59.99,
            'image' => 'https://placehold.co/400x300/fb923c/ffffff?text=Jeans',
        ]);
    }
}
