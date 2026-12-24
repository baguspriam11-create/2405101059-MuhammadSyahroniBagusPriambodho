CREATE DATABASE IF NOT EXISTS tugas_praktikum;
USE tugas_praktikum;

CREATE TABLE IF NOT EXISTS perpustakaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nik VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS service_motor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemilik VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    merk_motor VARCHAR(50) NOT NULL,
    tipe_motor VARCHAR(50) NOT NULL,
    nomor_polisi VARCHAR(20) NOT NULL,
    keluhan TEXT NOT NULL,
    tanggal_servis DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS klinik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pasien VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin VARCHAR(20) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    keluhan TEXT NOT NULL
);
