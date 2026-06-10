

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `anggota` (
  `id` int(10) UNSIGNED NOT NULL,
  `no_anggota` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` char(16) NOT NULL COMMENT 'Nomor Induk Kependudukan (16 digit)',
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `kota_domisili` varchar(60) NOT NULL,
  `alamat` text NOT NULL,
  `jenis_member` enum('Pelajar','Umum','Lansia','Disabilitas') NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `instansi` varchar(150) DEFAULT NULL COMMENT 'Opsional: sekolah/universitas/instansi',
  `alasan` text NOT NULL COMMENT 'Alasan mendaftar menjadi member',
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Aktif','Nonaktif','Pending') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel data anggota / member Perpustakaan Daerah Jawa Timur';


INSERT INTO `anggota` (`id`, `no_anggota`, `nama`, `nik`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `email`, `telepon`, `kota_domisili`, `alamat`, `jenis_member`, `pekerjaan`, `instansi`, `alasan`, `tanggal_daftar`, `status`) VALUES
(1, 'PERP-2026-AZI1234', 'Aziza Damayanti', '3578025504040001', 'Surabaya', '2004-04-15', 'Perempuan', 'aziza.damayanti@email.com', '081234567890', 'Kota Surabaya', 'Jl. Raya Darmo No. 10 RT 01/RW 02 Kecamatan Wonokromo', 'Pelajar', 'Mahasiswa', 'Universitas Negeri Surabaya', 'Ingin memanfaatkan koleksi buku dan jurnal untuk menunjang perkuliahan.', '2026-05-05 04:17:16', 'Aktif'),
(2, 'PERP-2026-BUD5678', 'Budi Santoso', '3571011203850002', 'Malang', '1985-03-12', 'Laki-laki', 'budi.santoso@gmail.com', '082198765432', 'Kota Malang', 'Jl. Soekarno Hatta No. 55 RT 03/RW 05 Kecamatan Lowokwaru', 'Umum', 'Guru', 'SMA Negeri 1 Malang', 'Mencari referensi bahan ajar dan buku pendidikan untuk kebutuhan mengajar.', '2026-05-05 04:17:16', 'Aktif'),
(3, 'PERP-2026-SRI9012', 'Sri Wahyuni', '3574025506600003', 'Sidoarjo', '1960-06-25', 'Perempuan', 'sriwahyuni60@yahoo.com', '085312345678', 'Kab. Sidoarjo', 'Jl. Pahlawan No. 7 RT 02/RW 01 Kecamatan Sidoarjo', 'Lansia', 'Pensiunan', NULL, 'Mengisi waktu luang dengan membaca buku dan mengikuti program literasi untuk lansia.', '2026-05-05 04:17:16', 'Aktif');


CREATE TABLE `books` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `harga_beli` decimal(10,2) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id_buku`, `judul`, `penulis`, `kategori`, `penerbit`, `stok`, `harga_beli`, `cover`) VALUES
(6, 'Home Sweet Lone', 'Almira Bastari', 'Fiksi', 'Gramedia Pustaka Utama', 2, 65000.00, 'Home_Sweet_Loan.jpg'),
(7, 'Cantik Itu Luka', 'Eka Kurniawan', 'Non-Fiksi', 'Gramedia Pustaka Utama', 4, 56000.00, '9786020366517_Cantik-Itu-Luka-Hard-Cover---Limited-Edition.avif'),
(8, 'Pulang-Pergi', 'Tere Liye', 'Non-Fiksi', 'Gramedia Pustaka Utama', 2, 76000.00, 'pulang-pergi_tere_liye.jpeg'),
(9, 'Laut Bercerita', 'Leila S. Chudori', 'Fiksi', 'Gramedia Pustaka Utama', 2, 115000.00, 'laut-bercerita.jpg'),
(10, 'Sumur', 'Eka Kurniawan', 'Non-Fiksi', 'Gramedia Pustaka Utama', 3, 89000.00, 'sumur.jpg'),
(11, 'Jingga dan Senja', 'Esti Kinasih', 'Non-Fiksi', 'Gramedia Pustaka Utama', 1, 89000.00, 'Jingga dan Senja.jpg'),
(12, 'Seporsi Mie Ayam Sebelum Mati', 'Brian Khrisna', 'Fiksi', 'Gramedia Pustaka Utama', 4, 98000.00, 'Seporsi Mie Ayam Sebelum Mati.jpg'),
(13, 'Simulasi Sakaratul Maut', 'Titan Sadewo', 'Fiksi', 'Gramedia Pustaka Utama', 3, 78000.00, 'Simulasi Sakaratul Maut.avif'),
(14, 'Pada Sebuah Kapal', 'NH. Dini', 'Fiksi', 'Gramedia Pustaka Utama', 3, 84000.00, 'zytkmzr8np3sp5t7xytcqr.jpg'),
(15, 'Notebook By Her', 'Esti Kinasih', 'Fiksi', 'Gramedia Pustaka Utama', 2, 98000.00, 'Notebook About Her.png');


CREATE TABLE `log_aktivitas` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_anggota` int(10) UNSIGNED NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Log perubahan status atau aktivitas anggota';


CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `type` varchar(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `peminjaman_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `notifications` (`id`, `user_id`, `role`, `type`, `title`, `message`, `peminjaman_id`, `is_read`, `created_at`) VALUES
(1, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Pada Sebuah Kapal\"', 27, 0, '2026-05-01 17:16:43'),
(2, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Pada Sebuah Kapal\"', 27, 1, '2026-05-01 17:16:43'),
(3, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 27, 1, '2026-05-01 17:17:06'),
(4, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 27, 1, '2026-05-01 17:17:06'),
(5, 15, 'admin', 'acc', 'Peminjaman diterima', 'Mikal Alhadian — Pada Sebuah Kapal', 27, 1, '2026-05-01 17:17:06'),
(6, 16, 'user', 'reject', 'Peminjaman kamu ditolak', 'Buku \"Pada Sebuah Kapal\" tidak dapat dipinjam saat ini. Hubungi petugas perpus.', 27, 1, '2026-05-01 17:17:19'),
(7, 15, 'admin', 'reject', 'Peminjaman ditolak', 'Mikal Alhadian — Pada Sebuah Kapal', 27, 1, '2026-05-01 17:17:19'),
(8, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 27, 1, '2026-05-01 17:17:35'),
(9, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 27, 1, '2026-05-01 17:17:35'),
(10, 15, 'admin', 'acc', 'Peminjaman diterima', 'Mikal Alhadian — Pada Sebuah Kapal', 27, 1, '2026-05-01 17:17:35'),
(11, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 27, 1, '2026-05-01 18:37:06'),
(12, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 27, 1, '2026-05-01 18:37:06'),
(13, 15, 'admin', 'acc', 'Peminjaman diterima', 'Mikal Alhadian — Pada Sebuah Kapal', 27, 1, '2026-05-01 18:37:06'),
(14, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Jingga dan Senja\"', 28, 1, '2026-05-01 18:49:43'),
(15, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Jingga dan Senja\"', 28, 1, '2026-05-01 18:49:43'),
(16, 16, 'user', 'reject', 'Peminjaman kamu ditolak', 'Buku \"Jingga dan Senja\" tidak dapat dipinjam saat ini. Hubungi petugas perpus.', 28, 1, '2026-05-01 18:50:00'),
(17, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 29, 1, '2026-05-01 19:26:49'),
(18, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 29, 1, '2026-05-01 19:26:49'),
(19, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Notebook By Her\" silakan diambil di perpustakaan.', 29, 1, '2026-05-01 19:27:11'),
(20, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 29, 1, '2026-05-01 19:27:11'),
(21, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Notebook By Her\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 29, 1, '2026-05-01 19:27:24'),
(22, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Seporsi Mie Ayam Sebelum Mati\"', 30, 1, '2026-05-01 20:23:40'),
(23, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Seporsi Mie Ayam Sebelum Mati\"', 30, 1, '2026-05-01 20:23:40'),
(24, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" silakan diambil di perpustakaan.', 30, 1, '2026-05-01 20:24:08'),
(25, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 30, 1, '2026-05-01 20:24:08'),
(26, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 30, 1, '2026-05-01 20:24:42'),
(27, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Simulasi Sakaratul Maut\"', 31, 1, '2026-05-01 20:25:36'),
(28, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Simulasi Sakaratul Maut\"', 31, 1, '2026-05-01 20:25:36'),
(29, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Simulasi Sakaratul Maut\" silakan diambil di perpustakaan.', 31, 1, '2026-05-01 20:25:58'),
(30, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 31, 1, '2026-05-01 20:25:58'),
(31, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Pada Sebuah Kapal\"', 32, 1, '2026-05-01 20:45:23'),
(32, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Pada Sebuah Kapal\"', 32, 1, '2026-05-01 20:45:23'),
(33, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Pada Sebuah Kapal\" silakan diambil di perpustakaan.', 32, 1, '2026-05-01 20:47:26'),
(34, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 32, 1, '2026-05-01 20:47:26'),
(35, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Seporsi Mie Ayam Sebelum Mati\"', 33, 1, '2026-05-01 20:49:21'),
(36, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Seporsi Mie Ayam Sebelum Mati\"', 33, 1, '2026-05-01 20:49:21'),
(37, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" silakan diambil di perpustakaan.', 33, 1, '2026-05-01 20:49:49'),
(38, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus.', 33, 1, '2026-05-01 20:49:49'),
(39, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 33, 1, '2026-05-01 20:50:49'),
(40, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 34, 1, '2026-05-01 21:36:58'),
(41, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 34, 1, '2026-05-01 21:36:58'),
(42, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus untuk mengambil buku kamu.', 34, 1, '2026-05-01 21:37:14'),
(43, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Notebook By Her\" sudah dikonfirmasi. Segera ambil di perpustakaan.', 34, 1, '2026-05-01 21:37:14'),
(44, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Notebook By Her\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 34, 1, '2026-05-01 21:37:55'),
(45, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih! 📚', 'Buku \"Seporsi Mie Ayam Sebelum Mati\" berhasil dikembalikan. Membaca adalah investasi terbaik untuk dirimu.', 33, 1, '2026-05-01 21:42:36'),
(46, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Pada Sebuah Kapal\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 32, 1, '2026-05-01 21:42:40'),
(47, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Simulasi Sakaratul Maut\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 31, 1, '2026-05-01 21:42:42'),
(48, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih! 📚', 'Buku \"Pada Sebuah Kapal\" berhasil dikembalikan. Teruslah menjelajahi dunia lewat buku.', 32, 1, '2026-05-01 21:42:43'),
(49, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih! 📚', 'Buku \"Simulasi Sakaratul Maut\" berhasil dikembalikan. Jangan berhenti membaca!', 31, 1, '2026-05-01 21:42:46'),
(50, 3, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 35, 1, '2026-05-01 21:49:54'),
(51, 15, 'admin', 'request', 'Permintaan Peminjaman Baru', 'Mikal Alhadian ingin meminjam \"Notebook By Her\"', 35, 1, '2026-05-01 21:49:54'),
(52, 16, 'user', 'pickup', 'Ambil buku di perpustakaan', 'Tunjukkan notifikasi ini ke petugas perpus untuk mengambil buku kamu.', 35, 1, '2026-05-01 21:50:13'),
(53, 16, 'user', 'acc', 'Peminjaman kamu diterima!', 'Buku \"Notebook By Her\" sudah dikonfirmasi. Segera ambil di perpustakaan.', 35, 1, '2026-05-01 21:50:13'),
(54, 16, 'user', 'borrowed', 'Buku sudah kamu terima!', 'Buku \"Notebook By Her\" sudah resmi dipinjam. Kembalikan sebelum deadline ya!', 35, 1, '2026-05-01 21:50:40'),
(55, 16, 'user', 'return', 'Buku sudah dikembalikan, terima kasih! 📚', 'Buku \"Notebook By Her\" berhasil dikembalikan. Membaca adalah investasi terbaik untuk dirimu.', 35, 1, '2026-05-01 21:50:51');


CREATE TABLE `peminjaman` (
  `id_pinjam` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `tgl_konfirmasi_user` datetime DEFAULT NULL,
  `denda` int(11) DEFAULT 0,
  `status` enum('Pending','Dikonfirmasi','Dipinjam','Ditolak','Selesai') DEFAULT 'Pending',
  `denda_akhir` int(11) DEFAULT 0,
  `status_approval` enum('pending','diterima','ditolak','diambil') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `peminjaman` (`id_pinjam`, `id_user`, `id_buku`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_dikembalikan`, `tgl_konfirmasi_user`, `denda`, `status`, `denda_akhir`, `status_approval`) VALUES
(1, 2, 12, '2026-04-25', '2026-05-02', '2026-04-26', NULL, 0, 'Selesai', 0, 'diterima'),
(2, 2, 6, '2026-04-25', '2026-05-02', '2026-04-26', NULL, 0, 'Selesai', 0, 'diterima'),
(3, 4, 11, '2026-04-15', '2026-04-18', '2026-04-26', NULL, 0, 'Selesai', 8000, 'diterima'),
(4, 2, 8, '2026-04-21', '2026-04-24', '2026-04-26', NULL, 0, 'Selesai', 2000, 'diterima'),
(5, 12, 13, '2026-04-21', '2026-04-24', '2026-04-26', NULL, 0, 'Selesai', 2000, 'diterima'),
(6, 2, 10, '2026-04-26', '2026-05-03', '2026-04-26', NULL, 0, 'Selesai', 0, 'diterima'),
(7, 11, 7, '2026-04-26', '2026-04-29', '2026-04-29', NULL, 0, 'Selesai', 0, 'diterima'),
(8, 9, 9, '2026-04-26', '2026-04-29', '2026-04-27', NULL, 0, 'Selesai', 0, 'diterima'),
(9, 5, 15, '2026-04-26', '2026-04-29', '2026-04-27', NULL, 0, 'Selesai', 0, 'diterima'),
(10, 2, 14, '2026-04-27', '2026-05-04', '2026-04-29', NULL, 0, 'Selesai', 0, 'diterima'),
(11, 2, 15, '2026-04-27', '2026-05-04', '2026-04-27', NULL, 0, 'Selesai', 0, 'diterima'),
(13, 7, 15, '2026-04-21', '2026-04-24', '2026-04-29', NULL, 0, 'Selesai', 5000, 'diterima'),
(14, 8, 7, '2026-04-24', '2026-04-27', '2026-04-29', NULL, 0, 'Selesai', 2000, 'diterima'),
(16, 13, 8, '2026-04-25', '2026-04-28', '2026-04-29', NULL, 0, 'Selesai', 1000, 'diterima'),
(17, 2, 12, '2026-04-28', '2026-05-05', '2026-04-28', NULL, 0, 'Selesai', 0, 'diterima'),
(18, 2, 11, '2026-04-29', '2026-05-06', '2026-04-29', NULL, 0, 'Selesai', 0, 'diterima'),
(21, 2, 14, '2026-04-30', '2026-05-03', '2026-04-30', NULL, 0, 'Selesai', 0, 'diterima'),
(22, 12, 7, '2026-04-28', '2026-05-01', '2026-04-30', NULL, 0, 'Selesai', 0, 'diterima'),
(23, 7, 6, '2026-04-30', '2026-05-03', NULL, NULL, 0, 'Dipinjam', 0, 'diambil'),
(24, 2, 15, '2026-04-30', '2026-05-03', NULL, NULL, 0, 'Dipinjam', 0, 'diambil'),
(25, 6, 15, '2026-05-01', '2026-05-04', NULL, NULL, 0, 'Pending', 0, 'pending'),
(26, 16, 12, '2026-05-01', '2026-05-04', '2026-05-01', NULL, 0, 'Selesai', 0, 'pending'),
(27, 16, 14, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima'),
(28, 16, 11, '2026-05-01', '2026-05-08', NULL, NULL, 0, 'Ditolak', 0, 'ditolak'),
(29, 16, 15, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima'),
(30, 16, 12, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima'),
(31, 16, 13, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima'),
(32, 16, 14, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima'),
(33, 16, 12, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima'),
(34, 16, 15, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima'),
(35, 16, 15, '2026-05-01', '2026-05-08', '2026-05-01', NULL, 0, 'Selesai', 0, 'diterima');

-- --------------------------------------------------------

--
-- Stand-in structure for view `rekap_per_jenis`
-- (See below for the actual view)
--
CREATE TABLE `rekap_per_jenis` (
`jenis_member` enum('Pelajar','Umum','Lansia','Disabilitas')
,`jumlah_anggota` bigint(21)
,`aktif` decimal(23,0)
,`nonaktif` decimal(23,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `rekap_per_kota`
-- (See below for the actual view)
--
CREATE TABLE `rekap_per_kota` (
`kota_domisili` varchar(60)
,`jumlah_anggota` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `NISN` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT 'default.png',
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('aktif','non-aktif') NOT NULL,
  `user_type` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `NISN`, `foto`, `username`, `email`, `password`, `role`, `status`, `user_type`) VALUES
(2, '4208538196', 'default.png', 'Gaamar Gaali', 'elsachintya022@gmail.com', '25f9e794323b453885f5181f1b624d0b', 'user', 'aktif', 'user'),
(3, '000000000', 'default.png', 'Admin Imup', 'admin123@gmail.com', '4297f44b13955235245b2497399d7a93', 'admin', 'aktif', 'admin'),
(4, '123456789', 'default.png', 'Elsa Chintya', 'elsachintya@gmail.com', '25f9e794323b453885f5181f1b624d0b', 'user', 'aktif', 'user'),
(5, '10002002', 'default.png', 'Ararya Jati Maheswara', 'ararya.jati@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(6, '10002002', 'default.png', 'Binar Mentari Putri', 'binar.mentari@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(7, '10002003', 'default.png', 'Candra Winata Kusuma', 'candra.winata@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(8, '10002004', 'default.png', 'Dafa Althafandra', 'dafa.althaf@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(9, '10002005', 'default.png', 'Eira Syahira Azzahra', 'eira.syahira@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(10, '10002006', 'default.png', 'Farrel Arkana Putra', 'farrel.arkana@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(11, '10002007', 'default.png', 'Gisela Putri Kirana', 'gisela.putri@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(12, '10002008', 'default.png', 'Harsa Nalendra Jati', 'harsa.nalendra@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(13, '10002009', 'default.png', 'Indra Maheswara Dewa', 'indra.maheswara@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(14, '10002010', 'default.png', 'Jovanka Anya Calista', 'jovanka.anya@pustakara.com', '202cb962ac59075b964b07152d234b70', 'user', 'aktif', 'user'),
(15, '2345678901', 'default.png', 'ADMIN IMUT', 'adminimut123@gmail.com', '25d55ad283aa400af464c76d713c07ad', 'admin', 'aktif', 'admin'),
(16, '0987654321', 'default.png', 'Mikal Alhadian', 'alhadianm@gmail.com', '25d55ad283aa400af464c76d713c07ad', 'user', 'aktif', 'user');

-- --------------------------------------------------------

--
-- Structure for view `rekap_per_jenis`
--
DROP TABLE IF EXISTS `rekap_per_jenis`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekap_per_jenis`  AS SELECT `anggota`.`jenis_member` AS `jenis_member`, count(0) AS `jumlah_anggota`, sum(`anggota`.`status` = 'Aktif') AS `aktif`, sum(`anggota`.`status` = 'Nonaktif') AS `nonaktif` FROM `anggota` GROUP BY `anggota`.`jenis_member` ;

-- --------------------------------------------------------

--
-- Structure for view `rekap_per_kota`
--
DROP TABLE IF EXISTS `rekap_per_kota`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekap_per_kota`  AS SELECT `anggota`.`kota_domisili` AS `kota_domisili`, count(0) AS `jumlah_anggota` FROM `anggota` GROUP BY `anggota`.`kota_domisili` ORDER BY count(0) DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_anggota` (`no_anggota`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_nama` (`nama`),
  ADD KEY `idx_jenis_member` (`jenis_member`),
  ADD KEY `idx_kota` (`kota_domisili`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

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
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_pinjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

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
