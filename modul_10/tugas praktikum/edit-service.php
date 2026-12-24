<?php
include "koneksi.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM service_motor WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data servis tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Servis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Edit Data Servis</h2>
</div>

<main class="container">
    <form class="form-data" action="edit-service-aksi.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="form-group">
            <label>Nama Pemilik</label>
            <input type="text" name="nama_pemilik" value="<?= htmlspecialchars($data['nama_pemilik']); ?>" required>
        </div>

        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
        </div>

        <div class="form-group">
            <label>Merk Motor</label>
            <input type="text" name="merk_motor" value="<?= htmlspecialchars($data['merk_motor']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tipe Motor</label>
            <input type="text" name="tipe_motor" value="<?= htmlspecialchars($data['tipe_motor']); ?>" required>
        </div>

        <div class="form-group">
            <label>Nomor Polisi</label>
            <input type="text" name="nomor_polisi" value="<?= htmlspecialchars($data['nomor_polisi']); ?>" required>
        </div>

        <div class="form-group">
            <label>Keluhan</label>
            <textarea name="keluhan" required><?= htmlspecialchars($data['keluhan']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Servis</label>
            <input type="date" name="tanggal_servis" value="<?= htmlspecialchars($data['tanggal_servis']); ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit">Simpan Perubahan</button>
            <a href="Formulir_Servicesmotor.php">Kembali</a>
        </div>
    </form>
</main>

</body>
</html>