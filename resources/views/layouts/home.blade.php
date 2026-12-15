<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Buku') - {{ config('app.name', 'Perpustakaan Digital') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('perpus.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg site-nav sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-book"></i></span>
                <span>{{ config('app.name', 'Perpustakaan Digital') }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <i class="bi bi-list fs-3"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <div class="ms-auto d-flex flex-column flex-lg-row align-items-lg-center gap-2 pt-3 pt-lg-0">
                    @auth
                        <span class="small text-muted me-lg-2">
                            Halo, <span class="text-body fw-medium">{{ auth()->user()->name }}</span>
                        </span>
                        <a href="{{ auth()->user()->dashboard_route }}" class="btn btn-primary btn-sm px-3">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Konten halaman --}}
    <div class="flex-grow-1">
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer class="site-footer">
        <div class="container py-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <span class="fw-medium text-body">{{ config('app.name', 'Perpustakaan Digital') }}</span>
            <span>&copy; {{ date('Y') }} Hak cipta dilindungi.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>