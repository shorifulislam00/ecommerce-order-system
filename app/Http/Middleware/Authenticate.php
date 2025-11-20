<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // For API requests, return null (no redirect) and let the handler return JSON response
        if ($request->expectsJson()) {
            return null;
        }

        // For web requests, you can redirect to a login page if you have one
        // But for API-only application, we'll return null
        return null;
    }
}