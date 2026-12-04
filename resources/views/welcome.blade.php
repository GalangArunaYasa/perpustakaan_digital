<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <title>@yield('title', 'Katalog Buku') - {{ config('app.name', 'Perpustakaan Digital') }}</title>
</head>

<body class="bg-light text-dark d-flex flex-column min-vh-100">

    {{-- Navbar (Sudah diperbaiki collapse-nya agar responsif di HP) --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-journal-bookmark-fill fs-4"></i>
                <span>{{ config('app.name', 'Perpustakaan Digital') }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <div class="ms-auto d-flex flex-column flex-lg-row align-items-lg-center gap-2 pt-3 pt-lg-0">
                    @auth
                        <span class="text-secondary small me-lg-2">
                            Halo, <strong class="text-dark">{{ auth()->user()->name }}</strong>
                        </span>
                        <a href="{{ auth()->user()->dashboard_route }}" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-outline-primary rounded-pill px-4">Daftar</a>
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero & Form Pencarian --}}
    <header class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8" data-aos="fade-right">
                    <span class="badge bg-info text-dark fw-semibold rounded-pill px-3 py-2 mb-3">
                        <i class="bi bi-book-half me-1"></i> Katalog Perpustakaan
                    </span>
                    <h1 class="display-6 fw-bold mb-3">Temukan Buku & Referensi Terbaik</h1>
                    <p class="text-white-50 mb-4">
                        Cari koleksi berdasarkan judul, ISBN, penerbit, dan cek ketersediaan stok secara langsung.
                    </p>

                    <form action="{{ route('home') }}#katalog" method="GET" class="bg-white p-2 rounded-4 shadow-sm">
                        <div class="row g-2">
                            <div class="col-12 col-md-5">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="form-control border-0 shadow-none" placeholder="Cari judul, ISBN...">
                            </div>
                            <div class="col-12 col-md-4">
                                <select name="category" class="form-select border-0 bg-light rounded-3">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
                                            {{ $cat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-3 d-grid">
                                <button type="submit" class="btn btn-primary rounded-3 fw-semibold">
                                    <i class="bi bi-search me-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Statistik Ringkas --}}
                <div class="col-lg-4" data-aos="fade-left">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card border-0 rounded-4 text-center p-3 h-100">
                                <i class="bi bi-books text-primary fs-2 mb-1"></i>
                                <h3 class="fw-bold text-dark mb-0">{{ $totalBooks ?? $books->total() }}</h3>
                                <small class="text-secondary">Total Judul</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 rounded-4 text-center p-3 h-100">
                                <i class="bi bi-check-circle-fill text-info fs-2 mb-1"></i>
                                <h3 class="fw-bold text-dark mb-0">{{ $availableBooks ?? 0 }}</h3>
                                <small class="text-secondary">Stok Tersedia</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Filter Pill Kategori --}}
    <section class="bg-white border-bottom py-3">
        <div class="container">
            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1">
                <span class="text-secondary small fw-semibold text-nowrap me-1">Kategori:</span>
                <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}#katalog"
                    class="btn btn-sm rounded-pill px-3 text-nowrap {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ request()->fullUrlWithQuery(['category' => $cat->id, 'page' => null]) }}#katalog"
                        class="btn btn-sm rounded-pill px-3 text-nowrap {{ request('category') == $cat->id ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $cat->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Grid Katalog Buku --}}
    <main id="katalog" class="py-5 flex-grow-1">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1">Katalog Buku</h2>
                    <p class="text-secondary small mb-0">
                        Menampilkan {{ $books->count() }} dari {{ $books->total() }} buku
                    </p>
                </div>

                @if (request()->hasAny(['search', 'category']))
                    <a href="{{ route('home') }}#katalog" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-x-circle me-1"></i> Reset Filter
                    </a>
                @endif
            </div>

            <div class="row g-4">
                @forelse ($books as $book)
                    @php $stok = (int) ($book->stock_tersedia ?? 0); @endphp

                    <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 50 }}">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            {{-- Cover --}}
                            <div class="ratio bg-body-tertiary border-bottom" style="--bs-aspect-ratio: 140%;">
                                @if ($book->cover_url)
                                    <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="object-fit-cover w-100 h-100">
                                @else
                                    <div class="d-flex flex-column justify-content-center align-items-center text-secondary">
                                        <i class="bi bi-book fs-1 text-primary opacity-50 mb-1"></i>
                                        <small>Tanpa Cover</small>
                                    </div>
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge rounded-pill {{ $stok > 0 ? 'bg-info text-dark' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $stok > 0 ? "Tersedia ($stok)" : 'Habis' }}
                                    </span>
                                    @if ($book->bahasa)
                                        <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $book->bahasa }}</span>
                                    @endif
                                </div>

                                <h6 class="fw-bold mb-1 text-truncate" title="{{ $book->judul }}">{{ $book->judul }}</h6>
                                <p class="text-secondary small mb-3 text-truncate">
                                    {{ $book->publisher->nama_penerbit ?? 'Penerbit tidak tercatat' }}
                                </p>

                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                    <small class="text-secondary">{{ $book->tahun_terbit ?: '-' }}</small>
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-detail"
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
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-journal-x display-4 text-primary opacity-50 mb-2 d-block"></i>
                        <h5 class="fw-bold">Buku tidak ditemukan</h5>
                        <p class="text-secondary small">Coba ubah kata kunci atau pilih kategori lain.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $books->links() }}
            </div>
        </div>
    </main>

    {{-- Cukup 1 Modal untuk semua buku --}}
    <div class="modal fade" id="modalDetailBuku" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="mJudul">Judul Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-12 col-md-4">
                            <div class="ratio border rounded-3 bg-body-tertiary overflow-hidden" style="--bs-aspect-ratio: 140%;">
                                <img id="mCover" src="" alt="Cover" class="object-fit-cover w-100 h-100 d-none">
                                <div id="mNoCover" class="d-flex flex-column justify-content-center align-items-center text-secondary">
                                    <i class="bi bi-book fs-1 mb-1"></i>
                                    <small>Tanpa Cover</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-8">
                            <dl class="row small mb-3">
                                <dt class="col-4 text-secondary">Penerbit</dt>
                                <dd class="col-8" id="mPenerbit">-</dd>

                                <dt class="col-4 text-secondary">ISBN</dt>
                                <dd class="col-8" id="mIsbn">-</dd>

                                <dt class="col-4 text-secondary">Bahasa</dt>
                                <dd class="col-8" id="mBahasa">-</dd>

                                <dt class="col-4 text-secondary">Tahun / Hal</dt>
                                <dd class="col-8"><span id="mTahun">-</span> / <span id="mHalaman">-</span></dd>

                                <dt class="col-4 text-secondary">Stok</dt>
                                <dd class="col-8 fw-semibold text-primary" id="mStok">-</dd>
                            </dl>
                            <h6 class="fw-semibold small text-uppercase text-secondary">Deskripsi</h6>
                            <p class="small mb-0" id="mDeskripsi">-</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-dark text-white-50 py-4">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <div class="text-white fw-semibold">
                <i class="bi bi-journal-bookmark-fill text-info me-1"></i> {{ config('app.name', 'Perpustakaan Digital') }}
            </div>
            <div>&copy; {{ date('Y') }} Hak cipta dilindungi.</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });

        // Isi data ke 1 modal saat tombol Detail diklik
        document.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('mJudul').textContent = btn.dataset.judul;
                document.getElementById('mPenerbit').textContent = btn.dataset.penerbit;
                document.getElementById('mIsbn').textContent = btn.dataset.isbn;
                document.getElementById('mBahasa').textContent = btn.dataset.bahasa;
                document.getElementById('mTahun').textContent = btn.dataset.tahun;
                document.getElementById('mHalaman').textContent = btn.dataset.halaman;
                document.getElementById('mStok').textContent = btn.dataset.stok;
                document.getElementById('mDeskripsi').textContent = btn.dataset.deskripsi;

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
</body>

</html>