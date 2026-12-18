<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/page1', [AdminController::class, 'page1'])->name('page1');
    Route::get('/page2', [AdminController::class, 'page2'])->name('page2');
    Route::get('/menunav', [AdminController::class, 'menunav']);
    Route::get('/menunav/tambah', [AdminController::class, 'menunav_tambah']);
    Route::post('/menunav/tambah_simpan', [AdminController::class, 'menunav_tambah_simpan']);
    Route::get('/menunav/edit', [AdminController::class, 'menunav_edit']);
    Route::post('/menunav/edit_simpan', [AdminController::class, 'menunav_edit_simpan']);
    Route::get('/menunav/hapus', [AdminController::class, 'menunav_hapus']);
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/laporan', [CobaController::class,'laporan']);
});
