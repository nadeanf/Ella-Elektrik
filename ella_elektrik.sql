-- phpMyAdmin SQL Dump
-- Database: ella_elektrik
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS ella_elektrik;
USE ella_elektrik;

-- --------------------------------------------------------
-- Struktur tabel untuk tabel `produk`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    deskripsi TEXT,
    stok INT NOT NULL,
    garansi VARCHAR(50),
    metode_pembayaran VARCHAR(20) DEFAULT 'Cash',
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
