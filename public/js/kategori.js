document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            // Jika form gagal validasi HTML5 (misal input required kosong), jangan kunci tombol
            if (!form.checkValidity()) {
                return;
            }

            // Cegah pengiriman berulang jika form sudah ditandai submitting
            if (form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                submitBtn.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Memproses...
                `;
            }

            // Opsional: nonaktifkan tombol Batal/Close di dalam modal agar tidak menutup saat proses jalan
            const modal = form.closest('.modal');
            if (modal) {
                modal.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (btn) {
                    btn.disabled = true;
                });
            }
        });
    });

    // Antisipasi jika pengguna menekan tombol Back di browser (bfcache)
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-submitting="true"]').forEach(function (form) {
            form.dataset.submitting = 'false';
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && submitBtn.dataset.originalHtml) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = submitBtn.dataset.originalHtml;
            }
            const modal = form.closest('.modal');
            if (modal) {
                modal.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (btn) {
                    btn.disabled = false;
                });
            }
        });
    });
});