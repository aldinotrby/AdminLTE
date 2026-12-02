<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard (akan diarahkan ke login jika belum auth)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route login (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.post');
});

// Route yang butuh autentikasi
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/page1', [AdminController::class, 'page1'])->name('page1');
    Route::get('/page2', [AdminController::class, 'page2'])->name('page2');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});
