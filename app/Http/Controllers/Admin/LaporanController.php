<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\RakBook;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'kategori_id'  => ['nullable', 'integer', 'exists:categories,id'],
            'publisher_id' => ['nullable', 'integer', 'exists:publishers,id'],
            'rak_id'       => ['nullable', 'integer', 'exists:rak_books,id'],
        ]);

        $rakId = $filter['rak_id'] ?? null;

        // hitungan eksemplar ikut filter rak (data soft delete otomatis tidak dihitung)
        $hitung = fn (array $where = []) => fn ($q) => $q
            ->when($rakId, fn ($q) => $q->where('rak_id', $rakId))
            ->where($where);

        $books = Book::with(['categories', 'publisher', 'authors'])
            ->withCount([
                'exemplars as jml_total'      => $hitung(),
                'exemplars as jml_tersedia'   => $hitung(['status' => 'tersedia', 'kondisi_buku' => 'baik']),
                'exemplars as jml_dipinjam'   => $hitung(['status' => 'dipinjam']),
                'exemplars as jml_diperbaiki' => $hitung(['status' => 'diperbaiki']),
                'exemplars as jml_hilang'     => $hitung(['status' => 'hilang']),
                'exemplars as jml_rusak'      => $hitung(['kondisi_buku' => 'rusak']),
            ])
            ->when($filter['kategori_id'] ?? null, fn ($q, $id) => $q->whereHas('categories', fn ($c) => $c->where('categories.id', $id)))
            ->when($filter['publisher_id'] ?? null, fn ($q, $id) => $q->where('publisher_id', $id))
            ->when($rakId, fn ($q) => $q->whereHas('exemplars', fn ($e) => $e->where('rak_id', $rakId)))
            ->orderBy('judul')
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->csv($books);
        }

        $ringkasan = [
            'Judul'      => $books->count(),
            'Eksemplar'  => $books->sum('jml_total'),
            'Tersedia'   => $books->sum('jml_tersedia'),
            'Dipinjam'   => $books->sum('jml_dipinjam'),
            'Diperbaiki' => $books->sum('jml_diperbaiki'),
            'Hilang'     => $books->sum('jml_hilang'),
            'Rusak'      => $books->sum('jml_rusak'),
        ];

        return view('admin.laporan.index', [
            'books'      => $books,
            'ringkasan'  => $ringkasan,
            'filter'     => $filter,
            'categories' => Category::orderBy('nama_kategori')->get(),
            'publishers' => Publisher::orderBy('nama_penerbit')->get(),
            'raks'       => RakBook::orderBy('nama_rak')->get(),
        ]);
    }

    private function csv($books)
    {
        // cegah teks dibaca sebagai rumus oleh Excel
        $aman = fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;

        return response()->streamDownload(function () use ($books, $aman) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Judul', 'Penulis', 'Penerbit', 'Kategori', 'Total', 'Tersedia', 'Dipinjam', 'Diperbaiki', 'Hilang', 'Rusak']);

            foreach ($books as $book) {
                fputcsv($file, [
                    $aman($book->judul),
                    $aman($book->authors->pluck('nama_penulis')->join(', ')),
                    $aman($book->publisher->nama_penerbit ?? ''),
                    $aman($book->categories->pluck('nama_kategori')->join(', ')),
                    $book->jml_total,
                    $book->jml_tersedia,
                    $book->jml_dipinjam,
                    $book->jml_diperbaiki,
                    $book->jml_hilang,
                    $book->jml_rusak,
                ]);
            }

            fclose($file);
        }, 'laporan-buku-' . now()->format('Y-m-d') . '.csv');
    }
}