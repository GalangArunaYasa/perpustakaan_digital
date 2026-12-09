@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kelola Penulis</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Penulis
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0" id="tableAuthor">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode Penulis</th>
                            <th>Nama Penulis</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($authors as $author)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    @php
                                        $namaDepan = strtoupper(
                                            substr($author->nama_penulis, 0, 4)
                                        );

                                        $angka = str_pad(
                                            ($author->id % 90) + 10,
                                            2,
                                            '0',
                                            STR_PAD_LEFT
                                        );

                                        $kode = $namaDepan . '-' . $angka . '-' .
                                            str_pad($author->id, 5, '0', STR_PAD_LEFT);
                                    @endphp

                                    <span class="badge bg-primary">
                                        {{ $kode }}
                                    </span>
                                </td>
                                <td>{{ $author->nama_penulis }}</td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $author->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.author.destroy', $author->id) }}" method="POST"
                                        class="d-inline form-delete js-prevent-spam"
                                        data-label="author {{ $author->nama_penulis }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
                @if ($authors->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Belum ada data Penulis.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.author.store') }}" method="POST" class="modal-content js-prevent-spam">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Penulis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="nama_penulis" class="form-label">Nama Penulis</label>
                    <input type="text" name="nama_penulis" id="nama_penulis" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    @foreach ($authors as $author)
        <div class="modal fade" id="modalEdit{{ $author->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $author->id }}"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.author.update', $author->id) }}" method="POST"
                    class="modal-content js-prevent-spam">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLabel{{ $author->id }}">Edit Penulis</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label for="nama_penulis{{ $author->id }}" class="form-label">Nama Penulis</label>
                        <input type="text" name="nama_penulis" id="nama_penulis{{ $author->id }}" class="form-control"
                            value="{{ $author->nama_penulis }}" required>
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
                    lengthMenu: [5, 10, 25, 50, 100],
                    ordering: true,
                    searching: true
                });

                // Cegah spam submit pada form tambah, edit, dan hapus
                document.querySelectorAll('form.js-prevent-spam').forEach(function (form) {
                    form.addEventListener('submit', function (e) {
                        if (!form.checkValidity()) {
                            return;
                        }

                        if (form.dataset.submitted === 'true') {
                            e.preventDefault();
                            return;
                        }

                        form.dataset.submitted = 'true';

                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                            submitBtn.innerHTML = 'Memproses...';

                            setTimeout(function () {
                                submitBtn.disabled = true;
                            }, 0);
                        }
                    });
                });

                // Reset status tombol jika modal ditutup tanpa sempat terkirim
                document.querySelectorAll('.modal').forEach(function (modalEl) {
                    modalEl.addEventListener('hidden.bs.modal', function () {
                        const form = modalEl.querySelector('form.js-prevent-spam');
                        if (!form) return;

                        form.dataset.submitted = 'false';
                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn && submitBtn.dataset.originalHtml) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = submitBtn.dataset.originalHtml;
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection