@extends('layouts.app')

@section('title', 'Kelola Buku')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <div class="card border-0 shadow-sm rounded-3">
        <div
            class="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Kelola Buku</h6>
                <small class="text-secondary">Daftar koleksi buku, kategori, dan persediaan.</small>
            </div>
            <a href="{{ route('admin.book.create') }}" class="btn btn-primary btn-sm px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i>Tambah Buku
            </a>
        </div>

        <div class="card-body px-4 pb-4 pt-0">
            <div class="table-responsive">
                <table id="booksTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light small text-secondary">
                        <tr>
                            <th class="ps-3" width="56">No</th>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end pe-3" width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            @php
                                $judul = $book->judul ?? $book->judul_buku ?? '-';
                                $authors = optional($book->authors)->pluck('nama_penulis')->filter();
                                if ($authors->isEmpty() && !empty($book->penulis)) {
                                    $authors = collect([$book->penulis]);
                                }
                                $tersedia = $book->stock_tersedia ?? 0;
                                $total = $book->total_stock ?? 0;
                            @endphp
                            <tr>
                                <td class="ps-3 text-secondary small">
                                    {{ $loop->iteration }}
                                </td>

                                <td style="min-width: 220px;">
                                    <a href="{{ route('admin.book.show', $book->id) }}"
                                        class="d-flex align-items-center gap-3 text-decoration-none">
                                        @if ($book->cover)
                                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $judul }}"
                                                class="rounded-2 border object-fit-cover flex-shrink-0" width="40" height="54">
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $judul }}</div>
                                            <div class="small text-secondary">ISBN: {{ $book->isbn ?: '-' }}</div>
                                        </div>
                                    </a>
                                </td>

                                <td class="text-nowrap">
                                    @forelse ($book->categories->take(1) as $cat)
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-2.5 py-1.5">
                                            {{ $cat->nama_kategori }}
                                        </span>
                                        @if ($book->categories->count() > 1)
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-1.5"
                                                title="{{ $book->categories->skip(1)->pluck('nama_kategori')->join(', ') }}">
                                                +{{ $book->categories->count() - 1 }}
                                            </span>
                                        @endif
                                    @empty
                                        <span class="text-secondary small">Belum ada</span>
                                    @endforelse
                                </td>

                                <td style="min-width: 150px;">
                                    @if ($authors->isNotEmpty())
                                        <div class="small text-dark">{{ $authors->first() }}</div>
                                        @if ($authors->count() > 1)
                                            <small class="text-secondary">+{{ $authors->count() - 1 }} penulis lainnya</small>
                                        @endif
                                    @else
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </td>

                                <td class="text-nowrap small text-dark">{{ $book->publisher->nama_penerbit ?? '-' }}</td>

                                <td class="text-center text-nowrap small text-secondary">{{ $book->tahun_terbit ?: '-' }}</td>

                                <td class="text-center text-nowrap">
                                    <span
                                        class="badge rounded-pill {{ $tersedia > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-2.5 py-1.5">
                                        {{ $tersedia }} / {{ $total }}
                                    </span>
                                </td>

                                <td class="text-end pe-3 text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.book.show', $book->id) }}"
                                            class="btn btn-sm btn-outline-success" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.book.edit', $book->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.book.destroy', $book->id) }}" method="POST"
                                            class="d-inline form-delete" data-label="buku {{ $judul }}">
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function () {
            $('#booksTable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                columnDefs: [
                    { orderable: false, searchable: false, targets: [0, 7] }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data buku yang cocok",
                    emptyTable: "Belum ada data buku",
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