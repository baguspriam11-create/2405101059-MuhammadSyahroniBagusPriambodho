<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];

$query = mysqli_query($conn, "UPDATE mahasiswa SET
nama='$nama',
alamat='$alamat',
kelas='$kelas'
WHERE nim='$nim'");

if ($query) {
    header("Location: index.php?pesan=update");
    exit;
} else {
    echo "Gagal mengupdate data: " . mysqli_error($conn);
}
?>