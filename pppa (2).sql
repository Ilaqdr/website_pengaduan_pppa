-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2025 at 03:34 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pppa`
--

-- --------------------------------------------------------

--
-- Table structure for table `kli_anak`
--

CREATE TABLE `kli_anak` (
  `id` int(11) NOT NULL,
  `no_reg` int(50) DEFAULT NULL,
  `hari` text DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu` time DEFAULT NULL,
  `tempat` text DEFAULT NULL,
  `sumber_lapor` text DEFAULT NULL,
  `rujukan_dari` text DEFAULT NULL,
  `nama_lengkap_korban` text DEFAULT NULL,
  `nama_panggilan_korban` text DEFAULT NULL,
  `ttl_korban` text DEFAULT NULL,
  `nik_korban` int(11) DEFAULT NULL,
  `umur_korban` int(11) DEFAULT NULL,
  `jenis_kelamin_korban` text DEFAULT NULL,
  `agama_korban` text DEFAULT NULL,
  `pendidikan_korban` text DEFAULT NULL,
  `nama_sekolah` text DEFAULT NULL,
  `suku_korban` text DEFAULT NULL,
  `bahasa_korban` text DEFAULT NULL,
  `no_korban` int(20) DEFAULT NULL,
  `alamat_korban` text DEFAULT NULL,
  `nama_ayah` text DEFAULT NULL,
  `nama_ibu` text DEFAULT NULL,
  `status_ayah` text DEFAULT NULL,
  `status_ibu` text DEFAULT NULL,
  `nik_ayah` int(50) DEFAULT NULL,
  `nik_ibu` int(50) DEFAULT NULL,
  `usia_ayah` int(11) DEFAULT NULL,
  `usia_ibu` int(11) DEFAULT NULL,
  `agama_ayah` text DEFAULT NULL,
  `agama_ibu` text DEFAULT NULL,
  `pekerjaan_ayah` text DEFAULT NULL,
  `pekerjaan_ibu` text DEFAULT NULL,
  `no_ayah` int(20) DEFAULT NULL,
  `no_ibu` int(20) DEFAULT NULL,
  `alamat_ayah` text DEFAULT NULL,
  `alamat_ibu` text NOT NULL,
  `nama_pelaku` text DEFAULT NULL,
  `nama_panggilan_pelaku` text DEFAULT NULL,
  `ttl_pelaku` text DEFAULT NULL,
  `usia_pelaku` int(11) DEFAULT NULL,
  `hubungan_pelaku` text DEFAULT NULL,
  `hubpe` text NOT NULL,
  `pekerjaan_pelaku` text DEFAULT NULL,
  `waktu_kekerasan_pelaku` text DEFAULT NULL,
  `tempat_kekerasan_pelaku` text DEFAULT NULL,
  `jenis_kelamin_pelaku` text DEFAULT NULL,
  `agama_pelaku` text DEFAULT NULL,
  `suku_pelaku` text DEFAULT NULL,
  `no_pelaku` int(20) DEFAULT NULL,
  `alamat_pelaku` text DEFAULT NULL,
  `nama_pelapor` text DEFAULT NULL,
  `nama_panggilan_pelapor` text DEFAULT NULL,
  `ttl_pelapor` text DEFAULT NULL,
  `pekerjaan_pelapor` text DEFAULT NULL,
  `hubungan_pelapor` text DEFAULT NULL,
  `hubp` text NOT NULL,
  `jenis_kelamin_pelapor` text DEFAULT NULL,
  `usia_pelapor` int(100) DEFAULT NULL,
  `no_pelapor` int(20) DEFAULT NULL,
  `alamat_pelapor` text DEFAULT NULL,
  `kdrt_keterangan` text DEFAULT NULL,
  `non_kdrt_keterangan` text DEFAULT NULL,
  `lainnya_keterangan` text DEFAULT NULL,
  `kronologi_siapa` text DEFAULT NULL,
  `kronologi_apa` text DEFAULT NULL,
  `kronologi_kenapa` text DEFAULT NULL,
  `kronologi_dimana` text DEFAULT NULL,
  `kronologi_kapan` text DEFAULT NULL,
  `kronologi_bagaimana` text DEFAULT NULL,
  `status` enum('proses','terima','tolak') DEFAULT 'proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kli_anak`
--

INSERT INTO `kli_anak` (`id`, `no_reg`, `hari`, `tanggal`, `waktu`, `tempat`, `sumber_lapor`, `rujukan_dari`, `nama_lengkap_korban`, `nama_panggilan_korban`, `ttl_korban`, `nik_korban`, `umur_korban`, `jenis_kelamin_korban`, `agama_korban`, `pendidikan_korban`, `nama_sekolah`, `suku_korban`, `bahasa_korban`, `no_korban`, `alamat_korban`, `nama_ayah`, `nama_ibu`, `status_ayah`, `status_ibu`, `nik_ayah`, `nik_ibu`, `usia_ayah`, `usia_ibu`, `agama_ayah`, `agama_ibu`, `pekerjaan_ayah`, `pekerjaan_ibu`, `no_ayah`, `no_ibu`, `alamat_ayah`, `alamat_ibu`, `nama_pelaku`, `nama_panggilan_pelaku`, `ttl_pelaku`, `usia_pelaku`, `hubungan_pelaku`, `hubpe`, `pekerjaan_pelaku`, `waktu_kekerasan_pelaku`, `tempat_kekerasan_pelaku`, `jenis_kelamin_pelaku`, `agama_pelaku`, `suku_pelaku`, `no_pelaku`, `alamat_pelaku`, `nama_pelapor`, `nama_panggilan_pelapor`, `ttl_pelapor`, `pekerjaan_pelapor`, `hubungan_pelapor`, `hubp`, `jenis_kelamin_pelapor`, `usia_pelapor`, `no_pelapor`, `alamat_pelapor`, `kdrt_keterangan`, `non_kdrt_keterangan`, `lainnya_keterangan`, `kronologi_siapa`, `kronologi_apa`, `kronologi_kenapa`, `kronologi_dimana`, `kronologi_kapan`, `kronologi_bagaimana`, `status`) VALUES
(1, 0, '', '0000-00-00', '00:00:00', '', '', '', '', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '0', '0', '0', '0', '0', '0', '', '', '', 'proses'),
(3, 0, '', '0000-00-00', '00:00:00', '', '', '', '', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '0', '0', '0', '0', '0', '0', '', '', '', 'proses'),
(4, 0, 'Selasa', '2025-05-21', '00:00:00', '', '', '', '', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '1', '1', '1', '1', '1', '1', '', '', '', 'proses'),
(5, 0, 'Selasa', '2025-05-21', '00:00:00', '', '', '', '', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '1', '1', '1', '1', '1', '1', '', '', '', 'proses'),
(8, 987654, 'Selasa', '2025-05-28', '00:00:00', '', '', '', '', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '1', '1', '1', '1', '1', '1', '', '', '', 'terima'),
(9, 5555555, 'Rabu', '2025-05-20', '00:00:00', '', '', '', 'wqer', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '1', '1', '1', '1', '1', '1', '', '', '', 'proses'),
(10, 5555555, 'Rabu', '2025-05-20', '00:00:00', '', '', '', 'wqer', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '1', '1', '1', '1', '1', '1', '', '', '', 'terima'),
(11, 5555555, 'Rabu', '2025-05-20', '00:00:00', '', '', '', 'wqer', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '1', '1', '1', '1', '1', '1', '', '', '', 'tolak'),
(12, 5555555, 'Rabu', '2025-05-20', '00:00:00', '', '', '', 'wqer', '', '', 0, NULL, '', '', '', '', '', '', 0, '', '', '', '', '', NULL, NULL, 0, 0, '', '', '', '', 0, 0, '', '', '0', '', '', 0, NULL, '', NULL, '', '', '', '', '', 0, '', '', '', '', '', '0', '', '', 0, 0, '', '1', '1', '1', '1', '1', '1', '', '', '', 'terima'),
(15, 1234, 'Kamis', '2025-06-05', '12:00:00', 'P3A Kabupaten Bojonegoro', 'Pengaduan Langsung', '', 'k', 'pp', '2025-06-05', 7777, 5, 'Laki-Laki', 'islam', 'smp', 'ppp', 'jawa', 'ppp', 999, 'j', 'ppp', 'ppp', 'Kandung', 'Kandung', 888, 888, 44, 44, 'ppp', 'ppp', 'ppp', 'pp', 888, 7777, 'ppp', 'ppp', 'pppp', 'ppp', '2025-06-05', 0, 'Saudara', '', 'ppp', '12:00', 'ppp', '', 'ppp', 'ppp', 888, 'ppp', 'pppp', '', '2025-06-05', 'ppp', 'Istri', '', '', 0, 0, 'ppp', '1', '1', '1', '1', '1', '1', 'hgah', 'hah', 'bhbb', 'terima');

-- --------------------------------------------------------

--
-- Table structure for table `kli_perempuan`
--

CREATE TABLE `kli_perempuan` (
  `id` int(11) NOT NULL,
  `no_reg` int(50) DEFAULT NULL,
  `hari` text DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu` time DEFAULT NULL,
  `tempat` text DEFAULT NULL,
  `sumber_lapor` text DEFAULT NULL,
  `rujukan_dari` text DEFAULT NULL,
  `nama_lengkap_korban` text DEFAULT NULL,
  `nama_panggilan_korban` text DEFAULT NULL,
  `ttl_korban` text DEFAULT NULL,
  `nik_korban` int(50) NOT NULL,
  `umur_korban` int(50) NOT NULL,
  `jenis_kelamin_korban` text NOT NULL,
  `agama_korban` text DEFAULT NULL,
  `status_korban` text DEFAULT NULL,
  `pendidikan_korban` text DEFAULT NULL,
  `suku_korban` text DEFAULT NULL,
  `bahasa_korban` text DEFAULT NULL,
  `no_korban` int(20) DEFAULT NULL,
  `alamat_korban` text DEFAULT NULL,
  `nama_ayah` text DEFAULT NULL,
  `nama_ibu` text DEFAULT NULL,
  `status_ayah` text DEFAULT NULL,
  `status_ibu` text DEFAULT NULL,
  `nik_ayah` int(50) NOT NULL,
  `nik_ibu` int(50) NOT NULL,
  `usia_ayah` int(11) DEFAULT NULL,
  `usia_ibu` int(11) DEFAULT NULL,
  `agama_ayah` text DEFAULT NULL,
  `agama_ibu` text DEFAULT NULL,
  `pekerjaan_ayah` text DEFAULT NULL,
  `pekerjaan_ibu` text DEFAULT NULL,
  `no_ayah` int(20) DEFAULT NULL,
  `no_ibu` text DEFAULT NULL,
  `alamat_ayah` text DEFAULT NULL,
  `alamat_ibu` text NOT NULL,
  `nama_pelaku` text DEFAULT NULL,
  `nama_panggilan_pelaku` text DEFAULT NULL,
  `ttl_pelaku` date DEFAULT NULL,
  `usia_pelaku` int(11) DEFAULT NULL,
  `hubungan_pelaku` text DEFAULT NULL,
  `hubpe` text DEFAULT NULL,
  `pekerjaan_pelaku` text DEFAULT NULL,
  `waktu_kekerasan_pelaku` text DEFAULT NULL,
  `tempat_kekerasan_pelaku` text DEFAULT NULL,
  `jenis_kelamin_pelaku` text DEFAULT NULL,
  `agama_pelaku` text NOT NULL,
  `suku_pelaku` text DEFAULT NULL,
  `no_pelaku` int(11) DEFAULT NULL,
  `alamat_pelaku` text NOT NULL,
  `nama_pelapor` text DEFAULT NULL,
  `nama_panggilan_pelapor` text DEFAULT NULL,
  `ttl_pelapor` text DEFAULT NULL,
  `pekerjaan_pelapor` text DEFAULT NULL,
  `hubungan_pelapor` text DEFAULT NULL,
  `hubp` text DEFAULT NULL,
  `jenis_kelamin_pelapor` text DEFAULT NULL,
  `usia_pelapor` int(20) DEFAULT NULL,
  `no_pelapor` int(11) DEFAULT NULL,
  `alamat_pelapor` text NOT NULL,
  `kdrt_keterangan` tinyint(1) DEFAULT NULL,
  `non_kdrt_keterangan` tinyint(1) DEFAULT NULL,
  `lainnya_keterangan` tinyint(1) DEFAULT NULL,
  `kronologi_siapa` tinyint(1) DEFAULT NULL,
  `kronologi_apa` tinyint(1) DEFAULT NULL,
  `kronologi_kenapa` tinyint(1) DEFAULT NULL,
  `kronologi_dimana` text DEFAULT NULL,
  `kronologi_kapan` text DEFAULT NULL,
  `kronologi_bagaimana` text DEFAULT NULL,
  `status` enum('proses','terima','tolak') NOT NULL DEFAULT 'proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kli_perempuan`
--

INSERT INTO `kli_perempuan` (`id`, `no_reg`, `hari`, `tanggal`, `waktu`, `tempat`, `sumber_lapor`, `rujukan_dari`, `nama_lengkap_korban`, `nama_panggilan_korban`, `ttl_korban`, `nik_korban`, `umur_korban`, `jenis_kelamin_korban`, `agama_korban`, `status_korban`, `pendidikan_korban`, `suku_korban`, `bahasa_korban`, `no_korban`, `alamat_korban`, `nama_ayah`, `nama_ibu`, `status_ayah`, `status_ibu`, `nik_ayah`, `nik_ibu`, `usia_ayah`, `usia_ibu`, `agama_ayah`, `agama_ibu`, `pekerjaan_ayah`, `pekerjaan_ibu`, `no_ayah`, `no_ibu`, `alamat_ayah`, `alamat_ibu`, `nama_pelaku`, `nama_panggilan_pelaku`, `ttl_pelaku`, `usia_pelaku`, `hubungan_pelaku`, `hubpe`, `pekerjaan_pelaku`, `waktu_kekerasan_pelaku`, `tempat_kekerasan_pelaku`, `jenis_kelamin_pelaku`, `agama_pelaku`, `suku_pelaku`, `no_pelaku`, `alamat_pelaku`, `nama_pelapor`, `nama_panggilan_pelapor`, `ttl_pelapor`, `pekerjaan_pelapor`, `hubungan_pelapor`, `hubp`, `jenis_kelamin_pelapor`, `usia_pelapor`, `no_pelapor`, `alamat_pelapor`, `kdrt_keterangan`, `non_kdrt_keterangan`, `lainnya_keterangan`, `kronologi_siapa`, `kronologi_apa`, `kronologi_kenapa`, `kronologi_dimana`, `kronologi_kapan`, `kronologi_bagaimana`, `status`) VALUES
(2, NULL, NULL, NULL, NULL, 'qwewq', NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, NULL, NULL, NULL, NULL, NULL, 'qweqw', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '121', 'tolak'),
(3, 2432424, NULL, NULL, NULL, 'sdcss', NULL, NULL, 'safs', NULL, NULL, 0, 0, '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'proses'),
(4, 987654, 'Selasa', '2025-05-06', '00:00:00', '', '', '', 'siti', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', 'sdfghjk', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'proses'),
(5, 65432, 'Selasa', '2025-05-14', '00:00:00', '', '', '', 'siti', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', 'sudir', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'proses'),
(6, 65432, 'Selasa', '2025-05-14', '00:00:00', '', '', '', 'siti', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', 'sudir', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'proses'),
(7, 65432, 'Rabu', '2025-05-14', '00:00:00', '', '', '', 'siti', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', 'sudir', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'terima'),
(8, 12345678, 'Rabu', '2025-05-14', '00:00:00', '', '', '', 'gua', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', 'sudir', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'terima'),
(9, 12345678, 'Rabu', '2025-05-14', '00:00:00', '', '', '', 'gua', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', 'sudir', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'proses'),
(10, 12345678, 'Rabu', '2025-05-14', '00:00:00', '', '', '', 'gua', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', 'sudir', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'proses'),
(11, 9876, 'Senin', '2025-05-14', '00:00:00', '', '', '', 'aku', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', '', '', '0000-00-00', 0, '', '', '', '', '', '', 'gk tau', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'tolak'),
(12, 19181818, 'Senin', '2025-05-28', '00:00:00', '', '', '', 'siti', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'tolak'),
(13, 111111, 'Selasa', '2025-06-05', '00:00:00', '', '', '', 'aaaaaa', '', '', 0, 0, '0', '', '', '', '', '', 0, '', '', '', '', '', 0, 0, 0, 0, '', '', '', '', 0, '', '', '', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', 0, '', '', '', '0000-00-00', '', '0', '', '', 0, 0, '', 1, 1, 1, 1, 1, 1, '', '', '', 'terima'),
(14, 2345, 'Kamis', '2025-06-05', '12:00:00', 'P3A Kabupaten Bojonegoro', 'Website', '', 'ppp', 'pp', '2025-06-05', 111, 22, 'Laki-Laki', 'islam', 'kawin', 's1', 'ss', 's', 2, 'ss', 's', 's', 'Kandung', 'Angkat', 22, 2, 2, 2, 's', 's', 's', 's', 2, '2', 'e', 'e', 'e', 'e', '2025-06-05', 0, 'Istri', '', 'f', '12:00', 'd', '', 'dd', 'd', 2, 's', 's', '', '2025-06-05', 's', 'Istri', '', 'perempuan', 2, 2, 'd', 1, 1, 1, 1, 1, 1, 'd', 'd', 'd', 'terima');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kasus`
--

CREATE TABLE `tbl_kasus` (
  `id_kasus` int(11) NOT NULL,
  `mana` varchar(100) NOT NULL,
  `nik` int(20) NOT NULL,
  `alamat` tinytext NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `hubungan` varchar(100) NOT NULL,
  `no_tlp` int(11) NOT NULL,
  `nama_korban` varchar(100) NOT NULL,
  `temp_tgl_lahir` varchar(100) NOT NULL,
  `alamat_k` tinytext NOT NULL,
  `pendidikan_k` varchar(100) NOT NULL,
  `nama_terlapor` varchar(100) NOT NULL,
  `temp_tgl_lahir_ter` varchar(100) NOT NULL,
  `alamat_ter` tinytext NOT NULL,
  `no_tlp_ter` int(11) NOT NULL,
  `siapa` tinytext NOT NULL,
  `apa_yg_terjadi` longtext NOT NULL,
  `knapa_terjadi` longtext NOT NULL,
  `tempat_terjadi` longtext NOT NULL,
  `kapan` longtext NOT NULL,
  `bagaimana` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kasus`
--

INSERT INTO `tbl_kasus` (`id_kasus`, `mana`, `nik`, `alamat`, `pekerjaan`, `hubungan`, `no_tlp`, `nama_korban`, `temp_tgl_lahir`, `alamat_k`, `pendidikan_k`, `nama_terlapor`, `temp_tgl_lahir_ter`, `alamat_ter`, `no_tlp_ter`, `siapa`, `apa_yg_terjadi`, `knapa_terjadi`, `tempat_terjadi`, `kapan`, `bagaimana`) VALUES
(2, 'df', 343, 'sf', 'fds', 'fs', 343, 'fdsf', 'dfsf', 'sfd', 'er', 'dfsdf', 'fvf', 'vdv', 34444, 'dvdv', 'xx', 'df', 'sg', 'gfb', 'fvf'),
(3, 'df', 343, 'sf', 'fds', 'fs', 343, 'fdsf', 'dfsf', 'sfd', 'er', 'dfsdf', 'fvf', 'vdv', 34444, 'dvdv', 'xx', 'df', 'sg', 'gfb', 'fvf'),
(4, '', 0, '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', ''),
(5, '', 0, '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama`, `username`, `password`, `level`) VALUES
(22, 'admin', 'admin', '$2a$12$qdw6n55.eEuev.fZ0e.xeOdVso6sXloTgxIeZV1Jv4kTjXtwy7Tuu', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` tinytext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`) VALUES
(1, 'ipin', 'admin', '$2y$10$cIcbWSmjLOjLHe96oOb.LOflJf6RotzKw/b4lc3dqIDchl9oPNYu.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kli_anak`
--
ALTER TABLE `kli_anak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kli_perempuan`
--
ALTER TABLE `kli_perempuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_kasus`
--
ALTER TABLE `tbl_kasus`
  ADD PRIMARY KEY (`id_kasus`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kli_anak`
--
ALTER TABLE `kli_anak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `kli_perempuan`
--
ALTER TABLE `kli_perempuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_kasus`
--
ALTER TABLE `tbl_kasus`
  MODIFY `id_kasus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
