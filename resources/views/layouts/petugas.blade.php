<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    {{-- DataTables Bootstrap 5 CSS --}}
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    {{-- SweetAlert2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        .sidebar-link {
            transition: all 0.2s ease-in-out;
        }

        .sidebar-link:hover {
            background-color: #f8f9fa;
            color: #0d6efd !important;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            align-self: flex-start;
            flex-shrink: 0;
        }
    </style>
</head>

<body class="bg-light">

    <div class="d-flex min-vh-100">

        {{-- Sidebar --}}
        <aside class="sidebar offcanvas-lg offcanvas-start bg-white border-end flex-shrink-0" tabindex="-1" id="sidebar"
            style="width: 250px;">

            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title text-primary fw-bold">Admin Panel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">

                <a href="#" class="text-decoration-none text-primary fw-bold fs-5 mb-4">
                    <i class="bi bi-grid-1x2-fill me-2"></i>
                    Admin Panel
                </a>

                <ul class="nav nav-pills flex-column gap-1">

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->is('dashboard*') ? 'active' : 'text-secondary' }}">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard
                        </a>
                    </li>


                    <ul class="nav nav-pills flex-column gap-1">
                        <!-- Judul Kategori Menu -->
                        <li class="text-uppercase text-muted fw-bold mt-4 mb-2 px-3"
                            style="font-size: 0.72rem; letter-spacing: 0.08em;">
                            Master Data
                        </li>

                        <!-- Menu Kelola Kategori -->
                        <li class="nav-item">
                            <a href="{{ route('admin.category.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('category*') ? 'active fw-semibold shadow-sm' : 'text-secondary sidebar-link' }}">
                                <i class="bi bi-tags fs-5"></i>
                                <span>Kelola Kategori</span>
                            </a>
                        </li>

                        <!-- Menu Kelola Publisher/penerbit -->
                        <li class="nav-item">
                            <a href="{{ route('admin.publisher.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('publisher*') ? 'active fw-semibold shadow-sm' : 'text-secondary sidebar-link' }}">
                                <i class="bi bi-building fs-5"></i>
                                <span>Kelola Publisher</span>
                            </a>
                        </li>

                        <!-- Menu Kelola Author/Penulis -->
                        <li class="nav-item">
                            <a href="{{ route('admin.author.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('author*') ? 'active fw-semibold shadow-sm' : 'text-secondary sidebar-link' }}">
                                <i class="bi bi-pen fs-5"></i>
                                <span>Kelola Penulis</span>
                            </a>
                        </li>

                        {{-- Kelola Buku --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.book.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('book*') ? 'active fw-semibold shadow-sm' : 'text-secondary sidebar-link' }}">
                                <i class="bi bi-book fs-5"></i>
                                <span>Kelola Buku</span>
                            </a>
                        </li>
                    </ul>





                    <li class="text-secondary small fw-semibold mt-4 mb-2 px-3">
                        LAINNYA
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->is('laporan*') ? 'active' : 'text-secondary' }}">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i>
                            Laporan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->is('pengaturan*') ? 'active' : 'text-secondary' }}">
                            <i class="bi bi-gear me-2"></i>
                            Pengaturan
                        </a>
                    </li>

                </ul>

                <div class="mt-auto pt-3 border-top">

                    <div class="dropup">
                        <a href="#" class="nav-link text-secondary d-flex align-items-center gap-2"
                            data-bs-toggle="dropdown">

                            <i class="bi bi-person-circle fs-4"></i>
                            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                            <i class="bi bi-chevron-up ms-auto"></i>

                        </a>

                        <ul class="dropdown-menu w-100 shadow-sm">

                            <li>
                                <a href="#" class="dropdown-item">Profil</a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        Keluar
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div>

                </div>

            </div>
        </aside>

        {{-- Area utama --}}
        <div class="d-flex flex-column flex-grow-1">

            <nav class="navbar bg-white border-bottom px-3 py-3">

                <div class="d-flex align-items-center gap-3">

                    <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <h5 class="mb-0 fw-semibold">
                        @yield('title', 'Dashboard')
                    </h5>

                </div>

            </nav>

            <main class="container-fluid p-4 flex-grow-1">
                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-3 text-secondary small">
                &copy; {{ date('Y') }} Admin Panel
            </footer>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- DataTables --}}
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    {{-- DataTables Bootstrap 5 --}}
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Notifikasi Session Laravel --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0d6efd',
                    timer: 3000,
                    timerProgressBar: true
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: @json(session('error')),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            @endif

    });
    </script>

    @stack('scripts')

</body>

</html>