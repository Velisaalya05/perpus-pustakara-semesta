-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 10, 2026 at 08:26 PM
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
-- Database: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `harga_beli` decimal(10,2) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id_buku`, `judul`, `penulis`, `kategori`, `penerbit`, `stok`, `harga_beli`, `cover`, `updated_at`) VALUES
(6, 'Home Sweet Lone', 'Almira Bastari', 'Fiksi', 'Gramedia Pustaka Utama', 6, 65000.00, 'Home_Sweet_Loan.jpg', '2026-06-03 04:02:39'),
(7, 'Cantik Itu Luka', 'Eka Kurniawan', 'Non-Fiksi', 'Gramedia Pustaka Utama', 6, 114998.00, '9786020366517_Cantik-Itu-Luka-Hard-Cover---Limited-Edition.avif', '2026-06-03 04:05:17'),
(8, 'Pulang-Pergi', 'Tere Liye', 'Non-Fiksi', 'Gramedia Pustaka Utama', 7, 76000.00, 'pulang-pergi_tere_liye.jpeg', '2026-06-03 04:48:15'),
(9, 'Laut Bercerita', 'Leila S. Chudori', 'Fiksi', 'Gramedia Pustaka Utama', 8, 115000.00, 'laut-bercerita.jpg', '2026-06-03 06:47:00'),
(10, 'Sumur', 'Eka Kurniawan', 'Non-Fiksi', 'Gramedia Pustaka Utama', 1, 89000.00, 'sumur.jpg', '2026-06-03 04:02:39'),
(11, 'Jingga dan Senja', 'Esti Kinasih', 'Non-Fiksi', 'Gramedia Pustaka Utama', 2, 89000.00, 'Jingga dan Senja.jpg', '2026-06-03 04:02:39'),
(12, 'Seporsi Mie Ayam Sebelum Mati', 'Brian Khrisna', 'Fiksi', 'Gramedia Pustaka Utama', 2, 98000.00, 'Seporsi Mie Ayam Sebelum Mati.jpg', '2026-06-03 04:58:26'),
(13, 'Simulasi Sakaratul Maut', 'Titan Sadewo', 'Fiksi', 'Gramedia Pustaka Utama', 9, 78000.00, 'Simulasi Sakaratul Maut.avif', '2026-06-03 04:02:39'),
(14, 'Pada Sebuah Kapal', 'NH. Dini', 'Fiksi', 'Gramedia Pustaka Utama', 6, 84000.00, 'zytkmzr8np3sp5t7xytcqr.jpg', '2026-06-03 04:02:39'),
(15, 'Notebook By Her', 'Esti Kinasih', 'Fiksi', 'Gramedia Pustaka Utama', 6, 98000.00, 'Notebook About Her.png', '2026-06-03 04:02:39'),
(18, 'Ayahku (Bukan) Pembohong', 'Tere Liye', 'Slice-of-Life', 'Gramedia Pustaka Utama', 10, 89000.00, 'Ayahku Bukan Pembohong.jpeg', '2026-06-03 06:27:31'),
(19, 'Hidup dan Mati', 'Stephenie Meyer', 'Fiksi-Romantis', 'Gramedia Pustaka Utama', 4, 75000.00, 'Life And Death.jpeg', '2026-06-03 04:02:39'),
(20, 'Saujana Cinta', 'Indah Hanaco ', 'Fiksi-Humor', 'Gramedia Pustaka Utama', 3, 68000.00, 'Saujana Cinta.jpeg', '2026-06-03 04:02:39'),
(21, 'Love In Sydney', 'Arumi E.', 'Fiksi-Humor', 'Gramedia Pustaka Utama', 6, 98000.00, 'Love In Sydney.jpeg', '2026-06-03 11:45:23'),
(22, 'Pulau Hitam', 'Herge', 'Fiksi-Komik', 'Gramedia Pustaka Utama', 1, 47000.00, 'Pulau Hitam.jpeg', '2026-06-03 04:02:39'),
(23, 'The Meteor', 'Merry Riana, Alva Tjenderasa', 'Non-Fiksi', 'Gramedia Pustaka Utama', 5, 88000.00, 'The Mentor.jpeg', '2026-06-03 04:02:39'),
(24, 'Bahagia Tnapa Berpikir', 'Bae Jong Bin', 'Fiksi', 'Gramedia Pustaka Utama', 5, 92000.00, 'Bahagia Tanpa Berfikir.jpeg', '2026-06-03 04:23:56'),
(25, 'Namaku Mata Hari', 'Remy Sylado', 'Romantis', 'Gramedia Pustaka Utama', 2, 86000.00, 'Namaku Mata Hari.jpeg', '2026-06-03 04:02:39'),
(26, 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Sejarah-Fiksi', 'Gramedia Pustaka Utama', 2, 99000.00, 'WhatsApp Image 2026-05-31 at 02.10.20.jpeg', '2026-06-03 04:02:39'),
(27, 'Rara Mendut', 'Y.B.Mangunwijaya', 'Sastra', 'Gramedia Pustaka Utama', 5, 90000.00, 'Rara Mendut.jpeg', '2026-06-03 04:07:50'),
(28, 'Pada Sebuah Kapal', 'NH. Dini', 'Sastra', 'Gramedia Pustaka Utama', 9, 120000.00, 'Pada Sebuah Kapal.jpeg', '2026-06-03 04:02:39'),
(29, 'Mencari Kopi Flores', 'Beng Rahadian', 'Fiksi-Komik', 'Gramedia Pustaka Utama', 10, 135000.00, 'Mencari Kopi Flores.jpeg', '2026-06-03 04:02:39'),
(31, 'We Could Be Heroes', 'Mike Chen', 'Slice-of-Life', 'Gramedia Pustaka Utama', 3, 99000.00, 'WhatsApp Image 2026-05-31 at 02.10.24.jpeg', '2026-06-03 04:13:05'),
(32, 'Resolusi', 'Donna Widjajanto', 'Fiksi', 'Gramedia Pustaka Utama', 3, 102000.00, 'WhatsApp Image 2026-05-31 at 02.10.25 (2).jpeg', '2026-06-03 06:54:34'),
(33, 'Metamorfosis Cacing', 'Retni Sb', 'Fiksi', 'Gramedia Pustaka Utama', 7, 86000.00, 'cover_1780402523.jpeg', '2026-06-03 04:02:39'),
(34, 'Bunda', 'Dono Indarto', 'Fiksi', 'Gramedia', 2, 66000.00, 'cover_1780468794.png', '2026-06-03 06:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `nama_jurusan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`) VALUES
(1, 'RPL'),
(2, 'TKJ'),
(3, 'DKV'),
(4, 'TPM'),
(5, 'TAB'),
(6, 'TKR'),
(7, 'TBO'),
(8, 'TBSM'),
(9, 'TPL');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`) VALUES
(1, 'X'),
(2, 'XI'),
(3, 'XII');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `type` varchar(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `peminjaman_id` int(11) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `role`, `type`, `title`, `message`, `peminjaman_id`, `link`, `is_read`, `created_at`) VALUES
(1, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Pada Sebuah Kapal\"', 27, NULL, 1, '2026-05-01 17:16:43'),
(3, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 27, NULL, 1, '2026-05-01 17:17:06'),
(4, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 27, NULL, 1, '2026-05-01 17:17:06'),
(6, 16, 'user', 'reject', 'Peminjaman kamu ditolak', 'Buku \"Pada Sebuah Kapal\" tidak dapat dipinjam saat ini. Hubungi petugas perpus.', 27, NULL, 1, '2026-05-01 17:17:19'),
(8, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 27, NULL, 1, '2026-05-01 17:17:35'),
(9, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 27, NULL, 1, '2026-05-01 17:17:35'),
(11, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 27, NULL, 1, '2026-05-01 18:37:06'),
(12, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 27, NULL, 1, '2026-05-01 18:37:06'),
(14, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Jingga dan Senja\"', 28, NULL, 1, '2026-05-01 18:49:43'),
(16, 16, 'user', 'reject', 'Peminjaman kamu ditolak', 'Buku \"Jingga dan Senja\" tidak dapat dipinjam saat ini. Hubungi petugas perpus.', 28, NULL, 1, '2026-05-01 18:50:00'),
(17, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 29, NULL, 1, '2026-05-01 19:26:49'),
(19, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Notebook By Her\" silakan diambil di perpustakaan.', 29, NULL, 1, '2026-05-01 19:27:11'),
(20, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 29, NULL, 1, '2026-05-01 19:27:11'),
(21, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Notebook By Her\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 29, NULL, 1, '2026-05-01 19:27:24'),
(22, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Seporsi Mie Ayam Sebelum Mati\"', 30, NULL, 1, '2026-05-01 20:23:40'),
(24, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" silakan diambil di perpustakaan.', 30, NULL, 1, '2026-05-01 20:24:08'),
(25, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 30, NULL, 1, '2026-05-01 20:24:08'),
(26, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 30, NULL, 1, '2026-05-01 20:24:42'),
(27, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Simulasi Sakaratul Maut\"', 31, NULL, 1, '2026-05-01 20:25:36'),
(29, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Simulasi Sakaratul Maut\" silakan diambil di perpustakaan.', 31, NULL, 1, '2026-05-01 20:25:58'),
(30, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 31, NULL, 1, '2026-05-01 20:25:58'),
(31, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Pada Sebuah Kapal\"', 32, NULL, 1, '2026-05-01 20:45:23'),
(33, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 32, NULL, 1, '2026-05-01 20:47:26'),
(34, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 32, NULL, 1, '2026-05-01 20:47:26'),
(35, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Seporsi Mie Ayam Sebelum Mati\"', 33, NULL, 1, '2026-05-01 20:49:21'),
(37, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" silakan diambil di perpustakaan.', 33, NULL, 1, '2026-05-01 20:49:49'),
(38, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 33, NULL, 1, '2026-05-01 20:49:49'),
(39, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 33, NULL, 1, '2026-05-01 20:50:49'),
(40, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 34, NULL, 1, '2026-05-01 21:36:58'),
(42, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus untuk mengambil buku kamu.', 34, NULL, 1, '2026-05-01 21:37:14'),
(43, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Notebook By Her\" sudah dikonfirmasi. Segera ambil di perpustakaan.', 34, NULL, 1, '2026-05-01 21:37:14'),
(44, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Notebook By Her\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 34, NULL, 1, '2026-05-01 21:37:55'),
(45, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" berhasil dikembalikan. Membaca adalah investasi terbaik untuk dirimu.', 33, NULL, 1, '2026-05-01 21:42:36'),
(46, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Pada Sebuah Kapal\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 32, NULL, 1, '2026-05-01 21:42:40'),
(47, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Simulasi Sakaratul Maut\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 31, NULL, 1, '2026-05-01 21:42:42'),
(48, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih!', 'Buku \"Pada Sebuah Kapal\" berhasil dikembalikan. Teruslah menjelajahi dunia lewat buku.', 32, NULL, 1, '2026-05-01 21:42:43'),
(49, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih!', 'Buku \"Simulasi Sakaratul Maut\" berhasil dikembalikan. Jangan berhenti membaca!', 31, NULL, 1, '2026-05-01 21:42:46'),
(50, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 35, NULL, 1, '2026-05-01 21:49:54'),
(52, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus untuk mengambil buku kamu.', 35, NULL, 1, '2026-05-01 21:50:13'),
(53, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Notebook By Her\" sudah dikonfirmasi. Segera ambil di perpustakaan.', 35, NULL, 1, '2026-05-01 21:50:13'),
(54, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Notebook By Her\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 35, NULL, 1, '2026-05-01 21:50:40'),
(55, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih!', 'Buku \"Notebook By Her\" berhasil dikembalikan. Membaca adalah investasi terbaik untuk dirimu.', 35, NULL, 1, '2026-05-01 21:50:51'),
(56, 17, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Seporsi Mie Ayam Sebelum Mati\" telah dikirim. Tunggu konfirmasi admin.', 38, NULL, 1, '2026-05-31 00:36:36'),
(57, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'shafiraresley mengajukan peminjaman buku \"Seporsi Mie Ayam Sebelum Mati\".', 38, NULL, 1, '2026-05-31 00:36:36'),
(58, 17, 'user', 'pickup', '? Buku Berhasil Dikembalikan', 'Terima kasih! Buku <strong>Seporsi Mie Ayam Sebelum Mati</strong> telah tercatat dikembalikan.', 38, NULL, 1, '2026-05-31 01:05:31'),
(59, 17, 'user', 'acc', '✅ Peminjaman Disetujui!', 'Peminjaman buku <strong>Simulasi Sakaratul Maut</strong> telah disetujui. Silakan ambil bukumu di perpustakaan.', 37, NULL, 1, '2026-05-31 01:05:50'),
(60, 17, 'user', 'pickup', '? Buku Siap Diambil!', 'Buku <strong>Simulasi Sakaratul Maut</strong> telah diserahkan. Selamat membaca!', 37, NULL, 1, '2026-05-31 01:08:02'),
(61, 16, 'user', 'pickup', '? Buku Berhasil Dikembalikan', 'Terima kasih! Buku <strong>Sumur</strong> telah tercatat dikembalikan.', 28, NULL, 0, '2026-05-31 01:09:43'),
(62, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Mencari Kopi Flores\" telah dikirim. Tunggu konfirmasi admin.', 40, NULL, 1, '2026-05-31 02:53:14'),
(63, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Mencari Kopi Flores\".', 40, NULL, 1, '2026-05-31 02:53:14'),
(64, 2, 'user', 'acc', '✅ Peminjaman Disetujui!', 'Peminjaman buku <strong>Mencari Kopi Flores</strong> telah disetujui. Silakan ambil bukumu di perpustakaan.', 40, NULL, 1, '2026-05-31 02:53:41'),
(65, 2, 'user', 'acc', '✅ Peminjaman Disetujui!', 'Peminjaman buku <strong>Pulang-Pergi</strong> telah disetujui. Silakan ambil bukumu di perpustakaan.', 39, NULL, 1, '2026-05-31 02:53:42'),
(66, 2, 'user', 'pickup', '? Buku Siap Diambil!', 'Buku <strong>Mencari Kopi Flores</strong> telah diserahkan. Selamat membaca!', 40, NULL, 1, '2026-05-31 02:53:58'),
(69, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Seandainya Sebuah Memoar\" telah dikirim. Tunggu konfirmasi admin.', 42, NULL, 1, '2026-05-31 14:11:03'),
(70, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Seandainya Sebuah Memoar\".', 42, NULL, 1, '2026-05-31 14:11:03'),
(73, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Resolusi\" telah dikirim. Tunggu konfirmasi admin.', 43, NULL, 1, '2026-05-31 14:11:52'),
(74, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Resolusi\".', 43, NULL, 1, '2026-05-31 14:11:52'),
(77, 20, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Resolusi\" telah dikirim. Tunggu konfirmasi admin.', 44, NULL, 1, '2026-05-31 14:32:06'),
(78, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Aziza Damayanti mengajukan peminjaman buku \"Resolusi\".', 44, NULL, 1, '2026-05-31 14:32:06'),
(81, 20, 'user', 'reject', '❌ Peminjaman Ditolak', 'Maaf, peminjaman buku <strong>Resolusi</strong> kamu ditolak oleh admin.', 44, NULL, 1, '2026-05-31 14:49:06'),
(82, 2, 'user', 'reject', '❌ Peminjaman Ditolak', 'Maaf, peminjaman buku <strong>Resolusi</strong> kamu ditolak oleh admin.', 43, NULL, 1, '2026-05-31 14:49:14'),
(85, 20, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Mencari Kopi Flores\" telah dikirim. Tunggu konfirmasi admin.', 45, NULL, 1, '2026-05-31 15:07:04'),
(86, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Aziza Damayanti mengajukan peminjaman buku \"Mencari Kopi Flores\".', 45, NULL, 1, '2026-05-31 15:07:04'),
(87, 20, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Mencari Kopi Flores\" telah disetujui.', 45, NULL, 1, '2026-05-31 15:20:47'),
(88, 2, 'user', 'acc', '✅ Peminjaman Disetujui!', 'Peminjaman buku <strong>Seandainya Sebuah Memoar</strong> telah disetujui. Silakan ambil bukumu di perpustakaan.', 42, NULL, 1, '2026-05-31 15:44:36'),
(89, 20, 'user', 'pickup', '? Buku Berhasil Dikembalikan', 'Terima kasih! Buku <strong>Mencari Kopi Flores</strong> telah tercatat dikembalikan.', 45, NULL, 1, '2026-05-31 15:44:47'),
(92, 20, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"We Could Be Heroes\" telah dikirim. Tunggu konfirmasi admin.', 46, NULL, 1, '2026-05-31 16:09:55'),
(93, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Aziza Damayanti mengajukan peminjaman buku \"We Could Be Heroes\".', 46, NULL, 1, '2026-05-31 16:09:55'),
(94, 20, 'user', 'reject', 'Peminjaman Ditolak', 'Maaf, peminjaman buku \"We Could Be Heroes\" tidak dapat disetujui.', 46, NULL, 1, '2026-05-31 16:18:51'),
(95, 20, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Mencari Kopi Flores\" telah dikirim. Tunggu konfirmasi admin.', 53, NULL, 1, '2026-05-31 17:14:00'),
(96, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Aziza Damayanti mengajukan peminjaman buku \"Mencari Kopi Flores\".', 53, NULL, 1, '2026-05-31 17:14:00'),
(98, 20, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Pulau Hitam\" telah dikirim. Tunggu konfirmasi admin.', 54, NULL, 1, '2026-05-31 17:29:07'),
(99, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Aziza Damayanti mengajukan peminjaman buku \"Pulau Hitam\".', 54, NULL, 1, '2026-05-31 17:29:07'),
(101, 20, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Mencari Kopi Flores\" telah disetujui.', 53, NULL, 1, '2026-05-31 17:36:06'),
(102, 20, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Pulau Hitam\" telah disetujui.', 54, NULL, 1, '2026-05-31 17:36:11'),
(103, 20, 'user', 'pickup', 'Buku Berhasil Dikembalikan', 'Terima kasih! Buku \"Mencari Kopi Flores\" telah tercatat dikembalikan. Sampai jumpa di peminjaman berikutnya!', 53, NULL, 1, '2026-05-31 17:37:41'),
(104, 3, 'admin', 'request', 'Buku Dikembalikan', 'Aziza Damayanti mengembalikan buku \"Mencari Kopi Flores\".', 53, NULL, 1, '2026-05-31 17:37:41'),
(105, 20, 'user', 'reminder', 'Pengingat Pengembalian Buku', 'Besok adalah batas pengembalian buku \"Pulau Hitam\". Kembalikan tepat waktu agar tidak kena denda!', 54, NULL, 1, '2026-05-31 17:52:48'),
(106, 20, 'user', 'pickup', 'Buku Berhasil Dikembalikan', 'Terima kasih! Buku \"Pulau Hitam\" telah tercatat dikembalikan. Sampai jumpa di peminjaman berikutnya!', 54, NULL, 1, '2026-05-31 17:54:01'),
(107, 3, 'admin', 'request', 'Buku Dikembalikan', 'Aziza Damayanti mengembalikan buku \"Pulau Hitam\".', 54, NULL, 1, '2026-05-31 17:54:01'),
(108, 20, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Pada Sebuah Kapal\" telah dikirim. Tunggu konfirmasi admin.', 55, NULL, 1, '2026-05-31 17:54:35'),
(109, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Aziza Damayanti mengajukan peminjaman buku \"Pada Sebuah Kapal\".', 55, NULL, 1, '2026-05-31 17:54:35'),
(110, 20, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Pada Sebuah Kapal\" telah disetujui.', 55, NULL, 1, '2026-05-31 17:54:57'),
(111, 20, 'user', 'pickup', 'Buku Berhasil Dikembalikan', 'Terima kasih! Buku \"Pada Sebuah Kapal\" telah tercatat dikembalikan. Sampai jumpa di peminjaman berikutnya!', 55, NULL, 1, '2026-05-31 18:11:40'),
(112, 3, 'admin', 'request', 'Buku Dikembalikan', 'Aziza Damayanti mengembalikan buku \"Pada Sebuah Kapal\".', 55, NULL, 1, '2026-05-31 18:11:40'),
(113, 20, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Sumur\" telah dikirim. Tunggu konfirmasi admin.', 56, NULL, 1, '2026-05-31 18:12:09'),
(114, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Aziza Damayanti mengajukan peminjaman buku \"Sumur\".', 56, NULL, 1, '2026-05-31 18:12:10'),
(115, 20, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Sumur\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 56, NULL, 1, '2026-05-31 18:12:27'),
(116, 20, 'user', 'pickup', 'Buku Sudah Diserahkan', 'Buku \"Sumur\" telah diserahkan oleh admin. Selamat membaca! Jangan lupa kembalikan tepat waktu ya.', 56, NULL, 1, '2026-05-31 18:12:57'),
(117, 3, 'admin', 'request', 'Buku Diserahkan ke Peminjam', 'Aziza Damayanti telah mengambil buku \"Sumur\".', 56, NULL, 1, '2026-05-31 18:12:58'),
(118, 20, 'user', 'pickup', 'Buku Berhasil Dikembalikan', 'Terima kasih! Buku \"Sumur\" telah tercatat dikembalikan. Sampai jumpa di peminjaman berikutnya!', 56, NULL, 1, '2026-05-31 18:13:14'),
(119, 3, 'admin', 'request', 'Buku Dikembalikan', 'Aziza Damayanti mengembalikan buku \"Sumur\".', 56, NULL, 1, '2026-05-31 18:13:14'),
(120, 2, 'user', 'reminder', 'Pengingat Pengembalian Buku', 'Besok adalah batas pengembalian buku \"Mencari Kopi Flores\". Kembalikan tepat waktu agar tidak kena denda!', 40, NULL, 1, '2026-06-02 03:32:58'),
(121, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Pada Sebuah Kapal\" telah dikirim. Tunggu konfirmasi admin.', 57, NULL, 1, '2026-06-02 04:11:14'),
(122, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Pada Sebuah Kapal\".', 57, NULL, 1, '2026-06-02 04:11:14'),
(123, 2, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Pada Sebuah Kapal\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 57, NULL, 1, '2026-06-02 04:11:41'),
(124, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Ayahku (Bukan) Pembohong\" telah dikirim. Tunggu konfirmasi admin.', 58, NULL, 1, '2026-06-02 04:12:29'),
(125, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Ayahku (Bukan) Pembohong\".', 58, NULL, 1, '2026-06-02 04:12:29'),
(126, 2, 'user', 'pickup', 'Buku Sudah Diserahkan', 'Buku \"Pada Sebuah Kapal\" telah diserahkan oleh admin. Selamat membaca! Jangan lupa kembalikan tepat waktu ya.', 57, NULL, 1, '2026-06-02 04:13:00'),
(127, 3, 'admin', 'request', 'Buku Diserahkan ke Peminjam', 'Gaamar Gaali telah mengambil buku \"Pada Sebuah Kapal\".', 57, NULL, 1, '2026-06-02 04:13:00'),
(128, 2, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Ayahku (Bukan) Pembohong\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 58, NULL, 1, '2026-06-02 04:13:11'),
(129, 2, 'user', 'pickup', 'Buku Sudah Diserahkan', 'Buku \"Ayahku (Bukan) Pembohong\" telah diserahkan oleh admin. Selamat membaca! Jangan lupa kembalikan tepat waktu ya.', 58, NULL, 1, '2026-06-02 05:33:26'),
(130, 3, 'admin', 'request', 'Buku Diserahkan ke Peminjam', 'Gaamar Gaali telah mengambil buku \"Ayahku (Bukan) Pembohong\".', 58, NULL, 1, '2026-06-02 05:33:26'),
(131, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"The Meteor\" telah dikirim. Tunggu konfirmasi admin.', 59, NULL, 1, '2026-06-02 13:55:41'),
(132, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"The Meteor\".', 59, NULL, 1, '2026-06-02 13:55:41'),
(133, 2, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"The Meteor\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 59, NULL, 1, '2026-06-02 13:56:01'),
(134, 2, 'user', 'pickup', 'Buku Sudah Diserahkan', 'Buku \"The Meteor\" telah diserahkan oleh admin. Selamat membaca! Jangan lupa kembalikan tepat waktu ya.', 59, NULL, 1, '2026-06-02 13:56:39'),
(135, 3, 'admin', 'request', 'Buku Diserahkan ke Peminjam', 'Gaamar Gaali telah mengambil buku \"The Meteor\".', 59, NULL, 1, '2026-06-02 13:56:39'),
(136, 9, 'user', 'pickup', 'Buku Sudah Diserahkan', 'Buku \"Namaku Mata Hari\" telah diserahkan oleh admin. Selamat membaca! Jangan lupa kembalikan tepat waktu ya.', 60, NULL, 0, '2026-06-02 19:29:18'),
(137, 3, 'admin', 'request', 'Buku Diserahkan ke Peminjam', 'Eira Syahira Azzahra telah mengambil buku \"Namaku Mata Hari\".', 60, NULL, 1, '2026-06-02 19:29:18'),
(138, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Metamorfosis Cacing\" telah dikirim. Tunggu konfirmasi admin.', 61, NULL, 1, '2026-06-02 20:14:41'),
(139, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Metamorfosis Cacing\".', 61, NULL, 1, '2026-06-02 20:14:41'),
(140, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"We Could Be Heroes\" telah dikirim. Tunggu konfirmasi admin.', 62, NULL, 1, '2026-06-02 20:29:45'),
(141, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"We Could Be Heroes\".', 62, NULL, 1, '2026-06-02 20:29:45'),
(142, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Ayahku (Bukan) Pembohong\" telah dikirim. Tunggu konfirmasi admin.', 63, NULL, 1, '2026-06-02 20:49:38'),
(143, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Ayahku (Bukan) Pembohong\".', 63, NULL, 1, '2026-06-02 20:49:38'),
(144, 2, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Ayahku (Bukan) Pembohong\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 63, NULL, 1, '2026-06-02 20:49:56'),
(145, 21, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Metamorfosis Cacing\" telah dikirim. Tunggu konfirmasi admin.', 65, NULL, 1, '2026-06-02 22:15:13'),
(146, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'alhadianm@gmail.com mengajukan peminjaman buku \"Metamorfosis Cacing\".', 65, NULL, 1, '2026-06-02 22:15:13'),
(147, 21, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Metamorfosis Cacing\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 65, NULL, 1, '2026-06-02 22:15:24'),
(148, 21, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Mencari Kopi Flores\" telah dikirim. Tunggu konfirmasi admin.', 66, NULL, 1, '2026-06-02 22:21:26'),
(149, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'alhadianm@gmail.com mengajukan peminjaman buku \"Mencari Kopi Flores\".', 66, NULL, 1, '2026-06-02 22:21:26'),
(150, 21, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Mencari Kopi Flores\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 66, NULL, 1, '2026-06-02 22:21:40'),
(151, 21, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Namaku Mata Hari\" sebesar Rp 86.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-02 22:22:28'),
(152, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'alhadianm@gmail.com membeli \"Namaku Mata Hari\" · Rp 86.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-02 22:22:28'),
(153, 21, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Resolusi\" sebesar Rp 102.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-02 22:40:06'),
(154, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'alhadianm@gmail.com membeli \"Resolusi\" · Rp 102.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-02 22:40:06'),
(155, 21, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Pada Sebuah Kapal\" sebesar Rp 120.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-03 00:29:45'),
(156, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Mikal Alhadian membeli \"Pada Sebuah Kapal\" · Rp 120.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 00:29:45'),
(157, 21, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Laut Bercerita\" sebesar Rp 115.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-03 00:37:20'),
(158, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Mikal Alhadian membeli \"Laut Bercerita\" · Rp 115.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 00:37:20'),
(159, 21, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"We Could Be Heroes\" sebesar Rp 99.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-03 00:53:47'),
(160, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Mikal Alhadian membeli \"We Could Be Heroes\" · Rp 99.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 00:53:47'),
(161, 21, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Pulau Hitam\" sebesar Rp 47.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-03 01:07:45'),
(162, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Mikal Alhadian membeli \"Pulau Hitam\" · Rp 47.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 01:07:45'),
(163, 21, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Saujana Cinta\" telah dikirim. Tunggu konfirmasi admin.', 67, NULL, 1, '2026-06-03 01:15:35'),
(164, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian mengajukan peminjaman buku \"Saujana Cinta\".', 67, NULL, 1, '2026-06-03 01:15:35'),
(165, 21, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Saujana Cinta\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 67, NULL, 1, '2026-06-03 01:15:52'),
(166, 21, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Sumur\" sebesar Rp 89.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-03 01:17:03'),
(167, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Mikal Alhadian membeli \"Sumur\" · Rp 89.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 01:17:03'),
(168, 16, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Pada Sebuah Kapal\" sebesar Rp 120.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 0, '2026-06-03 02:03:06'),
(169, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Velisa Alya membeli \"Pada Sebuah Kapal\" · Rp 120.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 02:03:06'),
(170, 16, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Resolusi\" sebesar Rp 102.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 0, '2026-06-03 02:08:55'),
(171, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Velisa Alya membeli \"Resolusi\" · Rp 102.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 02:08:55'),
(172, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Metamorfosis Cacing\" sebesar Rp 86.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 0, '2026-06-03 02:21:04'),
(173, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Velisa Alya membeli \"Metamorfosis Cacing\" · Rp 86.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 02:21:04'),
(174, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Resolusi\" sebesar Rp 102.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 0, '2026-06-03 02:23:34'),
(175, 3, 'admin', 'buy_paid', 'Pembelian Baru Perlu Diserahkan 📦', 'Velisa Alya membeli \"Resolusi\" · Rp 102.000 · Pembayaran LUNAS. Segera serahkan buku!', NULL, NULL, 1, '2026-06-03 02:23:34'),
(176, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Ronggeng Dukuh Paruk\" sebesar Rp 99.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 0, '2026-06-03 02:52:57'),
(177, 3, 'admin', 'buy_paid', 'Pembelian Buku Baru 📦', 'Velisa Alya membeli \"Ronggeng Dukuh Paruk\" · Rp 99.000. Pembayaran LUNAS. Buku siap diproses dan menunggu konfirmasi penyerahan.', NULL, NULL, 1, '2026-06-03 02:52:57'),
(178, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"We Could Be Heroes\" sebesar Rp 99.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 0, '2026-06-03 03:07:10'),
(179, 3, 'admin', 'buy_paid', 'Pembelian Buku Baru 📦', 'Velisa Alya membeli \"We Could Be Heroes\" · Rp 99.000. Pembayaran LUNAS. Buku siap diproses dan menunggu konfirmasi penyerahan.', NULL, NULL, 1, '2026-06-03 03:07:10'),
(180, 22, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"We Could Be Heroes\" telah dikirim. Tunggu konfirmasi admin.', 68, NULL, 0, '2026-06-03 03:15:00'),
(181, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Velisa Alya mengajukan peminjaman buku \"We Could Be Heroes\".', 68, NULL, 1, '2026-06-03 03:15:00'),
(182, 22, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"We Could Be Heroes\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 68, NULL, 0, '2026-06-03 03:15:18'),
(183, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Bahagia Tnapa Berpikir\" sebesar Rp 92.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 0, '2026-06-03 03:16:15'),
(184, 3, 'admin', 'buy_paid', 'Pembelian Buku Baru 📦', 'Velisa Alya membeli \"Bahagia Tnapa Berpikir\" · Rp 92.000. Pembayaran LUNAS. Buku siap diproses dan menunggu konfirmasi penyerahan.', NULL, NULL, 1, '2026-06-03 03:16:15'),
(185, 22, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Mencari Kopi Flores\" telah dikirim. Tunggu konfirmasi admin.', 69, NULL, 0, '2026-06-03 03:51:20'),
(186, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Velisa Alya mengajukan peminjaman buku \"Mencari Kopi Flores\".', 69, NULL, 1, '2026-06-03 03:51:20'),
(187, 22, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Mencari Kopi Flores\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 69, NULL, 0, '2026-06-03 03:51:38'),
(188, 22, 'user', 'pickup', 'Buku Telah Diterima', 'Buku telah diserahkan oleh admin dan sudah kamu terima. Selamat membaca!', 69, NULL, 0, '2026-06-03 03:51:42'),
(189, 22, 'user', 'return', 'Buku Berhasil Dikembalikan', 'Terima kasih! Buku \"We Could Be Heroes\" telah berhasil dikembalikan tepat waktu.', 68, NULL, 0, '2026-06-03 03:52:15'),
(190, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Pada Sebuah Kapal\" sebesar Rp 120.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 0, '2026-06-03 04:34:07'),
(191, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Velisa Alya membeli \"Pada Sebuah Kapal\" · Rp 120.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 04:34:07'),
(192, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Love In Sydney\" sebesar Rp 98.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 0, '2026-06-03 05:00:14'),
(193, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Velisa Alya membeli \"Love In Sydney\" · Rp 98.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 05:00:14'),
(194, 22, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Hidup dan Mati\" sebesar Rp 75.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 0, '2026-06-03 10:06:23'),
(195, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Velisa Alya membeli \"Hidup dan Mati\" · Rp 75.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 10:06:23'),
(196, 24, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Metamorfosis Cacing\" sebesar Rp 86.000 berhasil. Datang ke perpustakaan untuk mengambil bukumu!', NULL, NULL, 1, '2026-06-03 10:38:47'),
(197, 3, 'admin', 'buy_paid', 'Pembelian Buku Baru 📦', 'Yusuf Ramadhan membeli \"Metamorfosis Cacing\" · Rp 86.000. Pembayaran LUNAS. Buku siap diproses dan menunggu konfirmasi penyerahan.', NULL, NULL, 1, '2026-06-03 10:38:47'),
(198, 24, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Laut Bercerita\" sebesar Rp 115.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 1, '2026-06-03 10:39:56'),
(199, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Yusuf Ramadhan membeli \"Laut Bercerita\" · Rp 115.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 10:39:56'),
(200, 24, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Mencari Kopi Flores\" telah dikirim. Tunggu konfirmasi admin.', 70, NULL, 1, '2026-06-03 10:51:57'),
(201, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Yusuf Ramadhan mengajukan peminjaman buku \"Mencari Kopi Flores\".', 70, NULL, 1, '2026-06-03 10:51:57'),
(202, 24, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Mencari Kopi Flores\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 70, NULL, 1, '2026-06-03 10:52:26'),
(203, 24, 'user', 'pickup', 'Buku Telah Diterima', 'Buku telah diserahkan oleh admin dan sudah kamu terima. Selamat membaca!', 70, NULL, 1, '2026-06-03 10:52:30'),
(204, 24, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Namaku Mata Hari\" sebesar Rp 86.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 0, '2026-06-03 10:53:12'),
(205, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Yusuf Ramadhan membeli \"Namaku Mata Hari\" · Rp 86.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 10:53:12'),
(206, 25, 'user', 'reminder', 'Pengingat Pengembalian Buku', 'Besok adalah batas pengembalian buku \"We Could Be Heroes\". Kembalikan tepat waktu agar tidak kena denda!', 71, NULL, 0, '2026-06-03 11:02:09'),
(207, 24, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Rara Mendut\" sebesar Rp 90.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 0, '2026-06-03 11:07:38'),
(208, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Yusuf Ramadhan membeli \"Rara Mendut\" · Rp 90.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 11:07:38'),
(209, 26, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Pulang-Pergi\" sebesar Rp 76.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 1, '2026-06-03 11:48:15'),
(210, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Ilhan membeli \"Pulang-Pergi\" · Rp 76.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 0, '2026-06-03 11:48:15'),
(211, 26, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Seporsi Mie Ayam Sebelum Mati\" sebesar Rp 98.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 1, '2026-06-03 11:58:26'),
(212, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Ilhan membeli \"Seporsi Mie Ayam Sebelum Mati\" · Rp 98.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 11:58:26'),
(213, 26, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Ayahku (Bukan) Pembohong\" sebesar Rp 89.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 1, '2026-06-03 13:27:31'),
(214, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Ilhan membeli \"Ayahku (Bukan) Pembohong\" · Rp 89.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 0, '2026-06-03 13:27:31'),
(215, 2, 'user', 'request', 'Pengajuan Peminjaman Terkirim', 'Permintaan pinjam buku \"Laut Bercerita\" telah dikirim. Tunggu konfirmasi admin.', 72, NULL, 0, '2026-06-03 13:41:03'),
(216, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Gaamar Gaali mengajukan peminjaman buku \"Laut Bercerita\".', 72, NULL, 1, '2026-06-03 13:41:03'),
(217, 2, 'user', 'acc', 'Peminjaman Disetujui', 'Peminjaman buku \"Laut Bercerita\" telah disetujui. Silakan ambil bukumu di perpustakaan.', 72, NULL, 0, '2026-06-03 13:41:27'),
(218, 2, 'user', 'pickup', 'Buku Telah Diterima', 'Buku telah diserahkan oleh admin dan sudah kamu terima. Selamat membaca!', 72, NULL, 0, '2026-06-03 13:47:00'),
(219, 25, 'user', 'return', 'Buku Dikembalikan - Ada Denda', 'Buku \"Bunda\" telah dikembalikan. Kamu dikenakan denda Rp 3.000 karena terlambat.', 73, NULL, 0, '2026-06-03 13:49:00'),
(220, 2, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Resolusi\" sebesar Rp 102.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 0, '2026-06-03 13:54:04'),
(221, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Gaamar Gaali membeli \"Resolusi\" · Rp 102.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 1, '2026-06-03 13:54:04'),
(222, 28, 'user', 'buy_paid', 'Pembayaran Berhasil ✅', 'Pembayaran buku \"Love In Sydney\" sebesar Rp 98.000 berhasil. Tunggu admin menyerahkan bukumu ya!', 0, NULL, 1, '2026-06-03 18:45:23'),
(223, 3, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦', 'Inces Vel membeli \"Love In Sydney\" · Rp 98.000 · Pembayaran LUNAS. Serahkan buku!', 0, NULL, 0, '2026-06-03 18:45:23');

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id_beli` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tgl_beli` datetime NOT NULL DEFAULT current_timestamp(),
  `tgl_bayar` datetime DEFAULT NULL,
  `status` enum('menunggu_bayar','sudah_bayar','diserahkan','dibatalkan') NOT NULL DEFAULT 'menunggu_bayar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembelian`
--

INSERT INTO `pembelian` (`id_beli`, `id_user`, `id_buku`, `harga`, `tgl_beli`, `tgl_bayar`, `status`) VALUES
(1, 2, 6, 65000.00, '2026-05-28 19:14:56', '2026-05-30 19:14:56', 'dibatalkan'),
(2, 4, 6, 65000.00, '2026-05-31 19:14:56', '2026-06-01 19:14:56', 'diserahkan'),
(3, 5, 6, 65000.00, '2026-05-30 19:14:56', '2026-05-29 19:14:56', 'diserahkan'),
(4, 6, 6, 65000.00, '2026-05-31 19:14:56', '2026-06-01 19:14:56', 'sudah_bayar'),
(5, 2, 7, 56000.00, '2026-06-01 19:14:56', '2026-05-29 19:14:56', 'sudah_bayar'),
(6, 4, 7, 56000.00, '2026-05-25 19:14:56', NULL, 'sudah_bayar'),
(7, 5, 7, 56000.00, '2026-05-29 19:14:56', NULL, 'diserahkan'),
(8, 6, 7, 56000.00, '2026-05-25 19:14:56', NULL, 'dibatalkan');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_pinjam` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `denda` int(11) DEFAULT 0,
  `status` enum('Pending','Dikonfirmasi','Dipinjam','Ditolak','Selesai') DEFAULT 'Pending',
  `denda_akhir` int(11) DEFAULT 0,
  `status_approval` enum('pending','diterima','ditolak','diambil') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_pinjam`, `id_user`, `id_buku`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_dikembalikan`, `denda`, `status`, `denda_akhir`, `status_approval`) VALUES
(1, 2, 12, '2026-04-25', '2026-05-02', '2026-04-26', 0, 'Selesai', 0, 'diterima'),
(2, 2, 6, '2026-04-25', '2026-05-02', '2026-04-26', 0, 'Selesai', 0, 'diterima'),
(3, 4, 11, '2026-04-15', '2026-04-18', '2026-04-26', 0, 'Selesai', 8000, 'diterima'),
(4, 2, 8, '2026-04-21', '2026-04-24', '2026-04-26', 0, 'Selesai', 2000, 'diterima'),
(5, 12, 13, '2026-04-21', '2026-04-24', '2026-04-26', 0, 'Selesai', 2000, 'diterima'),
(6, 2, 10, '2026-04-26', '2026-05-03', '2026-04-26', 0, 'Selesai', 0, 'diterima'),
(7, 11, 7, '2026-04-26', '2026-04-29', '2026-04-29', 0, 'Selesai', 0, 'diterima'),
(8, 9, 9, '2026-04-26', '2026-04-29', '2026-04-27', 0, 'Selesai', 0, 'diterima'),
(9, 5, 15, '2026-04-26', '2026-04-29', '2026-04-27', 0, 'Selesai', 0, 'diterima'),
(10, 2, 14, '2026-04-27', '2026-05-04', '2026-04-29', 0, 'Selesai', 0, 'diterima'),
(11, 2, 15, '2026-04-27', '2026-05-04', '2026-04-27', 0, 'Selesai', 0, 'diterima'),
(13, 7, 15, '2026-04-21', '2026-04-24', '2026-04-29', 0, 'Selesai', 5000, 'diterima'),
(14, 8, 7, '2026-04-24', '2026-04-27', '2026-04-29', 0, 'Selesai', 2000, 'diterima'),
(16, 13, 8, '2026-04-25', '2026-04-28', '2026-04-29', 0, 'Selesai', 1000, 'diterima'),
(17, 2, 12, '2026-04-28', '2026-05-05', '2026-04-28', 0, 'Selesai', 0, 'diterima'),
(18, 2, 11, '2026-04-29', '2026-05-06', '2026-04-29', 0, 'Selesai', 0, 'diterima'),
(21, 2, 14, '2026-04-30', '2026-05-03', '2026-04-30', 0, 'Selesai', 0, 'diterima'),
(22, 12, 7, '2026-04-28', '2026-05-01', '2026-04-30', 0, 'Selesai', 0, 'diterima'),
(23, 7, 6, '2026-04-30', '2026-05-03', '2026-05-18', 0, 'Selesai', 15000, 'diambil'),
(24, 2, 15, '2026-04-30', '2026-05-03', '2026-05-18', 0, 'Selesai', 15000, 'diambil'),
(25, 16, 14, '2026-05-17', '2026-05-20', '2026-05-17', 0, 'Selesai', 0, 'pending'),
(26, 16, 15, '2026-05-17', '2026-05-20', '2026-05-17', 0, 'Selesai', 0, 'pending'),
(28, 16, 10, '2026-05-18', '2026-05-21', '2026-05-30', 0, 'Selesai', 9000, 'pending'),
(29, 16, 15, '2026-05-18', '2026-05-21', '2026-06-01', 0, 'Selesai', 11000, 'pending'),
(30, 16, 9, '2026-05-21', '2026-05-24', '2026-06-01', 0, 'Selesai', 8000, 'pending'),
(31, 2, 7, '2026-05-28', '2026-05-31', '2026-06-01', 0, 'Selesai', 1000, 'pending'),
(32, 2, 11, '2026-05-28', '2026-05-31', '2026-06-01', 0, 'Selesai', 1000, 'pending'),
(33, 17, 9, '2026-05-30', '2026-06-02', NULL, 0, 'Ditolak', 0, 'pending'),
(34, 17, 15, '2026-05-30', '2026-06-02', NULL, 0, 'Ditolak', 0, 'pending'),
(35, 17, 11, '2026-05-30', '2026-06-02', NULL, 0, 'Ditolak', 0, 'pending'),
(36, 17, 7, '2026-05-30', '2026-06-02', NULL, 0, 'Dipinjam', 0, 'pending'),
(37, 17, 13, '2026-05-30', '2026-06-02', NULL, 0, 'Dipinjam', 0, 'pending'),
(38, 17, 12, '2026-05-30', '2026-06-02', '2026-05-30', 0, 'Selesai', 0, 'pending'),
(40, 2, 29, '2026-05-30', '2026-06-02', NULL, 0, 'Dipinjam', 0, 'pending'),
(43, 2, 32, '2026-05-31', '2026-06-03', NULL, 0, 'Ditolak', 0, 'pending'),
(44, 20, 32, '2026-05-31', '2026-06-03', NULL, 0, 'Ditolak', 0, 'pending'),
(45, 20, 29, '2026-05-31', '2026-06-03', '2026-05-31', 0, 'Selesai', 0, 'diterima'),
(46, 20, 31, '2026-05-31', '2026-06-03', NULL, 0, 'Ditolak', 0, 'ditolak'),
(53, 20, 29, '2026-05-31', '2026-06-03', '2026-05-31', 0, 'Selesai', 0, 'diterima'),
(54, 20, 22, '2026-05-31', '2026-06-03', '2026-05-31', 0, 'Selesai', 0, 'diterima'),
(55, 20, 28, '2026-05-31', '2026-06-03', '2026-05-31', 0, 'Selesai', 0, 'diterima'),
(56, 20, 10, '2026-05-31', '2026-06-03', '2026-05-31', 0, 'Selesai', 0, 'diterima'),
(57, 2, 28, '2026-06-01', '2026-06-04', '2026-06-01', 0, 'Selesai', 0, 'diterima'),
(58, 2, 18, '2026-06-01', '2026-06-04', '2026-06-01', 0, 'Selesai', 0, 'pending'),
(59, 2, 23, '2026-06-02', '2026-06-08', NULL, 0, 'Dipinjam', 0, 'diterima'),
(60, 9, 25, '2026-05-29', '2026-06-01', NULL, 1000, 'Selesai', 0, 'pending'),
(61, 2, 33, '2026-06-02', '2026-06-05', NULL, 0, 'Dipinjam', 0, 'pending'),
(62, 2, 31, '2026-06-02', '2026-06-05', NULL, 0, 'Dipinjam', 0, 'pending'),
(63, 2, 18, '2026-06-02', '2026-06-05', NULL, 0, 'Selesai', 0, 'diterima'),
(64, 8, 29, '2026-05-28', '2026-05-31', NULL, 0, 'Dipinjam', 0, 'pending'),
(65, 21, 33, '2026-06-02', '2026-06-05', '2026-06-02', 0, 'Selesai', 0, 'diterima'),
(66, 21, 29, '2026-06-02', '2026-06-05', '2026-06-02', 0, 'Selesai', 0, 'diterima'),
(67, 21, 20, '2026-06-02', '2026-06-05', NULL, 0, 'Dipinjam', 0, 'diterima'),
(68, 22, 31, '2026-06-02', '2026-06-05', '2026-06-03', 0, 'Selesai', 0, 'diterima'),
(69, 22, 29, '2026-06-02', '2026-06-05', NULL, 0, 'Dipinjam', 0, 'diterima'),
(70, 24, 29, '2026-06-03', '2026-06-06', NULL, 0, 'Dipinjam', 0, 'diterima'),
(71, 25, 31, '2026-06-01', '2026-06-04', NULL, 0, 'Dipinjam', 0, 'pending'),
(72, 2, 9, '2026-06-03', '2026-06-06', NULL, 0, 'Dipinjam', 0, 'diterima'),
(73, 25, 34, '2026-05-28', '2026-05-31', '2026-06-03', 3000, 'Selesai', 0, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` varchar(30) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Berhasil','Gagal') DEFAULT 'Pending',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_user`, `id_buku`, `total_harga`, `metode_pembayaran`, `status`, `tanggal`) VALUES
('11', 16, 6, 65000, 'Midtrans', 'Gagal', '2026-05-17 02:50:07'),
('19', 16, 14, 84000, 'Midtrans', 'Gagal', '2026-05-17 03:48:43'),
('21', 16, 9, 115000, 'Midtrans', 'Berhasil', '2026-05-17 03:50:41'),
('40', 16, 8, 76000, 'Midtrans', 'Berhasil', '2026-05-18 02:35:56'),
('41', 16, 8, 76000, 'Midtrans', 'Berhasil', '2026-05-18 02:39:15'),
('42', 16, 8, 76000, 'Midtrans', 'Berhasil', '2026-05-18 02:39:41'),
('43', 16, 8, 76000, 'Midtrans', 'Berhasil', '2026-05-18 02:39:42'),
('44', 16, 8, 76000, 'Midtrans', 'Berhasil', '2026-05-18 02:41:14'),
('51', 15, 9, 115000, 'Offline', 'Berhasil', '2026-05-18 07:17:53'),
('52', 16, 15, 98000, 'Midtrans', 'Berhasil', '2026-05-18 08:30:51'),
('57', 6, 6, 65000, 'Tunai / Offline', 'Berhasil', '2026-05-20 09:32:19'),
('58', 3, 7, 1, 'Tunai / Offline', 'Berhasil', '2026-05-20 10:13:35'),
('59', 5, 11, 89000, 'Tunai / Offline', 'Berhasil', '2026-05-20 10:27:38'),
('60', 2, 10, 89000, 'Tunai / Offline', 'Berhasil', '2026-05-20 10:40:27'),
('61', 5, 7, 1, 'Tunai / Offline', 'Berhasil', '2026-05-20 10:41:30'),
('62', 10, 15, 98000, 'Tunai / Offline', 'Berhasil', '2026-05-20 10:50:01'),
('64', 16, 12, 98000, 'Midtrans', 'Berhasil', '2026-05-20 12:32:16'),
('65', 16, 12, 98000, 'Midtrans', 'Berhasil', '2026-05-20 12:32:19'),
('66', 16, 14, 84000, 'Midtrans', 'Berhasil', '2026-05-20 14:27:36'),
('67', 16, 14, 84000, 'Midtrans', 'Berhasil', '2026-05-20 14:27:38'),
('68', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 14:32:09'),
('69', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 14:36:18'),
('70', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 14:39:41'),
('71', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 14:42:30'),
('72', 16, 7, 1, 'Midtrans', 'Berhasil', '2026-05-20 19:32:59'),
('73', 16, 7, 1, 'Midtrans', 'Berhasil', '2026-05-20 19:37:46'),
('74', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 19:54:31'),
('75', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 20:03:56'),
('76', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 20:29:39'),
('77', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 20:34:37'),
('78', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 20:36:38'),
('79', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-20 20:44:13'),
('80', 16, 15, 98000, 'Midtrans', 'Berhasil', '2026-05-20 21:04:46'),
('81', 16, 14, 84000, 'Midtrans', 'Berhasil', '2026-05-20 21:21:42'),
('82', 16, 14, 84000, 'Midtrans', 'Berhasil', '2026-05-20 21:22:29'),
('83', 16, 11, 89000, 'Midtrans', 'Berhasil', '2026-05-20 21:28:09'),
('84', 16, 6, 65000, 'Midtrans', 'Berhasil', '2026-05-20 21:30:30'),
('85', 16, 6, 65000, 'Midtrans', 'Berhasil', '2026-05-20 21:30:35'),
('86', 16, 6, 65000, 'Midtrans', 'Berhasil', '2026-05-20 21:30:36'),
('87', 16, 6, 65000, 'Midtrans', 'Berhasil', '2026-05-20 21:30:37'),
('88', 16, 14, 84000, 'Midtrans', 'Berhasil', '2026-05-22 04:48:24'),
('OFFLINE-1780459959-16', 16, 31, 99000, 'bank_transfer', 'Berhasil', '2026-06-02 23:12:39'),
('TRX-6A142D0CECE34', 16, 13, 78000, 'Midtrans', 'Berhasil', '2026-05-25 06:05:48'),
('TRX-6A142DAA8B3D4', 16, 13, 78000, 'bank_transfer', 'Berhasil', '2026-05-25 06:08:26'),
('TRX-6A1434E865912', 16, 14, 84000, 'qris', 'Berhasil', '2026-05-25 06:39:20'),
('TRX-6A187A440935E', 2, 15, 98000, 'Midtrans', 'Gagal', '2026-05-28 10:24:20'),
('TRX-6A189852331C6', 2, 15, 98000, 'bank_transfer', 'Berhasil', '2026-05-28 12:32:34'),
('TRX-6A189A0689DF9', 2, 15, 98000, 'Midtrans', 'Gagal', '2026-05-28 12:39:50'),
('TRX-6A1ABCEEDB346', 2, 15, 98000, 'Midtrans', 'Gagal', '2026-05-30 03:33:18'),
('TRX-6A1E3B65158D9', 2, 25, 86000, 'Midtrans', 'Berhasil', '2026-06-01 19:09:41'),
('TRX-6A1E7ED3BB185', 2, 19, 75000, 'Midtrans', 'Berhasil', '2026-06-01 23:57:23'),
('TRX-6A1EEE8D3EF51', 21, 33, 86000, 'bank_transfer', '', '2026-06-02 09:54:05'),
('TRX-6A1EF16007A63', 21, 33, 86000, 'Midtrans', 'Berhasil', '2026-06-02 10:06:08'),
('TRX-6A1EF524D2E8B', 21, 25, 86000, 'bank_transfer', 'Berhasil', '2026-06-02 10:22:12'),
('TRX-6A1EF943AB9BA', 21, 32, 102000, 'bank_transfer', 'Berhasil', '2026-06-02 10:39:47'),
('TRX-6A1F12EB93831', 21, 28, 120000, 'bank_transfer', 'Berhasil', '2026-06-02 12:29:15'),
('TRX-6A1F144B197E5', 21, 24, 92000, 'bank_transfer', 'Berhasil', '2026-06-02 12:35:07'),
('TRX-6A1F1492D9E86', 21, 9, 115000, 'Midtrans', 'Berhasil', '2026-06-02 12:36:18'),
('TRX-6A1F14B66FC37', 21, 9, 115000, 'Midtrans', 'Berhasil', '2026-06-02 12:36:54'),
('TRX-6A1F14B76B35B', 21, 9, 115000, 'bank_transfer', '', '2026-06-02 12:36:55'),
('TRX-6A1F18998E63F', 21, 31, 99000, 'bank_transfer', '', '2026-06-02 12:53:29'),
('TRX-6A1F1BDCF2C6B', 21, 22, 47000, 'bank_transfer', 'Berhasil', '2026-06-02 13:07:24'),
('TRX-6A1F1E08F0CF5', 21, 10, 89000, 'bank_transfer', 'Berhasil', '2026-06-02 13:16:40'),
('TRX-6A1F23CC21E00', 21, 31, 99000, 'bank_transfer', '', '2026-06-02 13:41:16'),
('TRX-6A1F241D39F53', 16, 31, 99000, 'bank_transfer', '', '2026-06-02 13:42:37'),
('TRX-6A1F28273E6BA', 16, 33, 86000, 'bank_transfer', '', '2026-06-02 13:59:51'),
('TRX-6A1F28D6861AD', 16, 28, 120000, 'bank_transfer', 'Berhasil', '2026-06-02 14:02:46'),
('TRX-6A1F2A2D2A8F9', 16, 32, 102000, 'bank_transfer', 'Berhasil', '2026-06-02 14:08:29'),
('TRX-6A1F2D09C2A49', 22, 33, 86000, 'bank_transfer', 'Berhasil', '2026-06-02 14:20:41'),
('TRX-6A1F2DA1B2408', 22, 32, 102000, 'bank_transfer', 'Berhasil', '2026-06-02 14:23:13'),
('TRX-6A1F347F07B96', 22, 26, 99000, 'bank_transfer', 'Berhasil', '2026-06-02 14:52:31'),
('TRX-6A1F3700D5087', 22, 26, 99000, 'Midtrans', 'Gagal', '2026-06-02 15:03:12'),
('TRX-6A1F37A328AE9', 22, 32, 102000, 'Midtrans', 'Berhasil', '2026-06-02 15:05:55'),
('TRX-6A1F37A45FA2E', 22, 32, 102000, 'Midtrans', 'Gagal', '2026-06-02 15:05:56'),
('TRX-6A1F37CCED059', 22, 31, 99000, 'bank_transfer', 'Berhasil', '2026-06-02 15:06:36'),
('TRX-6A1F3809CECEA', 22, 29, 135000, 'Midtrans', 'Gagal', '2026-06-02 15:07:37'),
('TRX-6A1F39FE86F64', 22, 24, 92000, 'bank_transfer', 'Berhasil', '2026-06-02 15:15:58'),
('TRX-6A1F41F308064', 22, 11, 89000, 'bank_transfer', '', '2026-06-02 15:49:55'),
('TRX-6A1F4C3ADE9E0', 22, 28, 120000, 'bank_transfer', '', '2026-06-02 16:33:46'),
('TRX-6A1F5258DADE0', 22, 21, 98000, 'bank_transfer', 'Berhasil', '2026-06-02 16:59:52'),
('TRX-6A1F9A164CF02', 22, 19, 75000, 'bank_transfer', 'Berhasil', '2026-06-02 22:05:58'),
('TRX-6A1FA1B498C4A', 24, 33, 86000, 'bank_transfer', '', '2026-06-02 22:38:28'),
('TRX-6A1FA1FDB4F8C', 24, 9, 115000, 'bank_transfer', 'Berhasil', '2026-06-02 22:39:41'),
('TRX-6A1FA511651C8', 24, 25, 86000, 'bank_transfer', 'Berhasil', '2026-06-02 22:52:49'),
('TRX-6A1FA874141BE', 24, 27, 90000, 'bank_transfer', 'Berhasil', '2026-06-02 23:07:16'),
('TRX-6A1FB1F250027', 26, 8, 76000, 'bank_transfer', '', '2026-06-02 23:47:46'),
('TRX-6A1FB45FC96E2', 26, 12, 98000, 'bank_transfer', '', '2026-06-02 23:58:07'),
('TRX-6A1FC94057FD6', 26, 18, 89000, 'bank_transfer', '', '2026-06-03 01:27:12'),
('TRX-6A1FCF7468B0F', 2, 32, 102000, 'bank_transfer', 'Berhasil', '2026-06-03 01:53:40'),
('TRX-6A2013B3D78FD', 28, 21, 98000, 'bank_transfer', '', '2026-06-03 06:44:51');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `NISN` varchar(20) DEFAULT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `id_jurusan` int(11) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT 'default.png',
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('aktif','non-aktif') NOT NULL,
  `user_type` enum('admin','user') NOT NULL DEFAULT 'user',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `NISN`, `id_kelas`, `id_jurusan`, `kelas`, `jurusan`, `foto`, `username`, `email`, `password`, `role`, `status`, `user_type`, `updated_at`) VALUES
(2, '4208538196', 3, 4, NULL, NULL, 'user_2_1780469734.jpg', 'Gaamar Gaali', 'gaamar@gmail.com', '25f9e794323b453885f5181f1b624d0b', 'user', 'aktif', 'user', '2026-06-03 06:55:34'),
(3, '00000000', NULL, NULL, NULL, NULL, 'default.png', 'Admin Imup', 'admin123@gmail.com', '4297f44b13955235245b2497399d7a93', 'admin', 'aktif', 'admin', '2026-06-03 03:33:48'),
(4, '123456789', 2, 8, NULL, NULL, 'default.png', 'Elsa Chintya', 'elsachintya@gmail.com', '25f9e794323b453885f5181f1b624d0b', 'user', 'aktif', 'user', '2026-06-03 04:05:46'),
(5, '10002002', 2, 7, NULL, NULL, 'default.png', 'Ararya Jati Maheswara', 'ararya.jati@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'non-aktif', 'user', '2026-06-03 04:05:54'),
(6, '10002002', 2, 5, NULL, NULL, 'default.png', 'Binar Mentari Putri', 'binar.mentari@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'non-aktif', 'user', '2026-06-03 04:06:01'),
(7, '10002003', 1, 5, NULL, NULL, 'default.png', 'Candra Winata Kusuma', 'candra.winata@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:06:08'),
(8, '10002004', 1, 8, NULL, NULL, 'default.png', 'Dafa Althafandra', 'dafa.althaf@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:06:14'),
(9, '10002005', 1, 8, NULL, NULL, 'default.png', 'Eira Syahira Azzahra', 'eira.syahira@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:08:49'),
(10, '10002006', 2, 1, NULL, NULL, 'default.png', 'Farrel Arkana Putra', 'farrel.arkana@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:09:11'),
(11, '10002007', 2, 8, NULL, NULL, 'default.png', 'Gisela Putri Kirana', 'gisela.putri@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:09:19'),
(12, '10002008', 2, 1, NULL, NULL, 'default.png', 'Harsa Nalendra Jati', 'harsa.nalendra@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:09:28'),
(13, '10002009', 1, 6, NULL, NULL, 'default.png', 'Indra Maheswara Dewa', 'indra.maheswara@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:09:37'),
(14, '10002010', 2, 7, NULL, NULL, 'default.png', 'Jovanka Anya Calista', 'jovanka.anya@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:09:46'),
(16, '0123456789', 2, 5, NULL, NULL, 'default.png', 'Velisa Alya', 'velisa@gmail.com', '4297f44b13955235245b2497399d7a93', 'user', 'non-aktif', 'user', '2026-06-03 06:36:53'),
(17, '24050974094', 2, 5, NULL, NULL, 'user_17_1780139502.jpg', 'Shafira Resley', 'shafiraresley@gmail.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:10:28'),
(18, '240509741', 1, 7, NULL, NULL, 'default.png', 'Bintang Alief', 'shafiraresleyy@gmail.com', '202cb962ac59075b964b07152d234b70', 'user', 'non-aktif', 'user', '2026-06-03 06:36:53'),
(19, '6738729816', 3, 1, NULL, NULL, 'default.png', 'Karolina Hesti', 'karolina@gmail.com', '$2y$10$IT7neYMBjiDAsrl9MMxqiOJVsKS7inH6cLarAkmNuxR8QePDS7uKW', 'user', 'aktif', 'user', '2026-06-03 04:11:00'),
(20, '240509740', 2, 7, NULL, NULL, 'default.png', 'Aziza Damayanti', 'aziza@gmail.com', '25f9e794323b453885f5181f1b624d0b', 'user', 'aktif', 'user', '2026-06-03 04:10:15'),
(21, '24050974023', 1, 8, NULL, NULL, 'user_21_1780412009.jpg', 'Mikal Alhadian', 'alhadianm@gmail.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user', '2026-06-03 04:10:02'),
(22, '2345678901', 2, 5, NULL, NULL, 'default.png', 'Velisa Alya', 'velisaalya@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'user', 'aktif', 'user', '2026-06-03 04:09:54'),
(23, '24538762', 1, 1, NULL, NULL, 'default.png', 'Chintya Elsa', 'chintya@gmail.com', '4297f44b13955235245b2497399d7a93', 'user', 'aktif', 'user', '2026-06-03 03:33:48'),
(24, '26514678', 2, 2, NULL, NULL, 'user_24_1780459709.jpg', 'Jungkook Ganteng', 'jungkook@gmail.com', '4297f44b13955235245b2497399d7a93', 'user', 'aktif', 'user', '2026-06-03 04:13:57'),
(25, '57298621', 3, 4, NULL, NULL, 'default.png', 'Wisnu Lukman', 'wisnu@gmail.com', '$2y$10$T3GRUQ.z8DsTlt/Bw26Ya.02qVGtF874K9otHqwd6.pFudmKKW8u.', 'user', 'aktif', 'user', '2026-06-03 03:34:50'),
(26, '09876543', 2, 9, NULL, NULL, 'default.png', 'Ilhan', 'Ilhan@gmail.com', '4297f44b13955235245b2497399d7a93', 'user', 'aktif', 'user', '2026-06-03 04:46:55'),
(27, '5378253873', 2, 7, NULL, NULL, 'default.png', 'Bintang Artha', 'bintang@gmail.com', '$2y$10$RfNQ62b3CZ61sDHCphg.i.2JWG564unhQSy1b9aTyUXcLUXp7hvQ.', 'user', 'aktif', 'user', '2026-06-03 06:37:58'),
(28, '32487645', 3, 1, NULL, NULL, 'default.png', 'Inces Vel', 'incesvel@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'user', 'aktif', 'user', '2026-06-03 11:37:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_beli`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=224;

--
-- AUTO_INCREMENT for table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_beli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_pinjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `books` (`id_buku`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
