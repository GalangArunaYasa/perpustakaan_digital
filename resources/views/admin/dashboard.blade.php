@extends('layouts.app') {{-- sesuaikan dengan layout Anda --}}

@push('styles')
    {{-- Tailwind: prefix tw- dan preflight mati agar tidak bentrok dengan Bootstrap --}}
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = { prefix: 'tw-', corePlugins: { preflight: false } };
    </script>
@endpush

@section('content')
@php
    $ikonKunci = [
        'judul' => ['bi-book', 'primary'], 'buku' => ['bi-book', 'primary'],
        'eksemplar' => ['bi-collection', 'success'], 'salinan' => ['bi-collection', 'success'],
        'kategori' => ['bi-tags', 'warning'], 'rak' => ['bi-bookshelf', 'info'],
        'anggota' => ['bi-people', 'primary'], 'member' => ['bi-people', 'primary'],
        'pinjam' => ['bi-arrow-left-right', 'warning'], 'stok' => ['bi-boxes', 'success'],
        'tersedia' => ['bi-check2-circle', 'success'], 'rusak' => ['bi-wrench-adjustable', 'danger'],
        'penulis' => ['bi-pen', 'secondary'], 'penerbit' => ['bi-building', 'secondary'],
    ];
    $cadangan = [['bi-bar-chart', 'primary'], ['bi-graph-up', 'success'], ['bi-grid', 'warning'], ['bi-layers', 'info']];
    $temaKartu = function ($label, $i) use ($ikonKunci, $cadangan) {
        foreach ($ikonKunci as $kunci => $tema) {
            if (\Illuminate\Support\Str::contains(strtolower($label), $kunci)) return $tema;
        }
        return $cadangan[$i % count($cadangan)];
    };

    $kartu = 'card h-100 tw-rounded-2xl tw-shadow-sm print:tw-break-inside-avoid print:tw-shadow-none';

    // [id canvas, judul, keterangan, kolom, tinggi]
    $grafik = [
        ['chartStatus', 'Status Eksemplar', 'Kondisi & ketersediaan koleksi', 'col-lg-5 col-xl-4', 'tw-h-60'],
        ['chartKategori', 'Judul per Kategori', '8 kategori dengan judul terbanyak', 'col-lg-7 col-xl-8', 'tw-h-[360px]'],
        ['chartRak', 'Distribusi Eksemplar per Rak', 'Sebaran fisik buku pada setiap rak', 'col-12', 'tw-h-[300px]'],
        ['chartTahun', 'Judul per Tahun Terbit', '10 tahun terbit terakhir pada koleksi', 'col-lg-7', 'tw-h-[300px]'],
        ['chartBahasa', 'Komposisi Bahasa', 'Bahasa pada koleksi buku', 'col-lg-5', 'tw-h-[300px]'],
        ['chartPenerbit', 'Penerbit Teratas', 'Penerbit dengan judul terbanyak', 'col-lg-5', 'tw-h-[300px]'],
    ];
@endphp

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard Perpustakaan</h1>
            <p class="text-body-secondary mb-0">Ringkasan ketersediaan koleksi, kategori, dan distribusi rak.</p>
        </div>
        <div class="d-flex align-items-center gap-2 print:tw-hidden">
            <span class="badge text-bg-light border fw-normal px-3 py-2">
                <i class="bi bi-clock-history me-1"></i> Diperbarui {{ now()->translatedFormat('d M Y, H:i') }}
            </span>
            <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm" title="Muat ulang data"><i class="bi bi-arrow-clockwise"></i></a>
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak</button>
        </div>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-{{ count($ringkasan) % 3 === 0 ? 3 : 4 }} g-3 mb-3">
        @forelse ($ringkasan as $label => $jumlah)
            @php [$ikon, $warna] = $temaKartu($label, $loop->index); @endphp
            <div class="col">
                <div class="{{ $kartu }} p-3 tw-transition hover:-tw-translate-y-0.5 hover:tw-shadow-lg">
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <div class="tw-min-w-0">
                            <div class="small text-body-secondary fw-semibold mb-1 text-capitalize">{{ str_replace('_', ' ', $label) }}</div>
                            <div class="fs-2 fw-bold lh-1">{{ is_numeric($jumlah) ? number_format($jumlah, 0, ',', '.') : $jumlah }}</div>
                        </div>
                        <span class="d-inline-flex align-items-center justify-content-center shrink-0 tw-w-12 tw-h-12 tw-rounded-xl fs-4 bg-{{ $warna }}-subtle text-{{ $warna }}-emphasis">
                            <i class="bi {{ $ikon }}"></i>
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border mb-0">Belum ada data ringkasan.</div></div>
        @endforelse
    </div>

    {{-- Insight cepat --}}
    <div class="{{ $kartu }} p-3 mb-4">
        <div class="row g-3">
            @foreach ([['insTersedia', 'Tingkat ketersediaan', 'bi-check2-circle', 'success'], ['insKategori', 'Kategori terbanyak', 'bi-trophy', 'primary'], ['insRak', 'Rak terpadat', 'bi-bookshelf', 'info']] as [$id, $judul, $ikon, $warna])
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center tw-w-12 tw-h-12 tw-rounded-xl fs-4 bg-{{ $warna }}-subtle text-{{ $warna }}-emphasis"><i class="bi {{ $ikon }}"></i></span>
                    <div>
                        <div class="small text-body-secondary">{{ $judul }}</div>
                        <div class="fw-bold fs-5" id="{{ $id }}">–</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="row g-3">
        @foreach ($grafik as [$id, $judul, $ket, $kolom, $tinggi])
            <div class="{{ $kolom }}">
                <div class="{{ $kartu }} p-3">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">{{ $judul }}</h2>
                            <p class="text-body-secondary small mb-0">{{ $ket }}</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-light border print:tw-hidden" data-unduh="{{ $id }}" title="Unduh PNG"><i class="bi bi-download"></i></button>
                    </div>
                    <div class="tw-relative {{ $tinggi }}">
                        <div class="placeholder-glow h-100" data-skeleton><span class="placeholder w-100 h-100 rounded"></span></div>
                        <canvas id="{{ $id }}" role="img" aria-label="{{ $judul }}" class="d-none"></canvas>
                        @if ($id === 'chartStatus')
                            <div class="tw-absolute tw-inset-0 tw-pointer-events-none d-flex flex-column align-items-center justify-content-center d-none" id="donutCenter">
                                <span class="fs-2 fw-bold lh-1" id="donutTotal">0</span>
                                <span class="small text-body-secondary">eksemplar</span>
                            </div>
                        @endif
                    </div>
                    @if ($id === 'chartStatus')
                        <ul class="list-group list-group-flush mt-3" id="legendStatus"></ul>
                    @endif
                </div>
            </div>
        @endforeach

        {{-- Stok menipis --}}
        <div class="col-lg-7 col-xl-4">
            <div class="{{ $kartu }}">
                <div class="p-3 pb-2">
                    <h2 class="h6 fw-semibold mb-0"><i class="bi bi-exclamation-triangle text-warning me-1"></i> Stok Menipis</h2>
                    <p class="text-body-secondary small mb-0">Buku dengan eksemplar tersedia paling sedikit</p>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse (($stokMenipis ?? collect()) as $b)
                        <li class="list-group-item d-flex align-items-center gap-3 bg-transparent">
                            @if ($b->cover_url)
                                <img src="{{ $b->cover_url }}" alt="" class="rounded object-fit-cover flex-shrink-0 tw-w-9 tw-h-12">
                            @else
                                <span class="rounded bg-secondary-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0 tw-w-9 tw-h-12"><i class="bi bi-book text-secondary"></i></span>
                            @endif
                            <div class="tw-min-w-0 flex-grow-1">
                                <div class="fw-medium text-truncate">{{ $b->judul }}</div>
                                <div class="small text-body-secondary">{{ $b->tersedia_count }} dari {{ $b->exemplars_count }} eksemplar tersedia</div>
                            </div>
                            <span class="badge {{ $b->tersedia_count == 0 ? 'text-bg-danger' : 'text-bg-warning' }}">{{ $b->tersedia_count == 0 ? 'Habis' : 'Menipis' }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-body-secondary py-4 bg-transparent"><i class="bi bi-check2-circle fs-4 d-block mb-1"></i> Semua stok aman</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Buku terbaru --}}
        <div class="col-12 col-xl-8">
            <div class="{{ $kartu }}">
                <div class="p-3 pb-2">
                    <h2 class="h6 fw-semibold mb-0">Buku Terbaru</h2>
                    <p class="text-body-secondary small mb-0">Judul yang terakhir ditambahkan ke koleksi</p>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th class="ps-3">Judul</th><th>Penerbit</th><th class="text-center">Tahun</th><th class="text-end pe-3">Stok</th></tr>
                        </thead>
                        <tbody>
                            @forelse (($bukuTerbaru ?? collect()) as $b)
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($b->cover_url)
                                                <img src="{{ $b->cover_url }}" alt="" class="rounded object-fit-cover tw-w-8 tw-h-11">
                                            @else
                                                <span class="rounded bg-secondary-subtle d-inline-flex align-items-center justify-content-center tw-w-8 tw-h-11"><i class="bi bi-book text-secondary"></i></span>
                                            @endif
                                            <div>
                                                <div class="fw-medium">{{ $b->judul }}</div>
                                                <div class="small text-body-secondary">{{ $b->isbn ?: 'ISBN -' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $b->publisher->nama_penerbit ?? '-' }}</td>
                                    <td class="text-center">{{ $b->tahun_terbit ?? '-' }}</td>
                                    <td class="text-end pe-3"><span class="fw-semibold">{{ $b->tersedia_count }}</span> <span class="text-body-secondary">/ {{ $b->exemplars_count }}</span></td>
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
    try { data = JSON.parse(document.getElementById('dataChart').textContent) || {}; } catch (e) {}

    const el = (id) => document.getElementById(id);
    const css = getComputedStyle(document.documentElement);
    const v = (nama, cadangan) => css.getPropertyValue(nama).trim() || cadangan;
    const warna = (nama) => v(`--bs-${nama}`, '#6c757d');
    const angka = (n) => new Intl.NumberFormat('id-ID').format(n);
    const jumlah = (arr = []) => arr.reduce((a, n) => a + (Number(n) || 0), 0);
    const persen = (n, total) => total ? (n / total * 100).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '%' : '0%';
    const valid = (s) => s && (s.labels || []).length && jumlah(s.data) > 0;

    const pesan = (teks) => `<div class="h-100 d-flex flex-column align-items-center justify-content-center text-center text-body-secondary"><i class="bi bi-bar-chart-line fs-2"></i><span>${teks}</span></div>`;
    if (typeof Chart === 'undefined') {
        document.querySelectorAll('[data-skeleton]').forEach((s) => s.outerHTML = pesan('Grafik gagal dimuat. Periksa koneksi internet.'));
        return;
    }

    Chart.defaults.font.family = v('--bs-body-font-family', 'system-ui, sans-serif');
    Chart.defaults.color = v('--bs-secondary-color', '#6c757d');

    // Membuat grafik, atau menampilkan pesan kosong
    const buat = (id, sumber, konfigurasi) => {
        const canvas = el(id);
        if (!canvas) return false;
        if (!valid(sumber)) { canvas.parentElement.innerHTML = pesan('Belum ada data'); return false; }
        canvas.classList.remove('d-none');
        canvas.parentElement.querySelector('[data-skeleton]')?.remove();
        new Chart(canvas, konfigurasi);
        return true;
    };

    const dasar = { responsive: true, maintainAspectRatio: false };
    const sumbuAngka = { beginAtZero: true, ticks: { precision: 0, callback: (n) => angka(n) } };
    const sumbuKategori = { grid: { display: false }, ticks: { autoSkip: false, maxRotation: 0 } };

    // Status eksemplar (doughnut)
    const s = data.status || { labels: [], data: [] };
    const peta = { tersedia: 'success', dipinjam: 'warning', diperbaiki: 'info', hilang: 'danger', rusak: 'danger' };
    const cadangan = ['primary', 'secondary', 'dark', 'info'];
    const kelas = (s.labels || []).map((l, i) => peta[String(l).trim().toLowerCase()] || cadangan[i % 4]);
    const total = jumlah(s.data);
    const adaStatus = buat('chartStatus', s, {
        type: 'doughnut',
        data: { labels: s.labels, datasets: [{ data: s.data, backgroundColor: kelas.map(warna), borderWidth: 3 }] },
        options: { ...dasar, cutout: '72%', plugins: { legend: { display: false } } },
    });
    if (adaStatus) {
        el('donutCenter').classList.remove('d-none');
        el('donutTotal').textContent = angka(total);
        el('legendStatus').innerHTML = s.labels.map((l, i) => `
            <li class="list-group-item d-flex align-items-center px-0 small bg-transparent">
                <span class="d-inline-block rounded-circle tw-w-2.5 tw-h-2.5 me-2 bg-${kelas[i]}"></span>${l}
                <span class="ms-auto"><strong>${angka(s.data[i])}</strong> (${persen(s.data[i], total)})</span>
            </li>`).join('');
        const idx = s.labels.findIndex((l) => /^tersedia$/i.test(String(l).trim()));
        if (idx >= 0) el('insTersedia').textContent = persen(s.data[idx], total);
    }

    // Grafik batang
    const batang = (id, sumber, nama, satuan, horizontal = false) => buat(id, sumber, {
        type: 'bar',
        data: { labels: sumber?.labels, datasets: [{ label: satuan, data: sumber?.data, backgroundColor: warna(nama), borderRadius: 8, maxBarThickness: 40 }] },
        options: {
            ...dasar, indexAxis: horizontal ? 'y' : 'x',
            plugins: { legend: { display: false } },
            scales: horizontal ? { x: sumbuAngka, y: sumbuKategori } : { x: sumbuKategori, y: sumbuAngka },
        },
    });
    batang('chartKategori', data.kategori, 'primary', 'judul', true);
    batang('chartRak', data.rak, 'info', 'eksemplar');
    batang('chartPenerbit', data.penerbit, 'warning', 'judul', true);

    // Judul per tahun terbit (line chart)
    buat('chartTahun', data.tahun, {
        type: 'line',
        data: {
            labels: data.tahun?.labels,
            datasets: [{
                label: 'judul', data: data.tahun?.data,
                borderColor: warna('success'), backgroundColor: `rgba(${v('--bs-success-rgb', '25,135,84')}, .15)`,
                fill: true, tension: .35, borderWidth: 3, pointRadius: 4, pointHoverRadius: 6,
            }],
        },
        options: {
            ...dasar, interaction: { mode: 'index', intersect: false },
            plugins: { legend: { display: false } },
            scales: { x: { grid: { display: false } }, y: sumbuAngka },
        },
    });

    // Komposisi bahasa (pie)
    buat('chartBahasa', data.bahasa, {
        type: 'pie',
        data: {
            labels: data.bahasa?.labels,
            datasets: [{ data: data.bahasa?.data, backgroundColor: ['primary', 'success', 'warning', 'info', 'danger', 'secondary'].map(warna) }],
        },
        options: { ...dasar, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } } },
    });

    // Insight kategori & rak
    [['insKategori', data.kategori, 'judul'], ['insRak', data.rak, 'eksemplar']].forEach(([id, d, satuan]) => {
        if (!valid(d)) return;
        const i = d.data.map(Number).indexOf(Math.max(...d.data.map(Number)));
        el(id).textContent = `${d.labels[i]} (${angka(d.data[i])} ${satuan})`;
    });

    // Unduh PNG dengan latar putih
    document.querySelectorAll('[data-unduh]').forEach((btn) => btn.addEventListener('click', () => {
        const canvas = el(btn.dataset.unduh);
        if (!canvas || canvas.classList.contains('d-none')) return;
        const out = document.createElement('canvas');
        out.width = canvas.width; out.height = canvas.height;
        const c = out.getContext('2d');
        c.fillStyle = '#fff'; c.fillRect(0, 0, out.width, out.height);
        c.drawImage(canvas, 0, 0);
        const a = document.createElement('a');
        a.href = out.toDataURL('image/png');
        a.download = `${btn.dataset.unduh}.png`;
        a.click();
    }));
})();
</script>
@endpush