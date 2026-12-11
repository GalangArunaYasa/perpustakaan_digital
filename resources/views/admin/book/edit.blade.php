@extends('layouts.admin')

@section('title', 'Edit Buku')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/admin-book-edit.css') }}">
@endpush

@section('content')
    @php
        $selectedCategories = collect(old('kategori_id', $book->categories->pluck('id')->toArray()))
            ->map(fn ($id) => (int) $id)
            ->all();
        $selectedAuthors = collect(old('author_id', $book->authors->pluck('id')->toArray()))
            ->map(fn ($id) => (int) $id)
            ->all();
        $existingCover = $book->cover ? asset('storage/' . $book->cover) : '';
    @endphp

    <form action="{{ route('admin.book.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            {{-- KOLOM UTAMA (KIRI) --}}
            <div class="col-lg-8">

                {{-- COVER + INFO UTAMA --}}
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3 align-items-start">
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold small mb-2">Cover Buku</label>
                                <label for="coverInput" class="d-block cover-box border rounded-3 overflow-hidden d-flex align-items-center justify-content-center">
                                    <div id="coverPlaceholder" class="text-center text-secondary p-2 {{ $existingCover ? 'd-none' : '' }}">
                                        <i class="bi bi-cloud-upload fs-3 d-block mb-1"></i>
                                        <small>Unggah cover</small>
                                    </div>
                                    <img id="coverPreview" src="{{ $existingCover }}" alt="Preview"
                                        class="w-100 h-100 {{ $existingCover ? '' : 'd-none' }}" style="object-fit: cover;">
                                </label>
                                <input type="file" name="cover" id="coverInput" accept=".jpg,.jpeg,.png,.webp"
                                    class="d-none @error('cover') is-invalid @enderror">
                                @error('cover') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                <small class="text-secondary d-block mt-1" style="font-size:.7rem;">
                                    Kosongkan jika tidak diganti (JPG/PNG/WEBP, maks 2MB)
                                </small>
                            </div>

                            <div class="col-12 col-md-8">
                                <div class="row g-2">
                                    <div class="col-12">
                                        <label for="judul_buku" class="form-label small fw-semibold mb-1">
                                            Judul Buku <span class="text-danger">*</span>
                                        </label>
                                        <input id="judul_buku" type="text" name="judul_buku"
                                            value="{{ old('judul_buku', $book->judul_buku ?? $book->judul) }}"
                                            class="form-control form-control-sm @error('judul_buku') is-invalid @enderror"
                                            placeholder="Masukkan judul buku">
                                        @error('judul_buku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <label for="publisher_id" class="form-label small fw-semibold mb-1">
                                            Penerbit <span class="text-danger">*</span>
                                        </label>
                                        <select id="publisher_id" name="publisher_id"
                                            class="form-select form-select-sm @error('publisher_id') is-invalid @enderror">
                                            <option value="">Pilih penerbit</option>
                                            @foreach ($publishers as $publisher)
                                                <option value="{{ $publisher->id }}"
                                                    @selected((string) old('publisher_id', $book->publisher_id) === (string) $publisher->id)>
                                                    {{ $publisher->nama_penerbit }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('publisher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <label for="isbn" class="form-label small fw-semibold mb-1">ISBN</label>
                                        <input id="isbn" type="text" name="isbn"
                                            value="{{ old('isbn', $book->isbn) }}"
                                            class="form-control form-control-sm @error('isbn') is-invalid @enderror"
                                            placeholder="978-602-...">
                                        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <label for="edisi" class="form-label small fw-semibold mb-1">Edisi</label>
                                        <input id="edisi" type="text" name="edisi"
                                            value="{{ old('edisi', $book->edisi) }}"
                                            class="form-control form-control-sm @error('edisi') is-invalid @enderror"
                                            placeholder="Contoh: Edisi Revisi">
                                        @error('edisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <label for="tahun_terbit" class="form-label small fw-semibold mb-1">Tahun Terbit</label>
                                        <input id="tahun_terbit" type="number" name="tahun_terbit" min="0"
                                            value="{{ old('tahun_terbit', $book->tahun_terbit) }}"
                                            class="form-control form-control-sm @error('tahun_terbit') is-invalid @enderror"
                                            placeholder="2026">
                                        @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DETAIL BUKU --}}
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="section-head">
                            <div class="section-icon"><i class="bi bi-info-circle"></i></div>
                            <div>
                                <h6 class="m-0 fw-semibold">Detail Buku</h6>
                                <small class="text-secondary">Spesifikasi lengkap buku</small>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6 col-md-4">
                                <label for="bahasa" class="form-label small fw-semibold mb-1">Bahasa</label>
                                <select id="bahasa" name="bahasa"
                                    class="form-select form-select-sm @error('bahasa') is-invalid @enderror">
                                    <option value="Indonesia" @selected(old('bahasa', $book->bahasa ?? 'Indonesia') === 'Indonesia')>Indonesia</option>
                                    <option value="English" @selected(old('bahasa', $book->bahasa) === 'English')>English</option>
                                </select>
                                @error('bahasa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-6 col-md-4">
                                <label for="jumlah_halaman" class="form-label small fw-semibold mb-1">
                                    Halaman <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <input id="jumlah_halaman" type="number" name="jumlah_halaman" min="1"
                                        value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}"
                                        class="form-control @error('jumlah_halaman') is-invalid @enderror"
                                        placeholder="0">
                                    <span class="input-group-text">hlm</span>
                                </div>
                                @error('jumlah_halaman') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="deskripsi" class="form-label small fw-semibold mb-1">Deskripsi Buku</label>
                                <textarea id="deskripsi" name="deskripsi" rows="3"
                                    class="form-control form-control-sm @error('deskripsi') is-invalid @enderror"
                                    placeholder="Tuliskan deskripsi atau ringkasan buku...">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KATEGORI & PENULIS --}}
                <div id="section-kategori-penulis" class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="section-head">
                            <div class="section-icon"><i class="bi bi-tags"></i></div>
                            <div>
                                <h6 class="m-0 fw-semibold">Kategori & Penulis</h6>
                                <small class="text-secondary">Cari dan centang checkbox untuk memilih</small>
                            </div>
                        </div>

                        <div class="row g-3">
                            {{-- KATEGORI --}}
                            <div class="col-12 col-md-6" data-multi-picker>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small fw-semibold mb-0">
                                        <i class="bi bi-tags text-primary me-1"></i>Kategori
                                    </label>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1" data-selected-count>
                                        {{ count($selectedCategories) }}
                                    </span>
                                </div>
                                @error('kategori_id') <div class="text-danger small mb-1">{{ $message }}</div> @enderror
                                @error('kategori_id.*') <div class="text-danger small mb-1">{{ $message }}</div> @enderror

                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-white"><i class="bi bi-search small"></i></span>
                                    <input type="search" class="form-control" placeholder="Cari kategori..." data-picker-search>
                                    <button type="button" class="btn btn-outline-secondary d-none" data-picker-clear>
                                        <i class="bi bi-x small"></i>
                                    </button>
                                </div>

                                <div class="picker-list border rounded-3 p-2 bg-light bg-opacity-50" data-picker-options>
                                    @forelse ($categories as $category)
                                        @php $checked = in_array((int) $category->id, $selectedCategories, true); @endphp
                                        <label for="edit_kategori_{{ $category->id }}"
                                            class="d-flex align-items-center gap-2 {{ $checked ? 'checked' : '' }}"
                                            data-option-item data-option-label="{{ mb_strtolower($category->nama_kategori) }}">
                                            <input type="checkbox" id="edit_kategori_{{ $category->id }}" name="kategori_id[]"
                                                value="{{ $category->id }}" class="form-check-input m-0 flex-shrink-0"
                                                data-item-name="{{ $category->nama_kategori }}" @checked($checked)>
                                            <span class="flex-grow-1">{{ $category->nama_kategori }}</span>
                                        </label>
                                    @empty
                                        <div class="text-secondary small text-center py-3">Belum ada kategori.</div>
                                    @endforelse
                                    <div class="text-secondary small text-center py-3 d-none" data-empty-search>Tidak ditemukan.</div>
                                </div>
                            </div>

                            {{-- PENULIS --}}
                            <div class="col-12 col-md-6" data-multi-picker>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small fw-semibold mb-0">
                                        <i class="bi bi-person-lines-fill text-primary me-1"></i>Penulis
                                    </label>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1" data-selected-count>
                                        {{ count($selectedAuthors) }}
                                    </span>
                                </div>
                                @error('author_id') <div class="text-danger small mb-1">{{ $message }}</div> @enderror
                                @error('author_id.*') <div class="text-danger small mb-1">{{ $message }}</div> @enderror

                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-white"><i class="bi bi-search small"></i></span>
                                    <input type="search" class="form-control" placeholder="Cari penulis..." data-picker-search>
                                    <button type="button" class="btn btn-outline-secondary d-none" data-picker-clear>
                                        <i class="bi bi-x small"></i>
                                    </button>
                                </div>

                                <div class="picker-list border rounded-3 p-2 bg-light bg-opacity-50" data-picker-options>
                                    @forelse ($authors as $author)
                                        @php $checked = in_array((int) $author->id, $selectedAuthors, true); @endphp
                                        <label for="edit_penulis_{{ $author->id }}"
                                            class="d-flex align-items-center gap-2 {{ $checked ? 'checked' : '' }}"
                                            data-option-item data-option-label="{{ mb_strtolower($author->nama_penulis) }}">
                                            <input type="checkbox" id="edit_penulis_{{ $author->id }}" name="author_id[]"
                                                value="{{ $author->id }}" class="form-check-input m-0 flex-shrink-0"
                                                data-item-name="{{ $author->nama_penulis }}" @checked($checked)>
                                            <span class="flex-grow-1">{{ $author->nama_penulis }}</span>
                                        </label>
                                    @empty
                                        <div class="text-secondary small text-center py-3">Belum ada penulis.</div>
                                    @endforelse
                                    <div class="text-secondary small text-center py-3 d-none" data-empty-search>Tidak ditemukan.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM SAMPING (KANAN - STICKY) --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 sticky-lg-top" style="top: 1rem;">
                    <div class="card-body p-3">
                        <div class="section-head">
                            <div class="section-icon"><i class="bi bi-clipboard-check"></i></div>
                            <div>
                                <h6 class="m-0 fw-semibold">Ringkasan</h6>
                                <small class="text-secondary">Preview sebelum disimpan</small>
                            </div>
                        </div>

                        <div id="summaryContent" class="small"></div>

                        <hr class="my-3">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.book.index') }}" class="btn btn-light border btn-sm">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-form-book.js') }}"></script>
    <script src="{{ asset('js/admin/admin-book.js') }}"></script>
@endpush