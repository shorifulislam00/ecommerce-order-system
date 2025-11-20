<?php

namespace Tests\Feature\Api\V1;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'sku',
                        'price',
                        'stock_quantity',
                        'is_active',
                    ]
                ],
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ]
            ]);
    }

    public function test_admin_can_create_product(): void
    {
        $admin = $this->createAdminUser();
        $category = \App\Models\Category::factory()->create();
        $vendor = $this->createVendorUser();

        $productData = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'sku' => 'TEST-SKU-001',
            'price' => 99.99,
            'stock_quantity' => 50,
            'low_stock_threshold' => 10,
            'category_id' => $category->id,
            'vendor_id' => $vendor->id,
            'is_active' => true,
        ];

        $response = $this->actingAsUser($admin)
            ->postJson('/api/v1/products', $productData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'name',
                    'sku',
                    'price',
                ]
            ]);

        $this->assertDatabaseHas('products', [
            'sku' => 'TEST-SKU-001',
            'name' => 'Test Product',
        ]);
    }

    public function test_vendor_can_create_their_own_product(): void
    {
        $vendor = $this->createVendorUser();
        $category = \App\Models\Category::factory()->create();

        $productData = [
            'name' => 'Vendor Product',
            'description' => 'Vendor Description',
            'sku' => 'VENDOR-SKU-001',
            'price' => 49.99,
            'stock_quantity' => 25,
            'low_stock_threshold' => 5,
            'category_id' => $category->id,
        ];

        $response = $this->actingAsUser($vendor)
            ->postJson('/api/v1/products', $productData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('products', [
            'sku' => 'VENDOR-SKU-001',
            'vendor_id' => $vendor->id,
        ]);
    }

    public function test_can_show_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->getJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                ]
            ]);
    }

    public function test_admin_can_update_any_product(): void
    {
        $admin = $this->createAdminUser();
        $product = Product::factory()->create();

        $updateData = [
            'name' => 'Updated Product Name',
            'price' => 199.99,
        ];

        $response = $this->actingAsUser($admin)
            ->putJson("/api/v1/products/{$product->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product Name',
            'price' => 199.99,
        ]);
    }

    public function test_vendor_can_only_update_their_own_products(): void
    {
        $vendor1 = $this->createVendorUser();
        $vendor2 = $this->createVendorUser();
        
        $vendor1Product = Product::factory()->create(['vendor_id' => $vendor1->id]);
        $vendor2Product = Product::factory()->create(['vendor_id' => $vendor2->id]);

        $updateData = ['name' => 'Unauthorized Update'];

        // Vendor1 trying to update Vendor2's product
        $response = $this->actingAsUser($vendor1)
            ->putJson("/api/v1/products/{$vendor2Product->id}", $updateData);

        $response->assertStatus(403);
    }

    public function test_can_search_products(): void
    {
        Product::factory()->create(['name' => 'iPhone 13 Pro']);
        Product::factory()->create(['name' => 'Samsung Galaxy']);

        $response = $this->getJson('/api/v1/products?search=iPhone');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}