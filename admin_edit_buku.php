<?php
include 'config.php';
session_start();

// Tambahkan proteksi session admin jika diperlukan
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM books WHERE id_buku = '$id'");
$data = mysqli_fetch_array($query);

// Cek jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='admin_manajemen_buku.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <title>Edit Buku | Pustakara</title>
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f8fafc; padding: 20px;">

    <div class="modal-content" style="display: block; width: 650px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #3d2b1f;">Edit Koleksi Buku</h2>
            <a href="admin_manajemen_buku.php" class="close-modal" style="text-decoration:none; font-size: 28px; color: #888;">&times;</a>
        </div>
        
        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_buku" value="<?php echo $data['id_buku']; ?>">

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Judul Buku</label>
                <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Penulis</label>
                    <input type="text" name="penulis" value="<?php echo $data['penulis']; ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Penerbit</label>
                    <input type="text" name="penerbit" value="<?php echo $data['penerbit']; ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Kategori</label>
                    <select name="kategori" class="role-selection" style="width: 100%; height: 42px; border: 1px solid #e2d2c1; border-radius: 8px; padding: 0 10px;">
                        <option value="Fiksi" <?php if($data['kategori'] == 'Fiksi') echo 'selected'; ?>>Fiksi</option>
                        <option value="Non-Fiksi" <?php if($data['kategori'] == 'Non-Fiksi') echo 'selected'; ?>>Non-Fiksi</option>
                        <option value="Sains" <?php if($data['kategori'] == 'Sains') echo 'selected'; ?>>Sains</option>
                        <option value="Sejarah" <?php if($data['kategori'] == 'Sejarah') echo 'selected'; ?>>Sejarah</option>
                        <option value="Teknologi" <?php if($data['kategori'] == 'Teknologi') echo 'selected'; ?>>Teknologi</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Stok</label>
                    <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" value="<?php echo $data['harga_beli']; ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;" placeholder="Contoh: 50000">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Cover Saat Ini</label>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <img src="img/<?php echo $data['cover']; ?>" style="width: 80px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <div style="flex: 1;">
                        <input type="file" name="cover" accept="image/*" style="width: 100%;">
                        <small style="color: #888; display: block; margin-top: 5px;">*Kosongkan jika tidak ingin ganti cover</small>
                    </div>
                </div>
            </div>

            <button type="submit" name="update" class="btn-submit" style="width: 100%; padding: 12px; background: #3d2b1f; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 16px;">Update Data Buku</button>
        </form>
    </div>
</body>
</html>