<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ExemplarBook;
use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    private const MAKS_BUKU = 3;   // batas buku per transaksi
    private const LAMA_HARI = 7;   // default lama pinjam

    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['member'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;
                $query->whereHas('member', fn ($m) => $m
                    ->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('kode_member', 'like', "%{$keyword}%"));
            })
            ->when($request->status === 'dipinjam', fn ($q) =>
                $q->where('status', 'dipinjam'))
            ->when($request->status === 'selesai', fn ($q) =>
                $q->where('status', 'selesai'))
            ->latest('tanggal_pinjam')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.pinjam.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('petugas.pinjam.create', [
            'maksBuku'   => self::MAKS_BUKU,
            'tglPinjam'  => now()->toDateString(),
            'jatuhTempo' => now()->addDays(self::LAMA_HARI)->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id'           => 'required|exists:members,id',
            'tanggal_pinjam'      => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'exemplar_ids'        => 'required|array|min:1|max:' . self::MAKS_BUKU,
            'exemplar_ids.*'      => 'distinct|exists:exemplars,id',
        ], [
            'member_id.required'    => 'Pilih anggota terlebih dahulu.',
            'exemplar_ids.required' => 'Tambahkan minimal satu buku.',
            'exemplar_ids.max'      => 'Maksimal ' . self::MAKS_BUKU . ' buku per peminjaman.',
        ]);

        DB::transaction(function () use ($data) {
            $exemplars = ExemplarBook::whereIn('id', $data['exemplar_ids'])->lockForUpdate()->get();

            if ($exemplars->contains(fn ($e) => $e->status !== 'tersedia')) {
                throw ValidationException::withMessages([
                    'exemplar_ids' => 'Ada buku yang sudah tidak tersedia. Muat ulang dan coba lagi.',
                ]);
            }

            $kodePeminjaman = 'PJM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $peminjaman = Peminjaman::create([
                'member_id'           => $data['member_id'],
                'kode_peminjaman'     => $kodePeminjaman,
                'tanggal_pinjam'      => $data['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                'status'              => 'dipinjam',
            ]);

            foreach ($exemplars as $exemplar) {
                $exemplar->update(['status' => 'dipinjam']);
            }

            // Jika menyimpan detail buku ke tabel detail terpisah tanpa relasi $peminjaman->details():
            // foreach ($exemplars as $exemplar) {
            //     DetailPeminjaman::create([
            //         'peminjaman_id' => $peminjaman->id,
            //         'exemplar_id'   => $exemplar->id,
            //     ]);
            // }
        });

        return redirect()->route('petugas.pinjam.index')->with('success', 'Peminjaman berhasil disimpan.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman->load(['member']);

        return view('petugas.pinjam.edit', compact('peminjaman'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:' . $peminjaman->tanggal_pinjam,
            'status'              => 'nullable|in:dipinjam,selesai',
        ]);

        $peminjaman->update(array_filter($data, fn ($v) => ! is_null($v)));

        return redirect()->route('petugas.pinjam.index')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    /* ---------- AJAX ---------- */

    public function cariMember(Request $request)
    {
        $q = trim($request->q);

        return Member::query()
            ->where('nama', 'like', "%{$q}%")
            ->orWhere('kode_member', 'like', "%{$q}%")
            ->limit(8)
            ->get(['id', 'nama', 'kode_member']);
    }

    public function cariExemplar(Request $request)
    {
        $exemplar = ExemplarBook::with('buku:id,judul')
            ->where('kode', trim($request->kode))
            ->first();

        if (! $exemplar) {
            return response()->json(['message' => 'Kode exemplar tidak ditemukan.'], 404);
        }

        if ($exemplar->status !== 'tersedia') {
            return response()->json(['message' => "Exemplar berstatus {$exemplar->status}."], 422);
        }

        return response()->json([
            'id'    => $exemplar->id,
            'kode'  => $exemplar->kode,
            'judul' => $exemplar->buku->judul,
        ]);
    }
}