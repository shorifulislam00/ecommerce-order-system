<?php

namespace App\Events;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockAlertEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Product|ProductVariant $stockable
    ) {}
}