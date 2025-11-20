<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $products = Product::all();

        if ($customers->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($customers as $customer) {
            // Create 1-3 orders per customer
            $orderCount = rand(1, 3);
            
            for ($i = 0; $i < $orderCount; $i++) {
                $order = Order::create([
                    'order_number' => 'ORD-' . date('Ymd') . '-' . str_pad($customer->id . $i, 4, '0', STR_PAD_LEFT),
                    'customer_id' => $customer->id,
                    'status' => $this->getRandomStatus(),
                    'total_amount' => 0, // Will be calculated
                    'tax_amount' => 0,
                    'shipping_amount' => 5.00,
                    'shipping_address' => $customer->address,
                    'billing_address' => $customer->address,
                    'customer_email' => $customer->email,
                    'customer_phone' => $customer->phone,
                    'notes' => $this->faker->optional()->sentence(),
                ]);

                // Add 1-3 items to each order
                $itemCount = rand(1, 3);
                $totalAmount = 0;
                
                for ($j = 0; $j < $itemCount; $j++) {
                    $product = $products->random();
                    $quantity = rand(1, 2);
                    $unitPrice = $product->price;
                    $totalPrice = $unitPrice * $quantity;
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_variant_id' => null,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $totalPrice,
                    ]);
                    
                    $totalAmount += $totalPrice;
                }

                // Update order total
                $order->update([
                    'total_amount' => $totalAmount + $order->shipping_amount,
                ]);
            }
        }
    }

    private function getRandomStatus(): string
    {
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $weights = [30, 25, 20, 20, 5]; // Probability weights
        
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

    // Add faker instance
    private $faker;

    public function __construct()
    {
        $this->faker = \Faker\Factory::create();
    }
}