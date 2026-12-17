document.addEventListener('DOMContentLoaded', function () {
    const selects = document.querySelectorAll('.country-code-select');

    function updatePhoneRules(selectEl) {
        const option = selectEl.options[selectEl.selectedIndex];
        if (!option) return;

        const input = document.getElementById(selectEl.dataset.target);
        const hint = document.getElementById(selectEl.dataset.hint);
        if (!input) return;

        const min = parseInt(option.dataset.min, 10);
        const max = parseInt(option.dataset.max, 10);
        const placeholder = option.dataset.placeholder || '';

        input.placeholder = placeholder;
        input.setAttribute('minlength', min);
        input.setAttribute('maxlength', max);

        if (input.value.length > max) {
            input.value = input.value.slice(0, max);
        }

        if (hint) {
            hint.textContent = (min === max)
                ? `Format: harus ${min} digit angka`
                : `Format: ${min}–${max} digit angka`;
        }
    }

    selects.forEach(select => {
        const input = document.getElementById(select.dataset.target);

        select.addEventListener('change', function () {
            updatePhoneRules(this);
        });

        if (input) {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }

        updatePhoneRules(select);
    });
});