<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = mysqli_prepare($conn, "DELETE FROM mahasiswa WHERE nim = ?");
    mysqli_stmt_bind_param($stmt, "s", $_POST['nim']);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}

$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE nim = ?");
mysqli_stmt_bind_param($stmt, "s", $_GET['nim']);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) {
    die("Data tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul">
    <h1>Hapus Data Mahasiswa</h1>
</div>

<h3>Yakin ingin menghapus data ini?</h3>

<form action="hapus.php" method="post">
    <table>
        <tr><td>NIM</td><td><?= htmlspecialchars($data['nim']) ?></td></tr>
        <tr><td>Nama</td><td><?= htmlspecialchars($data['nama']) ?></td></tr>
        <tr><td>Alamat</td><td><?= htmlspecialchars($data['alamat']) ?></td></tr>
        <tr><td>Kelas</td><td><?= htmlspecialchars($data['kelas']) ?></td></tr>
    </table>
    <input type="hidden" name="nim" value="<?= htmlspecialchars($data['nim']) ?>">
    <input type="submit" value="Hapus">
    <a href="index.php">Batal</a>
</form>

</body>
</html>
