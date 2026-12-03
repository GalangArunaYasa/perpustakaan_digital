<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Menampilkan daftar penulis.
     */
    public function index()
    {
        $authors = Author::latest()->get();

        return view('admin.author.index', compact('authors'));
    }

    /**
     * Menyimpan penulis baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:255',
        ], [
            'nama_penulis.required' => 'Nama penulis harus diisi.',
            'nama_penulis.string' => 'Nama penulis harus berupa teks.',
            'nama_penulis.max' => 'Nama penulis maksimal 255 karakter.',
        ]);

        Author::create($validated);

        return redirect()
            ->route('author.index')
            ->with('success', 'Berhasil menambahkan penulis baru.');
    }

    /**
     * Memperbarui data penulis.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:255',
        ], [
            'nama_penulis.required' => 'Nama penulis harus diisi.',
            'nama_penulis.string' => 'Nama penulis harus berupa teks.',
            'nama_penulis.max' => 'Nama penulis maksimal 255 karakter.',
        ]);

        $author = Author::findOrFail($id);

        $author->update($validated);

        return redirect()
            ->route('author.index')
            ->with('success', 'Penulis berhasil diperbarui.');
    }

    /**
     * Menghapus data penulis.
     */
    public function destroy($id)
    {
        $author = Author::findOrFail($id);

        $author->delete();

        return redirect()
            ->route('author.index')
            ->with('success', 'Penulis berhasil dihapus.');
    }
}