<?php
session_start();
header('Content-Type: application/json');
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || !isset($_POST['id_buku'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses tidak sah']);
    exit;
}

$id_buku = mysqli_real_escape_string($koneksi, $_POST['id_buku']);

// Eksekusi query untuk mengurangi stok sebanyak 1
$query_stok = "UPDATE books SET stok = stok - 1 WHERE id_buku = '$id_buku'";

if (mysqli_query($koneksi, $query_stok)) {
    echo json_encode(['status' => 'ok']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui stok buku']);
}
exit();
?>