@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')
    <div class="card border-0 shadow-sm rounded-3">
        {{-- HEADER --}}
        <div class="card-header bg-white border-0 py-3 px-3 px-md-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                        <i class="bi bi-journal-bookmark fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Kelola Buku</h6>
                        <small class="text-secondary">Daftar koleksi buku, kategori, dan persediaan.</small>
                    </div>
                </div>

                <a href="{{ route('admin.book.create') }}"
                    class="btn btn-primary btn-sm px-3 py-2 align-self-start align-self-sm-auto">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Buku
                </a>
            </div>
        </div>

        {{-- TABEL RESPONSIF --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-secondary">
                        <tr>
                            <th class="ps-3 ps-md-4" style="width: 56px;">No</th>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end pe-3 pe-md-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($books as $book)
                            @php
                                $authorsList = isset($book->authors) && $book->authors->isNotEmpty()
                                    ? $book->authors->pluck('nama_penulis')
                                    : collect(array_filter([$book->penulis ?? null]));
                                $tersedia = $book->stock_tersedia ?? 0;
                                $total = $book->total_stock ?? 0;
                                $stockBadge = $tersedia > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                            @endphp

                            <tr>
                                <td class="ps-3 ps-md-4 text-secondary small">
                                    {{ method_exists($books, 'firstItem') ? $books->firstItem() + $loop->index : $loop->iteration }}
                                </td>

                                <td style="min-width: 220px;">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($book->cover)
                                            <img src="{{ asset('storage/' . $book->cover) }}"
                                                alt="Cover {{ $book->judul ?? $book->judul_buku }}"
                                                class="rounded-2 border object-fit-cover flex-shrink-0"
                                                style="width: 40px; height: 54px;">
                                        @else
                                            <div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-secondary flex-shrink-0"
                                                style="width: 40px; height: 54px;">
                                                <i class="bi bi-book"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <a href="{{ route('admin.book.show', $book->id) }}"
                                                class="d-inline-block fw-semibold text-dark text-decoration-none rounded-2 px-2 py-1 mx-n2 link-primary">
                                                {{ $book->judul ?? $book->judul_buku }}
                                            </a>
                                            <div class="small text-secondary">
                                                ISBN: {{ $book->isbn ?: '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-nowrap">
                                    @if ($book->categories->isNotEmpty())
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-2.5 py-1.5">
                                            {{ $book->categories->first()->nama_kategori }}
                                        </span>
                                        @if ($book->categories->count() > 1)
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-1.5"
                                                title="{{ $book->categories->skip(1)->pluck('nama_kategori')->join(', ') }}">
                                                +{{ $book->categories->count() - 1 }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-secondary small">Belum ada</span>
                                    @endif
                                </td>

                                <td style="min-width: 150px;">
                                    @if ($authorsList->isNotEmpty())
                                        <div class="small text-dark">{{ $authorsList->first() }}</div>
                                        @if ($authorsList->count() > 1)
                                            <small class="text-secondary">+{{ $authorsList->count() - 1 }} penulis lainnya</small>
                                        @endif
                                    @else
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </td>

                                <td class="text-nowrap small text-dark">
                                    {{ $book->publisher->nama_penerbit ?? '-' }}
                                </td>

                                <td class="text-center text-nowrap small text-secondary">
                                    {{ $book->tahun_terbit ?: '-' }}
                                </td>

                                <td class="text-center text-nowrap">
                                    <span class="badge rounded-pill {{ $stockBadge }} px-2.5 py-1.5">
                                        {{ $tersedia }} / {{ $total }}
                                    </span>
                                </td>

                                <td class="text-end pe-3 pe-md-4 text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.book.show', $book->id) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Detail Buku">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.book.edit', $book->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit Buku">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.book.destroy', $book->id) }}" method="POST"
                                            class="d-inline form-delete"
                                            data-label="buku {{ $book->judul ?? $book->judul_buku ?? '#' . $book->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Buku">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-secondary mb-2">
                                        <i class="bi bi-inbox fs-2"></i>
                                    </div>
                                    <div class="fw-semibold text-dark">Belum ada data buku</div>
                                    <small class="text-secondary d-block mb-3">
                                        Mulai tambahkan koleksi buku pertama ke perpustakaan.
                                    </small>
                                    <a href="{{ route('admin.book.create') }}" class="btn btn-primary btn-sm px-3">
                                        <i class="bi bi-plus-lg me-1"></i>Tambah Buku
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION JIKA PAKAI PAGINATE() --}}
        @if (method_exists($books, 'hasPages') && $books->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-3 px-md-4">
                {{ $books->links() }}
            </div>
        @endif
    </div>
@endsection