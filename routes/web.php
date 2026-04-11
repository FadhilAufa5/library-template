<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserController;

// ── Halaman Utama ────────────────────────────────────
Route::get('/', function () {
    $books = \App\Models\Book::orderBy('judul')->get()->map(fn($b) => [
        'title' => $b->judul,
        'author' => $b->penulis,
        'genre' => $b->genre,
        'color' => $b->color,
        'image' => $b->image,
    ])->toArray();

    return view('welcome', compact('books'));
});

// ── Auth ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Dashboard (butuh login) ──────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/catalog', [BorrowingController::class, 'index'])->name('catalog');
    Route::post('/dashboard/borrow', [BorrowingController::class, 'store'])->name('borrow');
    Route::post('/dashboard/return/{borrowing}', [BorrowingController::class, 'return'])->name('return');
    Route::get('/dashboard/favorites', [FavoriteController::class, 'index'])->name('favorites');
    Route::post('/dashboard/favorites/{book}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/dashboard/books/{book}', [BookController::class, 'show'])->name('books.show');

    // ── Admin Area ─────────────────────────────
    Route::middleware([\App\Http\Middleware\IsAdmin::class])->group(function () {
        // Kelola Buku
        Route::get('/dashboard/books', [BookController::class, 'index'])->name('books.index');
        Route::post('/dashboard/books', [BookController::class, 'store'])->name('books.store');
        Route::put('/dashboard/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/dashboard/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

        // User Management
        Route::get('/dashboard/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/dashboard/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/dashboard/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/dashboard/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
