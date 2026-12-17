document.querySelectorAll('.datatable').forEach((el) => {
    new DataTable(el, {
        pageLength: 10,
        order: [],
        columnDefs: [{ targets: 'no-sort', orderable: false, searchable: false }],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan.',
            emptyTable: el.dataset.empty,
        },
    });
});

// Filter status (cocok persis, agar "aktif" tidak ikut menampilkan "nonaktif")
document.querySelectorAll('.filter-status').forEach((select) => {
    select.addEventListener('change', () => {
        const value = select.value ? `^${select.value}$` : '';
        new DataTable.Api(select.dataset.table)
            .column(Number(select.dataset.column))
            .search(value, true, false)
            .draw();
    });
});

document.getElementById('modal-detail-anggota')?.addEventListener('show.bs.modal', (e) => {
    ['kode', 'nama', 'kontak', 'status'].forEach((key) => {
        document.getElementById(`detail-${key}`).textContent = e.relatedTarget.dataset[key];
    });
});

document.getElementById('modal-bayar-denda')?.addEventListener('show.bs.modal', (e) => {
    const form = document.getElementById('form-bayar-denda');
    form.reset();
    form.action = e.relatedTarget.dataset.url;
    document.getElementById('jumlah_bayar').value = e.relatedTarget.dataset.nominal;
});