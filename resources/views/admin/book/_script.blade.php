@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('coverInput');
        const preview = document.getElementById('coverPreview');
        const placeholder = document.getElementById('coverPlaceholder');

        if (!input || !preview || !placeholder) return;

        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                preview.src = '';
                preview.classList.add('d-none');
                placeholder.classList.remove('d-none');
                return;
            }

            const imageUrl = URL.createObjectURL(file);

            preview.src = imageUrl;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');
        });
    });
</script>
@endpush