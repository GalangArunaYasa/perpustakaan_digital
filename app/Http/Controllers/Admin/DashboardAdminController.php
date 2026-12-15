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
        // Eksemplar yang benar-benar bisa dipinjam (dipakai di beberapa tempat)
        $tersediaBaik = fn ($q) => $q->where('status', 'tersedia')->where('kondisi_buku', 'baik');

        $status = ExemplarBook::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $books = Book::with(['categories', 'publisher'])->get();

        // ---- Kategori terbanyak ----
        $kategori = $books->flatMap->categories
            ->countBy('nama_kategori')
            ->sortDesc()
            ->take(8);

        // ---- Distribusi eksemplar per rak ----
        $namaRak = RakBook::pluck('nama_rak', 'id');
        $rak = ExemplarBook::selectRaw('rak_id, COUNT(*) as jumlah')
            ->groupBy('rak_id')
            ->get()
            ->mapWithKeys(fn ($r) => [$namaRak[$r->rak_id] ?? 'Tanpa rak' => (int) $r->jumlah]);

        // ---- Judul per tahun terbit (10 tahun terakhir, urut naik) ----
        $tahun = $books->whereNotNull('tahun_terbit')
            ->countBy('tahun_terbit')
            ->sortKeysDesc()
            ->take(10)
            ->sortKeys();

        // ---- Komposisi bahasa ----
        $bahasa = $books
            ->countBy(fn ($b) => $b->bahasa ?: 'Tidak diketahui')
            ->sortDesc();

        // ---- Penerbit teratas ----
        // Catatan: kolom nama penerbit diasumsikan "nama_penerbit" (sesuaikan jika berbeda)
        $penerbit = $books
            ->groupBy(fn ($b) => $b->publisher->nama_penerbit ?? 'Tanpa penerbit')
            ->map->count()
            ->sortDesc()
            ->take(6);

        // ---- Kartu ringkasan ----
        $ringkasan = [
            'Judul buku' => $books->count(),
            'Eksemplar'  => $status->sum(),
            'Tersedia'   => ExemplarBook::where('status', 'tersedia')->where('kondisi_buku', 'baik')->count(),
            'Dipinjam'   => (int) ($status['dipinjam'] ?? 0),
            'Rusak'      => ExemplarBook::where('kondisi_buku', 'rusak')->count(),
            'Penerbit'   => $books->pluck('publisher_id')->filter()->unique()->count(),
        ];

        $chart = [
            'status' => [
                'labels' => ['Tersedia', 'Dipinjam', 'Diperbaiki', 'Hilang'],
                'data'   => collect(['tersedia', 'dipinjam', 'diperbaiki', 'hilang'])
                    ->map(fn ($s) => (int) ($status[$s] ?? 0)),
            ],
            'kategori' => ['labels' => $kategori->keys(), 'data' => $kategori->values()],
            'rak'      => ['labels' => $rak->keys(), 'data' => $rak->values()],
            'tahun'    => [
                'labels' => $tahun->keys()->map(fn ($t) => (string) $t)->values(),
                'data'   => $tahun->values(),
            ],
            'bahasa'   => ['labels' => $bahasa->keys(), 'data' => $bahasa->values()],
            'penerbit' => ['labels' => $penerbit->keys(), 'data' => $penerbit->values()],
        ];

        // ---- Daftar: stok menipis (dari eksemplar, sama dengan sumber grafik status) ----
        $hitungEksemplar = [
            'exemplars',
            'exemplars as tersedia_count' => $tersediaBaik,
        ];

        $stokMenipis = Book::withCount($hitungEksemplar)
            ->having('exemplars_count', '>', 0)
            ->having('tersedia_count', '<=', 2)
            ->orderBy('tersedia_count')
            ->orderBy('judul')
            ->limit(6)
            ->get();

        // ---- Daftar: buku terbaru ----
        $bukuTerbaru = Book::with('publisher')
            ->withCount($hitungEksemplar)
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('ringkasan', 'chart', 'stokMenipis', 'bukuTerbaru'));
    }
}