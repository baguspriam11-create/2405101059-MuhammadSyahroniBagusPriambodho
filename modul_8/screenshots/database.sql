CREATE DATABASE IF NOT EXISTS db_praktikum;
USE db_praktikum;

CREATE TABLE IF NOT EXISTS perpustakaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_anggota VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    judul_buku VARCHAR(150) NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS servis_motor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemilik VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    no_polisi VARCHAR(15) NOT NULL,
    merk_motor VARCHAR(50) NOT NULL,
    jenis_servis VARCHAR(50) NOT NULL,
    tgl_servis DATE NOT NULL,
    keluhan TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS klinik_sehat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pasien VARCHAR(100) NOT NULL,
    jenis_kelamin VARCHAR(15) NOT NULL,
    tgl_lahir DATE NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    poli VARCHAR(30) NOT NULL,
    tgl_periksa DATE NOT NULL,
    keluhan TEXT NOT NULL
);
