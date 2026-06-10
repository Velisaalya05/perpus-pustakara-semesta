<?php
include 'config.php';
session_start();

if (isset($_POST['submit'])) {
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $nisn       = mysqli_real_escape_string($conn, $_POST['NISN']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role       = $_POST['role'];
    $id_kelas   = $_POST['id_kelas'];
    $id_jurusan = $_POST['id_jurusan'];
    $status     = 'aktif';

    $query = "INSERT INTO user (username, email, NISN, password, role, id_kelas, id_jurusan, status) 
              VALUES ('$username', '$email', '$nisn', '$password', '$role', '$id_kelas', '$id_jurusan', '$status')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('User berhasil ditambahkan!'); window.location='admin_manajemen_user.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>