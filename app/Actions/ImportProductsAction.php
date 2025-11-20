<?php

namespace App\Actions;

use Illuminate\Http\UploadedFile;

class ImportProductsAction
{
    public function execute(UploadedFile $file): array
    {
        // Simple implementation for now
        return [
            'success' => 0,
            'errors' => ['CSV import feature not implemented yet']
        ];
    }
}