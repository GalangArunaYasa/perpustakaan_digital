@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')
    {{-- Tabel Buku --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Kelola Buku</h5>
            <a href="{{ route('admin.book.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Buku
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Penerbit</th>
                            <th>Penulis</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $book->judul }}</div>
                                    <small class="text-muted">ISBN: {{ $book->isbn ?? '-' }}</small>
                                </td>
                                <td>
                                    @if ($book->categories->isNotEmpty())
                                        @php
                                            $firstCategory = $book->categories->first();
                                            $extraCount = $book->categories->count() - 1;
                                        @endphp

                                        <span class="badge bg-primary-subtle text-primary text-nowrap">
                                            {{ $firstCategory->nama_kategori }}
                                        </span>

                                        @if ($extraCount > 0)
                                            <span class="badge bg-secondary-subtle text-secondary text-nowrap">
                                                +{{ $extraCount }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted text-nowrap">Belum ada kategori</span>
                                    @endif
                                </td>
                                <td>{{ $book->publisher->nama_penerbit ?? '-' }}</td>
                                <td>{{ $book->penulis ?? '-' }}</td>
                                <td>{{ $book->tahun_terbit ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $book->stock_tersedia ?? 0 }}/{{ $book->total_stock ?? 0 }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.book.show', $book->id) }}"
                                            class="btn btn-info btn-sm text-white" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.book.edit', $book->id) }}" class="btn btn-warning btn-sm"
                                            title="Edit Buku">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.book.destroy', $book->id) }}" method="POST"
                                            class="d-inline form-delete"
                                            data-label="buku {{ $book->judul ?? '#' . $book->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus Buku">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection