@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <h4 class="mb-1">Data Denda</h4>
                <p class="text-muted mb-0">Kelola penyelesaian denda keterlambatan.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('petugas.member.index') }}" class="btn btn-outline-secondary">Daftar Anggota</a>
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                    data-bs-target="#modal-aturan-denda">Aturan Denda</button>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Tunggakan Denda</div>
                        <h4 class="mb-0 mt-1">{{ $jumlahTunggakan ?? 0 }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Denda Belum Lunas</div>
                        <h4 class="mb-0 mt-1">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select filter-status" data-table="#table-denda" data-column="6">
                            <option value="">Semua status denda</option>
                            <option value="belum_lunas">Belum lunas</option>
                            <option value="lunas">Lunas</option>
                            <option value="dibebaskan">Dibebaskan</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="table-denda" class="table table-hover align-middle w-100 datatable"
                        data-empty="Belum ada data denda.">
                        <thead class="table-light">
                            <tr>
                                <th class="no-sort">#</th>
                                <th>Kode Transaksi</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Terlambat</th>
                                <th>Nominal Denda</th>
                                <th>Status</th>
                                <th class="text-end no-sort">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($denda ?? [] as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $item->kode_transaksi ?? '-' }}</td>
                                    <td>{{ $item->nama_anggota ?? '-' }}</td>
                                    <td>{{ $item->judul_buku ?? '-' }}</td>
                                    <td data-order="{{ $item->hari_terlambat ?? 0 }}">{{ $item->hari_terlambat ?? 0 }} hari</td>
                                    <td data-order="{{ $item->nominal ?? 0 }}">Rp {{ number_format($item->nominal ?? 0, 0, ',', '.') }}</td>
                                    <td data-search="{{ $item->status }}">
                                        <span class="badge text-bg-secondary">{{ $item->status ?? '-' }}</span>
                                    </td>
                                    <td class="text-end">
                                        @if ($item->status === 'belum_lunas')
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#modal-bayar-denda"
                                                data-url="{{ Route::has('petugas.denda.bayar') ? route('petugas.denda.bayar', $item->id) : '#' }}"
                                                data-nominal="{{ $item->nominal ?? 0 }}">
                                                Proses Denda
                                            </button>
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

    <div class="modal fade" id="modal-bayar-denda" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="#" id="form-bayar-denda">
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
                        <label for="catatan_denda" class="form-label">Catatan</label>
                        <textarea name="catatan" id="catatan_denda" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-aturan-denda" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ Route::has('petugas.denda.aturan') ? route('petugas.denda.aturan') : '#' }}" id="form-aturan-denda">
                    @csrf
                    <div class="modal-header">
                        <h6 class="modal-title mb-0">Pengaturan Aturan Denda</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tarif_per_hari" class="form-label">Tarif Denda per Hari (Rp)</label>
                            <input type="number" name="tarif_per_hari" id="tarif_per_hari" class="form-control" value="{{ old('tarif_per_hari', $aturanDenda->tarif_per_hari ?? 0) }}" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="maks_hari_pinjam" class="form-label">Maksimal Hari Pinjam</label>
                            <input type="number" name="maks_hari_pinjam" id="maks_hari_pinjam" class="form-control" value="{{ old('maks_hari_pinjam', $aturanDenda->maks_hari_pinjam ?? 7) }}" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="batas_blokir" class="form-label">Batas Nominal Blokir (Rp)</label>
                            <input type="number" name="batas_blokir" id="batas_blokir" class="form-control" value="{{ old('batas_blokir', $aturanDenda->batas_blokir ?? 0) }}" min="0">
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

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('js/petugas-datatable.js') }}"></script>
@endpush