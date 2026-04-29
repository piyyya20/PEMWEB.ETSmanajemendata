-- Membuat Database
CREATE DATABASE IF NOT EXISTS db_manajemen;
USE db_manajemen;

-- Membuat Tabel Barang
-- Mengelola data inventaris seperti nama, kode, harga, dan stok
CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL
);

-- Membuat Tabel Pelanggan
-- Mengelola data pelanggan termasuk alamat dan nomor telepon
CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pelanggan VARCHAR(20) NOT NULL UNIQUE,
    nama_pelanggan VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    telepon VARCHAR(20) NOT NULL
);

-- Membuat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1. Membuat Tabel Transaksi (Tabel Master)
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    tanggal_transaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_harga INT NOT NULL DEFAULT 0,
    -- Membuat relasi ke tabel pelanggan
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id) 
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 2. Membuat Tabel Detail Transaksi (Tabel Detail)
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    -- Relasi ke transaksi (Jika transaksi dihapus, detail ikut terhapus)
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id) 
    ON DELETE CASCADE ON UPDATE CASCADE,
    -- Relasi ke barang (Barang tidak bisa dihapus jika ada di histori transaksi)
    FOREIGN KEY (id_barang) REFERENCES barang(id) 
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Memasukkan Data Awal (Dummy Data)
-- Sesuai dengan data yang ada pada tampilan dashboard dan tabel kamu

-- Data untuk tabel barang
INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES 
('BRG-001', 'Laptop ASUS ROG', 25000000, 15),
('BRG-002', 'Mouse Logitech MX', 1500000, 9),
('BRG-003', 'Nvidia', 8000000, 0);

-- Data untuk tabel pelanggan
INSERT INTO pelanggan (kode_pelanggan, nama_pelanggan, alamat, telepon) VALUES 
('CUST-001', 'Budi Santoso', 'Jl. Merdeka No. 45, Jakarta', '081234567890'),
('CUST-002', 'Siti Aminah', 'Komp. Melati Indah Blok C2, Bandung', '085711223344'),
('CUST-003', 'Andrew Bima', 'Komp. Depnaker Jalan Merak 2 Blok K21/69', '08986987192');

-- (Password: password)
-- Hash di bawah dihasilkan menggunakan password_hash('password', PASSWORD_DEFAULT)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- 1. Memasukkan Data ke Tabel Transaksi (Master)
-- Budi Santoso (id_pelanggan: 1) dan Andrew Bima (id_pelanggan: 3)
INSERT INTO transaksi (id, id_pelanggan, tanggal_transaksi, total_harga) VALUES 
(1, 1, '2026-04-28 10:30:00', 28000000),
(2, 3, '2026-04-29 09:15:00', 8000000);

-- 2. Memasukkan Data ke Tabel Detail Transaksi
-- Rincian barang yang dibeli dari masing-masing transaksi di atas
INSERT INTO detail_transaksi (id_transaksi, id_barang, jumlah, subtotal) VALUES 
-- Rincian Transaksi 1 (Budi Santoso)
(1, 1, 1, 25000000), -- Beli 1 Laptop ASUS ROG (id_barang: 1)
(1, 2, 2, 3000000),  -- Beli 2 Mouse Logitech MX (id_barang: 2)

-- Rincian Transaksi 2 (Andrew Bima)
(2, 3, 1, 8000000);  -- Beli 1 Nvidia (id_barang: 3)