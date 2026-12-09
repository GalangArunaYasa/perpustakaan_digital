@extends('layouts.petugas')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit Peminjaman</h4>
        <a href="{{ route('petugas.pinjam.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('petugas.pinjam.update', $peminjaman) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header fw-semibold">Anggota</div>
                    <div class="card-body">
                        <div class="fw-semibold">{{ $peminjaman->member->nama }}</div>
                        <small class="text-muted">{{ $peminjaman->member->kode_member }}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header fw-semibold">Detail Peminjaman</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Pinjam</label>
                                <input type="date" class="form-control" disabled
                                       value="{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->toDateString() }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jatuh Tempo</label>
                                <input type="date" name="jatuh_tempo" class="form-control" required
                                       value="{{ old('jatuh_tempo', \Carbon\Carbon::parse($peminjaman->jatuh_tempo)->toDateString()) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control" maxlength="255"
                                       value="{{ old('keterangan', $peminjaman->keterangan) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header fw-semibold">Buku yang Dipinjam</div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Judul</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($peminjaman->details as $detail)
                                <tr>
                                    <td>{{ $detail->exemplar->kode }}</td>
                                    <td>{{ $detail->exemplar->buku->judul }}</td>
                                    <td>
                                        @if ($detail->tanggal_kembali)
                                            <span class="badge bg-success">
                                                Kembali {{ \Carbon\Carbon::parse($detail->tanggal_kembali)->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">Dipinjam</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 text-end">
            <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection