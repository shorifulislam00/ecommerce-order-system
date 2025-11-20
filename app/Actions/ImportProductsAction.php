<?php

namespace App\Actions;

use App\Services\ProductService;
use Illuminate\Http\UploadedFile;

class ImportProductsAction
{
    public function __construct(private ProductService $productService) {}

    public function execute(UploadedFile $file): array
    {
        return $this->productService->importProducts($file);
    }
}