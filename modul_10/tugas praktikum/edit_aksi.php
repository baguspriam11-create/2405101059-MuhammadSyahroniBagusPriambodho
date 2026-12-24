<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$nik = $_POST['nik'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];

$stmt = mysqli_prepare($conn, "UPDATE perpustakaan SET nama = ?, nik = ?, alamat = ?, no_hp = ?, tanggal_lahir = ?, jenis_kelamin = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $nik, $alamat, $no_hp, $tanggal_lahir, $jenis_kelamin, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: Formulir_Perpuskotamadiun.php?pesan=update");
    exit;
} else {
    echo "Gagal mengupdate data: " . mysqli_error($conn);
}
?>