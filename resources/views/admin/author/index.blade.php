@extends('layouts.admin')

@section('title', 'Dashboard')
@push('styles')
    <link href="{{ asset('css/author/index.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kelola Penulis</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Penulis
            </button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-modern table-hover align-middle mb-0" id="tableAuthor">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:70px">No</th>
                            <th>Nama Penulis</th>
                            <th>Email</th>
                            <th class="text-center">Jumlah Buku</th>
                            <th class="text-center" style="width:140px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($authors as $author)
                            <tr>
                                <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        <span class="fw-semibold">{{ $author->nama_penulis }}</span>
                                    </div>
                                </td>
                                <td class="text-muted">{{ $author->email ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">
                                        <i class="bi bi-book me-1"></i>{{ $author->books_count }} buku
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-icon btn-soft-warning" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $author->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('admin.author.destroy', $author->id) }}" method="POST"
                                        class="d-inline form-delete" data-label="author {{ $author->nama_penulis }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-soft-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.author.store') }}" method="POST" class="modal-content" novalidate>
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Penulis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_penulis" class="form-label">Nama Penulis</label>
                        <input type="text" name="nama_penulis" id="nama_penulis" value="{{ old('nama_penulis') }}"
                            class="form-control @error('nama_penulis') is-invalid @enderror">
                        @error('nama_penulis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit (satu per baris) --}}
    @foreach ($authors as $author)
        @php
            $isEditingThisAuthor = (string) old('editing_author_id', session('editing_author_id')) === (string) $author->id;
        @endphp
        <div class="modal fade" id="modalEdit{{ $author->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $author->id }}"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.author.update', $author->id) }}" method="POST" class="modal-content" novalidate>
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="editing_author_id" value="{{ $author->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLabel{{ $author->id }}">Edit Penulis</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_penulis{{ $author->id }}" class="form-label">Nama Penulis</label>
                            <input type="text" name="nama_penulis" id="nama_penulis{{ $author->id }}"
                                value="{{ $isEditingThisAuthor ? old('nama_penulis', $author->nama_penulis) : $author->nama_penulis }}"
                                class="form-control @if($isEditingThisAuthor) @error('nama_penulis') is-invalid @enderror @endif">
                            @if($isEditingThisAuthor)
                                @error('nama_penulis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="mb-0">
                            <label for="email{{ $author->id }}" class="form-label">Email</label>
                            <input type="email" name="email" id="email{{ $author->id }}"
                                value="{{ $isEditingThisAuthor ? old('email', $author->email) : $author->email }}"
                                class="form-control @if($isEditingThisAuthor) @error('email') is-invalid @enderror @endif">
                            @if($isEditingThisAuthor)
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#tableAuthor').DataTable({
                    pageLength: 10,
                    lengthMenu: [5, 10, 25,],
                    ordering: true,
                    searching: true,
                });

                @if ($errors->any() && !old('editing_author_id') && !session('editing_author_id'))
                    const modalTambah = new bootstrap.Modal(document.getElementById('modalTambah'));
                    modalTambah.show();
                @endif

                @php
                    $activeEditId = old('editing_author_id', session('editing_author_id'));
                @endphp
            @if ($errors->any() && $activeEditId)
                const editModalEl = document.getElementById('modalEdit{{ $activeEditId }}');
                if (editModalEl) {
                    const modalEdit = new bootstrap.Modal(editModalEl);
                    modalEdit.show();
                    }
            @endif
            });
            </script>
    @endpush
@endsection