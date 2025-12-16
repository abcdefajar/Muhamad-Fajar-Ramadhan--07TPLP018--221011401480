-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Des 2025 pada 07.36
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `travel_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_penumpang` int(11) DEFAULT NULL,
  `jumlah_tiket` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `tanggal_booking` datetime NOT NULL DEFAULT current_timestamp(),
  `payment_status` enum('waiting_payment','waiting_verification','paid','rejected') DEFAULT 'waiting_payment',
  `payment_proof` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('lunas','belum') NOT NULL DEFAULT 'belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id_booking`, `id_jadwal`, `id_user`, `id_penumpang`, `jumlah_tiket`, `total_harga`, `tanggal_booking`, `payment_status`, `payment_proof`, `status_pembayaran`) VALUES
(21, 6, 4, 27, 1, 150000.00, '2025-12-08 20:00:16', 'paid', NULL, 'belum'),
(22, 7, 4, 28, 1, 300000.00, '2025-12-08 20:09:57', 'paid', NULL, 'belum'),
(23, 8, 3, 29, 1, 350000.00, '2025-12-08 20:16:20', 'paid', NULL, 'belum'),
(24, 8, 4, 30, 1, 350000.00, '2025-12-08 20:19:33', 'paid', NULL, 'belum'),
(25, 9, 4, 31, 1, 350000.00, '2025-12-08 20:19:43', 'paid', NULL, 'belum'),
(26, 7, 3, 32, 1, 300000.00, '2025-12-08 20:54:40', 'paid', NULL, 'belum'),
(27, 7, 3, 33, 2, 600000.00, '2025-12-08 21:07:47', 'paid', NULL, 'belum'),
(28, 7, 3, 34, 1, 300000.00, '2025-12-09 10:18:24', 'waiting_payment', NULL, 'belum'),
(29, 7, 3, 35, 1, 300000.00, '2025-12-16 13:35:34', 'waiting_payment', NULL, 'belum');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `id_rute` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_rute`, `id_kendaraan`, `tanggal`, `jam`) VALUES
(6, 1, 1, '2025-12-08', '10:00:00'),
(7, 2, 1, '2025-12-08', '15:00:00'),
(8, 3, 1, '2025-12-08', '22:00:00'),
(9, 3, 2, '2025-12-14', '23:00:00'),
(10, 1, 1, '2025-12-10', '16:20:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kapasitas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kendaraan`
--

INSERT INTO `kendaraan` (`id_kendaraan`, `nama`, `kapasitas`) VALUES
(1, 'Toyota Hiace', 12),
(2, 'Isuzu Elf', 16),
(3, 'Bus Pariwisata', 30);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penumpang`
--

CREATE TABLE `penumpang` (
  `id_penumpang` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penumpang`
--

INSERT INTO `penumpang` (`id_penumpang`, `nama`, `email`, `no_hp`) VALUES
(16, 'Deka Agustiar', 'deka@gmail.com', '08964569874'),
(17, 'Deka Agustiar', 'deka@gmail.com', '089643185092'),
(18, 'Dwiky Satria', 'dwiky@gmail.com', '089643185092'),
(19, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(20, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(21, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(22, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(23, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(24, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(25, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(26, 'Deka Agustiar', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(27, 'Deka Agustiar', 'deka@gmail.com', '089643185092'),
(28, 'Deka Agustiar', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(29, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(30, 'Deka Agustiar', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(31, 'Deka Agustiar', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(32, 'Dwiky Satria', 'dwiky@gmail.com', '089643185092'),
(33, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(34, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092'),
(35, 'Dwiky Satria', 'ramadhanramadhan0800@gmail.com', '089643185092');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rute`
--

CREATE TABLE `rute` (
  `id_rute` int(11) NOT NULL,
  `asal` varchar(100) NOT NULL,
  `tujuan` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rute`
--

INSERT INTO `rute` (`id_rute`, `asal`, `tujuan`, `harga`) VALUES
(1, 'Jakarta', 'Bandung', 150000.00),
(2, 'Jakarta', 'Yogyakarta', 300000.00),
(3, 'Bandung', 'Semarang', 350000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`) VALUES
(3, 'Dwiky Satria', 'dwiky@gmail.com', '$2y$10$MbXi/tRgH25eRQDxMURAK.05zTKDbn7T8jotDEvWCei8gHDAh3VJ2', 'user'),
(4, 'Deka Agustiar', 'deka@gmail.com', '$2y$10$h4kBf/p6jJNnE7YF00.8Fe4KET22G/kNsLNsQqbBTzdDm6geDrTPS', 'user'),
(5, 'Muhamad Fajar Ramadhan', 'fajarramadhan@gmail.com', '$2y$10$u7EG4Bh43uwCghZUMN2KcO5QEcJ0cIQTyDi2rNIAiQUK5YedxoPqe', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `id_jadwal` (`id_jadwal`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_rute` (`id_rute`),
  ADD KEY `id_kendaraan` (`id_kendaraan`);

--
-- Indeks untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`);

--
-- Indeks untuk tabel `penumpang`
--
ALTER TABLE `penumpang`
  ADD PRIMARY KEY (`id_penumpang`);

--
-- Indeks untuk tabel `rute`
--
ALTER TABLE `rute`
  ADD PRIMARY KEY (`id_rute`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `penumpang`
--
ALTER TABLE `penumpang`
  MODIFY `id_penumpang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `rute`
--
ALTER TABLE `rute`
  MODIFY `id_rute` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`id_rute`) REFERENCES `rute` (`id_rute`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_ibfk_2` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
