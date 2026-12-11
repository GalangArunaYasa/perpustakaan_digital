<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Digitalfile;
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
            'book_id' => 'required|exists:books,id',
            'file_type' => 'required|in:PDF,EPUB,MOBI,TXT',
            'file' => 'required|file|mimes:pdf,epub,mobi,txt|max:51200',
        ]);

        $path = $request->file('file')->store('book-files', 'public');
        $size = $request->file('file')->getSize() / 1048576; // bytes → MB

        Digitalfile::create([
            'book_id' => $request->book_id,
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
        $books = Book::all();

        return view('admin.book-file.edit', compact('bookFile', 'books'));
    }

    public function update(Request $request, $id)
    {
        $bookFile = Digitalfile::findOrFail($id);

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'file' => 'nullable|file|mimes:pdf,epub,mobi,txt|max:51200',
        ]);

        $data = [
            'book_id' => $request->book_id,
        ];

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($bookFile->file_path) {
                Storage::disk('public')->delete($bookFile->file_path);
            }

            $uploadedFile = $request->file('file');
            $path = $uploadedFile->store('book-files', 'public');
            $size = $uploadedFile->getSize() / 1048576; // bytes -> MB
            $extension = strtoupper($uploadedFile->getClientOriginalExtension() ?: $uploadedFile->extension());

            $data['file_path'] = $path;
            $data['file_size'] = round($size, 2);

            if (in_array($extension, ['PDF', 'EPUB', 'MOBI', 'TXT'])) {
                $data['file_type'] = $extension;
            }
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

    public function viewFile($id)
    {
        $bookFile = Digitalfile::findOrFail($id);

        if (! $bookFile->file_path || ! Storage::disk('public')->exists($bookFile->file_path)) {
            return redirect()->route('admin.book-file.show', $bookFile->id)
                ->with('error', 'Berkas fisik tidak ditemukan di penyimpanan.');
        }

        $fullPath = Storage::disk('public')->path($bookFile->file_path);
        $fileName = basename($bookFile->file_path);
        $format = strtoupper((string) $bookFile->file_type);

        if ($format === 'PDF') {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            ]);
        }

        if ($format === 'TXT') {
            return response()->file($fullPath, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            ]);
        }

        // EPUB dan MOBI umumnya tidak dirender native oleh browser standar;
        // kirim file dengan header sesuai format agar dapat dibuka reader/diunduh.
        $mimeMap = [
            'EPUB' => 'application/epub+zip',
            'MOBI' => 'application/x-mobipocket-ebook',
        ];

        return response()->download($fullPath, $fileName, [
            'Content-Type' => $mimeMap[$format] ?? 'application/octet-stream',
        ]);
    }
}
