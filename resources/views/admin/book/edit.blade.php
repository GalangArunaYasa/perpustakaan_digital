@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')
    <form action="{{ route('admin.book.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- KOLOM UTAMA --}}
            <div class="col-lg-8">
                {{-- INFORMASI BUKU --}}
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="bi bi-book fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Edit Informasi Buku</h6>
                                <small class="text-secondary">
                                    Perbarui informasi utama koleksi buku.
                                </small>
                            </div>
                        </div>

                        <div class="row g-3">
                            {{-- Judul --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Judul Buku <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="judul_buku" value="{{ old('judul_buku', $book->judul) }}"
                                    class="form-control @error('judul_buku') is-invalid @enderror"
                                    placeholder="Masukkan judul buku" required>
                                @error('judul_buku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Penerbit --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Penerbit <span class="text-danger">*</span>
                                </label>
                                <select name="publisher_id" class="form-select @error('publisher_id') is-invalid @enderror"
                                    required>
                                    <option value="">Pilih penerbit</option>
                                    @foreach ($publishers as $publisher)
                                        <option value="{{ $publisher->id }}" @selected(old('publisher_id', $book->publisher_id) == $publisher->id)>
                                            {{ $publisher->nama_penerbit }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('publisher_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ISBN --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">ISBN</label>
                                <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                                    class="form-control @error('isbn') is-invalid @enderror"
                                    placeholder="Contoh: 978-602-...">
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Edisi --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Edisi</label>
                                <input type="text" name="edisi" value="{{ old('edisi', $book->edisi) }}"
                                    class="form-control @error('edisi') is-invalid @enderror"
                                    placeholder="Contoh: Edisi Revisi">
                                @error('edisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Tahun Terbit --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" min="0"
                                    value="{{ old('tahun_terbit', $book->tahun_terbit) }}"
                                    class="form-control @error('tahun_terbit') is-invalid @enderror"
                                    placeholder="Contoh: 2026">
                                @error('tahun_terbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Bahasa --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Bahasa</label>
                                <select name="bahasa" class="form-select @error('bahasa') is-invalid @enderror">
                                    <option value="Indonesia" @selected(old('bahasa', $book->bahasa) == 'Indonesia')>
                                        Indonesia
                                    </option>
                                    <option value="English" @selected(old('bahasa', $book->bahasa) == 'English')>
                                        English
                                    </option>
                                </select>
                                @error('bahasa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Jumlah Halaman --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jumlah Halaman <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" name="jumlah_halaman" min="1"
                                        value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}"
                                        class="form-control @error('jumlah_halaman') is-invalid @enderror"
                                        placeholder="Jumlah halaman" required>
                                    <span class="input-group-text">Halaman</span>
                                    @error('jumlah_halaman')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">Deskripsi Buku</label>
                                <textarea name="deskripsi" rows="4"
                                    class="form-control @error('deskripsi') is-invalid @enderror"
                                    placeholder="Tuliskan deskripsi atau ringkasan buku...">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KATEGORI --}}
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="bi bi-tags fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Kategori Buku</h6>
                                <small class="text-secondary">
                                    Pilih satu atau beberapa kategori.
                                </small>
                            </div>
                        </div>

                        @error('kategori_id')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror

                        @error('kategori_id.*')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror

                        @php
                            $selectedCategories = old('kategori_id', $book->categories->pluck('id')->toArray());
                        @endphp

                        <div class="d-flex flex-wrap gap-2">
                            @forelse ($categories as $category)
                                <input type="checkbox" class="btn-check" name="kategori_id[]" value="{{ $category->id }}"
                                    id="kategori{{ $category->id }}" autocomplete="off" @checked(in_array($category->id, $selectedCategories))>
                                <label class="btn btn-outline-primary rounded-pill px-3" for="kategori{{ $category->id }}">
                                    {{ $category->nama_kategori }}
                                </label>
                            @empty
                                <div class="text-secondary small py-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Belum ada kategori buku.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM SAMPING --}}
            <div class="col-lg-4">
                {{-- COVER --}}
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="bi bi-image fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Cover Buku</h6>
                                <small class="text-secondary">Gambar sampul buku.</small>
                            </div>
                        </div>

                        @php
                            $existingCover = $book->cover ? asset('storage/' . $book->cover) : '';
                        @endphp

                        <div class="border rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden mb-3"
                            style="height: 280px;">
                            <div id="coverPlaceholder"
                                class="text-center text-secondary {{ $existingCover ? 'd-none' : '' }}">
                                <i class="bi bi-image fs-1"></i>
                                <p class="small mb-0 mt-2">Preview cover buku</p>
                            </div>

                            <img id="coverPreview" src="{{ $existingCover }}" alt="Preview cover buku"
                                class="w-100 h-100 object-fit-contain {{ $existingCover ? '' : 'd-none' }}">
                        </div>

                        <label class="form-label fw-semibold">Ganti Gambar</label>
                        <input type="file" name="cover" id="coverInput" accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('cover') is-invalid @enderror">
                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-secondary d-block mt-2">
                            Kosongkan jika tidak ingin mengubah cover. Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).
                        </small>
                    </div>
                </div>

                {{-- STOK --}}
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="bi bi-box-seam fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Persediaan Buku</h6>
                                <small class="text-secondary">Atur jumlah stok buku.</small>
                            </div>
                        </div>

                        {{-- Total Stok --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Total Stok</label>
                            <div class="input-group">
                                <input type="number" name="total_stock" min="0"
                                    value="{{ old('total_stock', $book->total_stock) }}"
                                    class="form-control @error('total_stock') is-invalid @enderror" placeholder="0">
                                <span class="input-group-text">Buku</span>
                                @error('total_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Stok Tersedia --}}
                        <div>
                            <label class="form-label fw-semibold">Stok Tersedia</label>
                            <div class="input-group">
                                <input type="number" name="stock_tersedia" min="0"
                                    value="{{ old('stock_tersedia', $book->stock_tersedia) }}"
                                    class="form-control @error('stock_tersedia') is-invalid @enderror" placeholder="0">
                                <span class="input-group-text">Buku</span>
                                @error('stock_tersedia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info border-0 small mt-3 mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Stok tersedia merupakan jumlah buku yang siap dipinjam.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-3 d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ route('admin.book.index') }}" class="btn btn-light border px-4">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
@endsection