<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->latest()->get();
        // jika memakai paginate: ->paginate(10) dan ganti $loop->iteration dengan $authors->firstItem() + $loop->index

        return view('admin.category.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('create', [
            'nama_kategori' => 'required|string|max:255|unique:categories,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi.',
            'nama_kategori.string' => 'Nama kategori harus berupa teks.',
            'nama_kategori.max' => 'Nama kategori tidak boleh lebih dari 255 karakter.',
            'nama_kategori.unique' => 'Nama Kategori Sudah digunakan',
        ]);

        Category::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        session()->flash('edit_id', $id); // penanda modal edit mana yang dibuka

        $request->validateWithBag('edit', [
            'nama_kategori' => 'required|string|max:255|unique:categories,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi.',
            'nama_kategori.string' => 'Nama kategori harus berupa teks.',
            'nama_kategori.max' => 'Nama kategori tidak boleh lebih dari 255 karakter.',
            'nama_kategori.unique' => 'Nama Kategori Sudah digunakan',
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $category = Category::withCount('books')->findOrFail($id);
        $mode = $request->input('mode');

        // Jika masih ada buku terkait dan belum ada pilihan mode dari modal
        if ($category->books_count > 0 && ! in_array($mode, ['single', 'all'], true)) {
            return back()->with('delete_kategori', [
                'id' => $category->id,
                'judul' => $category->nama_kategori,
                'message' => "Kategori ini masih dipakai oleh {$category->books_count} buku. Data buku tidak akan dihapus, hanya data kategorinya saja yang Di hapus.",
            ]);
        }
        // Hapus kategori terpilih saja & lepas relasi bukunya
        DB::transaction(function () use ($category) {
            $category->books()->detach();
            $category->delete();
        });

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori berhasil dihapus. Data buku tetap aman.');
    }
}
