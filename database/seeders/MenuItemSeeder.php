<?php
// database/seeders/MenuItemSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Category;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get category IDs
        $soupId = Category::where('name', 'Soup')->first()->id;
        $mainDishId = Category::where('name', 'Main Dish')->first()->id;
        $drinksId = Category::where('name', 'Drinks')->first()->id;
        $dessertsId = Category::where('name', 'Desserts')->first()->id;
        $sidesId = Category::where('name', 'Sides')->first()->id;
        $addOnsId = Category::where('name', 'Add Ons')->first()->id;

        $menuItems = [
            // Soups
            [
                'categories_id' => $soupId,
                'name' => 'Creamy Mushroom Soup',
                'description' => 'Rich and creamy mushroom soup with herbs',
                'price' => 89.00,
                'stock' => 40,
                'image_path' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=300'
            ],
            [
                'categories_id' => $soupId,
                'name' => 'Tomato Basil Soup',
                'description' => 'Classic tomato soup with fresh basil and cream',
                'price' => 79.00,
                'stock' => 45,
                'image_path' => 'https://images.unsplash.com/photo-1626200412937-c6bf1df2a660?w=300'
            ],
            [
                'categories_id' => $soupId,
                'name' => 'Chicken Noodle Soup',
                'description' => 'Hearty chicken soup with vegetables and egg noodles',
                'price' => 95.00,
                'stock' => 35,
                'image_path' => 'https://images.unsplash.com/photo-1626200412937-c6bf1df2a660?w=300'
            ],
            [
                'categories_id' => $soupId,
                'name' => 'Corn and Bacon Chowder',
                'description' => 'Creamy corn chowder with crispy bacon bits',
                'price' => 99.00,
                'stock' => 30,
                'image_path' => null
            ],
            [
                'categories_id' => $soupId,
                'name' => 'Vegetable Minestrone',
                'description' => 'Italian vegetable soup with beans and pasta',
                'price' => 85.00,
                'stock' => 40,
                'image_path' => null
            ],

            // Main Dishes
            [
                'categories_id' => $mainDishId,
                'name' => 'Grilled Chicken Breast',
                'description' => 'Marinated chicken breast grilled to perfection, served with vegetables',
                'price' => 199.00,
                'stock' => 50,
                'image_path' => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?w=300'
            ],
            [
                'categories_id' => $mainDishId,
                'name' => 'Beef Salpicao',
                'description' => 'Tender beef cubes with garlic and mushroom sauce',
                'price' => 249.00,
                'stock' => 40,
                'image_path' => 'https://images.unsplash.com/photo-1600891964092-4316c288032e?w=300'
            ],
            [
                'categories_id' => $mainDishId,
                'name' => 'Pork Sisig',
                'description' => 'Sizzling chopped pork with onions and chili',
                'price' => 179.00,
                'stock' => 55,
                'image_path' => 'https://images.unsplash.com/photo-1627308595171-d1b5d671a81f?w=300'
            ],
            [
                'categories_id' => $mainDishId,
                'name' => 'Chicken Adobo',
                'description' => 'Classic Filipino chicken adobo with soy sauce and vinegar',
                'price' => 169.00,
                'stock' => 60,
                'image_path' => 'https://images.unsplash.com/photo-1627308595171-d1b5d671a81f?w=300'
            ],
            [
                'categories_id' => $mainDishId,
                'name' => 'Bangus Sisig',
                'description' => 'Sizzling milkfish with onions and special sauce',
                'price' => 189.00,
                'stock' => 35,
                'image_path' => null
            ],
            [
                'categories_id' => $mainDishId,
                'name' => 'Beef Tapa',
                'description' => 'Cured beef served with garlic rice and fried egg',
                'price' => 189.00,
                'stock' => 45,
                'image_path' => 'https://images.unsplash.com/photo-1632778149955-e80f8ceca2e9?w=300'
            ],
            [
                'categories_id' => $mainDishId,
                'name' => 'Pork BBQ Skewers',
                'description' => 'Grilled pork skewers with sweet BBQ sauce',
                'price' => 149.00,
                'stock' => 70,
                'image_path' => 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=300'
            ],

            // Drinks
            [
                'categories_id' => $drinksId,
                'name' => 'Iced Tea',
                'description' => 'Freshly brewed iced tea with lemon',
                'price' => 45.00,
                'stock' => 100,
                'image_path' => 'https://images.unsplash.com/photo-1499638673689-79a0b5115d87?w=300'
            ],
            [
                'categories_id' => $drinksId,
                'name' => 'Calamansi Juice',
                'description' => 'Fresh squeezed calamansi with honey',
                'price' => 49.00,
                'stock' => 90,
                'image_path' => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=300'
            ],
            [
                'categories_id' => $drinksId,
                'name' => 'Fresh Buko Juice',
                'description' => 'Fresh coconut juice with tender coconut meat',
                'price' => 59.00,
                'stock' => 50,
                'image_path' => 'https://images.unsplash.com/photo-1589639661575-6d0e4c0e8289?w=300'
            ],
            [
                'categories_id' => $drinksId,
                'name' => 'Hot Coffee',
                'description' => 'Freshly brewed local coffee',
                'price' => 39.00,
                'stock' => 200,
                'image_path' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=300'
            ],
            [
                'categories_id' => $drinksId,
                'name' => 'Soft Drinks',
                'description' => 'Assorted soft drinks (Coke, Sprite, Royal)',
                'price' => 35.00,
                'stock' => 150,
                'image_path' => null
            ],
            [
                'categories_id' => $drinksId,
                'name' => 'Mango Shake',
                'description' => 'Fresh mango blended with milk',
                'price' => 75.00,
                'stock' => 60,
                'image_path' => 'https://images.unsplash.com/photo-1623746307767-c2e647c9f73c?w=300'
            ],
            [
                'categories_id' => $drinksId,
                'name' => 'Water Bottle',
                'description' => '500ml purified water',
                'price' => 20.00,
                'stock' => 300,
                'image_path' => null
            ],

            // Desserts
            [
                'categories_id' => $dessertsId,
                'name' => 'Leche Flan',
                'description' => 'Creamy caramel custard',
                'price' => 65.00,
                'stock' => 40,
                'image_path' => 'https://images.unsplash.com/photo-1626200412937-c6bf1df2a660?w=300'
            ],
            [
                'categories_id' => $dessertsId,
                'name' => 'Halo-Halo',
                'description' => 'Shaved ice with mixed fruits, beans, leche flan, and ice cream',
                'price' => 89.00,
                'stock' => 45,
                'image_path' => 'https://images.unsplash.com/photo-1626200412937-c6bf1df2a660?w=300'
            ],
            [
                'categories_id' => $dessertsId,
                'name' => 'Mango Graham',
                'description' => 'Mango float with graham crackers and cream',
                'price' => 79.00,
                'stock' => 35,
                'image_path' => null
            ],
            [
                'categories_id' => $dessertsId,
                'name' => 'Buko Pandan',
                'description' => 'Coconut strips with pandan jelly and cream',
                'price' => 69.00,
                'stock' => 40,
                'image_path' => null
            ],
            [
                'categories_id' => $dessertsId,
                'name' => 'Ube Halaya',
                'description' => 'Purple yam jam with grated coconut',
                'price' => 55.00,
                'stock' => 50,
                'image_path' => null
            ],

            // Sides
            [
                'categories_id' => $sidesId,
                'name' => 'Steamed Rice',
                'description' => 'Plain steamed white rice',
                'price' => 25.00,
                'stock' => 500,
                'image_path' => null
            ],
            [
                'categories_id' => $sidesId,
                'name' => 'Garlic Rice',
                'description' => 'Fried rice with garlic',
                'price' => 35.00,
                'stock' => 300,
                'image_path' => 'https://images.unsplash.com/photo-1627308595171-d1b5d671a81f?w=300'
            ],
            [
                'categories_id' => $sidesId,
                'name' => 'French Fries',
                'description' => 'Crispy potato fries with salt',
                'price' => 49.00,
                'stock' => 200,
                'image_path' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=300'
            ],
            [
                'categories_id' => $sidesId,
                'name' => 'Mashed Potato',
                'description' => 'Creamy mashed potatoes with gravy',
                'price' => 55.00,
                'stock' => 80,
                'image_path' => null
            ],
            [
                'categories_id' => $sidesId,
                'name' => 'Buttered Vegetables',
                'description' => 'Mixed vegetables sautéed in butter',
                'price' => 59.00,
                'stock' => 60,
                'image_path' => null
            ],
            [
                'categories_id' => $sidesId,
                'name' => 'Atchara',
                'description' => 'Pickled papaya side dish',
                'price' => 25.00,
                'stock' => 100,
                'image_path' => null
            ],

            // Add Ons
            [
                'categories_id' => $addOnsId,
                'name' => 'Extra Rice',
                'description' => 'Additional serving of rice',
                'price' => 20.00,
                'stock' => 200,
                'image_path' => null
            ],
            [
                'categories_id' => $addOnsId,
                'name' => 'Extra Gravy',
                'description' => 'Additional gravy sauce',
                'price' => 15.00,
                'stock' => 150,
                'image_path' => null
            ],
            [
                'categories_id' => $addOnsId,
                'name' => 'Fried Egg',
                'description' => 'Sunny side up fried egg',
                'price' => 20.00,
                'stock' => 100,
                'image_path' => null
            ],
            [
                'categories_id' => $addOnsId,
                'name' => 'Cheese Slice',
                'description' => 'Single slice of processed cheese',
                'price' => 15.00,
                'stock' => 150,
                'image_path' => null
            ],
            [
                'categories_id' => $addOnsId,
                'name' => 'Extra Sauce',
                'description' => 'Choice of additional sauce (sweet chili, soy, vinegar)',
                'price' => 10.00,
                'stock' => 200,
                'image_path' => null
            ]
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }

        $this->command->info('Menu items seeded successfully!');
    }
}