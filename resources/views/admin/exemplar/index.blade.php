@extends('layouts.admin')

@section('title', 'Kelola Salinan Buku')

@php
    $statusOptions = [
        'tersedia' => 'Tersedia',
        'dipinjam' => 'Dipinjam',
        'diperbaiki' => 'Diperbaiki',
        'hilang' => 'Hilang',
    ];
    $kondisiOptions = [
        'baik' => 'Baik',
        'rusak' => 'Rusak',
    ];
    $statusBadge = [
        'tersedia' => 'success',
        'dipinjam' => 'warning',
        'diperbaiki' => 'info',
        'hilang' => 'danger',
    ];
    $kondisiBadge = [
        'baik' => 'success',
        'rusak' => 'danger',
    ];
@endphp

@section('content')
    {{-- Header halaman --}}
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4 class="fw-bold mb-0">Kelola Salinan Buku</h4>
            <small class="text-muted">Daftar salinan fisik buku beserta rak, status, dan kondisinya.</small>
        </div>
        <a href="{{ route('admin.exemplar.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Salinan
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                    style="width:40px;height:40px;background:#e8f0fe;color:#0d6efd;font-size:1.1rem;">
                    <i class="bi bi-collection"></i>
                </div>
                <div>
                    <div class="fw-semibold">Data Salinan</div>
                    <small class="text-muted">Total {{ $exemplars->count() }} salinan terdaftar.</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelExemplar" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode Salinan</th>
                            <th>Judul Buku</th>
                            <th>Rak</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Kondisi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($exemplars as $e)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">
                                        {{ $e->kode_salinan }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $e->book->judul ?? '-' }}</td>
                                <td>
                                    @if ($e->rak)
                                        <i class="bi bi-bookshelf text-muted me-1"></i>
                                        {{ $e->rak->kode_rak }} - {{ $e->rak->nama_rak }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-{{ $statusBadge[$e->status] ?? 'secondary' }}">
                                        {{ $statusOptions[$e->status] ?? ucfirst($e->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge rounded-pill bg-{{ $kondisiBadge[$e->kondisi_buku] ?? 'secondary' }}">
                                        {{ $kondisiOptions[$e->kondisi_buku] ?? ($e->kondisi_buku ?? '-') }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('admin.exemplar.edit', $e->id) }}"
                                        class="btn btn-outline-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.exemplar.destroy', $e->id) }}" method="POST"
                                        class="d-inline form-delete" data-label="Salinan {{ $e->kode_salinan }}">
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
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#tabelExemplar').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [[0, 'asc']],
                columnDefs: [
                    { orderable: false, searchable: false, targets: [0, 6] }
                ],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Data salinan tidak ditemukan',
                    emptyTable: 'Belum ada data salinan buku.',
                }
            });
        });
    </script>
@endpush