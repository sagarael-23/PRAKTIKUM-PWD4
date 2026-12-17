-- Database Perpustakaan
CREATE DATABASE IF NOT EXISTS db_perpustakaan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  kode_buku    VARCHAR(20)  NOT NULL UNIQUE,
  judul        VARCHAR(150) NOT NULL,
  penulis      VARCHAR(100) NOT NULL,
  penerbit     VARCHAR(100) NOT NULL,
  tahun_terbit YEAR         NOT NULL,
  edisi        VARCHAR(30)  NOT NULL DEFAULT 'Edisi 1',
  kategori     VARCHAR(50)  NOT NULL,
  stok         INT          NOT NULL DEFAULT 0,
  created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun_terbit, edisi, kategori, stok) VALUES
('BK-001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Edisi 1', 'Novel', 5),
('BK-002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, 'Edisi 3', 'Novel', 3),
('BK-003', 'Algoritma dan Pemrograman', 'Rinaldi Munir', 'Informatika', 2016, 'Edisi 6', 'Teknologi', 8),
('BK-004', 'Basis Data', 'Abdul Kadir', 'Andi Offset', 2018, 'Edisi 2', 'Teknologi', 4),
('BK-005', 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 'Edisi 1', 'Pengembangan Diri', 6);

-- Tabel pengguna (untuk login & register)
CREATE TABLE IF NOT EXISTS users (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  username     VARCHAR(30)  NOT NULL UNIQUE,
  email        VARCHAR(100) NOT NULL UNIQUE,
  password     VARCHAR(255) NOT NULL,
  created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
