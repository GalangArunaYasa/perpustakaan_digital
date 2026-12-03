@php
    $prefix = $edit ? 'edit' . $id : 'tambah';
    $cover = $edit && $book->cover
        ? (\Illuminate\Support\Str::startsWith($book->cover, ['http://', 'https://'])
            ? $book->cover
            : asset('storage/' . $book->cover))
        : null;

    $categoriesSelected = $edit
        ? $book->categories->pluck('id')->toArray()
        : old('kategori_id', []);
@endphp

<div class="row g-4">

    {{-- Cover --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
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
                        <img id="preview{{ $prefix }}" src="{{ $cover ?? '' }}" data-original="{{ $cover ?? '' }}"
                            class="object-fit-cover {{ $cover ? '' : 'd-none' }}" alt="Preview cover">
                    </div>
                </div>

           <input type="file" name="cover" accept="image/*" class="form-control"
    onchange="
        const img = document.getElementById('preview{{ $prefix }}');
        const src = this.files[0]
            ? window.URL.createObjectURL(this.files[0])
            : img.dataset.original;
        img.classList.toggle('d-none', !src);
        if (src) img.src = src;
    ">

                <div class="form-text">
                    {{ $edit ? 'Kosongkan jika tidak ingin mengganti cover' : 'Format JPG, PNG, WEBP' }}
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
                        <input type="text" name="judul_buku" class="form-control form-control-lg"
                            placeholder="Masukkan judul buku" value="{{ $edit ? $book->judul : old('judul_buku') }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control"
                            value="{{ $edit ? $book->isbn : old('isbn') }}" placeholder="978-...">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bahasa</label>
                        <select name="bahasa" class="form-select">
                            <option value="">Pilih Bahasa</option>
                            @foreach (['Indonesia', 'English'] as $bahasa)
                                <option value="{{ $bahasa }}" @selected(($edit ? $book->bahasa : old('bahasa')) == $bahasa)>
                                    {{ $bahasa }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>

                        <select name="publisher_id" class="form-select" required>
                            <option value="">Pilih Penerbit</option>

                            @foreach ($publishers as $publisher)
                                <option value="{{ $publisher->id }}" @selected(($edit ? $book->publisher_id : old('publisher_id')) == $publisher->id)>
                                    {{ $publisher->nama_penerbit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Edisi</label>
                        <input type="text" name="edisi" class="form-control"
                            value="{{ $edit ? $book->edisi : old('edisi') }}" placeholder="Edisi Revisi">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" min="0"
                            value="{{ $edit ? $book->tahun_terbit : old('tahun_terbit') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jumlah Halaman</label>
                        <input type="number" name="jumlah_halaman" class="form-control" min="1"
                            value="{{ $edit ? $book->jumlah_halaman : old('jumlah_halaman') }}">
                    </div>

                </div>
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

                <div class="d-flex flex-wrap gap-2 overflow-y-auto p-1" style="max-height: 150px;">
                    @forelse ($categories as $category)
                        <input type="checkbox" name="kategori_id[]" value="{{ $category->id }}"
                            id="{{ $prefix }}Kategori{{ $category->id }}" class="btn-check" @checked(in_array($category->id, $categoriesSelected))>

                        <label class="btn btn-outline-primary btn-sm rounded-pill px-3"
                            for="{{ $prefix }}Kategori{{ $category->id }}">
                            {{ $category->nama_kategori }}
                        </label>
                    @empty
                        <span class="text-body-secondary small">Belum ada kategori.</span>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Stok --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-box-seam me-2"></i>Stok
                </h6>

                <div class="row g-3">
                    @foreach ([
                            'stock_tersedia' => 'Stok Tersedia',
                            'total_stock' => 'Total Stok'
                        ] as $field => $label)
                        <div class="col-sm-6">
                            <label class="form-label">{{ $label }}</label>
                            <div class="input-group">
                                <input type="number" name="{{ $field }}" class="form-control" min="0"
                                    value="{{ $edit ? $book->$field : old($field, 0) }}">
                                <span class="input-group-text">buku</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <label class="form-label fw-semibold">
                    <i class="bi bi-text-paragraph me-2"></i>Deskripsi
                </label>
                <textarea name="deskripsi" class="form-control" rows="4"
                    placeholder="Deskripsi buku...">{{ $edit ? $book->deskripsi : old('deskripsi') }}</textarea>
            </div>
        </div>

    </div>
</div>