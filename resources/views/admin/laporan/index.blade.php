@extends('layouts.admin')

@section('title', 'Laporan Koleksi Buku')

@section('content')
    <div class="card border-0 shadow-sm rounded-3 mb-3">
        <div
            class="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                    <i class="bi bi-bar-chart-line fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Laporan Koleksi Buku</h6>
                    <small class="text-secondary">Data per {{ now()->format('d/m/Y H:i') }}</small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 d-print-none">
                <a href="{{ route('admin.laporan.index', array_merge(request()->query(), ['export' => 'csv'])) }}"
                    class="btn btn-outline-success btn-sm px-3 py-2">
                    <i class="bi bi-filetype-csv me-1"></i>Unduh CSV
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm px-3 py-2" id="btnCetak">
                    <i class="bi bi-printer me-1"></i>Cetak
                </button>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.laporan.index') }}"
            class="card-body border-top bg-light bg-opacity-50 px-4 py-3 d-print-none">
            <div class="row g-3 align-items-end">
                @foreach ([
                        ['kategori_id', 'Kategori', $categories, 'nama_kategori'],
                        ['publisher_id', 'Penerbit', $publishers, 'nama_penerbit'],
                        ['rak_id', 'Rak', $raks, 'nama_rak'],
                    ] as [$name, $label, $options, $kolom])
                    <div class="col-md-3">
                        <label for="{{ $name }}" class="form-label small fw-semibold text-secondary mb-1">{{ $label }}</label>
                        <select name="{{ $name }}" id="{{ $name }}" class="form-select form-select-sm bg-white">
                            <option value="">Semua</option>
                            @foreach ($options as $option)
                                <option value="{{ $option->id }}" @selected(($filter[$name] ?? null) == $option->id)>
                                    {{ $option->$kolom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>
        </form>
    </div>

    <div class="row row-cols-2 row-cols-md-4 row-cols-xl-7 g-2 mb-3">
        @foreach ($ringkasan as $label => $jumlah)
            @php
                $lowerLabel = strtolower($label);
                $badgeClass = match (true) {
                    str_contains($lowerLabel, 'tersedia') => 'bg-success-subtle text-success',
                    str_contains($lowerLabel, 'dipinjam') => 'bg-primary-subtle text-primary',
                    str_contains($lowerLabel, 'hilang'), str_contains($lowerLabel, 'rusak') => 'bg-danger-subtle text-danger',
                    str_contains($lowerLabel, 'diperbaiki') => 'bg-warning-subtle text-warning',
                    default => 'bg-secondary-subtle text-secondary',
                };
            @endphp
            <div class="col">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body py-2 px-3 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                            <span class="text-secondary small text-truncate">{{ $label }}</span>
                            <span class="badge rounded-pill {{ $badgeClass }} px-2 py-1">
                                {{ $jumlah }}
                            </span>
                        </div>
                        <span class="fs-4 fw-bold text-dark">{{ $jumlah }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div
            class="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Rincian Status Koleksi</h6>
                <small class="text-secondary">Rekapitulasi jumlah eksemplar per judul buku sesuai filter aktif.</small>
            </div>
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                {{ method_exists($books, 'total') ? $books->total() : $books->count() }} Judul
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-secondary">
                        <tr>
                            <th class="ps-4" width="56">No</th>
                            <th>Buku</th>
                            <th>Penerbit</th>
                            <th>Kategori</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Tersedia</th>
                            <th class="text-end">Dipinjam</th>
                            <th class="text-end">Diperbaiki</th>
                            <th class="text-end">Hilang</th>
                            <th class="text-end pe-4">Rusak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            @php
                                $judul = $book->judul ?? $book->judul_buku ?? '-';
                                $authors = optional($book->authors)->pluck('nama_penulis')->filter();
                                if ($authors->isEmpty() && !empty($book->penulis)) {
                                    $authors = collect([$book->penulis]);
                                }
                                $categoriesList = optional($book->categories);
                            @endphp
                            <tr>
                                <td class="ps-4 text-secondary small">
                                    {{ method_exists($books, 'firstItem') ? $books->firstItem() + $loop->index : $loop->iteration }}
                                </td>

                                <td style="min-width: 220px;">
                                    <div class="fw-semibold text-dark">{{ $judul }}</div>
                                    <div class="small text-secondary">
                                        {{ $authors->isNotEmpty() ? $authors->join(', ') : '-' }}
                                    </div>
                                </td>

                                <td class="text-nowrap small text-dark">
                                    {{ $book->publisher->nama_penerbit ?? '-' }}
                                </td>

                                <td class="text-nowrap">
                                    @forelse ($categoriesList->take(1) as $cat)
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-2.5 py-1.5">
                                            {{ $cat->nama_kategori }}
                                        </span>
                                        @if ($categoriesList->count() > 1)
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-1.5"
                                                title="{{ $categoriesList->skip(1)->pluck('nama_kategori')->join(', ') }}">
                                                +{{ $categoriesList->count() - 1 }}
                                            </span>
                                        @endif
                                    @empty
                                        <span class="text-secondary small">-</span>
                                    @endforelse
                                </td>

                                <td class="text-end text-nowrap fw-semibold text-dark">{{ $book->jml_total ?? 0 }}</td>

                                <td class="text-end text-nowrap">
                                    <span
                                        class="badge rounded-pill {{ ($book->jml_tersedia ?? 0) > 0 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} px-2.5 py-1.5">
                                        {{ $book->jml_tersedia ?? 0 }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">
                                    <span
                                        class="badge rounded-pill {{ ($book->jml_dipinjam ?? 0) > 0 ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} px-2.5 py-1.5">
                                        {{ $book->jml_dipinjam ?? 0 }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">
                                    <span
                                        class="badge rounded-pill {{ ($book->jml_diperbaiki ?? 0) > 0 ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' }} px-2.5 py-1.5">
                                        {{ $book->jml_diperbaiki ?? 0 }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">
                                    <span
                                        class="badge rounded-pill {{ ($book->jml_hilang ?? 0) > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }} px-2.5 py-1.5">
                                        {{ $book->jml_hilang ?? 0 }}
                                    </span>
                                </td>

                                <td class="text-end pe-4 text-nowrap">
                                    <span
                                        class="badge rounded-pill {{ ($book->jml_rusak ?? 0) > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }} px-2.5 py-1.5">
                                        {{ $book->jml_rusak ?? 0 }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="bi bi-inbox fs-2 text-secondary d-block mb-2"></i>
                                    <div class="fw-semibold text-dark">Tidak ada buku pada filter ini</div>
                                    <small class="text-secondary d-block mb-3">Coba ubah kombinasi filter atau reset pencarian
                                        laporan.</small>
                                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                                        Reset Filter
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if (method_exists($books, 'hasPages') && $books->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4 d-print-none">
                {{ $books->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>document.getElementById('btnCetak')?.addEventListener('click', () => window.print());</script>
@endpush