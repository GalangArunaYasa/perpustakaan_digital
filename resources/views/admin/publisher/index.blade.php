@extends('layouts.admin')

@section('title', 'Kelola Penerbit')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-semibold">Kelola Penerbit</h5>
                <small class="text-muted">Total: <span id="totalPublishers">{{ $publishers->count() }}</span>
                    penerbit</small>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <div class="input-group input-group-sm" style="width: 240px;">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchPublisher" class="form-control" placeholder="Cari nama, email, alamat...">
                </div>

                <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal"
                    data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Penerbit
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="text-center py-3" style="width: 60px;">No</th>
                            <th class="py-3">Nama Penerbit</th>
                            <th class="py-3">Kontak</th>
                            <th class="py-3">Alamat</th>
                            <th class="text-center py-3" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="publisherTableBody">
                        @forelse ($publishers as $publisher)
                            <tr class="publisher-row">
                                <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $publisher->nama_penerbit }}</div>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="bi bi-envelope text-muted me-1"></i>{{ $publisher->email ?? '-' }}
                                    </div>
                                    <div class="small text-muted text-nowrap">
                                        <i class="bi bi-telephone me-1"></i>{{ $publisher->telepon ?? '-' }}
                                    </div>
                                </td>
                                <td class="small text-muted" style="max-width: 280px;">
                                    {{ $publisher->alamat ?? '-' }}
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $publisher->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <form action="{{ route('admin.publisher.destroy', $publisher->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus penerbit ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Belum ada data penerbit.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResult" class="d-none">
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-search fs-2 d-block mb-2"></i>
                                Data penerbit tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    @php $tambahErr = old('_form') === 'tambah'; @endphp
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.publisher.store') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="_form" value="tambah">

                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="modalTambahLabel">
                        Tambah Penerbit
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="nama_penerbit" class="form-label">Nama Penerbit</label>
                            <input type="text" name="nama_penerbit" id="nama_penerbit"
                                class="form-control {{ $tambahErr && $errors->has('nama_penerbit') ? 'is-invalid' : '' }}"
                                value="{{ $tambahErr ? old('nama_penerbit') : '' }}" placeholder="Masukkan nama penerbit">
                            @if ($tambahErr)
                                @error('nama_penerbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email"
                                class="form-control {{ $tambahErr && $errors->has('email') ? 'is-invalid' : '' }}"
                                value="{{ $tambahErr ? old('email') : '' }}" placeholder="email@contoh.com">
                            @if ($tambahErr)
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="number" name="telepon" id="telepon"
                                class="form-control {{ $tambahErr && $errors->has('telepon') ? 'is-invalid' : '' }}"
                                value="{{ $tambahErr ? old('telepon') : '' }}" placeholder="08xxxxxxxxxx">
                            @if ($tambahErr)
                                @error('telepon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" rows="3"
                                class="form-control {{ $tambahErr && $errors->has('alamat') ? 'is-invalid' : '' }}"
                                placeholder="Masukkan alamat penerbit">{{ $tambahErr ? old('alamat') : '' }}</textarea>
                            @if ($tambahErr)
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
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
        @php $editErr = old('_form') === 'edit-' . $publisher->id; @endphp
        <div class="modal fade" id="modalEdit{{ $publisher->id }}" tabindex="-1"
            aria-labelledby="modalEditLabel{{ $publisher->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.publisher.update', $publisher->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="edit-{{ $publisher->id }}">

                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="modalEditLabel{{ $publisher->id }}">
                            Edit Penerbit
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="nama_penerbit{{ $publisher->id }}" class="form-label">Nama Penerbit</label>
                                <input type="text" name="nama_penerbit" id="nama_penerbit{{ $publisher->id }}"
                                    class="form-control {{ $editErr && $errors->has('nama_penerbit') ? 'is-invalid' : '' }}"
                                    value="{{ $editErr ? old('nama_penerbit') : $publisher->nama_penerbit }}"
                                    placeholder="Masukkan nama penerbit">
                                @if ($editErr)
                                    @error('nama_penerbit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="email{{ $publisher->id }}" class="form-label">Email</label>
                                <input type="email" name="email" id="email{{ $publisher->id }}"
                                    class="form-control {{ $editErr && $errors->has('email') ? 'is-invalid' : '' }}"
                                    value="{{ $editErr ? old('email') : $publisher->email }}" placeholder="email@contoh.com">
                                @if ($editErr)
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="telepon{{ $publisher->id }}" class="form-label">Telepon</label>
                                <input type="number" name="telepon" id="telepon{{ $publisher->id }}"
                                    class="form-control {{ $editErr && $errors->has('telepon') ? 'is-invalid' : '' }}"
                                    value="{{ $editErr ? old('telepon') : $publisher->telepon }}" placeholder="08xxxxxxxxxx">
                                @if ($editErr)
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="col-12">
                                <label for="alamat{{ $publisher->id }}" class="form-label">Alamat</label>
                                <textarea name="alamat" id="alamat{{ $publisher->id }}" rows="3"
                                    class="form-control {{ $editErr && $errors->has('alamat') ? 'is-invalid' : '' }}"
                                    placeholder="Masukkan alamat penerbit">{{ $editErr ? old('alamat') : $publisher->alamat }}</textarea>
                                @if ($editErr)
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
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
        <script src="{{ asset('js/publisher.js') }}"></script>

        @if ($errors->any() && old('_form'))
            @php
                $openModal = old('_form') === 'tambah'
                    ? 'modalTambah'
                    : 'modalEdit' . \Illuminate\Support\Str::after(old('_form'), 'edit-');
            @endphp
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const el = document.getElementById('{{ $openModal }}');
                    if (el) new bootstrap.Modal(el).show();
                });
            </script>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('searchPublisher');
                const rows = document.querySelectorAll('.publisher-row');
                const noResultRow = document.getElementById('noSearchResult');

                if (!searchInput || !rows.length) return;

                searchInput.addEventListener('input', function () {
                    const keyword = this.value.toLowerCase().trim();
                    let visibleCount = 0;

                    rows.forEach(function (row) {
                        const text = row.textContent.toLowerCase();
                        const isMatch = text.includes(keyword);
                        row.classList.toggle('d-none', !isMatch);
                        if (isMatch) visibleCount++;
                    });

                    if (noResultRow) {
                        noResultRow.classList.toggle('d-none', visibleCount > 0);
                    }
                });
            });
        </script>
    @endpush
@endsection