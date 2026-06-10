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

// Cek data transaksi
$stmt_cek = mysqli_prepare($koneksi, "SELECT id_transaksi FROM transaksi WHERE id_transaksi = ?");
mysqli_stmt_bind_param($stmt_cek, 's', $id_transaksi);
mysqli_stmt_execute($stmt_cek);
$res_cek = mysqli_stmt_get_result($stmt_cek);

if (mysqli_num_rows($res_cek) == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    exit();
}

// Hapus Data Permanen
$stmt_hapus = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id_transaksi = ?");
mysqli_stmt_bind_param($stmt_hapus, 's', $id_transaksi);
$eksekusi = mysqli_stmt_execute($stmt_hapus);

if ($eksekusi) {
    if (isset($_GET['id'])) {
        echo "<script>alert('Data transaksi berhasil dihapus.'); window.location='admin_pembelian.php';</script>";
    } else {
        echo json_encode(['status' => 'ok', 'message' => 'Data transaksi berhasil dihapus']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data transaksi']);
}
exit();
?>