<?php
session_start();
include 'config.php';
include_once 'notif_helper.php';

if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Sesi habis, silakan login kembali!'); window.location.href='index.php';</script>";
    exit();
}

$id_user = $_SESSION['id_user']; 
$id_buku = isset($_GET['id_buku']) ? mysqli_real_escape_string($conn, $_GET['id_buku']) : null;

if ($id_buku) {
    $cek_pinjam = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_user='$id_user' AND id_buku='$id_buku' AND status != 'Selesai'");
    
    if (mysqli_num_rows($cek_pinjam) > 0) {
        echo "<script>alert('Kamu sudah mengajukan peminjaman buku ini atau sedang meminjamnya!'); window.location.href='user_dashboard.php';</script>";
        exit();
    }

    $tgl_p = date('Y-m-d');
    $tgl_k = date('Y-m-d', strtotime('+3 days'));

    $sql = "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) 
            VALUES ('$id_user', '$id_buku', '$tgl_p', '$tgl_k', 'Pending')";
    
    if (mysqli_query($conn, $sql)) {
        $id_pinjam = mysqli_insert_id($conn);

        $q_buku    = mysqli_query($conn, "SELECT judul FROM books WHERE id_buku='$id_buku'");
        $data_buku = mysqli_fetch_assoc($q_buku);
        $judul_buku = $data_buku['judul'] ?? 'Buku';

        $q_user    = mysqli_query($conn, "SELECT username FROM user WHERE id='$id_user'");
        $data_user = mysqli_fetch_assoc($q_user);
        $username  = $data_user['username'] ?? 'Pengguna';

        // Notif ke USER
        kirimNotifUser($conn, $id_user, 'request',
            'Pengajuan Peminjaman Terkirim',
            'Permintaan pinjam buku "' . $judul_buku . '" telah dikirim. Tunggu konfirmasi admin.',
            $id_pinjam
        );

        // Notif ke ADMIN
        kirimNotifAdmin($conn,
            'Permintaan Peminjaman Baru',
            $username . ' mengajukan peminjaman buku "' . $judul_buku . '".',
            $id_pinjam
        );

        echo "<script>alert('Permintaan pinjam berhasil dikirim! Silakan tunggu konfirmasi admin.'); window.location.href='user_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: user_dashboard.php");
}
?>