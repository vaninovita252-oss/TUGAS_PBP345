-- Membuat database
CREATE DATABASE db_buah;

-- Menggunakan database
USE db_buah;

-- Membuat tabel
CREATE TABLE buah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_buah VARCHAR(50) NOT NULL,
    warna VARCHAR(30),
    harga INT
);