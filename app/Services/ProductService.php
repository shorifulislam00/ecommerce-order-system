<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            // Handle attributes
            if (isset($data['attributes']) && is_array($data['attributes'])) {
                $data['attributes'] = json_encode($data['attributes']);
            }

            // Set vendor_id if user is vendor
            if (auth()->check() && auth()->user()->isVendor()) {
                $data['vendor_id'] = auth()->id();
            }

            $product = Product::create($data);

            // Create variants if provided
            if (isset($data['variants']) && is_array($data['variants'])) {
                foreach ($data['variants'] as $variantData) {
                    if (isset($variantData['attributes']) && is_array($variantData['attributes'])) {
                        $variantData['attributes'] = json_encode($variantData['attributes']);
                    }
                    $product->variants()->create($variantData);
                }
            }

            return $product->load('variants');
        });
    }

    public function updateProduct(int $productId, array $data): Product
    {
        return DB::transaction(function () use ($productId, $data) {
            $product = Product::findOrFail($productId);

            // Handle attributes
            if (isset($data['attributes']) && is_array($data['attributes'])) {
                $data['attributes'] = json_encode($data['attributes']);
            }

            $product->update($data);

            // Update variants if provided
            if (isset($data['variants']) && is_array($data['variants'])) {
                $product->variants()->delete();
                foreach ($data['variants'] as $variantData) {
                    if (isset($variantData['attributes']) && is_array($variantData['attributes'])) {
                        $variantData['attributes'] = json_encode($variantData['attributes']);
                    }
                    $product->variants()->create($variantData);
                }
            }

            return $product->load('variants');
        });
    }

    public function updateStock(int $productId, int $quantity, string $reason = 'manual_adjustment'): bool
    {
        $product = Product::find($productId);
        
        if (!$product) {
            return false;
        }

        return $product->update(['stock_quantity' => $quantity]);
    }
}