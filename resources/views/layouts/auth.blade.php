<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') - {{ config('app.name', 'Aplikasi') }}</title>

    {{-- Bootstrap 5.3 & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body">

    <main class="container-fluid min-vh-100 p-0">
        <div class="row g-0 min-vh-100">

            {{-- Panel Kiri: Informasi --}}
            <div class="col-12 col-lg-6 bg-success text-white d-flex flex-column justify-content-between p-4 p-md-5">
                <div class="d-flex align-items-center gap-2 fw-semibold fs-5">
                    <i class="bi bi-layers-half fs-4"></i>
                    <span>{{ config('app.name', 'Aplikasi') }}</span>
                </div>

                <div class="my-4 my-lg-0" style="max-width: 460px;">
                    @yield('panel-info')
                </div>

                <div class="small text-white-50">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Aplikasi') }}. Seluruh hak cipta dilindungi.
                </div>
            </div>

            {{-- Panel Kanan: Form --}}
            <div class="col-12 col-lg-6 bg-light d-flex align-items-center justify-content-center p-4 p-md-5">
                <div class="w-100" style="max-width: 420px;">
                    @yield('content')
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>