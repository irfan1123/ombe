<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure a user exists to assign products to
        $user = User::first() ?? User::factory()->create([
            'name' => 'Admin Seller',
            'email' => 'admin@ombe.com',
            'password' => bcrypt('password'),
        ]);

        // Seed 10 Beverages
        $beverages = [
            ['name' => 'Sweet Lemon Tea', 'price' => 12.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Cappuccino Latte', 'price' => 15.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Arabica Coffee', 'price' => 18.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Matcha Latte', 'price' => 20.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Iced Americano', 'price' => 14.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Caramel Macchiato', 'price' => 19.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Espresso Single', 'price' => 10.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Mocha Frappe', 'price' => 22.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Hot Chocolate', 'price' => 16.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Vanilla Latte', 'price' => 17.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
        ];

        foreach ($beverages as $b) {
            Product::create([
                'user_id' => $user->id,
                'name' => $b['name'],
                'description' => 'Delicious ' . $b['name'],
                'price' => $b['price'],
                'image_url' => $b['image_url'],
                'category' => 'Beverages',
            ]);
        }

        // Seed 5 Foods
        $foods = [
            ['name' => 'Croissant', 'price' => 12.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Bagel Cream Cheese', 'price' => 15.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Club Sandwich', 'price' => 25.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Chocolate Muffin', 'price' => 10.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Cheesecake', 'price' => 20.00, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
        ];

        foreach ($foods as $f) {
            Product::create([
                'user_id' => $user->id,
                'name' => $f['name'],
                'description' => 'Tasty ' . $f['name'],
                'price' => $f['price'],
                'image_url' => $f['image_url'],
                'category' => 'Foods',
            ]);
        }
    }
}
