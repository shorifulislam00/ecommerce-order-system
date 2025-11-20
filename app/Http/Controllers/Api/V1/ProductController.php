<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::with(['category', 'vendor', 'variants'])
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('name', 'LIKE', "%{$request->search}%")
                      ->orWhere('description', 'LIKE', "%{$request->search}%")
                      ->orWhere('sku', 'LIKE', "%{$request->search}%");
            })
            ->when($request->has('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->has('in_stock'), function ($query) use ($request) {
                if ($request->in_stock) {
                    $query->where('stock_quantity', '>', 0);
                }
            })
            ->paginate($request->per_page ?? 15);

        return $this->success($products);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'sometimes|string',
            'sku' => 'required|string|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'vendor_id' => 'sometimes|exists:users,id',
            'is_active' => 'sometimes|boolean',
            'attributes' => 'sometimes|array',
        ]);

        // Ensure vendor_id is set
        if (!isset($validated['vendor_id'])) {
            if (auth()->user()->isVendor()) {
                $validated['vendor_id'] = auth()->id();
            } else {
                $validated['vendor_id'] = $request->vendor_id ?? 1;
            }
        }

        // Handle attributes
        if (isset($validated['attributes']) && is_array($validated['attributes'])) {
            $validated['attributes'] = json_encode($validated['attributes']);
        }

        $product = Product::create($validated);

        return $this->created($product, 'Product created successfully');
    }

    public function show(Product $product): JsonResponse
    {
        return $this->success($product->load(['category', 'vendor', 'variants']));
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        // Authorization check - vendors can only update their own products
        if (auth()->user()->isVendor() && $product->vendor_id !== auth()->id()) {
            return $this->error('Unauthorized', 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|nullable',
            'sku' => 'sometimes|string|unique:products,sku,' . $product->id,
            'price' => 'sometimes|numeric|min:0',
            'stock_quantity' => 'sometimes|integer|min:0',
            'low_stock_threshold' => 'sometimes|integer|min:0',
            'category_id' => 'sometimes|exists:categories,id',
            'is_active' => 'sometimes|boolean',
            'attributes' => 'sometimes|array',
        ]);

        // Handle attributes
        if (isset($validated['attributes']) && is_array($validated['attributes'])) {
            $validated['attributes'] = json_encode($validated['attributes']);
        }

        $product->update($validated);

        return $this->success($product, 'Product updated successfully');
    }

    public function destroy(Product $product): JsonResponse
    {
        // Authorization check
        if (auth()->user()->isVendor() && $product->vendor_id !== auth()->id()) {
            return $this->error('Unauthorized', 403);
        }

        $product->delete();
        return $this->noContent();
    }

    public function import(Request $request): JsonResponse
    {
        return $this->success([
            'imported' => 0,
            'errors' => ['CSV import not implemented yet']
        ], 'Import endpoint reached');
    }

    public function updateStock(Request $request, Product $product): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'reason' => 'required|string|max:255'
        ]);

        $product->update(['stock_quantity' => $request->quantity]);

        return $this->success($product, 'Stock updated successfully');
    }
}