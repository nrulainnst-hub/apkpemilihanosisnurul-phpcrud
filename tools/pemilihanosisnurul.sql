-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 21, 2026 at 02:11 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pemilihanosisnurul`
--

-- --------------------------------------------------------

--
-- Table structure for table `detailpemilihan`
--

CREATE TABLE `detailpemilihan` (
  `iddetailpemilihan` int NOT NULL,
  `idpemilihan` int NOT NULL,
  `idkandidat` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detailpemilihan`
--

INSERT INTO `detailpemilihan` (`iddetailpemilihan`, `idpemilihan`, `idkandidat`) VALUES
(1, 7, NULL),
(2, 8, NULL),
(3, 9, NULL),
(4, 10, NULL),
(5, 11, NULL),
(6, 12, NULL),
(7, 13, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `idguru` int NOT NULL,
  `namaguru` varchar(50) NOT NULL,
  `nip` varchar(30) NOT NULL,
  `statuspemilih` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`idguru`, `namaguru`, `nip`, `statuspemilih`) VALUES
(1, 'Rizky Pratama', '198705152010011001', 'belum'),
(2, 'Shifa Aulia', '198705152010011001', 'belum');

-- --------------------------------------------------------

--
-- Table structure for table `kandidat`
--

CREATE TABLE `kandidat` (
  `idkandidat` int NOT NULL,
  `idkategori` int NOT NULL,
  `nomorurut` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `visi` varchar(500) NOT NULL,
  `misi` varchar(500) NOT NULL,
  `foto` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kandidat`
--

INSERT INTO `kandidat` (`idkandidat`, `idkategori`, `nomorurut`, `nama`, `visi`, `misi`, `foto`) VALUES
(1, 1, 1, 'ridho salman ', 'visi :  Menjadikan OSIS SMK sebagai pelopor utama dalam mencetak generasi siswa yang kompeten, berkarakter profesional, dan siap bersaing di dunia industri global.\r\n', 'misi : 1. Membangun kerja sama dengan alumni dan pihak luar untuk mengadakan program pelatihan kerja (soft skill dan hard skill).\r\n   2. Mendorong peningkatan prestasi siswa dalam Lomba Kompetensi Siswa (LKS) serta ajang bakat lainnya di tingkat nasional.\r\n   3. Memimpin organisasi secara transparan, adil, dan mengutamakan musyawarah dalam setiap pengambilan keputusan.', 'ridho1.jpg'),
(2, 1, 2, 'habibi', 'visi : Mewujudkan OSIS SMK yang inklusif, berbasis teknologi informasi, dan mandiri secara ekonomi melalui pengembangan jiwa kewirausahaan siswa.', 'misi : 1. Menggagas digitalisasi program kerja OSIS untuk mempermudah penyaluran aspirasi dan publikasi karya siswa.\r\n   2. Mengoptimalkan potensi unit produksi sekolah sebagai sarana belajar bisnis nyata bagi seluruh jurusan.\r\n   3. Menjadi role model dalam penerapan literasi digital yang bijak dan produktif di lingkungan sekolah.', 'habibi6.jpg'),
(3, 1, 3, 'kayla', 'visi : Menjadikan OSIS SMK sebagai pusat pembentukan karakter siswa yang berakhlak mulia, disiplin tinggi, dan berwawasan lingkungan berdasarkan nilai Pancasila.', 'misi : 1. Mengintegrasikan nilai-nilai keagamaan dan toleransi dalam setiap kegiatan besar yang diselenggarakan sekolah.\r\n   2. Menegakkan budaya disiplin positif dan etos kerja tinggi di kalangan pengurus OSIS agar menjadi teladan bagi siswa lain.\r\n   3. Menggalakkan gerakan sekolah hijau (green campus) yang berkolaborasi dengan program kebersihan lingkungan.\r\n', 'kayla2.jpg'),
(4, 2, 1, 'amanda', 'visi : Mewujudkan internal OSIS yang solid, responsif, dan mampu menyatukan seluruh kompetensi keahlian (jurusan) tanpa ada kesenjangan.', 'misi : 1. Memastikan perwakilan dari setiap jurusan terlibat aktif dan mendapat porsi yang adil dalam kepanitiaan acara sekolah.\r\n   2. Mengawasi dan mengevaluasi jalannya program kerja bidang agar tetap berjalan sesuai jadwal yang ditentukan Ketua.\r\n   3. Menciptakan ruang komunikasi yang santai namun solutif untuk menyelesaikan konflik internal pengurus.\r\n', 'amanda3.jpg'),
(5, 2, 2, 'juwanda', 'visi :  Menjadikan OSIS sebagai sahabat siswa yang mendengarkan, mengayomi, dan cepat tanggap terhadap segala keluhan demi kenyamanan belajar.', 'misi : 1. Menyediakan sistem kotak saran digital dan forum bulanan untuk menampung ide serta kritik dari seluruh siswa.\r\n   2. Menjembatani komunikasi yang harmonis dan efektif antara siswa, pengurus organisasi, dan pihak guru/sekolah.\r\n   3. Mendukung penuh kegiatan ekstrakurikuler agar sarana dan prasarana hobi siswa terpenuhi dengan baik.\r\n', 'juwanda4.jpg'),
(6, 2, 3, 'azkia', 'visi : Mewujudkan OSIS yang cekatan, kreatif dalam mengeksekusi program, serta aktif menjalin kolaborasi antar-organisasi di sekolah (Pramuka, PMR, Rohis, dll).', 'misi : 1. Mengemas kegiatan tahunan sekolah dengan konsep yang lebih segar, seru, dan relevan dengan tren anak muda saat ini.\r\n   2. Membangun proyek kolaborasi lintas organisasi (Event Gabungan) demi menghemat anggaran dan mempererat kebersamaan.\r\n   3. Mengelola administrasi dan keuangan organisasi secara rapi, hemat, dan dapat dipertanggungjawabkan kapan saj', 'azkia5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `idkategori` int NOT NULL,
  `namakategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`idkategori`, `namakategori`) VALUES
(1, 'Ketua'),
(2, 'Wakil Ketua');

-- --------------------------------------------------------

--
-- Table structure for table `pemilihan`
--

CREATE TABLE `pemilihan` (
  `idpemilihan` int NOT NULL,
  `iduser` int DEFAULT NULL,
  `idsiswa` int DEFAULT NULL,
  `idguru` int DEFAULT NULL,
  `idkandidat` int DEFAULT NULL,
  `tanggalpemilihan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pemilihan`
--

INSERT INTO `pemilihan` (`idpemilihan`, `iduser`, `idsiswa`, `idguru`, `idkandidat`, `tanggalpemilihan`) VALUES
(7, 1, 1, NULL, 1, '2026-09-23 20:00:00'),
(8, 1, 1, NULL, 2, '2026-09-23 20:00:00'),
(9, 2, 2, NULL, 1, '2026-09-23 20:05:00'),
(10, 2, 2, NULL, 2, '2026-09-23 20:05:00'),
(11, 3, NULL, 1, 1, '2026-09-23 20:10:00'),
(12, 3, NULL, 1, 2, '2026-09-23 20:10:00'),
(13, 1, 1, NULL, 1, '2026-10-12 05:22:53');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `idsiswa` int NOT NULL,
  `namasiswa` varchar(50) NOT NULL,
  `nisn` varchar(14) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `statuspemilih` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`idsiswa`, `namasiswa`, `nisn`, `kelas`, `statuspemilih`) VALUES
(1, 'nurul aini', '12345678901234', 'XI RPL 2', 'belum'),
(2, 'Siti Aulia', '12345678901235', 'XI RPL 2', 'belum');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `iduser` int NOT NULL,
  `namauser` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `nohp` char(15) NOT NULL,
  `foto` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`iduser`, `namauser`, `username`, `password`, `role`, `alamat`, `nohp`, `foto`) VALUES
(1, 'maya mustika', 'mayamustika1', '123', 'admin', 'Karang Baru', '082398182739', 'mayamustika1.jpg'),
(2, 'nur sri dewi', 'nursridewi2', '123', 'admin', 'Karang Baru', '082398182739', 'dewi2.jpg'),
(3, 'nurul aini', 'nurulaini3', '123', 'admin', 'Karang Baru', '082398182739', 'nurulaini3.jpg'),
(4, 'ridho salamn', 'ridhosalman4', '123', 'petugas', 'Karang Baru', '082398182739', 'ridhosalman4.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detailpemilihan`
--
ALTER TABLE `detailpemilihan`
  ADD PRIMARY KEY (`iddetailpemilihan`),
  ADD KEY `idpemilihan` (`idpemilihan`),
  ADD KEY `fk_detailpemilihan_kandidat` (`idkandidat`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`idguru`);

--
-- Indexes for table `kandidat`
--
ALTER TABLE `kandidat`
  ADD PRIMARY KEY (`idkandidat`),
  ADD KEY `idkategori` (`idkategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`idkategori`);

--
-- Indexes for table `pemilihan`
--
ALTER TABLE `pemilihan`
  ADD PRIMARY KEY (`idpemilihan`),
  ADD KEY `idkandidat` (`idkandidat`),
  ADD KEY `fk_pemilihan_user` (`iduser`),
  ADD KEY `fk_pemilihan_siswa` (`idsiswa`),
  ADD KEY `fk_pemilihan_guru` (`idguru`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`idsiswa`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`iduser`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detailpemilihan`
--
ALTER TABLE `detailpemilihan`
  MODIFY `iddetailpemilihan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `idguru` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kandidat`
--
ALTER TABLE `kandidat`
  MODIFY `idkandidat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `idkategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pemilihan`
--
ALTER TABLE `pemilihan`
  MODIFY `idpemilihan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `idsiswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `iduser` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detailpemilihan`
--
ALTER TABLE `detailpemilihan`
  ADD CONSTRAINT `fk_detailpemilihan_kandidat` FOREIGN KEY (`idkandidat`) REFERENCES `kandidat` (`idkandidat`),
  ADD CONSTRAINT `idpemilihan` FOREIGN KEY (`idpemilihan`) REFERENCES `pemilihan` (`idpemilihan`);

--
-- Constraints for table `kandidat`
--
ALTER TABLE `kandidat`
  ADD CONSTRAINT `idkategori` FOREIGN KEY (`idkategori`) REFERENCES `kategori` (`idkategori`);

--
-- Constraints for table `pemilihan`
--
ALTER TABLE `pemilihan`
  ADD CONSTRAINT `fk_pemilihan_guru` FOREIGN KEY (`idguru`) REFERENCES `guru` (`idguru`),
  ADD CONSTRAINT `fk_pemilihan_siswa` FOREIGN KEY (`idsiswa`) REFERENCES `siswa` (`idsiswa`),
  ADD CONSTRAINT `fk_pemilihan_user` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`),
  ADD CONSTRAINT `idkandidat` FOREIGN KEY (`idkandidat`) REFERENCES `kandidat` (`idkandidat`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
