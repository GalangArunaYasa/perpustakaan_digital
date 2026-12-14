@extends('layouts.admin') {{-- sesuaikan dengan layout Anda --}}

@section('content')
<div class="container-fluid py-4">
    <h1 class="h4 mb-3">Dashboard perpustakaan</h1>

    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
        @foreach ($ringkasan as $label => $jumlah)
            <div class="col">
                <div class="card card-body">
                    <span class="text-muted small">{{ $label }}</span>
                    <span class="fs-3 fw-semibold">{{ $jumlah }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        @foreach ([
            ['chartStatus', 'Status eksemplar', 'col-lg-4'],
            ['chartKategori', 'Judul per kategori (8 teratas)', 'col-lg-8'],
            ['chartRak', 'Eksemplar per rak', 'col-12'],
        ] as [$id, $judul, $lebar])
            <div class="{{ $lebar }}">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold">{{ $judul }}</div>
                    <div class="card-body">
                        <div class="position-relative" style="height: 300px">
                            <canvas id="{{ $id }}" role="img" aria-label="{{ $judul }}"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
    <script type="application/json" id="dataChart">@json($chart)</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush 