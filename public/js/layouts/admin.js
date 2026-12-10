document.addEventListener('DOMContentLoaded', function () {
    const bodyEl = document.body;
    const isExemplarPage = bodyEl.dataset.exemplarPage === 'true';
    const flashSuccess = bodyEl.dataset.flashSuccess || '';
    const flashError = bodyEl.dataset.flashError || '';

    const confirmDeleteModalEl = document.getElementById('confirmDeleteModal');
    if (confirmDeleteModalEl && typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(confirmDeleteModalEl).show();
    }

    if (typeof Swal === 'undefined') {
        return;
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    function notify(icon, title, text) {
        if (isExemplarPage) {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                timer: icon === 'success' ? 2500 : undefined,
                showConfirmButton: icon !== 'success'
            });
        } else {
            Toast.fire({
                icon: icon,
                title: text || title
            });
        }
    }

    document.querySelectorAll('form.form-delete').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const label = form.getAttribute('data-label') || 'data ini';

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Anda akan menghapus ${label}. Tindakan ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    const submitDelayMs = 400;

    function showSubmitLoading(form, submitter) {
        if (form.dataset.submitting === 'true') {
            return false;
        }

        form.dataset.submitting = 'true';

        if (submitter) {
            submitter.disabled = true;
        } else {
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                btn.disabled = true;
            });
        }

        const loadingText = form.getAttribute('data-loading-text') || 'Sedang memproses...';

        Swal.fire({
            title: loadingText,
            text: 'Mohon tunggu sebentar.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        setTimeout(function () {
            form.submit();
        }, submitDelayMs);

        return true;
    }

    document.querySelectorAll('form').forEach(function (form) {
        if (form.classList.contains('form-delete') || form.hasAttribute('data-no-loading')) {
            return;
        }

        form.addEventListener('submit', function (e) {
            if (form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }

            const submitter = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
            const isCreateAction =
                form.hasAttribute('data-submit-loading') ||
                (form.method.toUpperCase() === 'POST' && !form.querySelector('input[name="_method"]'));

            if (isCreateAction) {
                e.preventDefault();
                showSubmitLoading(form, submitter);
            }
        });
    });

    document.querySelectorAll('[data-add-delay]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (el.dataset.clicked === 'true') {
                e.preventDefault();
                return;
            }

            const href = el.getAttribute('href');
            if (!href || href === '#') {
                return;
            }

            e.preventDefault();
            el.dataset.clicked = 'true';
            el.classList.add('disabled');

            Swal.fire({
                title: el.getAttribute('data-loading-text') || 'Membuka form...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            setTimeout(function () {
                window.location.href = href;
            }, submitDelayMs);
        });
    });

    if (flashSuccess) {
        notify('success', 'Berhasil', flashSuccess);
    }

    if (flashError) {
        notify('error', 'Gagal', flashError);
    }

    
});
