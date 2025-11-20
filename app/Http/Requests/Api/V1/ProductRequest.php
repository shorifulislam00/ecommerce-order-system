<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product') ? $this->route('product')->id : null;

        return [
            'name' => 'required|string|max:255',
            'description' => 'sometimes|string|nullable',
            'sku' => 'required|string|unique:products,sku,' . $productId,
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'vendor_id' => 'sometimes|exists:users,id',
            'is_active' => 'sometimes|boolean',
            'attributes' => 'sometimes|array',
            'variants' => 'sometimes|array',
            'variants.*.sku' => 'required|string|unique:product_variants,sku',
            'variants.*.size' => 'sometimes|string|max:50|nullable',
            'variants.*.color' => 'sometimes|string|max:50|nullable',
            'variants.*.material' => 'sometimes|string|max:100|nullable',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock_quantity' => 'required|integer|min:0',
            'variants.*.low_stock_threshold' => 'required|integer|min:0',
            'variants.*.attributes' => 'sometimes|array',
        ];
    }
}