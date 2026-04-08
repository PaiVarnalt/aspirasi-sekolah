-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 08, 2026 at 03:28 AM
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
-- Database: `db_aspirasi_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(2, 'admin', '$2y$10$nUg2hDiQui52GH0q6yYMTOvnDNplrKjGU/X6AqErFDgEzKT2xOI9m');

-- --------------------------------------------------------

--
-- Table structure for table `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id_aspirasi` int(11) NOT NULL,
  `id_input` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_lokasi` int(11) DEFAULT NULL,
  `isi_aspirasi` text NOT NULL,
  `bukti_gambar` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','Proses','Selesai') DEFAULT 'Menunggu',
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aspirasi`
--

INSERT INTO `aspirasi` (`id_aspirasi`, `id_input`, `judul`, `nis`, `id_kategori`, `id_lokasi`, `isi_aspirasi`, `bukti_gambar`, `status`, `feedback`, `created_at`) VALUES
(4, 4, 'AC RUSAK', '123456', 12, 26, 'panas banget di lab pplg, tolong di benerin acnya', '1773135863_709.png', 'Menunggu', NULL, '2026-03-10 09:44:23'),
(5, 5, 'WC BAU', '654321', 12, 20, 'Bau pesing, tolong hilangkan', '1773135992_120.jpeg', 'Selesai', 'terimakasih atas aduannya', '2026-03-10 09:46:32'),
(6, 6, 'Uang hilang', '123456', 14, 22, 'uang aku di dahsboard hilang \r\n', NULL, 'Selesai', '', '2026-03-31 03:33:19'),
(7, 7, 'WC KOTOR', '123456', 13, 30, 'ada kotoran belum di siram', '1775439637_927.jpeg', 'Proses', 'terimakasih atas aduannya', '2026-04-06 01:40:37'),
(8, 8, 'WC  Pintu rusak', '123456', 12, 20, 'pintu nya rusak', NULL, 'Menunggu', NULL, '2026-04-06 04:45:30');

-- --------------------------------------------------------

--
-- Table structure for table `input_aspirasi`
--

CREATE TABLE `input_aspirasi` (
  `id_input` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_lokasi` int(11) DEFAULT NULL,
  `isi_aspirasi` text NOT NULL,
  `bukti_gambar` varchar(255) DEFAULT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `input_aspirasi`
--

INSERT INTO `input_aspirasi` (`id_input`, `judul`, `nis`, `id_kategori`, `id_lokasi`, `isi_aspirasi`, `bukti_gambar`, `tanggal_input`) VALUES
(4, 'AC RUSAK', '123456', 12, 26, 'panas banget di lab pplg, tolong di benerin acnya', '1773135863_709.png', '2026-03-10 09:44:23'),
(5, 'WC BAU', '654321', 12, 20, 'Bau pesing, tolong hilangkan', '1773135992_120.jpeg', '2026-03-10 09:46:32'),
(6, 'Uang hilang', '123456', 14, 22, 'uang aku di dahsboard hilang \r\n', NULL, '2026-03-31 03:33:19'),
(7, 'WC KOTOR', '123456', 13, 30, 'ada kotoran belum di siram', '1775439637_927.jpeg', '2026-04-06 01:40:37'),
(8, 'WC  Pintu rusak', '123456', 12, 20, 'pintu nya rusak', NULL, '2026-04-06 04:45:30');

--
-- Triggers `input_aspirasi`
--
DELIMITER $$
CREATE TRIGGER `after_insert_input_aspirasi` AFTER INSERT ON `input_aspirasi` FOR EACH ROW BEGIN
    INSERT INTO aspirasi (
        id_input,
        nis,
        id_kategori,
        id_lokasi,
        judul,
        isi_aspirasi,
        bukti_gambar,
        status,
        created_at
    )
    VALUES (
        NEW.id_input,
        NEW.nis,
        NEW.id_kategori,
        NEW.id_lokasi,
        NEW.judul,
        NEW.isi_aspirasi,
        NEW.bukti_gambar,
        'Menunggu',
        NOW()
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(12, 'Fasilitas Sekolah'),
(13, 'Kebersihan & Lingkungan'),
(14, 'Keamanan Sekolah'),
(15, 'Kegiatan & Organisasi'),
(16, 'Pembelajaran'),
(17, 'Teknologi & Sistem');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id_lokasi` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_lokasi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id_lokasi`, `id_kategori`, `nama_lokasi`) VALUES
(13, 12, 'Kelas 12-PPLG'),
(14, 12, 'Kelas 12-BC'),
(15, 12, 'Kelas 11-PPLG'),
(16, 12, 'Kelas 11-BC'),
(17, 12, 'Kelas 10-PPLG'),
(18, 12, 'Kelas 10-BC_1'),
(19, 12, 'Kelas 10-BC_2'),
(20, 12, 'WC Laki-laki'),
(21, 12, 'WC Perempuan'),
(22, 14, 'Area Parkir'),
(23, 13, 'Kantin'),
(24, 13, 'Lapangan'),
(25, 13, 'Masjid'),
(26, 12, 'Lab PPLG'),
(27, 12, 'Lab BC'),
(28, 17, 'Lab PPLG'),
(29, 17, 'Lab BC'),
(30, 13, 'WC Laki-laki'),
(31, 13, 'WC Perempuan');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `nis` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `nama`, `kelas`, `password`, `created_at`) VALUES
('123456', 'Muhammad Rifqi', 'XII PPLG', '$2y$10$b53w3d2KpnmeWK0Gw0fDPudXCGQyC8czdOWlHlLm1e36mXzZGe9yq', '2026-02-27 01:01:48'),
('456789', 'Taufiq Rahman Hakim', 'XII PPLG', '$2y$10$GyNI/I1uwBVAbbS80fDxeeopgQrgUVi4UMymlEFpucyMdsozpjIPK', '2026-04-06 01:42:20'),
('654321', 'Muhammad Ilham', 'XII PPLG', '$2y$10$zoHj8Xq1XvYROiFjgq16i.Usjl1cYZxFFKRNo1quVQzQAuGzhNKwW', '2026-03-10 09:45:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id_aspirasi`),
  ADD KEY `id_input` (`id_input`),
  ADD KEY `nis` (`nis`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_lokasi` (`id_lokasi`);

--
-- Indexes for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `nis` (`nis`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_lokasi` (`id_lokasi`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id_lokasi`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id_aspirasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  MODIFY `id_input` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD CONSTRAINT `aspirasi_ibfk_1` FOREIGN KEY (`id_input`) REFERENCES `input_aspirasi` (`id_input`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `aspirasi_ibfk_2` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `aspirasi_ibfk_3` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `aspirasi_ibfk_4` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id_lokasi`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  ADD CONSTRAINT `input_aspirasi_ibfk_1` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `input_aspirasi_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `input_aspirasi_ibfk_3` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id_lokasi`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD CONSTRAINT `lokasi_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
