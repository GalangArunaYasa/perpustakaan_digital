<?php

use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BookFileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\ExemplarController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\MemberAdminController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\Admin\RakController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Petugas\DashboardController;
use App\Http\Controllers\Petugas\DataBookController;
use App\Http\Controllers\Petugas\LayananController;
use App\Http\Controllers\Petugas\MemberController;
use App\Http\Controllers\ProfileController;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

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

// login register
Route::middleware('guest.stay')->group(function () {
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.process');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

// Rute Admin
Route::middleware(['auth', 'check.role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');

    // kelola Member
    Route::get('/member', [MemberAdminController::class, 'index'])->name('member.index');
    Route::get('/member/create', [MemberAdminController::class, 'create'])->name('member.create');
    Route::post('/member', [MemberAdminController::class, 'store'])->name('member.store');
    Route::get('/member/{id}/edit', [MemberAdminController::class, 'edit'])->name('member.edit');
    Route::put('/member/{id}', [MemberAdminController::class, 'update'])->name('member.update');
    Route::delete('/member/{id}', [MemberAdminController::class, 'destroy'])->name('member.destroy');

    // kelola petugas
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::get('/petugas/create', [PetugasController::class, 'create'])->name('petugas.create');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::get('/petugas/{id}/edit', [PetugasController::class, 'edit'])->name('petugas.edit');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

    // Rak Buku
    Route::get('/rak', [RakController::class, 'index'])->name('rak.index');
    Route::post('/rak', [RakController::class, 'store'])->name('rak.store');
    Route::put('/rak/{id}', [RakController::class, 'update'])->name('rak.update');
    Route::delete('/rak/{id}', [RakController::class, 'destroy'])->name('rak.destroy');

    // Category
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::put('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // Book
    Route::get('/book', [BookController::class, 'index'])->name('book.index');
    Route::get('/book/create', [BookController::class, 'create'])->name('book.create');
    Route::post('/book', [BookController::class, 'store'])->name('book.store');
    Route::get('/book/{id}/show', [BookController::class, 'show'])->name('book.show');
    Route::get('/book/{id}/edit', [BookController::class, 'edit'])->name('book.edit');
    Route::put('/book/{id}', [BookController::class, 'update'])->name('book.update');
    Route::delete('/book/{id}', [BookController::class, 'destroy'])->name('book.destroy');

    // Digital file
    Route::get('/book-file', [BookFileController::class, 'index'])->name('book-file.index');
    Route::get('/book-file/create', [BookFileController::class, 'create'])->name('book-file.create');
    Route::post('/book-file', [BookFileController::class, 'store'])->name('book-file.store');
    Route::get('/book-file/{id}', [BookFileController::class, 'show'])->name('book-file.show');
    Route::get('book-file/{id}/view', [BookFileController::class, 'viewFile'])->name('book-file.view');
    Route::get('/book-file/{id}/edit', [BookFileController::class, 'edit'])->name('book-file.edit');
    Route::put('/book-file/{id}', [BookFileController::class, 'update'])->name('book-file.update');
    Route::delete('/book-file/{id}', [BookFileController::class, 'destroy'])->name('book-file.destroy');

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

    // Eksemplar
    Route::get('/exemplar/next-kode', [ExemplarController::class, 'nextKode'])->name('exemplar.next-kode');
    Route::get('/exemplar/create', [ExemplarController::class, 'create'])->name('exemplar.create');
    Route::get('/exemplar/{id}/edit', [ExemplarController::class, 'edit'])->name('exemplar.edit');
    Route::get('/exemplar', [ExemplarController::class, 'index'])->name('exemplar.index');
    Route::post('/exemplar', [ExemplarController::class, 'store'])->name('exemplar.store');
    Route::put('/exemplar/{id}', [ExemplarController::class, 'update'])->name('exemplar.update');
    Route::delete('/exemplar/{id}', [ExemplarController::class, 'destroy'])->name('exemplar.destroy');

    // Rute Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

Route::middleware(['auth', 'check.role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    // Rute Petugas
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');

    // Rute Anggota/member
    Route::get('/anggota', [MemberController::class, 'index'])->name('member.index');
    Route::get('/anggota/denda', [MemberController::class, 'denda'])->name('denda.index');
    Route::post('/anggota', [MemberController::class, 'store'])->name('member.store');
    Route::get('/anggota/create', [MemberController::class, 'create'])->name('member.create');
    Route::get('/anggota/{id}/koreksi', [MemberController::class, 'edit'])->name('member.edit');
    Route::put('/anggota/{id}', [MemberController::class, 'update'])->name('member.update');
    Route::put('/anggota/{id}', [MemberController::class, 'destroy'])->name('member.destroy');
    
    Route::get('/book', [DataBookController::class, 'index'])->name('book.index');
    Route::get('/history', [MemberController::class, 'history'])->name('history.index');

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

Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
});
