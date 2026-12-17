@extends('layouts.app')

@section('title', 'Kelola Penerbit')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">Kelola Penerbit</h5>

            <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah Penerbit
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="publisherTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="text-center py-3" style="width: 60px;">No</th>
                            <th class="py-3">Nama Penerbit</th>
                            <th class="py-3">Kontak</th>
                            <th class="py-3">Alamat</th>
                            <th class="text-center py-3" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($publishers as $publisher)
                            @php
                                $telpTampil = $publisher->telepon;
                                if ($telpTampil && !str_starts_with($telpTampil, '62') && !str_starts_with($telpTampil, '+62')) {
                                    $telpTampil = '+62 ' . ltrim($telpTampil, '0');
                                }
                            @endphp
                            <tr>
                                <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $publisher->nama_penerbit }}</div>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="bi bi-envelope text-muted me-1"></i>{{ $publisher->email ?? '-' }}
                                    </div>
                                    <div class="small text-muted text-nowrap">
                                        <i class="bi bi-telephone me-1"></i>{{ $telpTampil ?? '-' }}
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
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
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
    @php $tambahErr = old('_form') === 'tambah'; @endphp
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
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
                            <label for="nama_penerbit" class="form-label">Nama Penerbit<span
                                    class="text-danger">*</span></label>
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
                            <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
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
                            @include('components.phone-input', [
                                'id' => 'telepon_tambah',
                                'name' => 'telepon',
                                'codeName' => 'kode_negara',
                                'label' => 'Telepon',
                                'value' => $tambahErr ? old('telepon') : '',
                                'selectedCode' => $tambahErr ? old('kode_negara', '+62') : '+62',
                                'hasError' => $tambahErr && $errors->has('telepon'),
                                'errorMessage' => $tambahErr ? $errors->first('telepon') : null,
                            ])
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
            <div class="modal-dialog modal-lg modal-dialog-centered">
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
                                    value="{{ $editErr ? old('email') : $publisher->email }}"
                                    placeholder="email@contoh.com">
                                @if ($editErr)
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="col-md-6">
                                @include('components.phone-input', [
                                    'id' => 'telepon' . $publisher->id,
                                    'name' => 'telepon',
                                    'codeName' => 'kode_negara',
                                    'label' => 'Telepon',
                                    'value' => $editErr ? old('telepon') : $publisher->telepon,
                                    'selectedCode' => $editErr ? old('kode_negara', '+62') : '+62',
                                    'hasError' => $editErr && $errors->has('telepon'),
                                    'errorMessage' => $editErr ? $errors->first('telepon') : null,
                                ])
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
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                $('#publisherTable').DataTable({
                    order: [],
                    columnDefs: [
                        { orderable: false, targets: [0, 4] }
                    ],
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ penerbit',
                        infoEmpty: 'Menampilkan 0 penerbit',
                        infoFiltered: '(difilter dari _MAX_ total penerbit)',
                        zeroRecords: 'Data penerbit tidak ditemukan.',
                        emptyTable: 'Belum ada data penerbit.',
                    }
                });

                @if ($errors->any() && old('_form'))
                    @php
                        $openModal = old('_form') === 'tambah'
                            ? 'modalTambah'
                            : 'modalEdit' . \Illuminate\Support\Str::after(old('_form'), 'edit-');
                    @endphp
                    const modalEl = document.getElementById('{{ $openModal }}');
                    if (modalEl) new bootstrap.Modal(modalEl).show();
                @endif
            });
        </script>
    @endpush
@endsection