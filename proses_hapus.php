<?php
include 'config.php';
session_start();

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT cover FROM books WHERE id_buku = '$id'");
$row = mysqli_fetch_array($data);
$foto = $row['cover'];

if (file_exists("img/$foto")) {
    unlink("img/$foto");
}

$query = mysqli_query($conn, "DELETE FROM books WHERE id_buku = '$id'");

if ($query) {
    echo "<script>alert('Buku berhasil dihapus!'); window.location='admin_manajemen_buku.php';</script>";
} else {
    echo "Gagal menghapus: " . mysqli_error($conn);
}
?>