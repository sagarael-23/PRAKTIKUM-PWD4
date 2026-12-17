-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2026 pada 06.20
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `kode_buku` varchar(20) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `edisi` varchar(30) NOT NULL DEFAULT 'Edisi 1',
  `kategori` varchar(50) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id`, `kode_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `edisi`, `kategori`, `stok`, `created_at`, `updated_at`) VALUES
(1, 'BK-001', 'Seporsi mie ayam sebelum praktikum', 'Sagara el debaran', 'Gramiedea', '2005', 'Edisi 1', 'Novel', 5, '2026-12-12 05:13:43', '2026-12-12 05:13:43'),
(2, 'BK-002', 'Arah, ini ayahnya kemana?', 'Ael', 'Gramiedea', '1980', 'Edisi 3', 'Novel', 3, '2026-12-12 05:13:43', '2026-12-12 05:13:43'),
(3, 'BK-003', 'Kitab Tatang sutarman', 'Tatang Sutarman', 'Semar', '2016', 'Edisi 6', 'Sejarah', 8, '2026-12-12 05:13:43', '2026-12-12 05:13:43'),
(4, 'BK-004', 'Hamster merah jambu', 'Dikaraditya', 'Gramiedea', '2018', 'Edisi 1', 'Novel', 4, '2026-12-12 05:13:43', '2026-12-12 05:13:43'),
(6, 'BK-06', 'SI JUKI : LIKA LIKU ANAK KOST', 'SI JUKI', 'Webtoon', '2026', 'Edisi 1', 'Komik', 9, '2026-12-12 05:15:11', '2026-12-12 05:15:35');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_buku` (`kode_buku`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
