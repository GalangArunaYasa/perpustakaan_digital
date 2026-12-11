(function () {
    const byId = (id) => document.getElementById(id);
    const summary = byId('summaryContent');

    if (!summary) return;

    const renderSummary = () => {
        const pubSelect = byId('publisher_id');
        const pubText = pubSelect && pubSelect.selectedIndex > 0
            ? pubSelect.options[pubSelect.selectedIndex].text.trim()
            : '—';

        const katCount = document.querySelectorAll('input[name="kategori_id[]"]:checked').length;
        const autCount = document.querySelectorAll('input[name="author_id[]"]:checked').length;

        const titleVal = byId('judul_buku')?.value || '—';
        const isbnVal = byId('isbn')?.value || '—';
        const yearVal = byId('tahun_terbit')?.value || '—';
        const langVal = byId('bahasa')?.value || '—';
        const pagesVal = byId('jumlah_halaman')?.value || '0';

        summary.innerHTML = `
            <div class="mb-2"><strong class="text-primary">Judul:</strong><br>${titleVal}</div>
            <div class="mb-2"><strong class="text-primary">Penerbit:</strong><br>${pubText}</div>
            <div class="row g-2 mb-2">
                <div class="col-6"><strong class="text-primary">ISBN:</strong><br><span class="text-break">${isbnVal}</span></div>
                <div class="col-6"><strong class="text-primary">Tahun:</strong><br>${yearVal}</div>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-6"><strong class="text-primary">Bahasa:</strong><br>${langVal}</div>
                <div class="col-6"><strong class="text-primary">Halaman:</strong><br>${pagesVal}</div>
            </div>
            <div class="d-flex gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary">${katCount} Kategori</span>
                <span class="badge bg-primary bg-opacity-10 text-primary">${autCount} Penulis</span>
            </div>
        `;
    };

    document.querySelectorAll('input, select, textarea').forEach((el) => {
        el.addEventListener('input', renderSummary);
        el.addEventListener('change', renderSummary);
    });

    document.querySelectorAll('.picker-list input[type="checkbox"]').forEach((cb) => {
        cb.addEventListener('change', () => {
            cb.closest('label')?.classList.toggle('checked', cb.checked);
        });
    });

    renderSummary();
})();