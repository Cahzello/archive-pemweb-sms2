-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2025 at 06:48 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if7`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `KODE` varchar(4) NOT NULL,
  `NAMABARANG` varchar(20) NOT NULL,
  `HARGA` int(10) NOT NULL,
  `STOK` int(5) NOT NULL,
  `KODESPL` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`KODE`, `NAMABARANG`, `HARGA`, `STOK`, `KODESPL`) VALUES
('B001', 'PRINTER', 1000000, 3, 'SP003'),
('B002', 'LAPTOP', 5000000, 10, 'SP001'),
('B003', 'MONITOR', 2000000, 5, 'SP002'),
('B004', 'KEYBOARD', 150000, 20, 'SP003'),
('B005', 'MOUSE', 200000, 7, 'SP003'),
('B007', 'Memory', 250000, 20, 'SP002'),
('B008', 'HANDPHONE', 2000000, 256, 'SP001'),
('B009', 'MODEM 5G', 200000, 256, 'SP001'),
('B010', 'KULKAS', 15000000, 5, 'SP003'),
('B011', 'TV', 10000000, 5, 'SP001'),
('B012', 'KIPAS ANGIN', 120000, 20, 'SP002');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`KODE`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
