<?php
include 'config.php';
session_start();

if(isset($_POST['submit'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga_beli = $_POST['harga_beli']; 
    $filename = $_FILES['cover']['name'];
    $tmp_name = $_FILES['cover']['tmp_name'];
    move_uploaded_file($tmp_name, 'img/'.$filename);

    $query = "INSERT INTO books (judul, penulis, kategori, penerbit, stok, harga_beli, cover) 
              VALUES ('$judul', '$penulis', '$kategori', '$penerbit', '$stok', '$harga_beli', '$filename')";
    
    if(mysqli_query($conn, $query)){
        header("Location: admin_manajemen_buku.php");
    } else {
        echo "Gagal tambah data: " . mysqli_error($conn);
    }
}
?>