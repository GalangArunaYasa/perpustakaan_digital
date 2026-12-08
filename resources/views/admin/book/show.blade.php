@extends('layouts.admin')

@section('title', 'Detail Buku')

@section('content')
    @php
        $tersedia = (int) ($book->stock_tersedia ?? 0);
        $totalStok = (int) ($book->total_stock ?? 0);
        $isAvailable = $tersedia > 0;
        $title = $book->judul ?? $book->judul_buku ?? 'Detail Buku';
        $authors = isset($book->authors) && $book->authors->isNotEmpty()
            ? $book->authors->pluck('nama_penulis')->join(', ')
            : ($book->penulis ?? '-');

        $coverUrl = null;
        if (!empty($book->cover)) {
            $coverUrl = filter_var($book->cover, FILTER_VALIDATE_URL)
                ? $book->cover
                : asset('storage/' . $book->cover);
        }
    @endphp

    {{-- HEADER --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1">
                    <i class="bi bi-book me-1"></i>Katalog Buku
                </span>
                <span class="badge rounded-pill {{ $isAvailable ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i>
                    {{ $isAvailable ? 'Tersedia' : 'Stok Habis' }}
                </span>
            </div>
            <h4 class="mb-0 fw-bold text-dark">{{ $title }}</h4>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.book.edit', $book->id) }}" class="btn btn-primary btn-sm px-3 py-2">
                <i class="bi bi-pencil-square me-1"></i>Edit Buku
            </a>
            <a href="{{ route('admin.book.index') }}" class="btn btn-light border btn-sm px-3 py-2">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- KOLOM KIRI: SAMPUL & RINGKASAN STOK --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 p-md-4 d-flex flex-column justify-content-between text-center">
                    <div>
                        <div class="border rounded-3 bg-light p-2 d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="max-width: 240px; height: 300px;">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="Cover {{ $title }}"
                                    class="w-100 h-100 object-fit-contain rounded-2">
                            @else
                                <div class="text-secondary p-3">
                                    <i class="bi bi-journal-bookmark fs-1 d-block mb-2 text-primary opacity-75"></i>
                                    <span class="small d-block">Belum ada sampul</span>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap justify-content-center gap-1 mb-3">
                            @forelse ($book->categories as $category)
                                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1">
                                    {{ $category->nama_kategori }}
                                </span>
                            @empty
                                <span class="badge rounded-pill bg-light text-secondary border px-3 py-1">
                                    Belum ada kategori
                                </span>
                            @endforelse
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-2">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="p-2 rounded-3 bg-primary-subtle">
                                    <div class="fs-5 fw-bold text-primary">{{ $tersedia }}</div>
                                    <div class="small text-primary-emphasis">Tersedia</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 rounded-3 bg-light border">
                                    <div class="fs-5 fw-bold text-dark">{{ $totalStok }}</div>
                                    <div class="small text-secondary">Total Stok</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: INFORMASI BIBLIOGRAFI & DESKRIPSI --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                            <i class="bi bi-info-circle fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Informasi Bibliografi</h6>
                            <small class="text-secondary">Metadata lengkap koleksi buku.</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-secondary mb-1">
                                    <i class="bi bi-person-lines-fill me-1 text-primary"></i>Penulis
                                </div>
                                <div class="fw-semibold text-dark">{{ $authors }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-secondary mb-1">
                                    <i class="bi bi-building me-1 text-primary"></i>Penerbit
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->publisher->nama_penerbit ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-secondary mb-1">
                                    <i class="bi bi-upc-scan me-1 text-primary"></i>ISBN
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->isbn ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-secondary mb-1">
                                    <i class="bi bi-file-earmark-text me-1 text-primary"></i>Jumlah Halaman
                                </div>
                                <div class="fw-semibold text-dark">
                                    {{ $book->jumlah_halaman ? $book->jumlah_halaman . ' Halaman' : '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-secondary mb-1">
                                    <i class="bi bi-calendar3 me-1 text-primary"></i>Tahun Terbit
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->tahun_terbit ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-secondary mb-1">
                                    <i class="bi bi-layers me-1 text-primary"></i>Edisi
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->edisi ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="small text-secondary mb-1">
                                    <i class="bi bi-translate me-1 text-primary"></i>Bahasa
                                </div>
                                <div class="fw-semibold text-dark">{{ $book->bahasa ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                            <i class="bi bi-text-paragraph fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Deskripsi / Sinopsis</h6>
                            <small class="text-secondary">Ringkasan isi koleksi buku.</small>
                        </div>
                    </div>

                    @if (!empty($book->deskripsi))
                        <p class="mb-0 text-secondary lh-lg" style="white-space: pre-line;">{{ $book->deskripsi }}</p>
                    @else
                        <div class="text-center text-secondary py-3">
                            <i class="bi bi-chat-left-text fs-4 d-block mb-1 opacity-50"></i>
                            <span class="small">Belum ada deskripsi untuk buku ini.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection