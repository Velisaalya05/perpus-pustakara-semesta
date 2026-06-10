<?php
// 1. Memulai session dan menghubungkan ke database Anda yang benar
session_start();
include 'koneksi.php'; // Menggunakan file koneksi Anda yang terbukti berhasil

// 2. Proteksi: Menggunakan $_SESSION['id_user'] dan dilempar ke index.php jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php"); // Diarahkan ke index.php agar tidak terjadi looping redirect
    exit;
}

// 3. Mengambil data user yang sedang aktif menggunakan variabel $koneksi
$id_user = $_SESSION['id_user'];
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id = '$id_user'");
$user = mysqli_fetch_assoc($query);

// Variabel bantu untuk mempermudah pemanggilan data
$username_display = $user['username'] ?? '';
$email_display = $user['email'] ?? '';
$nisn_display = $user['NISN'] ?? '';

// Logika penentuan gambar profil
$foto_profil_src = (!empty($user['foto']) && file_exists('uploads/' . $user['foto'])) 
    ? 'uploads/' . $user['foto'] 
    : 'https://ui-avatars.com/api/?name=' . urlencode($username_display) . '&background=3d2b1f&color=fff';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Pustakara</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/heic2any/0.3.4/heic2any.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            background-color: #f8fafc;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #1a120b;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transition: 0.3s;
        }

        .sidebar h2 {
            text-align: center;
            color: #d4a373;
            margin-bottom: 30px;
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            border-radius: 10px;
            text-decoration: none;
            color: rgba(255,255,255,0.7);
            transition: 0.3s;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .nav-item i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .nav-item:hover {
            background: #3d2b1f;
            color: white;
        }

        .nav-item.active {
            background: #3d2b1f;
            color: white;
            border-left: 4px solid #d4a373;
        }

        .logout-item {
            margin-top: auto;
            color: #ff7675;
        }

        .main-content {
            margin-left: 240px;
            width: calc(100% - 240px);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: 0.3s;
        }

        .topbar {
            height: 64px;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-right: 8px;
        }

        .topbar h3 {
            color: #3d2b1f;
        }

        .menu-toggle {
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 8px;
            background: #3d2b1f;
            color: white;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #3d2b1f;
            overflow: hidden;
            border: 2px solid #ddd;
        }

        .profile-pic img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .content-wrapper {
            padding: 24px;
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* --- CARD WRAPPER --- */
        .profile-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 750px;
        }

        .profile-layout {
            display: flex;
            gap: 50px;
            align-items: flex-start;
            width: 100%;
        }

        .avatar-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3d2b1f;
        }

        .btn-upload {
            background-color: #3d2b1f;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-upload:hover {
            background-color: #5a4031;
        }

        .form-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #3d2b1f;
        }

        .input-icon-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 12px;
            color: #888;
            font-size: 14px;
        }

        .input-icon-wrapper input {
            width: 100%;
            padding: 10px 12px 10px 38px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f1f5f9;
            color: #666;
            font-size: 14px;
            cursor: not-allowed;
            outline: none;
        }

        .info-card {
            background-color: #fffbeb;
            border-left: 4px solid #d97706;
            padding: 14px;
            border-radius: 8px;
            font-size: 12px;
            color: #b45309;
            line-height: 1.5;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-weight: 500;
        }

        .info-card i {
            font-size: 15px;
            margin-top: 2px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .btn {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back {
            background-color: #3d2b1f;
            color: #ffffff;
        }

        .btn-back:hover {
            background-color: #5a4031;
        }

        .btn-save {
            background-color: #3d2b1f;
            color: #ffffff;
        }

        .btn-save:hover {
            background-color: #5a4031;
        }

        /* --- OVERLAY --- */
        .overlay {
            position: fixed;
            width: 100%;
            height: 100vh;
            background: rgba(0,0,0,0.4);
            top: 0;
            left: 0;
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
        }

        .overlay.show {
            opacity: 1;
            visibility: visible;
        }

        /* --- MODAL POP UP CROP --- */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #ffffff;
            padding: 25px;
            border-radius: 16px;
            max-width: 400px;
            width: 90%;
            text-align: center;
        }

        .modal-content h3 {
            margin-bottom: 15px;
            font-size: 15px;
            font-weight: 600;
            color: #3d2b1f;
        }

        .img-container {
            max-height: 260px;
            margin-bottom: 20px;
            overflow: hidden;
            background: #f5f5f5;
            border-radius: 8px;
        }

        .img-container img {
            max-width: 100%;
        }

        /* --- RESPONSIVE --- */
        @media screen and (max-width: 1024px) {
            .menu-toggle { display: flex; }
            .sidebar { left: -240px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; width: 100%; }
        }

        @media screen and (max-width: 768px) {
            .topbar { height: 58px; padding: 0 14px; }
            .topbar h3 { font-size: 1rem; }
            .content-wrapper { padding: 14px; align-items: flex-start; }

            .profile-card { padding: 18px; }

            .profile-layout {
                flex-direction: column;
                gap: 20px;
                align-items: center;
            }

            #profileForm {
                flex-direction: column !important;
                gap: 20px !important;
                align-items: center !important;
            }

            .avatar-section { width: 100%; }

            .avatar-preview { width: 110px; height: 110px; }

            .form-section { width: 100%; }

            .button-group {
                display: flex;
                flex-direction: row;
                gap: 10px;
            }

            .button-group .btn {
                flex: 1;
                width: auto;
            }
        }
    </style>
</head>
<body>

    <div class="overlay" id="overlay"></div>

<div class="sidebar" id="sidebar">

    <h2>PUSTAKARA</h2>

    <nav>

        <a href="user_dashboard.php" class="nav-item">
            <i class="fas fa-home"></i> Beranda
        </a>

        <a href="user_katalog.php" class="nav-item">
            <i class="fas fa-book"></i> Katalog Buku
        </a>

        <a href="user_peminjaman.php" class="nav-item">
            <i class="fas fa-bookmark"></i> Peminjaman
        </a>

        <a href="user_riwayat.php" class="nav-item">
            <i class="fas fa-history"></i> Riwayat Peminjaman
        </a>

        <a href="user_pembelian.php" class="nav-item">
            <i class="fas fa-shopping-cart"></i> Pembelian
        </a>

        <a href="user_riwayat_pembelian.php" class="nav-item">
            <i class="fas fa-receipt"></i> Riwayat Pembelian
        </a>

        <a href="user_profil.php" class="nav-item active">
            <i class="fas fa-user"></i> Profil
        </a>

        <a href="logout.php" class="nav-item logout-item">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>

    </nav>

</div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h3>Profil</h3>
            </div>
            <div class="topbar-right">
                <div class="profile-pic">
                    <img src="<?php echo $foto_profil_src; ?>" id="topbar-avatar" alt="Topbar Profile">
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="profile-card">
                <div class="profile-layout">

                    <form id="profileForm" action="update_profile.php" method="POST" style="display: flex; gap: 40px; align-items: center; width: 100%;">

                        <div class="avatar-section">
                            <img src="<?php echo $foto_profil_src; ?>" class="avatar-preview" id="main-avatar" alt="Main Profile">

                            <label class="btn-upload" id="labelUpload" for="inputImage">
                                <i class="fas fa-camera"></i> Ubah Foto Profil
                            </label>
                            <input type="file" id="inputImage" accept="image/*,image/heic" style="display:none;">

                            <input type="hidden" name="cropped_image" id="cropped_image">
                        </div>

                        <div class="form-section">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" value="<?php echo htmlspecialchars($username_display); ?>" readonly>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>NISN</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-id-card"></i>
                                    <input type="text" value="<?php echo htmlspecialchars($nisn_display); ?>" readonly>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-envelope"></i>
                                    <input type="text" value="<?php echo htmlspecialchars($email_display); ?>" readonly>
                                </div>
                            </div>

                            <div class="info-card">
                                <i class="fas fa-info-circle"></i>
                                <span>Data identitas utama Anda telah diverifikasi oleh sistem administrasi Pustakara dan tidak dapat diubah secara mandiri.</span>
                            </div>

                            <div class="button-group">
                                <a href="user_dashboard.php" class="btn btn-back">Kembali</a>
                                <button type="submit" class="btn btn-save">Simpan Perubahan</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="cropModal">
        <div class="modal-content">
            <h3>Sesuaikan Foto Profil Anda</h3>
            <div class="img-container">
                <img id="imageToCrop">
            </div>
            <button type="button" class="btn btn-save" id="btnCrop" style="width: 100%;">Terapkan Potongan</button>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <script>
    // --- SIDEBAR TOGGLE ---
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('active');
        overlay.classList.remove('show');
    });

    // --- CROP FOTO ---
    let cropper;
    const inputImage = document.getElementById('inputImage');
    const imageToCrop = document.getElementById('imageToCrop');
    const cropModal = document.getElementById('cropModal');
    const btnCrop = document.getElementById('btnCrop');
    const labelUpload = document.getElementById('labelUpload');
    const mainAvatar = document.getElementById('main-avatar');
    const topbarAvatar = document.getElementById('topbar-avatar');
    const croppedImageInput = document.getElementById('cropped_image');

    inputImage.addEventListener('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            let file = files[0];

            if (file.name.toLowerCase().endsWith('.heic') || file.type === 'image/heic') {
                labelUpload.innerHTML = "<i class='fas fa-spinner fa-spin'></i> Memproses...";
                heic2any({
                    blob: file,
                    toType: "image/jpeg"
                })
                .then(function(conversionResult) {
                    file = conversionResult;
                    labelUpload.innerHTML = "<i class='fas fa-camera'></i> Ubah Foto Profil";
                    jalankanAlatCrop(file);
                })
                .catch(function(err) {
                    alert("Gagal membaca format HEIC: " + err.message);
                    labelUpload.innerHTML = "<i class='fas fa-camera'></i> Ubah Foto Profil";
                });
            } else {
                jalankanAlatCrop(file);
            }
        }
    });

    function jalankanAlatCrop(file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            imageToCrop.src = event.target.result;
            cropModal.style.display = 'flex';

            if (cropper) cropper.destroy();
            cropper = new Cropper(imageToCrop, {
                aspectRatio: 1,
                viewMode: 1,
                background: false
            });
        };
        reader.readAsDataURL(file);
    }

    btnCrop.addEventListener('click', function() {
        if (cropper) {
            const canvas = cropper.getCroppedCanvas({
                width: 300,
                height: 300
            });

            const base64data = canvas.toDataURL('image/jpeg');
            croppedImageInput.value = base64data;

            mainAvatar.src = base64data;
            topbarAvatar.src = base64data;

            cropModal.style.display = 'none';
        }
    });

    window.addEventListener('click', function(e) {
        if (e.target == cropModal) {
            cropModal.style.display = 'none';
            if (cropper) cropper.destroy();
            inputImage.value = '';
        }
    });
    </script>
</body>
</html>