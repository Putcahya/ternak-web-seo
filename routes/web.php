<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Management
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile.edit');
    Route::patch('/profile', [DashboardController::class, 'profileUpdate'])->name('profile.update');
    Route::delete('/profile', [DashboardController::class, 'profileDestroy'])->name('profile.destroy');
    
    // Website Management
    Route::get('/websites', [DashboardController::class, 'websites'])->name('websites.index');
    
    // Article Management
    Route::get('/articles', [DashboardController::class, 'articles'])->name('articles.index');
    
    // AI Generation
    Route::get('/generate', [DashboardController::class, 'generate'])->name('generate.index');
    Route::post('/generate', [DashboardController::class, 'processGeneration'])->name('generate.process');
    
    // Settings
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings.index');
});
