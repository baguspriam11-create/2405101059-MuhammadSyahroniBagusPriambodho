<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Servis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Tambah Data Servis</h2>
</div>

<main class="container">
    <form class="form-data" action="input-service-aksi.php" method="POST">

        <div class="form-group">
            <label>Nama Pemilik</label>
            <input type="text" name="nama_pemilik" placeholder="Masukkan nama pemilik" required>
        </div>

        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" placeholder="Masukkan nomor HP" required>
        </div>

        <div class="form-group">
            <label>Merk Motor</label>
            <input type="text" name="merk_motor" placeholder="Contoh: Honda" required>
        </div>

        <div class="form-group">
            <label>Tipe Motor</label>
            <input type="text" name="tipe_motor" placeholder="Contoh: Vario 160" required>
        </div>

        <div class="form-group">
            <label>Nomor Polisi</label>
            <input type="text" name="nomor_polisi" placeholder="Contoh: AE 1234 XX" required>
        </div>

        <div class="form-group">
            <label>Keluhan</label>
            <textarea name="keluhan" placeholder="Masukkan keluhan motor" required></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Servis</label>
            <input type="date" name="tanggal_servis" required>
        </div>

        <div class="form-actions">
            <button type="submit">Simpan Data</button>
            <a href="Formulir_Servicesmotor.php">Kembali</a>
        </div>

    </form>
</main>

</body>
</html>