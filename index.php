<?php
/**
 * index.php
 * Halaman utama Web Perpustakaan Mini (Data Buku, Anggota, & Peminjaman).
 * Mengintegrasikan HTML5 Semantik, CSS3 Mobile-First, Vanilla JS, dan CRUD PHP berbasis JSON.
 */

require_once __DIR__ . '/helpers.php';
ensureSession();

// 1. Ambil Flash Message (jika ada redirect dari proses.php)
$flash = getFlash();

// 2. Baca seluruh data dari file JSON lokal
$semuaBuku    = bacaJson(FILE_BUKU);
$semuaAnggota = bacaJson(FILE_ANGGOTA);
$semuaPinjam  = bacaJson(FILE_PINJAM);

// 3. Tangkap parameter GET untuk pencarian & filter buku
$keyword        = trim($_GET['q'] ?? '');
$filterKategori = trim($_GET['kategori'] ?? 'Semua');

$daftarBuku = [];
foreach ($semuaBuku as $buku) {
    $cocokKeyword = true;
    $cocokKategori = true;

    if ($keyword !== '') {
        $cocokKeyword =
            stripos($buku['judul'], $keyword) !== false ||
            stripos($buku['kode'], $keyword) !== false ||
            stripos($buku['penulis'], $keyword) !== false;
    }

    if ($filterKategori !== '' && $filterKategori !== 'Semua') {
        $cocokKategori = ($buku['kategori'] === $filterKategori);
    }

    if ($cocokKeyword && $cocokKategori) {
        $daftarBuku[] = $buku;
    }
}

// 4. Tangkap parameter GET untuk Mode Edit (Update)
$editBuku    = isset($_GET['edit_buku']) ? cariById($semuaBuku, cleanInput($_GET['edit_buku'])) : null;
$editAnggota = isset($_GET['edit_anggota']) ? cariById($semuaAnggota, cleanInput($_GET['edit_anggota'])) : null;
$editPinjam  = isset($_GET['edit_pinjam']) ? cariById($semuaPinjam, cleanInput($_GET['edit_pinjam'])) : null;

// 5. Hitung ringkasan statistik perpustakaan
$totalJudulBuku = count($semuaBuku);
$totalStokBuku  = 0;
foreach ($semuaBuku as $b) {
    $totalStokBuku += (int)$b['stok'];
}

$totalAnggota = count($semuaAnggota);
$pinjamAktif  = 0;
foreach ($semuaPinjam as $p) {
    if (($p['status'] ?? '') === 'Dipinjam') {
        $pinjamAktif++;
    }
}

$tanggalHariIni = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Perpustakaan Mini — Sistem Manajemen Data Interaktif</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body id="app-body">

    <!-- HEADER & NAVIGASI UTAMA (HTML5 Semantik + Flexbox Mobile-First) -->
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi Utama">
            <a href="index.php" class="brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                </span>
                <span class="brand-text">Pustaka<span>Mini</span></span>
            </a>

            <ul class="nav-links">
                <li><a href="#ringkasan">Ringkasan</a></li>
                <li><a href="#katalog-buku">Buku</a></li>
                <li><a href="#data-anggota">Anggota</a></li>
                <li><a href="#peminjaman">Peminjaman</a></li>
            </ul>

            <button type="button" id="theme-toggle" class="btn-theme" aria-label="Ubah mode tema tampilan">
                <svg class="icon-inline" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
                <span id="theme-label">Mode Gelap</span>
            </button>
        </nav>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="container main-content">

        <!-- FLASH MESSAGE SERVER -->
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']); ?>" role="alert">
                <?= $flash['message']; ?>
            </div>
        <?php endif; ?>

        <!-- BAGIAN 1: HERO RINGKAS & STATISTIK (CSS GRID) -->
        <section id="ringkasan" class="section-block">
            <div class="hero-banner">
                <div>
                    <span class="eyebrow">Sistem Manajemen Data Interaktif</span>
                    <h1>Web Perpustakaan Mini</h1>
                    <p>Kelola katalog buku, data anggota, dan transaksi peminjaman secara terstruktur dengan penyimpanan JSON lokal.</p>
                </div>
            </div>

            <div class="stats-grid">
                <article class="stat-card">
                    <div class="stat-head">
                        <h2>Judul Buku</h2>
                        <span class="stat-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                        </span>
                    </div>
                    <p class="stat-value"><?= $totalJudulBuku; ?></p>
                    <span class="stat-note">Koleksi terdaftar</span>
                </article>

                <article class="stat-card">
                    <div class="stat-head">
                        <h2>Total Eksemplar</h2>
                        <span class="stat-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </span>
                    </div>
                    <p class="stat-value"><?= $totalStokBuku; ?></p>
                    <span class="stat-note">Stok tersedia</span>
                </article>

                <article class="stat-card">
                    <div class="stat-head">
                        <h2>Anggota Terdaftar</h2>
                        <span class="stat-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </span>
                    </div>
                    <p class="stat-value"><?= $totalAnggota; ?></p>
                    <span class="stat-note">Mahasiswa &amp; pembaca</span>
                </article>

                <article class="stat-card stat-accent">
                    <div class="stat-head">
                        <h2>Sedang Dipinjam</h2>
                        <span class="stat-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </span>
                    </div>
                    <p class="stat-value"><?= $pinjamAktif; ?></p>
                    <span class="stat-note">Transaksi aktif</span>
                </article>
            </div>
        </section>

        <!-- BAGIAN 2: CRUD DATA BUKU + PENCARIAN GET -->
        <section id="katalog-buku" class="section-block card">
            <div class="section-header">
                <div>
                    <h2>Katalog &amp; CRUD Data Buku</h2>
                    <p class="section-subtitle">Cari buku dengan metode <code>GET</code> atau tambah, ubah, dan hapus koleksi ke <code>data/buku.json</code>.</p>
                </div>
            </div>

            <!-- Form Pencarian & Filter Buku (METODE GET) -->
            <form action="index.php#katalog-buku" method="GET" class="filter-form">
                <div class="filter-input">
                    <label for="q" class="sr-only">Cari Buku</label>
                    <input type="text" id="q" name="q" placeholder="Cari kode, judul buku, atau penulis..." value="<?= e($keyword); ?>">
                </div>
                <div class="filter-select">
                    <label for="filter-kategori" class="sr-only">Kategori Buku</label>
                    <select id="filter-kategori" name="kategori">
                        <option value="Semua" <?= $filterKategori === 'Semua' ? 'selected' : ''; ?>>Semua Kategori</option>
                        <option value="Pemrograman" <?= $filterKategori === 'Pemrograman' ? 'selected' : ''; ?>>Pemrograman</option>
                        <option value="Basis Data" <?= $filterKategori === 'Basis Data' ? 'selected' : ''; ?>>Basis Data</option>
                        <option value="Jaringan" <?= $filterKategori === 'Jaringan' ? 'selected' : ''; ?>>Jaringan</option>
                        <option value="Umum" <?= $filterKategori === 'Umum' ? 'selected' : ''; ?>>Umum</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-accent">Cari (GET)</button>
                    <?php if ($keyword !== '' || ($filterKategori !== '' && $filterKategori !== 'Semua')): ?>
                        <a href="index.php#katalog-buku" class="btn btn-secondary">Reset</a>
                    <?php endif; ?>
                </div>
            </form>

            <?php if ($keyword !== '' || ($filterKategori !== '' && $filterKategori !== 'Semua')): ?>
                <div class="search-info">
                    Menampilkan <strong><?= count($daftarBuku); ?></strong> buku
                    <?php if ($keyword !== ''): ?> untuk kata kunci <code><?= e($keyword); ?></code><?php endif; ?>
                    <?php if ($filterKategori !== '' && $filterKategori !== 'Semua'): ?> pada kategori <strong><?= e($filterKategori); ?></strong><?php endif; ?>.
                </div>
            <?php endif; ?>

            <!-- Form Create / Update Buku (METODE POST) -->
            <div class="subpanel">
                <h3><?= $editBuku ? 'Edit Buku: ' . e($editBuku['judul']) : 'Tambah Buku Baru'; ?></h3>
                <div id="err-buku" class="alert alert-danger hidden" role="alert"></div>

                <form action="proses.php" method="POST" id="form-buku" novalidate>
                    <input type="hidden" name="aksi" value="buku_simpan">
                    <input type="hidden" name="id" value="<?= e($editBuku['id'] ?? ''); ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="buku-kode">Kode Buku <span class="required">*</span></label>
                            <input type="text" id="buku-kode" name="kode" placeholder="Contoh: BK-006" value="<?= e($editBuku['kode'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="buku-judul">Judul Buku <span class="required">*</span></label>
                            <input type="text" id="buku-judul" name="judul" placeholder="Contoh: Algoritma &amp; Struktur Data" value="<?= e($editBuku['judul'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="buku-penulis">Penulis <span class="required">*</span></label>
                            <input type="text" id="buku-penulis" name="penulis" placeholder="Nama pengarang" value="<?= e($editBuku['penulis'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="buku-kategori">Kategori <span class="required">*</span></label>
                            <select id="buku-kategori" name="kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach (['Pemrograman', 'Basis Data', 'Jaringan', 'Umum'] as $kat): ?>
                                    <option value="<?= $kat; ?>" <?= ($editBuku['kategori'] ?? '') === $kat ? 'selected' : ''; ?>><?= $kat; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="buku-stok">Jumlah Stok <span class="required">*</span></label>
                            <input type="number" id="buku-stok" name="stok" min="0" placeholder="Contoh: 5" value="<?= e($editBuku['stok'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><?= $editBuku ? 'Simpan Perubahan Buku' : 'Tambah Buku'; ?></button>
                        <?php if ($editBuku): ?>
                            <a href="index.php#katalog-buku" class="btn btn-secondary">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Buku -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarBuku)): ?>
                            <tr><td colspan="7" class="empty-state">Tidak ada buku yang sesuai dengan pencarian.</td></tr>
                        <?php else: ?>
                            <?php foreach ($daftarBuku as $b): ?>
                                <?php
                                    $status = statusStokBuku((int)$b['stok']);
                                    $badge = $status === 'Tersedia' ? 'badge-success' : ($status === 'Stok Menipis' ? 'badge-warning' : 'badge-danger');
                                ?>
                                <tr>
                                    <td><strong><?= e($b['kode']); ?></strong></td>
                                    <td><?= e($b['judul']); ?></td>
                                    <td><?= e($b['penulis']); ?></td>
                                    <td><?= e($b['kategori']); ?></td>
                                    <td><?= (int)$b['stok']; ?></td>
                                    <td><span class="badge <?= $badge; ?>"><?= e($status); ?></span></td>
                                    <td>
                                        <div class="action-group">
                                            <a href="index.php?edit_buku=<?= e($b['id']); ?>#katalog-buku" class="btn-sm btn-edit">Edit</a>
                                            <form action="proses.php" method="POST" class="inline-form form-hapus">
                                                <input type="hidden" name="aksi" value="buku_hapus">
                                                <input type="hidden" name="id" value="<?= e($b['id']); ?>">
                                                <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- BAGIAN 3: CRUD DATA ANGGOTA -->
        <section id="data-anggota" class="section-block card">
            <div class="section-header">
                <div>
                    <h2>CRUD Data Anggota</h2>
                    <p class="section-subtitle">Kelola data anggota perpustakaan yang tersimpan pada <code>data/anggota.json</code>.</p>
                </div>
            </div>

            <div class="subpanel">
                <h3><?= $editAnggota ? 'Edit Anggota: ' . e($editAnggota['nama']) : 'Tambah Anggota Baru'; ?></h3>
                <div id="err-anggota" class="alert alert-danger hidden" role="alert"></div>

                <form action="proses.php" method="POST" id="form-anggota" novalidate>
                    <input type="hidden" name="aksi" value="anggota_simpan">
                    <input type="hidden" name="id" value="<?= e($editAnggota['id'] ?? ''); ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="anggota-nim">NIM / ID Anggota <span class="required">*</span></label>
                            <input type="text" id="anggota-nim" name="nim" placeholder="Contoh: 17241050" value="<?= e($editAnggota['nim'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="anggota-nama">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" id="anggota-nama" name="nama" placeholder="Nama lengkap mahasiswa" value="<?= e($editAnggota['nama'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="anggota-kelas">Kelas / Prodi <span class="required">*</span></label>
                            <input type="text" id="anggota-kelas" name="kelas" placeholder="Contoh: TI.5A" value="<?= e($editAnggota['kelas'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="anggota-status">Status Keanggotaan <span class="required">*</span></label>
                            <select id="anggota-status" name="status" required>
                                <option value="Aktif" <?= ($editAnggota['status'] ?? 'Aktif') === 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Nonaktif" <?= ($editAnggota['status'] ?? '') === 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><?= $editAnggota ? 'Simpan Perubahan Anggota' : 'Tambah Anggota'; ?></button>
                        <?php if ($editAnggota): ?>
                            <a href="index.php#data-anggota" class="btn btn-secondary">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NIM</th>
                            <th>Nama Anggota</th>
                            <th>Kelas / Prodi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($semuaAnggota)): ?>
                            <tr><td colspan="6" class="empty-state">Belum ada data anggota terdaftar.</td></tr>
                        <?php else: ?>
                            <?php foreach ($semuaAnggota as $a): ?>
                                <tr>
                                    <td><strong><?= e($a['id']); ?></strong></td>
                                    <td><?= e($a['nim']); ?></td>
                                    <td><?= e($a['nama']); ?></td>
                                    <td><?= e($a['kelas']); ?></td>
                                    <td>
                                        <span class="badge <?= $a['status'] === 'Aktif' ? 'badge-success' : 'badge-muted'; ?>">
                                            <?= e($a['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a href="index.php?edit_anggota=<?= e($a['id']); ?>#data-anggota" class="btn-sm btn-edit">Edit</a>
                                            <form action="proses.php" method="POST" class="inline-form form-hapus">
                                                <input type="hidden" name="aksi" value="anggota_hapus">
                                                <input type="hidden" name="id" value="<?= e($a['id']); ?>">
                                                <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- BAGIAN 4: CRUD DATA PEMINJAMAN -->
        <section id="peminjaman" class="section-block card">
            <div class="section-header">
                <div>
                    <h2>CRUD Transaksi Peminjaman</h2>
                    <p class="section-subtitle">Catat peminjaman buku, hitung tanggal jatuh tempo otomatis, dan kelola pengembalian pada <code>data/peminjaman.json</code>.</p>
                </div>
            </div>

            <div class="subpanel">
                <h3><?= $editPinjam ? 'Edit Peminjaman: ' . e($editPinjam['id']) : 'Catat Peminjaman Baru (POST)'; ?></h3>
                <div id="err-pinjam" class="alert alert-danger hidden" role="alert"></div>

                <form action="proses.php" method="POST" id="form-pinjam" novalidate>
                    <input type="hidden" name="aksi" value="pinjam_simpan">
                    <input type="hidden" name="id" value="<?= e($editPinjam['id'] ?? ''); ?>">
                    <input type="hidden" name="status" value="<?= e($editPinjam['status'] ?? 'Dipinjam'); ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="pinjam-anggota">Pilih Anggota <span class="required">*</span></label>
                            <select id="pinjam-anggota" name="anggota_id" required>
                                <option value="">-- Pilih Anggota --</option>
                                <?php foreach ($semuaAnggota as $a): ?>
                                    <option value="<?= e($a['id']); ?>" <?= ($editPinjam['anggota_id'] ?? '') === $a['id'] ? 'selected' : ''; ?>>
                                        <?= e($a['nim'] . ' — ' . $a['nama']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="pinjam-buku">Pilih Buku <span class="required">*</span></label>
                            <select id="pinjam-buku" name="buku_id" required>
                                <option value="">-- Pilih Buku --</option>
                                <?php foreach ($semuaBuku as $b): ?>
                                    <option value="<?= e($b['id']); ?>" <?= ($editPinjam['buku_id'] ?? '') === $b['id'] ? 'selected' : ''; ?>>
                                        <?= e($b['kode'] . ' — ' . $b['judul']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal-pinjam">Tanggal Pinjam <span class="required">*</span></label>
                            <input type="date" id="tanggal-pinjam" name="tanggal_pinjam" value="<?= e($editPinjam['tanggal_pinjam'] ?? $tanggalHariIni); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="lama-pinjam">Lama Pinjam (1–14 Hari) <span class="required">*</span></label>
                            <input type="number" id="lama-pinjam" name="lama_pinjam" min="1" max="14" value="<?= e($editPinjam['lama_pinjam'] ?? '7'); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Jenis Layanan <span class="required">*</span></label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="layanan" value="Bawa Pulang" <?= ($editPinjam['layanan'] ?? 'Bawa Pulang') === 'Bawa Pulang' ? 'checked' : ''; ?>>
                                    Bawa Pulang
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="layanan" value="Baca di Tempat" <?= ($editPinjam['layanan'] ?? '') === 'Baca di Tempat' ? 'checked' : ''; ?>>
                                    Baca di Tempat
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Estimasi Jatuh Tempo Real-Time (Vanilla JS) -->
                    <div class="estimate-box">
                        <span>Estimasi Tanggal Jatuh Tempo Pengembalian:</span>
                        <strong id="estimasi-kembali">-</strong>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><?= $editPinjam ? 'Simpan Perubahan Peminjaman' : 'Catat Peminjaman'; ?></button>
                        <?php if ($editPinjam): ?>
                            <a href="index.php#peminjaman" class="btn btn-secondary">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Pinjam / Tempo</th>
                            <th>Durasi</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($semuaPinjam)): ?>
                            <tr><td colspan="8" class="empty-state">Belum ada transaksi peminjaman.</td></tr>
                        <?php else: ?>
                            <?php foreach (array_reverse($semuaPinjam) as $p): ?>
                                <tr>
                                    <td><strong><?= e($p['id']); ?></strong></td>
                                    <td><?= e($p['nama_anggota']); ?></td>
                                    <td><?= e($p['judul_buku']); ?></td>
                                    <td><?= e($p['tanggal_pinjam']); ?><br><small class="text-muted">s/d <?= e($p['jatuh_tempo']); ?></small></td>
                                    <td><?= (int)$p['lama_pinjam']; ?> hr<br><small class="text-muted"><?= e($p['kategori_durasi']); ?></small></td>
                                    <td><?= e($p['layanan']); ?></td>
                                    <td>
                                        <span class="badge <?= $p['status'] === 'Dikembalikan' ? 'badge-success' : 'badge-warning'; ?>">
                                            <?= e($p['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <?php if ($p['status'] !== 'Dikembalikan'): ?>
                                                <form action="proses.php" method="POST" class="inline-form">
                                                    <input type="hidden" name="aksi" value="pinjam_kembali">
                                                    <input type="hidden" name="id" value="<?= e($p['id']); ?>">
                                                    <button type="submit" class="btn-sm btn-return">Kembali</button>
                                                </form>
                                            <?php endif; ?>
                                            <a href="index.php?edit_pinjam=<?= e($p['id']); ?>#peminjaman" class="btn-sm btn-edit">Edit</a>
                                            <form action="proses.php" method="POST" class="inline-form form-hapus">
                                                <input type="hidden" name="aksi" value="pinjam_hapus">
                                                <input type="hidden" name="id" value="<?= e($p['id']); ?>">
                                                <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- FOOTER (HTML5 Semantik + Identitas Mahasiswa) -->
    <footer class="site-footer">
        <div class="container">
            <p><strong>Web Perpustakaan Mini</strong> &mdash; Sistem Manajemen Data Interaktif (UTS Pemrograman Web)</p>
            <p>Disusun oleh: <strong>Mugi Maulana</strong> | NIM: <strong>17241009</strong> | Kelas: <strong>TI.5A</strong></p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
