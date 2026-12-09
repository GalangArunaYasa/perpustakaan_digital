
$(document).ready(function () {
    $('#tablePublish').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        ordering: true,
        searching: true,
    });
});

document.addEventListener('DOMContentLoaded', () => {
    // Targetkan semua form di halaman ini (tambah, edit, maupun hapus)
    const forms = document.querySelectorAll('form');

    const lockForm = (form) => {
        if (form.dataset.submitting === 'true') return;
        form.dataset.submitting = 'true';

        const submitBtns = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        submitBtns.forEach((btn) => {
            if (!btn.dataset.originalHtml) {
                btn.dataset.originalHtml = btn.innerHTML;
            }
            btn.disabled = true;
            btn.classList.add('disabled', 'pe-none');

            if (btn.tagName === 'BUTTON') {
                const isDanger = btn.classList.contains('btn-danger');
                const label = isDanger ? 'Menghapus...' : 'Menyimpan...';
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>${label}`;
            }
        });
    };

    const unlockAllForms = () => {
        document.querySelectorAll('form[data-submitting="true"]').forEach((form) => {
            form.dataset.submitting = 'false';
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
                btn.disabled = false;
                btn.classList.remove('disabled', 'pe-none');
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                }
            });
        });
    };

    forms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }

            // Biarkan validasi HTML5 jalan dulu jika tidak valid
            if (!form.checkValidity()) {
                return;
            }

            // Untuk form hapus yang memakai onsubmit="return confirm(...)"
            if (e.defaultPrevented) {
                return;
            }

            setTimeout(() => {
                if (!e.defaultPrevented) {
                    lockForm(form);
                }
            }, 0);
        });
    });

    // Reset tombol jika halaman dipulihkan dari cache browser (tombol Back)
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            unlockAllForms();
        }
    });

    // Reset tombol jika modal ditutup sebelum submit selesai
    document.querySelectorAll('.modal').forEach((modalEl) => {
        modalEl.addEventListener('hidden.bs.modal', () => {
            const modalForm = modalEl.querySelector('form');
            if (modalForm && modalForm.dataset.submitting === 'true') {
                modalForm.dataset.submitting = 'false';
                modalForm.querySelectorAll('button[type="submit"]').forEach((btn) => {
                    btn.disabled = false;
                    btn.classList.remove('disabled', 'pe-none');
                    if (btn.dataset.originalHtml) {
                        btn.innerHTML = btn.dataset.originalHtml;
                    }
                });
            }
        });
    });
});