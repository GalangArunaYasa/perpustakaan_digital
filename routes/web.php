<?php

use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\Auth\LoginController;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $query = Book::with(['categories', 'publisher'])
        ->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->string('search');
            $q->where(function ($sub) use ($search) {
                $sub->where('judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('categories', fn ($c) => $c->where('nama_kategori', 'like', "%{$search}%"))
                    ->orWhereHas('publisher', fn ($p) => $p->where('nama_penerbit', 'like', "%{$search}%"));
            });
        })
        ->when($request->filled('category'), function ($q) use ($request) {
            $q->whereHas('categories', fn ($c) => $c->where('categories.id', $request->integer('category')));
        })
        ->when($request->filled('publisher'), function ($q) use ($request) {
            $q->where('publisher_id', $request->integer('publisher'));
        });

    return view('welcome', [
        'books' => $query->latest()->paginate(8)->withQueryString(),
        'categories' => Category::orderBy('nama_kategori')->get(),
        'publishers' => Publisher::orderBy('nama_penerbit')->get(),
        'totalBooks' => Book::count(),
        'availableBooks' => Book::where('stock_tersedia', '>', 0)->count(),
    ]);
})->name('home');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.process');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

// Rute Admin
Route::middleware(['auth', 'check.role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Category
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::put('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // Book
    Route::get('/book', [BookController::class, 'index'])->name('book.index');
    Route::get('/book/create', [BookController::class, 'create'])->name('book.create');
    Route::post('/book', [BookController::class, 'store'])->name('book.store');
    Route::put('/book/{id}', [BookController::class, 'update'])->name('book.update');
    Route::delete('/book/{id}', [BookController::class, 'destroy'])->name('book.destroy');

    // Publisher
    Route::get('/publisher', [PublisherController::class, 'index'])->name('publisher.index');
    Route::post('/publisher', [PublisherController::class, 'store'])->name('publisher.store');
    Route::put('/publisher/{id}', [PublisherController::class, 'update'])->name('publisher.update');
    Route::delete('/publisher/{id}', [PublisherController::class, 'destroy'])->name('publisher.destroy');

    // Author
    Route::get('/author', [AuthorController::class, 'index'])->name('author.index');
    Route::post('/author', [AuthorController::class, 'store'])->name('author.store');
    Route::put('/author/{id}', [AuthorController::class, 'update'])->name('author.update');
    Route::delete('/author/{id}', [AuthorController::class, 'destroy'])->name('author.destroy');
});

// Rute Petugas
Route::middleware(['auth', 'check.role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('petugas.dashboard');
        })->name('dashboard');
    });

// Rute Member
Route::middleware(['auth', 'check.role:member'])
    ->prefix('member')
    ->name('member.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('member.dashboard');
        })->name('dashboard');
    });
