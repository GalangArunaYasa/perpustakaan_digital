<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    /**
     * Menampilkan daftar penulis.
     */
    public function index()
    {
        $authors = Author::withCount('books')->latest()->get();

        return view('admin.author.index', compact('authors'));
    }

    /**
     * Menyimpan penulis baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:authors,email',
        ], [
            'nama_penulis.required' => 'Nama penulis harus diisi.',
            'nama_penulis.string' => 'Nama penulis harus berupa teks.',
            'nama_penulis.max' => 'Nama penulis maksimal 255 karakter.',

            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah digunakan oleh penulis lain.',
        ]);

        Author::create($validated);

        return back()->with('success', 'Berhasil menambahkan penulis baru.');
    }

    /**
     * Memperbarui data penulis.
     */
    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);

        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('authors', 'email')->ignore($author->id),
            ],
        ], [
            'nama_penulis.required' => 'Nama penulis harus diisi.',
            'nama_penulis.string' => 'Nama penulis harus berupa teks.',
            'nama_penulis.max' => 'Nama penulis maksimal 255 karakter.',

            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah digunakan oleh penulis lain.',
        ]);

        $author->update($validated);

        return back()->with('success', 'Penulis berhasil diperbarui.');
    }

    /**
     * Menghapus data penulis.
     */
    public function destroy($id)
    {
        $author = Author::findOrFail($id);

        $author->delete();

        return back()->with('success', 'Penulis berhasil dihapus.');
    }
}