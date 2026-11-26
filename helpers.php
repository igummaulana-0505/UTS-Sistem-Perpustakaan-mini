<?php
/**
 * helpers.php
 * Fungsi utilitas modular untuk Web Perpustakaan Mini.
 * Mencakup: sanitasi XSS, baca/tulis JSON lokal, perhitungan jatuh tempo,
 * penentuan status stok/durasi, pembuatan ID otomatis, dan PRG Flash Message.
 */

define('DATA_DIR', __DIR__ . '/data');
define('FILE_BUKU', DATA_DIR . '/buku.json');
define('FILE_ANGGOTA', DATA_DIR . '/anggota.json');
define('FILE_PINJAM', DATA_DIR . '/peminjaman.json');

/**
 * Memastikan PHP Session aktif sebelum digunakan.
 */
function ensureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Sanitasi output untuk mencegah serangan XSS (Cross-Site Scripting).
 */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Membersihkan spasi berlebih pada input form.
 */
function cleanInput($value): string
{
    return trim(stripslashes((string)$value));
}

/**
 * Membaca data dari file JSON lokal menjadi array asosiatif PHP.
 */
function bacaJson(string $filePath): array
{
    if (!file_exists($filePath)) {
        return [];
    }
    $isi = file_get_contents($filePath);
    if ($isi === false || trim($isi) === '') {
        return [];
    }
    $data = json_decode($isi, true);
    return is_array($data) ? $data : [];
}

/**
 * Menyimpan array PHP ke file JSON lokal dengan format rapi.
 */
function simpanJson(string $filePath, array $data): bool
{
    $dir = dirname($filePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $json = json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($filePath, $json . "\n", LOCK_EX) !== false;
}

/**
 * Membuat ID unik berurutan (contoh: BK-006, AGT-005, PJM-004).
 */
function buatIdBaru(array $items, string $prefix): string
{
    $max = 0;
    foreach ($items as $item) {
        $id = $item['id'] ?? '';
        if (preg_match('/(\d+)$/', $id, $match)) {
            $num = (int)$match[1];
            if ($num > $max) {
                $max = $num;
            }
        }
    }
    return sprintf('%s-%03d', $prefix, $max + 1);
}

/**
 * Mencari satu data berdasarkan key 'id' di dalam array.
 */
function cariById(array $items, string $id): ?array
{
    foreach ($items as $item) {
        if (($item['id'] ?? '') === $id) {
            return $item;
        }
    }
    return null;
}

/**
 * Menentukan status ketersediaan stok buku menggunakan percabangan if-elseif-else.
 */
function statusStokBuku(int $stok): string
{
    if ($stok <= 0) {
        return 'Habis';
    } elseif ($stok < 4) {
        return 'Stok Menipis';
    } else {
        return 'Tersedia';
    }
}

/**
 * Menentukan kategori durasi peminjaman menggunakan percabangan if-elseif-else.
 */
function kategoriDurasiPinjam(int $hari): string
{
    if ($hari <= 3) {
        return 'Pinjam Singkat';
    } elseif ($hari <= 7) {
        return 'Pinjam Reguler';
    } else {
        return 'Pinjam Panjang';
    }
}

/**
 * Menghitung tanggal jatuh tempo pengembalian berdasarkan tanggal pinjam + lama hari.
 */
function hitungJatuhTempo(string $tanggalPinjam, int $lamaHari): string
{
    $timestamp = strtotime($tanggalPinjam);
    if ($timestamp === false) {
        return $tanggalPinjam;
    }
    return date('Y-m-d', strtotime("+$lamaHari days", $timestamp));
}

/**
 * Redirect dengan Flash Message (Pola PRG: Post-Redirect-Get).
 */
function redirectWith(string $url, string $type, string $message): void
{
    ensureSession();
    $_SESSION['flash'] = [
        'type'    => $type, // 'success' | 'danger' | 'warning'
        'message' => $message,
    ];
    header("Location: $url");
    exit;
}

/**
 * Mengambil dan menghapus Flash Message agar tampil hanya satu kali.
 */
function getFlash(): ?array
{
    ensureSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
