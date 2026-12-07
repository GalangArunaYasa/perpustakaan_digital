@extends('layouts.admin')

@section('title', 'Tambah Salinan Buku')

@php
    $statusOptions = ['tersedia' => 'Tersedia', 'dipinjam' => 'Dipinjam', 'diperbaiki' => 'Diperbaiki', 'hilang' => 'Hilang'];
    $kondisiOptions = ['baik' => 'Baik', 'rusak' => 'Rusak'];
    $iconBox = 'd-flex align-items-center justify-content-center rounded-3 flex-shrink-0';
    $iconBoxStyle = 'width:40px;height:40px;background:#e8f0fe;color:#0d6efd;font-size:1.1rem;';
@endphp

@section('content')
    {{-- Header halaman --}}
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
                                <small class="text-muted">Pilih buku dan beri kode unik untuk salinan ini.</small>
                            </div>
                        </div>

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

                        <div class="mb-0">
                            <label for="kode_salinan" class="form-label fw-semibold">
                                Kode Salinan <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="kode_salinan" class="form-control font-monospace bg-light"
                                placeholder="Pilih buku terlebih dahulu" readonly>
                            <small class="text-muted" id="kode_hint">
                                Kode dibuat otomatis setelah buku dipilih.
                            </small>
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
                const bookSelect = document.getElementById('book_id');
                const kodeInput = document.getElementById('kode_salinan');
                const kodeHint = document.getElementById('kode_hint');
                const url = @json(route('admin.exemplar.next-kode'));
                let requestId = 0;

                async function loadKode() {
                    const bookId = bookSelect.value;
                    if (!bookId) {
                        kodeInput.value = '';
                        return;
                    }

                    const current = ++requestId;
                    kodeInput.value = 'Membuat kode...';

                    try {
                        const response = await fetch(url + '?book_id=' + encodeURIComponent(bookId), {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!response.ok) throw new Error('Gagal memuat kode');
                        const data = await response.json();

                        // Abaikan respons lama jika pengguna sudah memilih buku lain
                        if (current !== requestId) return;
                        kodeInput.value = data.kode;
                        kodeHint.textContent = 'Kode final dipastikan unik saat data disimpan.';
                    } catch (e) {
                        if (current !== requestId) return;
                        kodeInput.value = '';
                        kodeHint.textContent = 'Gagal membuat kode, coba pilih buku lagi.';
                    }
                }

                bookSelect.addEventListener('change', loadKode);
                // Jika halaman dimuat ulang dengan buku terpilih (mis. setelah error validasi)
                if (bookSelect.value) loadKode();
            })();
        </script>
    @endpush
@endsection