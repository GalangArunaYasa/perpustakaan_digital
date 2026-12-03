<?php

use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/register', function () {
    return view('auth.register');
});

// menampilkan halaman login
Route::get('/login', function () {
    return view('auth.login');
})->name('login'); // Memproses login
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

// Rute kelola category
Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
Route::put('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

// Rute kelola buku
Route::get('/book', [BookController::class, 'index'])->name('book.index');
Route::post('/book', [BookController::class, 'store'])->name('book.store');
Route::put('/book/{id}', [BookController::class, 'update'])->name('book.update');
Route::delete('/book/{id}', [BookController::class, 'destroy'])->name('book.destroy');

// Rute kelola publisher
Route::get('/publisher', [PublisherController::class, 'index'])->name('publisher.index');
Route::post('/publisher', [PublisherController::class, 'store'])->name('publisher.store');
Route::put('/publisher/{id}', [PublisherController::class, 'update'])->name('publisher.update');
Route::delete('/publisher/{id}', [PublisherController::class, 'destroy'])->name('publisher.destroy');

Route::get('/author', [AuthorController::class, 'index'])->name('author.index');
Route::post('/author', [AuthorController::class, 'store'])->name('author.store');
Route::put('/author/{id}', [AuthorController::class, 'update'])->name('author.update');
Route::delete('/author/{id}', [AuthorController::class, 'destroy'])->name('author.destroy');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/petugas/dashboard', function () {
    return view('petugas.dashboard');
})->name('petugas.dashboard');

Route::get('/member/dashboard', function () {
    return view('member.dashboard');
})->name('member.dashboard');
