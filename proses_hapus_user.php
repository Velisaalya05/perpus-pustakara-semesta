<?php
include 'config.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    session_start();
    if ($id == $_SESSION['id_user_admin']) { // Sesuaikan nama session ID admin Ndoro
        echo "<script>alert('Tidak bisa menghapus akun sendiri!'); window.location='admin_manajemen_user.php';</script>";
        exit;
    }

    $query = "DELETE FROM user WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('User telah dihapus!'); window.location='admin_manajemen_user.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>