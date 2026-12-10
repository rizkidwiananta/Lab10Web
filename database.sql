CREATE DATABASE IF NOT EXISTS latihan1
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT(10) NOT NULL AUTO_INCREMENT,
    kategori VARCHAR(30) DEFAULT NULL,
    nama VARCHAR(30) DEFAULT NULL,
    gambar VARCHAR(100) DEFAULT NULL,
    harga_beli DECIMAL(10,0) DEFAULT NULL,
    harga_jual DECIMAL(10,0) DEFAULT NULL,
    stok INT(4) DEFAULT NULL,
    PRIMARY KEY (id_barang)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT(10) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;
