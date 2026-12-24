<?php
$conn = mysqli_connect(
    "127.0.0.1",
    "praktikum",
    "",
    "unipma",
    3306
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>