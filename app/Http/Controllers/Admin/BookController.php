<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\ExemplarBook;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['categories', 'publisher'])
            ->latest()
            ->get();

        $categories = Category::orderBy('nama_kategori')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();

        return view('admin.book.index', compact('books', 'categories', 'publishers'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();

        return view('admin.book.create', compact('categories', 'publishers'));
    }

    public function show($id)
    {
        $book = Book::with(['categories', 'publisher'])->findOrFail($id);

        return view('admin.book.show', compact('book'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBook($request);
        $payload = $this->buildBookPayload($request, $validated);

        $book = Book::create($payload);
        $book->categories()->sync($request->input('kategori_id', []));

        return redirect()
            ->route('admin.book.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $book = Book::with('categories')->findOrFail($id);
        $categories = Category::orderBy('nama_kategori')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();

        return view('admin.book.edit', compact('book', 'categories', 'publishers'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $this->validateBook($request);
        $payload = $this->buildBookPayload($request, $validated, $book);

        $book->update($payload);
        $book->categories()->sync($request->input('kategori_id', []));

        return redirect()
            ->route('admin.book.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    private function validateBook(Request $request): array
    {
        $rules = [
            'judul_buku' => 'required|string|max:255',
            'publisher_id' => 'required|exists:publishers,id',
            'isbn' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'edisi' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:0',
            'bahasa' => 'nullable|string|max:50',
            'jumlah_halaman' => 'required|integer|min:1',
            'stock_tersedia' => 'nullable|integer|min:0',
            'total_stock' => 'nullable|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kategori_id' => 'nullable|array',
            'kategori_id.*' => 'exists:categories,id',
        ];

        $messages = [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute yang dipilih tidak ditemukan.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'array' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
        ];

        $attributes = [
            'judul_buku' => 'Judul buku',
            'publisher_id' => 'Penerbit',
            'isbn' => 'ISBN',
            'deskripsi' => 'Deskripsi',
            'edisi' => 'Edisi',
            'tahun_terbit' => 'Tahun terbit',
            'bahasa' => 'Bahasa',
            'jumlah_halaman' => 'Jumlah halaman',
            'stock_tersedia' => 'Stok tersedia',
            'total_stock' => 'Total stok',
            'cover' => 'Cover buku',
            'kategori_id' => 'Kategori',
            'kategori_id.*' => 'Kategori',
        ];

        return $request->validate($rules, $messages, $attributes);
    }

    private function buildBookPayload(Request $request, array $validated, ?Book $book = null): array
    {
        if ($request->hasFile('cover')) {
            if ($book) {
                $this->deleteCoverIfLocal($book->cover);
            }

            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $validated['judul'] = $validated['judul_buku'];
        $validated['bahasa'] = $validated['bahasa'] ?? 'Indonesia';

        unset($validated['judul_buku'], $validated['kategori_id']);

        return $validated;
    }

    private function deleteCoverIfLocal(?string $coverPath): void
    {
        if ($coverPath && ! filter_var($coverPath, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($coverPath);
        }
    }

    // fungsi hapus
    public function destroy(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $hasExemplars = ExemplarBook::withTrashed()
            ->where('book_id', $book->id)
            ->exists();

        $forceDelete = $request->boolean('force');

        // Jika memiliki eksemplar dan belum memilih hapus otomatis
        if ($hasExemplars && ! $forceDelete) {
            return back()->with(
                'confirm_delete',
                [
                    'id' => $book->id,
                    'judul' => $book->judul,
                    'message' => 'Buku ini masih memiliki data eksemplar. Kamu dapat menghapus eksemplar secara manual atau memilih hapus otomatis.',
                ]
            );
        }

        try {
            DB::transaction(function () use ($book, $hasExemplars) {

                if ($hasExemplars) {
                    ExemplarBook::withTrashed()
                        ->where('book_id', $book->id)
                        ->forceDelete();
                }

                $book->categories()->detach();

                $book->delete();
            });

            // Hapus cover setelah database berhasil diproses
            $this->deleteCoverIfLocal($book->cover);

            return redirect()
                ->route('admin.book.index')
                ->with('success', 'Buku berhasil dihapus.');

        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Buku gagal dihapus. Silakan periksa kembali data yang berkaitan.'
            );
        }
    }
}
