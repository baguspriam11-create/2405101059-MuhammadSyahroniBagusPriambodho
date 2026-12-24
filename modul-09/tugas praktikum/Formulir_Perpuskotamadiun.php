<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul perpustakaan">
    <h1>Sistem Informasi Perpustakaan</h1>
    <h2>Data Anggota Perpustakaan</h2>
    <p>Perpustakaan Kota Madiun</p>
</div>

<main class="container">
    <p style="margin-bottom: 20px;"><a href="index.php" class="btn-tambah">&larr; Kembali ke Menu</a></p>
    <?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == "input") {
        echo "<p>Data anggota berhasil ditambahkan.</p>";
    } else if ($_GET['pesan'] == "update") {
        echo "<p>Data anggota berhasil diupdate.</p>";
    } else if ($_GET['pesan'] == "hapus") {
        echo "<p>Data anggota berhasil dihapus.</p>";
    }
}
?>
    <h3>Daftar Anggota</h3>

    <p>
        <a href="input.php" class="btn-tambah">+ Tambah Anggota</a>
        <a href="index.php" class="btn-kembali">Kembali ke Pilih Formulir</a>
    </p>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
            </tr>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($conn, "SELECT * FROM perpustakaan");

            while ($data = mysqli_fetch_assoc($query_mysql)) {
            ?>
            <tr>
                <td><?= htmlspecialchars($data['id']); ?></td>
                <td><?= htmlspecialchars($data['nama']); ?></td>
                <td><?= htmlspecialchars($data['nik']); ?></td>
                <td><?= htmlspecialchars($data['alamat']); ?></td>
                <td><?= htmlspecialchars($data['no_hp']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_lahir']); ?></td>
                <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
                <td>
                    <a href="edit.php?id=<?= $data['id']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $data['id']; ?>" class="btn-hapus"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>