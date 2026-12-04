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
            <h5 class="mb-0">Kelola Penerbit</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Penerbit
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0" id="tablePublish">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">No</th>
                            <th>Nama Penerbit</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($publishers as $c)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $c->nama_penerbit }}</td>
                                <td class="text-nowrap">{{ $c->telepon ?? '-' }}</td>
                                <td>{{ $c->email ?? '-' }}</td>
                                <td>{{ $c->alamat ?? '-' }}</td>

                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $c->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.publisher.destroy', $c->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus penerbit ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data penerbit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.publisher.store') }}" method="POST" class="modal-content">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="modalTambahLabel">
                        Tambah Penerbit
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-12">
                            <label for="nama_penerbit" class="form-label">
                                Nama Penerbit
                            </label>
                            <input type="text" name="nama_penerbit" id="nama_penerbit" class="form-control"
                                placeholder="Masukkan nama penerbit" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                Email
                            </label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="email@contoh.com"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="telepon" class="form-label">
                                Telepon
                            </label>
                            <input type="tel" name="telepon" id="telepon" class="form-control" placeholder="08xxxxxxxxxx"
                                required>
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label">
                                Alamat
                            </label>
                            <textarea name="alamat" id="alamat" rows="3" class="form-control"
                                placeholder="Masukkan alamat penerbit">{{ old('alamat') }}</textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- Modal Edit --}}
    @foreach ($publishers as $publisher)
        <div class="modal fade" id="modalEdit{{ $publisher->id }}" tabindex="-1"
            aria-labelledby="modalEditLabel{{ $publisher->id }}" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.publisher.update', $publisher->id) }}" method="POST" class="modal-content">

                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="modalEditLabel{{ $publisher->id }}">
                            Edit Penerbit
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            {{-- Nama Penerbit --}}
                            <div class="col-12">
                                <label for="nama_penerbit{{ $publisher->id }}" class="form-label">
                                    Nama Penerbit
                                </label>

                                <input type="text" name="nama_penerbit" id="nama_penerbit{{ $publisher->id }}"
                                    class="form-control" value="{{ old('nama_penerbit', $publisher->nama_penerbit) }}"
                                    placeholder="Masukkan nama penerbit" required>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label for="email{{ $publisher->id }}" class="form-label">
                                    Email
                                </label>

                                <input type="email" name="email" id="email{{ $publisher->id }}" class="form-control"
                                    value="{{ old('email', $publisher->email) }}" placeholder="email@contoh.com" required>
                            </div>

                            {{-- Telepon --}}
                            <div class="col-md-6">
                                <label for="telepon{{ $publisher->id }}" class="form-label">
                                    Telepon
                                </label>

                                <input type="tel" name="telepon" id="telepon{{ $publisher->id }}" class="form-control"
                                    value="{{ old('telepon', $publisher->telepon) }}" placeholder="08xxxxxxxxxx" required>
                            </div>

                            {{-- Alamat --}}
                            <div class="col-12">
                                <label for="alamat{{ $publisher->id }}" class="form-label">
                                    Alamat
                                </label>

                                <textarea name="alamat" id="alamat{{ $publisher->id }}" rows="3" class="form-control"
                                    placeholder="Masukkan alamat penerbit">{{ old('alamat', $publisher->alamat) }}</textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary px-4">
                            Update
                        </button>
                    </div>

                </form>
            </div>
        </div>
    @endforeach
    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#tablePublish').DataTable({
                    pageLength: 10,
                    lengthMenu: [5, 10, 25, 50, 100],
                    ordering: true,
                    searching: true,
                   
                });
            });
        </script>
    @endpush
@endsection