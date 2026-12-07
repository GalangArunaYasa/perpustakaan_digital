@extends('layouts.admin')

@section('title', 'Detail Buku')

@section('content')
    @php
        $tersedia = (int) ($book->stock_tersedia ?? 0);
        $totalStok = (int) ($book->total_stock ?? 0);
        $badgeStok = $tersedia > 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle';
        $labelStok = $tersedia > 0 ? 'Tersedia' : 'Stok Habis';

        $coverUrl = null;
        if (!empty($book->cover)) {
            $coverUrl = filter_var($book->cover, FILTER_VALIDATE_URL)
                ? $book->cover
                : asset('storage/' . $book->cover);
        }
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    <i class="bi bi-book me-1"></i> Katalog Buku
                </span>
                <span class="badge {{ $badgeStok }}">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i>{{ $labelStok }}
                </span>
            </div>
            <h4 class="mb-0 fw-bold text-dark">{{ $book->judul }}</h4>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.book.edit', $book->id) }}" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-pencil-square me-1"></i> Edit Buku
            </a>
            <a href="{{ route('admin.book.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Sampul & Ringkasan Stok --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="bg-light rounded-3 p-3 d-flex align-items-center justify-content-center mx-auto mb-3 border"
                            style="max-width: 240px; aspect-ratio: 3 / 4;">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="Cover {{ $book->judul }}"
                                    class="img-fluid rounded-2 h-100 w-100 object-fit-cover">
                            @else
                                <div class="text-muted py-4">
                                    <i class="bi bi-journal-bookmark display-3 d-block mb-2 text-primary opacity-75"></i>
                                    <span class="small d-block fw-medium">Belum ada sampul</span>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap justify-content-center gap-1 mb-3">
                            @forelse ($book->categories as $category)
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                    {{ $category->nama_kategori }}
                                </span>
                            @empty
                                <span class="badge bg-light text-muted border">Belum ada kategori</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-2">
                        <div class="row g-2 text-center">
                            <div class="col-6">
                                <div class="p-2 rounded-3 bg-primary-subtle">
                                    <div class="fs-5 fw-bold text-primary">{{ $tersedia }}</div>
                                    <div class="small text-primary-emphasis">Tersedia</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 rounded-3 bg-light border">
                                    <div class="fs-5 fw-bold text-dark">{{ $totalStok }}</div>
                                    <div class="small text-muted">Total Stok</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Metadata & Sinopsis --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle text-primary me-2"></i>Informasi Bibliografi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-upc-scan me-1 text-primary"></i>ISBN
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->isbn ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-building me-1 text-primary"></i>Penerbit
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->publisher->nama_penerbit ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-calendar3 me-1 text-primary"></i>Tahun Terbit
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->tahun_terbit ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-layers me-1 text-primary"></i>Edisi
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->edisi ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-translate me-1 text-primary"></i>Bahasa
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->bahasa ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-file-earmark-text me-1 text-primary"></i>Jumlah Halaman
                                </div>
                                <div class="fw-semibold text-dark">
                                    {{ $book->jumlah_halaman ? $book->jumlah_halaman . ' Halaman' : '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-box-seam me-1 text-primary"></i>Rasio Ketersediaan
                                </div>
                                <div class="fw-semibold text-dark">{{ $tersedia }} / {{ $totalStok }} Eksemplar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-text-paragraph text-primary me-2"></i>Deskripsi / Sinopsis
                    </h6>
                </div>
                <div class="card-body">
                    @if (!empty($book->deskripsi))
                        <p class="mb-0 text-secondary lh-lg" style="white-space: pre-line;">{{ $book->deskripsi }}</p>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="bi bi-chat-left-text fs-4 d-block mb-1 opacity-50"></i>
                            <span class="small">Belum ada deskripsi untuk buku ini.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection