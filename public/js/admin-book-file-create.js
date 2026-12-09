document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('bookFileForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitSpinner = document.getElementById('submitSpinner');
    const submitIcon = document.getElementById('submitIcon');
    const submitText = document.getElementById('submitText');

    if (!form || !submitBtn) return;

    let isSubmitting = false;

    const lockSubmit = () => {
        isSubmitting = true;
        submitBtn.disabled = true;
        submitBtn.classList.add('disabled', 'pe-none');
        submitSpinner?.classList.remove('d-none');
        submitIcon?.classList.add('d-none');
        if (submitText) {
            submitText.textContent = 'Menyimpan...';
        }
    };

    const unlockSubmit = () => {
        isSubmitting = false;
        submitBtn.disabled = false;
        submitBtn.classList.remove('disabled', 'pe-none');
        submitSpinner?.classList.add('d-none');
        submitIcon?.classList.remove('d-none');
        if (submitText) {
            submitText.textContent = 'Simpan File';
        }
    };

    form.addEventListener('submit', (e) => {
        // Cegah double submit jika sudah diproses
        if (isSubmitting) {
            e.preventDefault();
            return;
        }

        // Jika ada validasi HTML5 atau validasi file gagal, jangan kunci tombol
        if (!form.checkValidity()) {
            return;
        }

        // Tunggu sedikit agar event submit browser benar-benar mengirim form & file
        setTimeout(() => {
            if (!e.defaultPrevented) {
                lockSubmit();
            }
        }, 0);
    });

    // Pulihkan tombol jika user kembali via tombol Back browser (bfcache)
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            unlockSubmit();
        }
    });
});

(() => {
    const ALLOWED_FORMATS = ['PDF', 'EPUB', 'MOBI', 'TXT'];
    const MAX_SIZE_BYTES = 50 * 1024 * 1024; // 50 MB

    const form = document.getElementById('bookFileForm');
    if (!form) return;

    let booksData = {};
    try {
        booksData = JSON.parse(form.dataset.books || '{}');
    } catch {
        booksData = {};
    }

    const bookSelect = document.getElementById('book_id');
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('file');
    const typeInput = document.getElementById('file_type');
    const dropzonePrompt = document.getElementById('dropzonePrompt');
    const selectedFileBox = document.getElementById('selectedFileBox');
    const clearFileBtn = document.getElementById('clearFileBtn');
    const clientError = document.getElementById('clientFileError');

    function renderBookPreview(id) {
        const emptyBox = document.getElementById('bookEmptyPreview');
        const detailBox = document.getElementById('bookDetailPreview');
        const info = booksData[id];

        if (!info) {
            emptyBox?.classList.remove('d-none');
            detailBox?.classList.add('d-none');
            return;
        }

        emptyBox?.classList.add('d-none');
        detailBox?.classList.remove('d-none');

        const setText = (elId, val) => {
            const el = document.getElementById(elId);
            if (el) el.textContent = val;
        };

        setText('previewJudul', info.judul);
        setText('previewPenerbit', info.penerbit);
        setText('previewIsbn', info.isbn);
        setText('previewTahun', info.tahun);

        const img = document.getElementById('previewCover');
        const fallback = document.getElementById('previewCoverFallback');
        if (img && fallback) {
            if (info.cover) {
                img.src = info.cover;
                img.classList.remove('d-none');
                fallback.classList.add('d-none');
            } else {
                img.classList.add('d-none');
                fallback.classList.remove('d-none');
            }
        }
    }

    function showFileError(msg) {
        if (clientError) {
            clientError.textContent = msg;
            clientError.classList.remove('d-none');
        }
        dropzone?.classList.add('is-invalid');
    }

    function clearFileError() {
        if (clientError) {
            clientError.textContent = '';
            clientError.classList.add('d-none');
        }
        dropzone?.classList.remove('is-invalid');
    }

    function resetFileState() {
        if (fileInput) fileInput.value = '';
        if (typeInput) typeInput.value = '';
        selectedFileBox?.classList.add('d-none');
        dropzonePrompt?.classList.remove('d-none');
        clearFileError();
    }

    function handleFileSelection(file) {
        clearFileError();

        if (!file) {
            resetFileState();
            return;
        }

        const ext = file.name.split('.').pop()?.toUpperCase() || '';
        if (!ALLOWED_FORMATS.includes(ext)) {
            resetFileState();
            showFileError(`Format "${ext || 'tidak dikenal'}" tidak didukung. Gunakan PDF, EPUB, MOBI, atau TXT.`);
            return;
        }

        if (file.size > MAX_SIZE_BYTES) {
            resetFileState();
            showFileError('Ukuran file melebihi batas maksimal 50 MB.');
            return;
        }

        if (typeInput) typeInput.value = ext;

        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        dropzonePrompt?.classList.add('d-none');
        selectedFileBox?.classList.remove('d-none');

        const nameEl = document.getElementById('fileNameText');
        const sizeEl = document.getElementById('fileSizeText');
        const badgeEl = document.getElementById('fileExtBadge');

        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = `${sizeMb} MB`;
        if (badgeEl) badgeEl.textContent = ext;
    }

    bookSelect?.addEventListener('change', (e) => renderBookPreview(e.target.value));
    if (bookSelect?.value) renderBookPreview(bookSelect.value);

    dropzone?.addEventListener('click', (e) => {
        if (e.target.closest('#clearFileBtn')) return;
        fileInput?.click();
    });

    ['dragenter', 'dragover'].forEach((evt) => {
        dropzone?.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach((evt) => {
        dropzone?.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('is-dragover');
        });
    });

    dropzone?.addEventListener('drop', (e) => {
        const droppedFile = e.dataTransfer?.files?.[0];
        if (!droppedFile || !fileInput) return;

        const dt = new DataTransfer();
        dt.items.add(droppedFile);
        fileInput.files = dt.files;
        handleFileSelection(droppedFile);
    });

    fileInput?.addEventListener('change', (e) => {
        handleFileSelection(e.target.files?.[0]);
    });

    clearFileBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        resetFileState();
    });

    form.addEventListener('submit', () => {
        const submitBtn = document.getElementById('submitBtn');
        const spinner = document.getElementById('submitSpinner');
        const icon = document.getElementById('submitIcon');
        const text = document.getElementById('submitText');

        if (submitBtn && form.checkValidity()) {
            submitBtn.disabled = true;
            spinner?.classList.remove('d-none');
            icon?.classList.add('d-none');
            if (text) text.textContent = 'Mengunggah...';
        }
    });
})();