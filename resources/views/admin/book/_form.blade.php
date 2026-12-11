@php
    $selectedCategories = old('kategori_id', isset($book) ? $book->categories->pluck('id')->toArray() : []);
    $selectedAuthors = old('author_id', isset($book) ? $book->authors->pluck('id')->toArray() : []);
    $existingCover = isset($book) && $book->cover ? asset('storage/' . $book->cover) : '';
@endphp

<style>
    .cover-box {
        aspect-ratio: 3 / 4;
        max-height: 220px;
        background: #f8f9fa;
        cursor: pointer;
    }
    .picker-list {
        max-height: 220px;
        overflow-y: auto;
    }
    .picker-list label {
        padding: 0.45rem 0.75rem;
        font-size: 0.875rem;
        border: 1px solid #e9ecef;
        background: #fff;
        border-radius: 0.5rem;
        margin-bottom: 0.35rem;
        cursor: pointer;
        transition: background-color .15s ease, border-color .15s ease;
    }
    .picker-list label:hover,
    .picker-list label.checked {
        background: #eef4ff;
        border-color: #6ea8fe;
    }
    .section-head {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #eef0f3;
    }
    .section-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 0.5rem;
        background: rgba(13, 110, 253, 0.08);
        color: #0d6efd;
        flex-shrink: 0;
    }
</style>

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
                        <small class="text-secondary d-block mt-1" style="font-size:.7rem;">JPG/PNG/WEBP, maks 2MB</small>
                    </div>

                    <div class="col-12 col-md-8">
                        <div class="row g-2">
                            <div class="col-12">
                                <label for="judul_buku" class="form-label small fw-semibold mb-1">
                                    Judul Buku <span class="text-danger">*</span>
                                </label>
                                <input id="judul_buku" type="text" name="judul_buku"
                                    value="{{ old('judul_buku', $book->judul_buku ?? '') }}"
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
                                            @selected(old('publisher_id', $book->publisher_id ?? null) == $publisher->id)>
                                            {{ $publisher->nama_penerbit }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('publisher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="isbn" class="form-label small fw-semibold mb-1">ISBN</label>
                                <input id="isbn" type="text" name="isbn"
                                    value="{{ old('isbn', $book->isbn ?? '') }}"
                                    class="form-control form-control-sm @error('isbn') is-invalid @enderror"
                                    placeholder="978-602-...">
                                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="edisi" class="form-label small fw-semibold mb-1">Edisi</label>
                                <input id="edisi" type="text" name="edisi"
                                    value="{{ old('edisi', $book->edisi ?? '') }}"
                                    class="form-control form-control-sm @error('edisi') is-invalid @enderror"
                                    placeholder="Contoh: Edisi Revisi">
                                @error('edisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="tahun_terbit" class="form-label small fw-semibold mb-1">Tahun Terbit</label>
                                <input id="tahun_terbit" type="number" name="tahun_terbit" min="0"
                                    value="{{ old('tahun_terbit', $book->tahun_terbit ?? '') }}"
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
                            <option value="Indonesia" @selected(old('bahasa', $book->bahasa ?? 'Indonesia') == 'Indonesia')>Indonesia</option>
                            <option value="English" @selected(old('bahasa', $book->bahasa ?? '') == 'English')>English</option>
                        </select>
                        @error('bahasa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-6 col-md-4">
                        <label for="jumlah_halaman" class="form-label small fw-semibold mb-1">
                            Halaman <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input id="jumlah_halaman" type="number" name="jumlah_halaman" min="1"
                                value="{{ old('jumlah_halaman', $book->jumlah_halaman ?? '') }}"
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
                            placeholder="Tuliskan deskripsi atau ringkasan buku...">{{ old('deskripsi', $book->deskripsi ?? '') }}</textarea>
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
                    <div class="col-12 col-md-6" data-multi-picker data-placeholder-empty="Belum ada kategori.">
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
                                @php $checked = in_array($category->id, $selectedCategories); @endphp
                                <label for="kategori_{{ $category->id }}"
                                    class="d-flex align-items-center gap-2 {{ $checked ? 'checked' : '' }}"
                                    data-option-item data-option-label="{{ mb_strtolower($category->nama_kategori) }}">
                                    <input type="checkbox" id="kategori_{{ $category->id }}" name="kategori_id[]"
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
                    <div class="col-12 col-md-6" data-multi-picker data-placeholder-empty="Belum ada penulis.">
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
                                @php $checked = in_array($author->id, $selectedAuthors); @endphp
                                <label for="penulis_{{ $author->id }}"
                                    class="d-flex align-items-center gap-2 {{ $checked ? 'checked' : '' }}"
                                    data-option-item data-option-label="{{ mb_strtolower($author->nama_penulis) }}">
                                    <input type="checkbox" id="penulis_{{ $author->id }}" name="author_id[]"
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
                        <i class="bi bi-save me-1"></i>Simpan Buku
                    </button>
                    <a href="{{ route('admin.book.index') }}" class="btn btn-light border btn-sm">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/admin-form-book.js') }}"></script>
    <script>
        (function () {
            const $ = (id) => document.getElementById(id);
            const summary = $('summaryContent');

            const renderSummary = () => {
                const pubSelect = $('publisher_id');
                const pubText = pubSelect.selectedIndex > 0 ? pubSelect.options[pubSelect.selectedIndex].text.trim() : '—';
                const katCount = document.querySelectorAll('input[name="kategori_id[]"]:checked').length;
                const autCount = document.querySelectorAll('input[name="author_id[]"]:checked').length;

                summary.innerHTML = `
                    <div class="mb-2"><strong class="text-primary">Judul:</strong><br>${$('judul_buku').value || '—'}</div>
                    <div class="mb-2"><strong class="text-primary">Penerbit:</strong><br>${pubText}</div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><strong class="text-primary">ISBN:</strong><br><span class="text-break">${$('isbn').value || '—'}</span></div>
                        <div class="col-6"><strong class="text-primary">Tahun:</strong><br>${$('tahun_terbit').value || '—'}</div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><strong class="text-primary">Bahasa:</strong><br>${$('bahasa').value || '—'}</div>
                        <div class="col-6"><strong class="text-primary">Halaman:</strong><br>${$('jumlah_halaman').value || '0'}</div>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary">${katCount} Kategori</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary">${autCount} Penulis</span>
                    </div>
                `;
            };

            document.querySelectorAll('input, select, textarea').forEach((el) => {
                el.addEventListener('input', renderSummary);
                el.addEventListener('change', renderSummary);
            });

            document.querySelectorAll('.picker-list input[type="checkbox"]').forEach((cb) => {
                cb.addEventListener('change', () => {
                    cb.closest('label').classList.toggle('checked', cb.checked);
                });
            });

            renderSummary();
        })();
    </script>
@endpush