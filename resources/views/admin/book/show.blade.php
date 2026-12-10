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
        ['icon' => 'bi-person-lines-fill', 'label' => 'Penulis',         'value' => $authors, 'col' => 'col-sm-6'],
        ['icon' => 'bi-building',         'label' => 'Penerbit',        'value' => $book->publisher->nama_penerbit ?? '-', 'col' => 'col-sm-6'],
        ['icon' => 'bi-upc-scan',         'label' => 'ISBN',            'value' => $book->isbn ?: '-', 'col' => 'col-sm-6'],
        ['icon' => 'bi-file-earmark-text','label' => 'Jumlah Halaman',  'value' => $book->jumlah_halaman ? $book->jumlah_halaman . ' Halaman' : '-', 'col' => 'col-sm-6'],
        ['icon' => 'bi-calendar3',        'label' => 'Tahun Terbit',    'value' => $book->tahun_terbit ?: '-', 'col' => 'col-sm-4'],
        ['icon' => 'bi-layers',           'label' => 'Edisi',           'value' => $book->edisi ?: '-', 'col' => 'col-sm-4'],
        ['icon' => 'bi-translate',        'label' => 'Bahasa',          'value' => $book->bahasa ?: '-', 'col' => 'col-sm-4'],
    ];
@endphp

{{-- HEADER --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1">Katalog Buku</span>
            <span class="badge rounded-pill {{ $tersedia > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1">
                {{ $tersedia > 0 ? 'Tersedia' : 'Stok Habis' }}
            </span>
        </div>
        <h4 class="mb-0 fw-bold">{{ $title }}</h4>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.book.edit', $book->id) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil-square me-1"></i>Edit Buku
        </a>
        <a href="{{ route('admin.book.index') }}" class="btn btn-light border btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

{{-- SAMPUL & INFORMASI --}}
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100 text-center p-3 p-md-4">
            <div class="border rounded-3 bg-light p-2 d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="max-width: 240px; height: 300px;">
                @if ($coverUrl)
                    <img src="{{ $coverUrl }}" alt="Cover {{ $title }}" class="w-100 h-100 object-fit-contain rounded-2">
                @else
                    <div class="text-secondary">
                        <i class="bi bi-journal-bookmark fs-1 d-block mb-1 text-primary opacity-75"></i>
                        <span class="small">Belum ada sampul</span>
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-1 mb-3">
                @forelse ($book->categories as $category)
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1">{{ $category->nama_kategori }}</span>
                @empty
                    <span class="badge rounded-pill bg-light text-secondary border px-3 py-1">Belum ada kategori</span>
                @endforelse
            </div>

            <div class="row g-2 border-top pt-3 mt-auto">
                <div class="col-6">
                    <div class="p-2 rounded-3 bg-primary-subtle">
                        <div class="fs-5 fw-bold text-primary">{{ $tersedia }}</div>
                        <div class="small text-primary-emphasis">Tersedia</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 rounded-3 bg-light border">
                        <div class="fs-5 fw-bold">{{ $totalStok }}</div>
                        <div class="small text-secondary">Total Stok</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 d-flex flex-column gap-4">
        <div class="card border-0 shadow-sm p-3 p-md-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Bibliografi</h6>
            <div class="row g-3">
                @foreach ($metaItems as $item)
                    <div class="{{ $item['col'] }}">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="small text-secondary mb-1">
                                <i class="bi {{ $item['icon'] }} text-primary me-1"></i>{{ $item['label'] }}
                            </div>
                            <div class="fw-semibold">{{ $item['value'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card border-0 shadow-sm p-3 p-md-4 flex-grow-1">
            <h6 class="fw-bold mb-2"><i class="bi bi-text-paragraph text-primary me-2"></i>Deskripsi / Sinopsis</h6>
            @if (filled($book->deskripsi))
                <p class="mb-0 text-secondary lh-lg" style="white-space: pre-line;">{{ $book->deskripsi }}</p>
            @else
                <p class="mb-0 text-secondary small fst-italic">Belum ada deskripsi untuk buku ini.</p>
            @endif
        </div>
    </div>
</div>

{{-- DAFTAR SALINAN FISIK --}}
<div class="card border-0 shadow-sm p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-collection text-primary me-2"></i>Daftar Salinan Fisik (Exemplar)</h6>
            <small class="text-secondary">Total {{ $exemplars->count() }} salinan terdaftar</small>
        </div>
        <a href="{{ route('admin.exemplar.create', ['book_id' => $book->id]) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Salinan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelExemplarDetail">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Salinan</th>
                    <th>Rak</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Kondisi</th>
                    <th class="text-center">Aksi</th>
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
                        <td>{{ $e->rak ? "{$e->rak->kode_rak} - {$e->rak->nama_rak}" : '-' }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-{{ $st['class'] }}">{{ $st['label'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-{{ $kd['class'] }}">{{ $kd['label'] }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.exemplar.edit', $e->id) }}" class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.exemplar.destroy', $e->id) }}" method="POST"
                                  class="d-inline form-delete" data-label="Salinan {{ $e->kode_salinan }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="alert alert-light border rounded-3 mt-3 mb-0 small text-secondary d-flex flex-wrap justify-content-between gap-2">
        <div class="d-flex flex-wrap gap-2">
            <strong class="text-dark">Info Salinan:</strong>
            @foreach ($statusMap as $key => $info)
                <span>
                    {{ $info['label'] }}
                    <strong class="text-{{ $info['class'] }}">{{ $exemplars->where('status', $key)->count() }}</strong>
                </span>
                @if (! $loop->last)<span>&bull;</span>@endif
            @endforeach
        </div>
        <span>Hanya salinan <strong>Tersedia</strong> &amp; <strong>Baik</strong> yang dapat dipinjam.</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabelExemplarDetail').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, searchable: false, targets: [0, 5] }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ salinan',
                infoEmpty: 'Menampilkan 0 sampai 0 dari 0 salinan',
                infoFiltered: '(disaring dari _MAX_ total salinan)',
                zeroRecords: 'Data salinan tidak ditemukan',
                emptyTable: 'Belum ada salinan fisik untuk buku ini.',
            }
        });
    });
</script>
@endpush