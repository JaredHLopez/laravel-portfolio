<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Add this at the top of routes/web.php
Route::get('/debug-routes', function() {
    $routes = [
        'login' => route('login', [], false),
        'register' => route('register', [], false),
        'logout' => route('logout', [], false),
        'dashboard' => route('dashboard', [], false),
    ];
    dd($routes);
});

// Your homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// THIS MUST BE AT THE BOTTOM
require __DIR__.'/auth.php';
