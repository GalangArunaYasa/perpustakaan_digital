@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <h4 class="mb-1">Manajemen Anggota</h4>
                <p class="text-muted mb-0">Kelola data anggota dan status keanggotaan.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('petugas.denda.index') }}" class="btn btn-outline-primary">Data Denda</a>
                <a href="{{ route('petugas.member.create') }}" class="btn btn-primary">Tambah Anggota</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Anggota</div>
                        <h4 class="mb-0 mt-1">{{ $totalAnggota ?? 0 }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Anggota Aktif</div>
                        <h4 class="mb-0 mt-1">{{ $anggotaAktif ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select filter-status" data-table="#table-member" data-column="4">
                            <option value="">Semua status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                            <option value="diblokir">Diblokir</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="table-member" class="table table-hover align-middle w-100 datatable"
                        data-empty="Belum ada data anggota.">
                        <thead class="table-light">
                            <tr>
                                <th class="no-sort">#</th>
                                <th>Kode</th>
                                <th>Nama Anggota</th>
                                <th>Kontak</th>
                                <th>Status</th>
                                <th class="text-end no-sort">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($members as $member)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $member->kode_anggota ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $member->name }}</td>
                                    <td>{{ $member->email ?? '-' }}</td>
                                    <td data-search="{{ $member->status }}">
                                        <span class="badge text-bg-secondary">{{ $member->status ?? '-' }}</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary" title="Detail"
                                            data-bs-toggle="modal" data-bs-target="#modal-detail-anggota"
                                            data-kode="{{ $member->kode_anggota ?? '-' }}"
                                            data-nama="{{ $member->name }}" data-kontak="{{ $member->email ?? '-' }}"
                                            data-status="{{ $member->status ?? '-' }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('petugas.member.edit', $member->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('petugas.member.destroy', $member->id) }}" method="POST"
                                            class="d-inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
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
    </div>

    <div class="modal fade" id="modal-detail-anggota" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title mb-0">Detail Anggota</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted small">Kode</dt>
                        <dd class="col-sm-8" id="detail-kode">-</dd>
                        <dt class="col-sm-4 text-muted small">Nama</dt>
                        <dd class="col-sm-8" id="detail-nama">-</dd>
                        <dt class="col-sm-4 text-muted small">Kontak</dt>
                        <dd class="col-sm-8" id="detail-kontak">-</dd>
                        <dt class="col-sm-4 text-muted small">Status</dt>
                        <dd class="col-sm-8 mb-0" id="detail-status">-</dd>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('js/petugas-datatable.js') }}"></script>
@endpush