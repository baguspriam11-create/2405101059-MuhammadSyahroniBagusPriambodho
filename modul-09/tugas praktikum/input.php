<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul">
    <h1>DATA PERPUSTAKAAN</h1>
    <h2>Tambah Data Anggota</h2>
</div>

<main class="container">
    <form class="form-data" action="input-aksi.php" method="POST">

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" placeholder="Masukkan nama anggota" required>
        </div>

        <div class="form-group">
            <label>NIK</label>
            <input type="text" name="nik" placeholder="Masukkan NIK" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" placeholder="Masukkan alamat" required></textarea>
        </div>

        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" placeholder="Masukkan nomor HP" required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Simpan Data</button>
            <a href="Formulir_Perpuskotamadiun.php">Kembali</a>
        </div>

    </form>
</main>

</body>
</html>