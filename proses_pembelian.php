<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Session habis, silakan login ulang.']);
    exit;
}

$id_user = $_SESSION['id_user'];
$id_buku = isset($_POST['id_buku']) ? mysqli_real_escape_string($koneksi, $_POST['id_buku']) : '';
$total_harga = isset($_POST['total_harga']) ? (int)$_POST['total_harga'] : 0;

if (empty($id_buku) || $total_harga <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid.']);
    exit;
}

$query_buku = mysqli_query($koneksi, "SELECT * FROM books WHERE id_buku = '$id_buku'");
$buku = mysqli_fetch_assoc($query_buku);

if (!$buku) {
    echo json_encode(['status' => 'error', 'message' => 'Buku tidak ditemukan.']);
    exit;
}

$query_user = mysqli_query($koneksi, "SELECT * FROM user WHERE id = '$id_user'");
$user = mysqli_fetch_assoc($query_user);

if (!$user) {
    echo json_encode(['status' => 'error', 'message' => 'User tidak ditemukan.']);
    exit;
}

$id_transaksi = 'TRX-' . strtoupper(uniqid());
$tanggal = date('Y-m-d H:i:s');

$insert = mysqli_query($koneksi, "
    INSERT INTO transaksi (id_transaksi, id_user, id_buku, total_harga, status, tanggal, metode_pembayaran)
    VALUES ('$id_transaksi', '$id_user', '$id_buku', '$total_harga', 'Pending', '$tanggal', 'Midtrans')
");

if (!$insert) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan transaksi: ' . mysqli_error($koneksi)]);
    exit;
}

// Minta snap token langsung ke Midtrans API pakai curl
$server_key = 'Mid-server-2NDmP7bOvjSg3qJiJtf3m-DG';

$data = [
    'transaction_details' => [
        'order_id'     => $id_transaksi,
        'gross_amount' => $total_harga,
    ],
    'customer_details' => [
        'first_name' => $user['username'],
        'email'      => $user['email'] ?? 'noemail@pustakara.com',
    ],
    'item_details' => [
        [
            'id'       => $id_buku,
            'price'    => $total_harga,
            'quantity' => 1,
            'name'     => substr($buku['judul'], 0, 50),
        ]
    ],
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://app.sandbox.midtrans.com/snap/v1/transactions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Basic ' . base64_encode($server_key . ':'),
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$curl_error = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi = '$id_transaksi'");
    echo json_encode(['status' => 'error', 'message' => 'Curl error: ' . $curl_error]);
    exit;
}

$result = json_decode($response, true);

if (isset($result['token'])) {
    echo json_encode([
        'status'     => 'ok',
        'snap_token' => $result['token'],
        'order_id'   => $id_transaksi,
    ]);
} else {
    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi = '$id_transaksi'");
    echo json_encode([
        'status'  => 'error',
        'message' => $result['error_messages'][0] ?? 'Gagal mendapatkan token.',
    ]);
}
?>