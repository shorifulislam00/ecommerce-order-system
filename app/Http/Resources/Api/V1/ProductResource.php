<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'sku' => $this->sku,
            'price' => $this->price,
            'stock_quantity' => $this->stock_quantity,
            'low_stock_threshold' => $this->low_stock_threshold,
            'is_active' => $this->is_active,
            'is_low_stock' => $this->stock_quantity <= $this->low_stock_threshold,
            'category_id' => $this->category_id,
            'vendor_id' => $this->vendor_id,
            'category' => $this->whenLoaded('category'),
            'vendor' => $this->whenLoaded('vendor'),
            'variants' => $this->whenLoaded('variants'),
            'attributes' => $this->attributes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}