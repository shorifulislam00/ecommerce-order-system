<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'E-Commerce Order Management System API',
        'version' => '1.0',
        'status' => 'running'
    ]);
});

// If you want a simple login page for web (optional)
Route::get('/login', function () {
    return response()->json([
        'message' => 'Please use the API endpoints for authentication',
        'endpoints' => [
            'POST /api/v1/login' => 'User login',
            'POST /api/v1/register' => 'User registration'
        ]
    ]);
})->name('login');