<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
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

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        DB::transaction(function () use ($category) {
            // 1. Ambil ID buku yang terhubung ke kategori ini sebelum dilepas
            $affectedBookIds = $category->books()->pluck('books.id');

            // 2. Lepas relasi di tabel pivot saja
            $category->books()->detach();

            // 3. Hapus kategori (pakai forceDelete() jika model pakai SoftDeletes dan ingin hilang permanen)
            $category->delete();

            // 4. Hapus buku hanya jika sudah tidak punya kategori lagi
            if ($affectedBookIds->isNotEmpty()) {
                Book::whereIn('id', $affectedBookIds)
                    ->whereDoesntHave('categories')
                    ->delete();
            }
        });

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
