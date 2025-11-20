<?php

namespace App\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface extends RepositoryInterface
{
    public function search(string $query, array $filters = []): LengthAwarePaginator;

    public function getLowStockProducts(): array;

    public function getVendorProducts(int $vendorId, array $filters = []): LengthAwarePaginator;

    public function updateStock(int $productId, int $quantity): bool;

    public function updateVariantStock(int $variantId, int $quantity): bool;
}