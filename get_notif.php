<?php
session_start();
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || !isset($_SESSION['id_user'])) {
    echo json_encode(['notifications' => [], 'unread_count' => 0]);
    exit();
}

$user_id = (int)$_SESSION['id_user'];

// ── CEK REMINDER H-1 ─────────────────────────────────────────
$besok = date('Y-m-d', strtotime('+1 day'));

$q_reminder = mysqli_query($conn, "
    SELECT p.id_pinjam, b.judul
    FROM peminjaman p
    JOIN books b ON p.id_buku = b.id_buku
    WHERE p.id_user = $user_id
    AND p.status = 'Dipinjam'
    AND p.tanggal_kembali = '$besok'
    AND NOT EXISTS (
        SELECT 1 FROM notifications n
        WHERE n.user_id = $user_id
        AND n.peminjaman_id = p.id_pinjam
        AND n.type = 'reminder'
    )
");

while ($r = mysqli_fetch_assoc($q_reminder)) {
    mysqli_query($conn, "INSERT INTO notifications 
        (user_id, role, type, title, message, peminjaman_id, is_read, created_at)
        VALUES (
            $user_id, 'user', 'reminder',
            'Pengingat Pengembalian Buku',
            'Besok adalah batas pengembalian buku \"{$r['judul']}\". Kembalikan tepat waktu agar tidak kena denda!',
            {$r['id_pinjam']}, 0, NOW()
        )");
}
// ─────────────────────────────────────────────────────────────

$stmt = mysqli_prepare($conn, "
    SELECT id, type, title, message, peminjaman_id, is_read, created_at
    FROM notifications
    WHERE user_id = ? AND role = 'user'
    ORDER BY created_at DESC
    LIMIT 20
");
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$notifs = [];
while ($n = mysqli_fetch_assoc($result)) {
    $notifs[] = $n;
}

$unread = count(array_filter($notifs, fn($n) => $n['is_read'] == 0));

echo json_encode([
    'notifications' => $notifs,
    'unread_count'  => $unread
]);