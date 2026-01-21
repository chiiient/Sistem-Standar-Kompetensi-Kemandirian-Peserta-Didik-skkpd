-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 06, 2025 at 03:51 AM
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
-- Database: `skkpd_lite`
--

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `Id_Jurusan` char(2) NOT NULL,
  `Jurusan` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`Id_Jurusan`, `Jurusan`) VALUES
('J1', 'RPL'),
('J2', 'TKJ'),
('J3', 'AN'),
('J4', 'DKV');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `Id_Kategori` char(7) NOT NULL,
  `Kategori` enum('Wajib','Opsional') NOT NULL,
  `Sub_Kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`Id_Kategori`, `Kategori`, `Sub_Kategori`) VALUES
('KTG01', 'Wajib', 'Kurikulum Merdeka Projek P5'),
('KTG02', 'Opsional', 'Perlombaan /Kejuaraan/ Kompetisi'),
('KTG03', 'Opsional', 'Komunitas Kreatif Siswa'),
('KTG04', 'Wajib', 'Ekstra Kurikuler'),
('KTG05', 'Opsional', 'TEFA (Teaching Factory)'),
('KTG06', 'Opsional', 'Penalaran / Karya Ilmiah / Akademik'),
('KTG07', 'Opsional', 'Lainnya'),
('KTG08', 'Opsional', 'Penalaran / Organisasi Sekolah');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `Id_Kegiatan` int(5) NOT NULL,
  `Jenis_Kegiatan` varchar(50) NOT NULL,
  `Angka_Kredit` int(2) NOT NULL,
  `Id_Kategori` char(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`Id_Kegiatan`, `Jenis_Kegiatan`, `Angka_Kredit`, `Id_Kategori`) VALUES
(1, 'Project Gaya Hidup Berkelajutan', 4, 'KTG01'),
(2, 'Project Kebekerjaan', 1, 'KTG01'),
(3, 'Project Bhineka Tunggal Ika', 1, 'KTG01'),
(4, 'Juara 1 Internasional', 7, 'KTG02'),
(5, 'Harapan 2 Nasional', 2, 'KTG02'),
(6, 'Juara 1 Internal Sekolah', 3, 'KTG02'),
(7, 'Wakil Ketua Rohis', 5, 'KTG03'),
(8, 'Sekretaris Osis', 7, 'KTG03'),
(10, 'Project Baru', 2, 'KTG01'),
(11, 'Ketua Rohis', 3, 'KTG03'),
(13, 'Project Bersama', 4, 'KTG01'),
(24, 'Bendahara Rohis', 3, 'KTG03'),
(25, 'Bendahara Sehati', 5, 'KTG08');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `Nama_Lengkap` varchar(50) NOT NULL,
  `Username` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`Nama_Lengkap`, `Username`) VALUES
('kadek arie', 'ariewira'),
('Nuri Sutiyaningsih', 'nuri'),
('Putu Yenni Suryantari, S.Pd', 'yenny');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `Id_Pengguna` int(11) NOT NULL,
  `Username` varchar(20) DEFAULT NULL,
  `NIS` int(5) DEFAULT NULL,
  `Password` varchar(65) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`Id_Pengguna`, `Username`, `NIS`, `Password`) VALUES
(21, 'ariewira', NULL, '1'),
(22, 'nuri', NULL, '2'),
(23, 'yenny', NULL, '3'),
(24, NULL, 6292, 'siswa6292'),
(25, NULL, 6293, 'siswa6293'),
(26, NULL, 6294, 'siswa6294'),
(27, NULL, 6295, 'siswa6295'),
(28, NULL, 6296, 'siswa6296'),
(29, NULL, 6297, 'siswa6297');

-- --------------------------------------------------------

--
-- Table structure for table `sertifikat`
--

CREATE TABLE `sertifikat` (
  `Id_Sertifikat` int(11) NOT NULL,
  `Tanggal_Upload` date NOT NULL,
  `Catatan` varchar(100) DEFAULT NULL,
  `Sertifikat` varchar(150) NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Tanggal_Status_Berubah` date DEFAULT NULL,
  `NIS` int(5) NOT NULL,
  `Id_Kegiatan` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `NIS` int(5) NOT NULL,
  `No_Absen` int(2) NOT NULL,
  `Nama_Siswa` varchar(50) NOT NULL,
  `No_Telp` varchar(15) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `Id_Jurusan` char(2) NOT NULL,
  `Kelas` int(3) NOT NULL,
  `Angkatan` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`NIS`, `No_Absen`, `Nama_Siswa`, `No_Telp`, `Email`, `Id_Jurusan`, `Kelas`, `Angkatan`) VALUES
(6292, 1, 'Albert Made Marvell Adnyana', '089644952917', 'writeforaby@gmail.com', 'J2', 1, 2024),
(6293, 2, 'Alif Rizki Raditya', '081239801107', 'alifrizky286@gmail.com', 'J4', 1, 2024),
(6294, 3, 'Ariza Falah Subyantoro', '082145584677', 'ariza.subyantoro@gmail.com', 'J2', 1, 2024),
(6295, 4, 'Aurelio Fransiskus Sinartaa', '089516724229', 'aureliofs01@gmail.com', 'J1', 1, 2025),
(6296, 5, 'Bezaleel Elderoy Sulastiyo', '08977303987', 'bezaleelelderoys@gmail.com', 'J1', 1, 2024),
(6297, 6, 'Chien Shevanya Lie', '082144049709', 'chienshevanyalie@gmail.com', 'J1', 1, 2024),
(6298, 7, 'Faiz Zaidan Hadi', '085738170030', 'faizzaidanhadi007@gmail.com', 'J4', 1, 2024),
(6299, 8, 'Helmi Malik Nur Robi', '08990420398', 'codename.mee@gmail.com', 'J1', 1, 2024),
(6300, 9, 'Henri Saputra', '082146357077', 'hs5565566@gmail.com', 'J1', 1, 2024),
(6301, 10, 'I Gede Made Paramartha Nugraha', '081239330607', 'paramartha1307@gmail.com', 'J4', 1, 2024),
(6302, 11, 'I Gede Sheva Putrayana', '08980588086', 'seavweb@gmail.com', 'J1', 2, 2023),
(6303, 12, 'I Gusti Agung Putu Aswinanta Wikrama', '085739285687', 'nntxwww@gmail.com', 'J1', 2, 2023),
(6304, 13, 'I Gusti Ngurah Pranajaya Udiartha', '081934996141', 'gejeee14@gmail.com', 'J1', 2, 2023),
(6306, 14, 'I Made Seva Santepi Putra Winata', '081338369652', 'sevawinata@gmail.com', 'J2', 2, 2023),
(6307, 15, 'I Putu Adita Pratama', '085903627353', 'aditapratama654@gmail.com', 'J1', 3, 2022),
(6308, 16, 'I Putu Gede Deva Suka Dian Pratama', '087757862060', 'putudeva49@gmail.com', 'J1', 3, 2022),
(6309, 17, 'Ida Bagus Dwiya Kusala Mahari Prabhaswara', '082145280323', 'maharikusala@gmail.com', 'J1', 3, 2022),
(6310, 18, 'Komang Krisna Puspanta', '087754766536', 'ikomangkrisna40@gmail.com', 'J4', 3, 2022),
(6311, 19, 'Krisna Septiadji Suhaya', '081337858322', 'krisnaseptiaji@gmail.com', 'J1', 3, 2022),
(6312, 20, 'Lulu Ilyana Lintang Az-zahra', '081363716909', 'luluilyanaaz.9107@gmail.com', 'J1', 3, 2022),
(6313, 21, 'M.Hidayatullah', '081237278762', 'hidayat04191@gmail.com', 'J1', 3, 2022),
(6314, 22, 'Muhammad Jaffan Hanindito', '085772209371', 'haninditoj@gmail.com', 'J4', 3, 2022),
(6315, 23, 'Ni Kadek Sherly Cempaka Dewi', '081529942897', 'sherlycempaka@icloud.com', 'J1', 3, 2022),
(6318, 25, 'Satria Bela Pratama', '085157099482', 'codewithsatria@gmail.com', 'J1', 3, 2022),
(6319, 26, 'Vania Bella Amadea', '089524649718', 'amadeabella007@gmail.com', 'J1', 3, 2022),
(6325, 1, 'nuri', '081', 'nuri@gmail.com', 'J2', 4, 2024),
(6626, 27, 'Ida Ayu Lalita Putri Gama', '087755725057', 'lalitaputri2429@gmail.com', 'J1', 3, 2022);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`Id_Jurusan`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`Id_Kategori`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`Id_Kegiatan`),
  ADD KEY `FK_kegiatan_kategori` (`Id_Kategori`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`Username`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`Id_Pengguna`),
  ADD KEY `FK_pengguna_pegawai` (`Username`),
  ADD KEY `FK_pengguna_siswa` (`NIS`);

--
-- Indexes for table `sertifikat`
--
ALTER TABLE `sertifikat`
  ADD PRIMARY KEY (`Id_Sertifikat`),
  ADD KEY `FK_sertifikat_siswa` (`NIS`),
  ADD KEY `FK_sertifikat_kegiatan` (`Id_Kegiatan`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`NIS`),
  ADD KEY `FK_siswa_jurusan` (`Id_Jurusan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `Id_Kegiatan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `Id_Pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `sertifikat`
--
ALTER TABLE `sertifikat`
  MODIFY `Id_Sertifikat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `FK_kegiatan_kategori` FOREIGN KEY (`Id_Kategori`) REFERENCES `kategori` (`Id_Kategori`);

--
-- Constraints for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `FK_pengguna_pegawai` FOREIGN KEY (`Username`) REFERENCES `pegawai` (`Username`),
  ADD CONSTRAINT `FK_pengguna_siswa` FOREIGN KEY (`NIS`) REFERENCES `siswa` (`NIS`);

--
-- Constraints for table `sertifikat`
--
ALTER TABLE `sertifikat`
  ADD CONSTRAINT `FK_sertifikat_kegiatan` FOREIGN KEY (`Id_Kegiatan`) REFERENCES `kegiatan` (`Id_Kegiatan`),
  ADD CONSTRAINT `FK_sertifikat_siswa` FOREIGN KEY (`NIS`) REFERENCES `siswa` (`NIS`);

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `FK_siswa_jurusan` FOREIGN KEY (`Id_Jurusan`) REFERENCES `jurusan` (`Id_Jurusan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
