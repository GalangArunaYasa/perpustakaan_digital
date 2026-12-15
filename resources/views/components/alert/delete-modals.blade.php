{{-- alert delete publisher --}}
@if (session('delete_publisher'))
    @php
        $confirmation = session('delete_publisher');
    @endphp

    <div class="modal fade" id="confirmDeletePublisherModal" tabindex="-1" aria-labelledby="confirmDeletePublisherModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeletePublisherModalLabel">Konfirmasi Hapus Penerbit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ $confirmation['message'] }}
                    </div>

                    <p class="mb-2">
                        Penerbit: <strong>{{ $confirmation['judul'] }}</strong>
                    </p>

                    <p class="text-secondary small mb-0">
                        Pilih tindakan yang ingin dilakukan.
                    </p>
                </div>

                <div class="modal-footer flex-column gap-2">
                    <form action="{{ route('admin.publisher.destroy', $confirmation['id']) }}" method="POST"
                        class="w-100 d-flex flex-column gap-2">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="mode" value="single">

                        <button type="submit" class="btn btn-danger w-100"
                            onclick="return confirm('Hapus penerbit ini saja? Data buku tidak akan dihapus.')">
                            <i class="bi bi-trash me-1"></i>
                            Hapus Penerbit Ini Saja (Buku Tetap Ada)
                        </button>
                    </form>

                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('confirmDeletePublisherModal');
            if (el && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            }
        });
    </script>
@endif
{{-- alert delete buku --}}
@if (session('confirm_delete'))
    @php
        $confirmation = session('confirm_delete');
    @endphp

    <div class="modal fade" id="confirmDeleteBookModal" tabindex="-1" aria-labelledby="confirmDeleteBookModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteBookModalLabel">Konfirmasi Hapus Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ $confirmation['message'] }}
                    </div>

                    <p class="mb-2">
                        Buku: <strong>{{ $confirmation['judul'] }}</strong>
                    </p>

                    <p class="text-secondary small mb-0">
                        Pilih tindakan yang ingin dilakukan.
                    </p>
                </div>

                <div class="modal-footer flex-column">
                    <form action="{{ route('admin.book.destroy', $confirmation['id']) }}" method="POST" class="w-100">
                        @csrf
                        @method('DELETE')

                        <button type="submit" name="force" value="1" class="btn btn-danger w-100"
                            onclick="return confirm('Apakah kamu yakin ingin menghapus buku beserta seluruh data eksemplarnya secara permanen?')">
                            <i class="bi bi-trash me-1"></i>
                            Hapus Buku dan Semua Eksemplar
                        </button>
                    </form>

                    <a href="{{ route('admin.exemplar.index', ['book_id' => $confirmation['id']]) }}"
                        class="btn btn-outline-primary w-100">
                        <i class="bi bi-list-ul me-1"></i>
                        Kelola Eksemplar Secara Manual
                    </a>

                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </div>
        </div>
    </div>
@endif

{{-- alert delete kategori --}}
@if (session('delete_kategori'))
    @php
        $confirmation = session('delete_kategori');
    @endphp

    <div class="modal fade" id="confirmDeleteCategoryModal" tabindex="-1" aria-labelledby="confirmDeleteCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteCategoryModalLabel">Konfirmasi Hapus Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ $confirmation['message'] }}
                    </div>

                    <p class="mb-2">
                        Kategori: <strong>{{ $confirmation['judul'] }}</strong>
                    </p>

                    <p class="text-secondary small mb-0">
                        Pilih tindakan yang ingin dilakukan.
                    </p>
                </div>

                <div class="modal-footer flex-column gap-2">
                    <form action="{{ route('admin.category.destroy', $confirmation['id']) }}" method="POST"
                        class="w-100 d-flex flex-column gap-2">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="mode" value="single">

                        <button type="submit" class="btn btn-danger w-100"
                            onclick="return confirm('Hapus kategori ini saja? Data buku tidak akan dihapus.')">
                            <i class="bi bi-trash me-1"></i>
                            Hapus Kategori Ini Saja (Buku Tetap Ada)
                        </button>
                    </form>

                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('confirmDeleteCategoryModal');
            if (el && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            }
        });
    </script>
@endif

{{-- alert delete author --}}
@if (session('delete_author'))
    @php
        $confirmation = session('delete_author');
    @endphp

    <div class="modal fade" id="confirmDeleteAuthorModal" tabindex="-1" aria-labelledby="confirmDeleteAuthorModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteAuthorModalLabel">Konfirmasi Hapus Penulis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ $confirmation['message'] }}
                    </div>

                    <p class="mb-2">
                        Penulis: <strong>{{ $confirmation['judul'] }}</strong>
                    </p>

                    <p class="text-secondary small mb-0">
                        Pilih tindakan yang ingin dilakukan.
                    </p>
                </div>

                <div class="modal-footer flex-column gap-2">
                    <form action="{{ route('admin.author.destroy', $confirmation['id']) }}" method="POST"
                        class="w-100 d-flex flex-column gap-2">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="mode" value="single">

                        <button type="submit" class="btn btn-danger w-100"
                            onclick="return confirm('Hapus penulis ini saja? Data buku tidak akan dihapus.')">
                            <i class="bi bi-trash me-1"></i>
                            Hapus Penulis Ini Saja (Buku Tetap Ada)
                        </button>
                    </form>

                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('confirmDeleteAuthorModal');
            if (el && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            }
        });
    </script>
@endif