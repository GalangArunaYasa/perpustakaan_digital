@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h4 class="fw-semibold mb-1">Edit Anggota</h4>
                <p class="text-muted mb-0">Perbarui data identitas dan kontak anggota perpustakaan.</p>
            </div>

            <a href="{{ route('petugas.member.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        {{-- Informasi Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        <strong>Periksa kembali data Anda.</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square fs-5"></i>
                    <div>
                        <h6 class="mb-0 fw-semibold">Formulir Edit Anggota</h6>
                        <small class="text-muted">Perbarui informasi anggota berikut.</small>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('petugas.member.update', $member->id) }}" id="form-edit-anggota" novalidate>
                @csrf
                @method('PUT')

                <div class="card-body p-4">

                    {{-- Informasi Utama --}}
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-1">
                            <i class="bi bi-person-vcard me-2"></i>Informasi Utama
                        </h6>
                        <p class="text-muted small mb-3">
                            Informasi identitas anggota perpustakaan.
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nomor_induk" class="form-label fw-medium">
                                    Nomor Induk <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nomor_induk" id="nomor_induk"
                                    class="form-control @error('nomor_induk') is-invalid @enderror"
                                    value="{{ old('nomor_induk', $member->nomor_induk ?? $member->kode_anggota) }}"
                                    placeholder="Masukkan nomor induk" required>

                                @error('nomor_induk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-medium">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama" id="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    value="{{ old('nama', $member->nama ?? $member->name) }}"
                                    placeholder="Masukkan nama lengkap" required>

                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="border-secondary-subtle my-4">

                    {{-- Informasi Kontak --}}
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-1">
                            <i class="bi bi-telephone me-2"></i>Informasi Kontak
                        </h6>
                        <p class="text-muted small mb-3">
                            Informasi yang dapat digunakan untuk menghubungi anggota.
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $member->email) }}"
                                    placeholder="contoh@email.com">

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telepon" class="form-label fw-medium">No. Telepon</label>
                                <input type="text" name="telepon" id="telepon"
                                    class="form-control @error('telepon') is-invalid @enderror"
                                    value="{{ old('telepon', $member->telepon ?? $member->phone) }}"
                                    placeholder="Masukkan nomor telepon">

                                @error('telepon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="alamat" class="form-label fw-medium">Alamat</label>
                                <textarea name="alamat" id="alamat" rows="3"
                                    class="form-control @error('alamat') is-invalid @enderror"
                                    placeholder="Masukkan alamat lengkap">{{ old('alamat', $member->alamat) }}</textarea>

                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="small text-muted">
                        <span class="text-danger">*</span> Wajib diisi.
                    </div>
                </div>

                {{-- Footer --}}
                <div class="card-footer bg-light border-top-0 p-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('petugas.member.index') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg me-1"></i> Batal
                    </a>

                    <button type="submit" class="btn btn-primary px-4" id="btn-submit-edit">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('form-edit-anggota');
            const submitBtn = document.getElementById('btn-submit-edit');

            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                });
            }
        });
    </script>
@endpush