(function () {
    'use strict';

    const scriptEl = document.currentScript || document.querySelector('script[data-next-kode-url]');
    const url = scriptEl ? scriptEl.dataset.nextKodeUrl : '';

    const bookSelect = document.getElementById('book_id');
    const rakSelect = document.getElementById('rak_id');
    const statusSelect = document.getElementById('status');
    const kondisiSelect = document.getElementById('kondisi_buku');
    const jumlahInput = document.getElementById('jumlah');
    const btnMinus = document.getElementById('btn-minus');
    const btnPlus = document.getElementById('btn-plus');
    const kodePreview = document.getElementById('kode-preview');

    const MIN = 1;
    const MAX = 100;
    let requestId = 0;
    let latestCodes = [];
    let dataTable = null;

    // ── DataTables init ────────────────────────────────────────────────
    function initDataTable() {
        if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.DataTable) {
            return;
        }

        dataTable = window.jQuery('#exemplar-preview-table').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ salinan',
                infoEmpty: 'Belum ada data salinan untuk ditampilkan',
                infoFiltered: '(disaring dari _MAX_ total salinan)',
                zeroRecords: 'Tidak ada data yang cocok',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya',
                },
            },
        });
    }

    function getSelectedText(selectEl, fallback) {
        if (!selectEl || !selectEl.value) {
            return fallback;
        }
        const opt = selectEl.options[selectEl.selectedIndex];
        return opt ? opt.text.trim() : fallback;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function syncDataTable(codes) {
        if (!dataTable) {
            return;
        }

        const judulBuku = bookSelect && bookSelect.value
            ? getSelectedText(bookSelect, '-')
            : '<span class="text-muted">Belum dipilih</span>';
        const namaRak = rakSelect && rakSelect.value
            ? getSelectedText(rakSelect, 'Tanpa rak')
            : '<span class="text-muted">Tanpa rak</span>';
        const statusLabel = escapeHtml(getSelectedText(statusSelect, '-'));
        const kondisiLabel = escapeHtml(getSelectedText(kondisiSelect, '-'));

        const rows = (codes || []).map((kode, idx) => [
            idx + 1,
            `<span class="badge bg-light border text-dark font-monospace">${escapeHtml(String(kode))}</span>`,
            bookSelect && bookSelect.value ? escapeHtml(judulBuku) : judulBuku,
            rakSelect && rakSelect.value ? escapeHtml(namaRak) : namaRak,
            statusLabel,
            kondisiLabel,
        ]);

        dataTable.clear();
        if (rows.length > 0) {
            dataTable.rows.add(rows);
        }
        dataTable.draw();
    }

    // ── render helpers (badge pratinjau) ───────────────────────────────
    function renderHint(msg) {
        kodePreview.innerHTML = `<span class="text-muted small">${escapeHtml(msg)}</span>`;
    }

    function renderLoading() {
        kodePreview.innerHTML =
            '<span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>Membuat kode…</span>';
    }

    function renderError() {
        kodePreview.innerHTML =
            '<span class="text-danger small"><i class="bi bi-exclamation-circle me-1"></i>Gagal membuat kode, coba lagi.</span>';
    }

    function renderBadges(list) {
        kodePreview.innerHTML = list
            .map((k) => `<span class="badge bg-light border text-dark font-monospace me-1 mb-1">${escapeHtml(String(k))}</span>`)
            .join('');
    }

    // ── fetch kode dari server ─────────────────────────────────────────
    async function loadKode() {
        const bookId = bookSelect ? bookSelect.value : '';
        const jumlah = clamp(parseInt(jumlahInput.value, 10) || MIN);

        if (!bookId) {
            latestCodes = [];
            renderHint('Pilih buku terlebih dahulu.');
            syncDataTable(latestCodes);
            return;
        }

        if (!url) {
            renderError();
            return;
        }

        const current = ++requestId;
        renderLoading();

        try {
            const res = await fetch(
                `${url}?book_id=${encodeURIComponent(bookId)}&jumlah=${jumlah}`,
                { headers: { Accept: 'application/json' } }
            );
            if (!res.ok) {
                throw new Error('HTTP error');
            }

            const data = await res.json();
            if (current !== requestId) {
                return;
            }

            const list = Array.isArray(data.kode) ? data.kode : [data.kode];
            latestCodes = list.filter(Boolean);
            renderBadges(latestCodes);
            syncDataTable(latestCodes);
        } catch {
            if (current !== requestId) {
                return;
            }
            latestCodes = [];
            renderError();
            syncDataTable(latestCodes);
        }
    }

    // ── stepper & event listeners ──────────────────────────────────────
    function clamp(val) {
        return Math.min(MAX, Math.max(MIN, val || MIN));
    }

    function step(delta) {
        jumlahInput.value = clamp((parseInt(jumlahInput.value, 10) || MIN) + delta);
        loadKode();
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDataTable();

        if (btnMinus) {
            btnMinus.addEventListener('click', () => step(-1));
        }
        if (btnPlus) {
            btnPlus.addEventListener('click', () => step(+1));
        }

        if (bookSelect) {
            bookSelect.addEventListener('change', loadKode);
        }
        if (jumlahInput) {
            jumlahInput.addEventListener('change', () => {
                jumlahInput.value = clamp(parseInt(jumlahInput.value, 10) || MIN);
                loadKode();
            });
        }

        // Perbarui kolom rak, status, dan kondisi di tabel saat berubah
        [rakSelect, statusSelect, kondisiSelect].forEach((el) => {
            if (el) {
                el.addEventListener('change', () => syncDataTable(latestCodes));
            }
        });

        if (bookSelect && bookSelect.value) {
            loadKode();
        } else {
            syncDataTable([]);
        }
    });
})();