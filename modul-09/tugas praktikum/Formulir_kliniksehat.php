<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Klinik Sehat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul klinik">
    <h1>KLINIK SEHAT</h1>
    <h2>Informasi Data Pasien</h2>
    <p>Pelayanan Kesehatan Masyarakat</p>
</div>

<main class="container">
    <p style="margin-bottom: 20px;"><a href="index.php" class="btn-tambah">&larr; Kembali ke Menu</a></p>
    <h3>Daftar Data Pasien</h3>
    <a href="input-klinik.php" class="btn-tambah">+ Tambah Pasien</a>
    <a href="index.php" class="btn-kembali">Kembali ke Pilih Formulir</a>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Keluhan</th>
                <th>Aksi</th>
            </tr>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($conn, "SELECT * FROM klinik");

            while ($data = mysqli_fetch_assoc($query_mysql)) {
            ?>
            <tr>
                <td><?= htmlspecialchars($data['id']); ?></td>
                <td><?= htmlspecialchars($data['nama_pasien']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_lahir']); ?></td>
                <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
                <td><?= htmlspecialchars($data['no_hp']); ?></td>
                <td><?= htmlspecialchars($data['alamat']); ?></td>
                <td><?= htmlspecialchars($data['keluhan']); ?></td>
                <td>
                    <a href="edit-klinik.php?id=<?= $data['id']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus-klinik.php?id=<?= $data['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data pasien ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>