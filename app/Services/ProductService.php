<?php

namespace App\Services;

use App\Contracts\ProductRepositoryInterface;
use App\Events\LowStockAlertEvent;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = $this->productRepository->create($data);

            if (isset($data['variants'])) {
                foreach ($data['variants'] as $variantData) {
                    $product->variants()->create($variantData);
                }
            }

            $this->checkLowStock($product);

            return $product->load('variants');
        });
    }

    public function updateProduct(int $productId, array $data): Product
    {
        return DB::transaction(function () use ($productId, $data) {
            $product = $this->productRepository->update($productId, $data);

            if (isset($data['variants'])) {
                $product->variants()->delete();
                foreach ($data['variants'] as $variantData) {
                    $product->variants()->create($variantData);
                }
            }

            $this->checkLowStock($product);

            return $product->load('variants');
        });
    }

    public function importProducts(UploadedFile $file): array
    {
        $import = new class {
            public $results = ['success' => 0, 'errors' => []];

            public function collection($rows)
            {
                foreach ($rows as $row) {
                    try {
                        DB::transaction(function () use ($row) {
                            $productData = [
                                'name' => $row['name'],
                                'description' => $row['description'] ?? null,
                                'sku' => $row['sku'],
                                'price' => $row['price'],
                                'stock_quantity' => $row['stock_quantity'] ?? 0,
                                'low_stock_threshold' => $row['low_stock_threshold'] ?? 10,
                                'category_id' => $row['category_id'],
                                'vendor_id' => $row['vendor_id'],
                                'is_active' => true,
                            ];

                            $product = Product::create($productData);

                            if (isset($row['variants'])) {
                                foreach (json_decode($row['variants'], true) as $variant) {
                                    $product->variants()->create($variant);
                                }
                            }

                            $this->results['success']++;
                        });
                    } catch (\Exception $e) {
                        $this->results['errors'][] = "Row {$row['sku']}: {$e->getMessage()}";
                    }
                }
            }
        };

        Excel::import($import, $file);

        return $import->results;
    }

    public function updateStock(int $productId, int $quantity, string $reason = 'manual_adjustment'): bool
    {
        return DB::transaction(function () use ($productId, $quantity, $reason) {
            $product = $this->productRepository->find($productId);
            
            if (!$product) {
                return false;
            }

            $oldQuantity = $product->stock_quantity;
            $updated = $this->productRepository->updateStock($productId, $quantity);

            if ($updated) {
                $this->logInventoryChange($product, null, $oldQuantity, $quantity, $reason);
                $this->checkLowStock($product);
            }

            return $updated;
        });
    }

    private function checkLowStock(Product $product): void
    {
        if ($product->isLowStock()) {
            event(new LowStockAlertEvent($product));
        }

        foreach ($product->variants as $variant) {
            if ($variant->isLowStock()) {
                event(new LowStockAlertEvent($variant));
            }
        }
    }

    private function logInventoryChange(
        Product $product,
        ?ProductVariant $variant,
        int $oldQuantity,
        int $newQuantity,
        string $reason
    ): void {
        $change = $newQuantity - $oldQuantity;
        $type = $change > 0 ? 'in' : 'out';

        \App\Models\InventoryLog::create([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'type' => $type,
            'quantity' => abs($change),
            'stock_quantity_after' => $newQuantity,
            'reason' => $reason,
            'user_id' => auth()->id(),
        ]);
    }
}