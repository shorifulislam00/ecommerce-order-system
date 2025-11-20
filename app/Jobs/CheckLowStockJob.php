<?php

namespace App\Jobs;

use App\Contracts\ProductRepositoryInterface;
use App\Events\LowStockAlertEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckLowStockJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private ProductRepositoryInterface $productRepository) {}

    public function handle(): void
    {
        $lowStockProducts = $this->productRepository->getLowStockProducts();

        foreach ($lowStockProducts as $productData) {
            $product = \App\Models\Product::find($productData['id']);
            if ($product && $product->isLowStock()) {
                event(new LowStockAlertEvent($product));
            }
        }

        // Check variants
        $lowStockVariants = \App\Models\ProductVariant::where('stock_quantity', '<=', \DB::raw('low_stock_threshold'))->get();
        
        foreach ($lowStockVariants as $variant) {
            if ($variant->isLowStock()) {
                event(new LowStockAlertEvent($variant));
            }
        }
    }
}