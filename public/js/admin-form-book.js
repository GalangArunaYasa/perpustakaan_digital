document.addEventListener('DOMContentLoaded', function () {
    // Preview cover buku (dipakai di create & edit)
    const coverInput = document.getElementById('coverInput');
    const coverPreview = document.getElementById('coverPreview');
    const coverPlaceholder = document.getElementById('coverPlaceholder');

    coverInput?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file || !coverPreview || !coverPlaceholder) return;

        const reader = new FileReader();
        reader.onload = (event) => {
            coverPreview.src = event.target.result;
            coverPreview.classList.remove('d-none');
            coverPlaceholder.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });

    // Multi-picker dengan pencarian, checkbox, dan daftar item terpilih (dipakai di create & edit)
    document.querySelectorAll('[data-multi-picker]').forEach((picker) => {
        const searchInput = picker.querySelector('[data-picker-search]');
        const clearBtn = picker.querySelector('[data-picker-clear]');
        const selectedList = picker.querySelector('[data-selected-list]');
        const countBadge = picker.querySelector('[data-selected-count]');
        const emptySearch = picker.querySelector('[data-empty-search]');
        const optionItems = Array.from(picker.querySelectorAll('[data-option-item]'));
        const checkboxes = Array.from(picker.querySelectorAll('input[type="checkbox"]'));
        const emptyText = picker.dataset.placeholderEmpty || 'Belum ada item dipilih.';

        function syncSelected() {
            const checkedBoxes = checkboxes.filter((cb) => cb.checked);

            if (countBadge) {
                countBadge.textContent = `${checkedBoxes.length} dipilih`;
            }

            if (!selectedList) return;
            selectedList.innerHTML = '';

            if (checkedBoxes.length === 0) {
                const emptyEl = document.createElement('span');
                emptyEl.className = 'text-secondary small fst-italic';
                emptyEl.textContent = emptyText;
                selectedList.appendChild(emptyEl);
                return;
            }

            checkedBoxes.forEach((cb) => {
                const name = cb.dataset.itemName || '';
                const badge = document.createElement('span');
                badge.className = 'badge bg-primary text-white d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill fw-normal';
                badge.style.fontSize = '0.85rem';

                const labelSpan = document.createElement('span');
                labelSpan.textContent = name;

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn-close btn-close-white';
                removeBtn.style.fontSize = '0.65rem';
                removeBtn.setAttribute('aria-label', `Hapus ${name}`);
                removeBtn.addEventListener('click', () => {
                    cb.checked = false;
                    cb.dispatchEvent(new Event('change', { bubbles: true }));
                });

                badge.appendChild(labelSpan);
                badge.appendChild(removeBtn);
                selectedList.appendChild(badge);
            });
        }

        function filterOptions() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            clearBtn?.classList.toggle('d-none', query.length === 0);

            let visibleCount = 0;
            optionItems.forEach((item) => {
                const label = item.dataset.optionLabel || '';
                const match = !query || label.includes(query);
                item.classList.toggle('d-none', !match);
                if (match) visibleCount++;
            });

            if (emptySearch) {
                emptySearch.classList.toggle('d-none', visibleCount > 0 || optionItems.length === 0);
            }
        }

        checkboxes.forEach((cb) => {
            cb.addEventListener('change', syncSelected);
        });

        searchInput?.addEventListener('input', filterOptions);

        clearBtn?.addEventListener('click', () => {
            if (!searchInput) return;
            searchInput.value = '';
            filterOptions();
            searchInput.focus();
        });

        syncSelected();
    });
});