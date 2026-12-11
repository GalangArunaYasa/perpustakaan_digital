document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-pinjam');
    if (!form) return;

    const urlMember = form.dataset.urlMember;
    const urlExemplar = form.dataset.urlExemplar;
    const maxBuku = parseInt(form.dataset.maxBuku, 10) || 5;

    // Elemen
    const memberIdInput = document.getElementById('member_id');
    const memberSearch = document.getElementById('member-search');
    const memberResults = document.getElementById('member-results');
    const memberWrap = document.getElementById('member-search-wrap');
    const memberSelected = document.getElementById('member-selected');
    const memberNama = document.getElementById('member-selected-nama');
    const memberKode = document.getElementById('member-selected-kode');
    const memberClear = document.getElementById('member-clear');

    const exSearch = document.getElementById('exemplar-search');
    const exResults = document.getElementById('exemplar-results');
    const exList = document.getElementById('exemplar-list');
    const exEmpty = document.getElementById('exemplar-empty');

    const tglPinjam = document.getElementById('tanggal_pinjam');
    const jatuhTempo = document.getElementById('jatuh_tempo');

    const bukuCount = document.getElementById('buku-count');
    const bukuMax = document.getElementById('buku-max');
    const sumMember = document.getElementById('sum-member');
    const sumBuku = document.getElementById('sum-buku');
    const sumPeriode = document.getElementById('sum-periode');
    const hint = document.getElementById('form-hint');
    const btnSimpan = document.getElementById('btn-simpan');
    const btnReset = document.getElementById('btn-reset');

    bukuMax.textContent = maxBuku;

    const selectedExemplars = new Map(); // id => {id, kode, judul}
    let selectedMember = null;

    // ---------- Util ----------
    function debounce(fn, delay = 300) {
        let t;
        return (...args) => {
            clearTimeout(t);
            t = setTimeout(() => fn(...args), delay);
        };
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function formatTanggal(value) {
        if (!value) return '-';
        const d = new Date(value + 'T00:00:00');
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
    }

    async function fetchJson(url, q) {
        const res = await fetch(`${url}?q=${encodeURIComponent(q)}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!res.ok) throw new Error('Gagal memuat data');
        const json = await res.json();
        return Array.isArray(json) ? json : (json.data ?? []);
    }

    function showMessage(box, text) {
        box.innerHTML = `<div class="list-group-item text-muted small">${escapeHtml(text)}</div>`;
        box.classList.remove('d-none');
    }

    // ---------- Anggota ----------
    function renderMemberResults(items) {
        if (!items.length) return showMessage(memberResults, 'Anggota tidak ditemukan.');

        memberResults.innerHTML = '';
        items.forEach((m) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'list-group-item list-group-item-action';
            btn.innerHTML = `<div class="fw-semibold">${escapeHtml(m.nama)}</div>
                             <small class="text-muted">${escapeHtml(m.kode ?? '')}</small>`;
            btn.addEventListener('click', () => pilihMember(m));
            memberResults.appendChild(btn);
        });
        memberResults.classList.remove('d-none');
    }

    function pilihMember(m) {
        selectedMember = m;
        memberIdInput.value = m.id;
        memberNama.textContent = m.nama;
        memberKode.textContent = m.kode ?? '';
        memberWrap.classList.add('d-none');
        memberSelected.classList.remove('d-none');
        memberResults.classList.add('d-none');
        memberSearch.value = '';
        refresh();
    }

    function hapusMember() {
        selectedMember = null;
        memberIdInput.value = '';
        memberSelected.classList.add('d-none');
        memberWrap.classList.remove('d-none');
        memberSearch.focus();
        refresh();
    }

    const cariMember = debounce(async function () {
        const q = memberSearch.value.trim();
        if (q.length < 2) return memberResults.classList.add('d-none');
        showMessage(memberResults, 'Mencari...');
        try {
            renderMemberResults(await fetchJson(urlMember, q));
        } catch (e) {
            showMessage(memberResults, 'Terjadi kesalahan, coba lagi.');
        }
    });

    memberSearch.addEventListener('input', cariMember);
    memberClear.addEventListener('click', hapusMember);

    // ---------- Exemplar ----------
    function renderExemplarResults(items) {
        const available = items.filter((x) => !selectedExemplars.has(String(x.id)));
        if (!available.length) return showMessage(exResults, 'Buku tidak ditemukan atau sudah dipilih.');

        exResults.innerHTML = '';
        available.forEach((x) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'list-group-item list-group-item-action';
            btn.innerHTML = `<div class="fw-semibold">${escapeHtml(x.judul)}</div>
                             <small class="text-muted">Kode: ${escapeHtml(x.kode ?? '-')}</small>`;
            btn.addEventListener('click', () => tambahExemplar(x));
            exResults.appendChild(btn);
        });
        exResults.classList.remove('d-none');
    }

    function tambahExemplar(x) {
        if (selectedExemplars.size >= maxBuku) {
            return showMessage(exResults, `Maksimal ${maxBuku} buku per peminjaman.`);
        }
        selectedExemplars.set(String(x.id), x);
        exSearch.value = '';
        exResults.classList.add('d-none');
        renderExemplarList();
        exSearch.focus();
    }

    function hapusExemplar(id) {
        selectedExemplars.delete(String(id));
        renderExemplarList();
    }

    function renderExemplarList() {
        exList.innerHTML = '';
        selectedExemplars.forEach((x) => {
            const item = document.createElement('div');
            item.className = 'list-group-item d-flex justify-content-between align-items-center';
            item.innerHTML = `
                <div>
                    <div class="fw-semibold">${escapeHtml(x.judul)}</div>
                    <small class="text-muted">Kode: ${escapeHtml(x.kode ?? '-')}</small>
                    <input type="hidden" name="exemplar_ids[]" value="${escapeHtml(String(x.id))}">
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger">Hapus</button>`;
            item.querySelector('button').addEventListener('click', () => hapusExemplar(x.id));
            exList.appendChild(item);
        });
        exEmpty.classList.toggle('d-none', selectedExemplars.size > 0);
        refresh();
    }

    const cariExemplar = debounce(async function () {
        const q = exSearch.value.trim();
        if (q.length < 2) return exResults.classList.add('d-none');
        showMessage(exResults, 'Mencari...');
        try {
            renderExemplarResults(await fetchJson(urlExemplar, q));
        } catch (e) {
            showMessage(exResults, 'Terjadi kesalahan, coba lagi.');
        }
    });

    exSearch.addEventListener('input', cariExemplar);

    // ---------- Tanggal ----------
    document.querySelectorAll('.btn-durasi').forEach((btn) => {
        btn.addEventListener('click', function () {
            const base = tglPinjam.value ? new Date(tglPinjam.value + 'T00:00:00') : new Date();
            base.setDate(base.getDate() + parseInt(this.dataset.hari, 10));
            jatuhTempo.value = base.toISOString().slice(0, 10);
            refresh();
        });
    });

    tglPinjam.addEventListener('change', function () {
        jatuhTempo.min = tglPinjam.value;
        refresh();
    });
    jatuhTempo.addEventListener('change', refresh);

    // ---------- Ringkasan & validasi ----------
    function refresh() {
        const jumlah = selectedExemplars.size;
        const tanggalValid = tglPinjam.value && jatuhTempo.value && jatuhTempo.value >= tglPinjam.value;

        bukuCount.textContent = jumlah;
        sumMember.textContent = selectedMember ? selectedMember.nama : '-';
        sumBuku.textContent = `${jumlah} buku`;
        sumPeriode.textContent = tanggalValid
            ? `${formatTanggal(tglPinjam.value)} - ${formatTanggal(jatuhTempo.value)}`
            : '-';

        let pesan = '';
        if (!selectedMember) pesan = 'Pilih anggota terlebih dahulu.';
        else if (jumlah === 0) pesan = 'Tambahkan minimal 1 buku.';
        else if (!tanggalValid) pesan = 'Jatuh tempo tidak boleh sebelum tanggal pinjam.';

        hint.classList.toggle('d-none', pesan === '');
        hint.textContent = pesan;
        btnSimpan.disabled = pesan !== '';
    }

    // ---------- Submit & reset ----------
    form.addEventListener('submit', function (e) {
        refresh();
        if (btnSimpan.disabled) {
            e.preventDefault();
            return;
        }
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    });

    btnReset.addEventListener('click', function () {
        hapusMember();
        selectedExemplars.clear();
        renderExemplarList();
        tglPinjam.value = new Date().toISOString().slice(0, 10);
        const due = new Date();
        due.setDate(due.getDate() + 7);
        jatuhTempo.value = due.toISOString().slice(0, 10);
        refresh();
    });

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function (e) {
        if (!memberWrap.contains(e.target)) memberResults.classList.add('d-none');
        if (!exSearch.parentElement.contains(e.target)) exResults.classList.add('d-none');
    });

    // Cegah Enter di kolom pencarian men-submit form
    [memberSearch, exSearch].forEach((el) =>
        el.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') e.preventDefault();
        })
    );

    refresh();
});