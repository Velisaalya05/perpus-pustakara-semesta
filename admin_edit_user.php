<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

// Ambil ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data user yang akan diedit
$query = mysqli_query($conn, "SELECT * FROM user WHERE id = '$id'");
$data = mysqli_fetch_array($query);

// Jika data tidak ditemukan, balikkan ke halaman utama
if (!$data) {
    header("Location: admin_manajemen_user.php");
    exit;
}

// Ambil data referensi untuk dropdown agar pilihan dinamis
$list_kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
$list_jurusan = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css">
    <title>Edit Pengguna | Pustakara</title>
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f8fafc; padding: 20px;">
    <div class="modal-content" style="display: block; width: 450px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h2 style="color: #3d2b1f; margin-bottom: 20px;">Edit Pengguna</h2>
        
        <form action="proses_edit_user.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1; box-sizing: border-box;">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1; box-sizing: border-box;">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">NISN</label>
                <input type="text" name="NISN" value="<?php echo htmlspecialchars($data['NISN']); ?>" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1; box-sizing: border-box;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Kelas</label>
                    <select name="id_kelas" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1; background: white;">
                        <option value="">-- Pilih --</option>
                        <?php while($k = mysqli_fetch_array($list_kelas)) { ?>
                            <option value="<?= $k['id_kelas'] ?>" <?= ($data['id_kelas'] == $k['id_kelas']) ? 'selected' : ''; ?>>
                                <?= $k['nama_kelas'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Jurusan</label>
                    <select name="id_jurusan" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1; background: white;">
                        <option value="">-- Pilih --</option>
                        <?php while($j = mysqli_fetch_array($list_jurusan)) { ?>
                            <option value="<?= $j['id_jurusan'] ?>" <?= ($data['id_jurusan'] == $j['id_jurusan']) ? 'selected' : ''; ?>>
                                <?= $j['nama_jurusan'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Role</label>
                <select name="role" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1; background: white;">
                    <option value="user" <?php if($data['role']=='user') echo 'selected'; ?>>Pengguna (Siswa)</option>
                    <option value="admin" <?php if($data['role']=='admin') echo 'selected'; ?>>Admin (Petugas)</option>
                </select>
            </div>

            <button type="submit" name="update" class="btn-submit" style="width: 100%; padding: 12px; background: #3d2b1f; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; transition: 0.3s;">Simpan Perubahan</button>
            
            <center>
                <a href="admin_manajemen_user.php" style="display:block; margin-top:15px; color:#888; text-decoration:none; font-size: 14px;">Batal dan Kembali</a>
            </center>
        </form>
    </div>
</body>
</html>