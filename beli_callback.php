<?php
session_start();
header('Content-Type: application/json');
include 'koneksi.php';

$id_transaksi = mysqli_real_escape_string($koneksi, $_POST['id_transaksi'] ?? '');
$status       = $_POST['status'] ?? '';
$metode       = mysqli_real_escape_string($koneksi, $_POST['metode'] ?? 'Midtrans');

if (!$id_transaksi || $status !== 'success') {
    echo json_encode(['status' => 'error']); exit();
}

// Ambil data transaksi
$tx = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT t.*, b.judul, u.username, u.id as uid
    FROM transaksi t
    JOIN books b ON t.id_buku = b.id_buku
    JOIN user u ON t.id_user = u.id
    WHERE t.id_transaksi = '$id_transaksi' LIMIT 1
"));

if (!$tx || in_array(strtolower($tx['status'] ?? ''), ['berhasil','success','ambil','menunggu'])) {
    echo json_encode(['status' => 'already']); exit();
}

$uid        = (int)$tx['uid'];
$judul      = mysqli_real_escape_string($koneksi, $tx['judul']);
$uname      = mysqli_real_escape_string($koneksi, $tx['username']);
$harga_fmt  = number_format($tx['total_harga'], 0, ',', '.');

// Update status transaksi → Ambil (menunggu diserahkan admin)
mysqli_query($koneksi, "
    UPDATE transaksi 
    SET status='Ambil', metode_pembayaran='$metode' 
    WHERE id_transaksi='$id_transaksi'
");

// Kurangi stok buku
mysqli_query($koneksi, "UPDATE books SET stok = stok - 1 WHERE id_buku = '{$tx['id_buku']}'");
$link_pembelian = "admin_pembelian.php?highlight=$id_transaksi";
// Notif ke USER
mysqli_query($koneksi, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id, is_read)
    VALUES ($uid, 'user', 'buy_paid', 'Pembayaran Berhasil ✅',
    'Pembayaran buku \"$judul\" sebesar Rp $harga_fmt berhasil. Tunggu admin menyerahkan bukumu ya!',
    '$id_transaksi', 0)");

// Notif ke semua ADMIN
$admins = mysqli_query($koneksi, "SELECT id FROM user WHERE user_type='admin'");
while ($adm = mysqli_fetch_assoc($admins)) {
    mysqli_query($koneksi, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id, is_read)
        VALUES ({$adm['id']}, 'admin', 'buy_paid', 'Pembelian Perlu Diserahkan 📦',
        '$uname membeli \"$judul\" · Rp $harga_fmt · Pembayaran LUNAS. Serahkan buku!',
        '$id_transaksi', 0)");
}

echo json_encode(['status' => 'ok']);
?>