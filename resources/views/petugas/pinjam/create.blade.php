@extends('layouts.petugas')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Peminjaman Baru</h4>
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

    <form id="form-pinjam" method="POST" action="{{ route('petugas.pinjam.store') }}"
          data-url-member="{{ route('petugas.pinjam.cari-member') }}"
          data-url-exemplar="{{ route('petugas.pinjam.cari-exemplar') }}"
          data-maks-buku="{{ $maksBuku }}">
        @csrf

        <div class="row g-3">
            {{-- Anggota --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header fw-semibold">1. Anggota</div>
                    <div class="card-body">
                        <input type="hidden" name="member_id" id="member_id" value="{{ old('member_id') }}">

                        <div class="position-relative">
                            <input type="text" id="cari-member" class="form-control"
                                   placeholder="Ketik nama / kode anggota..." autocomplete="off">
                            <div id="hasil-member" class="list-group position-absolute w-100 shadow-sm"
                                 style="z-index: 10;"></div>
                        </div>

                        <div id="member-terpilih" class="alert alert-info mt-3 d-none mb-0">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold" id="member-nama"></div>
                                    <small id="member-kode"></small>
                                </div>
                                <button type="button" id="ganti-member" class="btn btn-sm btn-link p-0">Ganti</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail --}}
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header fw-semibold">2. Detail Peminjaman</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control"
                                       value="{{ old('tanggal_pinjam', $tglPinjam) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_jatuh_tempo" class="form-label">Jatuh Tempo</label>
                                <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" class="form-control"
                                       value="{{ old('tanggal_jatuh_tempo', $jatuhTempo) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Buku --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header fw-semibold">
                        3. Buku <small class="text-muted">(maks. {{ $maksBuku }})</small>
                    </div>
                    <div class="card-body">
                        <div class="input-group mb-3" style="max-width: 480px;">
                            <input type="text" id="kode-exemplar" class="form-control"
                                   placeholder="Scan / ketik kode exemplar lalu Enter">
                            <button type="button" id="tambah-exemplar" class="btn btn-primary">Tambah</button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm align-middle" id="tabel-buku">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Judul</th>
                                        <th style="width: 80px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="baris-kosong">
                                        <td colspan="3" class="text-center text-muted">Belum ada buku ditambahkan.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 text-end">
            <button type="submit" class="btn btn-success px-4">Simpan Peminjaman</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/petugas/pinjam-create.js') }}"></script>
@endpush