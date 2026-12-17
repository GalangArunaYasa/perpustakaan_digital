@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Header Utama & Tombol Kembali --}}
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="bi bi-person-gear fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Pengaturan Profil</h6>
                                <small class="text-secondary">Kelola informasi akun, keamanan password, dan status akun.</small>
                            </div>
                        </div>
                        <a href="{{ $backUrl }}"
                            class="btn btn-outline-secondary btn-sm px-3 py-2">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>

                {{-- 1. Informasi Profil --}}
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-header bg-white border-0 pt-3 px-4 pb-0">
                        <h6 class="fw-bold mb-0">Informasi Profil</h6>
                        <small class="text-secondary">Perbarui nama akun dan alamat email profil Anda.</small>
                    </div>
                    <div class="card-body px-4 py-3">
                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                                <i class="bi bi-check-circle me-1"></i>Informasi profil berhasil diperbarui.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.update') }}" class="form-profile">
                            @csrf
                            @method('PATCH')

                            @foreach ([
                                ['name', 'text', 'Nama Lengkap', $user->name, 'autofocus'],
                                ['email', 'email', 'Email', $user->email, ''],
                            ] as [$field, $type, $label, $val, $extra])
                                <div class="mb-3">
                                    <label for="{{ $field }}" class="form-label small fw-semibold text-secondary">{{ $label }}<span class="text-danger">*</span></label>
                                    <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" {{ $extra }}
                                        class="form-control @error($field) is-invalid @enderror"
                                        value="{{ old($field, $val) }}" required>
                                    @error($field)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            <button type="submit" class="btn btn-primary btn-sm px-3 py-2 btn-submit">
                                <i class="bi bi-check2 me-1"></i>Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>

                {{-- 2. Perbarui Password --}}
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-header bg-white border-0 pt-3 px-4 pb-0">
                        <h6 class="fw-bold mb-0">Perbarui Password</h6>
                        <small class="text-secondary">Gunakan password yang panjang dan acak agar akun tetap aman.</small>
                    </div>
                    <div class="card-body px-4 py-3">
                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                                <i class="bi bi-check-circle me-1"></i>Password berhasil diperbarui.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}" class="form-profile">
                            @csrf
                            @method('PUT')

                            @foreach ([
                                ['current_password', 'Password Saat Ini', 'current-password'],
                                ['password', 'Password Baru', 'new-password'],
                                ['password_confirmation', 'Konfirmasi Password Baru', 'new-password'],
                            ] as [$field, $label, $auto])
                                <div class="mb-3">
                                    <label for="{{ $field }}" class="form-label small fw-semibold text-secondary">{{ $label }}</label>
                                    <input type="password" id="{{ $field }}" name="{{ $field }}" autocomplete="{{ $auto }}"
                                        class="form-control @error($field, 'updatePassword') is-invalid @enderror">
                                    @error($field, 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            <button type="submit" class="btn btn-primary btn-sm px-3 py-2 btn-submit">
                                <i class="bi bi-shield-lock me-1"></i>Simpan Password
                            </button>
                        </form>
                    </div>
                </div>

                {{-- 3. Hapus Akun --}}
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-0 pt-3 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold text-danger mb-0">Hapus Akun</h6>
                            <small class="text-secondary">Semua data terkait akan dihapus secara permanen.</small>
                        </div>
                        <span class="badge rounded-pill bg-danger-subtle text-danger px-2.5 py-1.5">Permanen</span>
                    </div>
                    <div class="card-body px-4 py-3">
                        <button type="button" class="btn btn-outline-danger btn-sm px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
                            <i class="bi bi-trash me-1"></i>Hapus Akun
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus Akun --}}
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content border-0 rounded-3 form-profile">
                @csrf
                @method('DELETE')

                <div class="modal-header border-0 pb-1">
                    <h6 class="modal-title fw-bold text-danger">Konfirmasi Hapus Akun</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-2">
                    <p class="text-secondary small mb-3">
                        Tindakan ini tidak dapat dibatalkan. Masukkan password Anda untuk mengonfirmasi.
                    </p>
                    <input type="password" id="delete_password" name="password"
                        class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                        placeholder="Masukkan Password Anda" required>
                    @error('password', 'userDeletion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm px-3 btn-submit">Ya, Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if ($errors->userDeletion->isNotEmpty())
                new bootstrap.Modal(document.getElementById('confirmUserDeletionModal')).show();
            @endif

            document.querySelectorAll('.form-profile').forEach((form) => {
                form.addEventListener('submit', () => {
                    const btn = form.querySelector('.btn-submit');
                    if (!btn) return;
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
                });
            });
        });
    </script>
@endpush