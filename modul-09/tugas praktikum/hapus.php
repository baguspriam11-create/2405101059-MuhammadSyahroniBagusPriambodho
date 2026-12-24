<?php
include "koneksi.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "DELETE FROM perpustakaan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: Formulir_Perpuskotamadiun.php?pesan=hapus");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>