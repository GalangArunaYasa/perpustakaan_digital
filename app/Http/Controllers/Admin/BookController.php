<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\ExemplarBook;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        // Ambil data buku beserta relasi dan hitung stok dari relasi exemplars
        $books = Book::with(['categories', 'publisher', 'authors'])
            ->withCount([
                'exemplars as total_stock',
                'exemplars as stock_tersedia' => function ($query) {
                    // Sesuaikan nama kolom dan nilai status exemplar yang tersedia di database
                    $query->where('status', 'tersedia');
                },
            ])
            ->latest()
            ->get();

        $categories = Category::orderBy('nama_kategori')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();

        return view('admin.book.index', compact('books', 'categories', 'publishers'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();

        return view('admin.book.create', compact('categories', 'publishers', 'authors'));
    }

    public function show($id)
    {
       // Ambil satu model Book berdasarkan ID, bukan Collection
        $book = Book::with(['categories', 'publisher', 'authors', 'exemplars.rak'])
            ->withCount([
                'exemplars as total_stock',
                'exemplars as stock_tersedia' => function ($query) {
                    $query->where('status', 'tersedia')
                          ->where('kondisi_buku', 'baik');
                },
            ])
            ->findOrFail($id);


        $categories = Category::orderBy('nama_kategori')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();

        return view('admin.book.show', compact('book','categories','publishers'));
    }

    public function store(Request $request)
    {
        $dataValid = $this->validasiDataBuku($request);
        $dataSimpan = $this->siapkanDataBuku($request, $dataValid);

        $buku = Book::create($dataSimpan);
        $buku->categories()->sync($request->input('kategori_id', []));
        $buku->authors()->sync($request->input('author_id', []));

        return redirect()
            ->route('admin.book.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $book = Book::with(['categories', 'authors'])->findOrFail($id);
        $categories = Category::orderBy('nama_kategori')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();

        return view('admin.book.edit', compact('book', 'categories', 'publishers', 'authors'));
    }

    public function update(Request $request, $id)
    {
        $buku = Book::findOrFail($id);

        $dataValid = $this->validasiDataBuku($request);
        $dataSimpan = $this->siapkanDataBuku($request, $dataValid, $buku);

        $buku->update($dataSimpan);
        $buku->categories()->sync($request->input('kategori_id', []));
        $buku->authors()->sync($request->input('author_id', []));

        return redirect()
            ->route('admin.book.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    private function validasiDataBuku(Request $request): array
    {
        $aturan = [
            'judul_buku' => 'required|string|max:255',
            'publisher_id' => 'required|exists:publishers,id',
            'isbn' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'edisi' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:0',
            'bahasa' => 'nullable|string|max:50',
            'jumlah_halaman' => 'required|integer|min:1',
            'stock_tersedia' => 'nullable|integer|min:0',
            'total_stock' => 'nullable|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kategori_id' => 'nullable|array',
            'kategori_id.*' => 'exists:categories,id',
            'author_id' => 'nullable|array',
            'author_id.*' => 'exists:authors,id',
        ];

        $pesan = [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute yang dipilih tidak ditemukan.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'array' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
        ];

        $namaField = [
            'judul_buku' => 'Judul buku',
            'publisher_id' => 'Penerbit',
            'isbn' => 'ISBN',
            'deskripsi' => 'Deskripsi',
            'edisi' => 'Edisi',
            'tahun_terbit' => 'Tahun terbit',
            'bahasa' => 'Bahasa',
            'jumlah_halaman' => 'Jumlah halaman',
            'stock_tersedia' => 'Stok tersedia',
            'total_stock' => 'Total stok',
            'cover' => 'Cover buku',
            'kategori_id' => 'Kategori',
            'kategori_id.*' => 'Kategori',
            'author_id' => 'Penulis',
            'author_id.*' => 'Penulis',
        ];

        return $request->validate($aturan, $pesan, $namaField);
    }

    private function siapkanDataBuku(Request $request, array $dataValid, ?Book $bukuLama = null): array
    {
        if ($request->hasFile('cover')) {
            if ($bukuLama) {
                $this->hapusCoverLokal($bukuLama->cover);
            }

            $dataValid['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $dataValid['judul'] = $dataValid['judul_buku'];
        $dataValid['bahasa'] = $dataValid['bahasa'] ?? 'Indonesia';

        unset($dataValid['judul_buku'], $dataValid['kategori_id'], $dataValid['author_id']);

        return $dataValid;
    }

    private function hapusCoverLokal(?string $pathCover): void
    {
        if ($pathCover && ! filter_var($pathCover, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($pathCover);
        }
    }

    public function destroy(Request $request, $id)
    {
        $buku = Book::findOrFail($id);

        $punyaEksemplar = ExemplarBook::withTrashed()
            ->where('book_id', $buku->id)
            ->exists();

        $hapusPaksa = $request->boolean('force');

        if ($punyaEksemplar && ! $hapusPaksa) {
            return back()->with(
                'confirm_delete',
                [
                    'id' => $buku->id,
                    'judul' => $buku->judul,
                    'message' => 'Buku ini masih memiliki data eksemplar. Kamu dapat menghapus eksemplar secara manual atau memilih hapus otomatis.',
                ]
            );
        }

        try {
            DB::transaction(function () use ($buku, $punyaEksemplar) {
                if ($punyaEksemplar) {
                    ExemplarBook::withTrashed()
                        ->where('book_id', $buku->id)
                        ->forceDelete();
                }

                $buku->categories()->detach();
                $buku->authors()->detach();

                $buku->delete();
            });

            $this->hapusCoverLokal($buku->cover);

            return redirect()
                ->route('admin.book.index')
                ->with('success', 'Buku berhasil dihapus.');
        } catch (\Throwable $error) {
            report($error);

            return back()->with(
                'error',
                'Buku gagal dihapus. Silakan periksa kembali data yang berkaitan.'
            );
        }
    }
}
