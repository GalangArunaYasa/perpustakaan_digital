@extends('layouts.admin')

@section('title', 'Tambah Salinan Buku')

@php
    $statusOptions = ['tersedia' => 'Tersedia', 'dipinjam' => 'Dipinjam', 'diperbaiki' => 'Diperbaiki', 'hilang' => 'Hilang'];
    $kondisiOptions = ['baik' => 'Baik', 'rusak' => 'Rusak'];
    $iconBox = 'd-flex align-items-center justify-content-center rounded-3 flex-shrink-0';
    $iconBoxStyle = 'width:40px;height:40px;background:#e8f0fe;color:#0d6efd;font-size:1.1rem;';
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4 class="fw-bold mb-0">Tambah Salinan Buku</h4>
            <small class="text-muted">Tambahkan salinan fisik buku ke rak perpustakaan.</small>
        </div>
        <a href="{{ route('admin.exemplar.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.exemplar.store') }}" method="POST">
        @csrf

        <div class="row g-3">
            {{-- Kolom kiri --}}
            <div class="col-lg-8">
                {{-- Informasi Salinan --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="{{ $iconBox }}" style="{{ $iconBoxStyle }}">
                                <i class="bi bi-book"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Informasi Salinan</div>
                                <small class="text-muted">Pilih buku, tentukan jumlah, dan pratinjau kode salinan.</small>
                            </div>
                        </div>

                        {{-- Pilih buku --}}
                        <div class="mb-3">
                            <label for="book_id" class="form-label fw-semibold">
                                Buku <span class="text-danger">*</span>
                            </label>
                            <select name="book_id" id="book_id"
                                class="form-select @error('book_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('book_id') ? '' : 'selected' }}>Pilih buku</option>
                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->judul }}
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jumlah salinan --}}
                        <div class="mb-3">
                            <label for="jumlah" class="form-label fw-semibold">
                                Jumlah Salinan <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex align-items-center gap-2">
                                <div class="input-group" style="width:160px;">
                                    <button class="btn btn-outline-secondary" type="button" id="btn-minus">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" name="jumlah" id="jumlah"
                                        class="form-control text-center @error('jumlah') is-invalid @enderror"
                                        value="{{ old('jumlah', 1) }}" min="1" max="100" required>
                                    <button class="btn btn-outline-secondary" type="button" id="btn-plus">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Maks. 100 salinan sekaligus.</small>
                            </div>
                            @error('jumlah')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pratinjau kode --}}
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Pratinjau Kode Salinan</label>
                            <div id="kode-preview"
                                class="border rounded-3 p-2 bg-light"
                                style="min-height:40px; max-height:160px; overflow-y:auto;">
                                <span class="text-muted small">Pilih buku terlebih dahulu.</span>
                            </div>
                            <small class="text-muted">Kode dibuat otomatis dan dipastikan unik saat disimpan.</small>
                        </div>
                    </div>
                </div>

                {{-- Lokasi Penyimpanan --}}
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="{{ $iconBox }}" style="{{ $iconBoxStyle }}">
                                <i class="bi bi-bookshelf"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Lokasi Penyimpanan</div>
                                <small class="text-muted">Tentukan rak tempat salinan ini disimpan.</small>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="rak_id" class="form-label fw-semibold">
                                Rak <span class="text-muted fw-normal">(opsional)</span>
                            </label>
                            <select name="rak_id" id="rak_id"
                                class="form-select @error('rak_id') is-invalid @enderror">
                                <option value="" {{ old('rak_id') ? '' : 'selected' }}>Tanpa rak</option>
                                @foreach ($raks as $rak)
                                    <option value="{{ $rak->id }}" {{ old('rak_id') == $rak->id ? 'selected' : '' }}>
                                        {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rak_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom kanan --}}
            <div class="col-lg-4">
                {{-- Status Salinan --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="{{ $iconBox }}" style="{{ $iconBoxStyle }}">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Status Salinan</div>
                                <small class="text-muted">Ketersediaan salinan saat ini.</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror" required>
                                @foreach ($statusOptions as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ old('status', 'tersedia') === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info py-2 mb-0 small">
                            <i class="bi bi-info-circle me-1"></i>
                            Hanya salinan berstatus <strong>Tersedia</strong> yang siap dipinjam.
                        </div>
                    </div>
                </div>

                {{-- Kondisi Buku --}}
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="{{ $iconBox }}" style="{{ $iconBoxStyle }}">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Kondisi Buku</div>
                                <small class="text-muted">Kondisi fisik salinan.</small>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="kondisi_buku" class="form-label fw-semibold">
                                Kondisi <span class="text-danger">*</span>
                            </label>
                            <select name="kondisi_buku" id="kondisi_buku"
                                class="form-select @error('kondisi_buku') is-invalid @enderror" required>
                                @foreach ($kondisiOptions as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ old('kondisi_buku', 'baik') === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kondisi_buku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bar aksi --}}
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-body d-flex justify-content-end gap-2 py-3">
                <a href="{{ route('admin.exemplar.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Salinan
                </button>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
    (function () {
        'use strict';

        const bookSelect  = document.getElementById('book_id');
        const jumlahInput = document.getElementById('jumlah');
        const btnMinus    = document.getElementById('btn-minus');
        const btnPlus     = document.getElementById('btn-plus');
        const kodePreview = document.getElementById('kode-preview');
        const url         = @json(route('admin.exemplar.next-kode'));

        const MIN = 1, MAX = 100;
        let requestId = 0;

        // ── render helpers ──────────────────────────────────────────────
        function renderHint(msg) {
            kodePreview.innerHTML = `<span class="text-muted small">${msg}</span>`;
        }
        function renderLoading() {
            kodePreview.innerHTML =
                '<span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>Membuat kode…</span>';
        }
        function renderError() {
            kodePreview.innerHTML =
                '<span class="text-danger small"><i class="bi bi-exclamation-circle me-1"></i>Gagal membuat kode, coba lagi.</span>';
        }
        function renderBadges(list) {
            kodePreview.innerHTML = list
                .map(k => `<span class="badge bg-light border text-dark font-monospace me-1 mb-1">${k}</span>`)
                .join('');
        }

        // ── fetch kode dari server ───────────────────────────────────────
        async function loadKode() {
            const bookId = bookSelect.value;
            const jumlah = clamp(parseInt(jumlahInput.value) || MIN);

            if (!bookId) { renderHint('Pilih buku terlebih dahulu.'); return; }

            const current = ++requestId;
            renderLoading();

            try {
                const res = await fetch(
                    `${url}?book_id=${encodeURIComponent(bookId)}&jumlah=${jumlah}`,
                    { headers: { Accept: 'application/json' } }
                );
                if (!res.ok) throw new Error();
                const data = await res.json();
                if (current !== requestId) return; // respons lama, buang

                const list = Array.isArray(data.kode) ? data.kode : [data.kode];
                renderBadges(list);
            } catch {
                if (current !== requestId) return;
                renderError();
            }
        }

        // ── stepper ─────────────────────────────────────────────────────
        function clamp(val) { return Math.min(MAX, Math.max(MIN, val || MIN)); }

        function step(delta) {
            jumlahInput.value = clamp((parseInt(jumlahInput.value) || MIN) + delta);
            loadKode();
        }

        btnMinus.addEventListener('click', () => step(-1));
        btnPlus.addEventListener('click',  () => step(+1));

        // ── event listeners ─────────────────────────────────────────────
        bookSelect.addEventListener('change', loadKode);
        jumlahInput.addEventListener('change', () => {
            jumlahInput.value = clamp(parseInt(jumlahInput.value) || MIN);
            loadKode();
        });

        // Muat ulang setelah error validasi (buku sudah terpilih)
        if (bookSelect.value) loadKode();
    })();
    </script>
    @endpush
@endsection