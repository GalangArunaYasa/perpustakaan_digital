@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Buku</h4>
            <p class="text-secondary mb-0 small">
                Tambahkan koleksi buku baru ke perpustakaan.
            </p>
        </div>

        <a href="{{ route('admin.book.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Error Summary --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                <i class="bi bi-exclamation-circle"></i>
                Periksa kembali data buku
            </div>
            <div class="small">
                Terdapat beberapa data yang belum sesuai. Silakan periksa kolom yang ditandai.
            </div>
        </div>
    @endif

    <form action="{{ route('admin.book.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('admin.book._form')
    </form>

</div>
@endsection

@include('admin.book._script')