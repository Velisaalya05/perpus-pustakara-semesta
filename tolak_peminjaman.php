<?php
session_start();
header('Content-Type: application/json');
include 'config.php';

if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$peminjaman_id = $_POST['peminjaman_id'];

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


mysqli_query($conn, "UPDATE peminjaman SET status_approval='ditolak' WHERE id=$peminjaman_id");

$title1 = "Peminjaman kamu ditolak";
$msg1   = "Buku \"" . $data['judul'] . "\" tidak dapat dipinjam saat ini. Hubungi petugas perpus.";
$stmt1  = mysqli_prepare($conn, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id) VALUES (?, 'user', 'reject', ?, ?, ?)");
mysqli_stmt_bind_param($stmt1, 'issi', $data['id_user'], $title1, $msg1, $peminjaman_id);
mysqli_stmt_execute($stmt1);

// Ambil id admin dari database
$adm = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM user WHERE username='" . $_SESSION['admin'] . "'"));
$admin_id = $adm['id'];
$title2   = "Peminjaman ditolak";
$msg2     = $data['nama'] . " — " . $data['judul'];
$stmt2    = mysqli_prepare($conn, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id) VALUES (?, 'admin', 'reject', ?, ?, ?)");
mysqli_stmt_bind_param($stmt2, 'issi', $admin_id, $title2, $msg2, $peminjaman_id);
mysqli_stmt_execute($stmt2);

echo json_encode(['status' => 'ok']);