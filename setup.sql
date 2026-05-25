CREATE DATABASE IF NOT EXISTS toko_radit;
USE toko_radit;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_produk VARCHAR(150) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO users (nama, email, password, role) VALUES 
('Admin', 'raditya@gmail.com', '$2y$10$tRScO93VbuYf1TvX.KIbSOZOqt/dwkPOdPzDfUhlg7KSpOGd38ieG', 'admin');

INSERT INTO users (nama, email, password, role) VALUES 
('User', 'user@toko.com', '$2y$10$A473aiKNEMANbYBdZ6mbl.YG3SJIOUCPY2FX5KWPzjQjMf2z0tb3i', 'user');

-- Sample product INSERT block removed
