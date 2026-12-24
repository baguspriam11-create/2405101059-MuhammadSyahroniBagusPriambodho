<?php
include "koneksi.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM klinik WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pasien tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pasien</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul klinik">
    <h1>KLINIK SEHAT</h1>
    <h2>Edit Data Pasien</h2>
</div>

<main class="container">
    <form class="form-data" action="edit-klinik-aksi.php" method="POST">

        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="form-group">
            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" value="<?= htmlspecialchars($data['nama_pasien']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($data['tanggal_lahir']); ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" required><?= htmlspecialchars($data['alamat']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Keluhan</label>
            <textarea name="keluhan" required><?= htmlspecialchars($data['keluhan']); ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit">Simpan Perubahan</button>
            <a href="Formulir_kliniksehat.php">Kembali</a>
        </div>

    </form>
</main>

</body>
</html>