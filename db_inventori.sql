-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2025 at 08:08 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventori`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(80) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(20) NOT NULL,
  `biaya_pemesanan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `biaya_penyimpanan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `lead_time` int(11) NOT NULL DEFAULT 0,
  `safety_stock` int(11) NOT NULL DEFAULT 0,
  `reorder_point` int(11) NOT NULL DEFAULT 0,
  `eoq_qty` int(11) NOT NULL DEFAULT 0,
  `kelas_abc` char(1) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `kategori_id`, `stok`, `satuan`, `biaya_pemesanan`, `biaya_penyimpanan`, `lead_time`, `safety_stock`, `reorder_point`, `eoq_qty`, `kelas_abc`, `created_at`) VALUES
(1, '000001', 'Le Minerale', 2, 15, 'PCS', 15000.00, 10000.00, 5, 10, 10, 20, 'C', '2025-08-19 14:25:44'),
(2, '000003', 'Le Minerale', 2, -10, 'PCS', 50000.00, 20000.00, 7, 25, 20, 20, 'A', '2025-08-26 15:09:13');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id` int(11) NOT NULL,
  `no_keluar` varchar(25) NOT NULL,
  `tgl_keluar` date NOT NULL,
  `jam_keluar` time NOT NULL,
  `nama_customer` varchar(80) NOT NULL,
  `kode_petugas` varchar(80) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_keluar`
--

INSERT INTO `barang_keluar` (`id`, `no_keluar`, `tgl_keluar`, `jam_keluar`, `nama_customer`, `kode_petugas`, `created_at`) VALUES
(1, '00001', '2025-08-20', '16:03:00', 'kindi', '3', '2025-08-20 16:03:41'),
(2, '00002', '2025-08-26', '15:11:00', 'kindi', '3', '2025-08-26 15:11:41'),
(3, '00003', '2025-08-26', '15:13:00', 'kindi', '3', '2025-08-26 15:13:24');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id` int(11) NOT NULL,
  `no_terima` varchar(25) NOT NULL,
  `tgl_terima` date NOT NULL,
  `jam_terima` time NOT NULL,
  `kode_supplier` varchar(80) NOT NULL,
  `kode_petugas` varchar(80) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_masuk`
--

INSERT INTO `barang_masuk` (`id`, `no_terima`, `tgl_terima`, `jam_terima`, `kode_supplier`, `kode_petugas`, `created_at`) VALUES
(1, '000001', '2025-08-20', '00:00:00', '2', '', '2025-08-20 12:22:16'),
(2, '000002', '2025-08-20', '00:00:00', '2', '', '2025-08-20 12:24:02'),
(3, '000003', '2025-08-20', '00:00:00', '2', '3', '2025-08-20 13:37:52'),
(4, '000004', '2025-08-26', '00:00:00', '2', '3', '2025-08-26 15:11:06'),
(5, '000005', '2025-08-26', '00:00:00', '2', '3', '2025-08-26 15:12:52');

-- --------------------------------------------------------

--
-- Table structure for table `detail_barang_keluar`
--

CREATE TABLE `detail_barang_keluar` (
  `id` int(11) NOT NULL,
  `no_keluar` varchar(25) NOT NULL,
  `nama_barang` varchar(80) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_barang_keluar`
--

INSERT INTO `detail_barang_keluar` (`id`, `no_keluar`, `nama_barang`, `jumlah`, `satuan`) VALUES
(1, '00001', 'Le Minerale', 5, 'PCS'),
(2, '00002', 'Le Minerale', 40, 'PCS'),
(3, '00003', 'Le Minerale', 20, 'PCS');

-- --------------------------------------------------------

--
-- Table structure for table `detail_barang_masuk`
--

CREATE TABLE `detail_barang_masuk` (
  `id` int(11) NOT NULL,
  `no_terima` varchar(25) NOT NULL,
  `nama_barang` varchar(80) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eoq_calculation`
--

CREATE TABLE `eoq_calculation` (
  `id_eoq` int(11) NOT NULL,
  `barang_id` int(11) NOT NULL,
  `permintaan_tahunan` int(11) NOT NULL DEFAULT 0,
  `biaya_pemesanan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `biaya_penyimpanan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `lead_time` int(11) NOT NULL DEFAULT 0,
  `safety_stock` int(11) NOT NULL DEFAULT 0,
  `eoq` int(11) NOT NULL DEFAULT 0,
  `reorder_point` int(11) NOT NULL DEFAULT 0,
  `tanggal_hitung` datetime DEFAULT current_timestamp(),
  `total_biaya` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoq_calculation`
--

INSERT INTO `eoq_calculation` (`id_eoq`, `barang_id`, `permintaan_tahunan`, `biaya_pemesanan`, `biaya_penyimpanan`, `lead_time`, `safety_stock`, `eoq`, `reorder_point`, `tanggal_hitung`, `total_biaya`, `created_at`) VALUES
(1, 1, 100, 250000.00, 100000.00, 10, 10, 22, 13, '2025-08-20 22:15:01', 2236068.00, '2025-08-20 21:55:58'),
(2, 2, 100, 200000.00, 30000.00, 3, -5, 37, -4, '2025-08-26 10:14:07', 1095445.00, '2025-08-26 15:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama`, `deskripsi`, `created_at`) VALUES
(2, 'Air Mineral', 'Air siap minum', '2025-08-18 16:25:41');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `aksi` varchar(50) NOT NULL,
  `entitas` varchar(50) DEFAULT NULL,
  `entitas_id` varchar(50) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aksi`, `entitas`, `entitas_id`, `keterangan`, `created_at`) VALUES
(1, NULL, 'CREATE', 'kategori', NULL, 'Tambah kategori', '2025-08-14 15:04:32'),
(2, NULL, 'DELETE', 'kategori', '1', 'Hapus kategori', '2025-08-14 15:10:05'),
(3, NULL, 'CREATE', 'kategori', NULL, 'Tambah kategori', '2025-08-18 16:25:42'),
(4, NULL, 'CALCULATE', 'eoq', '1', 'Hitung EOQ', '2025-08-20 21:55:58'),
(5, NULL, 'CALCULATE', 'eoq', '2', 'Hitung EOQ', '2025-08-26 15:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','manager') NOT NULL,
  `nama_lengkap` varchar(80) NOT NULL,
  `email` varchar(80) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `username`, `password`, `role`, `nama_lengkap`, `email`, `created_at`) VALUES
(1, 'admin', 'admin', 'admin', 'Alkindi Syamsi', 'alkindi.syamsi2612@gmail.com', '2025-08-13 12:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `kode_petugas` int(11) NOT NULL,
  `nama_petugas` varchar(80) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`kode_petugas`, `nama_petugas`, `username`, `password`) VALUES
(2, 'tes001', 'petugas', 'petugas'),
(3, 'kinnn', 'kindi', 'kindi');

-- --------------------------------------------------------

--
-- Table structure for table `prediksi_demand`
--

CREATE TABLE `prediksi_demand` (
  `id_prediksi` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `periode` date NOT NULL,
  `permintaan_prediksi` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `kode_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(80) NOT NULL,
  `email` varchar(80) DEFAULT NULL,
  `telepon` varchar(12) NOT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`kode_supplier`, `nama_supplier`, `email`, `telepon`, `alamat`) VALUES
(2, 'test', 'tes123@gmail.com', '083187652431', 'testestse123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_kode_barang` (`kode_barang`),
  ADD KEY `idx_nama_barang` (`nama_barang`),
  ADD KEY `idx_barang_kategori` (`kategori_id`);

--
-- Indexes for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_no_keluar` (`no_keluar`);

--
-- Indexes for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_no_terima` (`no_terima`);

--
-- Indexes for table `detail_barang_keluar`
--
ALTER TABLE `detail_barang_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_barang_masuk`
--
ALTER TABLE `detail_barang_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eoq_calculation`
--
ALTER TABLE `eoq_calculation`
  ADD PRIMARY KEY (`id_eoq`),
  ADD KEY `idx_eoq_barang` (`barang_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`kode_petugas`);

--
-- Indexes for table `prediksi_demand`
--
ALTER TABLE `prediksi_demand`
  ADD PRIMARY KEY (`id_prediksi`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`kode_supplier`),
  ADD KEY `idx_nama_supplier` (`nama_supplier`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `detail_barang_keluar`
--
ALTER TABLE `detail_barang_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `detail_barang_masuk`
--
ALTER TABLE `detail_barang_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eoq_calculation`
--
ALTER TABLE `eoq_calculation`
  MODIFY `id_eoq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `kode_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `prediksi_demand`
--
ALTER TABLE `prediksi_demand`
  MODIFY `id_prediksi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `kode_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `eoq_calculation`
--
ALTER TABLE `eoq_calculation`
  ADD CONSTRAINT `fk_eoq_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `prediksi_demand`
--
ALTER TABLE `prediksi_demand`
  ADD CONSTRAINT `prediksi_demand_ibfk_1` FOREIGN KEY (`id`) REFERENCES `barang` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
