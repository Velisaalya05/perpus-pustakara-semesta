<?php
session_start();
include 'config.php';
include 'notif_helper.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'unauthorized']); exit();
}

$peminjaman_id = (int)($_POST['peminjaman_id'] ?? 0);
$aksi          = $_POST['aksi'] ?? '';
$notif_id      = (int)($_POST['notif_id'] ?? 0);

if (!$peminjaman_id || !in_array($aksi, ['acc', 'reject'])) {
    echo json_encode(['status' => 'error', 'message' => 'Parameter tidak valid']); exit();
}

// Ambil data peminjaman — pakai nama kolom yang benar
$res = mysqli_query($conn, "SELECT p.*, b.judul 
                             FROM peminjaman p 
                             JOIN books b ON p.id_buku = b.id_buku 
                             WHERE p.id_pinjam = $peminjaman_id LIMIT 1");
$pinjam = mysqli_fetch_assoc($res);

if (!$pinjam) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']); exit();
}

if ($pinjam['status'] !== 'Pending') {
    echo json_encode(['status' => 'error', 'message' => 'Peminjaman sudah diproses']); exit();
}

if ($aksi === 'acc') {
    // Jangan langsung Dipinjam, set Dikonfirmasi dulu
    mysqli_query($conn, "UPDATE peminjaman 
                         SET status='Dikonfirmasi', status_approval='diterima'
                         WHERE id_pinjam=$peminjaman_id");

    // Jangan kurangi stok di sini, kurangi nanti saat Serahkan Buku

    kirimNotifUser($conn, $pinjam['id_user'], 'acc',
        'Peminjaman Disetujui',
        'Peminjaman buku "' . $pinjam['judul'] . '" telah disetujui. Silakan ambil bukumu di perpustakaan.',
        $peminjaman_id
    );
    $message = 'Peminjaman berhasil diterima!';


} else {
    mysqli_query($conn, "UPDATE peminjaman 
                         SET status='Ditolak', status_approval='ditolak'
                         WHERE id_pinjam=$peminjaman_id");

    kirimNotifUser($conn, $pinjam['id_user'], 'reject',
        'Peminjaman Ditolak',
        'Maaf, peminjaman buku "' . $pinjam['judul'] . '" tidak dapat disetujui.',
        $peminjaman_id
    );
    $message = 'Peminjaman berhasil ditolak.';
}

if ($notif_id > 0) {
    mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE id=$notif_id");
}

echo json_encode(['status' => 'ok', 'message' => $message]);
?>