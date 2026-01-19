-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2025 at 02:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbservicechesnar_final_fk`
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
('001', 'joussef', 'somewhere', '081902373156', '63717128', '37382', 'rusdi', '081724951892'),
('002', 'ari', 'somewhere', '082910835368', '1881983', '38271', 'arifin', '085642912421'),
('003', 'Lina Titi Arumsari ', 'Bekasi Regency 1', '081299633031', '8889', '219812318', 'surya', '08792174312'),
('004', 'yb', 'somewhere', '08372192823', '72193238', '653827', 'uun', '0859478321'),
('005', 'Rizad', 'jl kemangi no 12', '086989348', '4231314', '34236465', 'ali', '087728192');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pkb`
--

CREATE TABLE `detail_pkb` (
  `no_pkb` varchar(50) NOT NULL,
  `id_pekerjaan_sparepart` int(11) NOT NULL,
  `total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pkb`
--

INSERT INTO `detail_pkb` (`no_pkb`, `id_pekerjaan_sparepart`, `total`) VALUES
('03D204SPA23000836', 1121, 3000),
('04D205SPA25000725', 1122, 40000),
('05D206SPA26000926', 1123, 350000),
('06D207SPA24000936', 1124, 120000),
('07D208SPA28000838', 1125, 200000);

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
  `tgl_bstkb` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`no_rangka`, `id_customer`, `no_mesin`, `tipe`, `warna`, `tahun`, `tgl_bstkb`) VALUES
('AKMD12205', '001', 'AWX1905', 'Jaguar', 'hijau', 2009, '2005-06-23'),
('KGBC53775', '004', 'XGC6424', 'bmw', 'putih', 2013, '2017-02-14'),
('MHKV03104', '003', 'DED1708', 'avanza', 'classic si', 2009, '2005-05-07'),
('MNO364721', '005', 'NDX1608', 'lamborgini', 'kuning', 2017, '0000-00-00'),
('UGDV13879', '002', 'FGF2706', 'merci', 'hitam', 2010, '2015-09-17');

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
('008', '04D205SPA25000725', 'glend'),
('009', '05D206SPA26000926', 'ucup'),
('010', '06D207SPA24000936', 'jamil'),
('011', '07D208SPA28000838', 'syahrul');

-- --------------------------------------------------------

--
-- Table structure for table `pekerjaan_sparepart`
--

CREATE TABLE `pekerjaan_sparepart` (
  `id_pekerjaan_sparepart` int(11) NOT NULL,
  `nama_pekerjaan_sparepart` char(20) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `keterangan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pekerjaan_sparepart`
--

INSERT INTO `pekerjaan_sparepart` (`id_pekerjaan_sparepart`, `nama_pekerjaan_sparepart`, `harga`, `keterangan`) VALUES
(1121, 'ngisi angin', 3000, 'pekerjaan'),
(1122, 'pengecekan rem', 40000, 'pekerjaan'),
(1123, 'spooring', 350000, 'pekerjaan'),
(1124, 'v belt ganti', 120000, 'sparepart'),
(1125, 'ganti oli', 200000, 'pekerjaan');

-- --------------------------------------------------------

--
-- Table structure for table `perintah_kerja`
--

CREATE TABLE `perintah_kerja` (
  `no_pkb` varchar(50) NOT NULL,
  `no_rangka` varchar(15) NOT NULL,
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

INSERT INTO `perintah_kerja` (`no_pkb`, `no_rangka`, `no_pss`, `tanggal`, `jam`, `metode_pembayaran`, `keluhan_pelanggan`, `kilometer`, `stnk`, `buku_srv`, `suku_cadang`, `biaya_jasa`, `total_estimasi_tagihan`, `nama_pembawa_kendaraan`, `telp_pembawa_kendaraan`) VALUES
('03D204SPA23000836', 'AKMD12205', 'D204-2023000836', '2025-06-25', '14:00', 'transfer', 'ban kurang angin', '5000', 'ada', 'tidak ada', '3000', 0, '3000', 'jousef', '0'),
('04D205SPA25000725', 'UGDV13879', 'D305-2024000937', '2025-03-06', '15:00', 'cash', 'brebet', '7000', 'ada', 'ada', '40000', 0, '40000', 'ari', ''),
('05D206SPA26000926', 'MHKV03104', 'D406-2025000848', '2025-03-15', '12:00', 'transfer', 'kaki-kaki bermasalah', '10000', 'ada', 'ada', '350000', 0, '350000', 'Lina Titi Arumsari', '0'),
('06D207SPA24000936', 'KGBC53775', 'D206-2026000781', '2025-06-17', '13:00', 'transfer', 'ganti v belt', '60000', 'ada', 'tidak ada', '120000', 0, '120000', 'yb', '0'),
('07D208SPA28000838', 'MNO364721', 'D506-2027000436', '2025-06-18', '14:00', 'cash', 'ganti oli', '4000', 'ada', 'ada', '200000', NULL, '200000', 'Rizad', NULL);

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
  ADD KEY `no_rangka` (`no_rangka`);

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
  ADD CONSTRAINT `kendaraan_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `pegawai_ibfk_1` FOREIGN KEY (`no_pkb`) REFERENCES `perintah_kerja` (`no_pkb`);

--
-- Constraints for table `perintah_kerja`
--
ALTER TABLE `perintah_kerja`
  ADD CONSTRAINT `perintah_kerja_ibfk_1` FOREIGN KEY (`no_rangka`) REFERENCES `kendaraan` (`no_rangka`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
