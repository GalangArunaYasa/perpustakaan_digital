@php
    $edit = $mode === 'edit';
    $id = $edit ? $book->id : null;
    $modalId = $edit ? 'modalEdit' . $id : 'modalTambah';
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-md-down">

        <form action="{{ $edit ? route('book.update', $id) : route('book.store') }}" method="POST"
            enctype="multipart/form-data" class="modal-content border-0 shadow">

            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <div class="modal-header px-4">
                <div>
                    <h5 class="modal-title fw-semibold">
                        <i class="bi {{ $edit ? 'bi-pencil-square' : 'bi-journal-plus' }} text-primary me-2"></i>
                        {{ $edit ? 'Edit Buku' : 'Tambah Buku' }}
                    </h5>
                    <small class="text-body-secondary">
                        {{ $edit ? 'Perbarui' : 'Lengkapi' }} informasi buku di bawah ini
                    </small>
                </div>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body bg-body-tertiary p-4">
                @include('admin.book.partials.fields', [
                    'book' => $book,
                    'edit' => $edit,
                    'id' => $id
                ])
            </div>

            <div class="modal-footer px-4">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i>
                    {{ $edit ? 'Simpan Perubahan' : 'Simpan Buku' }}
                </button>
            </div>

        </form>
    </div>
</div>