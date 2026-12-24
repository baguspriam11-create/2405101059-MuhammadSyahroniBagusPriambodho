<?php
include "koneksi.php";

$id = $_POST['id'];
$nama_pemilik = $_POST['nama_pemilik'];
$no_hp = $_POST['no_hp'];
$merk_motor = $_POST['merk_motor'];
$tipe_motor = $_POST['tipe_motor'];
$nomor_polisi = $_POST['nomor_polisi'];
$keluhan = $_POST['keluhan'];
$tanggal_servis = $_POST['tanggal_servis'];

$stmt = mysqli_prepare($conn, "UPDATE service_motor SET nama_pemilik = ?, no_hp = ?, merk_motor = ?, tipe_motor = ?, nomor_polisi = ?, keluhan = ?, tanggal_servis = ? WHERE id = ?");

mysqli_stmt_bind_param($stmt, "sssssssi", $nama_pemilik, $no_hp, $merk_motor, $tipe_motor, $nomor_polisi, $keluhan, $tanggal_servis, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: Formulir_Servicesmotor.php?pesan=edit");
} else {
    echo "Gagal mengubah data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>