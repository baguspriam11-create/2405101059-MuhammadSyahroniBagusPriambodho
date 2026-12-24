<?php
include "koneksi.php";

$nama = $_POST['nama'];
$nik = $_POST['nik'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];

$query = mysqli_prepare($conn, "INSERT INTO perpustakaan
(nama, nik, alamat, no_hp, tanggal_lahir, jenis_kelamin)
VALUES (?, ?, ?, ?, ?, ?)");

mysqli_stmt_bind_param(
    $query,
    "ssssss",
    $nama,
    $nik,
    $alamat,
    $no_hp,
    $tanggal_lahir,
    $jenis_kelamin
);

if (mysqli_stmt_execute($query)) {
    header("Location: Formulir_Perpuskotamadiun.php?pesan=input");
    exit;
} else {
    echo "Gagal menambahkan data: " . mysqli_stmt_error($query);
}
?>