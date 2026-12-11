@extends('layouts.petugas')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <h4 class="mb-1">Manajemen Anggota &amp; Denda</h4>
                <p class="text-muted mb-0">Kelola data anggota, status keanggotaan, dan penyelesaian denda keterlambatan.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-aturan-denda">
                    Aturan Denda
                </button>
                <button type="button" class="btn btn-primary">
                    Tambah Anggota
                </button>
            </div>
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

        {{-- ====== RINGKASAN ====== --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Anggota</div>
                        <h4 class="mb-0 mt-1">{{ $totalAnggota ?? 0 }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Anggota Aktif</div>
                        <h4 class="mb-0 mt-1">{{ $anggotaAktif ?? 0 }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Tunggakan Denda</div>
                        <h4 class="mb-0 mt-1">{{ $jumlahTunggakan ?? 0 }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Denda Belum Lunas</div>
                        <h4 class="mb-0 mt-1">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- ====== NAVIGASI TAB ====== --}}
        <ul class="nav nav-tabs mb-3" id="manajemenTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-anggota-btn" data-bs-toggle="tab" data-bs-target="#pane-anggota"
                    type="button" role="tab">
                    Daftar Anggota
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-denda-btn" data-bs-toggle="tab" data-bs-target="#pane-denda"
                    type="button" role="tab">
                    Data Denda
                </button>
            </li>
        </ul>

        <div class="tab-content" id="manajemenTabContent">

            {{-- TAB 1: DAFTAR ANGGOTA --}}
            <div class="tab-pane fade show active" id="pane-anggota" role="tabpanel">
                <div class="card">
                    <div class="card-header bg-white">
                        <form method="GET" action="#" class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <input type="text" name="q_anggota" value="{{ request('q_anggota') }}" class="form-control"
                                    placeholder="Cari nama, kode anggota, atau email...">
                            </div>
                            <div class="col-md-3">
                                <select name="status_anggota" class="form-select" onchange="this.form.submit()">
                                    <option value="">Semua status</option>
                                    <option value="aktif" @selected(request('status_anggota') === 'aktif')>Aktif</option>
                                    <option value="nonaktif" @selected(request('status_anggota') === 'nonaktif')>Nonaktif</option>
                                    <option value="diblokir" @selected(request('status_anggota') === 'diblokir')>Diblokir</option>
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
                                    <th>Kode</th>
                                    <th>Nama Anggota</th>
                                    <th>Kontak</th>
                                    <th>Pinjaman Aktif</th>
                                    <th>Tanggungan Denda</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($anggota ?? [] as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">{{ $item->kode }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $item->nama }}</div>
                                            <small class="text-muted">{{ $item->nomor_induk ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <div>{{ $item->email ?? '-' }}</div>
                                            <small class="text-muted">{{ $item->telepon ?? '-' }}</small>
                                        </td>
                                        <td>{{ $item->pinjaman_aktif_count ?? 0 }} buku</td>
                                        <td>Rp {{ number_format($item->total_denda ?? 0, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge text-bg-secondary">{{ $item->status ?? '-' }}</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-secondary"
                                                    data-bs-toggle="modal" data-bs-target="#modal-detail-anggota">
                                                    Detail
                                                </button>
                                                <button type="button" class="btn btn-outline-primary"
                                                    data-bs-toggle="modal" data-bs-target="#modal-edit-anggota">
                                                    Edit
                                                </button>
                                                <form method="POST" action="#" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-5">
                                            Belum ada data anggota.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB 2: DATA DENDA --}}
            <div class="tab-pane fade" id="pane-denda" role="tabpanel">
                <div class="card">
                    <div class="card-header bg-white">
                        <form method="GET" action="#" class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <input type="text" name="q_denda" value="{{ request('q_denda') }}" class="form-control"
                                    placeholder="Cari kode transaksi, nama anggota, atau judul buku...">
                            </div>
                            <div class="col-md-3">
                                <select name="status_denda" class="form-select" onchange="this.form.submit()">
                                    <option value="">Semua status denda</option>
                                    <option value="belum_lunas" @selected(request('status_denda') === 'belum_lunas')>Belum lunas</option>
                                    <option value="lunas" @selected(request('status_denda') === 'lunas')>Lunas</option>
                                    <option value="dibebaskan" @selected(request('status_denda') === 'dibebaskan')>Dibebaskan</option>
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
                                    <th>Kode Transaksi</th>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Terlambat</th>
                                    <th>Nominal Denda</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($denda ?? [] as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">{{ $item->kode_transaksi ?? '-' }}</td>
                                        <td>{{ $item->nama_anggota ?? '-' }}</td>
                                        <td>{{ $item->judul_buku ?? '-' }}</td>
                                        <td>{{ $item->hari_terlambat ?? 0 }} hari</td>
                                        <td>Rp {{ number_format($item->nominal ?? 0, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge text-bg-secondary">{{ $item->status ?? '-' }}</span>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal" data-bs-target="#modal-bayar-denda">
                                                Proses Denda
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-5">
                                            Belum ada data denda.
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

    {{-- ====== MODAL DETAIL ANGGOTA ====== --}}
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

    {{-- ====== MODAL PROSES DENDA ====== --}}
    <div class="modal fade" id="modal-bayar-denda" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="#" id="form-bayar-denda" novalidate>
                    @csrf
                    <div class="modal-header">
                        <h6 class="modal-title mb-0">Proses Penyelesaian Denda</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="jenis_penyelesaian" class="form-label">Jenis Tindakan</label>
                            <select name="jenis_penyelesaian" id="jenis_penyelesaian" class="form-select" required>
                                <option value="lunas">Bayar Lunas</option>
                                <option value="dibebaskan">Bebaskan Denda</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_bayar" class="form-label">Nominal Dibayarkan (Rp)</label>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" min="0">
                        </div>
                        <div class="mb-0">
                            <label for="catatan_denda" class="form-label">Catatan</label>
                            <textarea name="catatan" id="catatan_denda" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ====== MODAL ATURAN DENDA ====== --}}
    <div class="modal fade" id="modal-aturan-denda" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="#" id="form-aturan-denda" novalidate>
                    @csrf
                    <div class="modal-header">
                        <h6 class="modal-title mb-0">Pengaturan Aturan Denda</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tarif_per_hari" class="form-label">Tarif Denda per Hari (Rp)</label>
                            <input type="number" name="tarif_per_hari" id="tarif_per_hari" class="form-control"
                                value="{{ old('tarif_per_hari', $aturanDenda->tarif_per_hari ?? 0) }}" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="maks_hari_pinjam" class="form-label">Maksimal Hari Pinjam</label>
                            <input type="number" name="maks_hari_pinjam" id="maks_hari_pinjam" class="form-control"
                                value="{{ old('maks_hari_pinjam', $aturanDenda->maks_hari_pinjam ?? 7) }}" min="1" required>
                        </div>
                        <div class="mb-0">
                            <label for="batas_blokir" class="form-label">Batas Nominal Blokir (Rp)</label>
                            <input type="number" name="batas_blokir" id="batas_blokir" class="form-control"
                                value="{{ old('batas_blokir', $aturanDenda->batas_blokir ?? 0) }}" min="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Aturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection