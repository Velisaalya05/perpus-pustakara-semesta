<?php
session_start();
header('Content-Type: application/json');
include 'koneksi.php'; 

if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$id_transaksi = isset($_POST['id_transaksi']) ? $_POST['id_transaksi'] : ($_GET['id'] ?? '');

if (empty($id_transaksi)) {
    echo json_encode(['status' => 'error', 'message' => 'ID Transaksi tidak diberikan']);
    exit();
}

// Ambil data transaksi awal
$stmt = mysqli_prepare($koneksi, "
    SELECT t.*, b.judul, u.username
    FROM transaksi t
    JOIN books b ON t.id_buku = b.id_buku
    JOIN user u ON t.id_user = u.id
    WHERE t.id_transaksi = ?
");
mysqli_stmt_bind_param($stmt, 's', $id_transaksi);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    exit();
}

// Update status transaksi menjadi 'Gagal'
mysqli_query($koneksi, "UPDATE transaksi SET status='Gagal' WHERE id_transaksi='$id_transaksi'");

// Notif user bahwa transaksi ditolak
$title = "Pembayaran ditolak";
$msg = "Pembelian buku \"" . $data['judul'] . "\" ditolak oleh admin.";
$stmt2 = mysqli_prepare($koneksi, "INSERT INTO notifications (user_id, role, type, title, message) VALUES (?, 'user', 'payment', ?, ?)");
mysqli_stmt_bind_param($stmt2, 'iss', $data['id_user'], $title, $msg);
mysqli_stmt_execute($stmt2);

// Notif admin
$adm = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM user WHERE username='" . mysqli_real_escape_string($koneksi, $_SESSION['admin']) . "'"));
$admin_id = isset($adm['id']) ? $adm['id'] : 1;
$title2 = "Pembelian ditolak";
$msg2 = "Transaksi " . $data['username'] . " untuk " . $data['judul'] . " telah ditolak.";
$stmt3 = mysqli_prepare($koneksi, "INSERT INTO notifications (user_id, role, type, title, message) VALUES (?, 'admin', 'payment', ?, ?)");
mysqli_stmt_bind_param($stmt3, 'iss', $admin_id, $title2, $msg2);
mysqli_stmt_execute($stmt3);

if (isset($_GET['id'])) {
    echo "<script>alert('Transaksi berhasil ditolak (Status Gagal).'); window.location='admin_pembelian.php';</script>";
} else {
    echo json_encode(['status' => 'ok', 'message' => 'Transaksi berhasil ditolak']);
}
exit();
?>