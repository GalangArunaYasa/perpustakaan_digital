<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RakBook;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        // Kode dibuat otomatis berdasarkan nama_rak: RAK-{3_HURUF}-{URUTAN}.
        // Jika dua request bersamaan menghasilkan kode yang sama, perulangan percobaan ulang
        // akan menangkap UniqueConstraintViolationException dan mencoba lagi.
        $maxAttempts = 5;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $validated['kode_rak'] = $this->generateKode($validated['nama_rak']);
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
     * Buat kode otomatis dengan format RAK-XXX-NNN:
     * - XXX: 3 huruf abjad dari nama_rak (huruf kapital)
     * - NNN: nomor urut terbesar untuk awalan RAK-XXX- tersebut (001, 002, ... 1000)
     */
    private function generateKode(string $namaRak): string
    {
        $lettersOnly = preg_replace('/[^A-Za-z]/', '', $namaRak) ?? '';
        $codeSegment = Str::upper(substr($lettersOnly, 0, 3));
        $codeSegment = str_pad($codeSegment, 3, 'X', STR_PAD_RIGHT);

        $prefix = 'RAK-' . $codeSegment . '-';
        // Panjang awalan 'RAK-XXX-' selalu 8 karakter, sehingga nomor urut mulai di posisi ke-9
        $numberStartPos = strlen($prefix) + 1;

        $lastKode = RakBook::where('kode_rak', 'like', $prefix . '%')
            ->orderByRaw("CAST(SUBSTRING(kode_rak, {$numberStartPos}) AS UNSIGNED) DESC")
            ->value('kode_rak');

        $lastNumber = $lastKode ? (int) substr($lastKode, strlen($prefix)) : 0;
        $nextNumber = $lastNumber + 1;

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}