<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoanController;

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
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data buku
    Route::resource('books', BookController::class);

    // Data kategori
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    // Data anggota
    Route::resource('members', MemberController::class)
        ->only(['index', 'create', 'store']);

    // Transaksi peminjaman
    Route::resource('loans', LoanController::class)
        ->only(['index', 'create', 'store']);

    // Transaksi pengembalian
    Route::post('/loans/{loan}/return', [LoanController::class, 'returnBook'])
        ->name('loans.return');

    // Pengelolaan pengguna khusus Admin
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('can:manage-users')
        ->name('users.index');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
