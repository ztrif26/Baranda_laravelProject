<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ClothingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            [
                'name' => 'T-Shirts',
                'price' => 29.99,
                'duration_days' => 30,
                'features' => 'Cotton blend, Various sizes, Multiple colors',
                'description' => 'Comfortable everyday t-shirts for casual wear.',
            ],
            [
                'name' => 'Jeans',
                'price' => 49.99,
                'duration_days' => 30,
                'features' => 'Denim fabric, Multiple fits, Various washes',
                'description' => 'Classic denim jeans in various styles and fits.',
            ],
            [
                'name' => 'Dresses',
                'price' => 79.99,
                'duration_days' => 30,
                'features' => 'Elegant designs, Various lengths, Special occasions',
                'description' => 'Beautiful dresses for any occasion.',
            ],
            [
                'name' => 'Accessories',
                'price' => 19.99,
                'duration_days' => 30,
                'features' => 'Belts, Hats, Scarves, Jewelry',
                'description' => 'Complete your look with our accessories collection.',
            ],
            [
                'name' => 'Outerwear',
                'price' => 99.99,
                'duration_days' => 30,
                'features' => 'Jackets, Coats, Hoodies, Weather protection',
                'description' => 'Stay warm and stylish with our outerwear collection.',
            ],
        ];

        $createdCategories = [];
        foreach ($categories as $categoryData) {
            $createdCategories[] = Category::create($categoryData);
        }

        // Create Items
        $items = [
            [
                'name' => 'Classic White T-Shirt',
                'email' => 'item1@example.com',
                'phone' => '555-0101',
                'join_date' => now()->subDays(45),
                'status' => 'Active',
                'plan_id' => $createdCategories[0]->id, // T-Shirts
                'notes' => 'Popular item, always in stock.',
            ],
            [
                'name' => 'Blue Denim Jeans',
                'email' => 'item2@example.com',
                'phone' => '555-0102',
                'join_date' => now()->subDays(120),
                'status' => 'Active',
                'plan_id' => $createdCategories[1]->id, // Jeans
                'notes' => 'Best seller, multiple sizes available.',
            ],
            [
                'name' => 'Summer Dress',
                'email' => 'item3@example.com',
                'phone' => '555-0103',
                'join_date' => now()->subDays(15),
                'status' => 'Active',
                'plan_id' => $createdCategories[2]->id, // Dresses
                'notes' => 'New arrival, limited stock.',
            ],
            [
                'name' => 'Leather Belt',
                'email' => 'item4@example.com',
                'phone' => '555-0104',
                'join_date' => now()->subDays(200),
                'status' => 'Active',
                'plan_id' => $createdCategories[3]->id, // Accessories
                'notes' => 'Premium quality, various sizes.',
            ],
            [
                'name' => 'Winter Jacket',
                'email' => 'item5@example.com',
                'phone' => '555-0105',
                'join_date' => now()->subDays(60),
                'status' => 'Inactive',
                'plan_id' => $createdCategories[4]->id, // Outerwear
                'notes' => 'Seasonal item, out of stock.',
            ],
            [
                'name' => 'Cotton Hoodie',
                'email' => 'item6@example.com',
                'phone' => '555-0106',
                'join_date' => now()->subDays(30),
                'status' => 'Active',
                'plan_id' => $createdCategories[4]->id, // Outerwear
                'notes' => 'Comfortable and warm.',
            ],
            [
                'name' => 'Designer Handbag',
                'email' => 'item7@example.com',
                'phone' => '555-0107',
                'join_date' => now()->subDays(90),
                'status' => 'Suspended',
                'plan_id' => $createdCategories[3]->id, // Accessories
                'notes' => 'High-end item, special order required.',
            ],
        ];

        foreach ($items as $itemData) {
            Item::create($itemData);
        }
    }
}

