<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/user/{id}', [App\Http\Controllers\UserController::class,
 'show'])->name('user.show');

Route::resource('products', app\Http\Controllers\ProductController::class);

// routes/web.php
Route::get('/test-redis-session', function () {
    // Store in session
    session(['test_key' => 'Redis is working!']);
    
    // Retrieve from session
    $value = session('test_key');
    
    return "Session value: " . $value;
});