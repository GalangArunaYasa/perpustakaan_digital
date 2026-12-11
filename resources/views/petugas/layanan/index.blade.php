@extends('layouts.petugas')

@section('content')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h4 class="mb-1">Peminjaman Buku</h4>
            <p class="text-muted mb-0">Catat peminjaman baru dalam 3 langkah singkat.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ====== FORM PEMINJAMAN BARU ====== --}}
        <form method="POST" action="#" id="form-pinjam"
            data-url-member="#"
            data-url-exemplar="#"
            data-max-buku="5" novalidate>
            @csrf
            <input type="hidden" name="member_id" id="member_id" value="{{ old('member_id') }}">

            <div class="row g-4 mb-4">
                {{-- Kolom kiri: langkah-langkah --}}
                <div class="col-lg-8">

                    {{-- Langkah 1: Anggota --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <span class="badge rounded-pill text-bg-primary me-2">1</span>
                                <h6 class="mb-0">Pilih Anggota</h6>
                            </div>

                            <div id="member-search-wrap" class="position-relative">
                                <input type="text" id="member-search" class="form-control form-control-lg"
                                    placeholder="Ketik nama atau kode anggota..." autocomplete="off">
                                <div id="member-results" class="list-group position-absolute w-100 shadow-sm d-none"
                                    style="z-index:1050; max-height:260px; overflow-y:auto;"></div>
                            </div>

                            <div id="member-selected" class="d-none">
                                <div class="d-flex justify-content-between align-items-center border rounded p-3 bg-light">
                                    <div>
                                        <div class="fw-semibold" id="member-selected-nama"></div>
                                        <small class="text-muted" id="member-selected-kode"></small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="member-clear">
                                        Ganti
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Langkah 2: Buku --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge rounded-pill text-bg-primary me-2">2</span>
                                    <h6 class="mb-0">Tambah Buku</h6>
                                </div>
                                <small class="text-muted"><span id="buku-count">0</span> / <span id="buku-max">5</span> buku</small>
                            </div>

                            <div class="position-relative mb-3">
                                <input type="text" id="exemplar-search" class="form-control form-control-lg"
                                    placeholder="Cari judul buku atau kode exemplar..." autocomplete="off">
                                <div id="exemplar-results" class="list-group position-absolute w-100 shadow-sm d-none"
                                    style="z-index:1050; max-height:260px; overflow-y:auto;"></div>
                            </div>

                            <div id="exemplar-list" class="list-group"></div>
                            <div id="exemplar-empty" class="text-center text-muted border rounded py-4">
                                Belum ada buku dipilih. Cari dan klik buku untuk menambahkan.
                            </div>
                        </div>
                    </div>

                    {{-- Langkah 3: Tanggal --}}
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <span class="badge rounded-pill text-bg-primary me-2">3</span>
                                <h6 class="mb-0">Atur Tanggal</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control"
                                        value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="jatuh_tempo" class="form-label">Jatuh Tempo</label>
                                    <input type="date" name="jatuh_tempo" id="jatuh_tempo" class="form-control"
                                        value="{{ old('jatuh_tempo', now()->addDays(7)->toDateString()) }}" required>
                                </div>
                                <div class="col-12">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Durasi cepat">
                                        <button type="button" class="btn btn-outline-secondary btn-durasi" data-hari="7">7 hari</button>
                                        <button type="button" class="btn btn-outline-secondary btn-durasi" data-hari="14">14 hari</button>
                                        <button type="button" class="btn btn-outline-secondary btn-durasi" data-hari="21">21 hari</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom kanan: ringkasan --}}
                <div class="col-lg-4">
                    <div class="card sticky-top" style="top:1rem;">
                        <div class="card-header fw-semibold">Ringkasan</div>
                        <div class="card-body">
                            <dl class="mb-3">
                                <dt class="text-muted small">Anggota</dt>
                                <dd id="sum-member" class="mb-2">-</dd>
                                <dt class="text-muted small">Jumlah Buku</dt>
                                <dd id="sum-buku" class="mb-2">0 buku</dd>
                                <dt class="text-muted small">Periode</dt>
                                <dd id="sum-periode" class="mb-0">-</dd>
                            </dl>

                            <div id="form-hint" class="alert alert-warning py-2 small">
                                Pilih anggota dan minimal 1 buku.
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg" id="btn-simpan" disabled>
                                    Simpan Peminjaman
                                </button>
                                <button type="button" class="btn btn-light border" id="btn-reset">Kosongkan Form</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        {{-- ====== DAFTAR PEMINJAMAN ====== --}}
        <div class="card">
            <div class="card-header bg-white">
                <form method="GET" action="#" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="Cari nama / kode anggota...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua status</option>
                            <option value="dipinjam" @selected(request('status') === 'dipinjam')>Sedang dipinjam</option>
                            <option value="selesai" @selected(request('status') === 'selesai')>Sudah kembali</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary flex-fill">Cari</button>
                        <a href="#" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>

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
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/petugas/layanan-index.js') }}"></script>
@endpush