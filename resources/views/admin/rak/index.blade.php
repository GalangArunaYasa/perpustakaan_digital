@extends('layouts.app')

@section('title', 'Kelola Rak Buku')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kelola Rak Buku</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Rak
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0" id="tabelRak">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode Rak</th>
                            <th>Nama Rak</th>
                            <th>Lokasi Rak</th>
                            <th>Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($raks as $r)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $r->kode_rak }}</td>
                                <td>{{ $r->nama_rak }}</td>
                                <td>{{ $r->lokasi_rak ?? '-' }}</td>
                                <td>{{ $r->keterangan ?? '-' }}</td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $r->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <form action="{{ route('admin.rak.destroy', $r->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>orm>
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
            <form action="{{ route('admin.rak.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Rak</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_rak" class="form-label">Nama Rak</label>
                        <input type="text" name="nama_rak" id="nama_rak" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                        <input type="text" name="lokasi_rak" id="lokasi_rak" class="form-control"
                            placeholder="Contoh: Lantai 1, Sebelah Kiri">
                    </div>
                    <div class="mb-0">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
                    </div>
                    <small class="text-muted d-block mt-3">Kode rak dibuat otomatis.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit (satu per baris, tanpa JavaScript tambahan) --}}
    @foreach ($raks as $rak)
        <div class="modal fade" id="modalEdit{{ $rak->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $rak->id }}"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.rak.update', $rak->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLabel{{ $rak->id }}">Edit Rak</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Kode Rak</label>
                            <input type="text" class="form-control" value="{{ $rak->kode_rak }}" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label for="nama_rak{{ $rak->id }}" class="form-label">Nama Rak</label>
                            <input type="text" name="nama_rak" id="nama_rak{{ $rak->id }}" class="form-control"
                                value="{{ old('nama_rak', $rak->nama_rak) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi_rak{{ $rak->id }}" class="form-label">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak" id="lokasi_rak{{ $rak->id }}" class="form-control"
                                value="{{ old('lokasi_rak', $rak->lokasi_rak) }}">
                        </div>
                        <div class="mb-0">
                            <label for="keterangan{{ $rak->id }}" class="form-label">Keterangan</label>
                            <textarea name="keterangan" id="keterangan{{ $rak->id }}" class="form-control"
                                rows="3">{{ old('keterangan', $rak->keterangan) }}</textarea>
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
                $('#tabelRak').DataTable({
                    pageLength: 10,
                    lengthMenu: [5, 10, 25, 50, 100],
                    ordering: true,
                    searching: true,
                    columnDefs: [
                        { orderable: false, targets: 5 }
                    ],
                    language: {
                        emptyTable: 'Belum ada data rak.'
                    }
                });
            });
        </script>
    @endpush
@endsection