<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RakBook;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function index()
    {
        $raks = RakBook::latest()->get();

        return view('admin.rak.index', compact('raks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rak'   => 'required|string|max:255|unique:rak_books,nama_rak',
            'lokasi_rak' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.unique'   => 'Nama rak sudah ada.',
        ]);

        // Kode dibuat otomatis. Jika dua request bersamaan menghasilkan kode yang sama,
        // constraint unique di database menolak salah satunya, lalu kita coba ulang.
        $maxAttempts = 5;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $validated['kode_rak'] = $this->generateKode();
                RakBook::create($validated);
                break;
            } catch (UniqueConstraintViolationException $e) {
                if ($attempt === $maxAttempts) {
                    throw $e;
                }
            }
        }

        return redirect()->route('admin.rak.index')
            ->with('success', 'Rak berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $rak = RakBook::findOrFail($id);

        $validated = $request->validate([
            'nama_rak'   => 'required|string|max:255|unique:rak_books,nama_rak,' . $rak->id,
            'lokasi_rak' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.unique'   => 'Nama rak sudah ada.',
        ]);

        $rak->update($validated);

        return redirect()->route('admin.rak.index')
            ->with('success', 'Rak berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $rak = RakBook::findOrFail($id);
        $rak->delete();

        return redirect()->route('admin.rak.index')
            ->with('success', 'Rak berhasil dihapus.');
    }

    /**
     * Buat kode berikutnya dari kode_rak terbesar yang ada (bukan dari ID),
     * contoh: RAK-001, RAK-002, ... RAK-1000.
     */
    private function generateKode(): string
    {
        $lastKode = RakBook::orderByRaw('CAST(SUBSTRING(kode_rak, 5) AS UNSIGNED) DESC')
            ->value('kode_rak');

        $number = $lastKode ? ((int) substr($lastKode, 4)) + 1 : 1;

        return 'RAK-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}