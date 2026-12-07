@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('panel-info')
    <h1 class="display-6 fw-bold mb-3">Mulai Langkah Anda Bersama Kami</h1>
    <p class="lead text-white-75 mb-4">
        Buat akun baru dalam hitungan detik untuk mengakses seluruh fitur dan layanan terintegrasi.
    </p>
    <ul class="list-unstyled d-grid gap-3 mb-0">
        <li class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <span>Akses penuh ke dashboard manajemen terpusat dan real-time.</span>
        </li>
        <li class="d-flex align-items-start">
            <i class="bi bi-shield-lock-fill me-3 fs-5"></i>
            <span>Keamanan data terenkripsi dengan standar perlindungan modern.</span>
        </li>
        <li class="d-flex align-items-start">
            <i class="bi bi-lightning-charge-fill me-3 fs-5"></i>
            <span>Performa ringan, responsif, dan mudah digunakan di berbagai perangkat.</span>
        </li>
    </ul>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-sm-5">

            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1">Daftar Akun Baru</h2>
                <p class="text-muted small mb-0">Lengkapi data berikut untuk membuat akun.</p>
            </div>

            {{-- Status Sesi --}}
            @if (session('status'))
                <div class="alert alert-info border-0 rounded-3 py-2 small mb-3" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form id="registerForm" method="POST" action="{{ route('register.process') }}" novalidate>
                @csrf

                {{-- Nama Lengkap --}}
                <div class="form-floating mb-3">
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Nama Lengkap"
                        autocomplete="name"
                        required
                        autofocus>
                    <label for="name">Nama Lengkap</label>
                    <div class="invalid-feedback">
                        @error('name') {{ $message }} @else Nama lengkap wajib diisi. @enderror
                    </div>
                </div>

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
                        required>
                    <label for="email">Alamat Email</label>
                    <div class="invalid-feedback">
                        @error('email') {{ $message }} @else Masukkan format email yang valid. @enderror
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-floating position-relative mb-3">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control pe-5 @error('password') is-invalid @enderror"
                        placeholder="Password"
                        autocomplete="new-password"
                        minlength="8"
                        required>
                    <label for="password">Password</label>
                    <button
                        type="button"
                        id="togglePassword"
                        class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1 text-muted"
                        aria-label="Tampilkan atau sembunyikan password"
                        tabindex="-1">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                    <div class="invalid-feedback">
                        @error('password') {{ $message }} @else Password minimal 8 karakter. @enderror
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-floating mb-2">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Konfirmasi Password"
                        autocomplete="new-password"
                        minlength="8"
                        required>
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="invalid-feedback">
                        Konfirmasi password wajib diisi.
                    </div>
                </div>

                {{-- Indikator Caps Lock --}}
                <div id="capsLockWarning" class="text-warning-emphasis small mb-3 d-none">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Caps Lock sedang aktif
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-2 mt-2 fw-semibold rounded-3">
                    <span id="btnText">Daftar</span>
                    <span id="btnSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Sudah punya akun?
                <a href="/login" class="text-decoration-none fw-semibold">Masuk sekarang</a>
            </p>

        </div>
    </div>
@endsection