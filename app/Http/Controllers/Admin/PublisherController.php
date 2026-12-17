<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PublisherController extends Controller
{
    /**
     * Menampilkan daftar penerbit.
     */
    public function index(Request $request)
    {
        $publishers = Publisher::latest()->get();
        $publishers = Publisher::orderBy('created_at', 'asc')->get();

        $publishers = Publisher::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_penerbit', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.publisher.index', compact('publishers'));
    }

    /**
     * Menyimpan penerbit baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:255|unique:publishers,nama_penerbit',
            'email' => 'required|email|max:255|unique:publishers,email',
            'telepon' => 'required|string|max:16',
            'alamat' => 'nullable|string',
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string' => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max' => 'Nama penerbit maksimal 255 karakter.',
            'nama_penerbit.unique' => 'Nama penerbit sudah terdaftar.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan penerbit lain.',
            'email.max' => 'Email maksimal 255 karakter.',

            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.string' => 'Nomor telepon harus berupa teks.',
            'telepon.max' => 'Nomor telepon maksimal 16 karakter.',

            'alamat.string' => 'Alamat harus berupa teks.',
        ]);
        Publisher::create($validated);

        return redirect()->route('admin.publisher.index')
            ->with('success', 'Penerbit berhasil ditambahkan.');

    }

    /**
     * Memperbarui data penerbit.
     */
    public function update(Request $request, $id)
    {
        $publisher = Publisher::findOrFail($id);

        $validated = $request->validate([
            'nama_penerbit' => [
                'required',
                'string',
                'max:255',
                Rule::unique('publishers', 'nama_penerbit')->ignore($id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('publishers', 'email')->ignore($id),
            ],
            'telepon' => 'required|string|max:16',
            'alamat' => 'nullable|string',
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string' => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max' => 'Nama penerbit maksimal 255 karakter.',
            'nama_penerbit.unique' => 'Nama penerbit sudah terdaftar.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan penerbit lain.',
            'email.max' => 'Email maksimal 255 karakter.',

            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.string' => 'Nomor telepon harus berupa teks.',
            'telepon.max' => 'Nomor telepon maksimal 16 karakter.',

            'alamat.string' => 'Alamat harus berupa teks.',
        ]);

        $publisher->update($validated);

        return redirect()->route('admin.publisher.index')
            ->with('success', 'Penerbit berhasil diperbarui.');
    }

    /**
     * Menghapus penerbit.
     */
    public function destroy(Request $request, $id)
    {
        $publisher = Publisher::withCount('books')->findOrFail($id);
        $mode = $request->input('mode');

        if ($publisher->books_count > 0 && $mode !== 'single') {
            return back()->with('delete_publisher', [
                'id' => $publisher->id,
                'judul' => $publisher->nama_publisher, // sesuaikan nama kolom di tabel publishers
                'message' => "Penerbit ini masih dipakai oleh {$publisher->books_count} buku. Data buku tidak akan dihapus, hanya relasi penerbitnya yang dilepas.",
            ]);
        }

        DB::transaction(function () use ($publisher) {
            // Jika kolom books.publisher_id nullable:
            $publisher->books()->update(['publisher_id' => null]);

            // Catatan: jika books.publisher_id NOT NULL dan tidak boleh null,
            // hapus dulu eksemplar + bukunya agar tidak kena FK constraint:
            // foreach ($publisher->books as $book) {
            //     $book->exemplars()->delete();
            //     $book->delete();
            // }

            $publisher->delete();
        });

        return redirect()
            ->route('admin.publisher.index')
            ->with('success', 'Penerbit berhasil dihapus. Data buku tetap aman.');
    }
}
