/**
 * script.js — Web Perpustakaan Mini
 * Mengatur interaktivitas sisi klien (Client-Side):
 * 1. Toggle Mode Terang / Gelap dengan penyimpanan localStorage
 * 2. Kalkulasi estimasi tanggal jatuh tempo pengembalian secara real-time
 * 3. Validasi form client-side (Buku, Anggota, Peminjaman) & konfirmasi hapus
 */

document.addEventListener('DOMContentLoaded', () => {
    // ---------------------------------------------------------
    // 1. TOGGLE DARK / LIGHT MODE + LOCALSTORAGE
    // ---------------------------------------------------------
    const body = document.querySelector('#app-body');
    const themeBtn = document.querySelector('#theme-toggle');
    const themeLabel = document.querySelector('#theme-label');

    const updateThemeLabel = (isDark) => {
        if (themeLabel) {
            themeLabel.innerText = isDark ? 'Mode Terang' : 'Mode Gelap';
        }
    };

    if (localStorage.getItem('pustaka-theme') === 'dark') {
        body.classList.add('dark-mode');
        updateThemeLabel(true);
    }

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDarkNow = body.classList.contains('dark-mode');
            localStorage.setItem('pustaka-theme', isDarkNow ? 'dark' : 'light');
            updateThemeLabel(isDarkNow);
        });
    }

    // ---------------------------------------------------------
    // 2. KALKULASI ESTIMASI TANGGAL KEMBALI REAL-TIME
    // ---------------------------------------------------------
    const tglPinjamInput = document.querySelector('#tanggal-pinjam');
    const lamaPinjamInput = document.querySelector('#lama-pinjam');
    const estimasiKembaliEl = document.querySelector('#estimasi-kembali');

    const hitungEstimasiKembali = () => {
        if (!tglPinjamInput || !lamaPinjamInput || !estimasiKembaliEl) return;

        const tglVal = tglPinjamInput.value;
        const lama = parseInt(lamaPinjamInput.value, 10);

        if (!tglVal || isNaN(lama) || lama < 1 || lama > 14) {
            estimasiKembaliEl.innerText = 'Masukkan tanggal & durasi 1–14 hari';
            return;
        }

        const dateObj = new Date(tglVal + 'T00:00:00');
        dateObj.setDate(dateObj.getDate() + lama);

        const formatIndo = dateObj.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });

        estimasiKembaliEl.innerText = formatIndo;
    };

    if (tglPinjamInput && lamaPinjamInput) {
        tglPinjamInput.addEventListener('change', hitungEstimasiKembali);
        lamaPinjamInput.addEventListener('input', hitungEstimasiKembali);
        hitungEstimasiKembali();
    }

    // ---------------------------------------------------------
    // 3. VALIDASI FORM CLIENT-SIDE
    // ---------------------------------------------------------
    const tampilkanError = (box, daftarError) => {
        if (!box) return;
        box.innerText = daftarError.join(' ');
        box.classList.remove('hidden');
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    // Validasi Form Buku
    const formBuku = document.querySelector('#form-buku');
    if (formBuku) {
        formBuku.addEventListener('submit', (e) => {
            const errBox = document.querySelector('#err-buku');
            const kode = document.querySelector('#buku-kode').value.trim();
            const judul = document.querySelector('#buku-judul').value.trim();
            const penulis = document.querySelector('#buku-penulis').value.trim();
            const kategori = document.querySelector('#buku-kategori').value.trim();
            const stokVal = document.querySelector('#buku-stok').value;
            const stok = Number(stokVal);

            const errors = [];
            if (kode === '') errors.push('Kode buku wajib diisi.');
            if (judul === '') errors.push('Judul buku wajib diisi.');
            if (penulis === '') errors.push('Penulis wajib diisi.');
            if (kategori === '') errors.push('Kategori wajib dipilih.');
            if (stokVal === '' || isNaN(stok) || stok < 0) errors.push('Stok buku minimal 0.');

            if (errors.length > 0) {
                e.preventDefault();
                tampilkanError(errBox, errors);
            } else if (errBox) {
                errBox.classList.add('hidden');
            }
        });
    }

    // Validasi Form Anggota
    const formAnggota = document.querySelector('#form-anggota');
    if (formAnggota) {
        formAnggota.addEventListener('submit', (e) => {
            const errBox = document.querySelector('#err-anggota');
            const nim = document.querySelector('#anggota-nim').value.trim();
            const nama = document.querySelector('#anggota-nama').value.trim();
            const kelas = document.querySelector('#anggota-kelas').value.trim();

            const errors = [];
            if (nim === '') errors.push('NIM / ID Anggota wajib diisi.');
            if (nama === '') errors.push('Nama anggota wajib diisi.');
            if (kelas === '') errors.push('Kelas / Prodi wajib diisi.');

            if (errors.length > 0) {
                e.preventDefault();
                tampilkanError(errBox, errors);
            } else if (errBox) {
                errBox.classList.add('hidden');
            }
        });
    }

    // Validasi Form Peminjaman
    const formPinjam = document.querySelector('#form-pinjam');
    if (formPinjam) {
        formPinjam.addEventListener('submit', (e) => {
            const errBox = document.querySelector('#err-pinjam');
            const anggota = document.querySelector('#pinjam-anggota').value;
            const buku = document.querySelector('#pinjam-buku').value;
            const tgl = tglPinjamInput ? tglPinjamInput.value : '';
            const lama = lamaPinjamInput ? Number(lamaPinjamInput.value) : 0;

            const errors = [];
            if (!anggota) errors.push('Anggota wajib dipilih.');
            if (!buku) errors.push('Buku wajib dipilih.');
            if (!tgl) errors.push('Tanggal pinjam wajib diisi.');
            if (isNaN(lama) || lama < 1 || lama > 14) {
                errors.push('Lama peminjaman harus antara 1 hingga 14 hari.');
            }

            if (errors.length > 0) {
                e.preventDefault();
                tampilkanError(errBox, errors);
            } else if (errBox) {
                errBox.classList.add('hidden');
            }
        });
    }

    // ---------------------------------------------------------
    // 4. KONFIRMASI SEBELUM MENGHAPUS DATA
    // ---------------------------------------------------------
    const formsHapus = document.querySelectorAll('.form-hapus');
    formsHapus.forEach((form) => {
        form.addEventListener('submit', (e) => {
            const setuju = confirm('Apakah Anda yakin ingin menghapus data ini?');
            if (!setuju) {
                e.preventDefault();
            }
        });
    });
});
