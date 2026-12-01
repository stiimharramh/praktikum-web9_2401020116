<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('buku.index');
    }

    return redirect()->route('login');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin dan pembaca boleh melihat daftar buku
    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');

    // Hanya admin yang boleh melakukan CRUD buku
    Route::middleware('can:kelola-buku')->group(function () {
        Route::resource('buku', BukuController::class)
            ->except(['index', 'show']);
    });
});
