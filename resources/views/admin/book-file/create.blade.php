@extends('layouts.admin')

@section('title', 'Tambah File Buku')

@push('styles')
    <style>
        .dropzone-box {
            border: 2px dashed var(--bs-border-color);
            border-radius: 0.75rem;
            background-color: var(--bs-light);
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .dropzone-box:hover,
        .dropzone-box.is-dragover {
            border-color: var(--bs-primary);
            background-color: rgba(var(--bs-primary-rgb), 0.05);
        }

        .dropzone-box.is-invalid {
            border-color: var(--bs-danger);
        }
    </style>
@endpush

@section('content')
    @php
        $bookMeta = $books->mapWithKeys(fn($b) => [
            $b->id => [
                'judul' => $b->judul ?? $b->judul_buku ?? '-',
                'isbn' => $b->isbn ?: '-',
                'penerbit' => $b->publisher->nama_penerbit ?? '-',
                'tahun' => $b->tahun_terbit ?: '-',
                'cover' => $b->cover ? asset('storage/' . $b->cover) : '',
            ],
        ]);
    @endphp

    <form id="bookFileForm" action="{{ route('admin.book-file.store') }}" method="POST" enctype="multipart/form-data"
        data-books='@json($bookMeta)'>
        @csrf
        <input type="hidden" name="file_type" id="file_type" value="{{ old('file_type') }}">

        <div class="row g-4">
            {{-- KOLOM KIRI: FORM FILE DIGITAL --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                    <i class="bi bi-file-earmark-plus fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Tambah File Buku</h6>
                                    <small class="text-secondary">Unggah berkas digital untuk koleksi buku.</small>
                                </div>
                            </div>

                            <a href="{{ route('admin.book-file.index') }}" class="btn btn-light border btn-sm px-3">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                        </div>

                        {{-- PILIH BUKU --}}
                        <div class="mb-4">
                            <label for="book_id" class="form-label fw-semibold">
                                Pilih Buku <span class="text-danger">*</span>
                            </label>
                            <select name="book_id" id="book_id" class="form-select @error('book_id') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                                        {{ $book->judul ?? $book->judul_buku }}
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- DROPZONE BERKAS DIGITAL --}}
                        <div class="mb-3">
                            <label for="file" class="form-label fw-semibold">
                                Berkas Digital <span class="text-danger">*</span>
                            </label>

                            <div id="dropzone" class="dropzone-box p-4 text-center @error('file') is-invalid @enderror">
                                <input type="file" name="file" id="file" class="d-none @error('file') is-invalid @enderror"
                                    accept=".pdf,.epub,.mobi,.txt" required>

                                <div id="dropzonePrompt">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-2"
                                        style="width: 48px; height: 48px;">
                                        <i class="bi bi-cloud-arrow-up fs-4"></i>
                                    </div>
                                    <div class="fw-semibold small text-dark">
                                        Seret & lepas file ke sini, atau <span
                                            class="text-primary text-decoration-underline">pilih file</span>
                                    </div>
                                    <div class="small text-secondary mt-1">
                                        Format didukung: <strong>PDF, EPUB, MOBI, TXT</strong> • Maks. <strong>50
                                            MB</strong>
                                    </div>
                                </div>

                                <div id="selectedFileBox" class="d-none text-start">
                                    <div class="d-flex align-items-center justify-content-between gap-3">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                                style="width: 42px; height: 42px;">
                                                <i class="bi bi-file-earmark-text fs-5"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="fw-semibold small text-dark text-truncate" id="fileNameText">-
                                                </div>
                                                <div class="d-flex align-items-center gap-2 mt-1">
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary"
                                                        id="fileExtBadge">-</span>
                                                    <span class="small text-secondary" id="fileSizeText">0 MB</span>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="button" id="clearFileBtn"
                                            class="btn btn-sm btn-outline-danger rounded-circle flex-shrink-0"
                                            title="Hapus file">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div id="clientFileError" class="text-danger small mt-1 d-none"></div>
                            @error('file')
                            <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            @error('file_type')
                            <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="alert alert-light border small text-secondary mb-4">
                            <i class="bi bi-magic text-primary me-1"></i>
                            Format file akan terdeteksi otomatis dari ekstensi berkas yang kamu pilih.
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                            <a href="{{ route('admin.book-file.index') }}" class="btn btn-light border px-4">
                                Batal
                            </a>
                            <button type="submit" id="submitBtn" class="btn btn-primary px-4">
                                <span id="submitSpinner" class="spinner-border spinner-border-sm me-2 d-none"
                                    role="status"></span>
                                <i id="submitIcon" class="bi bi-save me-2"></i>
                                <span id="submitText">Simpan File</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: PREVIEW DETAIL BUKU --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="bi bi-book fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Preview Buku Terpilih</h6>
                                <small class="text-secondary">Ringkasan identitas buku tujuan.</small>
                            </div>
                        </div>

                        <div id="bookEmptyPreview" class="text-center text-secondary py-5 px-3 rounded-3 bg-light border">
                            <i class="bi bi-journal-text fs-1 d-block mb-2 opacity-50"></i>
                            <div class="fw-semibold small text-dark">Belum ada buku dipilih</div>
                            <small>Pilih buku di form sebelah kiri untuk melihat detailnya.</small>
                        </div>

                        <div id="bookDetailPreview" class="d-none">
                            <div class="d-flex gap-3 p-3 rounded-3 bg-light border mb-3">
                                <img id="previewCover" src="" alt="Cover buku"
                                    class="rounded-2 border object-fit-contain bg-white flex-shrink-0 d-none"
                                    style="width: 64px; height: 88px;">
                                <div id="previewCoverFallback"
                                    class="rounded-2 border bg-white d-flex align-items-center justify-content-center text-secondary flex-shrink-0"
                                    style="width: 64px; height: 88px;">
                                    <i class="bi bi-book fs-4"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold text-dark" id="previewJudul">-</div>
                                    <div class="small text-secondary mt-1">Penerbit: <span id="previewPenerbit">-</span>
                                    </div>
                                    <div class="small text-secondary">ISBN: <span id="previewIsbn">-</span></div>
                                    <div class="small text-secondary">Tahun: <span id="previewTahun">-</span></div>
                                </div>
                            </div>

                            <div class="small text-secondary">
                                <i class="bi bi-shield-check text-primary me-1"></i>
                                File ini akan tertaut langsung ke koleksi buku yang dipilih.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-book-file-create.js') }}"></script>
@endpush