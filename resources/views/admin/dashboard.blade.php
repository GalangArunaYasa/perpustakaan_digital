@extends('layouts.app') {{-- sesuaikan dengan layout Anda --}}

@push('styles')
<style>
    .dash-card {
        border: 1px solid var(--bs-border-color-translucent);
        border-radius: 1rem;
        background: var(--bs-body-bg);
        box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
    }
    .kpi-card { transition: transform .18s ease, box-shadow .18s ease; }
    .kpi-card:hover { transform: translateY(-2px); box-shadow: 0 .75rem 1.5rem rgba(16, 24, 40, .08); }
    .kpi-icon {
        width: 48px; height: 48px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: .85rem; font-size: 1.35rem;
    }
    .kpi-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; }
    .insight-item { display: flex; align-items: center; gap: .75rem; }
    .insight-item + .insight-item { border-left: 1px solid var(--bs-border-color-translucent); }
    @media (max-width: 767.98px) {
        .insight-item + .insight-item { border-left: 0; border-top: 1px solid var(--bs-border-color-translucent); padding-top: .75rem; }
    }
    .chart-box { position: relative; height: 300px; }
    .chart-box.tall { height: 360px; }
    .chart-empty {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        height: 100%; text-align: center; color: var(--bs-secondary-color); gap: .25rem;
    }
    .chart-empty i { font-size: 2rem; opacity: .5; }
    .legend-row {
        display: flex; align-items: center; justify-content: space-between;
        gap: .75rem; padding: .4rem 0; font-size: .875rem;
    }
    .legend-row + .legend-row { border-top: 1px dashed var(--bs-border-color-translucent); }
    .legend-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: .5rem; }
    .donut-center {
        position: absolute; inset: 0; display: flex; flex-direction: column;
        align-items: center; justify-content: center; pointer-events: none;
    }
    .skeleton {
        background: linear-gradient(90deg, var(--bs-secondary-bg) 25%, var(--bs-tertiary-bg) 37%, var(--bs-secondary-bg) 63%);
        background-size: 400% 100%; animation: shimmer 1.4s ease infinite; border-radius: .5rem;
    }
    @keyframes shimmer { 0% { background-position: 100% 50%; } 100% { background-position: 0 50%; } }
    @media print {
        .no-print { display: none !important; }
        .dash-card { box-shadow: none; break-inside: avoid; }
    }
</style>
@endpush

@section('content')
    @php
        use Illuminate\Support\Str;

        // Pemetaan ikon & warna kartu berdasarkan kata kunci label (fallback ke urutan)
        $ikonKunci = [
            'judul'     => ['bi-book',            'primary'],
            'buku'      => ['bi-book',            'primary'],
            'eksemplar' => ['bi-collection',      'success'],
            'salinan'   => ['bi-collection',      'success'],
            'kategori'  => ['bi-tags',            'warning'],
            'rak'       => ['bi-bookshelf',       'info'],
            'anggota'   => ['bi-people',          'primary'],
            'member'    => ['bi-people',          'primary'],
            'pinjam'    => ['bi-arrow-left-right','warning'],
            'stok'      => ['bi-boxes',           'success'],
            'tersedia'  => ['bi-check2-circle',   'success'],
            'rusak'     => ['bi-wrench-adjustable', 'danger'],
            'penulis'   => ['bi-pen',             'secondary'],
            'penerbit'  => ['bi-building',        'secondary'],
        ];
        $cadangan = [
            ['bi-bar-chart', 'primary'], ['bi-graph-up', 'success'],
            ['bi-grid', 'warning'],      ['bi-layers', 'info'],
        ];
        $temaKartu = function ($label, $i) use ($ikonKunci, $cadangan) {
            foreach ($ikonKunci as $kunci => $tema) {
                if (Str::contains(Str::lower((string) $label), $kunci)) return $tema;
            }
            return $cadangan[$i % count($cadangan)];
        };
    @endphp

    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold mb-1">Dashboard Perpustakaan</h1>
                <p class="text-body-secondary mb-0">Ringkasan ketersediaan koleksi, kategori, dan distribusi rak.</p>
            </div>
            <div class="d-flex align-items-center gap-2 no-print">
                <span class="badge text-bg-light border fw-normal px-3 py-2">
                    <i class="bi bi-clock-history me-1"></i>
                    Diperbarui {{ now()->translatedFormat('d M Y, H:i') }}
                </span>
                <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm" title="Muat ulang data">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
                <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak
                </button>
            </div>
        </div>

        {{-- Kartu Ringkasan --}}
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-{{ count($ringkasan) % 3 === 0 ? 3 : 4 }} g-3 mb-3">
            @forelse ($ringkasan as $label => $jumlah)
                @php [$ikon, $warna] = $temaKartu($label, $loop->index); @endphp
                <div class="col">
                    <div class="dash-card kpi-card h-100 p-3">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="min-w-0">
                                <div class="kpi-label text-body-secondary fw-semibold mb-1">{{ str_replace('_', ' ', $label) }}</div>
                                <div class="fs-2 fw-bold lh-1">
                                    {{ is_numeric($jumlah) ? number_format($jumlah, 0, ',', '.') : $jumlah }}
                                </div>
                            </div>
                            <div class="kpi-icon bg-{{ $warna }}-subtle text-{{ $warna }}-emphasis flex-shrink-0">
                                <i class="bi {{ $ikon }}"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border mb-0">Belum ada data ringkasan.</div>
                </div>
            @endforelse
        </div>

        {{-- Insight Cepat (diisi otomatis dari data grafik) --}}
        <div class="dash-card p-3 mb-4">
            <div class="row g-3 text-md-start">
                <div class="col-md-4 insight-item">
                    <span class="kpi-icon bg-success-subtle text-success-emphasis"><i class="bi bi-check2-circle"></i></span>
                    <div>
                        <div class="small text-body-secondary">Tingkat ketersediaan</div>
                        <div class="fw-bold fs-5" id="insTersedia">–</div>
                    </div>
                </div>
                <div class="col-md-4 insight-item ps-md-4">
                    <span class="kpi-icon bg-primary-subtle text-primary-emphasis"><i class="bi bi-trophy"></i></span>
                    <div>
                        <div class="small text-body-secondary">Kategori terbanyak</div>
                        <div class="fw-bold fs-5" id="insKategori">–</div>
                    </div>
                </div>
                <div class="col-md-4 insight-item ps-md-4">
                    <span class="kpi-icon bg-info-subtle text-info-emphasis"><i class="bi bi-bookshelf"></i></span>
                    <div>
                        <div class="small text-body-secondary">Rak terpadat</div>
                        <div class="fw-bold fs-5" id="insRak">–</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grafik --}}
        <div class="row g-3">
            {{-- Status Eksemplar --}}
            <div class="col-lg-5 col-xl-4">
                <div class="dash-card h-100">
                    <div class="p-3 pb-0 d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">Status Eksemplar</h2>
                            <p class="text-body-secondary small mb-0">Kondisi &amp; ketersediaan koleksi</p>
                        </div>
                        <button class="btn btn-sm btn-light border no-print" data-unduh="chartStatus" title="Unduh PNG">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                    <div class="p-3">
                        <div class="chart-box" style="height: 240px">
                            <div class="skeleton w-100 h-100" data-skeleton></div>
                            <canvas id="chartStatus" role="img" aria-label="Status Eksemplar" class="d-none"></canvas>
                            <div class="donut-center d-none" id="donutCenter">
                                <span class="fs-2 fw-bold lh-1" id="donutTotal">0</span>
                                <span class="small text-body-secondary">eksemplar</span>
                            </div>
                        </div>
                        <div class="mt-3" id="legendStatus"></div>
                    </div>
                </div>
            </div>

            {{-- Judul per Kategori --}}
            <div class="col-lg-7 col-xl-8">
                <div class="dash-card h-100">
                    <div class="p-3 pb-0 d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">Judul per Kategori</h2>
                            <p class="text-body-secondary small mb-0">8 kategori dengan jumlah judul terbanyak</p>
                        </div>
                        <button class="btn btn-sm btn-light border no-print" data-unduh="chartKategori" title="Unduh PNG">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                    <div class="p-3">
                        <div class="chart-box tall">
                            <div class="skeleton w-100 h-100" data-skeleton></div>
                            <canvas id="chartKategori" role="img" aria-label="Judul per Kategori" class="d-none"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Distribusi per Rak --}}
            <div class="col-12">
                <div class="dash-card">
                    <div class="p-3 pb-0 d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">Distribusi Eksemplar per Rak</h2>
                            <p class="text-body-secondary small mb-0">Sebaran fisik buku pada setiap rak penyimpanan</p>
                        </div>
                        <button class="btn btn-sm btn-light border no-print" data-unduh="chartRak" title="Unduh PNG">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                    <div class="p-3">
                        <div class="chart-box">
                            <div class="skeleton w-100 h-100" data-skeleton></div>
                            <canvas id="chartRak" role="img" aria-label="Distribusi Eksemplar per Rak" class="d-none"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- ====== Data dari model Book ====== --}}
        <div class="row g-3 mt-1">
            {{-- Buku per Tahun Terbit --}}
            <div class="col-lg-7">
                <div class="dash-card h-100">
                    <div class="p-3 pb-0 d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">Judul per Tahun Terbit</h2>
                            <p class="text-body-secondary small mb-0">10 tahun terbit terakhir pada koleksi</p>
                        </div>
                        <button class="btn btn-sm btn-light border no-print" data-unduh="chartTahun" title="Unduh PNG">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                    <div class="p-3">
                        <div class="chart-box">
                            <div class="skeleton w-100 h-100" data-skeleton></div>
                            <canvas id="chartTahun" role="img" aria-label="Judul per Tahun Terbit" class="d-none"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bahasa --}}
            <div class="col-lg-5">
                <div class="dash-card h-100">
                    <div class="p-3 pb-0 d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">Komposisi Bahasa</h2>
                            <p class="text-body-secondary small mb-0">Bahasa yang digunakan pada koleksi buku</p>
                        </div>
                        <button class="btn btn-sm btn-light border no-print" data-unduh="chartBahasa" title="Unduh PNG">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                    <div class="p-3">
                        <div class="chart-box">
                            <div class="skeleton w-100 h-100" data-skeleton></div>
                            <canvas id="chartBahasa" role="img" aria-label="Komposisi Bahasa" class="d-none"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Penerbit --}}
            <div class="col-lg-5">
                <div class="dash-card h-100">
                    <div class="p-3 pb-0 d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">Penerbit Teratas</h2>
                            <p class="text-body-secondary small mb-0">Penerbit dengan judul terbanyak</p>
                        </div>
                        <button class="btn btn-sm btn-light border no-print" data-unduh="chartPenerbit" title="Unduh PNG">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                    <div class="p-3">
                        <div class="chart-box">
                            <div class="skeleton w-100 h-100" data-skeleton></div>
                            <canvas id="chartPenerbit" role="img" aria-label="Penerbit Teratas" class="d-none"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stok Menipis --}}
            <div class="col-lg-7 col-xl-4">
                <div class="dash-card h-100">
                    <div class="p-3 pb-2">
                        <h2 class="h6 fw-semibold mb-0"><i class="bi bi-exclamation-triangle text-warning me-1"></i> Stok Menipis</h2>
                        <p class="text-body-secondary small mb-0">Buku dengan eksemplar tersedia paling sedikit</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        @forelse (($stokMenipis ?? collect()) as $b)
                            <li class="list-group-item d-flex align-items-center gap-3 bg-transparent">
                                @if ($b->cover_url)
                                    <img src="{{ $b->cover_url }}" alt="" width="36" height="48" class="rounded object-fit-cover flex-shrink-0">
                                @else
                                    <span class="rounded bg-secondary-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:48px"><i class="bi bi-book text-secondary"></i></span>
                                @endif
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-medium text-truncate">{{ $b->judul }}</div>
                                    <div class="small text-body-secondary">{{ $b->tersedia_count }} dari {{ $b->exemplars_count }} eksemplar tersedia</div>
                                </div>
                                <span class="badge {{ $b->tersedia_count == 0 ? 'text-bg-danger' : 'text-bg-warning' }}">
                                    {{ $b->tersedia_count == 0 ? 'Habis' : 'Menipis' }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-body-secondary py-4 bg-transparent">
                                <i class="bi bi-check2-circle fs-4 d-block mb-1"></i> Semua stok aman
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Buku Terbaru --}}
            <div class="col-12 col-xl-8">
                <div class="dash-card h-100">
                    <div class="p-3 pb-2">
                        <h2 class="h6 fw-semibold mb-0">Buku Terbaru</h2>
                        <p class="text-body-secondary small mb-0">Judul yang terakhir ditambahkan ke koleksi</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Judul</th>
                                    <th>Penerbit</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-end pe-3">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (($bukuTerbaru ?? collect()) as $b)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                @if ($b->cover_url)
                                                    <img src="{{ $b->cover_url }}" alt="" width="32" height="44" class="rounded object-fit-cover">
                                                @else
                                                    <span class="rounded bg-secondary-subtle d-inline-flex align-items-center justify-content-center" style="width:32px;height:44px"><i class="bi bi-book text-secondary"></i></span>
                                                @endif
                                                <div>
                                                    <div class="fw-medium">{{ $b->judul }}</div>
                                                    <div class="small text-body-secondary">{{ $b->isbn ?: 'ISBN -' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $b->publisher->nama_penerbit ?? '-' }}</td>
                                        <td class="text-center">{{ $b->tahun_terbit ?? '-' }}</td>
                                        <td class="text-end pe-3">
                                            <span class="fw-semibold">{{ $b->tersedia_count }}</span>
                                            <span class="text-body-secondary">/ {{ $b->exemplars_count }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-body-secondary py-4">Belum ada buku.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="application/json" id="dataChart">@json($chart)</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            let data = {};
            try { data = JSON.parse(document.getElementById('dataChart')?.textContent || '{}'); } catch (e) { data = {}; }

            const css = getComputedStyle(document.documentElement);
            const v = (nama, fallback) => css.getPropertyValue(nama).trim() || fallback;
            const warna = (nama) => v(`--bs-${nama}`, '#6c757d');
            const formatAngka = (n) => new Intl.NumberFormat('id-ID').format(n);
            const jumlahTotal = (arr = []) => arr.reduce((a, n) => a + (Number(n) || 0), 0);
            const persen = (n, total) => total ? ((n / total) * 100).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '%' : '0%';
            const hex2rgba = (hex, a) => {
                const m = hex.replace('#', '').match(/.{2}/g);
                return m && m.length === 3 ? `rgba(${m.map(x => parseInt(x, 16)).join(',')},${a})` : hex;
            };

            if (typeof Chart === 'undefined') {
                document.querySelectorAll('[data-skeleton]').forEach(el => {
                    el.outerHTML = '<div class="chart-empty"><i class="bi bi-exclamation-triangle"></i><span class="fw-medium">Grafik gagal dimuat</span><span class="small">Periksa koneksi internet Anda</span></div>';
                });
                return;
            }

            Chart.defaults.font.family = v('--bs-body-font-family', 'system-ui, sans-serif');
            Chart.defaults.color = v('--bs-secondary-color', '#6c757d');

            const gridColor = v('--bs-border-color-translucent', 'rgba(0,0,0,.08)');
            const bodyBg = v('--bs-body-bg', '#ffffff');

            const tooltip = {
                backgroundColor: 'rgba(17, 24, 39, 0.94)',
                titleFont: { weight: '600' },
                padding: 12,
                cornerRadius: 10,
                boxPadding: 4,
                callbacks: {
                    label: (ctx) => {
                        const nilai = ctx.parsed.y ?? ctx.parsed.x ?? ctx.parsed;
                        return ` ${formatAngka(nilai)} ${ctx.dataset.satuan || ''}`.trimEnd();
                    },
                },
            };

            // Tampilkan grafik & sembunyikan skeleton
            const siap = (canvas) => {
                canvas.classList.remove('d-none');
                canvas.parentElement.querySelector('[data-skeleton]')?.remove();
            };
            const kosong = (canvas) => {
                canvas.parentElement.innerHTML = `
                    <div class="chart-empty">
                        <i class="bi bi-bar-chart-line"></i>
                        <span class="fw-medium">Belum ada data untuk ditampilkan</span>
                        <span class="small">Data akan muncul setelah koleksi ditambahkan</span>
                    </div>`;
            };
            const valid = (s) => s && (s.labels || []).length && jumlahTotal(s.data) > 0;

            // ---------- Status Eksemplar (doughnut) ----------
            const petaStatus = (label, i) => {
                const l = String(label).trim().toLowerCase();
                const peta = {
                    tersedia: 'success', dipinjam: 'warning',
                    diperbaiki: 'info', hilang: 'danger', rusak: 'danger',
                };
                if (peta[l]) return warna(peta[l]);
                return [warna('primary'), warna('secondary'), warna('indigo'), warna('teal')][i % 4];
            };

            const cStatus = document.getElementById('chartStatus');
            if (cStatus) {
                if (!valid(data.status)) {
                    kosong(cStatus);
                    document.getElementById('legendStatus').innerHTML = '';
                } else {
                    const { labels, data: nilai } = data.status;
                    const total = jumlahTotal(nilai);
                    const warnaStatus = labels.map(petaStatus);

                    new Chart(cStatus, {
                        type: 'doughnut',
                        data: {
                            labels,
                            datasets: [{ data: nilai, backgroundColor: warnaStatus, borderColor: bodyBg, borderWidth: 3, hoverOffset: 6, satuan: 'eksemplar' }],
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false, cutout: '72%',
                            plugins: { legend: { display: false }, tooltip: {
                                ...tooltip,
                                callbacks: { label: (c) => ` ${formatAngka(c.parsed)} eksemplar (${persen(c.parsed, total)})` },
                            } },
                        },
                    });
                    siap(cStatus);

                    const pusat = document.getElementById('donutCenter');
                    pusat.classList.remove('d-none');
                    document.getElementById('donutTotal').textContent = formatAngka(total);

                    document.getElementById('legendStatus').innerHTML = labels.map((l, i) => `
                        <div class="legend-row">
                            <span><span class="legend-dot" style="background:${warnaStatus[i]}"></span>${l}</span>
                            <span class="text-body-secondary"><strong class="text-body">${formatAngka(nilai[i])}</strong> · ${persen(nilai[i], total)}</span>
                        </div>`).join('');

                    // Insight: tingkat ketersediaan
                    const idx = labels.findIndex(l => /^tersedia$/i.test(String(l).trim()));
                    if (idx >= 0) document.getElementById('insTersedia').textContent = persen(nilai[idx], total);
                }
            }

            // ---------- Batang vertikal / horizontal ----------
            const batang = (id, sumber, hex, { horizontal = false, satuan = 'judul' } = {}) => {
                const canvas = document.getElementById(id);
                if (!canvas) return;
                if (!valid(sumber)) return kosong(canvas);

                const ctx = canvas.getContext('2d');
                const gradien = ctx.createLinearGradient(0, 0, 0, 300);
                gradien.addColorStop(0, hex);
                gradien.addColorStop(1, hex2rgba(hex, .45));

                const sumbuKategori = { grid: { display: false }, border: { display: false }, ticks: { autoSkip: false, maxRotation: 0 } };
                const sumbuAngka = {
                    beginAtZero: true, border: { display: false },
                    grid: { color: gridColor },
                    ticks: { precision: 0, callback: (n) => formatAngka(n) },
                };

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: sumber.labels,
                        datasets: [{
                            data: sumber.data, satuan,
                            backgroundColor: horizontal ? hex : gradien,
                            hoverBackgroundColor: hex,
                            borderRadius: 8, borderSkipped: false, maxBarThickness: 40,
                        }],
                    },
                    options: {
                        indexAxis: horizontal ? 'y' : 'x',
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'nearest', intersect: false, axis: horizontal ? 'y' : 'x' },
                        plugins: { legend: { display: false }, tooltip },
                        scales: horizontal ? { y: sumbuKategori, x: sumbuAngka } : { x: sumbuKategori, y: sumbuAngka },
                    },
                });
                siap(canvas);
            };

            // Judul per kategori: horizontal agar label panjang terbaca
            batang('chartKategori', data.kategori, warna('primary'), { horizontal: true, satuan: 'judul' });
            batang('chartRak', data.rak, warna('info'), { satuan: 'eksemplar' });

            // ---------- Data dari model Book ----------
            batang('chartTahun', data.tahun, warna('success'), { satuan: 'judul' });
            batang('chartPenerbit', data.penerbit, warna('warning'), { horizontal: true, satuan: 'judul' });

            const cBahasa = document.getElementById('chartBahasa');
            if (cBahasa) {
                if (!valid(data.bahasa)) {
                    kosong(cBahasa);
                } else {
                    const total = jumlahTotal(data.bahasa.data);
                    const palet = [warna('primary'), warna('success'), warna('warning'), warna('info'), warna('danger'), warna('secondary')];
                    new Chart(cBahasa, {
                        type: 'pie',
                        data: {
                            labels: data.bahasa.labels,
                            datasets: [{
                                data: data.bahasa.data,
                                backgroundColor: data.bahasa.labels.map((_, i) => palet[i % palet.length]),
                                borderColor: bodyBg, borderWidth: 3,
                            }],
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 14 } },
                                tooltip: { ...tooltip, callbacks: { label: (c) => ` ${formatAngka(c.parsed)} judul (${persen(c.parsed, total)})` } },
                            },
                        },
                    });
                    siap(cBahasa);
                }
            }

            // ---------- Insight ----------
            const puncak = (s) => {
                if (!valid(s)) return null;
                const i = s.data.indexOf(Math.max(...s.data.map(Number)));
                return { nama: s.labels[i], nilai: Number(s.data[i]) };
            };
            const k = puncak(data.kategori), r = puncak(data.rak);
            if (k) document.getElementById('insKategori').innerHTML = `${k.nama} <span class="small fw-normal text-body-secondary">· ${formatAngka(k.nilai)} judul</span>`;
            if (r) document.getElementById('insRak').innerHTML = `${r.nama} <span class="small fw-normal text-body-secondary">· ${formatAngka(r.nilai)} eksemplar</span>`;

            // ---------- Unduh PNG ----------
            document.querySelectorAll('[data-unduh]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const canvas = document.getElementById(btn.dataset.unduh);
                    if (!canvas || canvas.classList.contains('d-none')) return;
                    const out = document.createElement('canvas');
                    out.width = canvas.width; out.height = canvas.height;
                    const c = out.getContext('2d');
                    c.fillStyle = '#ffffff'; c.fillRect(0, 0, out.width, out.height);
                    c.drawImage(canvas, 0, 0);
                    const a = document.createElement('a');
                    a.href = out.toDataURL('image/png');
                    a.download = `${btn.dataset.unduh}.png`;
                    a.click();
                });
            });
        })();
    </script>
@endpush