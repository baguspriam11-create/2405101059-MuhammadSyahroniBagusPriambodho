<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Service Motor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Data Pelanggan dan Servis</h2>
    <p>Pelayanan Servis Sepeda Motor</p>
</div>

<main class="container">
    <p style="margin-bottom: 20px;"><a href="index.php" class="btn-tambah">&larr; Kembali ke Menu</a></p>
    <h3>Daftar Data Servis Motor</h3>
    <a href="input-service.php" class="btn-tambah">+ Tambah Servis</a>
    <a href="index.php" class="btn-kembali">Kembali ke Pilih Formulir</a>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama Pemilik</th>
                <th>No. HP</th>
                <th>Merk Motor</th>
                <th>Tipe Motor</th>
                <th>Nomor Polisi</th>
                <th>Keluhan</th>
                <th>Tanggal Servis</th>
                <th>Aksi</th>
            </tr>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($conn, "SELECT * FROM service_motor");

            while ($data = mysqli_fetch_assoc($query_mysql)) {
            ?>
            <tr>
                <td><?= htmlspecialchars($data['id']); ?></td>
                <td><?= htmlspecialchars($data['nama_pemilik']); ?></td>
                <td><?= htmlspecialchars($data['no_hp']); ?></td>
                <td><?= htmlspecialchars($data['merk_motor']); ?></td>
                <td><?= htmlspecialchars($data['tipe_motor']); ?></td>
                <td><?= htmlspecialchars($data['nomor_polisi']); ?></td>
                <td><?= htmlspecialchars($data['keluhan']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_servis']); ?></td>
                <td>
                    <a href="edit-service.php?id=<?= $data['id']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus-service.php?id=<?= $data['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data servis ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>