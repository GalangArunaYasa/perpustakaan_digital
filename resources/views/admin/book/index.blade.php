
@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel Buku --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Kelola Buku</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah Buku
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Penerbit</th>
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
                                    @forelse ($book->categories as $category)
                                        <span class="badge bg-primary-subtle text-primary mb-1">
                                            {{ $category->nama_kategori }}
                                        </span>
                                    @empty
                                        <span class="text-muted">Belum ada kategori</span>
                                    @endforelse
                                </td>
                                <td>{{ $book->publisher->nama_penerbit ?? '-' }}</td>
                                <td>{{ $book->tahun_terbit ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $book->stock_tersedia ?? 0 }}/{{ $book->total_stock ?? 0 }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $book->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('book.destroy', $book->id) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    @include('admin.book.partials.modal', ['mode' => 'tambah', 'book' => null])

    {{-- Modal Edit --}}
    @foreach ($books as $book)
        @include('admin.book.partials.modal', ['mode' => 'edit', 'book' => $book])
    @endforeach
@endsection
