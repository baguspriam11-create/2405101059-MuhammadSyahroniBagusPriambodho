<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Formulir_Perpuskotamadiun.html');
    exit;
}

$no_anggota = trim($_POST['no_anggota'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$judul_buku = trim($_POST['judul_buku'] ?? '');
$tgl_pinjam = trim($_POST['tgl_pinjam'] ?? '');
$tgl_kembali = trim($_POST['tgl_kembali'] ?? '');

if ($no_anggota === '' || $nama === '' || $alamat === '' || $judul_buku === '' || $tgl_pinjam === '' || $tgl_kembali === '') {
    die('Semua data wajib diisi. <a href="Formulir_Perpuskotamadiun.html">Kembali</a>');
}

if ($tgl_kembali < $tgl_pinjam) {
    die('Tanggal kembali tidak boleh sebelum tanggal pinjam. <a href="Formulir_Perpuskotamadiun.html">Kembali</a>');
}

// Prepared statement agar aman dari SQL Injection
$sql = "INSERT INTO perpustakaan
        (no_anggota, nama, alamat, judul_buku, tgl_pinjam, tgl_kembali)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssssss",
    $no_anggota, $nama, $alamat, $judul_buku, $tgl_pinjam, $tgl_kembali);
mysqli_stmt_execute($stmt);

header('Location: index.php#perpustakaan');
exit;
