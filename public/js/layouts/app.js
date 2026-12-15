document.addEventListener('DOMContentLoaded', function () {
    const bodyEl = document.body;
    const isExemplarPage = bodyEl.dataset.exemplarPage === 'true';
    const flashSuccess = bodyEl.dataset.flashSuccess || '';
    const flashError = bodyEl.dataset.flashError || '';
    const submitDelayMs = 300;

    if (typeof Swal === 'undefined') {
        console.warn('SweetAlert2 (Swal) belum termuat.');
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

    // 1. Konfirmasi hapus pada form.form-delete
    document.querySelectorAll('form.form-delete').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (form.dataset.submitting === 'true') {
                return;
            }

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
                    form.dataset.submitting = 'true';
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    });

    // 2. Loading & kunci double-submit pada form yang ditandai
    function showSubmitLoading(form) {
        if (form.dataset.submitting === 'true') {
            return;
        }

        if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
            form.reportValidity();
            return;
        }

        form.dataset.submitting = 'true';

        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
            btn.disabled = true;
        });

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
            HTMLFormElement.prototype.submit.call(form);
        }, submitDelayMs);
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

            const shouldShowLoading =
                form.hasAttribute('data-submit-loading') ||
                (form.method.toUpperCase() === 'POST' && !form.querySelector('input[name="_method"]'));

            if (shouldShowLoading) {
                e.preventDefault();
                showSubmitLoading(form);
            }
        });
    });

    // 3. Delay navigasi pada link/tombol [data-add-delay]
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

    // 4. Flash message dari session
    if (flashSuccess) {
        notify('success', 'Berhasil', flashSuccess);
    }

    if (flashError) {
        notify('error', 'Gagal', flashError);
    }
});

(function () {
    // 1. Konfigurasi SweetAlert2 Toast global
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timerProgressBar: true,
    });

    window.AppToast = {
        loading(message = 'Memproses permintaan...') {
            return Toast.fire({
                icon: 'info',
                title: message,
                timer: undefined,
                timerProgressBar: false,
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success(message = 'Berhasil diproses', timer = 2500) {
            return Toast.fire({
                icon: 'success',
                title: message,
                timer,
                timerProgressBar: true,
            });
        },
        error(message = 'Terjadi kesalahan', timer = 3500) {
            return Toast.fire({
                icon: 'error',
                title: message,
                timer,
                timerProgressBar: true,
            });
        },
        close() {
            if (Swal.isVisible()) {
                Swal.close();
            }
        }
    };

    // 2. Anti-spam klik untuk submit form (kecuali form dengan data-no-loading="true")
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || form.dataset.noLoading === 'true') {
            return;
        }

        // Jika form sudah ditandai sedang dikirim, blokir pengiriman ganda
        if (form.dataset.submitting === 'true') {
            e.preventDefault();
            e.stopImmediatePropagation();
            return;
        }

        // Tunggu sebentar agar handler validasi/konfirmasi (seperti SweetAlert delete) jalan dulu
        setTimeout(() => {
            if (e.defaultPrevented || form.dataset.submitting === 'true') {
                return;
            }

            form.dataset.submitting = 'true';

            // Kunci semua submit button di dalam form
            const submitButtons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
            submitButtons.forEach((btn) => {
                if (!btn.dataset.originalHtml) {
                    btn.dataset.originalHtml = btn.innerHTML;
                }
                btn.disabled = true;
                if (btn.tagName === 'BUTTON') {
                    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span><span>Memproses...</span>`;
                }
            });

            const customText = form.dataset.loadingText || 'Sedang memproses...';
            window.AppToast.loading(customText);
        }, 0);
    }, true);

    // 3. Anti-spam klik untuk tombol/link aksi dengan data-loading-toast
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-loading-toast]');
        if (!trigger) return;

        if (trigger.dataset.locked === 'true') {
            e.preventDefault();
            e.stopImmediatePropagation();
            return;
        }

        const lockMs = parseInt(trigger.dataset.lockDuration || '2500', 10);
        trigger.dataset.locked = 'true';
        trigger.classList.add('disabled');
        if ('disabled' in trigger) {
            trigger.disabled = true;
        }

        const msg = trigger.dataset.loadingText || 'Memproses...';
        window.AppToast.loading(msg);

        // Lepas kunci otomatis jika tidak pindah halaman (misal request AJAX/export gagal)
        setTimeout(() => {
            trigger.dataset.locked = 'false';
            trigger.classList.remove('disabled');
            if ('disabled' in trigger) {
                trigger.disabled = false;
            }
        }, lockMs);
    }, true);
})();