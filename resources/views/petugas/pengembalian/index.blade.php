@extends('layouts.app')

@section('title', 'Pengembalian Buku')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Input Pengembalian Buku</h4>
            <p class="text-muted small mb-0">Pilih transaksi aktif, centang salinan yang dikembalikan, lalu cek kondisinya.</p>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Daftar Peminjaman
        </a>
    </div>

    @php
        $dataTransaksi = $peminjamans->map(function ($p) {
            $detailAktif = $p->details->whereNull('tanggal_kembali');
            return [
                'id' => $p->id,
                'kode_transaksi' => $p->kode_transaksi ?? ('PJM-' . $p->id),
                'member_nama' => $p->member->nama ?? '-',
                'member_kode' => $p->member->kode_member ?? '-',
                'tanggal_pinjam' => optional($p->tanggal_pinjam)->format('Y-m-d') ?? (string) $p->tanggal_pinjam,
                'tanggal_pinjam_label' => optional($p->tanggal_pinjam)->format('d M Y') ?? (string) $p->tanggal_pinjam,
                'jatuh_tempo' => optional($p->jatuh_tempo)->format('Y-m-d') ?? (string) $p->jatuh_tempo,
                'jatuh_tempo_label' => optional($p->jatuh_tempo)->format('d M Y') ?? (string) $p->jatuh_tempo,
                'jumlah_item' => $detailAktif->count(),
                'items' => $detailAktif->map(function ($d) {
                    return [
                        'detail_id' => $d->id,
                        'kode_salinan' => $d->exemplar->kode_salinan ?? '-',
                        'judul' => $d->exemplar->book->judul ?? '-',
                        'kondisi_awal' => $d->exemplar->kondisi_buku ?? 'baik',
                    ];
                })->values()->all(),
            ];
        })->values();
    @endphp

    <form id="form-kembali"
          action="{{ route('pengembalian.store') }}"
          method="POST"
          data-tarif-denda="{{ $tarifDenda ?? 1000 }}">
        @csrf

        <input type="hidden" name="peminjaman_id" id="peminjaman_id" value="{{ old('peminjaman_id') }}">

        <div class="row g-4">
            {{-- Kolom Kiri: Pilih Transaksi & Info Peminjam --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <span class="fw-semibold">
                            <i class="bi bi-receipt text-primary me-2"></i>1. Pilih Transaksi Aktif
                        </span>
                    </div>
                    <div class="card-body">
                        <div id="box-pilih-transaksi">
                            <label for="filter-transaksi" class="form-label small fw-medium">Filter Cepat (Kode / Nama / Anggota)</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light"><i class="bi bi-funnel"></i></span>
                                <input type="text"
                                       id="filter-transaksi"
                                       class="form-control form-control-sm"
                                       placeholder="Ketik untuk menyaring daftar transaksi..."
                                       autocomplete="off">
                                <button type="button" id="reset-filter-transaksi" class="btn btn-outline-secondary btn-sm d-none" title="Bersihkan">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>

                            <label for="pilih-transaksi" class="form-label small fw-medium">Daftar Peminjaman Aktif</label>
                            <select id="pilih-transaksi" class="form-select" size="5">
                                @forelse ($dataTransaksi as $trx)
                                    <option value="{{ $trx['id'] }}"
                                            data-search="{{ strtolower($trx['kode_transaksi'] . ' ' . $trx['member_nama'] . ' ' . $trx['member_kode']) }}">
                                        {{ $trx['kode_transaksi'] }} — {{ $trx['member_nama'] }} ({{ $trx['member_kode'] }}) • {{ $trx['jumlah_item'] }} buku
                                    </option>
                                @empty
                                    <option value="" disabled>Tidak ada transaksi peminjaman aktif</option>
                                @endforelse
                            </select>
                            <div class="form-text">Klik salah satu transaksi pada daftar untuk memuat salinan buku.</div>
                        </div>

                        <div id="info-transaksi" class="d-none">
                            <div class="p-3 rounded-3 bg-light border mb-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <span class="badge bg-primary font-monospace" id="trx-kode">-</span>
                                        <div class="fw-semibold fs-6 mt-1" id="trx-member-nama">-</div>
                                        <small class="text-muted" id="trx-member-kode">-</small>
                                    </div>
                                    <button type="button" id="ganti-transaksi" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-arrow-repeat me-1"></i>Ganti
                                    </button>
                                </div>
                                <hr class="my-2">
                                <div class="row small g-2">
                                    <div class="col-6">
                                        <div class="text-muted">Tgl. Pinjam</div>
                                        <div class="fw-medium" id="trx-tgl-pinjam">-</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-muted">Jatuh Tempo</div>
                                        <div class="fw-medium" id="trx-jatuh-tempo">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label for="tanggal_kembali" class="form-label small fw-medium">Tanggal Kembali</label>
                                <input type="date"
                                       name="tanggal_kembali"
                                       id="tanggal_kembali"
                                       class="form-control"
                                       value="{{ old('tanggal_kembali', now()->format('Y-m-d')) }}"
                                       required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan & Submit --}}
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Buku Dikembalikan</span>
                            <span class="fw-semibold" id="ringkasan-jumlah">0 Buku</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted">Keterlambatan</span>
                            <span class="badge bg-secondary-subtle text-dark border" id="ringkasan-terlambat">0 Hari</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-3">
                            <span class="fw-medium">Estimasi Denda Telat</span>
                            <span class="fw-bold fs-5 text-primary" id="ringkasan-denda">Rp 0</span>
                        </div>
                        <button type="submit" id="btn-proses-kembali" class="btn btn-primary w-100" disabled>
                            <i class="bi bi-check2-circle me-1"></i>Proses Pengembalian
                        </button>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Daftar Buku yang Dipinjam --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">
                            <i class="bi bi-journal-check text-primary me-2"></i>2. Pilih Salinan & Kondisi Buku
                        </span>
                        <button type="button" id="pilih-semua" class="btn btn-outline-primary btn-sm d-none">
                            Pilih Semua
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tabel-kembali">
                                <thead class="table-light small text-muted">
                                    <tr>
                                        <th class="text-center" style="width: 8%;">Pilih</th>
                                        <th style="width: 22%;">Kode</th>
                                        <th>Judul Buku</th>
                                        <th style="width: 28%;">Kondisi Kembali</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="baris-kosong-kembali">
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="bi bi-arrow-left-circle fs-3 d-block mb-2 opacity-50"></i>
                                            Pilih transaksi aktif terlebih dahulu untuk memuat daftar buku.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script id="data-transaksi-aktif" type="application/json">@json($dataTransaksi)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/petugas/return-create.js') }}"></script>
@endpush