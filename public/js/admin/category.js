document.addEventListener('DOMContentLoaded', function () {
    const page = document.getElementById('kategoriPage');

    const showLoadingSwal = (
        title = 'Memproses...',
        text = 'Mohon tunggu sebentar, jangan tutup halaman.'
    ) => {
        if (typeof Swal === 'undefined') return;

        Swal.fire({
            title: title,
            text: text,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading(),
        });
    };

    const lockFormSubmission = (form) => {
        if (form.dataset.submitting === 'true') return false;
        form.dataset.submitting = 'true';

        // Nonaktifkan tombol submit agar tidak bisa diklik ulang
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
            btn.disabled = true;
        });

        return true;
    };

    // Kembalikan modal sesuai sumber error validasi dari Laravel
    const shouldOpenCreateModal = page?.dataset.openCreate === 'true';
    const editModalId = page?.dataset.editId || null;

    if (typeof bootstrap !== 'undefined') {
        if (editModalId) {
            const el = document.getElementById(`modalEdit${editModalId}`);
            if (el) bootstrap.Modal.getOrCreateInstance(el).show();
        } else if (shouldOpenCreateModal) {
            const el = document.getElementById('modalTambah');
            if (el) bootstrap.Modal.getOrCreateInstance(el).show();
        }
    }

    // 1. Form Hapus: konfirmasi dulu, loading hanya muncul jika dikonfirmasi
    document.querySelectorAll('form.form-delete').forEach((form) => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (form.dataset.submitting === 'true') return;

            const label = form.dataset.label || 'data ini';

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Apakah Anda yakin ingin menghapus ${label}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    if (!lockFormSubmission(form)) return;
                    showLoadingSwal('Menghapus data...', 'Sedang memproses penghapusan.');
                    form.submit();
                }
            });
        });
    });

    // 2. Form lain (Tambah & Update): kunci & tampilkan loading saat submit
    document.querySelectorAll('form:not(.form-delete)').forEach((form) => {
        form.addEventListener('submit', function (e) {
            if (!lockFormSubmission(form)) {
                e.preventDefault();
                return;
            }
            showLoadingSwal('Menyimpan data...', 'Sedang memproses perubahan.');
        });
    });
});