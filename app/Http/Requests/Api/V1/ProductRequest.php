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
        return [
            'name' => 'required|string|max:255',
            'description' => 'sometimes|string',
            'sku' => 'required|string|unique:products,sku,' . $this->route('product'),
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'sometimes|boolean',
            'attributes' => 'sometimes|array',
            'variants' => 'sometimes|array',
            'variants.*.sku' => 'required|string|unique:product_variants,sku',
            'variants.*.size' => 'sometimes|string|max:50',
            'variants.*.color' => 'sometimes|string|max:50',
            'variants.*.material' => 'sometimes|string|max:100',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock_quantity' => 'required|integer|min:0',
            'variants.*.low_stock_threshold' => 'required|integer|min:0',
            'variants.*.attributes' => 'sometimes|array',
        ];
    }

    public function messages(): array
    {
        return [
            'variants.*.sku.unique' => 'The variant SKU must be unique.',
            'variants.*.price.required' => 'Each variant must have a price.',
        ];
    }
}