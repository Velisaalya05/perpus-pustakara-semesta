<?php
include 'config.php';
session_start();

if (isset($_POST['update'])) {
    $id         = $_POST['id_buku'];
    $judul      = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis    = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit   = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok       = mysqli_real_escape_string($conn, $_POST['stok']);
    $harga_beli = mysqli_real_escape_string($conn, $_POST['harga_beli']);

    $filename = $_FILES['cover']['name'];

    if ($filename != "") {
        $tmp_name = $_FILES['cover']['tmp_name'];
        move_uploaded_file($tmp_name, 'img/' . $filename);
        
        $query = "UPDATE books SET 
                  judul='$judul', 
                  penulis='$penulis', 
                  penerbit='$penerbit', 
                  kategori='$kategori', 
                  stok='$stok', 
                  harga_beli='$harga_beli', 
                  cover='$filename',
                  updated_at = NOW()
                  WHERE id_buku='$id'";
    } else {
        $query = "UPDATE books SET 
                  judul='$judul', 
                  penulis='$penulis', 
                  penerbit='$penerbit', 
                  kategori='$kategori', 
                  stok='$stok', 
                  harga_beli='$harga_beli',
                  updated_at = NOW()
                  WHERE id_buku='$id'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil diupdate!'); window.location='admin_manajemen_buku.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>