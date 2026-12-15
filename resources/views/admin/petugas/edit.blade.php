@extends('layouts.app')

@section('title', 'Edit Petugas')

@section('header-actions')
    <a href="{{ route('admin.petugas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Daftar
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            {{-- Informasi Akun & Profil --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-0 fw-semibold">Informasi Petugas</h6>
                            <small class="text-muted">Perbarui data dasar dan status akun untuk
                                <strong>{{ $petugas->name }}</strong></small>
                        </div>
                        @php($currentStatus = old('status', $petugas->status ?? 'active'))
                        <span
                            class="badge rounded-pill {{ $currentStatus === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                            {{ $currentStatus === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-medium">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" id="name" name="name" value="{{ old('name', $petugas->name) }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-medium">
                                Alamat Email <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" id="email" name="email" value="{{ old('email', $petugas->email) }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="nama@domain.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label fw-medium">
                                Status Akun <span class="text-danger">*</span>
                            </label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="aktif" {{ old('status', $petugas->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="nonaktif" {{ old('status', $petugas->status ?? '') === 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                                <option value="suspended" {{ old('status', $petugas->status ?? '') === 'suspended' ? 'selected' : '' }}>
                                    Suspended
                                </option>
                            </select>

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Keamanan / Password --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-semibold">Keamanan & Password</h6>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti password saat ini</small>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-medium">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter" autocomplete="new-password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-medium">
                                Konfirmasi Password Baru
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">
                                    <i class="bi bi-shield-check"></i>
                                </span>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control" placeholder="Ulangi password baru" autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Bar --}}
            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a href="{{ route('admin.petugas.index') }}" class="btn btn-light border px-4">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection