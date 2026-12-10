<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;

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
            'nama_penerbit' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:publishers,email',
            'telepon' => 'required|string|max:16',
            'alamat' => 'nullable|string',
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string' => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max' => 'Nama penerbit maksimal 255 karakter.',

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
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:publishers,email',
            'telepon' => 'required|integer|max:16',
            'alamat' => 'nullable|string',
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string' => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max' => 'Nama penerbit maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan penerbit lain.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',

            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.integer' => 'Nomor telepon harus berupa angka.',
            'telepon.max' => 'Nomor telepon maksimal 16 digit.',

            'alamat.string' => 'Alamat harus berupa teks.',
        ]);
        $publisher = Publisher::findOrFail($id);

        $publisher->update($validated);

        return redirect()->route('admin.publisher.index')
            ->with('success', 'Penerbit berhasil diperbarui.');
    }

    /**
     * Menghapus penerbit.
     */
    public function destroy($id)
    {
        $publisher = Publisher::findOrFail($id);

        $publisher->delete();

        return redirect()->route('admin.publisher.index')
            ->with('success', 'Penerbit berhasil dihapus.');
    }
}
