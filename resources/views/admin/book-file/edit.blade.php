@extends('layouts.admin')

@section('title', 'Edit File Buku')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Edit File Buku</h5>
            <a href="{{ route('admin.book-file.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.book-file.update', $bookFile->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="book_id" class="form-label fw-semibold">Buku <span class="text-danger">*</span></label>
                    <select name="book_id" id="book_id"
                        class="form-select @error('book_id') is-invalid @enderror">
                        <option value="">-- Pilih Buku --</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}"
                                {{ old('book_id', $bookFile->book_id) == $book->id ? 'selected' : '' }}>
                                {{ $book->judul }}
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="file_type" class="form-label fw-semibold">Format File <span class="text-danger">*</span></label>
                    <select name="file_type" id="file_type"
                        class="form-select @error('file_type') is-invalid @enderror">
                        <option value="">-- Pilih Format --</option>
                        @foreach (['PDF', 'EPUB', 'MOBI', 'TXT'] as $format)
                            <option value="{{ $format }}"
                                {{ old('file_type', $bookFile->file_type) == $format ? 'selected' : '' }}>
                                {{ $format }}
                            </option>
                        @endforeach
                    </select>
                    @error('file_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label fw-semibold">Upload File Baru</label>

                    @if ($bookFile->file_path)
                        <div class="alert alert-info d-flex align-items-center gap-2 py-2 mb-2">
                            <i class="bi bi-file-earmark-check"></i>
                            <span>File saat ini: <strong>{{ basename($bookFile->file_path) }}</strong>
                                ({{ number_format($bookFile->file_size, 2) }} MB)</span>
                            <a href="{{ asset('storage/' . $bookFile->file_path) }}"
                                class="btn btn-sm btn-outline-info ms-auto" download>
                                <i class="bi bi-download me-1"></i> Download
                            </a>
                        </div>
                    @endif

                    <input type="file" name="file" id="file"
                        class="form-control @error('file') is-invalid @enderror"
                        accept=".pdf,.epub,.mobi,.txt">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti file. Maks. 50MB.</div>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i> Perbarui
                    </button>
                    <a href="{{ route('admin.book-file.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection