<?php
// Pengaturan bawaan XAMPP: user "root" tanpa password
$koneksi = mysqli_connect("localhost", "root", "", "db_praktikum");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
