<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'company_name' => null,
            'address' => '123 Admin Street, City, Country',
            'phone' => '+1234567890',
            'is_active' => true,
        ]);

        // Create vendor users
        $vendor1 = User::create([
            'name' => 'Vendor One',
            'email' => 'vendor1@example.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'company_name' => 'Vendor One Company',
            'address' => '456 Vendor Ave, City, Country',
            'phone' => '+1234567891',
            'is_active' => true,
        ]);

        $vendor2 = User::create([
            'name' => 'Vendor Two',
            'email' => 'vendor2@example.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'company_name' => 'Vendor Two Corp',
            'address' => '789 Business Rd, City, Country',
            'phone' => '+1234567892',
            'is_active' => true,
        ]);

        // Create customer users
        User::factory()->count(5)->create();

        // Create categories
        $categories = Category::factory()->count(5)->create();

        // Create products for vendor1
        Product::factory()->count(10)->create([
            'vendor_id' => $vendor1->id,
            'category_id' => function() use ($categories) {
                return $categories->random()->id;
            },
        ]);

        // Create products for vendor2
        Product::factory()->count(8)->create([
            'vendor_id' => $vendor2->id,
            'category_id' => function() use ($categories) {
                return $categories->random()->id;
            },
        ]);

        // Create some low stock products
        Product::factory()->count(3)->lowStock()->create([
            'vendor_id' => $vendor1->id,
            'category_id' => function() use ($categories) {
                return $categories->random()->id;
            },
        ]);

        // Create some out of stock products
        Product::factory()->count(2)->outOfStock()->create([
            'vendor_id' => $vendor2->id,
            'category_id' => function() use ($categories) {
                return $categories->random()->id;
            },
        ]);

        $this->call(OrderSeeder::class);
    }
}