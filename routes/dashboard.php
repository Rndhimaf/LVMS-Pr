<?php

use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\DatabaseController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Grup untuk semua rute di dalam seksi Dashboard
Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {
    
    // URL: /dashboard/home
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // URL: /dashboard/database
    Route::get('/database', [DatabaseController::class, 'index'])->name('database');

    // Tambahkan rute dashboard lainnya di sini di masa depan
});