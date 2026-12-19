<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

// Home: members go to the dashboard, visitors see the book catalog.
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('books.index');
})->name('home');

// ---------- Guests ----------
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// ---------- Any logged-in user ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/my-loans', [LoanController::class, 'mine'])->name('loans.mine');
    Route::post('/books/{book}/borrow', [LoanController::class, 'store'])->name('loans.store');
    Route::post('/loans/{loan}/return', [LoanController::class, 'giveBack'])->name('loans.return');
});

// ---------- Staff (librarian) and admin ----------
// NOTE: these must be declared BEFORE the public books routes,
// so that /books/create is not mistaken for /books/{book}.
Route::middleware(['auth', 'staff'])->group(function () {
    Route::resource('books', BookController::class)
        ->only(['create', 'store', 'edit', 'update']);

    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'edit', 'update']);

    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
});

// ---------- Admin only ----------
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

// ---------- Public catalog ----------
Route::resource('books', BookController::class)->only(['index', 'show']);
