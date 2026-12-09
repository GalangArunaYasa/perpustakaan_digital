@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kelola Kategori</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Kategori
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0" id="tabelKategori">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $c)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $c->nama_kategori }}</td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $c->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.category.destroy', $c->id) }}" method="POST"
                                        class="d-inline form-delete" data-label="kategori {{$c->nama_kategori ?? 'ini'}}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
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
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required>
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
                        <input type="text" name="nama_kategori" id="nama_kategori{{ $category->id }}" class="form-control"
                            value="{{ $category->nama_kategori }}" required>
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
            document.addEventListener('DOMContentLoaded', function () {
                // Mencegah klik berkali-kali saat form submit
                document.querySelectorAll('form').forEach(function (form) {
                    form.addEventListener('submit', function () {
                        if (form.dataset.submitting === 'true') {
                            return;
                        }
                        form.dataset.submitting = 'true';

                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.dataset.originalText = submitBtn.innerHTML;
                            submitBtn.innerHTML = 'Memproses...';
                        }
                    });
                });

                // Reset tombol jika modal ditutup tanpa submit
                document.querySelectorAll('.modal').forEach(function (modalEl) {
                    modalEl.addEventListener('hidden.bs.modal', function () {
                        const form = modalEl.querySelector('form');
                        if (form) {
                            form.dataset.submitting = 'false';
                            const submitBtn = form.querySelector('button[type="submit"]');
                            if (submitBtn && submitBtn.dataset.originalText) {
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = submitBtn.dataset.originalText;
                            }
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection