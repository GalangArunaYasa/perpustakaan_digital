@extends('layouts.app')

@section('title', 'Kelola File Buku')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Kelola File Buku</h5>
            <a href="{{ route('admin.book-file.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah File
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Format</th>
                            <th>Ukuran File</th>
                            <th>Lokasi Berkas</th>
                            <th>Diunggah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookFiles as $file)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $file->book->judul ?? '-' }}</div>
                                    <small class="text-muted">ISBN: {{ $file->book->isbn ?? '-' }}</small>
                                </td>
                                <td>
                                    @php
                                        $formatColors = [
                                            'PDF' => 'danger',
                                            'EPUB' => 'success',
                                            'MOBI' => 'warning',
                                            'TXT' => 'secondary',
                                        ];
                                        $color = $formatColors[$file->file_type] ?? 'primary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}-subtle text-{{ $color }}">
                                        <i class="bi bi-file-earmark me-1"></i>{{ $file->file_type }}
                                    </span>
                                </td>
                                <td>
                                    {{ $file->file_size ? number_format($file->file_size, 2) . ' MB' : '-' }}
                                </td>
                                <td>
                                    @if ($file->file_path)
                                        <span class="text-truncate d-inline-block" style="max-width: 200px;"
                                            title="{{ $file->file_path }}">
                                            {{ $file->file_path }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $file->created_at?->format('d M Y') ?? '-' }}</td>
                                <td class="text-end pe-4 text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.book-file.show', $file->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.book-file.edit', $file->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        @if ($file->file_path)
                                            <a href="{{ asset('storage/' . $file->file_path) }}"
                                                class="btn btn-sm btn-outline-success" title="Download" download>
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif

                                        <form action="{{ route('admin.book-file.destroy', $file->id) }}" method="POST"
                                            class="d-inline form-delete"
                                            data-label="file {{ $file->file_type }} - {{ $file->book->judul ?? '#' . $file->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data file buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection