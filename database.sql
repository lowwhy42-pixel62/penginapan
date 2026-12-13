-- Database Sistem Informasi Penginapan
CREATE DATABASE IF NOT EXISTS db_penginapan CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_penginapan;

DROP TABLE IF EXISTS aktivitas, booking, tamu, kamar, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','resepsionis') NOT NULL DEFAULT 'resepsionis'
);

CREATE TABLE kamar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor VARCHAR(10) NOT NULL UNIQUE,
  tipe VARCHAR(50) NOT NULL,
  lantai TINYINT NOT NULL DEFAULT 1,
  kapasitas TINYINT NOT NULL DEFAULT 2,
  harga INT NOT NULL,
  status ENUM('tersedia','terisi','dibersihkan','maintenance') NOT NULL DEFAULT 'tersedia'
);

CREATE TABLE tamu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_identitas VARCHAR(30),
  telepon VARCHAR(20),
  email VARCHAR(100),
  alamat TEXT
);

CREATE TABLE booking (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  tamu_id INT NOT NULL,
  kamar_id INT NOT NULL,
  checkin DATE NOT NULL,
  checkout DATE NOT NULL,
  total INT NOT NULL DEFAULT 0,
  status ENUM('pending','confirmed','checkin','checkout','cancelled') NOT NULL DEFAULT 'pending',
  catatan VARCHAR(255),
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (tamu_id) REFERENCES tamu(id) ON DELETE CASCADE,
  FOREIGN KEY (kamar_id) REFERENCES kamar(id) ON DELETE CASCADE
);

CREATE TABLE aktivitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100) NOT NULL,
  detail VARCHAR(200),
  jenis ENUM('checkin','checkout','kamar','pembayaran','booking') NOT NULL DEFAULT 'booking',
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Akun awal: admin / admin123  dan  resepsionis / resepsionis123
INSERT INTO users (nama, username, password, role) VALUES
('Aziz Abdullah','admin','$2b$12$g0aKY78y/.MoA2/TKTreXONIBAwl/cOFd8OiegfXXGUyqAY/ItNTO','admin'),
('Petugas Resepsionis','resepsionis','$2b$12$Ft.KnCNr9r/cVG8aEq0cQeRESGL.R2oP8KswnHWduq8K3CL8hVm5y','resepsionis');

INSERT INTO kamar (nomor,tipe,lantai,kapasitas,harga,status) VALUES
('101','Standard',1,2,250000,'tersedia'),('102','Standard',1,2,250000,'tersedia'),
('103','Standard',1,2,250000,'terisi'),('104','Standard',1,2,250000,'dibersihkan'),
('105','Standard',1,2,250000,'tersedia'),('201','Deluxe',2,2,400000,'tersedia'),
('202','Deluxe',2,2,400000,'terisi'),('203','Deluxe',2,3,400000,'tersedia'),
('204','Deluxe',2,3,400000,'maintenance'),('205','Deluxe',2,2,400000,'tersedia'),
('301','Suite',3,4,750000,'tersedia'),('302','Suite',3,4,750000,'tersedia'),
('303','Suite',3,4,750000,'terisi'),('304','Family',3,5,600000,'tersedia'),
('305','Family',3,5,600000,'tersedia');

INSERT INTO tamu (nama,no_identitas,telepon,email,alamat) VALUES
('Budi Santoso','1271010101900001','081234567801','budi@example.com','Medan'),
('Maria Gultom','1271024505920002','081234567802','maria@example.com','Tarutung'),
('John Doe','P1234567','081234567803','john@example.com','Jakarta'),
('Siti Aminah','1271035506880003','081234567804','siti@example.com','Balige'),
('Jane Smith','P7654321','081234567805','jane@example.com','Bandung');

INSERT INTO booking (kode,tamu_id,kamar_id,checkin,checkout,total,status,catatan) VALUES
('BK-0001',1,3,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 2 DAY),500000,'checkin','Minta kamar tenang'),
('BK-0002',2,7,DATE_SUB(CURDATE(),INTERVAL 1 DAY),DATE_ADD(CURDATE(),INTERVAL 1 DAY),800000,'checkin',NULL),
('BK-0003',3,13,DATE_SUB(CURDATE(),INTERVAL 2 DAY),CURDATE(),1500000,'checkin','Check-out hari ini'),
('BK-0004',4,1,DATE_ADD(CURDATE(),INTERVAL 1 DAY),DATE_ADD(CURDATE(),INTERVAL 3 DAY),500000,'confirmed',NULL),
('BK-0005',5,6,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 1 DAY),400000,'pending','Menunggu konfirmasi'),
('BK-0006',1,11,DATE_ADD(CURDATE(),INTERVAL 5 DAY),DATE_ADD(CURDATE(),INTERVAL 7 DAY),1500000,'pending',NULL),
('BK-0007',2,2,DATE_SUB(CURDATE(),INTERVAL 5 DAY),DATE_SUB(CURDATE(),INTERVAL 3 DAY),500000,'checkout',NULL),
('BK-0008',3,8,DATE_SUB(CURDATE(),INTERVAL 3 DAY),DATE_SUB(CURDATE(),INTERVAL 2 DAY),400000,'checkout',NULL),
('BK-0009',4,5,DATE_SUB(CURDATE(),INTERVAL 1 DAY),DATE_ADD(CURDATE(),INTERVAL 1 DAY),500000,'cancelled','Dibatalkan tamu');

INSERT INTO aktivitas (judul,detail,jenis,waktu) VALUES
('Check-in baru','Budi Santoso - Kamar 103','checkin',NOW()),
('Kamar 104 dibersihkan','Housekeeping selesai','kamar',NOW()),
('Check-out','John Doe - Kamar 303','checkout',NOW()),
('Pembayaran diterima','Rp 1.500.000 - BK-0003','pembayaran',NOW());
