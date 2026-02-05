<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login page (GET)
Route::get('/login', function () {
    // If already authenticated, redirect to appropriate frontend
    if (auth()->guard('api')->check()) {
        return redirect()->away(auth()->guard('api')->user()->getRedirectUrl());
    }
    return view('welcome');
})->name('login');

// Login form submission (POST) - THIS MUST BE HERE
Route::post('/login', [AuthController::class, 'loginWeb'])->name('login.post');

// Logout (GET/POST)
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logoutWeb'])->name('logout');

// Test cookie page
Route::get('/test-cookie', function () {
    return view('test-cookie');
})->name('test.cookie');
