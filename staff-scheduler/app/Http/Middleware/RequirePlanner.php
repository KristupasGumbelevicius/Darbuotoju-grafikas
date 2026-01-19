<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequirePlanner
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || !$user->canPlanSchedules()) {
            return response()->json(['error' => 'Forbidden'], 403);
        }
        return $next($request);
    }
}

