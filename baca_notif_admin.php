<?php
// baca_notif_admin.php — Tandai notifikasi ADMIN sebagai sudah dibaca
session_start();
header('Content-Type: application/json');
include 'config.php';

if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'unauthorized']);
    exit();
}

$notif_id = (int)($_POST['notif_id'] ?? 0);
if ($notif_id <= 0) {
    echo json_encode(['status' => 'invalid']);
    exit();
}

// Pastikan notifikasi ini milik admin yang sedang login (keamanan)
$username = mysqli_real_escape_string($conn, $_SESSION['admin']);
$res = mysqli_query($conn, "SELECT id FROM user WHERE username='$username' LIMIT 1");
$row = mysqli_fetch_assoc($res);
if (!$row) {
    echo json_encode(['status' => 'error']);
    exit();
}
$user_id = (int)$row['id'];

mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE id=$notif_id AND user_id=$user_id AND role='admin'");

echo json_encode(['status' => 'ok']);