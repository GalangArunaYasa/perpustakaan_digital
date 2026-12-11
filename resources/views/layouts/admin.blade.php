<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="{{ asset('css/layouts/admin.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body data-exemplar-page="{{ request()->routeIs('admin.exemplar*') || request()->is('*exemplar*') ? 'true' : 'false' }}"
    data-flash-success="{{ session('success', '') }}" data-flash-error="{{ session('error', '') }}">
    <div class="d-flex min-vh-100">

        <aside class="sidebar offcanvas-lg offcanvas-start border-end" tabindex="-1" id="sidebar"
            aria-labelledby="sidebarLabel">

            <div class="offcanvas-header border-bottom sidebar-header-border">
                <h5 class="offcanvas-title brand-mark fw-bold mb-0" id="sidebarLabel">Admin Panel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3 h-100">

                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : (Route::has('dashboard') ? route('dashboard') : '#') }}"
                    class="d-none d-lg-flex align-items-center text-decoration-none brand-mark fw-bold fs-5 mb-4 px-2 flex-shrink-0">
                    <i class="bi bi-grid-1x2-fill me-2"></i>
                    <span>Admin Panel</span>
                </a>

                <div class="flex-grow-1 overflow-y-auto pe-1">
                    <ul class="nav nav-pills flex-column gap-1">

                        <li class="nav-item">
                            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : (Route::has('dashboard') ? route('dashboard') : '#') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('dashboard*') ? 'active' : '' }}">
                                <i class="bi bi-speedometer2 fs-5"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="mt-3 mb-1 px-3 sidebar-section-label fw-semibold text-uppercase">
                            Master Data
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.category.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('category*') ? 'active' : '' }}">
                                <i class="bi bi-tags fs-5"></i>
                                <span>Kelola Kategori</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.publisher.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('publisher*') ? 'active' : '' }}">
                                <i class="bi bi-building fs-5"></i>
                                <span>Kelola Publisher</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.author.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('author*') ? 'active' : '' }}">
                                <i class="bi bi-pen fs-5"></i>
                                <span>Kelola Penulis</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.rak.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('rak*') ? 'active' : '' }}">
                                <i class="bi bi-bookshelf fs-5"></i>
                                <span>Kelola Rak</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.book.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('book*') ? 'active' : '' }}">
                                <i class="bi bi-book fs-5"></i>
                                <span>Kelola Buku</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.book-file.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('file*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark fs-5"></i>
                                <span>Berkas Digital</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mt-auto pt-2 border-top flex-shrink-0 sidebar-footer-divider">
                    <div class="sidebar-section-label fw-semibold text-uppercase mt-1 mb-1 px-3">
                        Lainnya
                    </div>

                    <ul class="nav nav-pills flex-column gap-1 mb-2">
                        <li class="nav-item">
                            <a href="{{ Route::has('admin.laporan.index') ? route('admin.laporan.index') : '#' }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('laporan*') ? 'active' : '' }}">
                                <i class="bi bi-people fs-5"></i>
                                <span>Kelola Petugas</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ Route::has('admin.laporan.index') ? route('admin.laporan.index') : '#' }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('laporan*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-bar-graph fs-5"></i>
                                <span>Laporan</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ Route::has('admin.pengaturan.index') ? route('admin.pengaturan.index') : '#' }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('pengaturan*') ? 'active' : '' }}">
                                <i class="bi bi-gear fs-5"></i>
                                <span>Pengaturan</span>
                            </a>
                        </li>
                    </ul>

                    <div class="pt-2 border-top sidebar-footer-divider">
                        <div class="dropdown dropup w-100">
                            <button type="button"
                                class="nav-link w-100 d-flex align-items-center justify-content-between gap-2 px-3 py-2 rounded-3 text-start border-0 bg-transparent {{ request()->is('profile*') ? 'active' : '' }}"
                                data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                <span class="d-flex align-items-center gap-3 text-truncate">
                                    <i class="bi bi-person-circle fs-5"></i>
                                    <span class="text-truncate">{{ auth()->user()->name ?? 'Admin' }}</span>
                                </span>
                                <i class="bi bi-chevron-up small"></i>
                            </button>

                            <ul class="dropdown-menu w-100 shadow-sm mb-1">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 {{ request()->is('profile*') ? 'active' : '' }}"
                                        href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}">
                                        <i class="bi bi-person"></i>
                                        <span>Profil</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item logout-link d-flex align-items-center gap-2 py-2 text-danger">
                                            <i class="bi bi-box-arrow-right"></i>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </aside>

        <div class="d-flex flex-column flex-grow-1 min-w-0">

            <nav class="navbar topbar-nav border-bottom px-3 py-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <h5 class="mb-0 fw-semibold topbar-title">
                        @yield('title', 'Dashboard')
                    </h5>
                </div>

                @hasSection('header-actions')
                    <div class="d-flex align-items-center gap-2">
                        @yield('header-actions')
                    </div>
                @endif
            </nav>

            <main class="container-fluid p-4 flex-grow-1">
                @yield('content')
            </main>

            <footer class="footer-bar border-top px-4 py-3 small">
                &copy; {{ date('Y') }} Admin Panel
            </footer>

        </div>

    </div>

    @if (session('confirm_delete'))
        @php
            $confirmation = session('confirm_delete');
        @endphp

        <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">

                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus Buku</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ $confirmation['message'] }}
                        </div>

                        <p class="mb-2">
                            Buku: <strong>{{ $confirmation['judul'] }}</strong>
                        </p>

                        <p class="text-secondary small mb-0">
                            Pilih tindakan yang ingin dilakukan.
                        </p>
                    </div>

                    <div class="modal-footer flex-column">
                        <form action="{{ route('admin.book.destroy', $confirmation['id']) }}" method="POST" class="w-100">
                            @csrf
                            @method('DELETE')

                            <button type="submit" name="force" value="1" class="btn btn-danger w-100"
                                onclick="return confirm('Apakah kamu yakin ingin menghapus buku beserta seluruh data eksemplarnya secara permanen?')">
                                <i class="bi bi-trash me-1"></i>
                                Hapus Buku dan Semua Eksemplar
                            </button>
                        </form>

                        <a href="{{ route('admin.exemplar.index', ['book_id' => $confirmation['id']]) }}"
                            class="btn btn-outline-primary w-100">
                            <i class="bi bi-list-ul me-1"></i>
                            Kelola Eksemplar Secara Manual
                        </a>

                        <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">
                            Batal
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/layouts/admin.js') }}"></script>

    @stack('scripts')
    @if (session('warning'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Akses Ditolak',
                text: @json(session('warning')),
            });
        </script>
    @endif

</body>

</html>