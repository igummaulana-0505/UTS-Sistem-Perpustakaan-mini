# Prompt Pembuatan Proyek UTS — Web Perpustakaan Mini

> **Catatan Penggunaan:** Prompt ini disusun berdasarkan ketentuan `TUGAS_UTS.md`, materi **Pertemuan 1–7**, serta contoh kode praktikum di kelas lab (`pertemuan4.html`, `pertemuan5.html`, `materi_form/`, dan `materi_php/`). Cakupan sengaja dibatasi agar **tetap sesuai materi kelas dan tidak overpowered**.

---

## Prompt Siap Pakai untuk AI

```markdown
Buatkan aplikasi web dinamis berjudul **"Sistem Manajemen Data Interaktif: Web Perpustakaan Mini (Data Buku, Anggota, & Peminjaman)"** untuk memenuhi Tugas UTS Mata Kuliah Pemrograman Web 1 (cakupan materi Pertemuan 1 hingga Pertemuan 7).

### 0. Data Identitas Mahasiswa (Isi Sebelum Eksekusi)
- **Nama Mahasiswa:** Mugi Maulana
- **NIM:** 17241009
- **Kelas:** TI.5A
- **Mata Kuliah:** Pemrograman Web
- **URL Repositori GitHub:** https://github.com/igummaulana-0505/UTS-Sistem-Perpustakaan-mini.git

*(Tampilkan identitas mahasiswa di bagian `<footer>` website, `README.md`, dan halaman Identitas Lengkap pada dokumen laporan `.docx`.)*

### 1. Batasan Penting (Wajib Dipatuhi Agar Sesuai Materi Pertemuan 1–7 & Praktikum Lab)
- **TIDAK BOLEH** menggunakan database (MySQL, MariaDB, SQLite, PDO, atau mysqli) karena materi database belum dipelajari pada Pertemuan 1–7.
- **TIDAK BOLEH** menggunakan framework CSS eksternal (Tailwind CSS, Bootstrap, Bulma, dll) maupun library JavaScript eksternal (jQuery, React, Vue, Chart.js, SweetAlert, dll).
- **TIDAK BOLEH** membuat fitur di luar cakupan seperti Login/Register, Multi-Role, AJAX/Fetch API, REST API, Composer, atau arsitektur OOP/MVC yang kompleks. (Penyimpanan data cukup memakai **file JSON lokal** yang dibaca/ditulis langsung oleh PHP menggunakan `file_get_contents`, `json_decode`, `json_encode`, dan `file_put_contents`.)
- Gunakan gaya penulisan kode **prosedural & modular sederhana** seperti contoh praktikum lab (`pertemuan4.html`, `pertemuan5.html`, `materi_form/`, dan `materi_php/`), sehingga mudah dipahami dan dijelaskan di laporan.

### 2. Ketentuan Teknis Aplikasi

#### A. Struktur Dokumen (HTML5 Semantik — Bobot 25% bersama CSS)
- Gunakan tag HTML5 semantik secara konsisten: `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, dan `<footer>`.
- Lengkapi `<head>` dengan `<meta charset="UTF-8">` dan `<meta name="viewport" content="width=device-width, initial-scale=1.0">`.
- Gunakan hierarki heading yang tepat (`<h1>` hanya 1 per halaman), `<form>`, `<label>`, dan `<table>` (`<thead>`, `<tbody>`).

#### B. Tata Letak & Responsivitas (CSS3 Native — Mobile-First)
- Tulis CSS murni di file terpisah (`assets/css/style.css`) menggunakan CSS Variables (`:root`) untuk konsistensi warna.
- Terapkan **Mobile-First Design**:
  - Default layar smartphone: navbar menumpuk vertikal (`flex-direction: column`), layout kartu dan form 1 kolom (`grid-template-columns: 1fr`), tabel dibungkus container `overflow-x: auto` agar tidak melebar keluar layar.
  - Breakpoint `@media (min-width: 768px)` dan `@media (min-width: 1024px)`: navbar menjadi horizontal (`flex-direction: row; justify-content: space-between`), kartu ringkasan & form menjadi multi-kolom menggunakan **CSS Grid**, dan form filter sejajar menggunakan **Flexbox**.

#### C. Interaktivitas Client-Side (Vanilla JavaScript & DOM — Bobot 25%)
- Tulis JavaScript murni di file terpisah (`assets/js/script.js`) menggunakan `document.querySelector`, `addEventListener`, dan manipulasi DOM (tanpa `onclick` inline di HTML).
- Implementasikan fitur interaktif berikut:
  1. **Toggle Mode Terang / Gelap (Dark/Light Mode):** Mengubah class `.dark-mode` pada `<body>` dengan `classList.toggle` dan menyimpan preferensi ke `localStorage` (seperti praktikum Pertemuan 5).
  2. **Validasi Form Client-Side & Konfirmasi Hapus:** Mencegah submit (`e.preventDefault()`) jika input wajib kosong, stok negatif, atau lama peminjaman di luar rentang 1–14 hari, lalu menampilkan pesan peringatan di elemen DOM; serta konfirmasi (`confirm()`) sebelum menghapus data.
  3. **Kalkulasi Estimasi Tanggal Kembali Otomatis:** Menghitung dan menampilkan estimasi tanggal jatuh tempo pengembalian secara real-time saat pengguna memilih tanggal pinjam dan mengisi lama pinjam.

#### D. Pemrosesan Server & CRUD Berbasis JSON (PHP Native GET & POST — Bobot 30%)
Gunakan penyimpanan **file JSON lokal** di folder `data/` (`data/buku.json`, `data/anggota.json`, `data/peminjaman.json`) beserta beberapa data contoh awal. Seluruh operasi **CRUD (Create, Read, Update, Delete)** diproses secara server-side melalui Form HTML standar (`POST`/`GET`) dan PHP prosedural:

1. **Pencarian, Filter & Navigasi Edit (Metode `GET` — `$_GET`):**
   - Form pencarian & filter **Data Buku** (`method="GET"`) dengan input kata kunci (`name="q"`) dan dropdown kategori (`name="kategori"`: Semua, Pemrograman, Basis Data, Jaringan, Umum). Tangkap via `$_GET`, tampilkan kembali kata kunci secara aman (`htmlspecialchars`), dan saring tabel buku.
   - Parameter `GET` juga digunakan untuk memuat mode edit data (misal `?edit_buku=ID`, `?edit_anggota=ID`, atau `?edit_pinjam=ID`) ke dalam form agar data dapat diubah.
2. **CRUD Data Buku (`data/buku.json`):**
   - **Create & Update (`POST`):** Tambah atau ubah data buku (Kode Buku, Judul, Penulis, Kategori, Stok).
   - **Read (`GET`):** Tampilkan daftar buku dalam tabel beserta status ketersediaan stok (`Tersedia` / `Stok Menipis` / `Habis`).
   - **Delete (`POST`):** Hapus data buku berdasarkan ID.
3. **CRUD Data Anggota (`data/anggota.json`):**
   - **Create & Update (`POST`):** Tambah atau ubah data anggota (ID/NIM Anggota, Nama Lengkap, Kelas/Prodi, Status Aktif).
   - **Read:** Tampilkan daftar anggota dalam tabel.
   - **Delete (`POST`):** Hapus data anggota berdasarkan ID.
4. **CRUD Data Peminjaman (`data/peminjaman.json`):**
   - **Create & Update (`POST`):** Catat peminjaman baru atau ubah data/status peminjaman (pilih Anggota & Buku, Tanggal Pinjam, Lama Pinjam 1–14 hari, Jenis Layanan `Bawa Pulang`/`Baca di Tempat`, serta tombol/aksi ubah status menjadi `Dikembalikan`).
   - **Pemrosesan Data Server-Side:** Validasi input wajib & rentang angka, hitung **Tanggal Jatuh Tempo** otomatis, tentukan **Kategori Durasi** dengan `if-elseif-else` (`Pinjam Singkat` <= 3 hari, `Pinjam Reguler` 4–7 hari, `Pinjam Panjang` > 7 hari), dan sanitasi seluruh output menggunakan `htmlspecialchars($data, ENT_QUOTES, 'UTF-8')`.
   - **Delete (`POST`):** Hapus riwayat peminjaman.
5. **Pola PRG (Post-Redirect-Get) & Flash Message:**
   - Setiap aksi `POST` (tambah, ubah, hapus) wajib diakhiri `header("Location: ...")` + `exit;` serta Flash Message via `$_SESSION` seperti pada praktikum `materi_php/helpers.php` dan `proses.php` agar tidak terjadi duplikasi saat refresh (F5).

### 3. Struktur Folder Proyek (Bobot Kerapian Kode & Repo 10%)
```text
website-perpustakaan-mini/
├── index.php                  # Halaman utama (ringkasan, CRUD Data Buku + filter GET, CRUD Data Anggota, CRUD Peminjaman)
├── proses.php                 # Pengendali seluruh aksi POST CRUD (create, update, delete) + validasi + redirect PRG
├── helpers.php                # Fungsi utilitas (sanitasi XSS, flash message, baca/tulis JSON, hitung jatuh tempo)
├── assets/
│   ├── css/
│   │   └── style.css          # Styling CSS3 native (Flexbox, Grid, Mobile-First, Dark Mode)
│   └── js/
│       └── script.js          # Interaktivitas DOM (Dark Mode + localStorage, validasi form, hitung jatuh tempo, konfirmasi hapus)
├── data/
│   ├── buku.json              # Penyimpanan data buku (beserta 4-5 buku contoh awal)
│   ├── anggota.json           # Penyimpanan data anggota (beserta 3-4 anggota contoh awal)
│   └── peminjaman.json        # Penyimpanan data peminjaman (beserta 2-3 riwayat contoh awal)
├── docs/
│   ├── screenshots/           # Hasil screenshot tampilan versi Mobile & Desktop
│   └── Laporan Project Mugi Maulana.docx   # Laporan proyek UTS format Word (.docx)
└── README.md                  # Deskripsi proyek, identitas mahasiswa, struktur folder, dan cara menjalankan di XAMPP/Laragon
```

### 4. Ketentuan Dokumentasi Visual (Screenshot) & Laporan `.docx` di Folder `docs/` (Bobot 10%)
Setelah aplikasi selesai dibangun dan diuji pada server lokal (XAMPP/PHP built-in server), buatkan kelengkapan dokumentasi berikut di dalam folder `docs/`:

1. **Screenshot Antarmuka (`docs/screenshots/`):**
   - **Versi Mobile** (viewport ~375×812 px): memperlihatkan tampilan responsif 1 kolom dan navbar vertikal tanpa horizontal overflow.
   - **Versi Desktop** (viewport ~1280×900 px): memperlihatkan tampilan utama (navbar horizontal, grid kartu ringkasan, katalog buku, form peminjaman) serta hasil proses pencarian `GET` / input `POST`.
2. **Dokumen Laporan Word (`.docx`):**
   - Lokasi & nama file wajib: `docs/Laporan Project [Nama Mahasiswa].docx` (ganti `[Nama Mahasiswa]` sesuai identitas pada bagian 0).
   - **Format Dokumen:** Kertas **A4**, font **Times New Roman 12pt**, spasi **1,5**.
   - **Sistematika Isi Laporan:**
     1. **Identitas Lengkap:** Nama, NIM, Kelas, Mata Kuliah.
     2. **Analisis Kebutuhan Sistem:** Deskripsi singkat Web Perpustakaan Mini, tujuan sistem, dan alur pengguna (*user flow*).
     3. **Dokumentasi Visual:** Memasukkan hasil screenshot tampilan antarmuka versi **Mobile** dan **Desktop**.
     4. **Penjelasan Struktur Kode & Alur Data:** Penjelasan struktur HTML5 semantik, CSS3 (Flexbox/Grid & Mobile-First), JavaScript (DOM & event), serta alur pemrosesan PHP (`GET`, `POST`, CRUD berbasis JSON, validasi, sanitasi XSS, dan PRG pattern).
     5. **URL GitHub:** Tautan repositori GitHub proyek.

### 5. Kualitas Kode & Pengujian
- Tambahkan komentar singkat berbahasa Indonesia pada bagian penting kode HTML, CSS, JavaScript, dan PHP.
- Uji sintaks PHP (`php -l`), pastikan form `GET` dan `POST` berjalan lancar tanpa error di PHP 8.x (XAMPP/Laragon), dan periksa hasil screenshot sebelum memasukkannya ke file `.docx`.
```
