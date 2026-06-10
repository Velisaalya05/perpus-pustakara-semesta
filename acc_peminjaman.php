<?php
session_start();
header('Content-Type: application/json');
include 'config.php';

if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$peminjaman_id = $_POST['peminjaman_id'];

// Ambil data peminjaman + nama user + judul buku
$stmt = mysqli_prepare($conn, "
    SELECT p.*, b.judul, u.nama
    FROM peminjaman p
    JOIN books b ON p.id_buku = b.id
    JOIN user u ON p.id_user = u.id
    WHERE p.id = ?
");
mysqli_stmt_bind_param($stmt, 'i', $peminjaman_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    exit();
}

// Update status_approval jadi diterima
mysqli_query($conn, "UPDATE peminjaman SET status_approval='diterima' WHERE id=$peminjaman_id");

// Notif untuk user: peminjaman diterima
$title1 = "Peminjaman kamu diterima!";
$msg1   = "Buku \"" . $data['judul'] . "\" silakan diambil di perpustakaan.";
$stmt1  = mysqli_prepare($conn, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id) VALUES (?, 'user', 'acc', ?, ?, ?)");
mysqli_stmt_bind_param($stmt1, 'issi', $data['id_user'], $title1, $msg1, $peminjaman_id);
mysqli_stmt_execute($stmt1);

// Notif untuk user: suruh ambil buku
$title2 = "Ambil buku di perpustakaan";
$msg2   = "Tunjukkan halaman ini ke petugas perpus sebagai bukti.";
$stmt2  = mysqli_prepare($conn, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id) VALUES (?, 'user', 'pickup', ?, ?, ?)");
mysqli_stmt_bind_param($stmt2, 'issi', $data['id_user'], $title2, $msg2, $peminjaman_id);
mysqli_stmt_execute($stmt2);

// Ambil id admin dari database
$adm = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM user WHERE username='" . $_SESSION['admin'] . "'"));
$admin_id = $adm['id'];
$title3   = "Peminjaman diterima";
$msg3     = $data['nama'] . " — " . $data['judul'];
$stmt3    = mysqli_prepare($conn, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id) VALUES (?, 'admin', 'acc', ?, ?, ?)");
mysqli_stmt_bind_param($stmt3, 'issi', $admin_id, $title3, $msg3, $peminjaman_id);
mysqli_stmt_execute($stmt3);

echo json_encode(['status' => 'ok']);