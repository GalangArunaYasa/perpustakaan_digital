@extends('layouts.auth')

@section('title', 'Masuk')

@section('panel-info')
    <div class="d-flex flex-column justify-content-between h-100">
        <div>
            <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 text-white rounded-pill px-3 py-2 mb-4 fw-medium">
                <i class="bi bi-grid-1x2-fill me-1"></i> Ruang Kerja Terpadu
            </span>

            <h1 class="display-6 fw-bold mb-3 lh-sm">
                Kelola aktivitas lebih terarah dalam satu tempat.
            </h1>

            <p class="lead text-white-75 mb-5 fs-6">
                Masuk untuk mengakses ruang kerja, memantau progres, dan melanjutkan pekerjaan Anda dengan cepat dan aman.
            </p>

            <div class="d-grid gap-3">
                <div class="d-flex align-items-start p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-layers-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-white mb-1">Akses Modul Cepat</h6>
                        <p class="small text-white-75 mb-0">Masuk langsung ke seluruh modul dan data terbaru tanpa hambatan.</p>
                    </div>
                </div>

                <div class="d-flex align-items-start p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-shield-check fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-white mb-1">Sesi Terlindungi</h6>
                        <p class="small text-white-75 mb-0">Autentikasi standar dengan perlindungan sesi yang aman.</p>
                    </div>
                </div>

                <div class="d-flex align-items-start p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-phone-flip fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-white mb-1">Responsif Lintas Perangkat</h6>
                        <p class="small text-white-75 mb-0">Nyaman digunakan baik di layar desktop maupun perangkat mobile.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        {{-- Aksen Garis Atas --}}
        <div class="bg-primary" style="height: 4px;"></div>

        <div class="card-body p-4 p-sm-5">
            {{-- Header Form --}}
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary mb-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-box-arrow-in-right fs-4"></i>
                </div>
                <h2 class="h4 fw-bold text-dark mb-1">Masuk ke Akun</h2>
                <p class="text-muted small mb-0">Silakan masukkan email dan password Anda.</p>
            </div>

            {{-- Status Sesi --}}
            @if (session('status'))
                <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info-emphasis rounded-3 py-2 px-3 small d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-info-circle-fill me-2 fs-6"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login.process') }}" novalidate>
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-secondary mb-1">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control bg-light border-start-0 ps-0 rounded-end-3 py-2 @error('email') is-invalid @enderror"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            autofocus>
                        <div class="invalid-feedback">
                            @error('email') {{ $message }} @else Masukkan format email yang valid. @enderror
                        </div>
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-2">
                    <label for="password" class="form-label small fw-semibold text-secondary mb-1">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control bg-light border-start-0 border-end-0 ps-0 py-2 @error('password') is-invalid @enderror"
                            placeholder="Masukkan password Anda"
                            autocomplete="current-password"
                            required>
                        <button
                            type="button"
                            id="togglePassword"
                            class="btn bg-light border border-start-0 text-muted rounded-end-3 px-3"
                            aria-label="Tampilkan atau sembunyikan password"
                            tabindex="-1">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                        <div class="invalid-feedback">
                            @error('password') {{ $message }} @else Password wajib diisi. @enderror
                        </div>
                    </div>
                </div>

                {{-- Indikator Caps Lock --}}
                <div id="capsLockWarning" class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning-emphasis py-2 px-3 rounded-3 small mb-3 d-none">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <strong>Caps Lock</strong> sedang aktif
                </div>

                {{-- Ingat Saya & Lupa Password --}}
                <div class="d-flex justify-content-between align-items-center mb-4 small mt-3">
                    <div class="form-check mb-0">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ Route::has('password.request') ? route('password.request') : '#' }}" class="text-primary text-decoration-none fw-medium">
                        Lupa password?
                    </a>
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-2.5 fw-semibold rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                    <span id="btnText">Masuk</span>
                    <i class="bi bi-arrow-right" id="btnIcon"></i>
                    <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            {{-- Divider --}}
            <div class="position-relative my-4">
                <hr class="text-muted opacity-25">
                <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">
                    atau
                </span>
            </div>

            {{-- Link Register --}}
            <p class="text-center text-muted small mb-0">
                Belum punya akun?
                <a href="{{ Route::has('register') ? route('register') : '/register' }}" class="text-primary text-decoration-none fw-semibold ms-1">
                    Daftar sekarang
                </a>
            </p>
        </div>
    </div>

    {{-- Optional Styling & Micro-interactions --}}
    <style>
        .input-group-text,
        .form-control,
        #togglePassword {
            border-color: #e2e8f0;
            transition: all 0.2s ease-in-out;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control,
        .input-group:focus-within #togglePassword {
            background-color: #ffffff !important;
            border-color: var(--bs-primary);
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.12);
            border-radius: 0.5rem;
        }
        .form-control:focus {
            box-shadow: none;
        }
        .py-2\.5 {
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            const capsWarning = document.getElementById('capsLockWarning');
            const form = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            const btnSpinner = document.getElementById('btnSpinner');

            // 1. Toggle Visibility Password
            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.classList.toggle('bi-eye', !isPassword);
                    toggleIcon.classList.toggle('bi-eye-slash', isPassword);
                });
            }

            // 2. Deteksi Caps Lock
            if (passwordInput && capsWarning) {
                passwordInput.addEventListener('keyup', function (e) {
                    if (e.getModifierState && e.getModifierState('CapsLock')) {
                        capsWarning.classList.remove('d-none');
                    } else {
                        capsWarning.classList.add('d-none');
                    }
                });
            }

            // 3. Validasi Submit & Loading State
            if (form) {
                form.addEventListener('submit', function (e) {
                    if (!form.checkValidity()) {
                        e.preventDefault();
                        e.stopPropagation();
                    } else if (submitBtn) {
                        submitBtn.disabled = true;
                        if (btnText) btnText.textContent = 'Memproses...';
                        if (btnIcon) btnIcon.classList.add('d-none');
                        if (btnSpinner) btnSpinner.classList.remove('d-none');
                    }
                    form.classList.add('was-validated');
                });
            }
        });
    </script>
    @endpush
@endsection