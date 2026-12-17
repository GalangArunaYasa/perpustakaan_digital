@extends('layouts.app')

@section('title', 'Kelola File Buku')

@section('content')
    <div class="card border-0 shadow-sm rounded-3">
        <div
            class="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Kelola File Buku</h6>
                <small class="text-secondary">Daftar berkas digital (PDF, EPUB, MOBI, TXT) per buku.</small>
            </div>
            <a href="{{ route('admin.book-file.create') }}" class="btn btn-primary btn-sm px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i>Tambah File
            </a>
        </div>

        <div class="card-body px-4 pb-4 pt-0">
            <div class="table-responsive">
                <table id="FileTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light small text-secondary">
                        <tr>
                            <th class="ps-3" width="56">No</th>
                            <th>Judul Buku</th>
                            <th>Format</th>
                            <th>Ukuran File</th>
                            <th>Lokasi Berkas</th>
                            <th>Diunggah</th>
                            <th class="text-end pe-3" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookFiles as $file)
                            @php
                                $format = strtoupper((string) $file->file_type);
                                $formatColors = [
                                    'PDF' => 'danger',
                                    'EPUB' => 'success',
                                    'MOBI' => 'warning',
                                    'TXT' => 'secondary',
                                ];
                                $color = $formatColors[$format] ?? 'primary';
                                $judulBuku = $file->book->judul ?? $file->book->judul_buku ?? '-';
                            @endphp
                            <tr>
                                <td class="ps-3 text-secondary small">
                                    {{ $loop->iteration }}
                                </td>

                                <td style="min-width: 200px;">
                                    <div class="fw-semibold text-dark">{{ $judulBuku }}</div>
                                    <div class="small text-secondary">ISBN: {{ $file->book->isbn ?: '-' }}</div>
                                </td>

                                <td class="text-nowrap">
                                    <span class="badge rounded-pill bg-{{ $color }}-subtle text-{{ $color }} px-2.5 py-1.5">
                                        <i class="bi bi-file-earmark me-1"></i>{{ $format ?: '-' }}
                                    </span>
                                </td>

                                <td class="text-nowrap small text-dark">
                                    {{ $file->file_size ? number_format($file->file_size, 2) . ' MB' : '-' }}
                                </td>

                                <td>
                                    @if ($file->file_path)
                                        <span class="text-truncate d-inline-block small text-secondary"
                                            style="max-width: 200px;" title="{{ $file->file_path }}">
                                            {{ $file->file_path }}
                                        </span>
                                    @else
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </td>

                                <td class="text-nowrap small text-secondary">
                                    {{ $file->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td class="text-end pe-3 text-nowrap">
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
                                            data-label="file {{ $format }} - {{ $judulBuku }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#FileTable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                columnDefs: [
                    { orderable: false, searchable: false, targets: [0, 6] }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data file buku yang cocok",
                    emptyTable: "Belum ada data file buku",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });
    </script>
@endpush