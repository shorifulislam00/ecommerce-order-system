<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shipping_address' => 'required|string',
            'billing_address' => 'required|string',
            'notes' => 'sometimes|string',
            'tax_amount' => 'sometimes|numeric|min:0',
            'shipping_amount' => 'sometimes|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required_without:items.*.product_variant_id|exists:products,id',
            'items.*.product_variant_id' => 'required_without:items.*.product_id|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.product_id.required_without' => 'Either product_id or product_variant_id is required for each item.',
            'items.*.product_variant_id.required_without' => 'Either product_id or product_variant_id is required for each item.',
        ];
    }
}