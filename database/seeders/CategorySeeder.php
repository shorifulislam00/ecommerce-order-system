<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Electronics & Gadgets
            [
                'name' => 'Smartphones & Tablets',
                'description' => 'Latest smartphones, tablets, and mobile accessories',
                'slug' => 'smartphones-tablets',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Laptops & Computers',
                'description' => 'Laptops, desktops, computer components, and accessories',
                'slug' => 'laptops-computers',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Audio & Headphones',
                'description' => 'Headphones, earphones, speakers, and audio equipment',
                'slug' => 'audio-headphones',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Cameras & Photography',
                'description' => 'Digital cameras, lenses, and photography equipment',
                'slug' => 'cameras-photography',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Smart Home & IoT',
                'description' => 'Smart home devices, IoT gadgets, and home automation',
                'slug' => 'smart-home-iot',
                'parent_id' => null,
                'is_active' => true,
            ],

            // Fashion & Clothing
            [
                'name' => "Men's Fashion",
                'description' => "Clothing, shoes, and accessories for men",
                'slug' => 'mens-fashion',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => "Women's Fashion",
                'description' => "Clothing, shoes, and accessories for women",
                'slug' => 'womens-fashion',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => "Kids & Baby",
                'description' => "Clothing, toys, and accessories for kids and babies",
                'slug' => 'kids-baby',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Shoes & Footwear',
                'description' => 'Sneakers, formal shoes, boots, and all types of footwear',
                'slug' => 'shoes-footwear',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Bags & Luggage',
                'description' => 'Handbags, backpacks, luggage, and travel accessories',
                'slug' => 'bags-luggage',
                'parent_id' => null,
                'is_active' => true,
            ],

            // Home & Living
            [
                'name' => 'Furniture',
                'description' => 'Home furniture, office furniture, and outdoor furniture',
                'slug' => 'furniture',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Home Decor',
                'description' => 'Home decoration items, art, and interior design accessories',
                'slug' => 'home-decor',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Kitchen & Dining',
                'description' => 'Kitchen appliances, cookware, and dining accessories',
                'slug' => 'kitchen-dining',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Bed & Bath',
                'description' => 'Bedding, bath towels, and bathroom accessories',
                'slug' => 'bed-bath',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Garden & Outdoor',
                'description' => 'Gardening tools, outdoor furniture, and patio accessories',
                'slug' => 'garden-outdoor',
                'parent_id' => null,
                'is_active' => true,
            ],

            // Health & Beauty
            [
                'name' => 'Skincare',
                'description' => 'Face creams, serums, cleansers, and skincare products',
                'slug' => 'skincare',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Makeup & Cosmetics',
                'description' => 'Makeup products, cosmetics, and beauty tools',
                'slug' => 'makeup-cosmetics',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Hair Care',
                'description' => 'Shampoos, conditioners, hair styling products, and tools',
                'slug' => 'hair-care',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Fragrances',
                'description' => 'Perfumes, colognes, and body sprays',
                'slug' => 'fragrances',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Personal Care',
                'description' => 'Personal hygiene, grooming, and wellness products',
                'slug' => 'personal-care',
                'parent_id' => null,
                'is_active' => true,
            ]
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create some subcategories for better organization
        $this->createSubcategories();
    }

    private function createSubcategories(): void
    {
        // Find parent categories
        $smartphones = Category::where('slug', 'smartphones-tablets')->first();
        $laptops = Category::where('slug', 'laptops-computers')->first();
        $mensFashion = Category::where('slug', 'mens-fashion')->first();
        $womensFashion = Category::where('slug', 'womens-fashion')->first();
        $kitchen = Category::where('slug', 'kitchen-dining')->first();

        $subcategories = [
            // Smartphone subcategories
            [
                'name' => 'iPhones',
                'description' => 'Apple iPhone smartphones and accessories',
                'slug' => 'iphones',
                'parent_id' => $smartphones->id,
                'is_active' => true,
            ],
            [
                'name' => 'Android Phones',
                'description' => 'Android smartphones from Samsung, Google, and more',
                'slug' => 'android-phones',
                'parent_id' => $smartphones->id,
                'is_active' => true,
            ],
            [
                'name' => 'Tablets',
                'description' => 'iPad, Android tablets, and tablet accessories',
                'slug' => 'tablets',
                'parent_id' => $smartphones->id,
                'is_active' => true,
            ],

            // Laptop subcategories
            [
                'name' => 'Gaming Laptops',
                'description' => 'High-performance laptops for gaming',
                'slug' => 'gaming-laptops',
                'parent_id' => $laptops->id,
                'is_active' => true,
            ],
            [
                'name' => 'Business Laptops',
                'description' => 'Laptops for business and professional use',
                'slug' => 'business-laptops',
                'parent_id' => $laptops->id,
                'is_active' => true,
            ],
            [
                'name' => 'Apple MacBooks',
                'description' => 'MacBook Pro, MacBook Air, and Apple laptops',
                'slug' => 'macbooks',
                'parent_id' => $laptops->id,
                'is_active' => true,
            ],

            // Men's Fashion subcategories
            [
                'name' => "Men's T-Shirts",
                'description' => "Casual and formal t-shirts for men",
                'slug' => 'mens-tshirts',
                'parent_id' => $mensFashion->id,
                'is_active' => true,
            ],
            [
                'name' => "Men's Jeans",
                'description' => "Denim jeans and pants for men",
                'slug' => 'mens-jeans',
                'parent_id' => $mensFashion->id,
                'is_active' => true,
            ],
            [
                'name' => "Men's Formal Wear",
                'description' => "Suits, dress shirts, and formal attire for men",
                'slug' => 'mens-formal-wear',
                'parent_id' => $mensFashion->id,
                'is_active' => true,
            ],

            // Women's Fashion subcategories
            [
                'name' => "Women's Dresses",
                'description' => "Casual, formal, and party dresses for women",
                'slug' => 'womens-dresses',
                'parent_id' => $womensFashion->id,
                'is_active' => true,
            ],
            [
                'name' => "Women's Tops & Blouses",
                'description' => "Tops, blouses, and shirts for women",
                'slug' => 'womens-tops-blouses',
                'parent_id' => $womensFashion->id,
                'is_active' => true,
            ],
            [
                'name' => "Women's Activewear",
                'description' => "Yoga pants, sports bras, and workout clothes for women",
                'slug' => 'womens-activewear',
                'parent_id' => $womensFashion->id,
                'is_active' => true,
            ],

            // Kitchen subcategories
            [
                'name' => 'Coffee Makers',
                'description' => 'Espresso machines, drip coffee makers, and accessories',
                'slug' => 'coffee-makers',
                'parent_id' => $kitchen->id,
                'is_active' => true,
            ],
            [
                'name' => 'Cookware Sets',
                'description' => 'Pots, pans, and cooking utensil sets',
                'slug' => 'cookware-sets',
                'parent_id' => $kitchen->id,
                'is_active' => true,
            ],
            [
                'name' => 'Small Appliances',
                'description' => 'Blenders, toasters, microwaves, and kitchen gadgets',
                'slug' => 'small-appliances',
                'parent_id' => $kitchen->id,
                'is_active' => true,
            ],
        ];

        foreach ($subcategories as $subcategoryData) {
            Category::create($subcategoryData);
        }
    }
}