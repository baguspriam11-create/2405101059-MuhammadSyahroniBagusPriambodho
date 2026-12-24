<?php
include "koneksi.php";

$nama_pemilik = $_POST['nama_pemilik'];
$no_hp = $_POST['no_hp'];
$merk_motor = $_POST['merk_motor'];
$tipe_motor = $_POST['tipe_motor'];
$nomor_polisi = $_POST['nomor_polisi'];
$keluhan = $_POST['keluhan'];
$tanggal_servis = $_POST['tanggal_servis'];

$stmt = mysqli_prepare($conn, "INSERT INTO service_motor (nama_pemilik, no_hp, merk_motor, tipe_motor, nomor_polisi, keluhan, tanggal_servis) VALUES (?, ?, ?, ?, ?, ?, ?)");

mysqli_stmt_bind_param($stmt, "sssssss", $nama_pemilik, $no_hp, $merk_motor, $tipe_motor, $nomor_polisi, $keluhan, $tanggal_servis);

if (mysqli_stmt_execute($stmt)) {
    header("Location: Formulir_Servicesmotor.php?pesan=tambah");
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>