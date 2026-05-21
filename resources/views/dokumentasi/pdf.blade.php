<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dokumentasi Sistem Panhead</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 10pt;
    color: #1f2937;
    line-height: 1.6;
}

/* ── PAGE BREAKS ── */
.page-break { page-break-before: always; }

/* ── COVER PAGE ── */
.cover {
    width: 100%;
    min-height: 750px;
    text-align: center;
    padding-top: 60px;
}

.cover-brand {
    font-size: 52pt;
    font-weight: bold;
    color: #c8102e;
    letter-spacing: 8px;
    margin-bottom: 6px;
}

.cover-brand span { color: #1f2937; }

.cover-line {
    width: 80px;
    height: 4px;
    background: #c8102e;
    margin: 16px auto;
}

.cover-subtitle {
    font-size: 11pt;
    color: #6b7280;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 50px;
}

.cover-title-box {
    background: #1f2937;
    color: #fff;
    padding: 28px 40px;
    margin: 0 30px 40px;
}

.cover-title-box h1 {
    font-size: 16pt;
    font-weight: bold;
    color: #fff;
    margin-bottom: 8px;
    line-height: 1.3;
}

.cover-title-box p {
    font-size: 10pt;
    color: #9ca3af;
}

.cover-info-table {
    width: 60%;
    margin: 0 auto 50px;
    border-collapse: collapse;
}

.cover-info-table td {
    padding: 7px 16px;
    font-size: 9.5pt;
    border-bottom: 1px solid #f3f4f6;
}

.cover-info-table td:first-child {
    color: #6b7280;
    text-align: right;
    width: 40%;
    font-weight: bold;
}

.cover-info-table td:last-child {
    color: #1f2937;
    text-align: left;
}

.cover-footer {
    border-top: 2px solid #c8102e;
    padding-top: 16px;
    color: #6b7280;
    font-size: 9pt;
    margin: 0 30px;
}

/* ── TABLE OF CONTENTS ── */
.toc-title {
    font-size: 14pt;
    font-weight: bold;
    color: #1f2937;
    border-bottom: 3px solid #c8102e;
    padding-bottom: 8px;
    margin-bottom: 20px;
}

.toc-table { width: 100%; border-collapse: collapse; }
.toc-table tr td { padding: 5px 4px; font-size: 9.5pt; }
.toc-table tr td:first-child { color: #c8102e; font-weight: bold; width: 12%; }
.toc-table tr td:nth-child(2) { color: #1f2937; }
.toc-table tr td:last-child { text-align: right; color: #9ca3af; width: 8%; }
.toc-table .toc-main td { font-weight: bold; font-size: 10pt; border-top: 1px solid #f3f4f6; }
.toc-table .toc-sub td:first-child { padding-left: 20px; color: #6b7280; font-weight: normal; }
.toc-table .toc-sub td:nth-child(2) { color: #6b7280; }

/* ── CHAPTER HEADER ── */
.ch-header {
    background: #c8102e;
    color: #fff;
    padding: 12px 18px;
    margin-bottom: 20px;
}

.ch-header .ch-num {
    font-size: 9pt;
    letter-spacing: 2px;
    text-transform: uppercase;
    opacity: .8;
}

.ch-header h2 {
    font-size: 14pt;
    font-weight: bold;
    margin-top: 2px;
}

/* ── SECTION ── */
.section {
    margin-bottom: 22px;
}

.section-title {
    font-size: 11pt;
    font-weight: bold;
    color: #1f2937;
    border-left: 4px solid #c8102e;
    padding-left: 10px;
    margin-bottom: 10px;
}

.sub-title {
    font-size: 10pt;
    font-weight: bold;
    color: #374151;
    margin: 10px 0 6px;
}

p { margin-bottom: 7px; font-size: 9.5pt; }

/* ── TABLES ── */
.doc-table {
    width: 100%;
    border-collapse: collapse;
    margin: 10px 0 16px;
    font-size: 9pt;
}

.doc-table th {
    background: #1f2937;
    color: #fff;
    padding: 8px 12px;
    text-align: left;
    font-weight: bold;
    font-size: 8.5pt;
    letter-spacing: .5px;
    text-transform: uppercase;
}

.doc-table th.red-head { background: #c8102e; }

.doc-table td {
    padding: 7px 12px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: top;
}

.doc-table tr:nth-child(even) td { background: #f9fafb; }

/* ── STEPS ── */
.steps { margin: 8px 0 14px; }

.step-item {
    padding: 7px 12px;
    margin-bottom: 5px;
    border-left: 3px solid #e5e7eb;
    background: #f9fafb;
}

.step-item .step-num {
    display: inline-block;
    width: 20px;
    height: 20px;
    background: #c8102e;
    color: #fff;
    text-align: center;
    font-size: 8pt;
    font-weight: bold;
    line-height: 20px;
    margin-right: 8px;
}

.step-item .step-text { font-size: 9.5pt; color: #374151; }

/* ── CALLOUT BOXES ── */
.box-info {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-left: 4px solid #3b82f6;
    padding: 10px 14px;
    margin: 10px 0;
    font-size: 9pt;
    color: #1e40af;
}

.box-warning {
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-left: 4px solid #f59e0b;
    padding: 10px 14px;
    margin: 10px 0;
    font-size: 9pt;
    color: #92400e;
}

.box-success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-left: 4px solid #22c55e;
    padding: 10px 14px;
    margin: 10px 0;
    font-size: 9pt;
    color: #166534;
}

.box-title { font-weight: bold; margin-bottom: 4px; font-size: 9pt; }

/* ── BADGE ── */
.badge-red   { background: #fee2e2; color: #991b1b; padding: 2px 8px; font-size: 8pt; font-weight: bold; }
.badge-green { background: #dcfce7; color: #166534; padding: 2px 8px; font-size: 8pt; font-weight: bold; }
.badge-blue  { background: #dbeafe; color: #1e40af; padding: 2px 8px; font-size: 8pt; font-weight: bold; }
.badge-gray  { background: #f1f5f9; color: #64748b; padding: 2px 8px; font-size: 8pt; font-weight: bold; border: 1px solid #e2e8f0; }

/* ── CODE BLOCK ── */
.code-block {
    background: #1f2937;
    color: #e5e7eb;
    padding: 12px 16px;
    font-family: Courier New, monospace;
    font-size: 8.5pt;
    margin: 10px 0;
    line-height: 1.7;
}

/* ── TWO COLUMN ── */
.two-col { width: 100%; }
.two-col td { vertical-align: top; padding-right: 16px; width: 50%; }
.two-col td:last-child { padding-right: 0; }

/* ── PAGE FOOTER ── */
.page-footer {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    height: 30px;
    border-top: 1px solid #e5e7eb;
    padding: 6px 20px;
    font-size: 8pt;
    color: #9ca3af;
}

.page-footer .left { float: left; }
.page-footer .right { float: right; }
</style>
</head>
<body>

{{-- ════════════════════════════════════════════════
     HALAMAN COVER
════════════════════════════════════════════════ --}}
<div class="cover">
    <div class="cover-brand">PAN<span>HEAD</span></div>
    <div style="font-size:8pt;letter-spacing:4px;text-transform:uppercase;color:#9ca3af;margin-bottom:4px">Bar &amp; Club · Palembang</div>
    <div class="cover-line"></div>
    <div class="cover-subtitle">PT. Pilar Indo Utama</div>

    <div class="cover-title-box">
        <h1>Dokumentasi Sistem Manajemen<br>Data Pelanggan</h1>
        <p>Panduan Lengkap Penggunaan Dashboard Rekapitulasi Pelanggan</p>
    </div>

    <table class="cover-info-table">
        <tr>
            <td>Versi Sistem</td>
            <td>1.0.0</td>
        </tr>
        <tr>
            <td>Tanggal Dokumen</td>
            <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Framework</td>
            <td>Laravel 11.x · PHP 8.3</td>
        </tr>
        <tr>
            <td>Database</td>
            <td>MySQL 8.4</td>
        </tr>
        <tr>
            <td>Penyusun</td>
            <td>Mufliha Putri Sagita (NIM 22111009)</td>
        </tr>
        <tr>
            <td>Institusi</td>
            <td>Universitas Siguntang Mahaputra</td>
        </tr>
    </table>

    <div class="cover-footer">
        <p>Dokumen ini bersifat konfidensial dan hanya untuk penggunaan internal PT. Pilar Indo Utama (Panhead)</p>
    </div>
</div>


{{-- ════════════════════════════════════════════════
     DAFTAR ISI
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="toc-title">Daftar Isi</div>

<table class="toc-table">
    <tr class="toc-main"><td>BAB 1</td><td>Gambaran Umum Sistem</td><td>3</td></tr>
    <tr class="toc-sub"><td>1.1</td><td>Tentang Sistem</td><td>3</td></tr>
    <tr class="toc-sub"><td>1.2</td><td>Teknologi yang Digunakan</td><td>3</td></tr>
    <tr class="toc-sub"><td>1.3</td><td>Struktur Peran Pengguna</td><td>3</td></tr>

    <tr class="toc-main"><td>BAB 2</td><td>Akses dan Login Sistem</td><td>4</td></tr>
    <tr class="toc-sub"><td>2.1</td><td>Cara Mengakses Sistem</td><td>4</td></tr>
    <tr class="toc-sub"><td>2.2</td><td>Halaman Landing Page</td><td>4</td></tr>
    <tr class="toc-sub"><td>2.3</td><td>Proses Login</td><td>4</td></tr>
    <tr class="toc-sub"><td>2.4</td><td>Akun Default Sistem</td><td>4</td></tr>
    <tr class="toc-sub"><td>2.5</td><td>Keluar dari Sistem (Logout)</td><td>4</td></tr>

    <tr class="toc-main"><td>BAB 3</td><td>Panduan Penggunaan — Modul Admin</td><td>5</td></tr>
    <tr class="toc-sub"><td>3.1</td><td>Dashboard Admin</td><td>5</td></tr>
    <tr class="toc-sub"><td>3.2</td><td>Modul Data Pelanggan</td><td>5</td></tr>
    <tr class="toc-sub"><td>3.3</td><td>Modul Rekapitulasi</td><td>7</td></tr>
    <tr class="toc-sub"><td>3.4</td><td>Modul Laporan</td><td>8</td></tr>
    <tr class="toc-sub"><td>3.5</td><td>Modul Kelola Pengguna</td><td>9</td></tr>

    <tr class="toc-main"><td>BAB 4</td><td>Panduan Penggunaan — Modul Manager</td><td>10</td></tr>
    <tr class="toc-sub"><td>4.1</td><td>Dashboard Manager</td><td>10</td></tr>
    <tr class="toc-sub"><td>4.2</td><td>Lihat Data Pelanggan</td><td>10</td></tr>
    <tr class="toc-sub"><td>4.3</td><td>Lihat Data Rekapitulasi</td><td>10</td></tr>
    <tr class="toc-sub"><td>4.4</td><td>Laporan</td><td>10</td></tr>

    <tr class="toc-main"><td>BAB 5</td><td>Fitur Import Data Massal (Excel/CSV)</td><td>11</td></tr>
    <tr class="toc-sub"><td>5.1</td><td>Import Data Pelanggan</td><td>11</td></tr>
    <tr class="toc-sub"><td>5.2</td><td>Import Data Rekapitulasi</td><td>12</td></tr>
    <tr class="toc-sub"><td>5.3</td><td>Penanganan Error Import</td><td>12</td></tr>

    <tr class="toc-main"><td>BAB 6</td><td>Informasi Teknis &amp; Database</td><td>13</td></tr>
    <tr class="toc-sub"><td>6.1</td><td>Struktur Database</td><td>13</td></tr>
    <tr class="toc-sub"><td>6.2</td><td>Persyaratan Server</td><td>13</td></tr>
    <tr class="toc-main"><td></td><td>Penutup</td><td>14</td></tr>
</table>


{{-- ════════════════════════════════════════════════
     BAB 1 — GAMBARAN UMUM
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="ch-header">
    <div class="ch-num">Bab 1</div>
    <h2>Gambaran Umum Sistem</h2>
</div>

<div class="section">
    <div class="section-title">1.1 Tentang Sistem</div>
    <p>
        Sistem <strong>Dashboard Rekapitulasi Data Pelanggan Panhead</strong> adalah aplikasi web berbasis
        Laravel yang dirancang untuk membantu PT. Pilar Indo Utama (Panhead) dalam mengelola dan
        memantau data pelanggan serta transaksi rekapitulasi secara efisien dan terstruktur.
    </p>
    <p>
        Sistem ini memungkinkan pengelolaan data pelanggan secara terpusat, pembuatan laporan
        rekapitulasi berkala, serta ekspor data dalam format PDF maupun Excel. Dengan antarmuka
        yang modern dan responsif, sistem dapat diakses melalui browser dari perangkat manapun.
    </p>

    <div class="box-info">
        <div class="box-title">Tujuan Utama Sistem</div>
        Menggantikan pencatatan manual dengan sistem digital yang terorganisir, meningkatkan
        akurasi data, dan mempercepat proses pelaporan data pelanggan Panhead.
    </div>
</div>

<div class="section">
    <div class="section-title">1.2 Teknologi yang Digunakan</div>
    <table class="doc-table">
        <tr>
            <th>Komponen</th>
            <th>Teknologi</th>
            <th>Versi</th>
            <th>Fungsi</th>
        </tr>
        <tr><td>Backend Framework</td><td>Laravel</td><td>11.x</td><td>Logika aplikasi, routing, ORM</td></tr>
        <tr><td>Bahasa Pemrograman</td><td>PHP</td><td>8.3</td><td>Server-side scripting</td></tr>
        <tr><td>Database</td><td>MySQL</td><td>8.4</td><td>Penyimpanan data</td></tr>
        <tr><td>Frontend UI</td><td>AdminLTE + Bootstrap</td><td>3.2 / 4.6</td><td>Tampilan antarmuka admin</td></tr>
        <tr><td>Grafik / Chart</td><td>Chart.js</td><td>4.4.1</td><td>Visualisasi data statistik</td></tr>
        <tr><td>Export PDF</td><td>barryvdh/laravel-dompdf</td><td>^3.1</td><td>Cetak laporan PDF</td></tr>
        <tr><td>Export Excel</td><td>maatwebsite/excel</td><td>^3.1</td><td>Export &amp; import Excel/CSV</td></tr>
        <tr><td>Font</td><td>Poppins (Google Fonts)</td><td>—</td><td>Tipografi antarmuka</td></tr>
        <tr><td>Web Server</td><td>Apache (Laragon)</td><td>—</td><td>Server lokal development</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">1.3 Struktur Peran Pengguna</div>
    <p>Sistem memiliki dua peran (role) pengguna dengan hak akses yang berbeda:</p>

    <table class="doc-table">
        <tr>
            <th class="red-head">Fitur</th>
            <th class="red-head" style="text-align:center">Admin</th>
            <th class="red-head" style="text-align:center">Manager</th>
        </tr>
        <tr><td>Dashboard dengan statistik &amp; grafik</td><td style="text-align:center">✓</td><td style="text-align:center">✓</td></tr>
        <tr><td>Lihat daftar pelanggan</td><td style="text-align:center">✓</td><td style="text-align:center">✓</td></tr>
        <tr><td>Tambah / edit / hapus pelanggan</td><td style="text-align:center">✓</td><td style="text-align:center">✗</td></tr>
        <tr><td>Import pelanggan via Excel</td><td style="text-align:center">✓</td><td style="text-align:center">✗</td></tr>
        <tr><td>Lihat rekapitulasi</td><td style="text-align:center">✓</td><td style="text-align:center">✓</td></tr>
        <tr><td>Tambah / edit / hapus rekapitulasi</td><td style="text-align:center">✓</td><td style="text-align:center">✗</td></tr>
        <tr><td>Import rekapitulasi via Excel</td><td style="text-align:center">✓</td><td style="text-align:center">✗</td></tr>
        <tr><td>Lihat &amp; filter laporan</td><td style="text-align:center">✓</td><td style="text-align:center">✓</td></tr>
        <tr><td>Cetak laporan PDF &amp; Excel</td><td style="text-align:center">✓</td><td style="text-align:center">✓</td></tr>
        <tr><td>Kelola pengguna (tambah/edit/nonaktif)</td><td style="text-align:center">✓</td><td style="text-align:center">✗</td></tr>
        <tr><td>Reset password pengguna</td><td style="text-align:center">✓</td><td style="text-align:center">✗</td></tr>
    </table>
</div>


{{-- ════════════════════════════════════════════════
     BAB 2 — AKSES & LOGIN
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="ch-header">
    <div class="ch-num">Bab 2</div>
    <h2>Akses dan Login Sistem</h2>
</div>

<div class="section">
    <div class="section-title">2.1 Cara Mengakses Sistem</div>
    <p>Buka browser (Google Chrome, Firefox, atau Edge) dan masukkan alamat berikut:</p>
    <div class="code-block">http://localhost/rekap-pelanggan/public</div>
    <div class="box-warning">
        <div class="box-title">Pastikan Laragon sudah berjalan</div>
        Sebelum mengakses sistem, pastikan aplikasi Laragon sudah aktif (Apache dan MySQL
        harus dalam kondisi <strong>running</strong> — ikon hijau di tray Laragon).
    </div>
</div>

<div class="section">
    <div class="section-title">2.2 Halaman Landing Page</div>
    <p>
        Saat pertama kali membuka URL sistem, Anda akan disambut oleh <strong>halaman profil Panhead</strong>
        yang menampilkan informasi umum tentang perusahaan, layanan, dan kontak. Halaman ini bersifat
        publik dan dapat dilihat oleh siapa saja tanpa perlu login.
    </p>
    <p>
        Untuk masuk ke dashboard, klik tombol <strong>"Login Dashboard"</strong> yang tersedia di
        pojok kanan atas navbar atau di bagian bawah halaman (section Kontak).
    </p>
</div>

<div class="section">
    <div class="section-title">2.3 Proses Login</div>
    <div class="steps">
        <div class="step-item">
            <span class="step-num">1</span>
            <span class="step-text">Klik tombol <strong>Login Dashboard</strong> pada landing page.</span>
        </div>
        <div class="step-item">
            <span class="step-num">2</span>
            <span class="step-text">Pada halaman login, masukkan <strong>Email</strong> atau <strong>Username</strong> pada field pertama.</span>
        </div>
        <div class="step-item">
            <span class="step-num">3</span>
            <span class="step-text">Masukkan <strong>Password</strong> pada field kedua. Klik ikon mata untuk melihat/sembunyikan password.</span>
        </div>
        <div class="step-item">
            <span class="step-num">4</span>
            <span class="step-text">Klik tombol <strong>"Masuk"</strong>. Sistem akan memverifikasi kredensial.</span>
        </div>
        <div class="step-item">
            <span class="step-num">5</span>
            <span class="step-text">Jika berhasil, Anda akan diarahkan otomatis ke dashboard sesuai role
                (<strong>Admin</strong> → /admin/dashboard · <strong>Manager</strong> → /manager/dashboard).</span>
        </div>
    </div>
    <div class="box-warning">
        <div class="box-title">Batas Percobaan Login</div>
        Sistem membatasi maksimal <strong>5 kali percobaan login</strong> dalam 1 menit.
        Jika melebihi batas, akun akan dikunci sementara selama 60 detik.
    </div>
</div>

<div class="section">
    <div class="section-title">2.4 Akun Default Sistem</div>
    <table class="doc-table">
        <tr>
            <th>Role</th>
            <th>Nama</th>
            <th>Username / Email</th>
            <th>Password</th>
        </tr>
        <tr>
            <td><span class="badge-red">Admin</span></td>
            <td>Administrator</td>
            <td>admin / admin@panhead.com</td>
            <td>admin1234</td>
        </tr>
        <tr>
            <td><span class="badge-green">Manager</span></td>
            <td>Manager Panhead</td>
            <td>manager / manager@panhead.com</td>
            <td>manager1234</td>
        </tr>
    </table>
    <div class="box-warning">
        <div class="box-title">Keamanan</div>
        Segera ubah password default setelah sistem pertama kali digunakan di lingkungan produksi.
        Gunakan fitur <strong>Reset Password</strong> pada menu Kelola Pengguna.
    </div>
</div>

<div class="section">
    <div class="section-title">2.5 Keluar dari Sistem (Logout)</div>
    <div class="steps">
        <div class="step-item">
            <span class="step-num">1</span>
            <span class="step-text">Klik nama pengguna di pojok kanan atas navbar.</span>
        </div>
        <div class="step-item">
            <span class="step-num">2</span>
            <span class="step-text">Pilih menu <strong>"Keluar"</strong> dari dropdown yang muncul.</span>
        </div>
        <div class="step-item">
            <span class="step-num">3</span>
            <span class="step-text">Sistem akan menghapus sesi login dan mengarahkan kembali ke halaman login.</span>
        </div>
    </div>
</div>


{{-- ════════════════════════════════════════════════
     BAB 3 — MODUL ADMIN
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="ch-header">
    <div class="ch-num">Bab 3</div>
    <h2>Panduan Penggunaan — Modul Admin</h2>
</div>

<div class="section">
    <div class="section-title">3.1 Dashboard Admin</div>
    <p>
        Dashboard Admin adalah halaman utama yang tampil setelah login sebagai Admin.
        Halaman ini menampilkan ringkasan data terkini dalam bentuk statistik dan grafik.
    </p>

    <div class="sub-title">Komponen Dashboard:</div>
    <table class="doc-table">
        <tr>
            <th>Komponen</th>
            <th>Keterangan</th>
        </tr>
        <tr>
            <td><strong>Kartu Total Pelanggan</strong></td>
            <td>Jumlah seluruh pelanggan yang terdaftar di sistem</td>
        </tr>
        <tr>
            <td><strong>Kartu Pelanggan Aktif</strong></td>
            <td>Jumlah pelanggan dengan status "Aktif"</td>
        </tr>
        <tr>
            <td><strong>Kartu Rekap Bulan Ini</strong></td>
            <td>Jumlah entri rekapitulasi pada bulan berjalan</td>
        </tr>
        <tr>
            <td><strong>Kartu Total Pengguna</strong></td>
            <td>Jumlah akun pengguna yang terdaftar</td>
        </tr>
        <tr>
            <td><strong>Grafik Tren Pelanggan Baru</strong></td>
            <td>Grafik garis — jumlah pelanggan baru per bulan (6 bulan terakhir)</td>
        </tr>
        <tr>
            <td><strong>Grafik Rekapitulasi per Bulan</strong></td>
            <td>Grafik batang — jumlah rekap per bulan (6 bulan terakhir)</td>
        </tr>
        <tr>
            <td><strong>Tabel Pelanggan Terbaru</strong></td>
            <td>10 pelanggan yang paling baru didaftarkan</td>
        </tr>
    </table>
    <p>Klik pada angka di kartu statistik untuk langsung menuju halaman data yang relevan.</p>
</div>

<div class="section">
    <div class="section-title">3.2 Modul Data Pelanggan</div>
    <p>Menu: <strong>Sidebar → Data Pelanggan</strong> | URL: <em>/admin/pelanggan</em></p>

    <div class="sub-title">3.2.1 Melihat Daftar Pelanggan</div>
    <p>Halaman ini menampilkan seluruh data pelanggan dalam bentuk tabel dengan fitur pencarian dan filter.</p>
    <table class="doc-table">
        <tr><th>Filter</th><th>Cara Penggunaan</th></tr>
        <tr><td>Pencarian</td><td>Ketik nama, kode, email, atau nomor telepon di kotak pencarian, lalu klik "Cari"</td></tr>
        <tr><td>Filter Status</td><td>Pilih "Aktif" atau "Tidak Aktif" dari dropdown Status, lalu klik "Cari"</td></tr>
        <tr><td>Per Halaman</td><td>Pilih 10, 25, atau 50 data per halaman dari dropdown</td></tr>
        <tr><td>Reset Filter</td><td>Klik tombol ikon putar (↺) untuk menghapus semua filter</td></tr>
    </table>

    <div class="sub-title">3.2.2 Tambah Pelanggan Manual</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Klik tombol <strong>"Tambah Manual"</strong> (merah) di kanan atas halaman.</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Isi formulir: Nama, Jenis Kelamin, Alamat, Nomor Telepon, Email, Status Pelanggan.</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">Kode Pelanggan (<em>PLG-TAHUN-XXXX</em>) akan di-generate otomatis oleh sistem.</span></div>
        <div class="step-item"><span class="step-num">4</span><span class="step-text">Klik tombol <strong>"Simpan"</strong>. Data akan tersimpan dan muncul di daftar pelanggan.</span></div>
    </div>

    <div class="box-info">
        <div class="box-title">Format Kode Pelanggan</div>
        Kode pelanggan menggunakan format <strong>PLG-[TAHUN]-[NOMOR URUT]</strong>.
        Contoh: PLG-2026-0001, PLG-2026-0002, dst. Nomor urut di-reset setiap tahun baru.
    </div>

    <div class="sub-title">3.2.3 Edit Data Pelanggan</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Pada baris pelanggan yang ingin diedit, klik tombol ikon pensil <strong>(Edit)</strong> berwarna kuning.</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Ubah data yang diperlukan pada formulir edit.</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">Klik tombol <strong>"Perbarui"</strong> untuk menyimpan perubahan.</span></div>
    </div>
    <p><em>Catatan: Kode pelanggan tidak dapat diubah setelah data dibuat.</em></p>

    <div class="sub-title">3.2.4 Hapus Data Pelanggan</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Klik tombol ikon tempat sampah <strong>(Hapus)</strong> berwarna merah pada baris pelanggan.</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Akan muncul konfirmasi. Klik <strong>OK</strong> untuk melanjutkan penghapusan.</span></div>
    </div>
    <div class="box-warning">
        <div class="box-title">Peringatan</div>
        Pelanggan yang memiliki data rekapitulasi <strong>tidak dapat dihapus</strong>.
        Hapus terlebih dahulu semua data rekapitulasi milik pelanggan tersebut sebelum menghapus pelanggan.
        Sistem menggunakan <strong>Soft Delete</strong> — data hanya disembunyikan, tidak benar-benar dihapus dari database.
    </div>

    <div class="sub-title">3.2.5 Lihat Detail Pelanggan</div>
    <p>Klik tombol ikon mata <strong>(Detail)</strong> berwarna biru untuk melihat informasi lengkap pelanggan
    beserta riwayat rekapitulasinya.</p>
</div>

<div class="section">
    <div class="section-title">3.3 Modul Rekapitulasi</div>
    <p>Menu: <strong>Sidebar → Rekapitulasi</strong> | URL: <em>/admin/rekapitulasi</em></p>

    <div class="sub-title">3.3.1 Melihat Daftar Rekapitulasi</div>
    <p>Menampilkan seluruh data rekapitulasi dengan filter berdasarkan nama pelanggan, bulan, dan tahun.</p>

    <div class="sub-title">3.3.2 Tambah Rekapitulasi Manual</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Klik tombol <strong>"Tambah Manual"</strong> di kanan atas halaman.</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Pilih <strong>Pelanggan</strong> dari dropdown (hanya pelanggan berstatus Aktif yang tampil).</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">Isi <strong>Jumlah Transaksi</strong> (minimal 1) dan <strong>Total Nilai</strong> (opsional, dalam Rupiah).</span></div>
        <div class="step-item"><span class="step-num">4</span><span class="step-text">Isi <strong>Tanggal Rekap</strong> (tidak boleh tanggal masa depan) dan <strong>Keterangan</strong> (opsional).</span></div>
        <div class="step-item"><span class="step-num">5</span><span class="step-text">Pilih <strong>Periode Bulan</strong> (1–12) dan <strong>Periode Tahun</strong>.</span></div>
        <div class="step-item"><span class="step-num">6</span><span class="step-text">Klik <strong>"Simpan"</strong>.</span></div>
    </div>

    <div class="sub-title">3.3.3 Edit Rekapitulasi</div>
    <p>Klik tombol Edit (ikon pensil kuning) pada baris yang ingin diubah.
    <strong>Catatan:</strong> Pelanggan tidak dapat diganti saat mengedit rekap — hanya data numerik dan tanggal yang bisa diubah.</p>

    <div class="sub-title">3.3.4 Hapus Rekapitulasi</div>
    <p>Klik tombol Hapus (ikon tempat sampah merah) dan konfirmasi penghapusan pada dialog yang muncul.</p>
</div>

<div class="section">
    <div class="section-title">3.4 Modul Laporan</div>
    <p>Menu: <strong>Sidebar → Laporan</strong> | URL: <em>/admin/laporan</em></p>

    <div class="sub-title">Filter Laporan</div>
    <p>Laporan dapat difilter berdasarkan kombinasi berikut:</p>
    <table class="doc-table">
        <tr><th>Filter</th><th>Deskripsi</th></tr>
        <tr><td>Nama Pelanggan</td><td>Cari berdasarkan sebagian nama pelanggan</td></tr>
        <tr><td>Bulan</td><td>Filter per bulan (Januari s/d Desember)</td></tr>
        <tr><td>Tahun</td><td>Filter per tahun (5 tahun terakhir)</td></tr>
        <tr><td>Per Halaman</td><td>Tampilkan 10, 25, atau 50 data per halaman</td></tr>
    </table>

    <div class="sub-title">Cetak Laporan PDF</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Terapkan filter yang diinginkan (opsional).</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Klik tombol <strong>"Cetak PDF"</strong> (merah).</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">File PDF akan otomatis terunduh dengan nama <em>laporan_rekapitulasi.pdf</em>. Format kertas A4 landscape.</span></div>
    </div>

    <div class="sub-title">Export Laporan Excel</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Terapkan filter yang diinginkan (opsional).</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Klik tombol <strong>"Export Excel"</strong> (hijau).</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">File <em>.xlsx</em> akan otomatis terunduh. Berisi kolom: No, Pelanggan, Transaksi, Total Nilai, Periode, Tanggal, Keterangan.</span></div>
    </div>

    <div class="box-info">
        <div class="box-title">Filter pada Laporan PDF/Excel</div>
        Filter yang aktif di halaman laporan akan ikut diterapkan pada hasil PDF dan Excel.
        Pastikan filter sudah sesuai sebelum menekan tombol cetak/export.
    </div>
</div>

<div class="section">
    <div class="section-title">3.5 Modul Kelola Pengguna</div>
    <p>Menu: <strong>Sidebar → Kelola Pengguna</strong> (hanya Admin) | URL: <em>/admin/users</em></p>

    <div class="sub-title">3.5.1 Tambah Pengguna Baru</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Klik tombol <strong>"Tambah Pengguna"</strong>.</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Isi: Nama Lengkap, Username (unik), Email (unik), Password, Konfirmasi Password, Role (Admin/Manager).</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">Klik <strong>"Simpan"</strong>.</span></div>
    </div>

    <div class="sub-title">3.5.2 Aktif / Nonaktifkan Pengguna</div>
    <p>Klik tombol toggle <strong>"Aktif/Nonaktif"</strong> pada baris pengguna. Pengguna yang dinonaktifkan
    tidak dapat login ke sistem. <em>Admin tidak dapat menonaktifkan akunnya sendiri.</em></p>

    <div class="sub-title">3.5.3 Reset Password Pengguna</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Klik tombol <strong>"Reset Password"</strong> pada baris pengguna.</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Masukkan password baru dan konfirmasi password baru (minimal 6 karakter).</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">Klik <strong>"Simpan Password Baru"</strong>.</span></div>
    </div>
</div>


{{-- ════════════════════════════════════════════════
     BAB 4 — MODUL MANAGER
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="ch-header">
    <div class="ch-num">Bab 4</div>
    <h2>Panduan Penggunaan — Modul Manager</h2>
</div>

<div class="section">
    <div class="section-title">4.1 Dashboard Manager</div>
    <p>Dashboard Manager menampilkan ringkasan data yang relevan untuk kebutuhan monitoring Manager.</p>
    <table class="doc-table">
        <tr><th>Komponen</th><th>Keterangan</th></tr>
        <tr><td>Kartu Total Pelanggan</td><td>Total seluruh pelanggan terdaftar</td></tr>
        <tr><td>Kartu Pelanggan Aktif</td><td>Jumlah pelanggan berstatus Aktif</td></tr>
        <tr><td>Kartu Rekap Bulan Ini</td><td>Jumlah rekapitulasi bulan berjalan</td></tr>
        <tr><td>Grafik Tren Rekapitulasi</td><td>Grafik garis — tren rekap 6 bulan terakhir</td></tr>
        <tr><td>Panel Akun Saya</td><td>Info login dan shortcut tombol Laporan &amp; Cetak PDF</td></tr>
        <tr><td>Tabel Rekap Terbaru</td><td>10 rekapitulasi yang paling baru diinput</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">4.2 Lihat Data Pelanggan (Read-Only)</div>
    <p>Manager dapat melihat daftar pelanggan dan detail masing-masing pelanggan, namun
    <strong>tidak dapat menambah, mengubah, atau menghapus</strong> data pelanggan.</p>
    <p>Fitur yang tersedia: pencarian berdasarkan nama/kode, filter status, dan navigasi antar halaman.</p>
</div>

<div class="section">
    <div class="section-title">4.3 Lihat Data Rekapitulasi (Read-Only)</div>
    <p>Manager dapat melihat dan memfilter data rekapitulasi berdasarkan nama pelanggan, bulan, dan tahun,
    namun tidak dapat melakukan perubahan data.</p>
</div>

<div class="section">
    <div class="section-title">4.4 Laporan</div>
    <p>Manager memiliki akses penuh ke modul laporan — dapat memfilter, mencetak PDF, dan mengekspor Excel
    dengan cara yang sama seperti Admin (lihat Bab 3.4).</p>
    <div class="box-success">
        <div class="box-title">Akses Cepat Laporan dari Dashboard</div>
        Manager dapat langsung menekan tombol <strong>"Lihat Laporan"</strong> atau <strong>"Cetak PDF"</strong>
        dari panel "Akun Saya" yang ada di dashboard tanpa harus membuka menu Laporan terlebih dahulu.
    </div>
</div>


{{-- ════════════════════════════════════════════════
     BAB 5 — IMPORT MASSAL
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="ch-header">
    <div class="ch-num">Bab 5</div>
    <h2>Fitur Import Data Massal (Excel / CSV)</h2>
</div>

<div class="section">
    <div class="section-title">5.1 Import Data Pelanggan</div>
    <p>Fitur ini memungkinkan Admin memasukkan banyak data pelanggan sekaligus melalui file Excel atau CSV,
    tanpa harus menginput satu per satu secara manual.</p>

    <div class="sub-title">Langkah-Langkah Import Pelanggan:</div>
    <div class="steps">
        <div class="step-item"><span class="step-num">1</span><span class="step-text">Buka halaman <strong>Data Pelanggan</strong> dari menu sidebar.</span></div>
        <div class="step-item"><span class="step-num">2</span><span class="step-text">Klik tombol <strong>"Download Template"</strong> (hijau) untuk mengunduh file Excel template.</span></div>
        <div class="step-item"><span class="step-num">3</span><span class="step-text">Buka file template di Microsoft Excel atau Google Sheets.</span></div>
        <div class="step-item"><span class="step-num">4</span><span class="step-text">Isi data pelanggan di bawah baris header (mulai baris ke-2). Hapus baris contoh yang sudah ada.</span></div>
        <div class="step-item"><span class="step-num">5</span><span class="step-text">Simpan file dalam format <strong>.xlsx</strong>, <strong>.xls</strong>, atau <strong>.csv</strong>.</span></div>
        <div class="step-item"><span class="step-num">6</span><span class="step-text">Kembali ke sistem, klik tombol <strong>"Import Excel/CSV"</strong> (kuning).</span></div>
        <div class="step-item"><span class="step-num">7</span><span class="step-text">Pilih file yang sudah disiapkan, lalu klik <strong>"Upload &amp; Import"</strong>.</span></div>
        <div class="step-item"><span class="step-num">8</span><span class="step-text">Sistem akan memproses dan menampilkan notifikasi hasil import.</span></div>
    </div>

    <div class="sub-title">Format Kolom Template Pelanggan:</div>
    <table class="doc-table">
        <tr>
            <th>Nama Kolom</th>
            <th>Wajib</th>
            <th>Format</th>
            <th>Contoh</th>
        </tr>
        <tr><td><span class="badge-gray">nama_pelanggan</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Teks, maks. 100 karakter</td><td>Ahmad Fauzi</td></tr>
        <tr><td><span class="badge-gray">jenis_kelamin</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Tepat: "Laki-laki" atau "Perempuan"</td><td>Laki-laki</td></tr>
        <tr><td><span class="badge-gray">alamat</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Teks bebas</td><td>Jl. Sudirman No. 1</td></tr>
        <tr><td><span class="badge-gray">nomor_telepon</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Angka saja, 10–15 digit</td><td>081234567890</td></tr>
        <tr><td><span class="badge-gray">email</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Format email valid, harus unik</td><td>contoh@email.com</td></tr>
        <tr><td><span class="badge-gray">status_pelanggan</span></td><td style="text-align:center"><span class="badge-green">Tidak</span></td><td>"Aktif" atau "Tidak Aktif" (default: Aktif)</td><td>Aktif</td></tr>
    </table>
    <p><em>Kode pelanggan akan di-generate otomatis — tidak perlu diisi di template.</em></p>
</div>

<div class="section">
    <div class="section-title">5.2 Import Data Rekapitulasi</div>
    <p>Fitur ini memungkinkan Admin memasukkan banyak data rekapitulasi sekaligus.</p>

    <div class="box-info">
        <div class="box-title">Template Rekapitulasi Memiliki 2 Sheet</div>
        Sheet 1 <strong>"Template Rekapitulasi"</strong> — tempat mengisi data yang akan diimport.<br>
        Sheet 2 <strong>"Daftar Pelanggan"</strong> — referensi kode dan nama pelanggan yang tersedia di sistem.
        Gunakan kode dari sheet ini sebagai nilai kolom <em>kode_pelanggan</em>.
    </div>

    <div class="sub-title">Format Kolom Template Rekapitulasi:</div>
    <table class="doc-table">
        <tr>
            <th>Nama Kolom</th>
            <th>Wajib</th>
            <th>Format</th>
            <th>Contoh</th>
        </tr>
        <tr><td><span class="badge-gray">kode_pelanggan</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Kode dari sheet "Daftar Pelanggan"</td><td>PLG-2026-0001</td></tr>
        <tr><td><span class="badge-gray">jumlah_transaksi</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Angka bulat, minimal 1</td><td>8</td></tr>
        <tr><td><span class="badge-gray">total_nilai</span></td><td style="text-align:center"><span class="badge-green">Tidak</span></td><td>Angka desimal (tanpa titik ribuan)</td><td>2400000</td></tr>
        <tr><td><span class="badge-gray">keterangan</span></td><td style="text-align:center"><span class="badge-green">Tidak</span></td><td>Teks bebas, maks. 500 karakter</td><td>Transaksi rutin</td></tr>
        <tr><td><span class="badge-gray">tanggal_rekap</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>YYYY-MM-DD atau DD/MM/YYYY</td><td>2026-01-15</td></tr>
        <tr><td><span class="badge-gray">periode_bulan</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Angka 1–12</td><td>1</td></tr>
        <tr><td><span class="badge-gray">periode_tahun</span></td><td style="text-align:center"><span class="badge-red">Ya</span></td><td>Tahun 4 digit, min. 2000</td><td>2026</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">5.3 Penanganan Error Import</div>
    <p>Jika ada baris yang gagal divalidasi, sistem akan:</p>
    <table class="doc-table">
        <tr><th>Kondisi</th><th>Perilaku Sistem</th></tr>
        <tr><td>Sebagian baris valid, sebagian tidak</td><td>Baris valid tetap diimpor. Baris gagal di-skip dan dilaporkan.</td></tr>
        <tr><td>Semua baris gagal validasi</td><td>Tidak ada data yang diimpor. Semua error ditampilkan.</td></tr>
        <tr><td>File tidak sesuai format</td><td>Sistem menolak upload dan menampilkan pesan kesalahan format.</td></tr>
    </table>

    <p>Setelah import, jika ada error, sistem menampilkan panel <strong>"Baris Gagal Diimpor"</strong>
    berwarna kuning di atas tabel. Klik panel tersebut untuk melihat detail error per baris,
    misalnya: <em>"Baris 3 (email): Email sudah terdaftar di sistem."</em></p>

    <div class="box-warning">
        <div class="box-title">Tips Mencegah Error Import</div>
        1. Selalu gunakan template resmi yang diunduh dari sistem.<br>
        2. Pastikan email pelanggan belum terdaftar sebelumnya.<br>
        3. Untuk nomor telepon, simpan sebagai TEXT di Excel (tambahkan tanda kutip atau format sebagai teks) agar angka nol di depan tidak hilang.<br>
        4. Jangan mengubah nama kolom header di template.<br>
        5. Hapus baris contoh sebelum mengisi data sebenarnya.
    </div>
</div>


{{-- ════════════════════════════════════════════════
     BAB 6 — INFORMASI TEKNIS
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="ch-header">
    <div class="ch-num">Bab 6</div>
    <h2>Informasi Teknis &amp; Database</h2>
</div>

<div class="section">
    <div class="section-title">6.1 Struktur Database</div>
    <p>Database: <strong>rekap_pelanggan</strong> (MySQL)</p>

    <div class="sub-title">Tabel: users</div>
    <table class="doc-table">
        <tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr>
        <tr><td>id</td><td>BIGINT (PK)</td><td>ID unik pengguna</td></tr>
        <tr><td>name</td><td>VARCHAR(100)</td><td>Nama lengkap</td></tr>
        <tr><td>username</td><td>VARCHAR(50) UNIQUE</td><td>Username login</td></tr>
        <tr><td>email</td><td>VARCHAR(150) UNIQUE</td><td>Email login</td></tr>
        <tr><td>password</td><td>VARCHAR(255)</td><td>Password (bcrypt hash)</td></tr>
        <tr><td>role</td><td>ENUM('admin','manager')</td><td>Peran pengguna</td></tr>
        <tr><td>is_active</td><td>TINYINT(1)</td><td>Status aktif (1=aktif, 0=nonaktif)</td></tr>
        <tr><td>created_at / updated_at</td><td>TIMESTAMP</td><td>Waktu buat / perbarui</td></tr>
    </table>

    <div class="sub-title">Tabel: pelanggan</div>
    <table class="doc-table">
        <tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr>
        <tr><td>id</td><td>BIGINT (PK)</td><td>ID unik pelanggan</td></tr>
        <tr><td>kode_pelanggan</td><td>VARCHAR(20) UNIQUE</td><td>Kode format PLG-YYYY-XXXX</td></tr>
        <tr><td>nama_pelanggan</td><td>VARCHAR(100)</td><td>Nama lengkap pelanggan</td></tr>
        <tr><td>jenis_kelamin</td><td>ENUM('Laki-laki','Perempuan')</td><td>Jenis kelamin</td></tr>
        <tr><td>alamat</td><td>TEXT</td><td>Alamat lengkap</td></tr>
        <tr><td>nomor_telepon</td><td>VARCHAR(20)</td><td>Nomor HP/telepon</td></tr>
        <tr><td>email</td><td>VARCHAR(100) UNIQUE</td><td>Alamat email</td></tr>
        <tr><td>status_pelanggan</td><td>ENUM('Aktif','Tidak Aktif')</td><td>Status keaktifan</td></tr>
        <tr><td>created_by</td><td>BIGINT (FK → users)</td><td>Admin yang menginput</td></tr>
        <tr><td>deleted_at</td><td>TIMESTAMP NULL</td><td>Soft delete timestamp</td></tr>
    </table>

    <div class="sub-title">Tabel: rekapitulasi</div>
    <table class="doc-table">
        <tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr>
        <tr><td>id</td><td>BIGINT (PK)</td><td>ID unik rekapitulasi</td></tr>
        <tr><td>id_pelanggan</td><td>BIGINT (FK → pelanggan)</td><td>Referensi ke tabel pelanggan</td></tr>
        <tr><td>jumlah_transaksi</td><td>INT UNSIGNED</td><td>Jumlah transaksi dalam periode</td></tr>
        <tr><td>total_nilai</td><td>DECIMAL(15,2)</td><td>Total nilai transaksi (Rupiah)</td></tr>
        <tr><td>keterangan</td><td>TEXT NULL</td><td>Catatan / keterangan rekap</td></tr>
        <tr><td>tanggal_rekap</td><td>DATE</td><td>Tanggal pencatatan rekap</td></tr>
        <tr><td>periode_bulan</td><td>TINYINT (1–12)</td><td>Bulan periode rekap</td></tr>
        <tr><td>periode_tahun</td><td>SMALLINT</td><td>Tahun periode rekap</td></tr>
        <tr><td>created_by</td><td>BIGINT (FK → users)</td><td>Admin yang menginput</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">6.2 Persyaratan Server</div>
    <table class="doc-table">
        <tr><th>Komponen</th><th>Minimum</th><th>Rekomendasi</th></tr>
        <tr><td>PHP</td><td>8.1</td><td>8.3+</td></tr>
        <tr><td>MySQL / MariaDB</td><td>8.0</td><td>8.4</td></tr>
        <tr><td>Ekstensi PHP</td><td colspan="2">ext-pdo, ext-mbstring, ext-openssl, ext-zip, ext-xml, ext-gd</td></tr>
        <tr><td>Web Server</td><td colspan="2">Apache 2.4+ atau Nginx</td></tr>
        <tr><td>RAM</td><td>512 MB</td><td>1 GB+</td></tr>
        <tr><td>Storage</td><td>200 MB</td><td>500 MB+ (untuk file upload)</td></tr>
        <tr><td>Browser</td><td colspan="2">Chrome 90+, Firefox 88+, Edge 90+ (JavaScript wajib aktif)</td></tr>
    </table>

    <div class="sub-title">Perintah Setup Awal (Development)</div>
    <div class="code-block">cd C:\laragon\www\rekap-pelanggan

# Install dependencies
php artisan key:generate
php artisan migrate:fresh --seed

# Akses melalui browser:
http://localhost/rekap-pelanggan/public</div>
</div>


{{-- ════════════════════════════════════════════════
     PENUTUP
════════════════════════════════════════════════ --}}
<div class="page-break"></div>
<div class="ch-header" style="background:#1f2937">
    <div class="ch-num">Penutup</div>
    <h2>Catatan Akhir</h2>
</div>

<div class="section">
    <p>
        Dokumen ini merupakan panduan lengkap penggunaan <strong>Sistem Dashboard Rekapitulasi Data Pelanggan
        PT. Pilar Indo Utama (Panhead)</strong>. Sistem ini dibangun menggunakan framework Laravel 11
        dengan antarmuka modern berbasis AdminLTE yang telah dikustomisasi sesuai identitas visual Panhead.
    </p>
    <p>
        Seluruh fitur yang terdapat dalam sistem ini telah dirancang untuk memudahkan pengelolaan
        data pelanggan secara efisien, aman, dan terstruktur. Dengan adanya dua tingkat peran (Admin dan Manager),
        akses terhadap data dijaga dengan sistem otorisasi berlapis.
    </p>

    <div style="margin:20px 0">
        <table class="doc-table">
            <tr>
                <th class="red-head" colspan="2" style="text-align:center;font-size:10pt">Ringkasan Fitur Utama Sistem</th>
            </tr>
            <tr><td style="width:40%;font-weight:bold">Multi-role Authentication</td><td>Login Admin dan Manager dengan hak akses terpisah</td></tr>
            <tr><td style="font-weight:bold">CRUD Data Pelanggan</td><td>Tambah, lihat, edit, hapus dengan kode otomatis PLG-YYYY-XXXX</td></tr>
            <tr><td style="font-weight:bold">CRUD Rekapitulasi</td><td>Pencatatan transaksi berkala per pelanggan per periode</td></tr>
            <tr><td style="font-weight:bold">Import Massal Excel/CSV</td><td>Upload data pelanggan dan rekapitulasi dalam jumlah besar</td></tr>
            <tr><td style="font-weight:bold">Laporan PDF</td><td>Cetak laporan rekapitulasi format A4 landscape dengan DomPDF</td></tr>
            <tr><td style="font-weight:bold">Export Excel</td><td>Unduh data laporan dalam format .xlsx menggunakan Maatwebsite Excel</td></tr>
            <tr><td style="font-weight:bold">Dashboard Statistik</td><td>Grafik tren dan kartu statistik real-time dengan Chart.js</td></tr>
            <tr><td style="font-weight:bold">Kelola Pengguna</td><td>Tambah, edit, aktif/nonaktif, dan reset password pengguna</td></tr>
            <tr><td style="font-weight:bold">Landing Page</td><td>Halaman profil publik Panhead sebagai halaman awal sistem</td></tr>
        </table>
    </div>

    <div class="box-success">
        <div class="box-title">Informasi Pengembang</div>
        Sistem ini dikembangkan sebagai proyek Tugas Akhir / Skripsi oleh
        <strong>Mufliha Putri Sagita (NIM 22111009)</strong>, Program Studi Sistem Informasi,
        Universitas Siguntang Mahaputra, Palembang.<br><br>
        Untuk pertanyaan teknis atau pengembangan lebih lanjut, silakan hubungi pengembang
        atau pengelola sistem di PT. Pilar Indo Utama.
    </div>

    <div style="text-align:center;margin-top:40px;padding-top:20px;border-top:2px solid #c8102e">
        <div style="font-size:18pt;font-weight:bold;color:#c8102e;letter-spacing:4px">PANHEAD</div>
        <div style="font-size:8pt;color:#9ca3af;margin-top:4px;letter-spacing:2px">PT. PILAR INDO UTAMA · PALEMBANG</div>
        <div style="font-size:8pt;color:#9ca3af;margin-top:8px">
            Dokumentasi ini digenerate secara otomatis pada {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
        </div>
    </div>
</div>

</body>
</html>
