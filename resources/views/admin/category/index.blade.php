@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
    <div class="card shadow-sm" id="kategoriPage" data-open-create="{{ $errors->create->any() ? 'true' : 'false' }}"
        data-edit-id="{{ $errors->edit->any() ? session('edit_id') : '' }}">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kelola Kategori</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Kategori
            </button>
        </div>

        <div class="card-body">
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
                                <td class="text-center" data-order="{{ $c->books_count }}">
                                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">
                                        <i class="bi bi-book me-1"></i>{{ $c->books_count }} buku
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $c->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('admin.category.destroy', $c->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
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
            <form action="{{ route('admin.category.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="nama_kategori" class="form-label">Nama Kategori<span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" id="nama_kategori"
                        class="form-control {{ $errors->create->has('nama_kategori') ? 'is-invalid' : '' }}"
                        value="{{ $errors->create->any() ? old('nama_kategori') : '' }}">
                    @if ($errors->create->has('nama_kategori'))
                        <div class="invalid-feedback">{{ $errors->create->first('nama_kategori') }}</div>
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
        @php
            $isCurrentEdit = session('edit_id') == $category->id && $errors->edit->has('nama_kategori');
        @endphp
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
                            class="form-control {{ $isCurrentEdit ? 'is-invalid' : '' }}"
                            value="{{ $isCurrentEdit ? old('nama_kategori') : $category->nama_kategori }}">
                        @if ($isCurrentEdit)
                            <div class="invalid-feedback">{{ $errors->edit->first('nama_kategori') }}</div>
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#tabelKategori').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                ordering: true,
                searching: true,
                columnDefs: [
                    { orderable: false, targets: [0, 3] }
                ],
                language: {
                    emptyTable: 'Belum ada data kategori.'
                }
            });
        });
    </script>
    <script src="{{ asset('js/admin/category.js') }}"></script>
@endpush