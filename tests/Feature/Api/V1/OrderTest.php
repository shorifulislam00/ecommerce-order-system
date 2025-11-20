<?php

namespace Tests\Feature\Api\V1;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_order(): void
    {
        $customer = $this->createCustomerUser();
        $product1 = Product::factory()->create(['stock_quantity' => 10]);
        $product2 = Product::factory()->create(['stock_quantity' => 5]);

        $orderData = [
            'shipping_address' => '123 Test Street, Test City',
            'billing_address' => '123 Test Street, Test City',
            'tax_amount' => 10.00,
            'shipping_amount' => 5.00,
            'items' => [
                [
                    'product_id' => $product1->id,
                    'quantity' => 2,
                ],
                [
                    'product_id' => $product2->id,
                    'quantity' => 1,
                ],
            ],
        ];

        $response = $this->actingAsUser($customer)
            ->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'order_number',
                    'status',
                    'total_amount',
                    'items' => [
                        '*' => [
                            'id',
                            'quantity',
                            'unit_price',
                            'total_price',
                        ]
                    ]
                ]
            ]);

        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
            'status' => 'pending',
        ]);

        // Check inventory was updated
        $this->assertEquals(8, $product1->fresh()->stock_quantity);
        $this->assertEquals(4, $product2->fresh()->stock_quantity);
    }

    public function test_cannot_create_order_with_insufficient_stock(): void
    {
        $customer = $this->createCustomerUser();
        $product = Product::factory()->create(['stock_quantity' => 5]);

        $orderData = [
            'shipping_address' => '123 Test Street',
            'billing_address' => '123 Test Street',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10, // More than available
                ],
            ],
        ];

        $response = $this->actingAsUser($customer)
            ->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(422); // Validation error
    }

    public function test_customer_can_view_their_orders(): void
    {
        $customer = $this->createCustomerUser();
        $otherCustomer = $this->createCustomerUser();

        \App\Models\Order::factory()->count(3)->create(['customer_id' => $customer->id]);
        \App\Models\Order::factory()->count(2)->create(['customer_id' => $otherCustomer->id]);

        $response = $this->actingAsUser($customer)
            ->getJson('/api/v1/orders');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_admin_can_view_all_orders(): void
    {
        $admin = $this->createAdminUser();
        \App\Models\Order::factory()->count(5)->create();

        $response = $this->actingAsUser($admin)
            ->getJson('/api/v1/orders');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_admin_can_update_order_status(): void
    {
        $admin = $this->createAdminUser();
        $order = \App\Models\Order::factory()->create(['status' => 'pending']);

        $response = $this->actingAsUser($admin)
            ->postJson("/api/v1/orders/{$order->id}/status", [
                'status' => 'processing',
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);
    }

    public function test_customer_can_cancel_their_order(): void
    {
        $customer = $this->createCustomerUser();
        $order = \App\Models\Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => 'pending',
        ]);

        $product = Product::factory()->create(['stock_quantity' => 5]);
        \App\Models\OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $initialStock = $product->stock_quantity;

        $response = $this->actingAsUser($customer)
            ->postJson("/api/v1/orders/{$order->id}/cancel");

        $response->assertStatus(200);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);

        // Check inventory was restored
        $this->assertEquals($initialStock, $product->fresh()->stock_quantity);
    }
}