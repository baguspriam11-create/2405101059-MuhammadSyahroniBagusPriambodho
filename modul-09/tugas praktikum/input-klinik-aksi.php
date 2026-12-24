<?php
include "koneksi.php";

$nama_pasien = $_POST['nama_pasien'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];
$keluhan = $_POST['keluhan'];

$stmt = mysqli_prepare($conn, "INSERT INTO klinik (nama_pasien, tanggal_lahir, jenis_kelamin, no_hp, alamat, keluhan) VALUES (?, ?, ?, ?, ?, ?)");

mysqli_stmt_bind_param($stmt, "ssssss", $nama_pasien, $tanggal_lahir, $jenis_kelamin, $no_hp, $alamat, $keluhan);

if (mysqli_stmt_execute($stmt)) {
    header("Location: Formulir_kliniksehat.php?pesan=tambah");
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>