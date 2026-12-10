@php
    $selectedCategories = old('kategori_id', isset($book) ? $book->categories->pluck('id')->toArray() : []);
    $selectedAuthors = old('author_id', isset($book) ? $book->authors->pluck('id')->toArray() : []);
    $existingCover = isset($book) && $book->cover ? asset('storage/' . $book->cover) : '';
@endphp

<style>
    /* Checkbox list compact */
    .picker-options-compact label {
        padding: 0.45rem 0.75rem;
        font-size: 0.875rem;
        border: 1px solid #e9ecef;
        background: #fff;
        border-radius: 0.5rem;
        margin-bottom: 0.35rem;
        transition: all .15s ease;
    }
    .picker-options-compact label:hover {
        background: #f1f5ff;
        border-color: #c7d7fe;
    }
    .picker-options-compact label.checked {
        background: #eef4ff;
        border-color: #6ea8fe;
    }
    .picker-options-compact .form-check-input {
        width: 1rem; height: 1rem;
    }
    /* Sticky action bar */
    .action-bar-sticky {
        position: sticky;
        bottom: 1rem;
        z-index: 100;
    }
    /* Cover preview compact */
    .cover-preview-box {
        aspect-ratio: 3/4;
        max-height: 220px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    /* Section title */
    .section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #eef0f3;
    }
    .section-title .icon-box {
        width: 36px; height: 36px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 0.5rem;
        background: rgba(13,110,253,0.08);
        color: #0d6efd;
        flex-shrink: 0;
    }
    .section-title h6 { margin: 0; font-weight: 600; font-size: 0.95rem; }
    .section-title small { color: #6c757d; font-size: 0.75rem; }
</style>

<div class="row g-3">
    {{-- KOLOM UTAMA --}}
    <div class="col-lg-8">

        {{-- HEADER BUKU: COVER + JUDUL + INFO DASAR --}}
        <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body p-3 p-md-4">
                <div class="row g-3 align-items-start">
                    {{-- Cover Compact --}}
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold small mb-2">Cover Buku</label>
                        <label for="coverInput" class="d-block cover-preview-box border rounded-3 overflow-hidden d-flex align-items-center justify-content-center position-relative" style="cursor:pointer;">
                            <div id="coverPlaceholder" class="text-center text-secondary p-2 {{ $existingCover ? 'd-none' : '' }}">
                                <i class="bi bi-cloud-upload fs-3 d-block mb-1"></i>
                                <small class="d-block">Unggah cover</small>
                            </div>
                            <img id="coverPreview" src="{{ $existingCover }}" alt="Preview"
                                class="w-100 h-100 {{ $existingCover ? '' : 'd-none' }}"
                                style="object-fit: cover;">
                        </label>
                        <input type="file" name="cover" id="coverInput" accept=".jpg,.jpeg,.png,.webp"
                            class="d-none @error('cover') is-invalid @enderror">
                        @error('cover') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        <small class="text-secondary d-block mt-1" style="font-size:.7rem;">JPG/PNG/WEBP, maks 2MB</small>
                    </div>

                    {{-- Form Fields --}}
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
                <div class="section-title">
                    <div class="icon-box"><i class="bi bi-info-circle"></i></div>
                    <div>
                        <h6>Detail Buku</h6>
                        <small>Spesifikasi lengkap buku</small>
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

                    <div class="col-12 col-md-4">
                        <label for="kategori_ringkas" class="form-label small fw-semibold mb-1">Kategori & Penulis</label>
                        <a href="#section-kategori-penulis" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-arrow-down-circle me-1"></i>Atur di bawah
                        </a>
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

        {{-- KATEGORI & PENULIS (2 KOLOM BERDAMPINGAN) --}}
        <div id="section-kategori-penulis" class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body p-3 p-md-4">
                <div class="section-title">
                    <div class="icon-box"><i class="bi bi-tags"></i></div>
                    <div>
                        <h6>Kategori & Penulis</h6>
                        <small>Cari dan centang checkbox untuk memilih</small>
                    </div>
                </div>

                <div class="row g-3">
                    {{-- KATEGORI --}}
                    <div class="col-12 col-md-6" data-multi-picker data-placeholder-empty="Belum ada kategori.">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-semibold mb-0">
                                <i class="bi bi-tags text-primary me-1"></i>Kategori
                            </label>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1" style="font-size:.7rem;" data-selected-count>
                                {{ count($selectedCategories) }}
                            </span>
                        </div>
                        @error('kategori_id') <div class="text-danger small mb-1">{{ $message }}</div> @enderror
                        @error('kategori_id.*') <div class="text-danger small mb-1">{{ $message }}</div> @enderror

                        {{-- Search --}}
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text bg-white"><i class="bi bi-search small"></i></span>
                            <input type="search" class="form-control form-control-sm" placeholder="Cari kategori..." data-picker-search>
                            <button type="button" class="btn btn-outline-secondary d-none" data-picker-clear>
                                <i class="bi bi-x small"></i>
                            </button>
                        </div>

                        {{-- Checkbox List Compact --}}
                        <div class="picker-options-compact border rounded-3 p-2 bg-light bg-opacity-50"
                            style="max-height: 220px; overflow-y: auto;" data-picker-options>
                            @forelse ($categories as $category)
                                @php $isChecked = in_array($category->id, $selectedCategories); @endphp
                                <label for="kategori_{{ $category->id }}"
                                    class="d-flex align-items-center gap-2 {{ $isChecked ? 'checked' : '' }}"
                                    style="cursor:pointer;"
                                    data-option-item
                                    data-option-label="{{ mb_strtolower($category->nama_kategori) }}">
                                    <input type="checkbox"
                                        class="form-check-input m-0 flex-shrink-0"
                                        name="kategori_id[]"
                                        value="{{ $category->id }}"
                                        id="kategori_{{ $category->id }}"
                                        data-item-name="{{ $category->nama_kategori }}"
                                        @checked($isChecked)>
                                    <span class="flex-grow-1">{{ $category->nama_kategori }}</span>
                                </label>
                            @empty
                                <div class="text-secondary small text-center py-3">
                                    <i class="bi bi-info-circle me-1"></i>Belum ada kategori.
                                </div>
                            @endforelse
                            <div class="text-secondary small text-center py-3 d-none" data-empty-search>
                                Tidak ditemukan.
                            </div>
                        </div>
                    </div>

                    {{-- PENULIS --}}
                    <div class="col-12 col-md-6" data-multi-picker data-placeholder-empty="Belum ada penulis.">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-semibold mb-0">
                                <i class="bi bi-person-lines-fill text-primary me-1"></i>Penulis
                            </label>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1" style="font-size:.7rem;" data-selected-count>
                                {{ count($selectedAuthors) }}
                            </span>
                        </div>
                        @error('author_id') <div class="text-danger small mb-1">{{ $message }}</div> @enderror
                        @error('author_id.*') <div class="text-danger small mb-1">{{ $message }}</div> @enderror

                        {{-- Search --}}
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text bg-white"><i class="bi bi-search small"></i></span>
                            <input type="search" class="form-control form-control-sm" placeholder="Cari penulis..." data-picker-search>
                            <button type="button" class="btn btn-outline-secondary d-none" data-picker-clear>
                                <i class="bi bi-x small"></i>
                            </button>
                        </div>

                        {{-- Checkbox List Compact --}}
                        <div class="picker-options-compact border rounded-3 p-2 bg-light bg-opacity-50"
                            style="max-height: 220px; overflow-y: auto;" data-picker-options>
                            @forelse ($authors as $author)
                                @php $isChecked = in_array($author->id, $selectedAuthors); @endphp
                                <label for="penulis_{{ $author->id }}"
                                    class="d-flex align-items-center gap-2 {{ $isChecked ? 'checked' : '' }}"
                                    style="cursor:pointer;"
                                    data-option-item
                                    data-option-label="{{ mb_strtolower($author->nama_penulis) }}">
                                    <input type="checkbox"
                                        class="form-check-input m-0 flex-shrink-0"
                                        name="author_id[]"
                                        value="{{ $author->id }}"
                                        id="penulis_{{ $author->id }}"
                                        data-item-name="{{ $author->nama_penulis }}"
                                        @checked($isChecked)>
                                    <span class="flex-grow-1">{{ $author->nama_penulis }}</span>
                                </label>
                            @empty
                                <div class="text-secondary small text-center py-3">
                                    <i class="bi bi-info-circle me-1"></i>Belum ada penulis.
                                </div>
                            @endforelse
                            <div class="text-secondary small text-center py-3 d-none" data-empty-search>
                                Tidak ditemukan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KOLOM SAMPING - RINGKASAN --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-3 sticky-lg-top" style="top: 1rem;">
            <div class="card-body p-3">
                <div class="section-title">
                    <div class="icon-box"><i class="bi bi-clipboard-check"></i></div>
                    <div>
                        <h6>Ringkasan</h6>
                        <small>Preview sebelum disimpan</small>
                    </div>
                </div>

                <div id="summaryContent" class="small">
                    <div class="text-center text-secondary py-3">
                        <i class="bi bi-info-circle d-block fs-4 mb-2"></i>
                        Isi form untuk melihat ringkasan
                    </div>
                </div>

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
        // Update ringkasan realtime
        (function() {
            const summary = document.getElementById('summaryContent');
            const inputs = ['judul_buku', 'isbn', 'edisi', 'tahun_terbit', 'jumlah_halaman', 'deskripsi'];
            const selects = ['publisher_id', 'bahasa'];

            function update() {
                const judul = document.getElementById('judul_buku').value || '—';
                const penerbit = document.getElementById('publisher_id');
                const penerbitText = penerbit.options[penerbit.selectedIndex]?.text || '—';
                const isbn = document.getElementById('isbn').value || '—';
                const tahun = document.getElementById('tahun_terbit').value || '—';
                const halaman = document.getElementById('jumlah_halaman').value || '0';
                const bahasa = document.getElementById('bahasa').value || '—';

                const katCount = document.querySelectorAll('input[name="kategori_id[]"]:checked').length;
                const autCount = document.querySelectorAll('input[name="author_id[]"]:checked').length;

                summary.innerHTML = `
                    <div class="mb-2"><strong class="text-primary">Judul:</strong><br>${judul}</div>
                    <div class="mb-2"><strong class="text-primary">Penerbit:</strong><br>${penerbitText}</div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><strong class="text-primary">ISBN:</strong><br><span class="text-break">${isbn}</span></div>
                        <div class="col-6"><strong class="text-primary">Tahun:</strong><br>${tahun}</div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><strong class="text-primary">Bahasa:</strong><br>${bahasa}</div>
                        <div class="col-6"><strong class="text-primary">Halaman:</strong><br>${halaman}</div>
                    </div>
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary">${katCount} Kategori</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary">${autCount} Penulis</span>
                    </div>
                `;
            }

            document.querySelectorAll('input, select, textarea').forEach(el => {
                el.addEventListener('input', update);
                el.addEventListener('change', update);
            });
            update();
        })();

        // Highlight checkbox saat dicentang
        document.querySelectorAll('.picker-options-compact input[type="checkbox"]').forEach(cb => {
            cb.addEventListener('change', function() {
                this.closest('label').classList.toggle('checked', this.checked);
            });
        });
    </script>
@endpush