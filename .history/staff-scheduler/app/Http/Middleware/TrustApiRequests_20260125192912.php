<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TrustApiRequests
{
    public function handle(Request $request, Closure $next)
    {
        // Skip CSRF verification for API routes
        if ($request->is('api/*')) {
            return $next($request);
        }
        
        return $next($request);
    }
}
