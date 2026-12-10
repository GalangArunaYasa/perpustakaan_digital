<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExemplarController extends Controller
{
    private const STATUS = ['dipinjam', 'tersedia', 'diperbaiki', 'hilang'];

    private const KONDISI = ['baik', 'rusak'];

    public function index()
    {
        $exemplars = ExemplarBook::with(['book', 'rak'])->latest()->get();
        $books = Book::orderBy('judul')->get();
        $raks = RakBook::orderBy('nama_rak')->get();

        return view('admin.exemplar.index', compact('exemplars', 'books', 'raks'));
    }

    public function create()
    {
        $books = Book::orderBy('judul')->get();
        $raks = RakBook::orderBy('nama_rak')->get();

        return view('admin.exemplar.create', compact('books', 'raks'));
    }

    /**
     * Preview kode — pakai logika generateKode yang sama persis dengan store,
     * sehingga kode yang ditampilkan selalu konsisten dengan yang disimpan.
     */
    public function nextKode(Request $request): JsonResponse
    {
        $request->validate([
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
            'jumlah' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $bookId = (int) $request->integer('book_id');
        $jumlah = min(max((int) $request->integer('jumlah', 1), 1), 100);

        // Hitung nomor awal sekali pakai logika yang sama dengan generateKode
        $prefix = 'BK'.str_pad($bookId, 4, '0', STR_PAD_LEFT).'-';
        $lastKode = ExemplarBook::withTrashed()
            ->where('kode_salinan', 'like', $prefix.'%')
            ->orderByRaw('CAST(SUBSTRING(kode_salinan, ?) AS UNSIGNED) DESC', [strlen($prefix) + 1])
            ->value('kode_salinan');

        $start = $lastKode ? ((int) substr($lastKode, strlen($prefix))) + 1 : 1;

        $kodeList = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $kodeList[] = $prefix.str_pad($start + $i, 3, '0', STR_PAD_LEFT);
        }

        return response()->json([
            'kode' => $jumlah === 1 ? $kodeList[0] : $kodeList,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            ...$this->rules(),
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $jumlah = (int) $validated['jumlah'];
        $maxAttempts = 5;

        for ($n = 0; $n < $jumlah; $n++) {
            for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
                try {
                    ExemplarBook::create([
                        'book_id' => $validated['book_id'],
                        'rak_id' => $validated['rak_id'] ?? null,
                        'status' => $validated['status'],
                        'kondisi_buku' => $validated['kondisi_buku'],
                        'kode_salinan' => $this->generateKode((int) $validated['book_id']),
                    ]);
                    break;
                } catch (UniqueConstraintViolationException $e) {
                    if ($attempt === $maxAttempts) {
                        throw $e;
                    }
                }
            }
        }

        $pesan = $jumlah === 1
            ? 'Salinan buku berhasil ditambahkan.'
            : "{$jumlah} salinan buku berhasil ditambahkan.";

        return redirect()->route('admin.exemplar.index')->with('success', $pesan);
    }

    public function edit($id)
    {
        $exemplar = ExemplarBook::findOrFail($id);
        $books = Book::orderBy('judul')->get();
        $raks = RakBook::orderBy('nama_rak')->get();

        return view('admin.exemplar.edit', compact('exemplar', 'books', 'raks'));
    }

    public function update(Request $request, $id)
    {
        $exemplar = ExemplarBook::findOrFail($id);
        $validated = $request->validate($this->rules());
        $exemplar->update($validated);

        return redirect()->route('admin.exemplar.index')
            ->with('success', 'Salinan buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        ExemplarBook::findOrFail($id)->delete();

        return redirect()->route('admin.exemplar.index')
            ->with('success', 'Salinan buku berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
            'rak_id' => ['nullable', 'integer', Rule::exists('rak_books', 'id')],
            'status' => ['required', Rule::in(self::STATUS)],
            'kondisi_buku' => ['required', Rule::in(self::KONDISI)],
        ];
    }

    /**
     * Format: BK0012-001, BK0012-002, ...
     * Pakai withTrashed() agar nomor tidak bentrok dengan data soft-deleted.
     */
    private function generateKode(int $bookId): string
    {
        $prefix = 'BK'.str_pad($bookId, 4, '0', STR_PAD_LEFT).'-';
        $lastKode = ExemplarBook::withTrashed()
            ->where('kode_salinan', 'like', $prefix.'%')
            ->orderByRaw('CAST(SUBSTRING(kode_salinan, ?) AS UNSIGNED) DESC', [strlen($prefix) + 1])
            ->value('kode_salinan');

        $number = $lastKode ? ((int) substr($lastKode, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
