<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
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
            'company_name' => 'E-Commerce Admin',
            'address' => '123 Admin Street, San Francisco, CA 94102',
            'phone' => '+1-555-0101',
            'is_active' => true,
        ]);

        // Create vendor users with realistic names
        $techVendor = User::create([
            'name' => 'Tech Galaxy',
            'email' => 'tech@example.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'company_name' => 'Tech Galaxy Electronics Inc.',
            'address' => '456 Silicon Valley, San Jose, CA 95128',
            'phone' => '+1-555-0102',
            'is_active' => true,
        ]);

        $fashionVendor = User::create([
            'name' => 'Urban Style',
            'email' => 'fashion@example.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'company_name' => 'Urban Style Fashion Co.',
            'address' => '789 Fashion Avenue, New York, NY 10001',
            'phone' => '+1-555-0103',
            'is_active' => true,
        ]);

        $homeVendor = User::create([
            'name' => 'Home Essentials',
            'email' => 'home@example.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'company_name' => 'Home Essentials Ltd.',
            'address' => '321 Comfort Road, Chicago, IL 60601',
            'phone' => '+1-555-0104',
            'is_active' => true,
        ]);

        // Create customer users
        $customers = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'address' => '123 Main Street, Boston, MA 02108',
                'phone' => '+1-555-0105',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'address' => '456 Oak Avenue, Seattle, WA 98101',
                'phone' => '+1-555-0106',
            ],
            [
                'name' => 'Mike Davis',
                'email' => 'mike.davis@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'address' => '789 Pine Road, Austin, TX 73301',
                'phone' => '+1-555-0107',
            ],
            [
                'name' => 'Emily Wilson',
                'email' => 'emily.wilson@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'address' => '321 Elm Street, Denver, CO 80202',
                'phone' => '+1-555-0108',
            ],
            [
                'name' => 'David Brown',
                'email' => 'david.brown@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'address' => '654 Maple Drive, Miami, FL 33101',
                'phone' => '+1-555-0109',
            ]
        ];

        foreach ($customers as $customerData) {
            User::create($customerData);
        }

        // Create realistic e-commerce categories
        $categories = $this->createRealisticCategories();

        // Create realistic products for each vendor
        $products = $this->createRealisticProducts($techVendor, $fashionVendor, $homeVendor, $categories);

        // Create realistic orders
        $this->createRealisticOrders($products);

        // Create some low stock and out of stock products
        $this->createStockAlerts($products);
    }

    private function createRealisticCategories(): \Illuminate\Database\Eloquent\Collection
    {
        $categories = [
            // Electronics
            [
                'name' => 'Smartphones',
                'description' => 'Latest smartphones from Apple, Samsung, Google and more',
                'slug' => 'smartphones',
                'is_active' => true,
            ],
            [
                'name' => 'Laptops',
                'description' => 'Laptops, ultrabooks, and gaming laptops',
                'slug' => 'laptops',
                'is_active' => true,
            ],
            [
                'name' => 'Headphones',
                'description' => 'Wireless headphones, earbuds, and audio accessories',
                'slug' => 'headphones',
                'is_active' => true,
            ],
            [
                'name' => 'Smart Watches',
                'description' => 'Smartwatches and fitness trackers',
                'slug' => 'smart-watches',
                'is_active' => true,
            ],

            // Fashion
            [
                'name' => "Men's T-Shirts",
                'description' => "Casual and premium t-shirts for men",
                'slug' => 'mens-tshirts',
                'is_active' => true,
            ],
            [
                'name' => "Women's Dresses",
                'description' => "Casual, formal, and party dresses",
                'slug' => 'womens-dresses',
                'is_active' => true,
            ],
            [
                'name' => 'Sneakers',
                'description' => 'Sports and casual sneakers for all',
                'slug' => 'sneakers',
                'is_active' => true,
            ],
            [
                'name' => 'Jeans',
                'description' => 'Denim jeans for men and women',
                'slug' => 'jeans',
                'is_active' => true,
            ],

            // Home
            [
                'name' => 'Kitchen Appliances',
                'description' => 'Coffee makers, blenders, and kitchen gadgets',
                'slug' => 'kitchen-appliances',
                'is_active' => true,
            ],
            [
                'name' => 'Home Decor',
                'description' => 'Wall art, vases, and decorative items',
                'slug' => 'home-decor',
                'is_active' => true,
            ],
            [
                'name' => 'Bedding',
                'description' => 'Bed sheets, pillows, and comforters',
                'slug' => 'bedding',
                'is_active' => true,
            ],
            [
                'name' => 'Cookware',
                'description' => 'Pots, pans, and cooking utensils',
                'slug' => 'cookware',
                'is_active' => true,
            ]
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        return Category::all();
    }

    private function createRealisticProducts($techVendor, $fashionVendor, $homeVendor, $categories): array
    {
        $products = [];

        // Tech Products
        $techProducts = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest iPhone with A17 Pro chip and titanium design',
                'sku' => 'IPHONE15-PRO-256',
                'price' => 999.99,
                'stock_quantity' => 50,
                'low_stock_threshold' => 10,
                'category_id' => $categories->where('slug', 'smartphones')->first()->id,
                'vendor_id' => $techVendor->id,
                'attributes' => json_encode(['color' => 'Natural Titanium', 'storage' => '256GB', 'brand' => 'Apple'])
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Premium Android smartphone with S Pen',
                'sku' => 'SAMSUNG-S24-ULTRA',
                'price' => 1199.99,
                'stock_quantity' => 35,
                'low_stock_threshold' => 8,
                'category_id' => $categories->where('slug', 'smartphones')->first()->id,
                'vendor_id' => $techVendor->id,
                'attributes' => json_encode(['color' => 'Phantom Black', 'storage' => '512GB', 'brand' => 'Samsung'])
            ],
            [
                'name' => 'MacBook Pro 14" M3',
                'description' => 'Powerful laptop for professionals and creatives',
                'sku' => 'MBP-14-M3-512',
                'price' => 1999.99,
                'stock_quantity' => 25,
                'low_stock_threshold' => 5,
                'category_id' => $categories->where('slug', 'laptops')->first()->id,
                'vendor_id' => $techVendor->id,
                'attributes' => json_encode(['color' => 'Space Gray', 'storage' => '512GB', 'ram' => '16GB'])
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Industry-leading noise canceling wireless headphones',
                'sku' => 'SONY-WH1000XM5',
                'price' => 399.99,
                'stock_quantity' => 40,
                'low_stock_threshold' => 10,
                'category_id' => $categories->where('slug', 'headphones')->first()->id,
                'vendor_id' => $techVendor->id,
                'attributes' => json_encode(['color' => 'Black', 'battery_life' => '30 hours'])
            ],
            [
                'name' => 'Apple Watch Series 9',
                'description' => 'Advanced smartwatch with health monitoring',
                'sku' => 'APPLE-WATCH-S9',
                'price' => 429.99,
                'stock_quantity' => 60,
                'low_stock_threshold' => 15,
                'category_id' => $categories->where('slug', 'smart-watches')->first()->id,
                'vendor_id' => $techVendor->id,
                'attributes' => json_encode(['color' => 'Midnight', 'size' => '45mm', 'cellular' => false])
            ]
        ];

        // Fashion Products
        $fashionProducts = [
            [
                'name' => 'Premium Cotton T-Shirt',
                'description' => 'Soft 100% cotton t-shirt for everyday wear',
                'sku' => 'TSHIRT-COTTON-BLK',
                'price' => 29.99,
                'stock_quantity' => 100,
                'low_stock_threshold' => 20,
                'category_id' => $categories->where('slug', 'mens-tshirts')->first()->id,
                'vendor_id' => $fashionVendor->id,
                'attributes' => json_encode(['color' => 'Black', 'size' => 'M', 'material' => 'Cotton'])
            ],
            [
                'name' => 'Summer Floral Dress',
                'description' => 'Lightweight floral print dress for summer',
                'sku' => 'DRESS-FLORAL-SUM',
                'price' => 59.99,
                'stock_quantity' => 45,
                'low_stock_threshold' => 10,
                'category_id' => $categories->where('slug', 'womens-dresses')->first()->id,
                'vendor_id' => $fashionVendor->id,
                'attributes' => json_encode(['color' => 'Multi', 'size' => 'S', 'material' => 'Polyester'])
            ],
            [
                'name' => 'Nike Air Force 1',
                'description' => 'Classic white sneakers for casual wear',
                'sku' => 'NIKE-AF1-WHITE',
                'price' => 110.00,
                'stock_quantity' => 30,
                'low_stock_threshold' => 8,
                'category_id' => $categories->where('slug', 'sneakers')->first()->id,
                'vendor_id' => $fashionVendor->id,
                'attributes' => json_encode(['color' => 'White', 'size' => 'US 10', 'brand' => 'Nike'])
            ],
            [
                'name' => 'Slim Fit Jeans',
                'description' => 'Comfortable slim fit denim jeans',
                'sku' => 'JEANS-SLIM-BLUE',
                'price' => 79.99,
                'stock_quantity' => 65,
                'low_stock_threshold' => 15,
                'category_id' => $categories->where('slug', 'jeans')->first()->id,
                'vendor_id' => $fashionVendor->id,
                'attributes' => json_encode(['color' => 'Blue', 'size' => '32x32', 'fit' => 'Slim'])
            ]
        ];

        // Home Products
        $homeProducts = [
            [
                'name' => 'Ninja Foodi Air Fryer',
                'description' => 'Multi-purpose air fryer and pressure cooker',
                'sku' => 'NINJA-FOODI-AF',
                'price' => 199.99,
                'stock_quantity' => 25,
                'low_stock_threshold' => 5,
                'category_id' => $categories->where('slug', 'kitchen-appliances')->first()->id,
                'vendor_id' => $homeVendor->id,
                'attributes' => json_encode(['color' => 'Black', 'capacity' => '6QT', 'power' => '1500W'])
            ],
            [
                'name' => 'Modern Wall Art Set',
                'description' => 'Set of 3 abstract canvas wall art pieces',
                'sku' => 'WALL-ART-SET3',
                'price' => 89.99,
                'stock_quantity' => 15,
                'low_stock_threshold' => 3,
                'category_id' => $categories->where('slug', 'home-decor')->first()->id,
                'vendor_id' => $homeVendor->id,
                'attributes' => json_encode(['color' => 'Multi', 'material' => 'Canvas', 'pieces' => 3])
            ],
            [
                'name' => 'Luxury Bamboo Sheets',
                'description' => 'Premium bamboo cotton blend bed sheets',
                'sku' => 'SHEETS-BAMBOO-QN',
                'price' => 129.99,
                'stock_quantity' => 40,
                'low_stock_threshold' => 10,
                'category_id' => $categories->where('slug', 'bedding')->first()->id,
                'vendor_id' => $homeVendor->id,
                'attributes' => json_encode(['color' => 'White', 'size' => 'Queen', 'material' => 'Bamboo'])
            ],
            [
                'name' => 'Non-Stick Cookware Set',
                'description' => '10-piece non-stick cookware set',
                'sku' => 'COOKWARE-SET-10',
                'price' => 149.99,
                'stock_quantity' => 20,
                'low_stock_threshold' => 4,
                'category_id' => $categories->where('slug', 'cookware')->first()->id,
                'vendor_id' => $homeVendor->id,
                'attributes' => json_encode(['color' => 'Gray', 'pieces' => 10, 'material' => 'Ceramic'])
            ]
        ];

        // Create all products
        foreach (array_merge($techProducts, $fashionProducts, $homeProducts) as $productData) {
            $products[] = Product::create($productData);
        }

        return $products;
    }

    private function createRealisticOrders($products): void
    {
        $customers = User::where('role', 'customer')->get();
        $orderStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $statusWeights = [20, 25, 30, 20, 5]; // Probability weights

        foreach ($customers as $customer) {
            // Create 2-4 orders per customer
            $orderCount = rand(2, 4);
            
            for ($i = 0; $i < $orderCount; $i++) {
                $status = $this->getWeightedRandomStatus($orderStatuses, $statusWeights);
                
                $order = Order::create([
                    'order_number' => 'ORD-' . date('Ymd') . '-' . str_pad($customer->id . $i, 4, '0', STR_PAD_LEFT),
                    'customer_id' => $customer->id,
                    'status' => $status,
                    'total_amount' => 0, // Will be calculated
                    'tax_amount' => 0,
                    'shipping_amount' => $status === 'cancelled' ? 0 : 9.99,
                    'shipping_address' => $customer->address,
                    'billing_address' => $customer->address,
                    'customer_email' => $customer->email,
                    'customer_phone' => $customer->phone,
                    'notes' => $this->generateOrderNotes($status),
                    'cancelled_at' => $status === 'cancelled' ? now() : null,
                    'cancellation_reason' => $status === 'cancelled' ? 'Changed mind' : null,
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);

                // Add 1-3 items to each order
                $itemCount = rand(1, 3);
                $totalAmount = 0;
                $selectedProducts = collect($products)->random($itemCount);
                
                foreach ($selectedProducts as $product) {
                    $quantity = rand(1, 2);
                    $unitPrice = $product->price;
                    $totalPrice = $unitPrice * $quantity;
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $totalPrice,
                    ]);
                    
                    $totalAmount += $totalPrice;

                    // Update product stock for delivered orders
                    if ($status === 'delivered') {
                        $product->decrement('stock_quantity', $quantity);
                    }
                }

                // Update order total
                $order->update([
                    'total_amount' => $totalAmount + $order->shipping_amount,
                    'tax_amount' => $totalAmount * 0.08, // 8% tax
                ]);

                // Update total_amount to include tax
                $order->update([
                    'total_amount' => $totalAmount + $order->tax_amount + $order->shipping_amount,
                ]);
            }
        }
    }

    private function createStockAlerts($products): void
    {
        // Create some low stock products
        $lowStockProducts = collect($products)->random(3);
        foreach ($lowStockProducts as $product) {
            $product->update([
                'stock_quantity' => rand(1, 5),
                'low_stock_threshold' => 10,
            ]);
        }

        // Create some out of stock products
        $outOfStockProducts = collect($products)->random(2);
        foreach ($outOfStockProducts as $product) {
            $product->update([
                'stock_quantity' => 0,
            ]);
        }
    }

    private function getWeightedRandomStatus($statuses, $weights): string
    {
        $random = rand(1, 100);
        $cumulative = 0;
        
        foreach ($weights as $index => $weight) {
            $cumulative += $weight;
            if ($random <= $cumulative) {
                return $statuses[$index];
            }
        }
        
        return 'pending';
    }

    private function generateOrderNotes($status): ?string
    {
        $notes = [
            'pending' => 'Please deliver after 5 PM',
            'processing' => 'Gift wrapping requested',
            'shipped' => 'Leave at front door if no answer',
            'delivered' => 'Signature required',
            'cancelled' => null
        ];

        return $notes[$status];
    }
}