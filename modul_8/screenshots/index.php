<?php
include 'koneksi.php';

// Fungsi untuk menampilkan isi satu tabel
function tampilkan($koneksi, $tabel, $judul, $kolom, $formulir)
{
    echo "<h3 id='$tabel'>$judul</h3>";
    echo "<a href='$formulir' class='tombol'>+ Tambah Data</a>";
    echo "<div class='scroll'><br><table><tr><th>No</th>";
    foreach ($kolom as $label) {
        echo "<th>$label</th>";
    }
    echo "</tr>";

    $hasil = mysqli_query($koneksi, "SELECT * FROM $tabel ORDER BY id");
    $no = 1;
    while ($baris = mysqli_fetch_assoc($hasil)) {
        echo "<tr><td>" . $no++ . "</td>";
        foreach ($kolom as $nama => $label) {
            echo "<td>" . htmlspecialchars($baris[$nama]) . "</td>";
        }
        echo "</tr>";
    }
    if ($no === 1) {
        echo "<tr><td colspan='" . (count($kolom) + 1) . "'>Belum ada data.</td></tr>";
    }
    echo "</table></div>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Praktikum</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="kotak lebar">
    <h2>Data Formulir</h2>
<?php
    tampilkan($koneksi, 'perpustakaan', 'Perpustakaan Kota Madiun', [
        'no_anggota' => 'No. Anggota',
        'nama' => 'Nama Lengkap',
        'alamat' => 'Alamat',
        'judul_buku' => 'Judul Buku',
        'tgl_pinjam' => 'Tanggal Pinjam',
        'tgl_kembali' => 'Tanggal Kembali',
    ], 'Formulir_Perpuskotamadiun.html');

    tampilkan($koneksi, 'servis_motor', 'Servis Motor', [
        'nama_pemilik' => 'Nama Pemilik',
        'no_hp' => 'No. HP',
        'no_polisi' => 'No. Polisi',
        'merk_motor' => 'Merk Motor',
        'jenis_servis' => 'Jenis Servis',
        'tgl_servis' => 'Tanggal Servis',
        'keluhan' => 'Keluhan',
    ], 'Formulir_Servicesmotor.html');

    tampilkan($koneksi, 'klinik_sehat', 'Klinik Sehat', [
        'nama_pasien' => 'Nama Pasien',
        'jenis_kelamin' => 'Jenis Kelamin',
        'tgl_lahir' => 'Tanggal Lahir',
        'alamat' => 'Alamat',
        'no_hp' => 'No. HP',
        'poli' => 'Poli Tujuan',
        'tgl_periksa' => 'Tanggal Periksa',
        'keluhan' => 'Keluhan',
    ], 'Formulir_kliniksehat.html');

?>
</div>
</body>
</html>
