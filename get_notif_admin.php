<?php
session_start();
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['notifications' => [], 'unread_count' => 0]);
    exit();
}

// Ambil id dari username session (karena session hanya simpan username)
$username = mysqli_real_escape_string($conn, $_SESSION['admin']);
$res_uid  = mysqli_query($conn, "SELECT id FROM user WHERE username='$username' LIMIT 1");
$row_uid  = mysqli_fetch_assoc($res_uid);
if (!$row_uid) {
    echo json_encode(['notifications' => [], 'unread_count' => 0]);
    exit();
}
$user_id = (int)$row_uid['id'];

$stmt2 = mysqli_prepare($conn, "
    SELECT n.id, n.type, n.title, n.message, n.peminjaman_id, n.is_read, n.created_at,
           p.status as status_pinjam
    FROM notifications n
    LEFT JOIN peminjaman p ON n.peminjaman_id = p.id_pinjam
    WHERE n.user_id = ? AND n.role = 'admin'
    ORDER BY n.created_at DESC
    LIMIT 20
");
mysqli_stmt_bind_param($stmt2, 'i', $user_id);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);

$notifs = [];
// SESUDAH — generate link otomatis kalau kolom link kosong
while ($n = mysqli_fetch_assoc($result2)) {
    // Fallback: kalau link belum ada, generate dari type & peminjaman_id
    if (empty($n['link']) && $n['peminjaman_id']) {
        if (in_array($n['type'], ['buy_request', 'buy_paid'])) {
            $n['link'] = 'admin_pembelian.php?highlight=' . $n['peminjaman_id'];
        } elseif ($n['type'] === 'request') {
            $n['link'] = 'admin_peminjaman.php?highlight=' . $n['peminjaman_id'];
        }
    }
    $notifs[] = $n;
}

$unread = count(array_filter($notifs, fn($n) => $n['is_read'] == 0));

echo json_encode([
    'notifications' => $notifs,
    'unread_count'  => $unread
]);