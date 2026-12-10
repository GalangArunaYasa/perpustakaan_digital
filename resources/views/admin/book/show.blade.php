@extends('layouts.admin')

@section('title', 'Detail Buku')

@section('content')
@php
    $tersedia = (int) ($book->stock_tersedia ?? 0);
    $totalStok = (int) ($book->total_stock ?? 0);
    $title = $book->judul ?? $book->judul_buku ?? 'Detail Buku';
    $authors = $book->authors?->isNotEmpty()
        ? $book->authors->pluck('nama_penulis')->join(', ')
        : ($book->penulis ?? '-');

    $coverUrl = filled($book->cover)
        ? (filter_var($book->cover, FILTER_VALIDATE_URL) ? $book->cover : asset('storage/' . $book->cover))
        : null;

    $exemplars = $book->exemplars ?? collect();
    $statusMap = [
        'tersedia'   => ['label' => 'Tersedia',   'class' => 'success'],
        'dipinjam'   => ['label' => 'Dipinjam',   'class' => 'warning'],
        'diperbaiki' => ['label' => 'Diperbaiki', 'class' => 'info'],
        'hilang'     => ['label' => 'Hilang',     'class' => 'danger'],
    ];
    $kondisiMap = [
        'baik'  => ['label' => 'Baik',  'class' => 'success'],
        'rusak' => ['label' => 'Rusak', 'class' => 'danger'],
    ];
    $metaItems = [
        ['icon' => 'bi-person-lines-fill', 'label' => 'Penulis',        'value' => $authors],
        ['icon' => 'bi-building',         'label' => 'Penerbit',       'value' => $book->publisher->nama_penerbit ?? '-'],
        ['icon' => 'bi-upc-scan',         'label' => 'ISBN',           'value' => $book->isbn ?: '-'],
        ['icon' => 'bi-file-earmark-text','label' => 'Halaman',        'value' => $book->jumlah_halaman ? $book->jumlah_halaman . ' Hal' : '-'],
        ['icon' => 'bi-calendar3',        'label' => 'Tahun Terbit',   'value' => $book->tahun_terbit ?: '-'],
        ['icon' => 'bi-layers',           'label' => 'Edisi',          'value' => $book->edisi ?: '-'],
        ['icon' => 'bi-translate',        'label' => 'Bahasa',         'value' => $book->bahasa ?: '-'],
    ];
@endphp

{{-- HEADER RINGKAS --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <h5 class="mb-0 fw-bold">{{ $title }}</h5>
        <span class="badge rounded-pill bg-primary-subtle text-primary">Katalog</span>
        <span class="badge rounded-pill {{ $tersedia > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
            {{ $tersedia > 0 ? 'Tersedia' : 'Stok Habis' }}
        </span>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.exemplar.create', ['book_id' => $book->id]) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Salinan
        </a>
        <a href="{{ route('admin.book.edit', $book->id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil-square me-1"></i>Edit
        </a>
        <a href="{{ route('admin.book.index') }}" class="btn btn-light border btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

{{-- RINGKASAN ATAS (COMPACT 2 KOLOM) --}}
<div class="row g-3 mb-3">
    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm p-3 h-100 text-center">
            <div class="border rounded-3 bg-light p-2 d-flex align-items-center justify-content-center mx-auto mb-2"
                 style="max-width: 150px; height: 195px;">
                @if ($coverUrl)
                    <img src="{{ $coverUrl }}" alt="Cover {{ $title }}" class="w-100 h-100 object-fit-contain rounded-2">
                @else
                    <div class="text-secondary">
                        <i class="bi bi-journal-bookmark fs-2 d-block mb-1 text-primary opacity-75"></i>
                        <span class="small">Tanpa sampul</span>
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-1 mb-2">
                @forelse ($book->categories as $category)
                    <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $category->nama_kategori }}</span>
                @empty
                    <span class="badge rounded-pill bg-light text-secondary border">Tanpa kategori</span>
                @endforelse
            </div>

            <div class="row g-2 border-top pt-2 mt-auto">
                <div class="col-6">
                    <div class="p-1.5 rounded-2 bg-primary-subtle">
                        <div class="fw-bold text-primary fs-6">{{ $tersedia }}</div>
                        <div class="small text-primary-emphasis" style="font-size: .75rem;">Tersedia</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-1.5 rounded-2 bg-light border">
                        <div class="fw-bold fs-6">{{ $totalStok }}</div>
                        <div class="small text-secondary" style="font-size: .75rem;">Total Stok</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8 col-lg-9">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="row g-2 mb-3">
                @foreach ($metaItems as $item)
                    <div class="col-6 col-sm-4 col-xl-3">
                        <div class="p-2 rounded-2 bg-light h-100">
                            <div class="text-secondary mb-0.5" style="font-size: .75rem;">
                                <i class="bi {{ $item['icon'] }} text-primary me-1"></i>{{ $item['label'] }}
                            </div>
                            <div class="fw-semibold small text-truncate" title="{{ $item['value'] }}">{{ $item['value'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-top pt-2">
                <div class="small fw-bold text-dark mb-1">
                    <i class="bi bi-text-paragraph text-primary me-1"></i>Sinopsis
                </div>
                @if (filled($book->deskripsi))
                    <p class="mb-0 text-secondary small" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $book->deskripsi }}
                    </p>
                @else
                    <p class="mb-0 text-secondary small fst-italic">Belum ada deskripsi.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- DAFTAR SALINAN FISIK (COMPACT) --}}
<div class="card border-0 shadow-sm p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div class="d-flex align-items-center gap-2">
            <h6 class="fw-bold mb-0"><i class="bi bi-collection text-primary me-1"></i>Salinan Fisik</h6>
            <span class="badge bg-light text-dark border">{{ $exemplars->count() }} data</span>
        </div>
        <div class="d-flex flex-wrap gap-2 small text-secondary">
            @foreach ($statusMap as $key => $info)
                <span>
                    {{ $info['label'] }}:
                    <strong class="text-{{ $info['class'] }}">{{ $exemplars->where('status', $key)->count() }}</strong>
                </span>
            @endforeach
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0" id="tabelExemplarDetail">
            <thead class="table-light">
                <tr>
                    <th class="text-center" width="48">No</th>
                    <th>Kode Salinan</th>
                    <th>Rak</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Kondisi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($exemplars as $e)
                    @php
                        $st = $statusMap[$e->status] ?? ['label' => ucfirst($e->status), 'class' => 'secondary'];
                        $kd = $kondisiMap[$e->kondisi_buku] ?? ['label' => $e->kondisi_buku ?? '-', 'class' => 'secondary'];
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $e->kode_salinan }}</span></td>
                        <td class="small">{{ $e->rak ? "{$e->rak->kode_rak} - {$e->rak->nama_rak}" : '-' }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-{{ $st['class'] }}">{{ $st['label'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-{{ $kd['class'] }}">{{ $kd['label'] }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.exemplar.edit', $e->id) }}" class="btn btn-outline-warning btn-sm py-0 px-2">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.exemplar.destroy', $e->id) }}" method="POST"
                                  class="d-inline form-delete" data-label="Salinan {{ $e->kode_salinan }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">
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
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabelExemplarDetail').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25],
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, searchable: false, targets: [0, 5] }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_',
                info: '_START_–_END_ dari _TOTAL_ salinan',
                infoEmpty: '0 salinan',
                infoFiltered: '(filter dari _MAX_)',
                zeroRecords: 'Data salinan tidak ditemukan',
                emptyTable: 'Belum ada salinan fisik untuk buku ini.',
            }
        });
    });
</script>
@endpush