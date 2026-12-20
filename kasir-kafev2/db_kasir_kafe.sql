-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 10:10 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kasir_kafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun_internal`
--

CREATE TABLE `akun_internal` (
  `id_akun` bigint UNSIGNED NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('PEMILIK','KASIR') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `akun_internal`
--

INSERT INTO `akun_internal` (`id_akun`, `username`, `email`, `password_hash`, `role`, `status_aktif`, `created_at`) VALUES
(1, 'pemilik', 'pemilik@kafe.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'PEMILIK', 1, '2026-12-03 12:57:27'),
(2, 'kasir_pagi', 'kasir.pagi@cafe.com', '$2y$10$jd8OoHTaYKrOCQSM8KLMvOUpBcs8rQKLPeZ3cvpi9OYK2fmPWiOmu', 'KASIR', 1, '2026-12-03 13:47:55');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` bigint UNSIGNED NOT NULL,
  `id_pesanan` bigint UNSIGNED NOT NULL,
  `id_menu` int UNSIGNED NOT NULL,
  `nama_menu_snapshot` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_satuan_snapshot` decimal(12,2) NOT NULL,
  `jumlah` int NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_menu`, `nama_menu_snapshot`, `harga_satuan_snapshot`, `jumlah`, `subtotal`) VALUES
(1, 1, 1, 'Es Kopi Susu Gula Aren', '22000.00', 2, '44000.00'),
(2, 2, 1, 'Es Kopi Susu Gula Aren', '22000.00', 3, '66000.00'),
(3, 3, 1, 'Es Kopi Susu Gula Aren', '22000.00', 1, '22000.00'),
(4, 4, 1, 'Es Kopi Susu Gula Aren', '22000.00', 4, '88000.00');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int UNSIGNED NOT NULL,
  `nama_kategori` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `status_aktif`) VALUES
(1, 'Kopi & Espresso', 1),
(2, 'Non-Kopi', 1),
(3, 'Makanan & Camilan', 1);

-- --------------------------------------------------------

--
-- Table structure for table `log_menu_stok`
--

CREATE TABLE `log_menu_stok` (
  `id_log` bigint UNSIGNED NOT NULL,
  `id_menu` int UNSIGNED NOT NULL,
  `diubah_oleh_akun` bigint UNSIGNED NOT NULL,
  `jenis_perubahan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_sebelum` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_sesudah` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu_perubahan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_menu_stok`
--

INSERT INTO `log_menu_stok` (`id_log`, `id_menu`, `diubah_oleh_akun`, `jenis_perubahan`, `nilai_sebelum`, `nilai_sesudah`, `waktu_perubahan`) VALUES
(1, 1, 2, 'TAMBAH_MENU', '-', 'Menu \'Es Kopi Susu Gula Aren\' (Harga: 22000, Stok: 20)', '2026-12-03 13:53:30');

-- --------------------------------------------------------

--
-- Table structure for table `meja`
--

CREATE TABLE `meja` (
  `id_meja` int UNSIGNED NOT NULL,
  `kode_meja` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_meja` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meja`
--

INSERT INTO `meja` (`id_meja`, `kode_meja`, `nomor_meja`, `qr_token`, `status_aktif`) VALUES
(1, 'MJ-01', 'Meja 01', 'QR-TOKEN-MEJA-01-SECURE', 1),
(2, 'MJ-02', 'Meja 02', 'QR-TOKEN-MEJA-02-SECURE', 1);

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int UNSIGNED NOT NULL,
  `id_kategori` int UNSIGNED NOT NULL,
  `kode_menu` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_menu` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto_menu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `pakai_stok_kuantitas` tinyint(1) NOT NULL DEFAULT '0',
  `stok_kuantitas` int NOT NULL DEFAULT '0',
  `batas_minimum_stok` int NOT NULL DEFAULT '5',
  `status_tersedia` tinyint(1) NOT NULL DEFAULT '1',
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `id_kategori`, `kode_menu`, `nama_menu`, `deskripsi`, `foto_menu`, `harga`, `pakai_stok_kuantitas`, `stok_kuantitas`, `batas_minimum_stok`, `status_tersedia`, `status_aktif`, `updated_by`, `updated_at`) VALUES
(1, 1, 'MNU-01', 'Es Kopi Susu Gula Aren', 'house blend espresso,dengan gula aren asli', NULL, '22000.00', 1, 10, 5, 1, 1, 2, '2026-12-08 16:35:48');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` bigint UNSIGNED NOT NULL,
  `id_pesanan` bigint UNSIGNED NOT NULL,
  `metode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'QRIS',
  `referensi_qris` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `status_pembayaran` enum('MENUNGGU_PEMBAYARAN','BERHASIL','GAGAL','KEDALUWARSA') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN',
  `waktu_bayar` datetime DEFAULT NULL,
  `waktu_kedaluwarsa` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `metode`, `referensi_qris`, `nominal`, `status_pembayaran`, `waktu_bayar`, `waktu_kedaluwarsa`) VALUES
(1, 1, 'QRIS', 'QRIS-20261203135418-75379B', '44000.00', 'BERHASIL', '2026-12-03 13:54:40', '2026-12-03 14:09:18'),
(2, 2, 'QRIS', 'QRIS-20261207142328-6C8BA7', '66000.00', 'BERHASIL', '2026-12-07 14:23:42', '2026-12-07 14:38:28'),
(3, 3, 'QRIS', 'QRIS-20261207144757-7B25DA', '22000.00', 'BERHASIL', '2026-12-07 14:48:14', '2026-12-07 15:02:57'),
(4, 4, 'QRIS', 'QRIS-20261208163540-69AA9D', '88000.00', 'BERHASIL', '2026-12-08 16:35:48', '2026-12-08 16:50:40');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` bigint UNSIGNED NOT NULL,
  `kode_pesanan` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_meja` int UNSIGNED NOT NULL,
  `nama_pemesan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status_pesanan` enum('MENUNGGU_PEMBAYARAN','MENUNGGU_DIPROSES','DIPROSES','SIAP','SELESAI','DIBATALKAN') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN',
  `waktu_pesan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `waktu_selesai` datetime DEFAULT NULL,
  `catatan_batal` text COLLATE utf8mb4_unicode_ci
) ;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `kode_pesanan`, `id_meja`, `nama_pemesan`, `total_harga`, `status_pesanan`, `waktu_pesan`, `waktu_selesai`, `catatan_batal`) VALUES
(1, 'ORD-20261203-A3DE2', 1, 'Jaul', '44000.00', 'SELESAI', '2026-12-03 13:54:18', '2026-12-03 13:55:40', NULL),
(2, 'ORD-20261207-ED24C', 2, 'G', '66000.00', 'SELESAI', '2026-12-07 14:23:28', '2026-12-07 14:26:22', NULL),
(3, 'ORD-20261207-9077C', 2, 'a', '22000.00', 'MENUNGGU_DIPROSES', '2026-12-07 14:47:57', NULL, NULL),
(4, 'ORD-20261208-6DFA7', 2, 'Akmal', '88000.00', 'MENUNGGU_DIPROSES', '2026-12-08 16:35:40', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status_pesanan`
--

CREATE TABLE `riwayat_status_pesanan` (
  `id_riwayat_status` bigint UNSIGNED NOT NULL,
  `id_pesanan` bigint UNSIGNED NOT NULL,
  `status_sebelumnya` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_baru` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diubah_oleh_akun` bigint UNSIGNED DEFAULT NULL,
  `waktu_perubahan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_status_pesanan`
--

INSERT INTO `riwayat_status_pesanan` (`id_riwayat_status`, `id_pesanan`, `status_sebelumnya`, `status_baru`, `diubah_oleh_akun`, `waktu_perubahan`, `keterangan`) VALUES
(1, 1, NULL, 'MENUNGGU_PEMBAYARAN', NULL, '2026-12-03 13:54:18', 'Pesanan dibuat melalui QR Meja Meja 01'),
(2, 1, 'MENUNGGU_PEMBAYARAN', 'MENUNGGU_DIPROSES', NULL, '2026-12-03 13:54:40', 'Pembayaran QRIS terverifikasi (QRIS-20261203135418-75379B)'),
(3, 1, 'MENUNGGU_DIPROSES', 'DIPROSES', 2, '2026-12-03 13:54:50', 'Diperbarui menjadi DIPROSES oleh kasir_pagi'),
(4, 1, 'DIPROSES', 'SIAP', 2, '2026-12-03 13:55:32', 'Diperbarui menjadi SIAP oleh kasir_pagi'),
(5, 1, 'SIAP', 'SELESAI', 2, '2026-12-03 13:55:40', 'Diperbarui menjadi SELESAI oleh kasir_pagi'),
(6, 2, NULL, 'MENUNGGU_PEMBAYARAN', NULL, '2026-12-07 14:23:28', 'Pesanan dibuat melalui QR Meja Meja 02'),
(7, 2, 'MENUNGGU_PEMBAYARAN', 'MENUNGGU_DIPROSES', NULL, '2026-12-07 14:23:42', 'Pembayaran QRIS terverifikasi (QRIS-20261207142328-6C8BA7)'),
(8, 2, 'MENUNGGU_DIPROSES', 'DIPROSES', 2, '2026-12-07 14:26:10', 'Diperbarui menjadi DIPROSES oleh kasir_pagi'),
(9, 2, 'DIPROSES', 'SIAP', 2, '2026-12-07 14:26:14', 'Diperbarui menjadi SIAP oleh kasir_pagi'),
(10, 2, 'SIAP', 'SELESAI', 2, '2026-12-07 14:26:22', 'Diperbarui menjadi SELESAI oleh kasir_pagi'),
(11, 3, NULL, 'MENUNGGU_PEMBAYARAN', NULL, '2026-12-07 14:47:57', 'Pesanan dibuat melalui QR Meja Meja 02'),
(12, 3, 'MENUNGGU_PEMBAYARAN', 'MENUNGGU_DIPROSES', NULL, '2026-12-07 14:48:14', 'Pembayaran QRIS terverifikasi (QRIS-20261207144757-7B25DA)'),
(13, 4, NULL, 'MENUNGGU_PEMBAYARAN', NULL, '2026-12-08 16:35:40', 'Pesanan dibuat melalui QR Meja Meja 02'),
(14, 4, 'MENUNGGU_PEMBAYARAN', 'MENUNGGU_DIPROSES', NULL, '2026-12-08 16:35:48', 'Pembayaran QRIS terverifikasi (QRIS-20261208163540-69AA9D)');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun_internal`
--
ALTER TABLE `akun_internal`
  ADD PRIMARY KEY (`id_akun`),
  ADD UNIQUE KEY `uq_akun_username` (`username`),
  ADD UNIQUE KEY `uq_akun_email` (`email`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_pesanan` (`id_pesanan`),
  ADD KEY `fk_detail_menu` (`id_menu`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `log_menu_stok`
--
ALTER TABLE `log_menu_stok`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `fk_log_menu` (`id_menu`),
  ADD KEY `fk_log_akun` (`diubah_oleh_akun`);

--
-- Indexes for table `meja`
--
ALTER TABLE `meja`
  ADD PRIMARY KEY (`id_meja`),
  ADD UNIQUE KEY `uq_meja_kode` (`kode_meja`),
  ADD UNIQUE KEY `uq_meja_qr_token` (`qr_token`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`),
  ADD UNIQUE KEY `uq_menu_kode` (`kode_menu`),
  ADD KEY `fk_menu_updated_by` (`updated_by`),
  ADD KEY `idx_menu_kategori_aktif` (`id_kategori`,`status_aktif`,`status_tersedia`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `uq_pembayaran_pesanan` (`id_pesanan`),
  ADD KEY `idx_pembayaran_status` (`status_pembayaran`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD UNIQUE KEY `uq_pesanan_kode` (`kode_pesanan`),
  ADD KEY `fk_pesanan_meja` (`id_meja`),
  ADD KEY `idx_pesanan_waktu` (`waktu_pesan`),
  ADD KEY `idx_pesanan_status` (`status_pesanan`);

--
-- Indexes for table `riwayat_status_pesanan`
--
ALTER TABLE `riwayat_status_pesanan`
  ADD PRIMARY KEY (`id_riwayat_status`),
  ADD KEY `fk_riwayat_pesanan` (`id_pesanan`),
  ADD KEY `fk_riwayat_akun` (`diubah_oleh_akun`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun_internal`
--
ALTER TABLE `akun_internal`
  MODIFY `id_akun` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `log_menu_stok`
--
ALTER TABLE `log_menu_stok`
  MODIFY `id_log` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `meja`
--
ALTER TABLE `meja`
  MODIFY `id_meja` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_status_pesanan`
--
ALTER TABLE `riwayat_status_pesanan`
  MODIFY `id_riwayat_status` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_menu` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `log_menu_stok`
--
ALTER TABLE `log_menu_stok`
  ADD CONSTRAINT `fk_log_akun` FOREIGN KEY (`diubah_oleh_akun`) REFERENCES `akun_internal` (`id_akun`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_log_menu` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `fk_menu_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_menu_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `akun_internal` (`id_akun`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_meja` FOREIGN KEY (`id_meja`) REFERENCES `meja` (`id_meja`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `riwayat_status_pesanan`
--
ALTER TABLE `riwayat_status_pesanan`
  ADD CONSTRAINT `fk_riwayat_akun` FOREIGN KEY (`diubah_oleh_akun`) REFERENCES `akun_internal` (`id_akun`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_riwayat_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
