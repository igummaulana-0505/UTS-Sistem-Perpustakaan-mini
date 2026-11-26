# Web Perpustakaan Mini (Data Buku, Anggota, & Peminjaman)

Proyek Ujian Tengah Semester (UTS) Mata Kuliah **Pemrograman Web** yang mengintegrasikan materi Pertemuan 1 hingga Pertemuan 7 dengan penyimpanan file JSON lokal dan fitur CRUD PHP Native.

## Identitas Mahasiswa
- **Nama:** Mugi Maulana
- **NIM:** 17241009
- **Kelas:** TI.5A
- **Mata Kuliah:** Pemrograman Web
- **Repositori GitHub:** https://github.com/igummaulana-0505/UTS-Sistem-Perpustakaan-mini.git

## Fitur Utama
1. **HTML5 Semantik:** Menggunakan `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, dan `<footer>` secara konsisten.
2. **CSS3 Modern & Mobile-First:** Desain editorial perpustakaan menggunakan CSS murni (`:root`, Flexbox, CSS Grid) tanpa framework eksternal, responsif untuk smartphone maupun desktop, serta mendukung **Mode Gelap**.
3. **Interaktivitas JavaScript (DOM):**
   - Toggle **Mode Terang / Gelap** yang tersimpan pada `localStorage`.
   - Kalkulasi otomatis estimasi tanggal jatuh tempo pengembalian secara real-time.
   - Validasi form client-side (Buku, Anggota, Peminjaman) dan konfirmasi sebelum hapus data.
4. **CRUD Berbasis JSON Lokal & PHP Native (`GET` & `POST`):**
   - **Data Buku (`data/buku.json`):** Tambah, cari & filter kategori via `GET`, edit via `?edit_buku=ID`, dan hapus.
   - **Data Anggota (`data/anggota.json`):** Tambah, tampil, edit, dan hapus anggota.
   - **Data Peminjaman (`data/peminjaman.json`):** Catat peminjaman baru, hitung jatuh tempo & kategori durasi otomatis, tandai `Dikembalikan`, edit, dan hapus.
   - Menggunakan sanitasi XSS (`htmlspecialchars`) serta pola **PRG (Post-Redirect-Get)** dengan Flash Message.

## Struktur Folder
```text
website-perpustakaan-mini/
├── index.php
├── proses.php
├── helpers.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── data/
│   ├── buku.json
│   ├── anggota.json
│   └── peminjaman.json
├── docs/
│   ├── screenshots/
│   │   ├── desktop-home.png
│   │   ├── desktop-get.png
│   │   └── mobile-home.png
│   └── Laporan Project Mugi Maulana.docx
└── README.md
```

## Cara Menjalankan di Lokal (XAMPP / Laragon)
1. Letakkan folder proyek ini di `C:\xampp\htdocs\website-perpustakaan-mini`.
2. Jalankan service **Apache** pada XAMPP Control Panel.
3. Buka browser dan akses `http://localhost/website-perpustakaan-mini/`.
