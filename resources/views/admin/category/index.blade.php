@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kelola Kategori</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Kategori
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover align-middle mb-0" id="tabelKategori">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:70px">No</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Jumlah Buku</th>
                            <th class="text-center" style="width:140px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $c)
                            <tr>
                                <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-initial">
                                            <i class="bi bi-tag"></i>
                                        </div>
                                        <span class="fw-semibold">{{ $c->nama_kategori }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">
                                        <i class="bi bi-book me-1"></i>{{ $c->books_count }} buku
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-icon btn-soft-warning" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $c->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('admin.category.destroy', $c->id) }}" method="POST"
                                        class="d-inline form-delete" data-label="kategori {{ $c->nama_kategori ?? 'ini' }}">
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

                @if ($categories->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada data kategori.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.category.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="nama_kategori" class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori"
                        class="form-control {{ $errors->any() && !session('edit_id') && $errors->has('nama_kategori') ? 'is-invalid' : '' }}"
                        value="{{ !session('edit_id') ? old('nama_kategori') : '' }}">
                    @if (!session('edit_id'))
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    @foreach ($categories as $category)
        @php $editError = session('edit_id') == $category->id && $errors->has('nama_kategori'); @endphp
        <div class="modal fade" id="modalEdit{{ $category->id }}" tabindex="-1"
            aria-labelledby="modalEditLabel{{ $category->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.category.update', $category->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLabel{{ $category->id }}">Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label for="nama_kategori{{ $category->id }}" class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="nama_kategori{{ $category->id }}"
                            class="form-control {{ $editError ? 'is-invalid' : '' }}"
                            value="{{ session('edit_id') == $category->id ? old('nama_kategori') : $category->nama_kategori }}">
                        @if ($editError)
                            <div class="invalid-feedback">{{ $errors->first('nama_kategori') }}</div>
                        @endif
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
        <script src="{{ asset('js/kategori.js') }}"></script>

        @if ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    @if (session('edit_id'))
                        var el = document.getElementById('modalEdit{{ session('edit_id') }}');
                    @else
                        var el = document.getElementById('modalTambah');
                    @endif
                                                                    if (el) new bootstrap.Modal(el).show();
                });
            </script>
        @endif
    @endpush
@endsection