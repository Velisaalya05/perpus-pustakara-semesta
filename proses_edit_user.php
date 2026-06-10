<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

if (isset($_POST['update'])) {

    $id       = mysqli_real_escape_string($conn, $_POST['id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $nisn     = mysqli_real_escape_string($conn, $_POST['NISN']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    
    $id_kelas   = mysqli_real_escape_string($conn, $_POST['id_kelas']);
    $id_jurusan = mysqli_real_escape_string($conn, $_POST['id_jurusan']);

    $query = "UPDATE user SET 
              username='$username', 
              email='$email', 
              NISN='$nisn', 
              role='$role',
              id_kelas='$id_kelas', 
              id_jurusan='$id_jurusan' 
              WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data user berhasil diperbarui!'); 
                window.location='admin_manajemen_user.php';
              </script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
} else {
    header("Location: admin_manajemen_user.php");
    exit;
}
?>