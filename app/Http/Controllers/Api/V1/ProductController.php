<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\ImportProductsAction;
use App\Http\Requests\Api\V1\ImportProductsRequest;
use App\Http\Requests\Api\V1\ProductRequest;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    public function __construct(
        private ProductService $productService
    ) {}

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
            ->when($request->has('vendor_id'), function ($query) use ($request) {
                $query->where('vendor_id', $request->vendor_id);
            })
            ->when($request->has('min_price'), function ($query) use ($request) {
                $query->where('price', '>=', $request->min_price);
            })
            ->when($request->has('max_price'), function ($query) use ($request) {
                $query->where('price', '<=', $request->max_price);
            })
            ->when($request->has('in_stock'), function ($query) use ($request) {
                if ($request->in_stock) {
                    $query->where('stock_quantity', '>', 0);
                }
            })
            ->paginate($request->per_page ?? 15);

        return $this->paginated(ProductResource::collection($products));
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $product = $this->productService->createProduct($request->validated());
        return $this->created(new ProductResource($product));
    }

    public function show(Product $product): JsonResponse
    {
        return $this->success(new ProductResource($product->load(['category', 'vendor', 'variants'])));
    }

    public function update(ProductRequest $request, Product $product): JsonResponse
    {
        // Authorization check - vendors can only update their own products
        if (auth()->user()->isVendor() && $product->vendor_id !== auth()->id()) {
            return $this->error('Unauthorized', 403);
        }

        $product = $this->productService->updateProduct($product->id, $request->validated());
        return $this->success(new ProductResource($product));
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

    public function import(ImportProductsRequest $request, ImportProductsAction $action): JsonResponse
    {
        $results = $action->execute($request->file('file'));
        
        return $this->success([
            'imported' => $results['success'],
            'errors' => $results['errors']
        ], 'Products import completed');
    }

    public function updateStock(Request $request, Product $product): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'reason' => 'required|string|max:255'
        ]);

        $updated = $this->productService->updateStock(
            $product->id, 
            $request->quantity, 
            $request->reason
        );

        if (!$updated) {
            return $this->error('Failed to update stock');
        }

        return $this->success(new ProductResource($product->fresh()));
    }
}