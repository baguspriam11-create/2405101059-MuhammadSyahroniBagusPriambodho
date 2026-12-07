<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Formulir_Servicesmotor.html');
    exit;
}

$nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$no_polisi = trim($_POST['no_polisi'] ?? '');
$merk_motor = trim($_POST['merk_motor'] ?? '');
$jenis_servis = trim($_POST['jenis_servis'] ?? '');
$tgl_servis = trim($_POST['tgl_servis'] ?? '');
$keluhan = trim($_POST['keluhan'] ?? '');

if ($nama_pemilik === '' || $no_hp === '' || $no_polisi === '' || $merk_motor === '' || $jenis_servis === '' || $tgl_servis === '' || $keluhan === '') {
    die('Semua data wajib diisi. <a href="Formulir_Servicesmotor.html">Kembali</a>');
}

// Prepared statement agar aman dari SQL Injection
$sql = "INSERT INTO servis_motor
        (nama_pemilik, no_hp, no_polisi, merk_motor, jenis_servis, tgl_servis, keluhan)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sssssss",
    $nama_pemilik, $no_hp, $no_polisi, $merk_motor, $jenis_servis, $tgl_servis, $keluhan);
mysqli_stmt_execute($stmt);

header('Location: index.php#servis_motor');
exit;
