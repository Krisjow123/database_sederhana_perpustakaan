-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 10:45 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simbss`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(50) NOT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `tahun_terbit` varchar(255) NOT NULL,
  `halaman_buku` varchar(255) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_input` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul_buku`, `penulis`, `penerbit`, `tahun_terbit`, `halaman_buku`, `id_kategori`, `gambar`, `tanggal_input`) VALUES
(53, 'Madilog', 'Tan Malaka', 'Narasi', '1943', '560', 48, 'Madilog_Tan Malaka.jpg', '2025-11-29'),
(54, 'Aksi Massa', 'Tan Malaka', 'Narasi', '1926', '148', 49, 'Aksi Massa_Tan Malaka.jpg', '2025-11-29'),
(55, 'Dari Penjara ke Penjara', 'Tan Malaka', 'LPPM Tan Malaka', '1999', '560', 50, 'Dari Penjara ke Penjara_Tan Malaka.jpg', '2025-11-29'),
(56, 'Catatan Seorang Demonstran', 'Soe Hok Gie', 'Pustaka LP3ES Indonesia', '1983', '211-494', 49, 'Catatan Seorang Demonstran_Soe Hok Gie.jpg', '2025-11-29'),
(57, 'Mencintai Munir', 'Suciwati', 'Museum Omah Munir', '2022', '372', 50, 'Mencintai Munir_Suciwati.jpg', '2025-11-29'),
(58, 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', '2017', '379-400', 51, 'Laut Bercerita_Leila S. Chudori.jpg', '2025-11-29'),
(59, 'Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', '2018', '340-356', 52, 'Atomic Habits_James Clear.jpg', '2025-11-29'),
(60, 'Filosofi Teras', 'Henry Manampiring', 'PGSD', '2018', '344-346', 48, 'Filosofi Teras_Henry Manampiring.jpg', '2025-11-29'),
(61, 'Aristoteles', 'Aristoteles', 'Narasi', '-', '-', 48, 'Aristoteles_Aristoteles.jpg', '2025-11-29'),
(62, 'Home Sweet Loan', 'Almira Bastari', 'Gramedia Pustaka Utama', '2022', '312', 51, 'Home Sweet Loan_Almira Bastari.jpg', '2025-11-29');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `tanggal_input` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `kategori`, `tanggal_input`) VALUES
(48, 'Filsafat', '2025-11-29'),
(49, 'Politik & Sejarah', '2025-11-29'),
(50, 'Biografi', '2025-11-29'),
(51, 'Fiksi (Sastra)', '2025-11-29'),
(52, 'Pengembangan Diri', '2025-11-29');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(5, 'joo', 'joo@gmail.com', '$2y$10$QPbuGk9mYOeMfTxv37DBq.kaMJw9YTZ4YTUk1I6KgY4mNdlxwPKqi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `fk_buku_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
