@extends('layouts.auth')

@section('title', 'Masuk')

@section('panel-info')
    <h1 class="display-6 fw-bold mb-3">Kelola aktivitas lebih terarah dalam satu tempat.</h1>
    <p class="text-white-75 mb-4">
        Masuk untuk mengakses ruang kerja, memantau progres, dan melanjutkan pekerjaan Anda dengan cepat dan aman.
    </p>

    <ul class="list-unstyled d-grid gap-2 small mb-0">
        <li class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>Akses cepat ke seluruh modul dan data terbaru</span>
        </li>
        <li class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>Sesi terlindungi dengan autentikasi standar</span>
        </li>
        <li class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>Tampilan responsif di desktop maupun perangkat mobile</span>
        </li>
    </ul>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-sm-5">

            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1">Masuk ke Akun</h2>
                <p class="text-muted small mb-0">Silakan masukkan email dan password Anda.</p>
            </div>

            {{-- Status Sesi --}}
            @if (session('status'))
                <div class="alert alert-info border-0 rounded-3 py-2 small mb-3" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login.process') }}" novalidate>
                @csrf

                {{-- Email --}}
                <div class="form-floating mb-3">
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                        autofocus>
                    <label for="email">Alamat Email</label>
                    <div class="invalid-feedback">
                        @error('email') {{ $message }} @else Masukkan format email yang valid. @enderror
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-floating position-relative mb-2">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control pe-5 @error('password') is-invalid @enderror"
                        placeholder="Password"
                        autocomplete="current-password"
                        required>
                    <label for="password">Password</label>
                    <button
                        type="button"
                        id="togglePassword"
                        class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1 text-muted"
                        aria-label="Tampilkan atau sembunyikan password"
                        tabindex="-1">
                        {{-- <i class="bi bi-eye" id="togglePasswordIcon"></i> --}}
                    </button>
                    <div class="invalid-feedback">
                        @error('password') {{ $message }} @else Password wajib diisi. @enderror
                    </div>
                </div>

                {{-- Indikator Caps Lock --}}
                <div id="capsLockWarning" class="text-warning-emphasis small mb-3 d-none">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Caps Lock sedang aktif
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
                    <a href="#" class="text-decoration-none fw-medium">Lupa password?</a>
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                    <span id="btnText">Masuk</span>
                    <span id="btnSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Belum punya akun?
                <a href="/register" class="text-decoration-none fw-semibold">Daftar sekarang</a>
            </p>

        </div>
    </div>
@endsection

