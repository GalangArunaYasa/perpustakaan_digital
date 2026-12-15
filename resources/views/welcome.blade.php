@extends('layouts.home')

@section('title', 'Katalog Buku')

@section('content')

    {{-- Hero & pencarian --}}
    <header class="hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow">Katalog Perpustakaan</span>
                    <h1 class="mb-2">Temukan buku dan referensi yang Anda butuhkan</h1>
                    <p class="text-muted mb-4">
                        Cari berdasarkan judul, ISBN, atau penerbit, lalu cek ketersediaan stoknya.
                    </p>

                    <form action="{{ route('home') }}#katalog" method="GET" class="search-box">
                        <div class="row g-0 align-items-center">
                            <div class="col-12 col-md-5">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="form-control" placeholder="Cari judul atau ISBN">
                            </div>
                            <div class="col-12 col-md-4">
                                <select name="category" class="form-select">
                                    <option value="">Semua kategori</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
                                            {{ $cat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-3 d-grid ps-md-2 pt-2 pt-md-0">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search me-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat">
                                <div class="num">{{ $totalBooks ?? $books->total() }}</div>
                                <div class="lbl">Total judul</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat">
                                <div class="num">{{ $availableBooks ?? 0 }}</div>
                                <div class="lbl">Stok tersedia</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Filter kategori --}}
    <section class="filter-bar py-3">
        <div class="container">
            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}#katalog"
                    class="chip {{ !request('category') ? 'active' : '' }}">Semua</a>
                @foreach ($categories as $cat)
                    <a href="{{ request()->fullUrlWithQuery(['category' => $cat->id, 'page' => null]) }}#katalog"
                        class="chip {{ request('category') == $cat->id ? 'active' : '' }}">
                        {{ $cat->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Daftar buku --}}
    <main id="katalog" class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <h2 class="h5 fw-semibold mb-1">Koleksi buku</h2>
                    <p class="text-muted small mb-0">
                        Menampilkan {{ $books->count() }} dari {{ $books->total() }} buku
                    </p>
                </div>

                @if (request()->hasAny(['search', 'category']))
                    <a href="{{ route('home') }}#katalog" class="btn btn-line btn-sm px-3">
                        <i class="bi bi-x-lg me-1"></i> Reset filter
                    </a>
                @endif
            </div>

            <div class="row g-4">
                @forelse ($books as $book)
                    @php $stok = (int) ($book->stock_tersedia ?? 0); @endphp

                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="book-card">
                            <div class="ratio book-cover" style="--bs-aspect-ratio: 135%;">
                                @if ($book->cover_url)
                                    <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}"
                                        class="object-fit-cover w-100 h-100" loading="lazy">
                                @else
                                    <div class="d-flex flex-column justify-content-center align-items-center">
                                        <i class="bi bi-book fs-2 mb-1"></i>
                                        <small>Tanpa cover</small>
                                    </div>
                                @endif
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="status {{ $stok > 0 ? 'ok' : '' }}">
                                        {{ $stok > 0 ? "Tersedia ($stok)" : 'Habis' }}
                                    </span>
                                    @if ($book->bahasa)
                                        <span class="tag">{{ $book->bahasa }}</span>
                                    @endif
                                </div>

                                <h3 class="book-title text-truncate" title="{{ $book->judul }}">{{ $book->judul }}</h3>
                                <p class="text-muted small mb-3 text-truncate">
                                    {{ $book->publisher->nama_penerbit ?? 'Penerbit tidak tercatat' }}
                                </p>

                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <small class="text-muted">{{ $book->tahun_terbit ?: '-' }}</small>
                                    <button type="button" class="btn btn-line btn-sm px-3 btn-detail"
                                        data-bs-toggle="modal" data-bs-target="#modalDetailBuku"
                                        data-judul="{{ $book->judul }}"
                                        data-cover="{{ $book->cover_url ?? '' }}"
                                        data-penerbit="{{ $book->publisher->nama_penerbit ?? '-' }}"
                                        data-isbn="{{ $book->isbn ?: '-' }}"
                                        data-bahasa="{{ $book->bahasa ?: '-' }}"
                                        data-tahun="{{ $book->tahun_terbit ?: '-' }}"
                                        data-halaman="{{ $book->jumlah_halaman ? $book->jumlah_halaman . ' hlm' : '-' }}"
                                        data-stok="{{ $stok }} / {{ $book->total_stock ?? $stok }} buku"
                                        data-deskripsi="{{ $book->deskripsi ?: 'Belum ada deskripsi.' }}">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-journal-x display-5 text-muted opacity-50 d-block mb-2"></i>
                        <h5 class="fw-semibold">Buku tidak ditemukan</h5>
                        <p class="text-muted small">Coba ubah kata kunci atau pilih kategori lain.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $books->links() }}
            </div>
        </div>
    </main>

    {{-- Modal detail (dipakai bersama) --}}
    <div class="modal fade" id="modalDetailBuku" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="mJudul">Judul Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-12 col-md-4">
                            <div class="ratio book-cover rounded-3 overflow-hidden" style="--bs-aspect-ratio: 135%;">
                                <img id="mCover" src="" alt="Cover" class="object-fit-cover w-100 h-100 d-none">
                                <div id="mNoCover" class="d-flex flex-column justify-content-center align-items-center">
                                    <i class="bi bi-book fs-2 mb-1"></i>
                                    <small>Tanpa cover</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-8">
                            <dl class="row small mb-3 detail-list">
                                <dt class="col-4">Penerbit</dt>
                                <dd class="col-8" id="mPenerbit">-</dd>

                                <dt class="col-4">ISBN</dt>
                                <dd class="col-8" id="mIsbn">-</dd>

                                <dt class="col-4">Bahasa</dt>
                                <dd class="col-8" id="mBahasa">-</dd>

                                <dt class="col-4">Tahun / Halaman</dt>
                                <dd class="col-8"><span id="mTahun">-</span> / <span id="mHalaman">-</span></dd>

                                <dt class="col-4">Stok</dt>
                                <dd class="col-8 fw-semibold" style="color: var(--pp-accent)" id="mStok">-</dd>
                            </dl>
                            <h6 class="small text-uppercase text-muted fw-semibold">Deskripsi</h6>
                            <p class="small mb-0" id="mDeskripsi">-</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', () => {
                const set = (id, v) => document.getElementById(id).textContent = v;
                set('mJudul', btn.dataset.judul);
                set('mPenerbit', btn.dataset.penerbit);
                set('mIsbn', btn.dataset.isbn);
                set('mBahasa', btn.dataset.bahasa);
                set('mTahun', btn.dataset.tahun);
                set('mHalaman', btn.dataset.halaman);
                set('mStok', btn.dataset.stok);
                set('mDeskripsi', btn.dataset.deskripsi);

                const img = document.getElementById('mCover');
                const noCover = document.getElementById('mNoCover');
                if (btn.dataset.cover) {
                    img.src = btn.dataset.cover;
                    img.classList.remove('d-none');
                    noCover.classList.add('d-none');
                } else {
                    img.classList.add('d-none');
                    noCover.classList.remove('d-none');
                }
            });
        });
    </script>
@endpush