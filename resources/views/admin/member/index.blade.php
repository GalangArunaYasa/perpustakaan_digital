@extends('layouts.app')

@section('title', 'Daftar Member')

@section('header-actions')

@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                        <div>
                            <h6 class="mb-0 fw-semibold">Daftar Member</h6>
                            <small class="text-muted">Kelola data akun member yang terdaftar</small>
                        </div>
                        <div>
                            <a href="{{ route('admin.member.create') }}" class="btn btn-primary btn-sm px-3">
                                <i class="bi bi-plus-lg me-1"></i>
                                Tambah
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 60px;">No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Alamat Email</th>
                                    <th>Terdaftar</th>
                                    <th class="text-center pe-4" style="width: 180px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($members as $index => $member)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                        <td class="fw-medium">{{ $member->name }}</td>
                                        <td>{{ $member->email }}</td>
                                        <td class="text-muted small">
                                            {{ optional($member->created_at)->format('d M Y') ?? '-' }}
                                        </td>
                                        <td class="text-center pe-4 text-nowrap">
                                            <a href="{{ route('admin.member.edit', $member->id) }}"
                                                class="btn btn-outline-warning btn-sm" title="Edit">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>

                                            <form action="{{ route('admin.member.destroy', $member->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus member ini?')">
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
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-people fs-3 d-block mb-2"></i>
                                            Belum ada data member.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection