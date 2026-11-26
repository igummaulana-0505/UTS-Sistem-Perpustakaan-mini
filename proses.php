<?php
/**
 * proses.php
 * Pengendali seluruh aksi POST (CRUD) untuk Data Buku, Data Anggota, dan Peminjaman.
 * Menggunakan penyimpanan JSON lokal dan pola PRG (Post-Redirect-Get).
 */

require_once __DIR__ . '/helpers.php';
ensureSession();

// Pastikan hanya menerima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWith('index.php', 'warning', 'Akses tidak valid. Gunakan formulir pada halaman utama.');
}

$aksi = cleanInput($_POST['aksi'] ?? '');

// =========================================================
// 1. CRUD DATA BUKU (CREATE, UPDATE, DELETE)
// =========================================================
if ($aksi === 'buku_simpan') {
    $id       = cleanInput($_POST['id'] ?? '');
    $kode     = cleanInput($_POST['kode'] ?? '');
    $judul    = cleanInput($_POST['judul'] ?? '');
    $penulis  = cleanInput($_POST['penulis'] ?? '');
    $kategori = cleanInput($_POST['kategori'] ?? '');
    $stokRaw  = cleanInput($_POST['stok'] ?? '');

    $kategoriValid = ['Pemrograman', 'Basis Data', 'Jaringan', 'Umum'];
    $errors = [];

    if ($kode === '') $errors[] = 'Kode buku wajib diisi.';
    if ($judul === '') $errors[] = 'Judul buku wajib diisi.';
    if ($penulis === '') $errors[] = 'Nama penulis wajib diisi.';
    if (!in_array($kategori, $kategoriValid, true)) $errors[] = 'Kategori buku tidak valid.';
    if ($stokRaw === '' || !is_numeric($stokRaw) || (int)$stokRaw < 0) {
        $errors[] = 'Stok buku harus angka minimal 0.';
    }

    if (!empty($errors)) {
        redirectWith('index.php#katalog-buku', 'danger', implode(' ', $errors));
    }

    $daftarBuku = bacaJson(FILE_BUKU);
    $stok = (int)$stokRaw;

    if ($id !== '') {
        // UPDATE buku
        $ketemu = false;
        foreach ($daftarBuku as &$b) {
            if ($b['id'] === $id) {
                $b['kode']     = $kode;
                $b['judul']    = $judul;
                $b['penulis']  = $penulis;
                $b['kategori'] = $kategori;
                $b['stok']     = $stok;
                $ketemu = true;
                break;
            }
        }
        unset($b);

        if (!$ketemu) {
            redirectWith('index.php#katalog-buku', 'danger', 'Data buku tidak ditemukan.');
        }

        simpanJson(FILE_BUKU, $daftarBuku);
        redirectWith('index.php#katalog-buku', 'success', 'Data buku "' . e($judul) . '" berhasil diperbarui.');
    } else {
        // CREATE buku baru
        $idBaru = buatIdBaru($daftarBuku, 'BK');
        $daftarBuku[] = [
            'id'       => $idBaru,
            'kode'     => $kode,
            'judul'    => $judul,
            'penulis'  => $penulis,
            'kategori' => $kategori,
            'stok'     => $stok,
        ];
        simpanJson(FILE_BUKU, $daftarBuku);
        redirectWith('index.php#katalog-buku', 'success', 'Buku baru "' . e($judul) . '" berhasil ditambahkan.');
    }
}

if ($aksi === 'buku_hapus') {
    $id = cleanInput($_POST['id'] ?? '');
    $daftarBuku = bacaJson(FILE_BUKU);
    $hasil = array_filter($daftarBuku, fn($b) => ($b['id'] ?? '') !== $id);
    simpanJson(FILE_BUKU, $hasil);
    redirectWith('index.php#katalog-buku', 'success', 'Data buku berhasil dihapus.');
}

// =========================================================
// 2. CRUD DATA ANGGOTA (CREATE, UPDATE, DELETE)
// =========================================================
if ($aksi === 'anggota_simpan') {
    $id     = cleanInput($_POST['id'] ?? '');
    $nim    = cleanInput($_POST['nim'] ?? '');
    $nama   = cleanInput($_POST['nama'] ?? '');
    $kelas  = cleanInput($_POST['kelas'] ?? '');
    $status = cleanInput($_POST['status'] ?? 'Aktif');

    $errors = [];
    if ($nim === '') $errors[] = 'NIM / ID Anggota wajib diisi.';
    if ($nama === '') $errors[] = 'Nama anggota wajib diisi.';
    if ($kelas === '') $errors[] = 'Kelas / Prodi wajib diisi.';
    if (!in_array($status, ['Aktif', 'Nonaktif'], true)) $errors[] = 'Status anggota tidak valid.';

    if (!empty($errors)) {
        redirectWith('index.php#data-anggota', 'danger', implode(' ', $errors));
    }

    $daftarAnggota = bacaJson(FILE_ANGGOTA);

    if ($id !== '') {
        // UPDATE anggota
        foreach ($daftarAnggota as &$a) {
            if ($a['id'] === $id) {
                $a['nim']    = $nim;
                $a['nama']   = $nama;
                $a['kelas']  = $kelas;
                $a['status'] = $status;
                break;
            }
        }
        unset($a);
        simpanJson(FILE_ANGGOTA, $daftarAnggota);
        redirectWith('index.php#data-anggota', 'success', 'Data anggota "' . e($nama) . '" berhasil diperbarui.');
    } else {
        // CREATE anggota baru
        $daftarAnggota[] = [
            'id'     => buatIdBaru($daftarAnggota, 'AGT'),
            'nim'    => $nim,
            'nama'   => $nama,
            'kelas'  => $kelas,
            'status' => $status,
        ];
        simpanJson(FILE_ANGGOTA, $daftarAnggota);
        redirectWith('index.php#data-anggota', 'success', 'Anggota baru "' . e($nama) . '" berhasil ditambahkan.');
    }
}

if ($aksi === 'anggota_hapus') {
    $id = cleanInput($_POST['id'] ?? '');
    $daftarAnggota = bacaJson(FILE_ANGGOTA);
    $hasil = array_filter($daftarAnggota, fn($a) => ($a['id'] ?? '') !== $id);
    simpanJson(FILE_ANGGOTA, $hasil);
    redirectWith('index.php#data-anggota', 'success', 'Data anggota berhasil dihapus.');
}

// =========================================================
// 3. CRUD DATA PEMINJAMAN (CREATE, UPDATE, KEMBALIKAN, DELETE)
// =========================================================
if ($aksi === 'pinjam_simpan') {
    $id            = cleanInput($_POST['id'] ?? '');
    $anggotaId     = cleanInput($_POST['anggota_id'] ?? '');
    $bukuId        = cleanInput($_POST['buku_id'] ?? '');
    $tanggalPinjam = cleanInput($_POST['tanggal_pinjam'] ?? '');
    $lamaRaw       = cleanInput($_POST['lama_pinjam'] ?? '');
    $layanan       = cleanInput($_POST['layanan'] ?? '');
    $status        = cleanInput($_POST['status'] ?? 'Dipinjam');

    $daftarAnggota = bacaJson(FILE_ANGGOTA);
    $daftarBuku    = bacaJson(FILE_BUKU);
    $anggota       = cariById($daftarAnggota, $anggotaId);
    $buku          = cariById($daftarBuku, $bukuId);

    $errors = [];
    if (!$anggota) $errors[] = 'Anggota peminjam wajib dipilih.';
    if (!$buku) $errors[] = 'Buku yang dipinjam wajib dipilih.';
    if ($tanggalPinjam === '') $errors[] = 'Tanggal pinjam wajib diisi.';
    if ($lamaRaw === '' || !is_numeric($lamaRaw) || (int)$lamaRaw < 1 || (int)$lamaRaw > 14) {
        $errors[] = 'Lama peminjaman harus antara 1 hingga 14 hari.';
    }
    if (!in_array($layanan, ['Bawa Pulang', 'Baca di Tempat'], true)) {
        $errors[] = 'Jenis layanan tidak valid.';
    }

    if (!empty($errors)) {
        redirectWith('index.php#peminjaman', 'danger', implode(' ', $errors));
    }

    $lamaHari       = (int)$lamaRaw;
    $jatuhTempo     = hitungJatuhTempo($tanggalPinjam, $lamaHari);
    $kategoriDurasi = kategoriDurasiPinjam($lamaHari);
    $daftarPinjam   = bacaJson(FILE_PINJAM);

    if ($id !== '') {
        // UPDATE peminjaman
        foreach ($daftarPinjam as &$p) {
            if ($p['id'] === $id) {
                $p['anggota_id']      = $anggota['id'];
                $p['nama_anggota']    = $anggota['nama'];
                $p['buku_id']         = $buku['id'];
                $p['judul_buku']      = $buku['judul'];
                $p['tanggal_pinjam']  = $tanggalPinjam;
                $p['lama_pinjam']     = $lamaHari;
                $p['jatuh_tempo']     = $jatuhTempo;
                $p['kategori_durasi'] = $kategoriDurasi;
                $p['layanan']         = $layanan;
                $p['status']          = in_array($status, ['Dipinjam', 'Dikembalikan'], true) ? $status : 'Dipinjam';
                break;
            }
        }
        unset($p);
        simpanJson(FILE_PINJAM, $daftarPinjam);
        redirectWith('index.php#peminjaman', 'success', 'Data peminjaman berhasil diperbarui.');
    } else {
        // CREATE peminjaman baru
        $daftarPinjam[] = [
            'id'              => buatIdBaru($daftarPinjam, 'PJM'),
            'anggota_id'      => $anggota['id'],
            'nama_anggota'    => $anggota['nama'],
            'buku_id'         => $buku['id'],
            'judul_buku'      => $buku['judul'],
            'tanggal_pinjam'  => $tanggalPinjam,
            'lama_pinjam'     => $lamaHari,
            'jatuh_tempo'     => $jatuhTempo,
            'kategori_durasi' => $kategoriDurasi,
            'layanan'         => $layanan,
            'status'          => 'Dipinjam',
        ];
        simpanJson(FILE_PINJAM, $daftarPinjam);
        redirectWith(
            'index.php#peminjaman',
            'success',
            'Peminjaman oleh "' . e($anggota['nama']) . '" dicatat (' . e($kategoriDurasi) . ', jatuh tempo ' . e($jatuhTempo) . ').'
        );
    }
}

if ($aksi === 'pinjam_kembali') {
    $id = cleanInput($_POST['id'] ?? '');
    $daftarPinjam = bacaJson(FILE_PINJAM);
    foreach ($daftarPinjam as &$p) {
        if ($p['id'] === $id) {
            $p['status'] = 'Dikembalikan';
            break;
        }
    }
    unset($p);
    simpanJson(FILE_PINJAM, $daftarPinjam);
    redirectWith('index.php#peminjaman', 'success', 'Status peminjaman berhasil ditandai Dikembalikan.');
}

if ($aksi === 'pinjam_hapus') {
    $id = cleanInput($_POST['id'] ?? '');
    $daftarPinjam = bacaJson(FILE_PINJAM);
    $hasil = array_filter($daftarPinjam, fn($p) => ($p['id'] ?? '') !== $id);
    simpanJson(FILE_PINJAM, $hasil);
    redirectWith('index.php#peminjaman', 'success', 'Riwayat peminjaman berhasil dihapus.');
}

redirectWith('index.php', 'warning', 'Aksi tidak dikenali.');
