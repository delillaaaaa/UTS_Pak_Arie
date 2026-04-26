-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260329.4246b6d9a4
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 26, 2026 at 04:29 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_workshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `panitia`
--

CREATE TABLE `panitia` (
  `id_panitia` int NOT NULL,
  `nama_panitia` varchar(100) DEFAULT NULL,
  `kontak_panitia` varchar(50) DEFAULT NULL,
  `email_panitia` varchar(100) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `panitia`
--

INSERT INTO `panitia` (`id_panitia`, `nama_panitia`, `kontak_panitia`, `email_panitia`, `jabatan`) VALUES
(2, 'Dimas Prakoso', '082334455667', 'dimas.prakoso@gmail.com', 'Bendahara'),
(3, 'Salsa Nabila', '083445566778', 'salsa.nabila@gmail.com', 'Sekretaris'),
(4, 'Reza Maulana', '084556677889', 'reza.maulana@gmail.com', 'Divisi IT'),
(5, 'Nadia Putri', '085667788990', 'nadia.putri@gmail.com', 'Konsumsi');

-- --------------------------------------------------------

--
-- Table structure for table `panitia_workshop`
--

CREATE TABLE `panitia_workshop` (
  `id_panitia` int NOT NULL,
  `id_workshop` int NOT NULL,
  `jabatan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `panitia_workshop`
--

INSERT INTO `panitia_workshop` (`id_panitia`, `id_workshop`, `jabatan`) VALUES
(2, 1, 'Bendahara'),
(3, 2, 'Sekretaris'),
(4, 2, 'IT Support'),
(5, 3, 'Konsumsi');

-- --------------------------------------------------------

--
-- Table structure for table `peserta`
--

CREATE TABLE `peserta` (
  `id_peserta` int NOT NULL,
  `nama_peserta` varchar(100) DEFAULT NULL,
  `kontak_peserta` varchar(50) DEFAULT NULL,
  `email_peserta` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peserta`
--

INSERT INTO `peserta` (`id_peserta`, `nama_peserta`, `kontak_peserta`, `email_peserta`) VALUES
(1, 'Gilang Ramadhan', '081111111111', 'gilang.ramadhan@gmail.com'),
(2, 'Hani Fauziah', '081222222222', 'hani.fauziah@gmail.com'),
(3, 'Iqbal Maulana', '081333333333', 'iqbal.maulana@gmail.com'),
(4, 'Jihan Safitri', '081444444444', 'jihan.safitri@gmail.com'),
(5, 'Kevin Saputra', '081555555555', 'kevin.saputra@gmail.com'),
(6, 'Laila Nur Azizah', '081666666666', 'laila.azizah@gmail.com'),
(7, 'M Rizky Pratama', '081777777777', 'rizky.pratama@gmail.com'),
(8, 'Nanda Permata', '081888888888', 'nanda.permata@gmail.com'),
(9, 'Oka Wijaya', '081999999999', 'oka.wijaya@gmail.com'),
(10, 'Putri Amelia', '082111111111', 'putri.amelia@gmail.com'),
(11, 'Qori Rahmawati', '082222222222', 'qori.rahmawati@gmail.com'),
(12, 'Rafi Hidayat', '082333333333', 'rafi.hidayat@gmail.com'),
(13, 'Siti Aisyah', '082444444444', 'siti.aisyah@gmail.com'),
(14, 'Taufik Akbar', '082555555555', 'taufik.akbar@gmail.com'),
(15, 'Vina Oktavia', '082666666666', 'vina.oktavia@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `peserta_workshop`
--

CREATE TABLE `peserta_workshop` (
  `id_peserta` int NOT NULL,
  `id_workshop` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peserta_workshop`
--

INSERT INTO `peserta_workshop` (`id_peserta`, `id_workshop`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(7, 3),
(11, 3),
(12, 3),
(13, 3),
(14, 3),
(15, 3);

-- --------------------------------------------------------

--
-- Table structure for table `workshop`
--

CREATE TABLE `workshop` (
  `id_workshop` int NOT NULL,
  `judul_workshop` varchar(100) DEFAULT NULL,
  `tanggal_workshop` date DEFAULT NULL,
  `tempat_workshop` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `workshop`
--

INSERT INTO `workshop` (`id_workshop`, `judul_workshop`, `tanggal_workshop`, `tempat_workshop`) VALUES
(1, 'UI/UX Design Fundamentals', '2026-05-10', 'Lab Komputer A'),
(2, 'Mobile Legends Strategy Class', '2026-05-12', 'Aula Kampus'),
(3, 'Digital Marketing Basics', '2026-05-15', 'Ruang Seminar 1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `panitia`
--
ALTER TABLE `panitia`
  ADD PRIMARY KEY (`id_panitia`);

--
-- Indexes for table `panitia_workshop`
--
ALTER TABLE `panitia_workshop`
  ADD PRIMARY KEY (`id_panitia`,`id_workshop`),
  ADD KEY `id_workshop` (`id_workshop`);

--
-- Indexes for table `peserta`
--
ALTER TABLE `peserta`
  ADD PRIMARY KEY (`id_peserta`);

--
-- Indexes for table `peserta_workshop`
--
ALTER TABLE `peserta_workshop`
  ADD PRIMARY KEY (`id_peserta`,`id_workshop`),
  ADD KEY `id_workshop` (`id_workshop`);

--
-- Indexes for table `workshop`
--
ALTER TABLE `workshop`
  ADD PRIMARY KEY (`id_workshop`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `panitia`
--
ALTER TABLE `panitia`
  MODIFY `id_panitia` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `peserta`
--
ALTER TABLE `peserta`
  MODIFY `id_peserta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `workshop`
--
ALTER TABLE `workshop`
  MODIFY `id_workshop` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `panitia_workshop`
--
ALTER TABLE `panitia_workshop`
  ADD CONSTRAINT `panitia_workshop_ibfk_1` FOREIGN KEY (`id_panitia`) REFERENCES `panitia` (`id_panitia`) ON DELETE CASCADE,
  ADD CONSTRAINT `panitia_workshop_ibfk_2` FOREIGN KEY (`id_workshop`) REFERENCES `workshop` (`id_workshop`) ON DELETE CASCADE;

--
-- Constraints for table `peserta_workshop`
--
ALTER TABLE `peserta_workshop`
  ADD CONSTRAINT `peserta_workshop_ibfk_1` FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`) ON DELETE CASCADE,
  ADD CONSTRAINT `peserta_workshop_ibfk_2` FOREIGN KEY (`id_workshop`) REFERENCES `workshop` (`id_workshop`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
