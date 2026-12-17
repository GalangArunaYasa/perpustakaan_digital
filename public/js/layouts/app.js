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

    function showLoadingToast(message = 'Sedang memproses...') {
        return Toast.fire({
            icon: 'info',
            title: message,
            timer: undefined,
            timerProgressBar: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    window.AppToast = {
        loading: showLoadingToast,
        success(message = 'Berhasil diproses', timer = 2500) {
            return Toast.fire({
                icon: 'success',
                title: message,
                timer,
                timerProgressBar: true
            });
        },
        error(message = 'Terjadi kesalahan', timer = 3500) {
            return Toast.fire({
                icon: 'error',
                title: message,
                timer,
                timerProgressBar: true
            });
        },
        close() {
            if (Swal.isVisible()) {
                Swal.close();
            }
        }
    };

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

    function lockSubmitButtons(form) {
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
            if (!btn.dataset.originalHtml && btn.tagName === 'BUTTON') {
                btn.dataset.originalHtml = btn.innerHTML;
            }
            btn.disabled = true;
            if (btn.tagName === 'BUTTON') {
                btn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span><span>Memproses...</span>';
            }
        });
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
                    lockSubmitButtons(form);
                    showLoadingToast(form.getAttribute('data-loading-text') || 'Menghapus data...');
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    });

    // 2. Loading toast & kunci double-submit pada form
    function showSubmitLoading(form) {
        if (form.dataset.submitting === 'true') {
            return;
        }

        if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
            form.reportValidity();
            return;
        }

        form.dataset.submitting = 'true';
        lockSubmitButtons(form);

        const loadingText = form.getAttribute('data-loading-text') || 'Sedang memproses...';
        showLoadingToast(loadingText);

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

    // 3. Delay navigasi dengan Toast pada link/tombol [data-add-delay]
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
            if ('disabled' in el) {
                el.disabled = true;
            }

            showLoadingToast(el.getAttribute('data-loading-text') || 'Membuka form...');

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

// Anti-spam klik untuk tombol/link aksi dengan [data-loading-toast]
document.addEventListener('click', function (e) {
    const trigger = e.target.closest('[data-loading-toast]');
    if (!trigger || typeof Swal === 'undefined') return;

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
    if (window.AppToast) {
        window.AppToast.loading(msg);
    }

    setTimeout(function () {
        trigger.dataset.locked = 'false';
        trigger.classList.remove('disabled');
        if ('disabled' in trigger) {
            trigger.disabled = false;
        }
    }, lockMs);
}, true);

window.resetLoadingTrigger = function (el) {
    if (!el) return;
    if (el._loadingTimer) {
        clearTimeout(el._loadingTimer);
        el._loadingTimer = null;
    }
    el.dataset.locked = 'false';
    el.classList.remove('disabled', 'is-loading');
    if ('disabled' in el) {
        el.disabled = false;
    }
};

window.resetAllLoadingStates = function () {
    document.querySelectorAll('[data-loading-toast][data-locked="true"]').forEach(function (el) {
        window.resetLoadingTrigger(el);
    });
    if (typeof Swal !== 'undefined' && Swal.isVisible()) {
        Swal.close();
    }
};

window.addEventListener('pageshow', window.resetAllLoadingStates);
window.addEventListener('error', window.resetAllLoadingStates);
window.addEventListener('unhandledrejection', window.resetAllLoadingStates);