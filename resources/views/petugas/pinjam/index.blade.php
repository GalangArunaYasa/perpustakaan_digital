@extends('layouts.petugas') 

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Peminjaman Buku</h4>
        <a href="{{ route('petugas.pinjam.create') }}" class="btn btn-primary " aria-disabled="false">
            + Peminjaman Baru
        </a>
    </div>

    {{-- Filter & pencarian --}}
    <form method="GET" action="{{ route('petugas.pinjam.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control" placeholder="Cari nama / kode anggota...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="dipinjam" @selected(request('status') === 'dipinjam')>Sedang dipinjam</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Sudah kembali</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-outline-primary flex-fill">Cari</button>
                <a href="{{ route('petugas.pinjam.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    {{-- Tabel peminjaman --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Anggota</th>
                        <th>Buku (Kode Exemplar)</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($peminjaman as $item)
                    @php
                        $belumKembali = $item->details->whereNull('tanggal_kembali')->count();
                        $terlambat = $belumKembali > 0 && now()->gt($item->jatuh_tempo);
                    @endphp
                    <tr>
                        <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->member->nama }}</div>
                            <small class="text-muted">{{ $item->member->kode_member }}</small>
                        </td>
                        <td>
                            @foreach ($item->details as $detail)
                                <div>
                                    {{ $detail->exemplar->buku->judul }}
                                    <small class="text-muted">({{ $detail->exemplar->kode }})</small>
                                </div>
                            @endforeach
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->jatuh_tempo)->format('d M Y') }}</td>
                        <td>
                            @if ($belumKembali === 0)
                                <span class="badge bg-success">Selesai</span>
                            @elseif ($terlambat)
                                <span class="badge bg-danger">Terlambat</span>
                            @else
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $peminjaman->links() }}
        </div>
    </div>
</div>
@endsection