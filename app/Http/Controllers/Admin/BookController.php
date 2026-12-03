<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
public function index()
{
    $books = Book::with(['categories', 'publisher'])->latest()->get();
    $categories = Category::all();
    $publishers = Publisher::all();

    return view('admin.book.index', compact('books', 'categories', 'publishers'));
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'publisher_id' => 'required|exists:publishers,id',
            'isbn' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'edisi' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:0',
            'bahasa' => 'nullable|string|max:50',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jumlah_halaman' => 'nullable|integer|min:1',
            'stock_tersedia' => 'nullable|integer|min:0',
            'total_stock' => 'nullable|integer|min:0',
            'kategori_id' => 'nullable|array',
            'kategori_id.*' => 'exists:categories,id',
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $data['judul'] = $data['judul_buku'];
        unset($data['judul_buku'], $data['kategori_id']);

        $book = Book::create($data);
        $book->categories()->sync($request->input('kategori_id', []));

        return redirect()->route('book.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function update(Request $request, Book $book,$id)
    {
        $book = Book::findOrFail($id);
        $data = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'edisi' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:0',
            'bahasa' => 'nullable|string|max:50',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jumlah_halaman' => 'nullable|integer|min:1',
            'stock_tersedia' => 'nullable|integer|min:0',
            'total_stock' => 'nullable|integer|min:0',
            'kategori_id' => 'nullable|array',
            'kategori_id.*' => 'exists:categories,id',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover && !filter_var($book->cover, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($book->cover);
            }

            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $data['judul'] = $data['judul_buku'];
        unset($data['judul_buku'], $data['kategori_id']);

        $book->update($data);
        $book->categories()->sync($request->input('kategori_id', []));

        return redirect()->route('book.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book,$id)
    {
        $book = Book::findOrFail($id);
        if ($book->cover && !filter_var($book->cover, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->categories()->detach();
        $book->delete();

        return redirect()->route('book.index')->with('success', 'Buku berhasil dihapus.');
    }
}
