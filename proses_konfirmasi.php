<?php
session_start();
include 'config.php';
include 'notif_helper.php';

if (!isset($_SESSION['admin'])) {
    header('Location: index.php'); exit;
}

$id       = (int)$_GET['id'];
$aksi     = $_GET['aksi'];
$admin_id = (int)$_SESSION['id_admin'];

$res  = mysqli_query($conn, "
    SELECT p.id_pinjam, p.id_buku,
           u.id AS uid, u.username,
           b.judul
    FROM peminjaman p
    JOIN user u ON p.id_user = u.id
    JOIN books b ON p.id_buku = b.id_buku
    WHERE p.id_pinjam = '$id' LIMIT 1
");
$data = mysqli_fetch_assoc($res);

if (!$data) {
    header("Location: admin_peminjaman.php"); exit;
}

if ($aksi == 'setuju') {
    mysqli_query($conn, "UPDATE peminjaman SET status='Dikonfirmasi' WHERE id_pinjam='$id'");

    kirimNotifUser($conn, $data['uid'], 'acc',
        'Peminjaman Disetujui',
        'Peminjaman buku "' . $data['judul'] . '" telah disetujui. Silakan ambil bukumu di perpustakaan.',
        $id
    );

} elseif ($aksi == 'tolak') {
    mysqli_query($conn, "UPDATE peminjaman SET status='Ditolak' WHERE id_pinjam='$id'");

    kirimNotifUser($conn, $data['uid'], 'reject',
        'Peminjaman Ditolak',
        'Maaf, peminjaman buku "' . $data['judul'] . '" kamu ditolak oleh admin.',
        $id
    );

} elseif ($aksi == 'ambil') {
    mysqli_query($conn, "UPDATE peminjaman SET status='Dipinjam' WHERE id_pinjam='$id'");
    mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id_buku='{$data['id_buku']}'");

    // Notif ke user: buku diserahkan
    kirimNotifUser($conn, $data['uid'], 'pickup',
        'Buku Sudah Diserahkan',
        'Buku "' . $data['judul'] . '" telah diserahkan oleh admin. Selamat membaca! Jangan lupa kembalikan tepat waktu ya.',
        $id
    );

    // Notif ke admin yang login: konfirmasi buku diserahkan
    kirimNotifAdmin($conn,
        'Buku Diserahkan ke Peminjam',
        $data['username'] . ' telah mengambil buku "' . $data['judul'] . '".',
        $id,
        $admin_id
    );
}

header("Location: admin_peminjaman.php");
exit;