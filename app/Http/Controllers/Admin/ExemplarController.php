<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExemplarController extends Controller
{
    /** Nilai harus sama dengan pilihan di blade dan di database. */
    private const STATUS = ['dipinjam', 'tersedia', 'diperbaiki', 'hilang'];
    private const KONDISI = ['baik', 'rusak'];

    public function index()
    {
        // Eager load relasi agar tidak terjadi N+1 query
        $exemplars = ExemplarBook::with(['book', 'rak'])->latest()->get();

        return view('admin.exemplar.index', compact('exemplars'));
    }

    public function create()
    {
        $books = Book::orderBy('judul')->get();
        $raks = RakBook::orderBy('nama_rak')->get();

        return view('admin.exemplar.create', compact('books', 'raks'));
    }

    /**
     * Endpoint untuk preview kode salinan saat buku dipilih (dipanggil lewat fetch).
     */
    public function nextKode(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
        ]);

        return response()->json([
            'kode' => $this->generateKode((int) $data['book_id']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Kode TIDAK diambil dari form: dibuat ulang di server saat simpan, supaya aman
        // dari request bersamaan. Kalau bentrok (unique), kode dihitung ulang lalu dicoba lagi.
        $maxAttempts = 5;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $validated['kode_salinan'] = $this->generateKode((int) $validated['book_id']);
                ExemplarBook::create($validated);
                break;
            } catch (UniqueConstraintViolationException $e) {
                if ($attempt === $maxAttempts) {
                    throw $e;
                }
            }
        }

        return redirect()->route('admin.exemplar.index')
            ->with('success', 'Salinan buku berhasil ditambahkan.');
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

        // kode_salinan tidak ikut diubah saat update
        $validated = $request->validate($this->rules());

        $exemplar->update($validated);

        return redirect()->route('admin.exemplar.index')
            ->with('success', 'Salinan buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $exemplar = ExemplarBook::findOrFail($id);

        // SoftDeletes: data hanya ditandai terhapus (deleted_at), bukan dibuang permanen
        $exemplar->delete();

        return redirect()->route('admin.exemplar.index')
            ->with('success', 'Salinan buku berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
            // rak_id nullable di database (nullOnDelete), jadi rak boleh dikosongkan
            'rak_id' => ['nullable', 'integer', Rule::exists('rak_books', 'id')],
            'status' => ['required', Rule::in(self::STATUS)],
            'kondisi_buku' => ['required', Rule::in(self::KONDISI)],
        ];
    }

    /**
     * Kode per buku, contoh: BK0012-001, BK0012-002, ...
     * Nomor urut dihitung dari kode terbesar milik buku tersebut, termasuk data soft-deleted,
     * karena constraint unique di database tetap menghitungnya.
     */
    private function generateKode(int $bookId): string
    {
        $prefix = 'BK' . str_pad($bookId, 4, '0', STR_PAD_LEFT) . '-';

        $lastKode = ExemplarBook::withTrashed()
            ->where('kode_salinan', 'like', $prefix . '%')
            ->orderByRaw('CAST(SUBSTRING(kode_salinan, ?) AS UNSIGNED) DESC', [strlen($prefix) + 1])
            ->value('kode_salinan');

        $number = $lastKode ? ((int) substr($lastKode, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}