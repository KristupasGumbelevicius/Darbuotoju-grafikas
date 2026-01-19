<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

use App\Http\Middleware\RequireRole;
use App\Http\Middleware\RequirePlanner;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => RequireRole::class,
            'planner' => RequirePlanner::class,
        ]);
    })
    ->create();
