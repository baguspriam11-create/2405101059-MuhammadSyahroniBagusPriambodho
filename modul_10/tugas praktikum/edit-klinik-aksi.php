<?php
include "koneksi.php";

$id = $_POST['id'];
$nama_pasien = $_POST['nama_pasien'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];
$keluhan = $_POST['keluhan'];

$stmt = mysqli_prepare($conn, "UPDATE klinik SET nama_pasien = ?, tanggal_lahir = ?, jenis_kelamin = ?, no_hp = ?, alamat = ?, keluhan = ? WHERE id = ?");

mysqli_stmt_bind_param($stmt, "ssssssi", $nama_pasien, $tanggal_lahir, $jenis_kelamin, $no_hp, $alamat, $keluhan, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: Formulir_kliniksehat.php?pesan=edit");
} else {
    echo "Gagal mengubah data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>