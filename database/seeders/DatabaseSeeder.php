<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FoodItem;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'city' => 'New York',
        ]);

        // Categories
        $categories = [
            ['name' => 'Burgers', 'slug' => 'burgers'],
            ['name' => 'Pizza', 'slug' => 'pizza'],
            ['name' => 'Sushi', 'slug' => 'sushi'],
            ['name' => 'Desserts', 'slug' => 'desserts'],
            ['name' => 'Drinks', 'slug' => 'drinks'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $cats = Category::all();

        // Restaurants
        $restaurants = [
            [
                'name' => 'Burger King',
                'city' => 'New York',
                'address' => '123 Broadway, NY',
                'image' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGJ1cmdlcnxlbnwwfHwwfHx8MA%3D%3D',
                'description' => 'Home of the Whopper.',
                'rating' => 4.5,
            ],
            [
                'name' => 'Pizza Hut',
                'city' => 'Los Angeles',
                'address' => '456 Sunset Blvd, LA',
                'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cGl6emF8ZW58MHx8MHx8fDA%3D',
                'description' => 'Best pizza in town.',
                'rating' => 4.2,
            ],
            [
                'name' => 'Sushi Zen',
                'city' => 'New York',
                'address' => '789 5th Ave, NY',
                'image' => 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c3VzaGl8ZW58MHx8MHx8fDA%3D',
                'description' => 'Authentic Japanese sushi.',
                'rating' => 4.8,
            ],
        ];

        foreach ($restaurants as $res) {
            $restaurant = Restaurant::create($res);

            // Seed food items for each restaurant
            foreach ($cats as $cat) {
                FoodItem::create([
                    'restaurant_id' => $restaurant->id,
                    'category_id' => $cat->id,
                    'name' => $cat->name . ' Special',
                    'price' => rand(10, 50),
                    'description' => 'Delicious ' . strtolower($cat->name) . ' prepared with fresh ingredients.',
                    'is_trending' => rand(0, 1),
                    'image' => $restaurant->image,
                ]);
            }
        }
    }
}
