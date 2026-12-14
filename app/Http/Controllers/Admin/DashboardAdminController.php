<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $status = ExemplarBook::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $books = Book::with('categories')->get();

        $kategori = $books->flatMap->categories
            ->countBy('nama_kategori')
            ->sortDesc()
            ->take(8);

        $namaRak = RakBook::pluck('nama_rak', 'id');
        $rak = ExemplarBook::selectRaw('rak_id, COUNT(*) as jumlah')
            ->groupBy('rak_id')
            ->get()
            ->mapWithKeys(fn ($r) => [$namaRak[$r->rak_id] ?? 'Tanpa rak' => (int) $r->jumlah]);

        $ringkasan = [
            'Judul buku' => $books->count(),
            'Eksemplar'  => $status->sum(),
            'Tersedia'   => ExemplarBook::where('status', 'tersedia')->where('kondisi_buku', 'baik')->count(),
            'Rusak'      => ExemplarBook::where('kondisi_buku', 'rusak')->count(),
        ];

        $chart = [
            'status' => [
                'labels' => ['Tersedia', 'Dipinjam', 'Diperbaiki', 'Hilang'],
                'data'   => collect(['tersedia', 'dipinjam', 'diperbaiki', 'hilang'])
                    ->map(fn ($s) => (int) ($status[$s] ?? 0)),
            ],
            'kategori' => ['labels' => $kategori->keys(), 'data' => $kategori->values()],
            'rak'      => ['labels' => $rak->keys(), 'data' => $rak->values()],
        ];

        return view('admin.dashboard', compact('ringkasan', 'chart'));
    }
}