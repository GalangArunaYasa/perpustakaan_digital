(function () {
    const form = document.getElementById('form-pinjam');
    if (!form) return;

    const urlMember = form.dataset.urlMember;
    const urlExemplar = form.dataset.urlExemplar;
    const maksBuku = parseInt(form.dataset.maksBuku, 10) || 3;

    const inputMember = document.getElementById('cari-member');
    const resetCariMember = document.getElementById('reset-cari-member');
    const statusMember = document.getElementById('status-member');
    const hasilMember = document.getElementById('hasil-member');
    const memberId = document.getElementById('member_id');
    const boxCariMember = document.getElementById('box-cari-member');
    const boxTerpilih = document.getElementById('member-terpilih');

    const inputKode = document.getElementById('kode-exemplar');
    const btnTambah = document.getElementById('tambah-exemplar');
    const tbody = document.querySelector('#tabel-buku tbody');
    const barisKosong = document.getElementById('baris-kosong');

    const elJumlah = document.getElementById('jumlah-terpilih');
    const elSisaKuota = document.getElementById('badge-sisa-kuota');

    const notify = (icon, text) =>
        window.Swal
            ? Swal.fire({ icon, text, timer: 2000, showConfirmButton: false })
            : alert(text);

    const esc = (s) =>
        String(s).replace(/[&<>"']/g, (c) =>
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])
        );

    const jumlahBuku = () => tbody.querySelectorAll('tr[data-id]').length;

    const updateKuotaUI = () => {
        const total = jumlahBuku();
        const sisa = Math.max(0, maksBuku - total);
        const penuh = total >= maksBuku;

        barisKosong.classList.toggle('d-none', total > 0);
        if (elJumlah) elJumlah.textContent = total;
        if (elSisaKuota) {
            elSisaKuota.textContent = `Sisa kuota: ${sisa}`;
            elSisaKuota.className = `badge ${penuh ? 'bg-warning text-dark' : 'bg-light text-dark border'}`;
        }

        inputKode.disabled = penuh;
        btnTambah.disabled = penuh;
        inputKode.placeholder = penuh
            ? `Kuota maksimal (${maksBuku} buku) tercapai`
            : 'Masukkan kode exemplar lalu tekan Enter...';
    };

    /* ---------- Cari anggota ---------- */
    let timer;
    let controllerMember;

    const resetPencarianMember = () => {
        clearTimeout(timer);
        if (controllerMember) controllerMember.abort();
        inputMember.value = '';
        hasilMember.innerHTML = '';
        statusMember.classList.add('d-none');
        resetCariMember.classList.add('d-none');
    };

    inputMember.addEventListener('input', () => {
        clearTimeout(timer);
        if (controllerMember) controllerMember.abort();

        const q = inputMember.value.trim();
        resetCariMember.classList.toggle('d-none', q.length === 0);

        if (q.length < 2) {
            hasilMember.innerHTML = '';
            statusMember.classList.add('d-none');
            return;
        }

        timer = setTimeout(async () => {
            controllerMember = new AbortController();
            statusMember.classList.remove('d-none');

            try {
                const res = await fetch(`${urlMember}?q=${encodeURIComponent(q)}`, {
                    headers: { Accept: 'application/json' },
                    signal: controllerMember.signal,
                });
                const data = await res.json();
                statusMember.classList.add('d-none');

                hasilMember.innerHTML = data.length
                    ? data
                          .map(
                              (m) => `
                        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                data-id="${m.id}" data-nama="${esc(m.nama)}" data-kode="${esc(m.kode_member)}">
                            <span class="fw-medium">${esc(m.nama)}</span>
                            <span class="badge bg-secondary-subtle text-dark border">${esc(m.kode_member)}</span>
                        </button>`
                          )
                          .join('')
                    : '<div class="list-group-item text-muted small">Anggota tidak ditemukan</div>';
            } catch (err) {
                if (err.name !== 'AbortError') {
                    statusMember.classList.add('d-none');
                    notify('error', 'Gagal memuat data anggota.');
                }
            }
        }, 250);
    });

    resetCariMember.addEventListener('click', () => {
        resetPencarianMember();
        inputMember.focus();
    });

    hasilMember.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-id]');
        if (!btn) return;

        memberId.value = btn.dataset.id;
        document.getElementById('member-nama').textContent = btn.dataset.nama;
        document.getElementById('member-kode').textContent = btn.dataset.kode;

        boxTerpilih.classList.remove('d-none');
        boxCariMember.classList.add('d-none');
        resetPencarianMember();

        if (!inputKode.disabled) inputKode.focus();
    });

    document.getElementById('ganti-member').addEventListener('click', () => {
        memberId.value = '';
        boxTerpilih.classList.add('d-none');
        boxCariMember.classList.remove('d-none');
        inputMember.focus();
    });

    /* ---------- Tambah exemplar ---------- */
    let sedangCariExemplar = false;

    async function tambahExemplar() {
        if (sedangCariExemplar) return;

        const kode = inputKode.value.trim();
        if (!kode) {
            inputKode.focus();
            return;
        }

        if (jumlahBuku() >= maksBuku) {
            return notify('warning', `Maksimal ${maksBuku} buku per transaksi.`);
        }

        const duplikat = [...tbody.querySelectorAll('tr[data-kode]')].some(
            (r) => r.dataset.kode.toLowerCase() === kode.toLowerCase()
        );
        if (duplikat) {
            inputKode.select();
            return notify('warning', 'Exemplar sudah ada dalam daftar.');
        }

        sedangCariExemplar = true;
        btnTambah.disabled = true;

        try {
            const res = await fetch(`${urlExemplar}?kode=${encodeURIComponent(kode)}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await res.json();

            if (!res.ok) {
                inputKode.select();
                return notify('error', data.message || 'Exemplar tidak ditemukan.');
            }

            const tr = document.createElement('tr');
            tr.dataset.id = data.id;
            tr.dataset.kode = data.kode;
            tr.innerHTML = `
                <td class="fw-medium">
                    ${esc(data.kode)}
                    <input type="hidden" name="exemplar_ids[]" value="${esc(data.id)}">
                </td>
                <td>${esc(data.judul)}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger hapus" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>`;
            tbody.appendChild(tr);

            inputKode.value = '';
            updateKuotaUI();
            if (!inputKode.disabled) inputKode.focus();
        } catch {
            notify('error', 'Terjadi gangguan jaringan saat mencari exemplar.');
        } finally {
            sedangCariExemplar = false;
            if (jumlahBuku() < maksBuku) btnTambah.disabled = false;
        }
    }

    btnTambah.addEventListener('click', tambahExemplar);
    inputKode.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            tambahExemplar();
        }
    });

    tbody.addEventListener('click', (e) => {
        const btnHapus = e.target.closest('.hapus');
        if (!btnHapus) return;
        btnHapus.closest('tr').remove();
        updateKuotaUI();
        inputKode.focus();
    });

    /* ---------- Validasi sebelum kirim ---------- */
    form.addEventListener('submit', (e) => {
        if (!memberId.value) {
            e.preventDefault();
            notify('warning', 'Pilih anggota terlebih dahulu.');
            if (!boxCariMember.classList.contains('d-none')) inputMember.focus();
            return;
        }
        if (jumlahBuku() === 0) {
            e.preventDefault();
            notify('warning', 'Tambahkan minimal satu buku.');
            inputKode.focus();
        }
    });

    updateKuotaUI();
})();