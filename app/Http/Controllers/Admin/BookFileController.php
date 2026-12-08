<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Digitalfile;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookFileController extends Controller
{
    public function index()
    {
        $bookFiles = Digitalfile::with('book')->latest()->get();
        return view('admin.book-file.index', compact('bookFiles'));
    }

    public function create()
    {
        $books = Book::all();
        return view('admin.book-file.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id'   => 'required|exists:books,id',
            'file_type' => 'required|in:PDF,EPUB,MOBI,TXT',
            'file'      => 'required|file|mimes:pdf,epub,mobi,txt|max:51200',
        ]);

        $path = $request->file('file')->store('book-files', 'public');
        $size = $request->file('file')->getSize() / 1048576; // bytes → MB

        Digitalfile::create([
            'book_id'   => $request->book_id,
            'file_type' => $request->file_type,
            'file_size' => round($size, 2),
            'file_path' => $path,
        ]);

        return redirect()->route('admin.book-file.index')
            ->with('success', 'File buku berhasil ditambahkan.');
    }

    public function show($id)
    {
        $bookFile = Digitalfile::with('book')->findOrFail($id);
        return view('admin.book-file.show', compact('bookFile'));
    }

    public function edit($id)
    {
        $bookFile = Digitalfile::findOrFail($id);
        $books    = Book::all();
        return view('admin.book-file.edit', compact('bookFile', 'books'));
    }

    public function update(Request $request, $id)
    {
        $bookFile = Digitalfile::findOrFail($id);

        $request->validate([
            'book_id'   => 'required|exists:books,id',
            'file_type' => 'required|in:PDF,EPUB,MOBI,TXT',
            'file'      => 'nullable|file|mimes:pdf,epub,mobi,txt|max:51200',
        ]);

        $data = [
            'book_id'   => $request->book_id,
            'file_type' => $request->file_type,
        ];

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($bookFile->file_path) {
                Storage::disk('public')->delete($bookFile->file_path);
            }

            $path = $request->file('file')->store('book-files', 'public');
            $size = $request->file('file')->getSize() / 1048576;

            $data['file_path'] = $path;
            $data['file_size'] = round($size, 2);
        }

        $bookFile->update($data);

        return redirect()->route('admin.book-file.index')
            ->with('success', 'File buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bookFile = Digitalfile::findOrFail($id);

        // Hapus file fisik
        if ($bookFile->file_path) {
            Storage::disk('public')->delete($bookFile->file_path);
        }

        $bookFile->delete();

        return redirect()->route('admin.book-file.index')
            ->with('success', 'File buku berhasil dihapus.');
    }
}