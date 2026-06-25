<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Admin Protected Routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard - Main page
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile routes
    Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index'); // Added back
    Route::get('/profiles/create', [ProfileController::class, 'create'])->name('profiles.create');
    Route::post('/profiles', [ProfileController::class, 'store'])->name('profiles.store');
    Route::get('/profiles/{admin}', [ProfileController::class, 'show'])->name('profiles.show');
    Route::get('/profiles/{admin}/edit', [ProfileController::class, 'edit'])->name('profiles.edit');
    Route::put('/profiles/{admin}', [ProfileController::class, 'update'])->name('profiles.update');
    Route::delete('/profiles/{admin}', [ProfileController::class, 'destroy'])->name('profiles.destroy');
    Route::get('/profiles/{admin}/logs', [ProfileController::class, 'showLogs'])->name('profiles.logs');
});