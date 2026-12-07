@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('panel-info')
    <div class="d-flex flex-column justify-content-between h-100">
        <div>
            <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 text-white rounded-pill px-3 py-2 mb-4 fw-medium">
                <i class="bi bi-stars me-1"></i> Platform Terintegrasi
            </span>
            
            <h1 class="display-6 fw-bold mb-3 lh-sm">
                Mulai Langkah Anda Bersama Kami
            </h1>
            
            <p class="lead text-white-75 mb-5 fs-6">
                Buat akun baru dalam hitungan detik untuk mengakses seluruh fitur, analitik, dan layanan terpadu dalam satu tempat.
            </p>

            <div class="d-grid gap-3">
                <div class="d-flex align-items-start p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-speedometer2 fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-white mb-1">Dashboard Real-Time</h6>
                        <p class="small text-white-75 mb-0">Akses penuh ke manajemen terpusat dengan pembaruan data seketika.</p>
                    </div>
                </div>

                <div class="d-flex align-items-start p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-shield-lock fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-white mb-1">Keamanan Terenkripsi</h6>
                        <p class="small text-white-75 mb-0">Perlindungan data berlapis dengan standar enkripsi modern.</p>
                    </div>
                </div>

                <div class="d-flex align-items-start p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-lightning-charge fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-white mb-1">Performa Tinggi & Responsif</h6>
                        <p class="small text-white-75 mb-0">Antarmuka ringan yang nyaman digunakan di desktop maupun seluler.</p>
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
                    <i class="bi bi-person-plus-fill fs-4"></i>
                </div>
                <h2 class="h4 fw-bold text-dark mb-1">Daftar Akun Baru</h2>
                <p class="text-muted small mb-0">Lengkapi informasi di bawah ini untuk memulai.</p>
            </div>

            {{-- Status Sesi --}}
            @if (session('status'))
                <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info-emphasis rounded-3 py-2 px-3 small d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-info-circle-fill me-2 fs-6"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            <form id="registerForm" method="POST" action="{{ route('register.process') }}" novalidate>
                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-secondary mb-1">Nama Lengkap</label>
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
                            placeholder="Contoh: Budi Santoso"
                            autocomplete="name"
                            required
                            autofocus>
                        <div class="invalid-feedback">
                            @error('name') {{ $message }} @else Nama lengkap wajib diisi. @enderror
                        </div>
                    </div>
                </div>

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
                            required>
                        <div class="invalid-feedback">
                            @error('email') {{ $message }} @else Masukkan format email yang valid. @enderror
                        </div>
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-3">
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
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            minlength="8"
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
                            @error('password') {{ $message }} @else Password minimal 8 karakter. @enderror
                        </div>
                    </div>

                    {{-- Indikator Kekuatan Password --}}
                    <div class="mt-2 d-none" id="passwordStrengthWrapper">
                        <div class="progress" style="height: 4px;">
                            <div id="passwordStrengthBar" class="progress-bar transition-all" role="progressbar" style="width: 0%;"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small id="passwordStrengthText" class="text-muted" style="font-size: 0.75rem;"></small>
                        </div>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label small fw-semibold text-secondary mb-1">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3">
                            <i class="bi bi-shield-check"></i>
                        </span>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control bg-light border-start-0 border-end-0 ps-0 py-2"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            minlength="8"
                            required>
                        <button
                            type="button"
                            id="toggleConfirmPassword"
                            class="btn bg-light border border-start-0 text-muted rounded-end-3 px-3"
                            aria-label="Tampilkan atau sembunyikan konfirmasi password"
                            tabindex="-1">
                            <i class="bi bi-eye" id="toggleConfirmPasswordIcon"></i>
                        </button>
                        <div class="invalid-feedback" id="confirmFeedback">
                            Konfirmasi password wajib diisi dan harus cocok.
                        </div>
                    </div>
                </div>

                {{-- Indikator Caps Lock --}}
                <div id="capsLockWarning" class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning-emphasis py-2 px-3 rounded-3 small mb-3 d-none">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <strong>Caps Lock</strong> sedang aktif
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-2.5 mt-2 fw-semibold rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                    <span id="btnText">Buat Akun Sekarang</span>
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
                Sudah memiliki akun?
                <a href="{{ Route::has('login') ? route('login') : '/login' }}" class="text-primary text-decoration-none fw-semibold ms-1">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>

    {{-- Optional Styling & Micro-interactions --}}
    <style>
        .input-group-text,
        .form-control,
        #togglePassword,
        #toggleConfirmPassword {
            border-color: #e2e8f0;
            transition: all 0.2s ease-in-out;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control,
        .input-group:focus-within #togglePassword,
        .input-group:focus-within #toggleConfirmPassword {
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
            const capsWarning = document.getElementById('capsLockWarning');

            // 1. Toggle Visibility Password & Konfirmasi Password
            function setupToggle(btnId, inputEl, iconId) {
                const btn = document.getElementById(btnId);
                const icon = document.getElementById(iconId);
                if (!btn || !inputEl) return;

                btn.addEventListener('click', () => {
                    const isPassword = inputEl.type === 'password';
                    inputEl.type = isPassword ? 'text' : 'password';
                    icon.classList.toggle('bi-eye', !isPassword);
                    icon.classList.toggle('bi-eye-slash', isPassword);
                });
            }
            setupToggle('togglePassword', passwordInput, 'togglePasswordIcon');
            setupToggle('toggleConfirmPassword', confirmInput, 'toggleConfirmPasswordIcon');

            // 2. Deteksi Caps Lock
            [passwordInput, confirmInput].forEach(input => {
                input?.addEventListener('keyup', (e) => {
                    if (e.getModifierState && e.getModifierState('CapsLock')) {
                        capsWarning.classList.remove('d-none');
                    } else {
                        capsWarning.classList.add('d-none');
                    }
                });
            });

            // 3. Password Strength Meter
            const strengthWrapper = document.getElementById('passwordStrengthWrapper');
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');

            passwordInput?.addEventListener('input', function () {
                const val = this.value;
                if (!val) {
                    strengthWrapper.classList.add('d-none');
                    return;
                }
                strengthWrapper.classList.remove('d-none');

                let score = 0;
                if (val.length >= 8) score++;
                if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
                if (/\d/.test(val)) score++;
                if (/[^A-Za-z0-9]/.test(val)) score++;

                const levels = [
                    { width: '25%', class: 'bg-danger', text: 'Lemah — tambahkan huruf besar, angka, atau simbol' },
                    { width: '50%', class: 'bg-warning', text: 'Cukup — kombinasi masih bisa diperkuat' },
                    { width: '75%', class: 'bg-info', text: 'Bagus — password cukup kuat' },
                    { width: '100%', class: 'bg-success', text: 'Sangat Kuat' }
                ];

                const current = levels[Math.max(0, score - 1)];
                strengthBar.style.width = current.width;
                strengthBar.className = `progress-bar ${current.class}`;
                strengthText.textContent = current.text;
            });

            // 4. Validasi Submit & Loading State
            const form = document.getElementById('registerForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            const btnSpinner = document.getElementById('btnSpinner');

            form?.addEventListener('submit', function (e) {
                if (confirmInput.value !== passwordInput.value) {
                    confirmInput.setCustomValidity('Password tidak cocok');
                } else {
                    confirmInput.setCustomValidity('');
                }

                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                } else {
                    submitBtn.disabled = true;
                    btnText.textContent = 'Memproses...';
                    btnIcon.classList.add('d-none');
                    btnSpinner.classList.remove('d-none');
                }
                form.classList.add('was-validated');
            });
        });
    </script>
    @endpush
@endsection