<?php
session_start();
header('Content-Type: application/json');
include 'koneksi.php';

$id_transaksi = mysqli_real_escape_string($koneksi, $_POST['id_transaksi'] ?? '');
$status       = $_POST['status'] ?? '';
$metode       = mysqli_real_escape_string($koneksi, $_POST['metode'] ?? 'Midtrans');

if (!$id_transaksi || !$status) {
    echo json_encode(['status' => 'error']); exit();
}

// Update status transaksi
mysqli_query($koneksi, "
    UPDATE transaksi 
    SET status='$status', metode_pembayaran='$metode'
    WHERE id_transaksi='$id_transaksi'
");

// ── NOTIFIKASI: hanya saat status = Menunggu (user sudah bayar) ──
if ($status === 'Menunggu') {

    // Ambil data transaksi + buku + user
    $tx = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT t.id_user, t.total_harga, b.judul, u.username
        FROM transaksi t
        JOIN books b ON t.id_buku = b.id_buku
        JOIN user u ON t.id_user = u.id
        WHERE t.id_transaksi = '$id_transaksi'
        LIMIT 1
    "));

    if ($tx) {
        $id_user   = (int)$tx['id_user'];
        $judul     = mysqli_real_escape_string($koneksi, $tx['judul']);
        $uname     = mysqli_real_escape_string($koneksi, $tx['username']);
        $harga_fmt = number_format($tx['total_harga'], 0, ',', '.');

        // Notif ke USER — pembayaran berhasil
        mysqli_query($koneksi, "
            INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id, is_read, created_at)
            VALUES ($id_user, 'user', 'buy_paid',
                    'Pembayaran Berhasil ✅',
                    'Pembayaran buku \"$judul\" sebesar Rp $harga_fmt berhasil. Datang ke perpustakaan untuk mengambil bukumu!',
                    NULL, 0, NOW())
        ");

        // Notif ke semua ADMIN — ada pembelian baru perlu diserahkan
        $admins = mysqli_query($koneksi, "SELECT id FROM user WHERE user_type='admin'");
        while ($adm = mysqli_fetch_assoc($admins)) {
            $adm_id = (int)$adm['id'];
            mysqli_query($koneksi, "
                INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id, is_read, created_at)
                VALUES ($adm_id, 'admin', 'buy_paid',
                        'Pembelian Buku Baru 📦',
                        '$uname membeli \"$judul\" · Rp $harga_fmt. Pembayaran LUNAS. Buku siap diproses dan menunggu konfirmasi penyerahan.',
                        NULL, 0, NOW())
            ");
        }
        
    }
}

echo json_encode(['status' => 'ok']);
?>