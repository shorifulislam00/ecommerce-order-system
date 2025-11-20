<?php

namespace Tests\Unit\Services;

use App\Contracts\ProductRepositoryInterface;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProductService $productService;
    private ProductRepositoryInterface $productRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->productRepository = $this->createMock(ProductRepositoryInterface::class);
        $this->productService = new ProductService($this->productRepository);
    }

    public function test_can_create_product(): void
    {
        $productData = [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'stock_quantity' => 50,
            'low_stock_threshold' => 10,
            'category_id' => 1,
            'vendor_id' => 1,
        ];

        $product = Product::factory()->make($productData);

        $this->productRepository
            ->expects($this->once())
            ->method('create')
            ->with($productData)
            ->willReturn($product);

        $result = $this->productService->createProduct($productData);

        $this->assertInstanceOf(Product::class, $result);
        $this->assertEquals('Test Product', $result->name);
    }
}