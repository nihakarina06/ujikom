-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2025 pada 14.51
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `kode_buku` varchar(10) DEFAULT NULL,
  `id_kategori` int(10) NOT NULL,
  `Judul` varchar(200) NOT NULL,
  `Deskripsi` varchar(1000) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `tanggal_input` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `gambar` varchar(225) NOT NULL,
  `jumlah` int(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `kode_buku`, `id_kategori`, `Judul`, `Deskripsi`, `penulis`, `tahun_terbit`, `tanggal_input`, `gambar`, `jumlah`) VALUES
(1, 'KB1001', 1, 'Mariposa', 'Novel remaja tentang cinta dan persahabatan.', 'Luluk HF', '2018', '2025-11-29 03:00:40.030617', '', 10),
(2, 'KB1002', 2, 'Perahu Kertas', 'Persahabatan, mimpi, dan cinta pertama.', 'Dewi Lestari', '2009', '2025-11-29 03:00:40.081251', '', 40),
(3, 'KB1003', 3, 'Pergi', 'Petualangan dan persahabatan remaja.', 'Tere Liye', '2005', '2025-11-29 03:00:40.100116', '', 25),
(4, 'KB1004', 4, 'Malas Sekolah', 'Humor edukatif tentang kehidupan sekolah.', 'Dyah Chalifah Chairunnisa dkk', '2017', '2025-11-29 03:00:40.117635', '', 50),
(5, 'KB1005', 5, 'Plants Vs Zombies : Tanggap Bencana', 'Panduan strategi permainan Plants vs Zombies.', 'Xiao Jiang Nan', '2020', '2025-11-29 03:00:40.136477', '', 124),
(6, 'KB1006', 6, 'Naruto', 'Manga tentang ninja muda Naruto Uzumaki.', 'Masashi Kishimoto', '1999', '2025-11-29 03:00:40.151317', '', 100),
(7, 'KB1007', 7, 'Sejarah Dunia Lengkap', 'Sejarah dunia dari masa kuno hingga modern.', 'Hutton Webster', '2016', '2025-11-29 03:00:40.178896', '', 78),
(8, 'KB1008', 8, 'Sejarah Lokal di Indonesia', 'Sejarah lokal Indonesia dan adat daerah.', 'Taufik Abdullah', '2021', '2025-11-29 03:00:40.195073', '', 56),
(9, 'KB1009', 9, 'Sejarah Mahasiswa di Indonesia Generasi Pertama', 'Sejarah mahasiswa Indonesia generasi pertama.', 'Akhir Matua Harahap', '2024', '2025-11-29 03:00:40.207583', '', 260);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(10) NOT NULL,
  `Nama_kategori` varchar(100) NOT NULL,
  `Tanggal_input` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `Nama_kategori`, `Tanggal_input`) VALUES
(1, 'Novel', '0000-00-00 00:00:00.000000'),
(2, 'Komik', '0000-00-00 00:00:00.000000'),
(3, 'Sejarah', '0000-00-00 00:00:00.000000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`) VALUES
(1, 'jihan', 'jihan@gmail.com', 'jihan123'),
(2, 'tio', 'tio@gmail.com', 'tio123'),
(3, 'fany', 'fany@gmail.com', 'fany123'),
(4, 'budi', 'budi@gmail.com', 'budi123'),
(5, 'sari', 'sari@gmail.com', 'sari123'),
(6, 'dina', 'dina@gmail.com', 'dina123'),
(7, 'agus', 'agus@gmail.com', 'agus123'),
(8, 'lisa', 'lisa@gmail.com', 'lisa123'),
(9, 'reza', 'reza@gmail.com', 'reza123'),
(10, 'niha', 'nihia@gmail.com', '$2y$10$PmK6p4Eg3sgIntaUlUzz.OXhc5WO82Ab6FJ3aJ6KzXBOKvH/4hP72');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
