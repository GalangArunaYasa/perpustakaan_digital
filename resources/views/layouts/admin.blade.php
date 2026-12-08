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
    {{-- DataTables Bootstrap 5 CSS --}}
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    {{-- SweetAlert2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --surface-white: #ffffff;
            --surface-mist: #f4f6f9;
            --surface-hover: #edf2f7;
            --surface-active: #e6eff8;
            --border-subtle: #e2e8f0;
            --text-slate: #475569;
            --text-slate-muted: #64748b;
            --text-ink: #1e293b;
            --accent-blue: #3b6ea5;
            --accent-blue-soft: #2b5888;
        }

        body {
            background-color: var(--surface-mist);
            color: var(--text-ink);
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            width: 256px;
            overflow: hidden;
            align-self: flex-start;
            flex-shrink: 0;
            background-color: var(--surface-white) !important;
            border-color: var(--border-subtle) !important;
        }

        .brand-mark {
            color: var(--accent-blue-soft) !important;
        }

        .sidebar-section-label {
            color: var(--text-slate-muted);
            font-size: 0.72rem;
            letter-spacing: 0.06em;
        }

        .sidebar .nav-link {
            color: var(--text-slate);
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .sidebar .nav-link i {
            color: var(--text-slate-muted);
            transition: color 0.18s ease;
        }

        .sidebar .nav-link:not(.active):hover {
            background-color: var(--surface-hover);
            color: var(--accent-blue-soft);
        }

        .sidebar .nav-link:not(.active):hover i {
            color: var(--accent-blue);
        }

        .sidebar .nav-link.active,
        .nav-pills .nav-link.active {
            background-color: var(--surface-active);
            color: var(--accent-blue-soft);
            font-weight: 600;
        }

        .sidebar .nav-link.active i,
        .nav-pills .nav-link.active i {
            color: var(--accent-blue);
        }

        .topbar-nav,
        .footer-bar {
            background-color: var(--surface-white) !important;
            border-color: var(--border-subtle) !important;
        }

        .btn-menu-toggle {
            background-color: var(--surface-mist);
            border: 1px solid var(--border-subtle);
            color: var(--text-slate);
        }

        .btn-menu-toggle:hover {
            background-color: var(--surface-hover);
            color: var(--accent-blue-soft);
        }

        .logout-link {
            color: var(--text-slate);
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .logout-link:hover {
            background-color: #f1f5f9;
            color: #526071;
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="d-flex min-vh-100">

        {{-- Sidebar --}}
        <aside class="sidebar offcanvas-lg offcanvas-start border-end" tabindex="-1" id="sidebar"
            aria-labelledby="sidebarLabel">

            <div class="offcanvas-header border-bottom" style="border-color: var(--border-subtle) !important;">
                <h5 class="offcanvas-title brand-mark fw-bold mb-0" id="sidebarLabel">Admin Panel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3 h-100">

                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : (Route::has('dashboard') ? route('dashboard') : '#') }}"
                    class="d-none d-lg-flex align-items-center text-decoration-none brand-mark fw-bold fs-5 mb-4 px-2 flex-shrink-0">
                    <i class="bi bi-grid-1x2-fill me-2"></i>
                    <span>Admin Panel</span>
                </a>

                {{-- Menu Utama & Master Data (Tanpa Dropdown) --}}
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
                        <li class="nav-item">
                            <a href="{{ route('admin.exemplar.index') }}"
                                class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('exemplar*') ? 'active' : '' }}">
                                <i class="bi bi-mailbox fs-5"></i>
                                <span>Exemplar</span>
                            </a>
                        </li>

                    </ul>
                </div>

                {{-- Bagian Bawah Terkunci: LAINNYA + Aksi Akun (Tanpa Dropdown) --}}
                <div class="mt-auto pt-2 border-top flex-shrink-0"
                    style="border-color: var(--border-subtle) !important;">
                    <div class="sidebar-section-label fw-semibold text-uppercase mt-1 mb-1 px-3">
                        Lainnya
                    </div>

                    <ul class="nav nav-pills flex-column gap-1 mb-2">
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

                    <div class="pt-2 border-top d-flex flex-column gap-1"
                        style="border-color: var(--border-subtle) !important;">
                        <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}"
                            class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 {{ request()->is('profile*') ? 'active' : '' }}">
                            <i class="bi bi-person-circle fs-5"></i>
                            <span class="text-truncate">{{ auth()->user()->name ?? 'Admin' }}</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                class="logout-link btn w-100 d-flex align-items-center gap-3 px-3 py-2 rounded-3 text-start border-0 bg-transparent">
                                <i class="bi bi-box-arrow-right fs-5"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </aside>

        {{-- Area utama --}}
        <div class="d-flex flex-column flex-grow-1 min-w-0">

            <nav class="navbar topbar-nav border-bottom px-3 py-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <h5 class="mb-0 fw-semibold" style="color: var(--text-ink);">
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

            <footer class="footer-bar border-top px-4 py-3 small" style="color: var(--text-slate-muted);">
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

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('confirmDeleteModal');

                if (modal) {
                    new bootstrap.Modal(modal).show();
                }
            });
        </script>
    @endif


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- DataTables --}}
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    {{-- DataTables Bootstrap 5 --}}
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>
    {{-- Tom Select --}}
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Notifikasi Session Laravel --}}
    {{-- Di dalam

    <head> atau sebelum
</body> --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Konfirmasi hapus untuk semua form dengan class .form-delete
        document.querySelectorAll('form.form-delete').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault(); // Mencegah popup bawaan browser / submit langsung

                const label = form.getAttribute('data-label') || 'data ini';

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: `Anda akan menghapus ${label}. Tindakan ini tidak dapat dibatalkan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Kirim form jika user klik "Ya, hapus"
                    }
                });
            });
        });

        // 2. Notifikasi flash message dari Laravel session (opsional, menggantikan alert() / session flash)
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: @json(session('error'))
            });
        @endif
});
</script>

@stack('scripts')

</body>

</html>