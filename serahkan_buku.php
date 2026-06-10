<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php"); exit();
}

$id_transaksi = isset($_GET['id_beli']) ? mysqli_real_escape_string($conn, $_GET['id_beli']) : '';
if (!$id_transaksi) {
    header("Location: admin_pembelian.php?msg=err"); exit();
}

// Ambil data — status Menunggu ATAU Ambil (jaga-jaga beda nilai enum)
$q = mysqli_query($conn, "
    SELECT t.id_transaksi, t.id_user, t.total_harga, b.judul, u.username
    FROM transaksi t
    JOIN user  u ON t.id_user = u.id
    JOIN books b ON t.id_buku = b.id_buku
    WHERE t.id_transaksi = '$id_transaksi'
    LIMIT 1
");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: admin_pembelian.php?msg=err"); exit();
}

// Update status → Berhasil
mysqli_query($conn, "UPDATE transaksi SET status='Berhasil' WHERE id_transaksi='$id_transaksi'");

$id_user   = (int)$data['id_user'];
$judul     = mysqli_real_escape_string($conn, $data['judul']);
$uname     = mysqli_real_escape_string($conn, $data['username']);
$harga_fmt = number_format($data['total_harga'], 0, ',', '.');

// Notif ke USER
mysqli_query($conn, "
    INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id, is_read, created_at)
    VALUES ($id_user, 'user', 'buy_serahkan',
            'Buku Sudah Diserahkan! 📚',
            'Buku \"$judul\" telah diserahkan oleh admin. Selamat menikmati bacaanmu!',
            NULL, 0, NOW())
");

// Notif ke admin sendiri (log)
$id_admin = (int)$_SESSION['admin'];
mysqli_query($conn, "
    INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id, is_read, created_at)
    VALUES ($id_admin, 'admin', 'buy_serahkan',
            'Buku Berhasil Diserahkan',
            'Kamu sudah menyerahkan buku \"$judul\" kepada $uname.',
            NULL, 0, NOW())
");

header("Location: admin_pembelian.php?msg=serahkan_ok");
exit();
?>