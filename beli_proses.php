<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || !isset($_SESSION['id_user'])) {
    echo "<script>alert('Sesi habis, silakan login kembali!'); window.location.href='index.php';</script>";
    exit();
}

$id_user = (int)$_SESSION['id_user'];
$id_buku = isset($_GET['id_buku']) ? (int)$_GET['id_buku'] : 0;

if (!$id_buku) {
    header('Location: user_dashboard.php'); exit();
}

// Ambil data buku
$buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id_buku=$id_buku LIMIT 1"));
if (!$buku) {
    echo "<script>alert('Buku tidak ditemukan!'); window.location.href='user_dashboard.php';</script>";
    exit();
}

// Ambil data user
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE id=$id_user LIMIT 1"));

// Buat order_id unik
$order_id = 'BUKU-' . $id_user . '-' . $id_buku . '-' . time();
$harga    = (int)$buku['harga_beli'];

// Simpan ke tabel pembelian dulu (status: menunggu_bayar)
mysqli_query($conn, "INSERT INTO pembelian (id_user, id_buku, harga, status, midtrans_order_id, tgl_beli)
                     VALUES ($id_user, $id_buku, $harga, 'menunggu_bayar', '$order_id', NOW())");
$id_beli = mysqli_insert_id($conn);

// ── MIDTRANS SNAP ─────────────────────────────────────────────
// Ganti dengan Server Key Midtrans kamu
$api_key = 'ISI_API_KEY_DI_SINI';; // ← GANTI INI

$params = [
    'transaction_details' => [
        'order_id'     => $order_id,
        'gross_amount' => $harga,
    ],
    'customer_details' => [
        'first_name' => $user['username'],
        'email'      => $user['email'],
    ],
    'item_details' => [[
        'id'       => 'BUKU-' . $id_buku,
        'price'    => $harga,
        'quantity' => 1,
        'name'     => substr($buku['judul'], 0, 50),
    ]],
    'callbacks' => [
        'finish' => 'http://' . $_SERVER['HTTP_HOST'] . '/perpustakaan/user_dashboard.php?beli=sukses',
    ],
];

$auth = base64_encode($api_key . ':');
$curl    = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL            => 'https://app.sandbox.midtrans.com/snap/v1/transactions', // ganti ke production kalau sudah live
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Basic ' . $auth,
    ],
    CURLOPT_POSTFIELDS => json_encode($params),
]);
$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

if (isset($result['token'])) {
    // Simpan token Midtrans
    $token = mysqli_real_escape_string($conn, $result['token']);
    mysqli_query($conn, "UPDATE pembelian SET midtrans_token='$token' WHERE id_beli=$id_beli");

    // Kirim notif ke semua admin: ada pembelian baru
    $judul_buku = mysqli_real_escape_string($conn, $buku['judul']);
    $uname      = mysqli_real_escape_string($conn, $user['username']);
    $admins     = mysqli_query($conn, "SELECT id FROM user WHERE user_type='admin'");
    while ($adm = mysqli_fetch_assoc($admins)) {
        $link_pembelian = "admin_pembelian.php?highlight=$id_beli";
        mysqli_query($conn, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id, is_read)
            VALUES ({$adm['id']}, 'admin', 'buy_request', 'Pembelian Buku Baru 🛒',
            '$uname ingin membeli \"$judul_buku\" · Rp " . number_format($harga,0,',','.') . " · Menunggu pembayaran',
            $id_beli, 0)");
    }

    // Kirim ke halaman dengan token → buka Midtrans Snap popup
    header("Location: beli_bayar.php?token=" . $result['token'] . "&id_beli=" . $id_beli);
    exit();
} else {
    // Gagal dapat token
    mysqli_query($conn, "UPDATE pembelian SET status='dibatalkan' WHERE id_beli=$id_beli");
    echo "<script>alert('Gagal memproses pembayaran. Coba lagi!'); window.location.href='user_dashboard.php';</script>";
}
?>