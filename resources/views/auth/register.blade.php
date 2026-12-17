@extends('layouts.auth')

@section('title', 'Daftar')

@section('panel-info')
    <div class="d-flex flex-column justify-content-between h-100 bg-white text-dark rounded-4 p-4 p-sm-5 border border-light-subtle shadow-sm">
        <div class="py-2 py-lg-3">
            <span class="badge bg-primary bg-opacity-10 border border-primary border-opacity-25 text-primary rounded-pill px-3 py-2 mb-4 fw-medium">
                <i class="bi bi-person-plus-fill me-1"></i> Akun Baru
            </span>

            <h1 class="display-6 fw-bold text-dark mb-3 lh-sm">
                Mulai kelola aktivitas Anda.
            </h1>

            <p class="text-secondary mb-5 lh-lg">
                Buat akun untuk mengakses ruang kerja.
            </p>

            <div class="d-grid gap-4">
                <div class="d-flex align-items-center p-4 rounded-4 bg-light border border-light-subtle">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary me-3" style="width: 44px; height: 44px;">
                        <i class="bi bi-lightning-charge-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-dark mb-1">Registrasi Cepat</h6>
                        <p class="small text-secondary mb-0">Siap dipakai dalam hitungan detik.</p>
                    </div>
                </div>

                <div class="d-flex align-items-center p-4 rounded-4 bg-light border border-light-subtle">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary me-3" style="width: 44px; height: 44px;">
                        <i class="bi bi-shield-check fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-dark mb-1">Sesi Terlindungi</h6>
                        <p class="small text-secondary mb-0">Autentikasi dengan sesi aman.</p>
                    </div>
                </div>

                <div class="d-flex align-items-center p-4 rounded-4 bg-light border border-light-subtle">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary me-3" style="width: 44px; height: 44px;">
                        <i class="bi bi-phone-flip fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-dark mb-1">Responsif</h6>
                        <p class="small text-secondary mb-0">Nyaman di desktop maupun mobile.</p>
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
                    <i class="bi bi-person-plus fs-4"></i>
                </div>
                <h2 class="h4 fw-bold text-dark mb-1">Daftar Akun</h2>
                <p class="text-muted small mb-0">Lengkapi data di bawah ini.</p>
            </div>

            <form id="registerForm" method="POST" action="{{ Route::has('register.process') ? route('register.process') : (Route::has('register') ? route('register') : '/register') }}" novalidate>
                @csrf

                {{-- Nama --}}
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-secondary mb-1">Nama Lengkap<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3">
                            <i class="bi bi-person"></i>
                        </span>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control bg-light border-start-0 ps-0 rounded-end-3 py-2 @error('name') is-invalid @enderror"
                            placeholder="Nama lengkap Anda"
                            autocomplete="name"
                            required
                            autofocus>
                        <div class="invalid-feedback">
                            @error('name') {{ $message }} @else Nama wajib diisi. @enderror
                        </div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-secondary mb-1">Alamat Email<span class="text-danger">*</span></label>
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
                            required>
                        <div class="invalid-feedback">
                            @error('email') {{ $message }} @else Masukkan format email yang valid. @enderror
                        </div>
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-2">
                    <label for="password" class="form-label small fw-semibold text-secondary mb-1">Password<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control bg-light border-start-0 border-end-0 ps-0 py-2 @error('password') is-invalid @enderror"
                            placeholder="Buat password"
                            autocomplete="new-password"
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

                {{-- Konfirmasi Password --}}
                <div class="mb-4 mt-3">
                    <label for="password_confirmation" class="form-label small fw-semibold text-secondary mb-1">Konfirmasi Password<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control bg-light border-start-0 border-end-0 ps-0 py-2 @error('password_confirmation') is-invalid @enderror"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required>
                        <button
                            type="button"
                            id="togglePasswordConfirm"
                            class="btn bg-light border border-start-0 text-muted rounded-end-3 px-3"
                            aria-label="Tampilkan atau sembunyikan konfirmasi password"
                            tabindex="-1">
                            <i class="bi bi-eye" id="togglePasswordConfirmIcon"></i>
                        </button>
                        <div class="invalid-feedback">
                            @error('password_confirmation') {{ $message }} @else Konfirmasi password harus sesuai. @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-2.5 fw-semibold rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                    <span id="btnText">Daftar</span>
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

            {{-- Link Login --}}
            <p class="text-center text-muted small mb-0">
                Sudah punya akun?
                <a href="{{ Route::has('login') ? route('login') : '/login' }}" class="text-primary text-decoration-none fw-semibold ms-1">
                    Masuk sekarang
                </a>
            </p>
        </div>
    </div>

    {{-- Optional Styling & Micro-interactions --}}
    <style>
        .input-group-text,
        .form-control,
        #togglePassword,
        #togglePasswordConfirm {
            border-color: #e2e8f0;
            transition: all 0.2s ease-in-out;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control,
        .input-group:focus-within #togglePassword,
        .input-group:focus-within #togglePasswordConfirm {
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
            const confirmInput = document.getElementById('password_confirmation');
            const toggleBtn = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            const toggleConfirmBtn = document.getElementById('togglePasswordConfirm');
            const toggleConfirmIcon = document.getElementById('togglePasswordConfirmIcon');
            const capsWarning = document.getElementById('capsLockWarning');
            const form = document.getElementById('registerForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            const btnSpinner = document.getElementById('btnSpinner');

            function bindToggle(btn, input, icon) {
                if (btn && input && icon) {
                    btn.addEventListener('click', function () {
                        const isPassword = input.type === 'password';
                        input.type = isPassword ? 'text' : 'password';
                        icon.classList.toggle('bi-eye', !isPassword);
                        icon.classList.toggle('bi-eye-slash', isPassword);
                    });
                }
            }

            bindToggle(toggleBtn, passwordInput, toggleIcon);
            bindToggle(toggleConfirmBtn, confirmInput, toggleConfirmIcon);

            function bindCapsLock(input) {
                if (input && capsWarning) {
                    input.addEventListener('keyup', function (e) {
                        if (e.getModifierState && e.getModifierState('CapsLock')) {
                            capsWarning.classList.remove('d-none');
                        } else {
                            capsWarning.classList.add('d-none');
                        }
                    });
                }
            }

            bindCapsLock(passwordInput);
            bindCapsLock(confirmInput);

            if (form) {
                form.addEventListener('submit', function (e) {
                    if (passwordInput && confirmInput) {
                        if (confirmInput.value && passwordInput.value !== confirmInput.value) {
                            confirmInput.setCustomValidity('Konfirmasi password tidak cocok.');
                        } else {
                            confirmInput.setCustomValidity('');
                        }
                    }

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