(function () {
    const form = document.getElementById('form-kembali');
    if (!form) return;

    const dataScript = document.getElementById('data-transaksi-aktif');
    let daftarTransaksi = [];
    try {
        daftarTransaksi = dataScript ? JSON.parse(dataScript.textContent || '[]') : [];
    } catch {
        daftarTransaksi = [];
    }

    const tarifDenda = parseInt(form.dataset.tarifDenda, 10) || 1000;

    const inputFilter = document.getElementById('filter-transaksi');
    const btnResetFilter = document.getElementById('reset-filter-transaksi');
    const selectTransaksi = document.getElementById('pilih-transaksi');

    const boxPilih = document.getElementById('box-pilih-transaksi');
    const infoTransaksi = document.getElementById('info-transaksi');
    const peminjamanId = document.getElementById('peminjaman_id');

    const elKode = document.getElementById('trx-kode');
    const elNama = document.getElementById('trx-member-nama');
    const elMemberKode = document.getElementById('trx-member-kode');
    const elTglPinjam = document.getElementById('trx-tgl-pinjam');
    const elJatuhTempo = document.getElementById('trx-jatuh-tempo');
    const inputTglKembali = document.getElementById('tanggal_kembali');

    const tbody = document.querySelector('#tabel-kembali tbody');
    const btnPilihSemua = document.getElementById('pilih-semua');
    const btnSubmit = document.getElementById('btn-proses-kembali');

    const elJumlah = document.getElementById('ringkasan-jumlah');
    const elTerlambat = document.getElementById('ringkasan-terlambat');
    const elDenda = document.getElementById('ringkasan-denda');

    let jatuhTempoAktif = null;

    const notify = (icon, text) =>
        window.Swal
            ? Swal.fire({ icon, text, timer: 2000, showConfirmButton: false })
            : alert(text);

    const esc = (s) =>
        String(s ?? '').replace(/[&<>"']/g, (c) =>
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])
        );

    const formatRupiah = (angka) =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(angka);

    const hitungHariTerlambat = () => {
        if (!jatuhTempoAktif || !inputTglKembali.value) return 0;

        const tglJatuhTempo = new Date(`${jatuhTempoAktif}T00:00:00`);
        const tglKembali = new Date(`${inputTglKembali.value}T00:00:00`);
        if (Number.isNaN(tglJatuhTempo.getTime()) || Number.isNaN(tglKembali.getTime())) return 0;

        const selisihMs = tglKembali.getTime() - tglJatuhTempo.getTime();
        const hari = Math.floor(selisihMs / (1000 * 60 * 60 * 24));
        return Math.max(0, hari);
    };

    const sinkronRingkasan = () => {
        const checkboxes = [...tbody.querySelectorAll('.cek-kembali')];
        const terpilih = checkboxes.filter((cb) => cb.checked);
        const jumlah = terpilih.length;

        const hariTelat = jumlah > 0 ? hitungHariTerlambat() : 0;
        const estimasiDenda = hariTelat * tarifDenda * jumlah;

        elJumlah.textContent = `${jumlah} Buku`;
        elTerlambat.textContent = `${hariTelat} Hari`;
        elTerlambat.className = `badge ${
            hariTelat > 0
                ? 'bg-danger-subtle text-danger border border-danger-subtle'
                : 'bg-secondary-subtle text-dark border'
        }`;
        elDenda.textContent = formatRupiah(estimasiDenda);

        btnSubmit.disabled = !peminjamanId.value || jumlah === 0;

        if (checkboxes.length > 0) {
            const semuaTerpilih = jumlah === checkboxes.length;
            btnPilihSemua.textContent = semuaTerpilih ? 'Batal Pilih Semua' : 'Pilih Semua';
        }
    };

    const renderItemPinjaman = (items) => {
        if (!Array.isArray(items) || items.length === 0) {
            tbody.innerHTML = `
                <tr id="baris-kosong-kembali">
                    <td colspan="4" class="text-center text-muted py-5">
                        Tidak ada salinan buku aktif pada transaksi ini.
                    </td>
                </tr>`;
            btnPilihSemua.classList.add('d-none');
            sinkronRingkasan();
            return;
        }

        tbody.innerHTML = items
            .map((item, idx) => {
                const kondisiDefault = item.kondisi_awal === 'rusak' ? 'rusak' : 'baik';
                return `
                    <tr>
                        <td class="text-center">
                            <input type="checkbox"
                                   class="form-check-input cek-kembali"
                                   name="detail_ids[]"
                                   value="${esc(item.detail_id)}"
                                   id="cek-${idx}"
                                   checked>
                        </td>
                        <td>
                            <label for="cek-${idx}" class="badge bg-light text-dark border font-monospace">
                                ${esc(item.kode_salinan)}
                            </label>
                        </td>
                        <td class="fw-medium">
                            <label for="cek-${idx}" class="mb-0">${esc(item.judul)}</label>
                        </td>
                        <td>
                            <select name="kondisi[${esc(item.detail_id)}]"
                                    class="form-select form-select-sm pilih-kondisi"
                                    aria-label="Kondisi kembali ${esc(item.kode_salinan)}">
                                <option value="baik" ${kondisiDefault === 'baik' ? 'selected' : ''}>Baik</option>
                                <option value="rusak" ${kondisiDefault === 'rusak' ? 'selected' : ''}>Rusak</option>
                            </select>
                        </td>
                    </tr>`;
            })
            .join('');

        btnPilihSemua.classList.remove('d-none');
        sinkronRingkasan();
    };

    const pilihTransaksiById = (id) => {
        const trx = daftarTransaksi.find((item) => String(item.id) === String(id));
        if (!trx) return;

        peminjamanId.value = trx.id;
        elKode.textContent = trx.kode_transaksi;
        elNama.textContent = trx.member_nama;
        elMemberKode.textContent = trx.member_kode;
        elTglPinjam.textContent = trx.tanggal_pinjam_label || trx.tanggal_pinjam;
        elJatuhTempo.textContent = trx.jatuh_tempo_label || trx.jatuh_tempo;
        jatuhTempoAktif = trx.jatuh_tempo;

        boxPilih.classList.add('d-none');
        infoTransaksi.classList.remove('d-none');

        renderItemPinjaman(trx.items || []);
    };

    /* ---------- Filter & pilih transaksi ---------- */
    inputFilter?.addEventListener('input', () => {
        const q = inputFilter.value.trim().toLowerCase();
        btnResetFilter?.classList.toggle('d-none', q.length === 0);

        [...selectTransaksi.options].forEach((opt) => {
            if (!opt.value) return;
            const hay = opt.dataset.search || opt.textContent.toLowerCase();
            opt.hidden = q.length > 0 && !hay.includes(q);
        });
    });

    btnResetFilter?.addEventListener('click', () => {
        inputFilter.value = '';
        btnResetFilter.classList.add('d-none');
        [...selectTransaksi.options].forEach((opt) => {
            opt.hidden = false;
        });
        inputFilter.focus();
    });

    selectTransaksi?.addEventListener('change', () => {
        if (selectTransaksi.value) {
            pilihTransaksiById(selectTransaksi.value);
        }
    });

    document.getElementById('ganti-transaksi')?.addEventListener('click', () => {
        peminjamanId.value = '';
        jatuhTempoAktif = null;
        if (selectTransaksi) selectTransaksi.value = '';
        infoTransaksi.classList.add('d-none');
        boxPilih.classList.remove('d-none');
        btnPilihSemua.classList.add('d-none');
        tbody.innerHTML = `
            <tr id="baris-kosong-kembali">
                <td colspan="4" class="text-center text-muted py-5">
                    <i class="bi bi-arrow-left-circle fs-3 d-block mb-2 opacity-50"></i>
                    Pilih transaksi aktif terlebih dahulu untuk memuat daftar buku.
                </td>
            </tr>`;
        sinkronRingkasan();
        inputFilter?.focus();
    });

    /* ---------- Interaksi tabel & tanggal ---------- */
    tbody.addEventListener('change', (e) => {
        if (e.target.classList.contains('cek-kembali')) {
            const row = e.target.closest('tr');
            const selectKondisi = row?.querySelector('.pilih-kondisi');
            if (selectKondisi) selectKondisi.disabled = !e.target.checked;
            sinkronRingkasan();
        }
    });

    btnPilihSemua.addEventListener('click', () => {
        const checkboxes = [...tbody.querySelectorAll('.cek-kembali')];
        if (!checkboxes.length) return;

        const semuaTerpilih = checkboxes.every((cb) => cb.checked);
        checkboxes.forEach((cb) => {
            cb.checked = !semuaTerpilih;
            const selectKondisi = cb.closest('tr')?.querySelector('.pilih-kondisi');
            if (selectKondisi) selectKondisi.disabled = !cb.checked;
        });
        sinkronRingkasan();
    });

    inputTglKembali.addEventListener('change', sinkronRingkasan);

    /* ---------- Validasi submit ---------- */
    form.addEventListener('submit', (e) => {
        const jumlahTerpilih = tbody.querySelectorAll('.cek-kembali:checked').length;
        if (!peminjamanId.value) {
            e.preventDefault();
            notify('warning', 'Pilih transaksi aktif terlebih dahulu.');
            return;
        }
        if (jumlahTerpilih === 0) {
            e.preventDefault();
            notify('warning', 'Pilih minimal satu salinan buku yang dikembalikan.');
        }
    });

    if (peminjamanId.value) {
        pilihTransaksiById(peminjamanId.value);
    } else {
        sinkronRingkasan();
    }
})();