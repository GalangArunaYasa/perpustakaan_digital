@extends('layouts.admin')

@section('title', 'Detail File Buku')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Detail File Buku</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.book-file.edit', $bookFile->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <a href="{{ route('admin.book-file.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-bordered align-middle">
                <tbody>
                    <tr>
                        <th style="width: 200px;">Judul Buku</th>
                        <td>{{ $bookFile->book->judul ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td>{{ $bookFile->book->isbn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Format File</th>
                        <td>
                            @php
                                $formatColors = [
                                    'PDF'  => 'danger',
                                    'EPUB' => 'success',
                                    'MOBI' => 'warning',
                                    'TXT'  => 'secondary',
                                ];
                                $color = $formatColors[$bookFile->file_type] ?? 'primary';
                            @endphp
                            <span class="badge bg-{{ $color }}-subtle text-{{ $color }}">
                                <i class="bi bi-file-earmark me-1"></i>{{ $bookFile->file_type }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Ukuran File</th>
                        <td>{{ $bookFile->file_size ? number_format($bookFile->file_size, 2) . ' MB' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi Berkas</th>
                        <td>{{ $bookFile->file_path ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Diunggah</th>
                        <td>{{ $bookFile->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Aksi File</th>
                        <td>
                            @if ($bookFile->file_path)
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('admin.book-file.view', $bookFile->id) }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i> Lihat / Baca File
                                    </a>

                                    <a href="{{ asset('storage/' . $bookFile->file_path) }}"
                                        class="btn btn-success btn-sm" download>
                                        <i class="bi bi-download me-1"></i> Download {{ $bookFile->file_type }}
                                    </a>
                                </div>
                            @else
                                <span class="text-muted">File tidak tersedia</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection