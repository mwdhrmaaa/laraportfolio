<?php

use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

// PUBLIC SCOPE
Route::get('/', [HomeController::class, 'index'])->name('home');

// ADMIN SCOPE
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;

Route::prefix('admin')->name('admin.')->group(function () {
    
    // Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->name('login.store');
    });

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Protected Routes
    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::resource('projects', \App\Http\Controllers\Admin\Portfolio\ProjectController::class);
    });
});
