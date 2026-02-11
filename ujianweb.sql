-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Feb 2026 pada 10.30
-- Versi server: 11.6.2-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujianweb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` varchar(35) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_admin` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cabang`
--

CREATE TABLE `cabang` (
  `id_cabang` varchar(8) NOT NULL,
  `nama_cabang` varchar(35) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `cabang`
--

INSERT INTO `cabang` (`id_cabang`, `nama_cabang`, `alamat`, `kota`) VALUES
('CBG001', 'Cabang Surabaya', 'Jl. Raya Surabaya No. 1', 'Surabaya'),
('CBG002', 'Cabang Jombang', 'Jl. Raya Jombang No. 2', 'Jombang'),
('CBG003', 'Cabang Madiun', 'Jl. Raya Madiun No. 3', 'Madiun'),
('CBG004', 'Cabang Mojokerto', 'Jl. Raya Mojokerto No. 4', 'Mojokerto'),
('CBG005', 'Cabang Tulungagung', 'Jl. Raya Tulungagung No. 5', 'Tulungagung'),
('CBG006', 'Cabang Malang', 'Jl. Raya Malang No. 6', 'Malang');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_gaji`
--

CREATE TABLE `detail_gaji` (
  `id_gaji` varchar(10) NOT NULL,
  `gaji_pokok` int(11) NOT NULL,
  `tunjangan` int(11) NOT NULL,
  `potongan` int(11) NOT NULL,
  `total_gaji` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_karyawan`
--

CREATE TABLE `detail_karyawan` (
  `nomor_induk` varchar(15) NOT NULL,
  `alamat_lengkap` text NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pend_terakhir` varchar(10) NOT NULL,
  `no_darurat` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `detail_karyawan`
--

INSERT INTO `detail_karyawan` (`nomor_induk`, `alamat_lengkap`, `no_telp`, `email`, `pend_terakhir`, `no_darurat`) VALUES
('KYW0002', 'Desa Cangkringrandu', '085336338301', 'aprilia5369@gmail.com', 'S1', '08527893001'),
('KYW0001', 'Dinoyo X', '0852333411003', 'raflicute@gmail.com', 'S1', '085521482039');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gaji`
--

CREATE TABLE `gaji` (
  `id_gaji` varchar(10) NOT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `nomor_induk` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan`
--

CREATE TABLE `jabatan` (
  `id_jabatan` varchar(8) NOT NULL,
  `nama_jabatan` varchar(35) NOT NULL,
  `gaji_pokok` int(11) NOT NULL,
  `tunjangan_jabatan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `jabatan`
--

INSERT INTO `jabatan` (`id_jabatan`, `nama_jabatan`, `gaji_pokok`, `tunjangan_jabatan`) VALUES
('JBT001', 'Kasir', 2500000, 300000),
('JBT002', 'Kepala Toko', 4500000, 700000),
('JBT003', 'Driver', 3000000, 400000),
('JBT004', 'Helper Gudang', 2800000, 350000),
('JBT005', 'Area Manager', 7000000, 1500000),
('JBT006', 'Field Supervisor', 5000000, 800000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `nomor_induk` varchar(15) NOT NULL,
  `username` varchar(8) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `id_jabatan` varchar(8) NOT NULL,
  `id_cabang` varchar(10) NOT NULL,
  `foto_kyw` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`nomor_induk`, `username`, `nama`, `jenis_kelamin`, `tanggal_masuk`, `id_jabatan`, `id_cabang`, `foto_kyw`) VALUES
('KYW0001', 'rafligtg', 'Moch Rafli', 'L', '2026-02-03', 'JBT006', 'CBG001', '1770173719_rafli.jpeg'),
('KYW0002', 'lyacute', 'Aprilia Nur Maulidya', 'L', '2026-02-03', 'JBT005', 'CBG002', '1770131495_april.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `username` varchar(35) NOT NULL,
  `password` varchar(50) NOT NULL,
  `type` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`username`, `password`, `type`) VALUES
('lyacute', 'fed33392d3a48aa149a87a38b875ba4a', 'karyawan'),
('rafligtg', '81dc9bdb52d04dc20036dbd8313ed055', 'karyawan');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`id_cabang`);

--
-- Indeks untuk tabel `detail_gaji`
--
ALTER TABLE `detail_gaji`
  ADD KEY `fk_id_gaji` (`id_gaji`);

--
-- Indeks untuk tabel `detail_karyawan`
--
ALTER TABLE `detail_karyawan`
  ADD KEY `fk_nomor_induk` (`nomor_induk`);

--
-- Indeks untuk tabel `gaji`
--
ALTER TABLE `gaji`
  ADD PRIMARY KEY (`id_gaji`),
  ADD KEY `fk_gaji_kyw` (`nomor_induk`);

--
-- Indeks untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id_jabatan`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`nomor_induk`) USING BTREE,
  ADD KEY `fk_username` (`username`),
  ADD KEY `fk_id_jabatan` (`id_jabatan`),
  ADD KEY `fk_id_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_gaji`
--
ALTER TABLE `detail_gaji`
  ADD CONSTRAINT `fk_id_gaji` FOREIGN KEY (`id_gaji`) REFERENCES `gaji` (`id_gaji`);

--
-- Ketidakleluasaan untuk tabel `detail_karyawan`
--
ALTER TABLE `detail_karyawan`
  ADD CONSTRAINT `fk_nomor_induk` FOREIGN KEY (`nomor_induk`) REFERENCES `karyawan` (`nomor_induk`);

--
-- Ketidakleluasaan untuk tabel `gaji`
--
ALTER TABLE `gaji`
  ADD CONSTRAINT `fk_gaji_kyw` FOREIGN KEY (`nomor_induk`) REFERENCES `karyawan` (`nomor_induk`);

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `fk_id_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`),
  ADD CONSTRAINT `fk_id_jabatan` FOREIGN KEY (`id_jabatan`) REFERENCES `jabatan` (`id_jabatan`),
  ADD CONSTRAINT `fk_username` FOREIGN KEY (`username`) REFERENCES `user` (`username`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
