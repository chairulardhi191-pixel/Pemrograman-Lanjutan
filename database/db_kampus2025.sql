-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 07:34 AM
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
-- Database: `db_kampus2025`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_dosen`
--

CREATE TABLE `tb_dosen` (
  `nidn` varchar(15) NOT NULL,
  `nama_dosen` varchar(100) DEFAULT NULL,
  `jk` enum('L','P') DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `hp` varchar(15) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_dosen`
--

INSERT INTO `tb_dosen` (`nidn`, `nama_dosen`, `jk`, `alamat`, `hp`, `jabatan`) VALUES
('0987654', 'syahira', '', 'mnstngh', '09876432', 'Dosen Tetap'),
('12345678', 'kia', '', 'matangkuli', '082365794785', 'Dosen Tetap'),
('1304079001', 'Balqis Yafis, ST, MSc', 'P', NULL, NULL, NULL),
('1305098801', 'Rahmat, M.Pd', 'L', NULL, NULL, NULL),
('1307077701', 'Ir. Mutasar, M.Kom', 'L', NULL, NULL, NULL),
('1311129102', 'Cut Lika Mestika Sandy, M.Kom', 'P', NULL, NULL, NULL),
('1312119201', 'Novia Hasdyna, M.Kom', 'P', NULL, NULL, NULL),
('1315038701', 'Amrullah, M.Kom', 'L', NULL, NULL, NULL),
('1317089202', 'Safriatullah, S.Kom., M.IT', 'L', NULL, NULL, NULL),
('1318087801', 'Dr. Zulfikar, MA', 'L', NULL, NULL, NULL),
('1318099301', 'Muhammad Haries, S.ST., MT', 'L', NULL, NULL, NULL),
('1321029401', 'Muhammad Ramadhan, M.Pd', 'L', NULL, NULL, NULL),
('1323098901', 'Asmaul Husna, M.Pd', 'P', NULL, NULL, NULL),
('1326068901', 'Ir. T. Irfan Fajri, S.Kom., M.M.S.I', 'L', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_krs`
--

CREATE TABLE `tb_krs` (
  `id_krs` int(11) NOT NULL,
  `nim` varchar(15) DEFAULT NULL,
  `kode_mk` varchar(10) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_krs`
--

INSERT INTO `tb_krs` (`id_krs`, `nim`, `kode_mk`, `semester`) VALUES
(1, '240155201309', 'UNI1111', 1),
(2, '240155201309', 'KPN1101', 1),
(3, '240155201309', 'INFT101', 1),
(4, '240155201309', 'INF1102', 1),
(5, '240155201309', 'INF1104', 1),
(6, '240155201309', 'UNI1131', 1),
(7, '240155201309', 'UNI1141', 1),
(8, '240155201309', 'UNI1151', 1),
(9, '240155201309', 'UNI1122', 2),
(10, '240155201309', 'UNI1132', 2),
(11, '240155201309', 'INF1205', 2),
(12, '240155201309', 'INF1201', 2),
(13, '240155201309', 'RKF1201', 2),
(14, '240155201309', 'INF1203', 2),
(15, '240155201309', 'INF1204', 2),
(16, '240155201309', 'UNI1142', 2),
(17, '240155201309', 'UNI1123', 3),
(18, '240155201309', 'KPD1303', 3),
(19, '240155201309', 'RKF1301', 3),
(20, '240155201309', 'KPD1302', 3),
(21, '240155201309', 'INF1301', 3),
(22, '240155201309', 'INF1303', 3),
(23, '240155201309', 'INF1302', 3),
(24, '240155201309', 'RKF1202', 3),
(25, '240155201309', 'INF1401', 4),
(26, '240155201309', 'INF1402', 4),
(27, '240155201309', 'INF1403', 4),
(28, '240155201309', 'INF1405', 4),
(29, '240155201309', 'INF1406', 4),
(30, '240155201309', 'INF1407', 4),
(31, '240155201309', 'KPD1403', 4),
(32, '240155201309', 'KPI1401', 4);

-- --------------------------------------------------------

--
-- Table structure for table `tb_mahasiswa`
--

CREATE TABLE `tb_mahasiswa` (
  `nim` varchar(15) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jk` enum('L','P') DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_mahasiswa`
--

INSERT INTO `tb_mahasiswa` (`nim`, `nama`, `jurusan`, `alamat`, `jk`, `tempat_lahir`, `tanggal_lahir`) VALUES
('240155201054', 'ANISA FADHILA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201055', 'FACHRURINA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201069', 'PUTRI NABILA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201070', 'ZAHWATUN NISA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201073', 'DIAN MUTIARA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201085', 'AKHIRUN NISA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201105', 'CUT HUSNUL AMALIA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201145', 'BAIHAQI', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201146', 'MUHAMMAD DANIL', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201247', 'RISKA AULIA AMANDA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201248', 'MUHIBBUS SAPUTRA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201249', 'M. FAUZI', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201250', 'MUHAMMAD KUSAY', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201256', 'MUHAMMAD RIDHA R', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201257', 'ZAHRATUL NABILA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201258', 'RIFA KHUMAISIA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201260', 'LATHIFUR RAHMAH', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201266', 'MUTIA SAFITRI', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201276', 'RESTI DIVA LIANA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201290', 'FAKRURRAZI', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201297', 'AFDAL', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201298', 'MUHAMMAD DINNAJAD', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201299', 'RADITYATAMA ERZA FARANDI', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201300', 'KAYLATUL HUFAIRAH', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201301', 'MALIQ ASSYFA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201302', 'FAJANNUR', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201303', 'NUR ADILA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201304', 'MUHAMMAD RIZKI ANANDA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201305', 'MUHAMMAD FURQAN', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201306', 'AHMAD BUNAYYA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201307', 'ULFIATUL KHAIRA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201308', 'PUTRA MAGISTRA', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201309', 'CHAIRUL ARDHI', 'INFORMATIKA', '', 'L', '', '0000-00-00'),
('240155201310', 'ARIFUL MAHYAR', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201311', 'MUYASIR', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201312', 'FAKRURRAZI', 'INFORMATIKA', NULL, NULL, NULL, NULL),
('240155201314', 'LIA MURSYIDA', 'INFORMATIKA', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_matakuliah`
--

CREATE TABLE `tb_matakuliah` (
  `kode_mk` varchar(10) NOT NULL,
  `nama_mk` varchar(100) DEFAULT NULL,
  `sks_teori` int(11) DEFAULT NULL,
  `sks_praktikum` int(11) DEFAULT NULL,
  `total_sks` int(11) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_matakuliah`
--

INSERT INTO `tb_matakuliah` (`kode_mk`, `nama_mk`, `sks_teori`, `sks_praktikum`, `total_sks`, `semester`) VALUES
('INF1102', 'Konsep dan Algoritma Pemrograman I (C++)', 1, 2, 3, 1),
('INF1104', 'Pengantar Bisnis IT', 2, 0, 2, 1),
('INF1111', 'bahasa arab', 2, 1, 3, 1),
('INF1201', 'Arsitektur Komputer', 2, 1, 3, 2),
('INF1203', 'Struktur Data', 2, 1, 3, 2),
('INF1204', 'Algoritma Pemrograman II (Python)', 1, 2, 3, 2),
('INF1205', 'Aljabar Linear & Matriks', 3, 0, 3, 2),
('INF1301', 'Pemrograman Berorientasi Objek', 1, 2, 3, 3),
('INF1302', 'Technopreneurship', 1, 2, 3, 3),
('INF1303', 'Sistem Operasi Komputer', 1, 2, 3, 3),
('INF1401', 'Jaringan Komputer', 1, 2, 3, 4),
('INF1402', 'Teknologi Multimedia', 1, 2, 3, 4),
('INF1403', 'Pemrograman Web', 1, 2, 3, 4),
('INF1405', 'Rekayasa Perangkat Lunak', 1, 2, 3, 4),
('INF1406', 'Machine Learning', 1, 2, 3, 4),
('INF1407', 'Desain Grafis', 0, 2, 2, 4),
('INFT101', 'Pengantar Teknologi Informasi', 3, 0, 3, 1),
('KPD1302', 'Database', 1, 2, 3, 3),
('KPD1303', 'Statistika dan Probabilitas', 3, 0, 3, 3),
('KPD1403', 'Data Mining', 1, 2, 3, 4),
('KPI1401', 'Kecerdasan Buatan', 1, 2, 3, 4),
('KPN1101', 'Pengantar Kalkulus', 2, 1, 3, 1),
('RKF1102', 'Konsep Sistem Informasi', 2, 0, 2, 1),
('RKF1201', 'Sistem Digital', 2, 0, 2, 2),
('RKF1202', 'Pengantar Robotika', 1, 2, 3, 3),
('RKF1301', 'Interaksi Manusia dan Komputer', 2, 0, 2, 3),
('UNI1111', 'Pendidikan Agama Islam I (Aqidah)', 2, 0, 2, 1),
('UNI1122', 'Pendidikan Agama Islam II (Fiqih)', 2, 0, 2, 2),
('UNI1123', 'Pendidikan Agama Islam III (Muammalah)', 2, 0, 2, 3),
('UNI1131', 'Kewarganegaraan', 2, 1, 3, 1),
('UNI1132', 'Pendidikan Pancasila', 2, 0, 2, 2),
('UNI1141', 'Bahasa Indonesia', 2, 0, 2, 1),
('UNI1142', 'Pendidikan Anti Korupsi', 2, 0, 2, 2),
('UNI1151', 'Bahasa Inggris', 2, 0, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_nilai`
--

CREATE TABLE `tb_nilai` (
  `idnilai` int(11) NOT NULL,
  `nim` bigint(12) NOT NULL,
  `kdmk` varchar(10) NOT NULL,
  `nidn` int(10) NOT NULL,
  `semester` varchar(15) NOT NULL,
  `nilaiangka` double NOT NULL,
  `nilaihuruf` varchar(2) NOT NULL,
  `keterangan` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_dosen`
--
ALTER TABLE `tb_dosen`
  ADD PRIMARY KEY (`nidn`);

--
-- Indexes for table `tb_krs`
--
ALTER TABLE `tb_krs`
  ADD PRIMARY KEY (`id_krs`);

--
-- Indexes for table `tb_mahasiswa`
--
ALTER TABLE `tb_mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indexes for table `tb_matakuliah`
--
ALTER TABLE `tb_matakuliah`
  ADD PRIMARY KEY (`kode_mk`);

--
-- Indexes for table `tb_nilai`
--
ALTER TABLE `tb_nilai`
  ADD PRIMARY KEY (`idnilai`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_krs`
--
ALTER TABLE `tb_krs`
  MODIFY `id_krs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tb_nilai`
--
ALTER TABLE `tb_nilai`
  MODIFY `idnilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
