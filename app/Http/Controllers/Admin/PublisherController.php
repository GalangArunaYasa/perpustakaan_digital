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
    public function index()
    {
        $publishers = Publisher::latest()->get();
        $publishers = Publisher::orderBy('created_at', 'asc')->get();

        return view('admin.publisher.index', compact('publishers'));
    }

    /**
     * Menyimpan penerbit baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'alamat' => 'nullable|string',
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
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'alamat' => 'nullable|string',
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