<?php
include 'koneksi.php';

$nim = $_GET['nim'];

$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul">
    <h1>Edit Data Mahasiswa</h1>
    <h2>Update Data dari Database</h2>
    <h3>www.unipma.ac.id</h3>
</div>

<br>

<a href="index.php">Lihat Semua Data</a>

<h3>Edit Data</h3>

<form action="edit_aksi.php" method="post">
    <table>
        <tr>
            <td>NIM</td>
            <td>
                <input type="text" name="nim"
                value="<?php echo $data['nim']; ?>" readonly>
            </td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>
                <input type="text" name="nama"
                value="<?php echo $data['nama']; ?>" required>
            </td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>
                <input type="text" name="alamat"
                value="<?php echo $data['alamat']; ?>" required>
            </td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>
                <input type="text" name="kelas"
                value="<?php echo $data['kelas']; ?>" required>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Update"></td>
        </tr>
    </table>
</form>

</body>
</html>