<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

// Serve the static public/app.html as the main UI
Route::get('/', function () {
    return response()->file(public_path('app.html'));
});

// Authentication views
// Optional: route /login to the same SPA (app.html) which handles login itself
Route::get('/login', function () {
    return response()->file(public_path('app.html'));
})->name('login');

Route::get('/register', function () {
    return response()->file(public_path('app.html'));
})->name('register');

// Dashboard should also serve the SPA so redirects land on app.html
Route::get('/dashboard', function () {
    return response()->file(public_path('app.html'));
})->name('dashboard');

// Catch-all for SPA routes (exclude /api/* which are defined in routes/api.php)
Route::get('/{any}', function () {
    return response()->file(public_path('app.html'));
})->where('any', '^(?!api).*$');
