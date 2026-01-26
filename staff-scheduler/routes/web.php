<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;


Route::get('/', function () {
    return response()->file(public_path('app.html'));
});


Route::get('/login', function () {
    return response()->file(public_path('app.html'));
})->name('login');

Route::get('/register', function () {
    return response()->file(public_path('app.html'));
})->name('register');


Route::get('/dashboard', function () {
    return response()->file(public_path('app.html'));
})->name('dashboard');


Route::get('/{any}', function () {
    return response()->file(public_path('app.html'));
})->where('any', '^(?!api).*$');
