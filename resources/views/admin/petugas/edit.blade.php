@extends('layouts.admin')

@section('title', 'Edit Petugas')

@section('header-actions')
    <a href="{{ route('admin.petugas.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
@endsection

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-semibold">Edit Petugas: {{ $petugas->name }}</h6>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light" width="220">
                                    <label for="name" class="form-label mb-0">Nama Lengkap <span class="text-danger">*</span></label>
                                </th>
                                <td>
                                    <input type="text" id="name" name="name"
                                        value="{{ old('name', $petugas->name) }}"
                                        class="form-control @error('name') is-invalid @enderror" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th class="bg-light">
                                    <label for="email" class="form-label mb-0">Email <span class="text-danger">*</span></label>
                                </th>
                                <td>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email', $petugas->email) }}"
                                        class="form-control @error('email') is-invalid @enderror" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th class="bg-light">
                                    <label for="phone" class="form-label mb-0">No. Telepon</label>
                                </th>
                                <td>
                                    <input type="text" id="phone" name="phone"
                                        value="{{ old('phone', $petugas->phone) }}"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="08xxxxxxxxxx">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th class="bg-light">
                                    <label for="status" class="form-label mb-0">Status <span class="text-danger">*</span></label>
                                </th>
                                <td>
                                    <select id="status" name="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="active"
                                            {{ old('status', $petugas->status ?? 'active') === 'active' ? 'selected' : '' }}>
                                            Aktif
                                        </option>
                                        <option value="inactive"
                                            {{ old('status', $petugas->status ?? 'active') === 'inactive' ? 'selected' : '' }}>
                                            Nonaktif
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th class="bg-light">
                                    <label for="password" class="form-label mb-0">Password Baru</label>
                                </th>
                                <td>
                                    <input type="password" id="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Kosongkan jika tidak ingin mengubah password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th class="bg-light">
                                    <label for="password_confirmation" class="form-label mb-0">Konfirmasi Password Baru</label>
                                </th>
                                <td>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control" placeholder="Ulangi password baru">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.petugas.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection