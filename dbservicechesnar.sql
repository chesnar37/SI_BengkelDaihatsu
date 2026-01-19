-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2025 at 05:29 AM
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
-- Database: `dbservicechesnar`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id_customer` varchar(20) NOT NULL,
  `nama` varchar(20) DEFAULT NULL,
  `alamat` varchar(20) DEFAULT NULL,
  `no_telepon` varchar(12) DEFAULT NULL,
  `kode_pelanggan` varchar(20) DEFAULT NULL,
  `no_astraworld` varchar(30) DEFAULT NULL,
  `pihak_yangdapat_dihubungi` varchar(15) DEFAULT NULL,
  `telp_yangdapat_dihubungi` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id_customer`, `nama`, `alamat`, `no_telepon`, `kode_pelanggan`, `no_astraworld`, `pihak_yangdapat_dihubungi`, `telp_yangdapat_dihubungi`) VALUES
('19254467', 'Lina Titi Arumsari ', 'Bekasi Regency 1', '081299633031', '886789', '', '0011', ' 0121');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pkb`
--

CREATE TABLE `detail_pkb` (
  `no_pkb` varchar(50) NOT NULL,
  `id_pekerjaan_sparepart` varchar(20) DEFAULT NULL,
  `subtotal` int(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pkb`
--

INSERT INTO `detail_pkb` (`no_pkb`, `id_pekerjaan_sparepart`, `subtotal`) VALUES
('D204SPA23000836', '7789', 0);

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `no_rangka` varchar(15) NOT NULL,
  `id_customer` varchar(20) NOT NULL,
  `no_mesin` varchar(15) DEFAULT NULL,
  `tipe` char(10) DEFAULT NULL,
  `warna` char(10) DEFAULT NULL,
  `tahun` int(10) DEFAULT NULL,
  `tgl_bstkb` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`no_rangka`, `id_customer`, `no_mesin`, `tipe`, `warna`, `tahun`, `tgl_bstkb`) VALUES
('MHKV03104', '19254467', 'DED1708', 'avanza', 'classic si', 2009, '06-05-2009');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` varchar(20) NOT NULL,
  `no_pkb` varchar(50) NOT NULL,
  `Nama_pegawai` char(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `no_pkb`, `Nama_pegawai`) VALUES
('007', '03D204SPA23000836', 'Sanggra Ferdiana'),
('008', '', 'glend'),
('009', 'D204SPA23000836', 'saya');

-- --------------------------------------------------------

--
-- Table structure for table `pekerjaan_sparepart`
--

CREATE TABLE `pekerjaan_sparepart` (
  `id_pekerjaan_sparepart` varchar(20) NOT NULL,
  `nama_pekerjaan_sparepart` char(20) DEFAULT NULL,
  `harga` varchar(50) DEFAULT NULL,
  `keterangan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pekerjaan_sparepart`
--

INSERT INTO `pekerjaan_sparepart` (`id_pekerjaan_sparepart`, `nama_pekerjaan_sparepart`, `harga`, `keterangan`) VALUES
('1123', 'ngisi angin', '3000', 'pekerjaan'),
('7789', 'pengecekan rem', '114.125', 'pekerjaan'),
('7790', 'spooring', '350.750', 'pekerjaan'),
('7791', 'v belt ganti', '76.579', 'sparepart');

-- --------------------------------------------------------

--
-- Table structure for table `perintah_kerja`
--

CREATE TABLE `perintah_kerja` (
  `no_pkb` varchar(50) NOT NULL,
  `no_rangka` varchar(15) NOT NULL,
  `id_pekerjaan_sparepart` varchar(20) NOT NULL,
  `no_pss` varchar(50) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam` varchar(10) DEFAULT NULL,
  `metode_pembayaran` char(30) DEFAULT NULL,
  `keluhan_pelanggan` char(100) DEFAULT NULL,
  `kilometer` varchar(20) DEFAULT NULL,
  `stnk` varchar(20) DEFAULT NULL,
  `buku_srv` varchar(20) DEFAULT NULL,
  `suku_cadang` varchar(50) DEFAULT NULL,
  `biaya_jasa` int(10) DEFAULT NULL,
  `total_estimasi_tagihan` varchar(100) DEFAULT NULL,
  `nama_pembawa_kendaraan` char(50) DEFAULT NULL,
  `telp_pembawa_kendaraan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perintah_kerja`
--

INSERT INTO `perintah_kerja` (`no_pkb`, `no_rangka`, `id_pekerjaan_sparepart`, `no_pss`, `tanggal`, `jam`, `metode_pembayaran`, `keluhan_pelanggan`, `kilometer`, `stnk`, `buku_srv`, `suku_cadang`, `biaya_jasa`, `total_estimasi_tagihan`, `nama_pembawa_kendaraan`, `telp_pembawa_kendaraan`) VALUES
('', 'MHKV03104', '7790', 'D204-2023000836', '0000-00-00', '', 'cash', 'cek rem 4 roda', '', '', '', '', 0, '', '', '0'),
('01D204SPA23000836', 'MHKV03104', '7791', 'D204-2023000836', '0000-00-00', '', 'cash', 'pakai BC', '', '', '', '', 0, '', '', '0'),
('02D204SPA23000836', 'MHKV03104', '7791', 'D204-2023000836', '0000-00-00', '', 'transfer', 'kuras air aki', '', '', '', '', 0, '', '', '0'),
('03D204SPA23000836', 'MHKV03104', '7791', 'D204-2023000836', '0000-00-00', '', 'transfer', 'ganti ban 4 roda', '', '', '', '', 0, '', '', '0'),
('177725', 'MHKV03104', '7789', '192', '2025-03-06', '23:00', 'cash', 'brebet', '5000', 'ada', 'ada', '8000', 900, '890', 'listi', '918391'),
('4555', 'MHKV03104', '7789', '5555', '2025-03-15', '', 'transfer', '', '', '', '', '', 0, '', '', '0'),
('D204SPA23000836', 'MHKV03104', '7789', 'D204-2023000836', '0000-00-00', '', 'transfer', 'ganti oli gardan', '', '', '', '5.780.000', 0, '6.103.168', 'Lina Titi Arumsari PRA', '0');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indexes for table `detail_pkb`
--
ALTER TABLE `detail_pkb`
  ADD KEY `no_pkb` (`no_pkb`),
  ADD KEY `id_pekerjaan_sparepart` (`id_pekerjaan_sparepart`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`no_rangka`),
  ADD KEY `id_customer` (`id_customer`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`),
  ADD KEY `no_pkb` (`no_pkb`);

--
-- Indexes for table `pekerjaan_sparepart`
--
ALTER TABLE `pekerjaan_sparepart`
  ADD PRIMARY KEY (`id_pekerjaan_sparepart`);

--
-- Indexes for table `perintah_kerja`
--
ALTER TABLE `perintah_kerja`
  ADD PRIMARY KEY (`no_pkb`),
  ADD KEY `no_rangka` (`no_rangka`),
  ADD KEY `id_pekerjaan_sparepart` (`id_pekerjaan_sparepart`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pkb`
--
ALTER TABLE `detail_pkb`
  ADD CONSTRAINT `detail_pkb_ibfk_1` FOREIGN KEY (`no_pkb`) REFERENCES `perintah_kerja` (`no_pkb`),
  ADD CONSTRAINT `detail_pkb_ibfk_2` FOREIGN KEY (`id_pekerjaan_sparepart`) REFERENCES `pekerjaan_sparepart` (`id_pekerjaan_sparepart`);

--
-- Constraints for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `kendaraan_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`);

--
-- Constraints for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `pegawai_ibfk_1` FOREIGN KEY (`no_pkb`) REFERENCES `perintah_kerja` (`no_pkb`);

--
-- Constraints for table `perintah_kerja`
--
ALTER TABLE `perintah_kerja`
  ADD CONSTRAINT `perintah_kerja_ibfk_1` FOREIGN KEY (`no_rangka`) REFERENCES `kendaraan` (`no_rangka`),
  ADD CONSTRAINT `perintah_kerja_ibfk_2` FOREIGN KEY (`id_pekerjaan_sparepart`) REFERENCES `pekerjaan_sparepart` (`id_pekerjaan_sparepart`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
