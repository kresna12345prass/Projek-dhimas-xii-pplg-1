-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2025 at 04:25 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ppdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT 'img/default.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `nama`, `deskripsi`, `foto`, `created_at`) VALUES
(1, 'Laboratorium Komputer', 'Dilengkapi komputer berstandar industri untuk praktik jurusan RPL.', 'img/Lab Kom.jpg', '2025-11-23 05:28:59'),
(2, 'Ruang CCTV', 'Dilengkapi kamera CCTV untuk memantau pembelajaran.', 'img/Ruang CCTV.jpg', '2025-11-23 05:28:59'),
(3, 'Lab Gambar', 'Ruang gambar untuk jurusan DKV dan Animasi.', 'img/Lab Gambar.jpg', '2025-11-23 05:28:59'),
(4, 'Perpustakaan', 'Menyediakan ratusan koleksi buku fisik untuk menunjang literasi siswa.', 'img/Perpus.jpg', '2025-11-23 05:28:59'),
(5, 'Ruang BK', 'Tempat konseling siswa untuk bimbingan dan solusi masalah.', 'img/Ruang Bk.jpg', '2025-11-23 05:28:59'),
(6, 'Ruang Maintenance', 'Tempat perbaikan perangkat keras dan jaringan komputer.', 'img/Lab Maintance.jpg', '2025-11-23 05:28:59');

-- --------------------------------------------------------

--
-- Table structure for table `gelombang`
--

CREATE TABLE `gelombang` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tahun` int(11) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `biaya_daftar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gelombang`
--

INSERT INTO `gelombang` (`id`, `nama`, `tahun`, `tgl_mulai`, `tgl_selesai`, `biaya_daftar`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Gelombang 1', 2025, '2025-01-01', '2025-02-15', 250000.00, 1, '2025-11-17 09:59:26', '2025-11-24 19:39:39'),
(2, 'Gelombang 2', 2025, '2025-02-16', '2025-03-31', 300000.00, 1, '2025-11-17 09:59:26', '2025-11-19 18:48:48');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kuota` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id`, `kode`, `nama`, `kuota`, `created_at`, `updated_at`) VALUES
(1, 'PPLG', 'Pengembangan Perangkat Lunak dan Gim', 80, '2025-11-17 09:59:25', '2025-11-17 09:59:25'),
(2, 'DKV', 'Desain Komunikasi Visual', 60, '2025-11-17 09:59:25', '2025-11-24 19:39:18'),
(3, 'AKT', 'Akuntansi', 50, '2025-11-17 09:59:25', '2025-11-24 19:38:52'),
(4, 'ANM', 'Animasi', 45, '2025-11-17 09:59:25', '2025-11-24 19:39:03'),
(5, 'BDP', 'Bisnis Daring dan Pemasaran', 40, '2025-11-17 09:59:25', '2025-11-24 19:39:11');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `aksi` varchar(150) NOT NULL,
  `objek` varchar(150) DEFAULT NULL,
  `objek_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`objek_data`)),
  `waktu` datetime DEFAULT current_timestamp(),
  `ip` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `pendaftar_id` int(11) NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `bukti_bayar` varchar(255) NOT NULL,
  `metode` varchar(50) DEFAULT 'Transfer Bank',
  `status` enum('PENDING','DITERIMA','DITOLAK') DEFAULT 'PENDING',
  `tanggal_bayar` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `pendaftar_id`, `jumlah`, `bukti_bayar`, `metode`, `status`, `tanggal_bayar`, `created_at`) VALUES
(1, 14, 50000.00, 'PAY_REG-20251125630_1764060151.jpg', 'Transfer Bank', 'DITERIMA', '2025-11-25 15:42:31', '2025-11-25 15:42:31'),
(2, 15, 250000.00, 'BUKTI_REG-20251125185_1764060777.jpg', 'Transfer Bank', 'DITERIMA', '2025-11-25 15:52:57', '2025-11-25 15:52:57'),
(3, 16, 250000.00, 'BUKTI_REG-20251125373_1764061427.jpg', 'Transfer Bank', 'DITERIMA', '2025-11-25 16:03:47', '2025-11-25 16:03:47'),
(4, 17, 250000.00, 'BUKTI_REG-20251125677_1764069145.jpg', 'Transfer Bank', 'DITERIMA', '2025-11-25 18:12:25', '2025-11-25 18:12:25');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `tanggal_daftar` datetime NOT NULL DEFAULT current_timestamp(),
  `no_pendaftaran` varchar(30) NOT NULL,
  `gelombang_id` int(10) UNSIGNED NOT NULL,
  `jurusan_id` int(10) UNSIGNED NOT NULL,
  `status` enum('DRAFT','SUBMIT','ADM_PASS','ADM_REJECT','PAID','VERIF_PAYMENT','LULUS','TIDAK_LULUS','CADANGAN') DEFAULT 'DRAFT',
  `user_verifikasi_adm` varchar(100) DEFAULT NULL,
  `tgl_verifikasi_adm` datetime DEFAULT NULL,
  `user_verifikasi_payment` varchar(100) DEFAULT NULL,
  `tgl_verifikasi_payment` datetime DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar`
--

INSERT INTO `pendaftar` (`id`, `user_id`, `tanggal_daftar`, `no_pendaftaran`, `gelombang_id`, `jurusan_id`, `status`, `user_verifikasi_adm`, `tgl_verifikasi_adm`, `user_verifikasi_payment`, `tgl_verifikasi_payment`, `keterangan`, `created_at`, `updated_at`) VALUES
(7, 30, '2025-11-19 19:38:49', 'REG-2025111930', 1, 4, 'ADM_REJECT', 'admin', '2025-11-19 19:40:15', NULL, NULL, NULL, '2025-11-19 19:38:49', '2025-11-19 19:40:15'),
(8, 31, '2025-11-20 12:49:44', 'REG-2025112031', 1, 2, 'LULUS', 'admin', '2025-11-20 12:56:14', NULL, NULL, NULL, '2025-11-20 12:49:44', '2025-11-24 10:31:48'),
(9, 33, '2025-11-21 07:47:21', 'REG-2025112133', 1, 2, 'LULUS', NULL, NULL, NULL, NULL, NULL, '2025-11-21 07:47:21', '2025-11-25 18:04:39'),
(10, 34, '2025-11-21 08:05:24', 'REG-2025112134', 1, 2, 'LULUS', NULL, NULL, NULL, NULL, NULL, '2025-11-21 08:05:24', '2025-11-25 18:04:45'),
(11, 35, '2025-11-21 10:19:11', 'REG-2025112135', 1, 1, 'LULUS', 'admin', '2025-11-21 10:23:16', NULL, NULL, NULL, '2025-11-21 10:19:11', '2025-11-25 14:45:44'),
(12, 47, '2025-11-24 10:25:59', 'REG-20251124839', 1, 1, 'LULUS', 'panitia', '2025-11-25 13:07:42', NULL, NULL, NULL, '2025-11-24 10:25:59', '2025-11-25 13:09:26'),
(13, 53, '2025-11-25 13:00:02', 'REG-20251125705', 1, 1, 'LULUS', NULL, NULL, NULL, NULL, NULL, '2025-11-25 13:00:02', '2025-11-25 14:45:36'),
(14, 60, '2025-11-25 15:08:05', 'REG-20251125630', 1, 1, 'LULUS', NULL, NULL, NULL, NULL, NULL, '2025-11-25 15:08:05', '2025-11-25 15:19:44'),
(15, 61, '2025-11-25 15:50:10', 'REG-20251125185', 1, 1, 'LULUS', NULL, NULL, NULL, NULL, NULL, '2025-11-25 15:50:10', '2025-11-25 15:52:19'),
(16, 62, '2025-11-25 16:01:30', 'REG-20251125373', 1, 1, 'LULUS', NULL, NULL, NULL, NULL, NULL, '2025-11-25 16:01:30', '2025-11-25 16:03:19'),
(17, 63, '2025-11-25 18:00:33', 'REG-20251125677', 1, 1, 'LULUS', NULL, NULL, NULL, NULL, NULL, '2025-11-25 18:00:33', '2025-11-25 18:04:35');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar_asal_sekolah`
--

CREATE TABLE `pendaftar_asal_sekolah` (
  `pendaftar_id` bigint(20) UNSIGNED NOT NULL,
  `npsn` varchar(20) DEFAULT NULL,
  `nama_sekolah` varchar(150) DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `nilai_rata` decimal(5,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar_asal_sekolah`
--

INSERT INTO `pendaftar_asal_sekolah` (`pendaftar_id`, `npsn`, `nama_sekolah`, `kabupaten`, `nilai_rata`, `created_at`, `updated_at`) VALUES
(7, '3212345678', 'smp baknus 666', 'Bandung', 85.80, '2025-11-19 19:38:49', '2025-11-19 19:38:49'),
(8, '3212345678', 'smp baknus 666', 'Bandung', 85.80, '2025-11-20 12:49:44', '2025-11-20 12:49:44'),
(9, '123456789', 'smpn 1 cileunyi', 'Kab.Bandung', 88.50, '2025-11-21 07:47:21', '2025-11-21 07:47:21'),
(10, '3212345678', 'smp rancaekek jaya', 'rancaekek', 85.80, '2025-11-21 08:05:24', '2025-11-21 08:05:24'),
(11, '323452876', 'smp baknus 666', 'Bandung', 85.70, '2025-11-21 10:19:11', '2025-11-21 10:19:11'),
(12, '3212345678', 'smp sejahtera', 'Bandung', 86.80, '2025-11-24 10:25:59', '2025-11-24 10:25:59'),
(13, '3212345678', 'smp sejahtera', 'Bandung', 86.80, '2025-11-25 13:00:02', '2025-11-25 13:00:02'),
(14, '3212345678', 'smp sejahtera', 'Bandung', 87.80, '2025-11-25 15:08:05', '2025-11-25 15:08:05'),
(15, '3212345678', 'smp sejahtera', 'Bandung', 87.80, '2025-11-25 15:50:10', '2025-11-25 15:50:10'),
(16, '3212345678', 'smp sejahtera', 'Bandung', 87.80, '2025-11-25 16:01:30', '2025-11-25 16:01:30'),
(17, '3212345678', 'smp sejahtera', 'Bandung', 87.80, '2025-11-25 18:00:33', '2025-11-25 18:00:33');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar_berkas`
--

CREATE TABLE `pendaftar_berkas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pendaftar_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('IJAZAH','RAPOR','KIP','KKS','AKTA','KK','LAINNYA') NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `ukuran_kb` int(10) UNSIGNED DEFAULT NULL,
  `valid` tinyint(1) NOT NULL DEFAULT 0,
  `catatan` varchar(255) DEFAULT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp(),
  `verified_by` int(10) UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar_berkas`
--

INSERT INTO `pendaftar_berkas` (`id`, `pendaftar_id`, `jenis`, `nama_file`, `url`, `ukuran_kb`, `valid`, `catatan`, `uploaded_at`, `verified_by`, `verified_at`) VALUES
(22, 8, 'RAPOR', 'rapor_8_1763617823.jpg', 'uploads/berkas/rapor_8_1763617823.jpg', 14, 0, NULL, '2025-11-20 12:50:23', NULL, NULL),
(23, 8, 'KK', 'kk_8_1763617835.jpg', 'uploads/berkas/kk_8_1763617835.jpg', 14, 0, NULL, '2025-11-20 12:50:35', NULL, NULL),
(24, 8, 'KKS', 'kks_8_1763617842.jpg', 'uploads/berkas/kks_8_1763617842.jpg', 14, 0, NULL, '2025-11-20 12:50:42', NULL, NULL),
(25, 8, 'LAINNYA', 'lainnya_8_1763617854.jpg', 'uploads/berkas/lainnya_8_1763617854.jpg', 14, 0, NULL, '2025-11-20 12:50:54', NULL, NULL),
(26, 8, 'KIP', 'kip_8_1763617874.jpg', 'uploads/berkas/kip_8_1763617874.jpg', 14, 0, NULL, '2025-11-20 12:51:14', NULL, NULL),
(27, 8, 'IJAZAH', 'ijazah_8_1763617885.jpg', 'uploads/berkas/ijazah_8_1763617885.jpg', 14, 0, NULL, '2025-11-20 12:51:25', NULL, NULL),
(28, 8, 'AKTA', 'akta_8_1763617894.jpg', 'uploads/berkas/akta_8_1763617894.jpg', 14, 0, NULL, '2025-11-20 12:51:34', NULL, NULL),
(29, 11, 'IJAZAH', 'ijazah_11_1763695180.jpg', 'uploads/berkas/ijazah_11_1763695180.jpg', 14, 0, NULL, '2025-11-21 10:19:40', NULL, NULL),
(30, 11, 'KK', 'kk_11_1763695210.jpg', 'uploads/berkas/kk_11_1763695210.jpg', 14, 0, NULL, '2025-11-21 10:20:10', NULL, NULL),
(31, 11, 'AKTA', 'akta_11_1763695219.jpg', 'uploads/berkas/akta_11_1763695219.jpg', 14, 0, NULL, '2025-11-21 10:20:19', NULL, NULL),
(32, 11, 'RAPOR', 'rapor_11_1763695230.jpg', 'uploads/berkas/rapor_11_1763695230.jpg', 14, 0, NULL, '2025-11-21 10:20:30', NULL, NULL),
(33, 11, 'KIP', 'kip_11_1763695243.jpg', 'uploads/berkas/kip_11_1763695243.jpg', 14, 0, NULL, '2025-11-21 10:20:43', NULL, NULL),
(34, 11, 'LAINNYA', 'lainnya_11_1763695259.png', 'uploads/berkas/lainnya_11_1763695259.png', 131, 0, NULL, '2025-11-21 10:20:59', NULL, NULL),
(35, 11, 'KKS', 'kks_11_1763695267.jpg', 'uploads/berkas/kks_11_1763695267.jpg', 14, 0, NULL, '2025-11-21 10:21:07', NULL, NULL),
(36, 12, 'IJAZAH', 'ijazah_12_1763954850.jpg', 'uploads/berkas/ijazah_12_1763954850.jpg', 5, 0, NULL, '2025-11-24 10:27:30', NULL, NULL),
(37, 12, 'AKTA', 'akta_12_1763954861.jpg', 'uploads/berkas/akta_12_1763954861.jpg', 5, 0, NULL, '2025-11-24 10:27:41', NULL, NULL),
(39, 12, 'KK', 'kk_12_1763954903.jpg', 'uploads/berkas/kk_12_1763954903.jpg', 14, 0, NULL, '2025-11-24 10:28:23', NULL, NULL),
(40, 12, 'RAPOR', 'rapor_12_1763954918.jpg', 'uploads/berkas/rapor_12_1763954918.jpg', 5, 0, NULL, '2025-11-24 10:28:38', NULL, NULL),
(41, 12, 'KIP', 'kip_12_1763954939.jpg', 'uploads/berkas/kip_12_1763954939.jpg', 5, 0, NULL, '2025-11-24 10:28:59', NULL, NULL),
(42, 12, '', 'ktp orang tua_12_1763954949.jpg', 'uploads/berkas/ktp orang tua_12_1763954949.jpg', 5, 0, NULL, '2025-11-24 10:29:09', NULL, NULL),
(43, 12, 'KKS', 'kks_12_1763954958.png', 'uploads/berkas/kks_12_1763954958.png', 131, 0, NULL, '2025-11-24 10:29:18', NULL, NULL),
(44, 12, '', 'ktp orang tua_12_1763954967.jpg', 'uploads/berkas/ktp orang tua_12_1763954967.jpg', 5, 0, NULL, '2025-11-24 10:29:27', NULL, NULL),
(45, 12, '', 'ktp orang tua_12_1763954991.jpg', 'uploads/berkas/ktp orang tua_12_1763954991.jpg', 5, 0, NULL, '2025-11-24 10:29:51', NULL, NULL),
(46, 13, 'IJAZAH', 'ijazah_13_1764050434.pdf', 'uploads/berkas/ijazah_13_1764050434.pdf', 183, 0, NULL, '2025-11-25 13:00:34', NULL, NULL),
(47, 13, 'AKTA', 'akta_13_1764050459.jpg', 'uploads/berkas/akta_13_1764050459.jpg', 14, 0, NULL, '2025-11-25 13:00:59', NULL, NULL),
(48, 13, 'KK', 'kk_13_1764050468.jpg', 'uploads/berkas/kk_13_1764050468.jpg', 14, 0, NULL, '2025-11-25 13:01:08', NULL, NULL),
(49, 13, 'RAPOR', 'rapor_13_1764050478.jpg', 'uploads/berkas/rapor_13_1764050478.jpg', 5, 0, NULL, '2025-11-25 13:01:18', NULL, NULL),
(50, 13, 'KIP', 'kip_13_1764050487.jpg', 'uploads/berkas/kip_13_1764050487.jpg', 5, 0, NULL, '2025-11-25 13:01:27', NULL, NULL),
(51, 13, 'KKS', 'kks_13_1764050496.jpg', 'uploads/berkas/kks_13_1764050496.jpg', 5, 0, NULL, '2025-11-25 13:01:36', NULL, NULL),
(52, 14, 'IJAZAH', 'ijazah_14_1764058100.jpg', 'uploads/berkas/ijazah_14_1764058100.jpg', 5, 0, NULL, '2025-11-25 15:08:20', NULL, NULL),
(53, 14, 'AKTA', 'akta_14_1764058113.pdf', 'uploads/berkas/akta_14_1764058113.pdf', 198, 0, NULL, '2025-11-25 15:08:33', NULL, NULL),
(54, 14, 'KK', 'kk_14_1764058128.jpg', 'uploads/berkas/kk_14_1764058128.jpg', 14, 0, NULL, '2025-11-25 15:08:48', NULL, NULL),
(55, 14, 'RAPOR', 'rapor_14_1764058138.jpg', 'uploads/berkas/rapor_14_1764058138.jpg', 5, 0, NULL, '2025-11-25 15:08:58', NULL, NULL),
(56, 14, 'KIP', 'kip_14_1764058185.jpg', 'uploads/berkas/kip_14_1764058185.jpg', 5, 0, NULL, '2025-11-25 15:09:45', NULL, NULL),
(57, 14, 'KKS', 'kks_14_1764058197.jpg', 'uploads/berkas/kks_14_1764058197.jpg', 5, 0, NULL, '2025-11-25 15:09:57', NULL, NULL),
(58, 15, 'IJAZAH', 'ijazah_15_1764060628.jpg', 'uploads/berkas/ijazah_15_1764060628.jpg', 5, 0, NULL, '2025-11-25 15:50:28', NULL, NULL),
(59, 15, 'AKTA', 'akta_15_1764060636.jpg', 'uploads/berkas/akta_15_1764060636.jpg', 5, 0, NULL, '2025-11-25 15:50:36', NULL, NULL),
(60, 15, 'KK', 'kk_15_1764060646.jpg', 'uploads/berkas/kk_15_1764060646.jpg', 5, 0, NULL, '2025-11-25 15:50:46', NULL, NULL),
(61, 15, 'RAPOR', 'rapor_15_1764060654.jpg', 'uploads/berkas/rapor_15_1764060654.jpg', 5, 0, NULL, '2025-11-25 15:50:54', NULL, NULL),
(62, 15, 'KIP', 'kip_15_1764060663.jpg', 'uploads/berkas/kip_15_1764060663.jpg', 5, 0, NULL, '2025-11-25 15:51:03', NULL, NULL),
(63, 15, 'KKS', 'kks_15_1764060679.pdf', 'uploads/berkas/kks_15_1764060679.pdf', 183, 0, NULL, '2025-11-25 15:51:19', NULL, NULL),
(64, 16, 'IJAZAH', 'ijazah_16_1764061305.jpg', 'uploads/berkas/ijazah_16_1764061305.jpg', 5, 0, NULL, '2025-11-25 16:01:45', NULL, NULL),
(65, 16, 'AKTA', 'akta_16_1764061314.jpg', 'uploads/berkas/akta_16_1764061314.jpg', 5, 0, NULL, '2025-11-25 16:01:54', NULL, NULL),
(66, 16, 'KK', 'kk_16_1764061327.pdf', 'uploads/berkas/kk_16_1764061327.pdf', 183, 0, NULL, '2025-11-25 16:02:07', NULL, NULL),
(67, 16, 'RAPOR', 'rapor_16_1764061339.jpg', 'uploads/berkas/rapor_16_1764061339.jpg', 14, 0, NULL, '2025-11-25 16:02:19', NULL, NULL),
(68, 16, 'KIP', 'kip_16_1764061350.jpg', 'uploads/berkas/kip_16_1764061350.jpg', 5, 0, NULL, '2025-11-25 16:02:30', NULL, NULL),
(69, 16, 'KKS', 'kks_16_1764061361.png', 'uploads/berkas/kks_16_1764061361.png', 258, 0, NULL, '2025-11-25 16:02:41', NULL, NULL),
(70, 17, 'IJAZAH', 'ijazah_17_1764068478.jpg', 'uploads/berkas/ijazah_17_1764068478.jpg', 5, 0, NULL, '2025-11-25 18:01:18', NULL, NULL),
(71, 17, 'KK', 'kk_17_1764068535.jpg', 'uploads/berkas/kk_17_1764068535.jpg', 5, 0, NULL, '2025-11-25 18:02:15', NULL, NULL),
(72, 17, 'AKTA', 'akta_17_1764068543.jpg', 'uploads/berkas/akta_17_1764068543.jpg', 5, 0, NULL, '2025-11-25 18:02:23', NULL, NULL),
(73, 17, 'RAPOR', 'rapor_17_1764068560.pdf', 'uploads/berkas/rapor_17_1764068560.pdf', 10, 0, NULL, '2025-11-25 18:02:40', NULL, NULL),
(74, 17, 'KIP', 'kip_17_1764068574.jpg', 'uploads/berkas/kip_17_1764068574.jpg', 14, 0, NULL, '2025-11-25 18:02:54', NULL, NULL),
(75, 17, 'KKS', 'kks_17_1764068586.png', 'uploads/berkas/kks_17_1764068586.png', 1142, 0, NULL, '2025-11-25 18:03:06', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar_data_ortu`
--

CREATE TABLE `pendaftar_data_ortu` (
  `pendaftar_id` bigint(20) UNSIGNED NOT NULL,
  `nama_ayah` varchar(120) DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) DEFAULT NULL,
  `hp_ayah` varchar(20) DEFAULT NULL,
  `nama_ibu` varchar(120) DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) DEFAULT NULL,
  `hp_ibu` varchar(20) DEFAULT NULL,
  `wali_nama` varchar(120) DEFAULT NULL,
  `wali_hp` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar_data_ortu`
--

INSERT INTO `pendaftar_data_ortu` (`pendaftar_id`, `nama_ayah`, `pekerjaan_ayah`, `hp_ayah`, `nama_ibu`, `pekerjaan_ibu`, `hp_ibu`, `wali_nama`, `wali_hp`, `created_at`, `updated_at`) VALUES
(7, 'edi ', 'pengusaha', '08987889110', 'rini', 'ibu rumah tanga', '08769541234', NULL, NULL, '2025-11-19 19:38:49', '2025-11-19 19:38:49'),
(8, 'budi sudarsono', 'pemain bola', '0898789110', 'alexa', 'ibu rumah tanga', '08987889110', NULL, NULL, '2025-11-20 12:49:44', '2025-11-20 12:49:44'),
(9, 'udin', 'pengusaha', '08987654321', 'siti', 'pekerja pabrik', '098789765432', NULL, NULL, '2025-11-21 07:47:21', '2025-11-21 07:47:21'),
(10, 'hidayat', 'pembalap', '0897654321', 'edoh', 'ibu rumah tanga', '0897766567185', NULL, NULL, '2025-11-21 08:05:24', '2025-11-21 08:05:24'),
(11, 'asep', 'pekerja kantoran', '08987889119', 'siti', 'pekerja pabrik', '0897889110', NULL, NULL, '2025-11-21 10:19:11', '2025-11-21 10:19:11'),
(12, 'budi sudarsono', 'bos muda', '0898789110', 'siti', 'ibu rumah tangga', '08976598223', NULL, NULL, '2025-11-24 10:25:59', '2025-11-24 10:25:59'),
(13, 'asep', 'pengusaha', '0898789110', 'siti', 'ibu rumah tangga', '089878776898', NULL, NULL, '2025-11-25 13:00:02', '2025-11-25 13:00:02'),
(14, 'asep', 'pengusaha', '0898789110', 'siti', 'ibu rumah tangga', '0897654321', NULL, NULL, '2025-11-25 15:08:05', '2025-11-25 15:08:05'),
(15, 'asep', 'pengusaha', '0898789110', 'siti', 'ibu rumah tangga', '089776543234', NULL, NULL, '2025-11-25 15:50:10', '2025-11-25 15:50:10'),
(16, 'asep', 'pengusaha', '0898789110', 'siti', 'ibu rumah tangga', '089878891109', NULL, NULL, '2025-11-25 16:01:30', '2025-11-25 16:01:30'),
(17, 'asep', 'pengusaha', '0898789110', 'siti', 'ibu rumah tangga', '08978654321', NULL, NULL, '2025-11-25 18:00:33', '2025-11-25 18:00:33');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar_data_siswa`
--

CREATE TABLE `pendaftar_data_siswa` (
  `pendaftar_id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nama` varchar(120) NOT NULL,
  `jk` enum('L','P') DEFAULT NULL,
  `tmp_lahir` varchar(60) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `wilayah_id` int(10) UNSIGNED DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar_data_siswa`
--

INSERT INTO `pendaftar_data_siswa` (`pendaftar_id`, `nik`, `nisn`, `nama`, `jk`, `tmp_lahir`, `tgl_lahir`, `alamat`, `wilayah_id`, `lat`, `lng`, `created_at`, `updated_at`) VALUES
(7, '1234567891236777', '1234567890', 'siswa', 'L', 'Bandung', '2007-12-08', 'rancaekek', 4, NULL, NULL, '2025-11-19 19:38:49', '2025-11-19 19:38:49'),
(8, '1231231231231231', '1234567890', 'fajar', 'L', 'Bandung', '2007-12-08', 'cileunyi', 4, NULL, NULL, '2025-11-20 12:49:44', '2025-11-20 12:49:44'),
(9, '1234567890123456', '1234567890', 'dimas', 'L', 'Bandung', '2007-08-10', 'rancaekek permai 2 ', 4, NULL, NULL, '2025-11-21 07:47:21', '2025-11-21 07:47:21'),
(10, '1234567891234567', '1234567891', 'taufik', 'L', 'rancaekek', '2007-10-07', 'rancabatok desa rancaekek', 4, NULL, NULL, '2025-11-21 08:05:24', '2025-11-21 08:05:24'),
(11, '1234567890123456', '1234567891', 'dhimas rakha', 'L', 'Bandung', '2007-08-10', 'rancaekek permai 2', 4, NULL, NULL, '2025-11-21 10:19:11', '2025-11-21 10:19:11'),
(12, '1234567891234567', '1234567890', 'siswa', 'L', 'Bandung', '2007-08-10', 'rancaekek', 4, NULL, NULL, '2025-11-24 10:25:59', '2025-11-24 10:25:59'),
(13, '1234567890123456', '1235567890', 'siswa', 'L', 'bandung', '2007-08-10', 'rancaekek permai 2', 4, NULL, NULL, '2025-11-25 13:00:02', '2025-11-25 13:00:02'),
(14, '1234567890123456', '1235567890', 'fajar', 'L', 'bandung', '2007-08-10', 'ponyo', 2, NULL, NULL, '2025-11-25 15:08:05', '2025-11-25 15:08:05'),
(15, '1234567890123456', '1235567890', 'dhimas rakha', 'L', 'bandung', '2007-08-10', 'cinunuk', 1, NULL, NULL, '2025-11-25 15:50:10', '2025-11-25 15:50:10'),
(16, '1234567890123456', '1235567890', 'parjo', 'L', 'bandung', '2007-08-10', 'ponyo', 1, NULL, NULL, '2025-11-25 16:01:30', '2025-11-25 16:01:30'),
(17, '1234567891234567', '1234567890', 'rijal adnan', 'L', 'bandung', '2007-08-10', 'cinunuk', 1, NULL, NULL, '2025-11-25 18:00:33', '2025-11-25 18:00:33');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `hp` varchar(20) DEFAULT NULL,
  `foto_url` varchar(255) DEFAULT 'img/default-avatar.png',
  `password_hash` varchar(255) NOT NULL,
  `role` enum('pendaftar','admin','verifikator_adm','keuangan','kepsek') NOT NULL DEFAULT 'pendaftar',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `email`, `hp`, `foto_url`, `password_hash`, `role`, `aktif`, `created_at`, `updated_at`) VALUES
(25, 'admin', 'admin9@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$FtdaR4fbkGbpaKTNqL6jm.KR/Qw3VBCFd84bMbcG18jIl/I4M836q', 'admin', 1, '2025-11-18 13:53:13', '2025-11-23 11:49:30'),
(27, 'deni danis', 'kepsek22@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$TonXYAHNNJGyE..bfhInKeumTpLmt.XQMTzgvrLqxbFXGupNPM9xa', 'kepsek', 1, '2025-11-19 08:12:05', '2025-11-19 08:25:12'),
(28, 'keuangan', 'keuangan23@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$ZqbV7sWrl.p5VeVv.jprXO7sd748hflidkj61c8Fdt25bv.boXZNy', 'keuangan', 1, '2025-11-19 08:39:06', '2025-11-19 08:39:06'),
(29, 'panitia', 'panitia24@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$fzq9Ts.UK18yxljFiW8TWuxxE0OLcQ4fGOzwbVl8Inlu9aBuhN7JK', 'verifikator_adm', 1, '2025-11-19 08:48:59', '2025-11-19 08:54:49'),
(30, 'siswa', 'siswa21@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$aDBXZ6f/FY/URfnTXwYEc.37..y/VsuJC0T5BxNw7OUamaP0C7dR2', 'pendaftar', 1, '2025-11-19 11:36:49', '2025-11-19 11:36:49'),
(31, 'fajar', 'fajar@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$YCrkOuOl6z4V2RBvLD4MHO1kUh11hXXC5a1zlR9VYgxSRzAR2CwHm', 'pendaftar', 1, '2025-11-20 12:46:55', '2025-11-20 12:46:55'),
(32, 'budi sudarsono', 'kepsek@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$Bhmzhdnq3RNrqrsmPyBfDugYAodgCwFUV28USCtzrB2U6vOhncKhC', 'kepsek', 1, '2025-11-20 12:58:09', '2025-11-20 12:58:09'),
(33, 'dimas', 'dhimas1@gmail.com', '08987889110', 'img/default-avatar.png', '$2y$10$URecTyL/5QT3RQ6aRbrmq.76xJAwihHJels0wGTWsTZgAyrEAMnz6', 'pendaftar', 1, '2025-11-21 07:43:19', '2025-11-21 07:48:36'),
(34, 'taufik', 'taufik1@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$z9qMCVvFuzv.lSLy9.DmNe34Xus5NzdOk9rYw/AxZPanHEPcLnyLu', 'pendaftar', 1, '2025-11-21 08:02:38', '2025-11-21 08:02:38'),
(35, 'dhimas rakha', 'dhimas4@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$4ECcdywdNflDXcognQeCFO.fyhUw3DG23dRv6UbH2gvNLZnXagQ/2', 'pendaftar', 1, '2025-11-21 10:15:58', '2025-11-21 10:15:58'),
(36, 'siswa', 'siswa@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$sC6IFNTAdkh264xUBekpHOdTjVkMXRcSLs2/.shr7XF3l/0dssmri', 'pendaftar', 1, '2025-11-21 19:04:08', '2025-11-21 19:04:08'),
(37, 'admin', 'admin@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$CxrXkxn48naCK94djCMPXelUfYaLMJK3kBLPAsLL0jzE4KeQQuQYO', 'pendaftar', 1, '2025-11-21 19:04:42', '2025-11-21 19:04:42'),
(38, 'admin', 'admin10@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$6ijJIE0e1LfIwnkPX7pkTu.Kf1qNN5a0sUuao/fyQYIiQStRtSHpC', 'pendaftar', 1, '2025-11-21 19:06:04', '2025-11-21 19:06:04'),
(39, 'admin smk', 'adminsmk@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$jsxCtCDeNBkyMxHbOJhj.unNvV1q22B6j6nvRFl2rfTgeUnjRMT1O', 'pendaftar', 1, '2025-11-21 19:13:20', '2025-11-21 19:13:20'),
(40, 'admin', 'adminbn@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$F92AK30dFm3atb..P6Jwr.0kvRitG3aiZxLwydVOJGb9Br9xAPXKq', 'pendaftar', 1, '2025-11-21 19:17:46', '2025-11-21 19:17:46'),
(41, 'siswa', 'siswa4@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$fjeVffQR6KZD1xXc09si9eIHTbwWkO2OdJCsLKFGgfgSqdjcxgE1O', 'pendaftar', 1, '2025-11-21 19:43:54', '2025-11-21 19:43:54'),
(42, 'Dhimas Rakha', 'dhimas8@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$Mmb5SVaEkUCpuXGP5kwnBeeWa5IYuK4SbO4gAMSmPvkRSGrwHqXAm', 'pendaftar', 1, '2025-11-22 12:00:04', '2025-11-22 12:00:04'),
(43, 'admin', 'admin0@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$VVXsHdpbDZRnbAlGGzs.iuRrlIGvgEdhBI5bEudqoWNxZp2j7OhVS', 'pendaftar', 1, '2025-11-22 12:21:31', '2025-11-22 12:21:31'),
(44, 'admin', 'admin11@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$3ZH/fJLK3MGKvs/gkGSsAu/1Z4/PsLuhVNdGSYt3v5CyHMItAIDUi', 'pendaftar', 1, '2025-11-22 12:22:54', '2025-11-22 12:22:54'),
(45, 'dhimas', 'dhimas2@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$ekd7BI5LZSJ0mRneaGu4eersgmnF/aO6iQDslkBGlxqGBLLj56qa6', 'pendaftar', 1, '2025-11-23 12:10:16', '2025-11-23 12:10:16'),
(46, 'asep', 'asep@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$MbC7RWgG.hdq5udw6BNfrOdeGVXgE9PLjwUsfdnbSFf.x8Z1W0YB.', 'pendaftar', 1, '2025-11-23 12:32:13', '2025-11-23 12:32:13'),
(47, 'siswa', 'siswa13@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$3x6/zPY0MntuDDFbt0HmR.bFfCCh6tCdZXpY5xqS1axMWzbOdj4F2', 'pendaftar', 1, '2025-11-24 10:23:35', '2025-11-24 10:23:35'),
(48, 'febri', 'febri13@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$8HotAX2x6KJA1Nqbx.1bXuOluoFoGg46ct7hVkDj6SAXw26GYYt0m', 'pendaftar', 1, '2025-11-24 19:13:55', '2025-11-24 19:13:55'),
(49, 'panitia', 'panitia@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$bv5X3zVQ39PKelSwzcJ/1.zVDU34jzuko9tt5ALVb1ohu2S8iMyqi', 'verifikator_adm', 1, '2025-11-24 19:43:36', '2025-11-24 19:43:36'),
(50, 'keuangan', 'keuangan@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$lwznJCAgPy3anll0HqAqL.k8mx7vxZ6ROH5SDkbil8IYhk0pw6cfS', 'keuangan', 1, '2025-11-24 19:45:01', '2025-11-24 19:45:01'),
(51, 'kepsek', 'kepsek5@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$kvTB1WL7VKV8ikXEO6QQOu3K.kkmJj8sw2iCuGYKY.fe4uD1itXo.', 'kepsek', 1, '2025-11-25 08:52:46', '2025-11-25 08:52:46'),
(52, 'keuangan', 'keuangan4@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$f7tytFnQ27SzZfkMc7QSLuB9xVWYAZ/FY5Ui.9tC1cJ3pFCz07jgy', 'keuangan', 1, '2025-11-25 09:01:26', '2025-11-25 09:01:26'),
(53, 'siswa', 'siswa7@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$944mrtd40vguCX/hlaMDW.yf/dp3nyLmn14FbWm8vmWNCPttG8jpm', 'pendaftar', 1, '2025-11-25 12:57:45', '2025-11-25 12:57:45'),
(54, 'Super Admin', 'admin@sekolah.id', NULL, 'img/default-avatar.png', '$2y$10$u.qj/X8s.kX/X.X/X.X/XO/X.X/X.X/X.X/X.X/X.X/X.X', 'admin', 1, '2025-11-25 15:01:45', '2025-11-25 15:01:45'),
(55, 'Panitia PPDB', 'panitia@sekolah.id', NULL, 'img/default-avatar.png', '$2y$10$u.qj/X8s.kX/X.X/X.X/XO/X.X/X.X/X.X/X.X/X.X/X.X', 'verifikator_adm', 1, '2025-11-25 15:01:45', '2025-11-25 15:01:45'),
(56, 'Staf Keuangan', 'keuangan@sekolah.id', NULL, 'img/default-avatar.png', '$2y$10$u.qj/X8s.kX/X.X/X.X/XO/X.X/X.X/X.X/X.X/X.X/X.X', 'keuangan', 1, '2025-11-25 15:01:45', '2025-11-25 15:01:45'),
(57, 'Kepala Sekolah', 'kepsek@sekolah.id', NULL, 'img/default-avatar.png', '$2y$10$u.qj/X8s.kX/X.X/X.X/XO/X.X/X.X/X.X/X.X/X.X/X.X', 'kepsek', 1, '2025-11-25 15:01:45', '2025-11-25 15:01:45'),
(58, 'dhimas', 'dhimasrakha8@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$eBiTu7GllWCmKqTmkljVYefOudEIRY538X.OqM76s1VT7SBghLxd6', 'admin', 1, '2025-11-25 15:05:14', '2025-11-25 15:05:14'),
(59, 'dhimas', 'admin12@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$hHS3naTnmuZuLDsEpWLhIuX.fx1L4n4LjsoMyXeMzp/awbnPMD1Ka', 'admin', 1, '2025-11-25 15:06:06', '2025-11-25 15:06:06'),
(60, 'fajar', 'fajar89@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$SJm/TjkvvB8/kBYQAXzmhOsyFkE6arxjWn.yWPFJZj2OEGNPqF1.S', 'pendaftar', 1, '2025-11-25 15:07:08', '2025-11-25 15:07:08'),
(61, 'dhimas rakha', 'dhimas88@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$JXX5mnCXZ.3vWKzVEO..ue2OIhIKSrFGf43Wy5ZJa48WsybWkrHQa', 'pendaftar', 1, '2025-11-25 15:49:17', '2025-11-25 15:49:17'),
(62, 'dimas rakha', 'dhimas07@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$L4h3vYu6fmNIJpvQ9ExDCe2XrSWI5wDJ7AtBsphFaY/J9hyVv2Svq', 'pendaftar', 1, '2025-11-25 16:00:22', '2025-11-25 16:00:22'),
(63, 'rijal', 'rijal12@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$SV5aHnjZUB9xEfCbTfh43.5Hukm8d2OkbBip02S9sTqTxWoyGjI4q', 'pendaftar', 1, '2025-11-25 17:57:07', '2025-11-25 17:57:07'),
(64, 'deni danis', 'denidanis3@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$Plam.sTi/HI31oEyT1Z3Qe4fAAsnmfj456FwmLu8X/JzSHKW.iyMS', 'kepsek', 1, '2025-11-26 19:14:28', '2025-11-26 19:14:28'),
(65, 'ronaldo', 'ronaldo07@gmail.com', NULL, 'img/default-avatar.png', '$2y$10$e/qKQhbmjPVQdHMZ3xYk3O8Hc8uwMuowMMgBOJCR4uJKEBJnbToe6', 'verifikator_adm', 1, '2025-11-26 19:29:29', '2025-11-26 19:29:29');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_pendaftar_status`
-- (See below for the actual view)
--
CREATE TABLE `vw_pendaftar_status` (
`pendaftar_id` bigint(20) unsigned
,`no_pendaftaran` varchar(30)
,`tanggal_daftar` datetime
,`status` enum('DRAFT','SUBMIT','ADM_PASS','ADM_REJECT','PAID','VERIF_PAYMENT','LULUS','TIDAK_LULUS','CADANGAN')
,`nama_user` varchar(100)
,`jurusan` varchar(100)
,`gelombang` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `wilayah`
--

CREATE TABLE `wilayah` (
  `id` int(10) UNSIGNED NOT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kelurahan` varchar(100) DEFAULT NULL,
  `kodepos` varchar(10) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wilayah`
--

INSERT INTO `wilayah` (`id`, `provinsi`, `kabupaten`, `kecamatan`, `kelurahan`, `kodepos`, `created_at`, `updated_at`) VALUES
(1, 'Jawa Barat', 'Bandung', 'Cileunyi', 'Cibiru Hilir', '40628', '2025-11-17 09:59:26', '2025-11-17 09:59:26'),
(2, 'Jawa Barat', 'Bandung', 'Cibiru', 'Cibiru Wetan', '40614', '2025-11-17 09:59:26', '2025-11-17 09:59:26'),
(3, 'Jawa Barat', 'Sumedang', 'Jatinangor', 'Cibeusi', '45363', '2025-11-17 09:59:26', '2025-11-17 09:59:26'),
(4, 'Jawa Barat', 'Bandung', 'Rancaekek', 'Rancaekek Kencana', '40394', '2025-11-17 09:59:26', '2025-11-17 09:59:26');

-- --------------------------------------------------------

--
-- Structure for view `vw_pendaftar_status`
--
DROP TABLE IF EXISTS `vw_pendaftar_status`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_pendaftar_status`  AS SELECT `p`.`id` AS `pendaftar_id`, `p`.`no_pendaftaran` AS `no_pendaftaran`, `p`.`tanggal_daftar` AS `tanggal_daftar`, `p`.`status` AS `status`, `u`.`nama` AS `nama_user`, `j`.`nama` AS `jurusan`, `g`.`nama` AS `gelombang` FROM (((`pendaftar` `p` left join `pengguna` `u` on(`p`.`user_id` = `u`.`id`)) left join `jurusan` `j` on(`p`.`jurusan_id` = `j`.`id`)) left join `gelombang` `g` on(`p`.`gelombang_id` = `g`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gelombang`
--
ALTER TABLE `gelombang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_gelombang_tahun` (`tahun`),
  ADD KEY `idx_gelombang_aktif` (`aktif`);

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_jurusan_kode` (`kode`),
  ADD KEY `idx_jurusan_nama` (`nama`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_user_waktu` (`user_id`,`waktu`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pendaftar_no` (`no_pendaftaran`),
  ADD KEY `idx_pendaftar_user` (`user_id`),
  ADD KEY `idx_pendaftar_status` (`status`),
  ADD KEY `fk_pendaftar_gelombang` (`gelombang_id`),
  ADD KEY `fk_pendaftar_jurusan` (`jurusan_id`);

--
-- Indexes for table `pendaftar_asal_sekolah`
--
ALTER TABLE `pendaftar_asal_sekolah`
  ADD PRIMARY KEY (`pendaftar_id`);

--
-- Indexes for table `pendaftar_berkas`
--
ALTER TABLE `pendaftar_berkas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_berkas_pendaftar` (`pendaftar_id`),
  ADD KEY `fk_berkas_verified_by` (`verified_by`);

--
-- Indexes for table `pendaftar_data_ortu`
--
ALTER TABLE `pendaftar_data_ortu`
  ADD PRIMARY KEY (`pendaftar_id`);

--
-- Indexes for table `pendaftar_data_siswa`
--
ALTER TABLE `pendaftar_data_siswa`
  ADD PRIMARY KEY (`pendaftar_id`),
  ADD KEY `idx_siswa_nisn` (`nisn`),
  ADD KEY `fk_siswa_wilayah` (`wilayah_id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pengguna_email` (`email`),
  ADD KEY `idx_pengguna_role` (`role`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `wilayah`
--
ALTER TABLE `wilayah`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_wil_kec_kel` (`kecamatan`,`kelurahan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gelombang`
--
ALTER TABLE `gelombang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pendaftar`
--
ALTER TABLE `pendaftar`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pendaftar_berkas`
--
ALTER TABLE `pendaftar_berkas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `wilayah`
--
ALTER TABLE `wilayah`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD CONSTRAINT `fk_pendaftar_gelombang` FOREIGN KEY (`gelombang_id`) REFERENCES `gelombang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pendaftar_jurusan` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pendaftar_user` FOREIGN KEY (`user_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendaftar_asal_sekolah`
--
ALTER TABLE `pendaftar_asal_sekolah`
  ADD CONSTRAINT `fk_asalsek_pendaftar` FOREIGN KEY (`pendaftar_id`) REFERENCES `pendaftar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendaftar_berkas`
--
ALTER TABLE `pendaftar_berkas`
  ADD CONSTRAINT `fk_berkas_pendaftar` FOREIGN KEY (`pendaftar_id`) REFERENCES `pendaftar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_berkas_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pendaftar_data_ortu`
--
ALTER TABLE `pendaftar_data_ortu`
  ADD CONSTRAINT `fk_ortu_pendaftar` FOREIGN KEY (`pendaftar_id`) REFERENCES `pendaftar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendaftar_data_siswa`
--
ALTER TABLE `pendaftar_data_siswa`
  ADD CONSTRAINT `fk_siswa_pendaftar` FOREIGN KEY (`pendaftar_id`) REFERENCES `pendaftar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_siswa_wilayah` FOREIGN KEY (`wilayah_id`) REFERENCES `wilayah` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
