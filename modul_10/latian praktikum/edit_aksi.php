<?php
include 'koneksi.php';

$stmt = mysqli_prepare($conn, "UPDATE mahasiswa SET nama = ?, alamat = ?, kelas = ? WHERE nim = ?");
mysqli_stmt_bind_param($stmt, "ssss", $_POST['nama'], $_POST['alamat'], $_POST['kelas'], $_POST['nim']);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?pesan=update");
    exit;
}
echo "Gagal mengupdate data: " . mysqli_stmt_error($stmt);
