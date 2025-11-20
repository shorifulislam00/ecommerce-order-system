<?php

namespace App\Listeners;

use App\Events\LowStockAlertEvent;
use App\Models\LowStockAlert;

class CreateLowStockAlertListener
{
    public function handle(LowStockAlertEvent $event): void
    {
        $stockable = $event->stockable;

        // Check if alert already exists and is not resolved
        $existingAlert = LowStockAlert::where('product_id', $stockable->product_id)
            ->when($stockable instanceof \App\Models\ProductVariant, function ($q) use ($stockable) {
                $q->where('product_variant_id', $stockable->id);
            })
            ->where('is_resolved', false)
            ->first();

        if (!$existingAlert) {
            LowStockAlert::create([
                'product_id' => $stockable->product_id,
                'product_variant_id' => $stockable instanceof \App\Models\ProductVariant ? $stockable->id : null,
                'current_stock' => $stockable->stock_quantity,
                'threshold' => $stockable->low_stock_threshold,
            ]);
        }
    }
}