-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2022 at 03:52 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pelanggaran`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id_admin` varchar(15) NOT NULL,
  `nama_admin` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(15) NOT NULL,
  `status` varchar(15) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`id_admin`, `nama_admin`, `email`, `telepon`, `username`, `password`, `status`, `keterangan`) VALUES
('ADM01', 'Arief ichwan fanani', 'arief@gmail.com', '081212121212', 'arief', 'a', 'Aktif', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `tb_code`
--

CREATE TABLE `tb_code` (
  `id_code` int(8) NOT NULL,
  `point` varchar(100) NOT NULL,
  `jenis` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_code`
--

INSERT INTO `tb_code` (`id_code`, `point`, `jenis`) VALUES
(2, '5', 'Wajib mengikuti tadarus setiap jam pertama'),
(3, '5', 'Keterlambatan mengikuti upacara bendera'),
(4, '5', 'Terlambat masuk setelah istirahat'),
(5, '5', 'Keterlambat mengikuti shalat Zuhur Berjamaah'),
(6, '5', 'Izin keluar ketika KBM berlangsung dan tidak kembali'),
(7, '5', 'Setiap tidak masuk tanpa keterangan'),
(8, '5', 'Tidak masuk dengan membuat keterangan palsu'),
(9, '5', 'Setiap membolos jam pelajaran'),
(10, '5', 'Setiap tidak mengikuti kegiatan ekskul pilihan tanpa keterangan'),
(11, '5', 'Setiap tidak mengikuti kegiatan ekskul wajib tanpa keterangan'),
(12, '5', 'Tidak memakai seragam'),
(13, '5', 'Memakai seragam tidak rapih/tidak dimasukkan'),
(14, '5', 'Tidak mengenakan topi upacara pada waktu mengikuti upacara'),
(15, '5', 'Memakai sepatu sandal/sandal atau sepatu dibuat sandal'),
(16, '5', 'Tidak memakai sepatu hitam polos'),
(17, '5', 'Memakai pakaian ketat (Jangkis dan Baggy) '),
(18, '5', 'Khusus untuk putri mengenakan baju tangan pendek dan tidak memakai jilbab'),
(19, '5', 'Memakai topi yang bukan topi sekolah dilingkungan madrasah'),
(20, '5', 'Memakai celana cutbray/sobek atau celana cingkrang'),
(21, '5', 'Tidak memakai bed OSIS/Lokasi/Papap nama/Seragam Madrasah/Batik/Seragam Olah Raga'),
(22, '5', 'Tidak memakai kaos kaki putih 3/4 betis'),
(23, '5', 'Memakai jaket jaket/rompi/sweater, kecuali sakit dengan keterangan dokter'),
(24, '5', 'Memakai ikat pinggang bukan hitam/besar'),
(25, '5', 'Tidak mengenakan pakaian seragam muslim/muslimah pada hari jumat'),
(26, '5', 'Memakai seragam muslimah tidak sesuai dengan ketentuan madrasah'),
(27, '5', 'Memakai seragam olahraga pada waktu mengikuti KBM bukan Penjasorkes'),
(28, '5', 'Berhias berlebihan bagi putri'),
(29, '5', 'Siswa putra memakai gelang,kalung, tindik, dll'),
(30, '5', 'Siswa putra rambut menutup kerah kemeja/telinga'),
(31, '5', 'Rambut dipotong tapi tidak rapi atau pakai jel'),
(32, '5', 'Rambut dicat'),
(33, '5', 'Mengeluarkan kata-kata tidak senonoh sesama siswa'),
(34, '5', 'Mengeluarkan kata-kata tidak senonoh dihadapan/didengar orang tua'),
(35, '5', 'Menyakiti perasaan orang lain'),
(36, '5', 'Mengancam sesama siswa/guru'),
(37, '5', 'Mencuri'),
(38, '5', 'Menerima tamu pada saat belajar tanpa seizin guru didalam kelas'),
(39, '5', 'Siswa masuk kelas lain tanpa seizin guru didalam kelas'),
(40, '5', 'Berbohong pada orang tua/guru'),
(41, '5', 'Berpacaran'),
(42, '5', 'Melawan Orang tua/guru'),
(43, '5', 'Pulang terlambat tanpa pemberitahuan dari madrasah'),
(44, '5', 'Nongkrong diwarung/Mall/Supermarket/Warnet/Game Centre mamakai seragam madrasah'),
(45, '5', 'Mengotori, mencoret-coret milik sekolah, guru, karyawan, teman dan orang lain'),
(46, '5', 'Membawa tip ex '),
(47, '5', 'Merusak benda milik sekolah, guru dan teman '),
(48, '5', 'Bermusuhan dengan teman di dalam atau di luar kelas'),
(49, '5', 'Membuat kegaduhan di dalam kelas pada saat PBM berlangsung '),
(50, '5', 'Melompati pagar sekolah untuk keluar/masuk '),
(51, '5', 'Tidak melaksanakan tugas K3/Piket Kelas '),
(52, '5', 'Membawa HP berkamera, tanpa seizin guru untuk kepentingan pembelajaran yang dibuktikan dengan surat keterangan'),
(53, '5', 'Mengaktifkan HP pada saat belajar'),
(54, '5', 'Tidak membaca Al Qur’an pada saat kegiatan tadarus (malah bermain-main atau mengerjakan PR saat tadarus) '),
(55, '5', 'Melakukan aktifitas di luar belajar di dalam kelas (misal bermain bola, bermain kartu, melempar-lempar kapur) '),
(56, '5', 'Berada di luar kelas pada saat pelajaran efektif'),
(57, '5', 'Tidak tertib pada waktu mengikuti upacara '),
(58, '5', 'Keluar kelas pada saat pergantian jam pelajaran, kecuali seizin guru atau untuk kepentingan pemanggilan guru oleh pengurus kelas'),
(59, '5', 'Membawa rokok ke dalam sekolah'),
(60, '5', 'Menghisap rokok di dalam sekolah/sekitar sekolah'),
(61, '5', 'Membawa buku, majalah, stensil, kaset, CD dan foto porno '),
(62, '5', 'Menjual belikan buku, majalah, stensil, CD dan foto porno '),
(63, '5', 'Melihat foto, kaset dan CD porno '),
(64, '5', 'Membawa senjata tajam/api tanpa izin '),
(65, '5', 'Memperjual belikan senjata tajam/api '),
(66, '5', 'Menggunakan senjata tajam/api untuk melukai orang lain '),
(67, '5', 'Mabuk di sekolah '),
(68, '5', 'Membawa narkoba/minuman keras ke sekolah '),
(69, '5', 'Menggunakan narkoba, minuman keras di dalam atau di luar sekolah '),
(70, '5', 'Berkelahi/tawuran dengan siswa sekolah lain '),
(71, '5', 'Berkelahi antar siswa/kelas MA. Al-Muddatsiriyah dan berdampak luas '),
(72, '5', 'Berkelahi antar siswa MA. Al-Muddatsiriyah dan tidak berdampak luas '),
(73, '5', 'Menjadi provokator perkelahian'),
(74, '5', 'Mengancam dan mengintimidasi kepala sekolah, guru dan karyawan '),
(75, '5', 'Menganiaya, mengeroyok kepala sekolah, guru dan karyawan '),
(76, '5', 'Menjadi provokator untuk melawan guru, kepala sekolah dan karyawan '),
(77, '5', 'Mengancam dan mengintimidasi kepada salah seorang siswa atau kelompok siswa MA. Al-Muddatsiriyah '),
(78, '5', 'Mengganggu teman yang sedang menjalankan ibadah '),
(79, '5', 'Mengejek atau mengintimidasi teman yang berbeda agama'),
(80, '5', 'Keterlambatan masuk jam pertama setelah 5 menit bel berbunyi');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kelas`
--

CREATE TABLE `tb_kelas` (
  `id_kelas` int(8) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `nama_wali_kelas` varchar(30) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_kelas`
--

INSERT INTO `tb_kelas` (`id_kelas`, `kelas`, `jurusan`, `nama_wali_kelas`, `keterangan`) VALUES
(10, 'Dua Belas', 'Teknik Komputer Jaringan', 'Tegar Prasetyo', ''),
(11, 'Sebelas', 'Farmasi Kesehatan', 'Arif Rifai', '-'),
(12, 'Sebelas', 'Teknik Komputer Jaringan', 'Khoirunisa', '-'),
(13, 'Sepuluh', 'Teknologi Laboratorium Medik', 'Zeta Adha', '-'),
(18, 'Sepuluh', 'Teknik Komputer Jaringan', 'Nuni Setiarmi', 'z'),
(19, 'Tujuh', 'Lainnya', 'aing macan', '-'),
(20, 'Sepuluh', 'Lainnya', 'Tegar Prasetyo', '-a'),
(21, 'Sepuluh', 'Teknik Komputer Jaringan', 'Tegar Prasetyo', '-'),
(22, 'Sepuluh', 'Teknik Komputer Jaringan', 'Arif Rifai', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pelanggaran`
--

CREATE TABLE `tb_pelanggaran` (
  `id_pelanggaran` int(15) NOT NULL,
  `nisn` varchar(15) NOT NULL,
  `id_code` int(8) NOT NULL,
  `jumlah` int(8) NOT NULL,
  `point` varchar(8) NOT NULL,
  `subpoint` int(8) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `catatan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_siswa`
--

CREATE TABLE `tb_siswa` (
  `nisn` varchar(15) NOT NULL,
  `nama_siswa` varchar(35) NOT NULL,
  `point` varchar(8) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `jurusan` varchar(35) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `email` varchar(30) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `status` varchar(20) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_siswa`
--

INSERT INTO `tb_siswa` (`nisn`, `nama_siswa`, `point`, `kelas`, `jurusan`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `email`, `telepon`, `status`, `keterangan`) VALUES
('100010', 'Yemi', '100', 'Dua Belas', 'Teknik Komputer Jaringan', '0000-00-00', 'Laki-laki', 'Jl.Raya Lenteng Agung', 'yemi@gmail.com', '82354546780', 'Aktif', 'Import Datalatih File datasiswa.xls ke '),
('100011', 'Ahmad Dhani', '100', 'Sebelas', 'Teknik Komputer Jaringan', '0000-00-00', 'Laki-laki', 'Jl.Raya Lenteng Agung', 'ahmaddhani@gmail.com', '85766465462', 'Aktif', 'Import Datalatih File datasiswa.xls ke '),
('100012', 'Ari Lasso', '100', 'Sepuluh', 'Teknik Komputer Jaringan', '0000-00-00', 'Laki-laki', 'Jl.Raya Lenteng Agung', 'admin@gmail.com', '85767789865', 'Aktif', 'Import Datalatih File datasiswa.xls ke '),
('123343', 'Arief ichwan', '100', 'Sembilan', 'Teknik Komputer Jaringan', '0000-00-00', 'Laki-laki', 'Jl.Raya Lenteng Agung', 'admin@gmail.com', '85767789867', 'Aktif', 'Import Datalatih File datasiswa.xls ke '),
('123455', 'Nipuyuu Yeyy', '100', 'Dua belas', 'Teknik Komputer Jaringan', '0000-00-00', 'Perempuan', 'Jl.Raya Lenteng Agung', 'admin@gmail.com', '86789489247', 'Aktif', 'Import Datalatih File datasiswa.xls ke ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tb_code`
--
ALTER TABLE `tb_code`
  ADD PRIMARY KEY (`id_code`);

--
-- Indexes for table `tb_kelas`
--
ALTER TABLE `tb_kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `tb_pelanggaran`
--
ALTER TABLE `tb_pelanggaran`
  ADD PRIMARY KEY (`id_pelanggaran`);

--
-- Indexes for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD PRIMARY KEY (`nisn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_code`
--
ALTER TABLE `tb_code`
  MODIFY `id_code` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `tb_kelas`
--
ALTER TABLE `tb_kelas`
  MODIFY `id_kelas` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tb_pelanggaran`
--
ALTER TABLE `tb_pelanggaran`
  MODIFY `id_pelanggaran` int(15) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
