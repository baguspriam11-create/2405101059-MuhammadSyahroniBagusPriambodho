<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Formulir_kliniksehat.html');
    exit;
}

$nama_pasien = trim($_POST['nama_pasien'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$tgl_lahir = trim($_POST['tgl_lahir'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$poli = trim($_POST['poli'] ?? '');
$tgl_periksa = trim($_POST['tgl_periksa'] ?? '');
$keluhan = trim($_POST['keluhan'] ?? '');

if ($nama_pasien === '' || $jenis_kelamin === '' || $tgl_lahir === '' || $alamat === '' || $no_hp === '' || $poli === '' || $tgl_periksa === '' || $keluhan === '') {
    die('Semua data wajib diisi. <a href="Formulir_kliniksehat.html">Kembali</a>');
}

// Prepared statement agar aman dari SQL Injection
$sql = "INSERT INTO klinik_sehat
        (nama_pasien, jenis_kelamin, tgl_lahir, alamat, no_hp, poli, tgl_periksa, keluhan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssssssss",
    $nama_pasien, $jenis_kelamin, $tgl_lahir, $alamat, $no_hp, $poli, $tgl_periksa, $keluhan);
mysqli_stmt_execute($stmt);

header('Location: index.php#klinik_sehat');
exit;
