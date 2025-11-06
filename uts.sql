-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 01:08 PM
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
-- Database: `uts`
--

-- --------------------------------------------------------

--
-- Table structure for table `djual`
--

CREATE TABLE `djual` (
  `nonota` varchar(15) NOT NULL,
  `kodebarang` varchar(5) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hjual`
--

CREATE TABLE `hjual` (
  `nonota` varchar(15) NOT NULL,
  `tanggal` date NOT NULL,
  `kodepelanggan` varchar(5) NOT NULL,
  `total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbarang`
--

CREATE TABLE `tbarang` (
  `kodebarang` varchar(5) NOT NULL,
  `namabarang` varchar(20) NOT NULL,
  `stok` int(11) NOT NULL,
  `harga` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbarang`
--

INSERT INTO `tbarang` (`kodebarang`, `namabarang`, `stok`, `harga`) VALUES
('B-001', 'Sabun', 150, 10000),
('B-002', 'Shampo', 100, 7500),
('B-003', 'Pasta Gigi', 25, 8000);

-- --------------------------------------------------------

--
-- Table structure for table `tpelanggan`
--

CREATE TABLE `tpelanggan` (
  `kodepelanggan` varchar(5) NOT NULL,
  `namapelanggan` varchar(20) NOT NULL,
  `member` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tpelanggan`
--

INSERT INTO `tpelanggan` (`kodepelanggan`, `namapelanggan`, `member`) VALUES
('P-001', 'Deni', 'silver'),
('P-002', 'Bagus', 'gold'),
('P-003', 'Meri', 'gold'),
('P-004', 'Rani', 'silver'),
('P-005', 'Agus', 'platinum');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `djual`
--
ALTER TABLE `djual`
  ADD PRIMARY KEY (`nonota`,`kodebarang`),
  ADD KEY `fk_kodebarang` (`kodebarang`);

--
-- Indexes for table `hjual`
--
ALTER TABLE `hjual`
  ADD PRIMARY KEY (`nonota`),
  ADD KEY `fk_kodepelanggan` (`kodepelanggan`);

--
-- Indexes for table `tbarang`
--
ALTER TABLE `tbarang`
  ADD PRIMARY KEY (`kodebarang`);

--
-- Indexes for table `tpelanggan`
--
ALTER TABLE `tpelanggan`
  ADD PRIMARY KEY (`kodepelanggan`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `djual`
--
ALTER TABLE `djual`
  ADD CONSTRAINT `fk_kodebarang` FOREIGN KEY (`kodebarang`) REFERENCES `tbarang` (`kodebarang`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_nonota` FOREIGN KEY (`nonota`) REFERENCES `hjual` (`nonota`) ON UPDATE NO ACTION;

--
-- Constraints for table `hjual`
--
ALTER TABLE `hjual`
  ADD CONSTRAINT `fk_kodepelanggan` FOREIGN KEY (`kodepelanggan`) REFERENCES `tpelanggan` (`kodepelanggan`) ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
