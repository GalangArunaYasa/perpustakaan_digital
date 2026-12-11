<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Masuk') | Litera-See</title>

    {{-- Bootstrap 5.3 & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            /* Padding menyesuaikan lebar layar secara otomatis */
            --auth-pad-x: clamp(1.25rem, 4vw, 4rem);
            --auth-pad-y: clamp(1rem, 4vh, 3rem);
        }

        html, body { height: 100%; }

        /* Mobile & tablet: tinggi minimal 1 layar, boleh memanjang jika konten banyak */
        .auth-shell { min-height: 100vh; min-height: 100dvh; }

        .auth-panel {
            padding: var(--auth-pad-y) var(--auth-pad-x);
        }

        /* Desktop: kunci tepat 1 layar, tanpa scroll halaman */
        @media (min-width: 992px) {
            body { overflow: hidden; }
            .auth-shell,
            .auth-panel {
                height: 100vh;
                height: 100dvh;
            }
            /* Jaga-jaga: di layar sangat pendek, scroll hanya di dalam panel (konten tidak terpotong) */
            .auth-panel { overflow-y: auto; }
        }

        /* Layar pendek (laptop kecil / landscape): rapatkan jarak */
        @media (max-height: 720px) {
            :root { --auth-pad-y: 1rem; }
        }

        .auth-info { max-width: 480px; }
        .auth-form { max-width: 420px; }
    </style>
</head>
<body class="bg-light">

    <main class="container-fluid p-0">
        <div class="row g-0 auth-shell">

            {{-- Panel Kiri: Informasi (hanya tampil di desktop agar mobile tidak perlu scroll) --}}
            <div class="auth-panel col-lg-6 d-none d-lg-flex flex-column bg-white text-dark border-end border-light-subtle">
                <div class="d-flex align-items-center gap-2 fw-bold fs-5 text-dark">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary" style="width: 38px; height: 38px;">
                        <i class="bi bi-layers-half fs-5"></i>
                    </span>
                    <span>{{ config('app.name', 'Litera-See') }}</span>
                </div>

                {{-- my-auto: terpusat vertikal, tapi tidak terpotong di atas saat konten tinggi --}}
                <div class="auth-info w-100 my-auto mx-auto py-3">
                    @yield('panel-info')
                </div>

                <div class="small text-secondary">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Litera-See') }}. Seluruh hak cipta dilindungi.
                </div>
            </div>

            {{-- Panel Kanan: Form --}}
            <div class="auth-panel col-12 col-lg-6 d-flex flex-column bg-light">

                {{-- Brand ringkas untuk mobile/tablet (karena panel kiri disembunyikan) --}}
                <div class="d-flex d-lg-none align-items-center justify-content-center gap-2 fw-bold fs-5 text-dark">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary" style="width: 38px; height: 38px;">
                        <i class="bi bi-layers-half fs-5"></i>
                    </span>
                    <span>{{ config('app.name', 'Litera-See') }}</span>
                </div>

                <div class="auth-form w-100 my-auto mx-auto py-3">
                    @yield('content')
                </div>

                <div class="d-lg-none text-center small text-secondary">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Litera-See') }}
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>