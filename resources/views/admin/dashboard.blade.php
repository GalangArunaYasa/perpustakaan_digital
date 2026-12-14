@extends('layouts.admin') {{-- sesuaikan dengan layout Anda --}}

@push('styles')
<style>
    .kpi-card {
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .06) !important;
    }
    .kpi-icon {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.75rem;
    }
    .chart-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: var(--bs-secondary-color);
        text-align: center;
    }
</style>
@endpush

@section('content')
    @php
        // Pemetaan visual opsional untuk mempercantik kartu ringkasan (aman jika key tidak cocok)
        $temaKartu = [
            ['bg' => 'bg-primary-subtle text-primary', 'ikon' => 'bi-book'],
            ['bg' => 'bg-success-subtle text-success', 'ikon' => 'bi-journal-check'],
            ['bg' => 'bg-warning-subtle text-warning', 'ikon' => 'bi-arrow-left-right'],
            ['bg' => 'bg-info-subtle text-info',       'ikon' => 'bi-grid'],
        ];
    @endphp

    <div class="container-fluid py-4">
        {{-- Header Halaman --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Dashboard Perpustakaan</h1>
                <p class="text-muted small mb-0">Ringkasan ketersediaan koleksi, kategori, dan distribusi rak</p>
            </div>
            <span class="badge bg-light text-secondary border fw-normal px-3 py-2">
                Diperbarui: {{ now()->translatedFormat('d M Y, H:i') }}
            </span>
        </div>

        {{-- Kartu Ringkasan --}}
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
            @foreach ($ringkasan as $label => $jumlah)
                @php $tema = $temaKartu[$loop->index % count($temaKartu)]; @endphp
                <div class="col">
                    <div class="card kpi-card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <div class="text-muted small fw-medium mb-1">{{ ucfirst($label) }}</div>
                                <div class="fs-3 fw-bold lh-1">
                                    {{ is_numeric($jumlah) ? number_format($jumlah, 0, ',', '.') : $jumlah }}
                                </div>
                            </div>
                            <div class="kpi-icon {{ $tema['bg'] }} flex-shrink-0">
                                {{-- Jika proyek memakai Bootstrap Icons, ikon otomatis tampil; jika tidak, fallback ke titik indikator --}}
                                <i class="bi {{ $tema['ikon'] }} fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Baris Grafik --}}
        <div class="row g-3">
            @foreach ([
                ['chartStatus',   'Status Eksemplar',        'Proporsi kondisi & ketersediaan koleksi', 'col-lg-4'],
                ['chartKategori', 'Judul per Kategori',      '8 kategori dengan jumlah judul terbanyak', 'col-lg-8'],
                ['chartRak',      'Distribusi Eksemplar per Rak', 'Sebaran fisik buku pada setiap rak penyimpanan', 'col-12'],
            ] as [$id, $judul, $subjudul, $lebar])
                <div class="{{ $lebar }}">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0 px-3">
                            <h2 class="h6 fw-semibold mb-0">{{ $judul }}</h2>
                            <p class="text-muted small mb-0">{{ $subjudul }}</p>
                        </div>
                        <div class="card-body pt-3">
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
    <script>
        (() => {
            const raw = document.getElementById('dataChart')?.textContent || '{}';
            const data = JSON.parse(raw);

            const css = getComputedStyle(document.documentElement);
            const warna = (nama) => css.getPropertyValue(`--bs-${nama}`).trim() || '#6c757d';
            const formatAngka = (val) => new Intl.NumberFormat('id-ID').format(val);

            // Konfigurasi global agar font & tooltip serasi dengan Bootstrap
            Chart.defaults.font.family = css.getPropertyValue('--bs-body-font-family').trim() || 'system-ui, sans-serif';
            Chart.defaults.color = css.getPropertyValue('--bs-secondary-color').trim() || '#6c757d';

            const tooltipUmum = {
                backgroundColor: 'rgba(33, 37, 41, 0.92)',
                padding: 10,
                cornerRadius: 8,
                displayColors: true,
                callbacks: {
                    label: (ctx) => {
                        const nilai = ctx.parsed.y ?? ctx.parsed;
                        return ` ${ctx.label || ctx.dataset.label}: ${formatAngka(nilai)}`;
                    }
                }
            };

            const tampilkanKosong = (canvas) => {
                const wrapper = canvas.parentElement;
                wrapper.innerHTML = `
                    <div class="chart-empty">
                        <span class="fw-medium">Belum ada data untuk ditampilkan</span>
                        <span class="small">Data akan muncul setelah koleksi ditambahkan</span>
                    </div>`;
            };

            const buat = (id, type, sumber, background, options = {}) => {
                const canvas = document.getElementById(id);
                if (!canvas) return;

                const labels = sumber?.labels || [];
                const values = sumber?.data || [];
                const total = values.reduce((acc, n) => acc + (Number(n) || 0), 0);

                if (!labels.length || total === 0) {
                    tampilkanKosong(canvas);
                    return;
                }

                new Chart(canvas, {
                    type,
                    data: {
                        labels,
                        datasets: [{
                            label: 'Jumlah',
                            data: values,
                            backgroundColor: background,
                            borderWidth: type === 'doughnut' ? 2 : 0,
                            borderColor: '#ffffff',
                            borderRadius: type === 'bar' ? 6 : 0,
                            maxBarThickness: 44,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        ...options,
                    },
                });
            };

            const opsiBatang = {
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipUmum,
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: {
                            precision: 0,
                            callback: (val) => formatAngka(val),
                        },
                    },
                },
            };

            buat(
                'chartStatus',
                'doughnut',
                data.status,
                ['success', 'warning', 'info', 'danger'].map(warna),
                {
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 16,
                            },
                        },
                        tooltip: tooltipUmum,
                    },
                }
            );

            buat('chartKategori', 'bar', data.kategori, warna('primary'), opsiBatang);
            buat('chartRak', 'bar', data.rak, warna('info'), opsiBatang);
        })();
    </script>
@endpush