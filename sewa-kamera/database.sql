-- 1. Membuat Database Baru
CREATE DATABASE IF NOT EXISTS sewa_kamera_db;
USE sewa_kamera_db;

-- 2. Membuat Tabel Master (alat_fotografi)
CREATE TABLE alat_fotografi (
    id_alat INT AUTO_INCREMENT PRIMARY KEY,
    nama_alat VARCHAR(100) NOT NULL,
    kategori ENUM('Kamera', 'Lensa', 'Aksesoris') NOT NULL,
    harga_per_hari DECIMAL(12, 2) NOT NULL,
    status_alat ENUM('Tersedia', 'Disewa') NOT NULL DEFAULT 'Tersedia',
    keterangan VARCHAR(255)
) ENGINE=InnoDB;

-- 3. Membuat Tabel Transaksi (transaksi_sewa) yang berelasi dengan alat_fotografi
CREATE TABLE transaksi_sewa (
    id_sewa INT AUTO_INCREMENT PRIMARY KEY,
    id_alat INT NOT NULL,
    nama_penyewa VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tanggal_sewa DATE NOT NULL,
    lama_hari INT NOT NULL,
    total_biaya DECIMAL(12, 2) NOT NULL,
    status_sewa ENUM('Aktif', 'Selesai') NOT NULL DEFAULT 'Aktif',
    
    -- Definisi Foreign Key
    CONSTRAINT fk_sewa_alat
        FOREIGN KEY (id_alat) REFERENCES alat_fotografi(id_alat)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Memasukkan Data Awal (Dummy Data) untuk Pengujian & Demo
INSERT INTO alat_fotografi (nama_alat, kategori, harga_per_hari, status_alat, keterangan) VALUES
('Sony A6400 Body Only', 'Kamera', 150000, 'Tersedia', 'Termasuk 2 baterai + charger + strap'),
('Canon EOS R50 Kit 18-45mm', 'Kamera', 175000, 'Tersedia', 'Termasuk tas kamera + memory 64GB'),
('Sigma 30mm f/1.4 DC DN (Sony E)', 'Lensa', 85000, 'Tersedia', 'Lensa fix bukaan besar untuk portrait'),
('Godox TT600 Speedlite Flash', 'Aksesoris', 50000, 'Tersedia', 'Termasuk 4 baterai AA rechargeable');

-- 5. Contoh Data Transaksi Awal (Opsional, agar saat web dibuka langsung ada contoh sewa aktif)
INSERT INTO transaksi_sewa (id_alat, nama_penyewa, no_hp, tanggal_sewa, lama_hari, total_biaya, status_sewa) VALUES
(1, 'FATIH Allam Noor', '082312901879', CURDATE(), 2, 300000, 'Aktif');

-- Update status Sony A6400 menjadi Disewa karena sedang dipinjam FATIH Allam Noor
UPDATE alat_fotografi SET status_alat = 'Disewa' WHERE id_alat = 1;

-- 6. Tambahan autentikasi dua role (jalankan bagian ini pada database lama)
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'pelanggan') NOT NULL DEFAULT 'pelanggan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO users (username, password, role) VALUES
('admin', '$2y$10$sMfJCdV05ovYZfTdXap/gOLypcN3aw/IMKcMZzEhBNOmmwz.ncGvC', 'admin'),
('pelanggan', '$2y$10$wwRRWgLz37X/YjWDS86PweYah/nqHuZekEz7tYFvrZNf8d9f8BnVC', 'pelanggan');

ALTER TABLE transaksi_sewa ADD COLUMN id_user INT NULL AFTER id_alat;
ALTER TABLE transaksi_sewa ADD CONSTRAINT fk_sewa_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE RESTRICT ON UPDATE CASCADE;
UPDATE transaksi_sewa SET id_user = (SELECT id_user FROM users WHERE username = 'pelanggan') WHERE id_user IS NULL;
