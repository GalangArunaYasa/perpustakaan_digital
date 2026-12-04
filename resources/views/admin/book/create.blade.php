{{-- resources/views/admin/book/create.blade.php --}}
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Buku</h4>
            <p class="text-body-secondary small mb-0">Lengkapi data buku di bawah ini.</p>
        </div>
        <a href="{{ route('admin.book.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Data belum bisa disimpan. Periksa kembali isian yang ditandai.
            Jika tadi memilih cover, pilih ulang filenya.
        </div>
    @endif

    <form action="{{ route('admin.book.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">

            {{-- Cover, Kategori, Stok --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body text-center">
                        <h6 class="fw-semibold text-start mb-3">
                            <i class="bi bi-image me-2"></i>Cover Buku
                        </h6>

                        <div class="mx-auto mb-3 w-75">
                            <div class="ratio border border-2 rounded-3 bg-body-tertiary overflow-hidden"
                                style="--bs-aspect-ratio: 145%;">
                                <div class="d-flex flex-column justify-content-center align-items-center text-body-secondary">
                                    <i class="bi bi-cloud-arrow-up display-4"></i>
                                    <small>Belum ada cover</small>
                                </div>
                                <img id="previewCover" class="object-fit-cover d-none" alt="Preview cover">
                            </div>
                        </div>

                        <input type="file" name="cover" accept="image/*"
                            class="form-control @error('cover') is-invalid @enderror"
                            onchange="
                                const img = document.getElementById('previewCover');
                                const file = this.files[0];
                                img.classList.toggle('d-none', !file);
                                if (file) img.src = window.URL.createObjectURL(file);
                            ">

                        @error('cover')
                            <div class="invalid-feedback d-block text-start">{{ $message }}</div>
                        @enderror

                        <div class="form-text">Format JPG, PNG, WEBP</div>
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-1">
                            <i class="bi bi-tags me-2"></i>Kategori Buku
                        </h6>
                        <p class="small text-body-secondary mb-3">
                            Klik untuk memilih, boleh lebih dari satu.
                        </p>

                        <div class="d-flex flex-wrap gap-2 overflow-y-auto p-1
                            @error('kategori_id') border border-danger rounded @enderror" style="max-height: 150px;">
                            @forelse ($categories as $category)
                                <input type="checkbox" name="kategori_id[]" value="{{ $category->id }}"
                                    id="kategori{{ $category->id }}" class="btn-check"
                                    @checked(in_array($category->id, old('kategori_id', [])))>

                                <label class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                    for="kategori{{ $category->id }}">
                                    {{ $category->nama_kategori }}
                                </label>
                            @empty
                                <span class="text-body-secondary small">Belum ada kategori.</span>
                            @endforelse
                        </div>

                        @error('kategori_id')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        @error('kategori_id.*')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Stok --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3">
                            <i class="bi bi-box-seam me-2"></i>Stok
                        </h6>

                        <div class="row g-3">
                            @foreach (['stock_tersedia' => 'Stok Tersedia', 'total_stock' => 'Total Stok'] as $field => $label)
                                <div class="col-sm-6 col-lg-12 col-xxl-6">
                                    <label class="form-label">{{ $label }}</label>
                                    <div class="input-group has-validation">
                                        <input type="number" name="{{ $field }}" min="0"
                                            class="form-control @error($field) is-invalid @enderror"
                                            value="{{ old($field, 0) }}">
                                        <span class="input-group-text">buku</span>
                                        @error($field)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Data Buku --}}
            <div class="col-lg-8">

                {{-- Informasi Utama --}}
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3">
                            <i class="bi bi-info-circle me-2"></i>Informasi Buku
                        </h6>

                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                <input type="text" name="judul_buku"
                                    class="form-control form-control-lg @error('judul_buku') is-invalid @enderror"
                                    placeholder="Masukkan judul buku" value="{{ old('judul_buku') }}" required>
                                @error('judul_buku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">ISBN</label>
                                <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                                    value="{{ old('isbn') }}" placeholder="978-...">
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Bahasa</label>
                                <select name="bahasa" class="form-select @error('bahasa') is-invalid @enderror">
                                    @foreach (['Indonesia', 'English'] as $bahasa)
                                        <option value="{{ $bahasa }}" @selected(old('bahasa') == $bahasa)>
                                            {{ $bahasa }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('bahasa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                                <select name="publisher_id" required
                                    class="form-select @error('publisher_id') is-invalid @enderror">
                                    <option value="">Pilih Penerbit</option>
                                    @foreach ($publishers as $publisher)
                                        <option value="{{ $publisher->id }}" @selected(old('publisher_id') == $publisher->id)>
                                            {{ $publisher->nama_penerbit }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('publisher_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Edisi</label>
                                <input type="text" name="edisi" class="form-control @error('edisi') is-invalid @enderror"
                                    value="{{ old('edisi') }}" placeholder="Edisi Revisi">
                                @error('edisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" min="0"
                                    class="form-control @error('tahun_terbit') is-invalid @enderror"
                                    value="{{ old('tahun_terbit') }}">
                                @error('tahun_terbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jumlah Halaman</label>
                                <input type="number" name="jumlah_halaman" min="1"
                                    class="form-control @error('jumlah_halaman') is-invalid @enderror"
                                    value="{{ old('jumlah_halaman') }}">
                                @error('jumlah_halaman')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph me-2"></i>Deskripsi
                        </label>
                        <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror"
                            placeholder="Deskripsi buku...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- Tombol aksi --}}
        <div class="d-flex justify-content-center gap-2 mt-4">
            <a href="{{ route('admin.book.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i>Simpan Buku
            </button>
        </div>
    </form>
</div>
@endsection