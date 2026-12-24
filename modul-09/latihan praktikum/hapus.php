<?php
include 'koneksi.php';

$nim = $_GET['nim'];

$query = mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");

if ($query) {
    header("Location: index.php?pesan=hapus");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>