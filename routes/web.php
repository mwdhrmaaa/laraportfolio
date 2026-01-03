<?php

use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

// PUBLIC SCOPE
Route::get('/', [HomeController::class, 'index'])->name('home');
