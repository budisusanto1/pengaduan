-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2026 at 05:42 PM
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
-- Database: `pengaduan`
--

-- --------------------------------------------------------

--
-- Table structure for table `form`
--

CREATE TABLE `form` (
  `id_form` int(11) NOT NULL,
  `deskripsi` varchar(50) DEFAULT NULL,
  `route` varchar(50) DEFAULT NULL,
  `jenis_form` varchar(50) DEFAULT NULL,
  `status_delete` int(11) NOT NULL DEFAULT 0,
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `form`
--

INSERT INTO `form` (`id_form`, `deskripsi`, `route`, `jenis_form`, `status_delete`, `icon`) VALUES
(1, 'Input Pengaduan', 'pengaduan', 'input', 0, 'fa fa-warning'),
(2, 'List Pengaduan', 'manage-pengaduan', 'table', 0, 'fa-solid fa-exclamation'),
(3, 'Hak Akses', 'hak-akses', 'input', 0, 'fas fa-key'),
(14, 'My Logs', 'my-logs', 'table', 0, 'fas fa-user-clock'),
(15, 'Log Activity', 'log-activity', 'table', 0, 'fas fa-history'),
(16, 'All Data', 'tampildata', 'table', 0, 'fa-solid fa-table'),
(17, 'Input Data', 'formdata', 'input', 0, 'fa-solid fa-pen');

-- --------------------------------------------------------

--
-- Table structure for table `group_form`
--

CREATE TABLE `group_form` (
  `id_form` varchar(50) NOT NULL,
  `id_level` varchar(50) NOT NULL,
  `can_read` bit(1) DEFAULT NULL,
  `can_create` bit(1) DEFAULT NULL,
  `can_approve` bit(1) DEFAULT NULL,
  `status_delete` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `group_form`
--

INSERT INTO `group_form` (`id_form`, `id_level`, `can_read`, `can_create`, `can_approve`, `status_delete`) VALUES
('1', '1', b'0', b'0', b'0', 0),
('1', '3', b'0', b'0', b'0', 0),
('14', '1', b'1', b'1', b'1', 0),
('14', '11', b'1', b'1', b'1', 0),
('14', '2', b'1', b'1', b'1', 0),
('14', '3', b'1', b'1', b'1', 0),
('15', '1', b'1', b'1', b'1', 0),
('16', '1', b'1', b'1', b'1', 0),
('17', '1', b'0', b'0', b'0', 0),
('2', '1', b'1', b'1', b'1', 0),
('2', '11', b'0', b'0', b'1', 0),
('2', '2', b'0', b'1', b'0', 0),
('2', '3', b'1', b'0', b'0', 0),
('3', '1', b'0', b'0', b'0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `nip` varchar(20) DEFAULT NULL,
  `nama_guru` varchar(100) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `jenis_kelamin` enum('perempuan','laki-laki') NOT NULL,
  `jabatan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `nip`, `nama_guru`, `id_user`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `jenis_kelamin`, `jabatan`) VALUES
(10, '8573737', 'Miftahul Ilmi', 52, 'Batam', '1994-02-20', 'sdfghjkl', '23526426624', 'laki-laki', 1),
(11, '233223323', 'Dedi Prianto Ginting', 54, 'OFbefadf', '1997-09-26', 'erewsdfdfdwsdf', '23212121212123', 'laki-laki', 2);

-- --------------------------------------------------------

--
-- Table structure for table `hak_akses_user`
--

CREATE TABLE `hak_akses_user` (
  `id_hak_akses` int(11) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `id_level` varchar(50) NOT NULL,
  `status_delete` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `hak_akses_user`
--

INSERT INTO `hak_akses_user` (`id_hak_akses`, `id_user`, `id_level`, `status_delete`) VALUES
(1, '51', '1', 0),
(5, '52', '2', 0),
(6, '53', '3', 0),
(7, '54', '11', 0);

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `nama_jurusan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`) VALUES
(5, 'RPL');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`) VALUES
(9, '12');

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id_level` int(11) NOT NULL,
  `nama_level` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id_level`, `nama_level`) VALUES
(1, 'Admin'),
(2, 'WaliKelas'),
(3, 'Siswa'),
(11, 'Kesiswaan/BK');

-- --------------------------------------------------------

--
-- Table structure for table `log_activity`
--

CREATE TABLE `log_activity` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `what_happen` text NOT NULL,
  `happens_at` datetime NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_activity`
--

INSERT INTO `log_activity` (`id_log`, `id_user`, `what_happen`, `happens_at`, `ip_address`) VALUES
(21, 51, '', '2026-01-21 22:14:42', ''),
(22, 51, '', '2026-01-21 22:16:15', ''),
(23, 51, 'Edit form 1: Input Pengaduann', '2026-01-21 22:18:29', '::1'),
(24, 51, 'Menambahkan form baru: My Logs', '2026-01-21 22:35:34', '::1'),
(25, 51, 'Menambahkan form baru: Log Activity', '2026-01-21 22:36:03', '::1'),
(26, 51, 'Menambahkan form baru: All Data', '2026-01-21 22:38:53', '::1'),
(27, 51, 'Menambahkan form baru: Input Data', '2026-01-21 22:39:26', '::1'),
(28, 51, 'Edit form 16: All Data', '2026-01-21 22:39:46', '::1'),
(29, 51, 'Edit level 2: WaliKelas dengan permissions', '2026-01-21 22:41:11', '::1'),
(30, 51, 'Membuat level baru: Kesiswaan/BK dengan permissions', '2026-01-21 22:41:34', '::1'),
(31, 51, 'Edit level 3: Siswa dengan permissions', '2026-01-21 22:42:40', '::1'),
(32, 51, 'Edit level 1: Admin dengan permissions', '2026-01-21 22:43:01', '::1'),
(33, 51, 'Assign level 11 ke user 54', '2026-01-21 22:43:08', '::1'),
(34, 51, 'Edit level 3: Siswa dengan permissions', '2026-01-21 22:54:15', '::1'),
(35, 51, 'Edit level 2: WaliKelas dengan permissions', '2026-01-21 22:54:29', '::1'),
(36, 51, 'Edit level 11: Kesiswaan/BK dengan permissions', '2026-01-21 22:54:42', '::1'),
(37, 51, 'Edit level 3: Siswa dengan permissions', '2026-01-21 22:55:02', '::1'),
(38, 51, 'Edit level 11: Kesiswaan/BK dengan permissions', '2026-01-21 22:55:18', '::1'),
(39, 51, 'User KF logged out', '2026-01-21 22:56:16', '::1'),
(40, 53, 'User Ryuku logged in successfully', '2026-01-21 22:59:28', '::1'),
(41, 53, 'User Ryuku submitted a new complaint: testtestt', '2026-01-21 23:05:43', '::1'),
(42, 53, 'User Ryuku submitted a new complaint: erm ok bisa', '2026-01-21 23:15:31', '::1'),
(43, 53, 'User Ryuku logged out', '2026-01-21 23:22:35', '::1'),
(44, 52, 'User Pak If logged in successfully', '2026-01-21 23:22:49', '::1'),
(45, 52, 'User Pak If logged out', '2026-01-21 23:24:41', '::1'),
(46, 51, 'User KF logged in successfully', '2026-01-21 23:24:49', '::1'),
(47, 51, 'Edit form 1: Input Pengaduan', '2026-01-21 23:24:59', '::1'),
(48, 51, 'Edit level 2: WaliKelas dengan permissions', '2026-01-21 23:25:12', '::1'),
(49, 51, 'Edit level 11: Kesiswaan/BK dengan permissions', '2026-01-21 23:25:23', '::1'),
(50, 51, 'User KF logged out', '2026-01-21 23:25:26', '::1'),
(51, 52, 'User Pak If logged in successfully', '2026-01-21 23:25:48', '::1'),
(52, 52, 'User Pak If logged out', '2026-01-21 23:33:59', '::1'),
(53, 54, 'User Pak Dedi logged in successfully', '2026-01-21 23:34:13', '::1'),
(54, 54, 'User Pak Dedi logged out', '2026-01-21 23:40:30', '::1'),
(55, 54, 'User Pak Dedi logged in successfully', '2026-01-21 23:40:37', '::1'),
(56, 54, 'User Pak Dedi logged out', '2026-01-21 23:41:59', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id_pengaduan` int(11) NOT NULL,
  `id_pelapor` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `kronologi` text NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp(),
  `status` enum('diajukan','disetujui','ditindak','ditutup') NOT NULL,
  `anonim` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id_pengaduan`, `id_pelapor`, `judul`, `kronologi`, `lokasi`, `tanggal`, `status`, `anonim`) VALUES
(1, 10, 'Pengucilan', 'Terjadi penuduhan di kelas dimana banyak murid mengucilkan dan mengolok-olokan seorang siswa. terjadi disaat waktu istirahat.', 'Kelas', '2026-01-21', 'ditutup', 1),
(2, 10, 'testtestt', 'testsetst', 'tetst', '2026-01-21', 'ditutup', 0),
(3, 10, 'erm ok bisa', 'coba gini', 'rumah', '2026-01-21', 'diajukan', 0);

-- --------------------------------------------------------

--
-- Table structure for table `rombel`
--

CREATE TABLE `rombel` (
  `id_rombel` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `nama_rombel` varchar(50) NOT NULL,
  `id_guru` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `rombel`
--

INSERT INTO `rombel` (`id_rombel`, `id_kelas`, `id_jurusan`, `nama_rombel`, `id_guru`) VALUES
(5, 9, 5, 'RPL 12 B', 10);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `id_rombel` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `jenis_kelamin` enum('perempuan','laki-laki') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama_siswa`, `id_rombel`, `id_user`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `jenis_kelamin`) VALUES
(10, '23161014', 'Engeline Chairine', 5, 53, 'Batam', '2008-10-16', 'Baloi Raya Blok B  8', '085668499103', 'perempuan');

-- --------------------------------------------------------

--
-- Table structure for table `tindak_lanjut`
--

CREATE TABLE `tindak_lanjut` (
  `id_tindak` int(11) NOT NULL,
  `id_pengaduan` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `catatan` text NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp(),
  `foto_bukti` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tindak_lanjut`
--

INSERT INTO `tindak_lanjut` (`id_tindak`, `id_pengaduan`, `id_guru`, `catatan`, `tanggal`, `foto_bukti`) VALUES
(1, 1, 10, 'baik, akan segera ditangani', '2026-01-21', ''),
(2, 2, 11, 'oke', '2026-01-21', '1769013654_d491b484932e24fd08fa.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `level` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`, `level`, `foto`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`, `token`, `expiry`) VALUES
(51, 'KF', 'KF@gmail.com', 'f457c545a9ded88f18ecee47145a72c0', 1, NULL, '2026-01-20 13:07:23', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(52, 'Pak If', 'Miftahul@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 2, NULL, '2026-01-20 13:30:10', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(53, 'Ryuku', 'Ryukusune@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 3, NULL, '2026-01-21 19:06:04', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(54, 'Pak Dedi', 'test@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 11, NULL, '2026-01-21 19:45:36', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `form`
--
ALTER TABLE `form`
  ADD PRIMARY KEY (`id_form`) USING BTREE;

--
-- Indexes for table `group_form`
--
ALTER TABLE `group_form`
  ADD PRIMARY KEY (`id_form`,`id_level`) USING BTREE;

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`) USING BTREE;

--
-- Indexes for table `hak_akses_user`
--
ALTER TABLE `hak_akses_user`
  ADD PRIMARY KEY (`id_hak_akses`) USING BTREE;

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`) USING BTREE;

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`) USING BTREE;

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`) USING BTREE;

--
-- Indexes for table `log_activity`
--
ALTER TABLE `log_activity`
  ADD PRIMARY KEY (`id_log`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`);

--
-- Indexes for table `rombel`
--
ALTER TABLE `rombel`
  ADD PRIMARY KEY (`id_rombel`) USING BTREE;

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`) USING BTREE,
  ADD UNIQUE KEY `nis` (`nis`) USING BTREE;

--
-- Indexes for table `tindak_lanjut`
--
ALTER TABLE `tindak_lanjut`
  ADD PRIMARY KEY (`id_tindak`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `form`
--
ALTER TABLE `form`
  MODIFY `id_form` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `hak_akses_user`
--
ALTER TABLE `hak_akses_user`
  MODIFY `id_hak_akses` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `log_activity`
--
ALTER TABLE `log_activity`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id_pengaduan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rombel`
--
ALTER TABLE `rombel`
  MODIFY `id_rombel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tindak_lanjut`
--
ALTER TABLE `tindak_lanjut`
  MODIFY `id_tindak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
