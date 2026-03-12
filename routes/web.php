<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\YayasanController;
use App\Http\Controllers\SekolahController;

Route::get('/', function () {
    return view('welcome');
});

// Route autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang memerlukan autentikasi
Route::middleware(['auth.custom'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Route resource untuk yayasan
    Route::resource('yayasan', YayasanController::class);
    
    // Route resource untuk sekolah
    Route::resource('sekolah', SekolahController::class);
});