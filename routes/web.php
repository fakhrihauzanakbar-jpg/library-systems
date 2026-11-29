<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Halaman utama diarahkan ke daftar buku
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Data buku
    Route::resource('books', BookController::class);

    // Data kategori
    Route::get('/categories', [CategoryController::class, 'index']);

    // Data anggota
    Route::get('/members', [MemberController::class, 'index']);

    // Pengelolaan pengguna khusus Admin
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('can:manage-users')
        ->name('users.index');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});
