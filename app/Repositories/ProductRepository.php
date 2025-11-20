<?php

namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Product();
    }

    public function search(string $query, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->with(['category', 'vendor', 'variants'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('sku', 'LIKE', "%{$query}%");
            })
            ->when(isset($filters['category_id']), function ($q) use ($filters) {
                $q->where('category_id', $filters['category_id']);
            })
            ->when(isset($filters['vendor_id']), function ($q) use ($filters) {
                $q->where('vendor_id', $filters['vendor_id']);
            })
            ->when(isset($filters['min_price']), function ($q) use ($filters) {
                $q->where('price', '>=', $filters['min_price']);
            })
            ->when(isset($filters['max_price']), function ($q) use ($filters) {
                $q->where('price', '<=', $filters['max_price']);
            })
            ->when(isset($filters['in_stock']), function ($q) use ($filters) {
                if ($filters['in_stock']) {
                    $q->where('stock_quantity', '>', 0);
                }
            })
            ->paginate($filters['per_page'] ?? 15);
    }

    public function getLowStockProducts(): array
    {
        return $this->model
            ->with(['vendor'])
            ->where('stock_quantity', '<=', \DB::raw('low_stock_threshold'))
            ->get()
            ->toArray();
    }

    public function getVendorProducts(int $vendorId, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->with(['category', 'variants'])
            ->where('vendor_id', $vendorId)
            ->when(isset($filters['category_id']), function ($q) use ($filters) {
                $q->where('category_id', $filters['category_id']);
            })
            ->when(isset($filters['is_active']), function ($q) use ($filters) {
                $q->where('is_active', $filters['is_active']);
            })
            ->paginate($filters['per_page'] ?? 15);
    }

    public function updateStock(int $productId, int $quantity): bool
    {
        $product = $this->find($productId);
        if (!$product) {
            return false;
        }

        return $product->update(['stock_quantity' => $quantity]);
    }

    public function updateVariantStock(int $variantId, int $quantity): bool
    {
        $variant = \App\Models\ProductVariant::find($variantId);
        if (!$variant) {
            return false;
        }

        return $variant->update(['stock_quantity' => $quantity]);
    }
}