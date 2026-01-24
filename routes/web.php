<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Login page (GET)
Route::get('/', function () {
    // If already authenticated, redirect to appropriate frontend
    if (auth()->guard('api')->check()) {
        return redirect()->away(auth()->guard('api')->user()->getRedirectUrl());
    }
    return view('welcome');
})->name('login');

// Login form submission (POST) - THIS MUST BE HERE
Route::post('/login', [AuthController::class, 'loginWeb'])->name('login.post');

// Logout (POST)
Route::post('/logout', [AuthController::class, 'logoutWeb'])->name('logout');

// Test cookie page
Route::get('/test-cookie', function () {
    return view('test-cookie');
})->name('test.cookie');
