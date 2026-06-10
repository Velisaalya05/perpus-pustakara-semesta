<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query_user = mysqli_query($koneksi, "SELECT foto FROM user WHERE id = '$id_user'");
$data_user = mysqli_fetch_assoc($query_user);
$foto_user = $data_user['foto'] ?? '';

if (isset($_GET['id'])) {
    $id_buku = mysqli_real_escape_string($koneksi, $_GET['id']);
} elseif (isset($_GET['id_buku'])) {
    $id_buku = mysqli_real_escape_string($koneksi, $_GET['id_buku']);
} else {
    $query_backup = mysqli_query($koneksi, "SELECT id_buku FROM books ORDER BY id_buku DESC LIMIT 1");
    $data_backup = mysqli_fetch_assoc($query_backup);
    $id_buku = $data_backup['id_buku'] ?? 1;
}

$query_buku = mysqli_query($koneksi, "SELECT * FROM books WHERE id_buku = '$id_buku'");
$buku = mysqli_fetch_assoc($query_buku);

if (!$buku) {
    echo "<script>alert('Sistem mendeteksi data buku di database kosong! Silakan input buku dulu di panel admin.'); window.location='user_katalog.php';</script>";
    exit;
}

$display_judul = isset($buku['judul']) ? $buku['judul'] : ($buku['judul_buku'] ?? 'Tanpa Judul');
$display_harga = isset($buku['harga_beli']) ? (int)$buku['harga_beli'] : 0;

if ($display_harga == 0) {
    if ($id_buku == 14) { $display_harga = 84000; }
    elseif ($id_buku == 12 || $id_buku == 15) { $display_harga = 98000; }
    elseif ($id_buku == 13) { $display_harga = 78000; }
    else { $display_harga = 85000; }
}

$nama_file_gambar = isset($buku['cover']) ? $buku['cover'] : '';
if (file_exists("img/" . $nama_file_gambar) && !empty($nama_file_gambar)) { $path_gambar = "img/" . $nama_file_gambar; $gambar_tersedia = true; }
elseif (file_exists("assets/" . $nama_file_gambar) && !empty($nama_file_gambar)) { $path_gambar = "assets/" . $nama_file_gambar; $gambar_tersedia = true; }
elseif (file_exists("upload/" . $nama_file_gambar) && !empty($nama_file_gambar)) { $path_gambar = "upload/" . $nama_file_gambar; $gambar_tersedia = true; }
else { $path_gambar = "img/" . $nama_file_gambar; $gambar_tersedia = !empty($nama_file_gambar) ? true : false; }

$check_status_q = mysqli_query($koneksi, "SELECT id_transaksi, status, tanggal, metode_pembayaran, total_harga FROM transaksi WHERE id_buku = '$id_buku' AND id_user = '$id_user' AND (status IS NULL OR LOWER(status) NOT IN ('gagal','expire','cancel','dibatalkan')) ORDER BY CASE WHEN LOWER(status) IN ('berhasil', 'success') THEN 1 WHEN LOWER(status) IN ('menunggu','pending','ambil') THEN 2 ELSE 3 END, id_transaksi DESC LIMIT 1");
$tx_status_data = mysqli_fetch_assoc($check_status_q);
$current_status = (!empty($tx_status_data['status'])) ? strtolower($tx_status_data['status']) : (isset($tx_status_data) && $tx_status_data ? 'menunggu' : 'baru');

$active_id_transaksi = $tx_status_data['id_transaksi'] ?? '';

$step1_class = "completed";
$step2_class = "current";
$step3_class = "upcoming";
$step4_class = "upcoming";

if (in_array($current_status, ['menunggu', 'pending', 'ambil'])) {
    $step1_class = "completed";
    $step2_class = "completed";
    $step3_class = "current";  // stuck di Ambil Buku
    $step4_class = "upcoming";
}

if (in_array($current_status, ['berhasil', 'success'])) {
    $step1_class = "completed";
    $step2_class = "completed";
    $step3_class = "completed";
    $step4_class = "success-step";  // baru selesai kalau sudah berhasil
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian Buku | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/user.css">
    <style>
        :root {
            --primary-dark: #3d2b1f;
            --accent-brown: #d4a373;
            --white: #ffffff;
            --success: #1b5e20;
            --success-light: #e8f5e9;
            --theme-coklat-step: #b87d62;
            --step-bg-completed: #8B5A2B;
            --step-bg-current: #d4a373;
            --step-bg-upcoming: #e2d2c1;
            --step-text-upcoming: #a89480;
            
            /* TEMA WARNA BARU DISESUAIKAN (MENGGANTIKAN ORANYE) */
            --theme-krem-warm: #f7ede2;
            --theme-coklat-tan: #b58263;
            --theme-coklat-tua: #6e473b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        .topbar { margin-bottom: 25px; }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 20px;
            height: auto;
            padding: 0 24px 24px 24px;
            align-items: start;
        }

        .sidebar{
            width:240px;
            height:100vh;
            background:#1a120b;
            position:fixed;
            top:0;
            left:0;
            z-index:1000;
            padding:20px;
            display:flex;
            flex-direction:column;
            overflow-y:auto;
            transition:0.3s;
        }

        .sidebar h2{
            text-align:center;
            color:#d4a373;
            margin-bottom:30px;
            font-size:1.4rem;
            font-weight:800;
            letter-spacing:2px;
        }

        .sidebar nav{
            display:flex;
            flex-direction:column;
            gap:10px;
        }

        .nav-item{
            display:flex;
            align-items:center;
            padding:14px 16px;
            border-radius:10px;
            text-decoration:none;
            color:rgba(255,255,255,0.7);
            transition:0.3s;
            font-size:0.9rem;
            font-weight:500;
        }

        .nav-item i{
            margin-right:12px;
            width:20px;
            text-align:center;
        }

        .nav-item:hover{
            background:#3d2b1f;
            color:white;
        }

        .nav-item.active{
            background:#3d2b1f;
            color:white;
            border-left:4px solid #d4a373;
        }

        .logout-item{
            margin-top:auto;
            color:#ff7675;
        }

        .card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1px solid #f5f2ef;
            display: flex;
            flex-direction: column;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 14px;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }

        .book-section {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            justify-content: space-between;
            width: 100%;
        }

        .secure-note {
            text-align: center; font-size: .7rem; color: #999; margin-top: 8px;
            display: flex; align-items: center; justify-content: center; gap: 4px;
        }

        .book-cover-art {
            width: 140px;
            height: 200px;
            background: linear-gradient(135deg, #795548, #3d2b1f);
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            flex-shrink: 0;
            overflow: hidden;
        }
        .book-cover-art img { width: 100%; height: 100%; object-fit: cover; }

        .book-details { flex-grow: 1; padding-left: 5px; }
        .book-details h1 { font-size: 20px; color: var(--primary-dark); margin-bottom: 2px; }
        .book-details .author { color: #999; font-size: 13px; margin-bottom: 12px; display: block; }

        .meta-table { display: grid; grid-template-columns: 80px 10px 1fr; gap: 5px; font-size: 12.5px; margin-bottom: 15px; }
        .meta-table span { color: #777; }

        .price-display { font-size: 24px; font-weight: 800; color: var(--primary-dark); display: block; }

        .summary-panel {
            background: #faf7f4;
            border-radius: 12px;
            padding: 18px 15px;
            width: 250px;
            border: 1px solid #f0ede9;
            flex-shrink: 0;
        }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 12px; color: #555; align-items: center; }
        .summary-row strong { color: var(--primary-dark); }
        .summary-row.total { border-top: 1px dashed #e0dbd5; padding-top: 10px; margin-top: 10px; font-weight: 800; font-size: 14px; }

        .btn-confirm {
            width: 100%; background: var(--primary-dark) !important; color: #ffffff !important;
            border: none !important; padding: 11px; border-radius: 8px; font-weight: 700;
            margin-top: 12px; cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 8px; font-size: 13px; transition: all 0.2s ease;
        }
        .btn-confirm:hover { opacity: 0.9; }

        .btn-success-custom {
            width: 100%; background: #1b5e20 !important; color: #ffffff !important;
            border: none !important; padding: 11px; border-radius: 8px; font-weight: 700;
            margin-top: 12px; cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 8px; font-size: 13px; transition: all 0.2s ease;
        }
        .btn-success-custom:hover { background: #113f14 !important; }

        /* WARNA DIUBAH: Menggunakan tema Cokelat Tan / Terrakota */
        .btn-ambil-custom {
            width: 100%; background: var(--theme-coklat-tan) !important; color: #ffffff !important;
            border: none !important; padding: 11px; border-radius: 8px; font-weight: 700;
            margin-top: 12px; cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 8px; font-size: 13px; transition: all 0.2s ease;
        }
        .btn-ambil-custom:hover { background: var(--theme-coklat-tua) !important; }

        .btn-receipt-view {
            width: 100%; background: transparent !important; color: #1b5e20 !important;
            border: 1px solid #c8e6c9 !important; padding: 10px; border-radius: 8px;
            font-weight: 700; margin-top: 8px; cursor: pointer; display: flex;
            align-items: center; justify-content: center; gap: 8px; font-size: 13px;
            transition: all 0.2s ease;
        }
        .btn-receipt-view:hover { background: #e8f5e9 !important; }

        /* STEPPER */
        .stepper-container {
            margin-top: 30px; padding: 18px 25px; background: #fdfaf7;
            border-radius: 12px; display: flex; align-items: center;
            justify-content: space-between; border: 1px solid #f0ede9;
        }

        .step-item { display: flex; align-items: center; gap: 10px; position: relative; }

        .step-bubble {
            width: 34px; height: 34px; border-radius: 10px; background: var(--step-bg-upcoming);
            color: #ffffff !important; display: flex; align-items: center; justify-content: center;
            font-size: 13px; transition: all 0.3s ease; flex-shrink: 0;
        }

        .step-bubble i { display: inline-block !important; visibility: visible !important; color: #ffffff !important; font-size: 13px; }
        .step-text b { display: block; font-size: 12px; color: var(--step-text-upcoming); transition: all 0.3s; font-weight: 500; }
        .step-divider { flex-grow: 1; height: 2px; background: var(--step-bg-upcoming); margin: 0 15px; transition: all 0.4s ease; }

        .step-item.completed .step-bubble { background: var(--step-bg-completed); }
        .step-item.completed .step-text b { color: var(--step-bg-completed); font-weight: 600; }
        .step-item.completed + .step-divider { background: var(--step-bg-completed); }

        .step-item.current .step-bubble {
            background: var(--step-bg-current);
            box-shadow: 0 4px 10px rgba(212, 163, 115, 0.4);
            animation: pulseEffectBrown 2s infinite ease-in-out;
        }
        .step-item.current .step-text b { color: var(--step-bg-current); font-weight: 800; }

        .step-item.success-step .step-bubble {
            background: var(--step-bg-completed) !important;
            box-shadow: none !important;
            animation: none !important;
        }
        .step-item.success-step .step-text b { color: var(--step-bg-completed) !important; font-weight: 800; }

        @keyframes pulseEffectBrown {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(212, 163, 115, 0.6); }
            70% { transform: scale(1.03); box-shadow: 0 0 0 6px rgba(212, 163, 115, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(212, 163, 115, 0); }
        }

        .history-container { overflow-y: auto; flex-grow: 1; padding-right: 5px; }
        .history-card { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f5f2ef; }
        .history-cover-mini { width: 34px; height: 48px; background: #4e342e; border-radius: 4px; flex-shrink: 0; background-size: cover; background-position: center; }
        .history-meta { flex-grow: 1; }
        .history-meta span { font-size: 9px; color: #aaa; display: block; }
        .history-meta strong { font-size: 11px; color: var(--primary-dark); line-height: 1.2; display: block; }

        /* BADGE STATUS WARNA BARU (MENGGANTIKAN ORANYE) */
        .status-badge { padding: 4px 6px; border-radius: 5px; font-size: 8px; font-weight: 800; }
        .status-berhasil { background: var(--success-light); color: #1b5e20; border: 1px solid #c8e6c9; }
        .status-ambil { background: var(--theme-krem-warm); color: var(--theme-coklat-tua); border: 1px solid #e6ccb2; }
        .status-pending { background: #fdf5f0; color: #b87d62; border: 1px solid #f3dec2; }
        .status-gagal { background: #ffebee; color: #c62828; }

        .btn-all { width: 100%; padding: 8px; background: none; border: 1px solid #e0dbd5; border-radius: 8px; margin-top: 12px; cursor: pointer; font-weight: 600; font-size: 11px; color: #666; }

        /* WARNA DIUBAH: Alert panel info atas */
        .notif-ambil {
            background: var(--theme-krem-warm);
            border: 1px solid #e6ccb2;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: var(--theme-coklat-tua);
        }
        .notif-ambil i { font-size: 18px; flex-shrink: 0; color: var(--theme-coklat-tan); }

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
        .overlay.show { opacity: 1; visibility: visible; }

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
            flex-shrink: 0;
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }

        @media screen and (max-width: 1024px) {
            .menu-toggle { display: flex; }
            .sidebar { left: -240px; transition: 0.3s; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0 !important; width: 100% !important; }
        }

        @media screen and (max-width: 768px) {
            .topbar { height: 58px; padding: 0 14px; margin-bottom: 0; }
            .topbar h3 { font-size: 0.95rem; }
            .content-grid { grid-template-columns: 1fr; padding: 14px; gap: 14px; }
            .book-section { flex-direction: column; align-items: center; gap: 16px; }
            .book-cover-art { width: 180px; height: 255px; }
            .book-details { width: 100%; text-align: center; padding-left: 0; }
            .book-details h1 { font-size: 20px; }
            .meta-table { display: inline-grid; text-align: left; }
            .price-display { font-size: 26px; display: block; text-align: center; }
            .summary-panel { width: 100%; box-sizing: border-box; }
            #formBeli { width: 100%; }
            .stepper-container { padding: 14px 12px; gap: 4px; }
            .step-item { gap: 6px; }
            .step-bubble { width: 28px; height: 28px; font-size: 11px; border-radius: 8px; }
            .step-bubble i { font-size: 11px; }
            .step-text b { font-size: 10px; }
            .step-divider { margin: 0 6px; }
            .notif-ambil { font-size: 11px; }
            .notif-ambil i { font-size: 16px; }
        }

        @media screen and (max-width: 480px) {
            .topbar h3 { font-size: 0.85rem; }
            .book-section { flex-direction: column; align-items: center; gap: 14px; }
            .book-cover-art { width: 160px; height: 228px; flex-shrink: 0; }
            .book-details { width: 100%; padding-left: 0; text-align: center; }
            .book-details h1 { font-size: 18px; }
            .book-details .author { font-size: 12px; margin-bottom: 10px; }
            .meta-table { display: inline-grid; text-align: left; font-size: 12px; gap: 4px; grid-template-columns: 68px 8px 1fr; }
            .price-display { font-size: 22px; display: block; text-align: center; }
            .stepper-container { padding: 12px 8px; }
            .step-text b { font-size: 9px; }
            .step-bubble { width: 26px; height: 26px; font-size: 10px; }
            .step-divider { margin: 0 4px; }
            .card { padding: 14px; }
            .search-box input { width: 120px; height: 34px; font-size: 0.75rem; }
            .profile-pic { width: 33px; height: 33px; }
        }
    </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<div class="sidebar" id="sidebar">
    <h2>PUSTAKARA</h2>
    <nav>
        <a href="user_dashboard.php" class="nav-item"><i class="fas fa-home"></i> Beranda</a>
        <a href="user_katalog.php" class="nav-item"><i class="fas fa-book"></i> Katalog Buku</a>
        <a href="user_peminjaman.php" class="nav-item"><i class="fas fa-bookmark"></i> Peminjaman</a>
        <a href="user_riwayat.php" class="nav-item"><i class="fas fa-history"></i> Riwayat Peminjaman</a>
        <a href="user_pembelian.php" class="nav-item active"><i class="fas fa-shopping-cart"></i> Pembelian</a>
        <a href="user_riwayat_pembelian.php" class="nav-item"><i class="fas fa-receipt"></i> Riwayat Pembelian</a>
        <a href="user_profil.php" class="nav-item"><i class="fas fa-user"></i> Profil</a>
        <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <h3>Pembelian Buku</h3>
        </div>
        <div class="topbar-right">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari buku...">
            </div>
            <div class="profile-pic" style="width:40px; height:40px; border-radius:50%; overflow:hidden;">
                <img src="<?php echo (!empty($foto_user) && file_exists('uploads/' . $foto_user)) ? 'uploads/' . $foto_user : 'https://ui-avatars.com/api/?name=' . urlencode($id_user) . '&background=3d2b1f&color=fff'; ?>" alt="Profil">
            </div>
        </div>
    </div>

    <div class="content-grid">
        <div class="card">
            <h3 style="font-size: 18px; font-weight: 700; color: #3d2b1f; margin-bottom: 20px;">Detail Buku</h3>

            <?php if (in_array($current_status, ['menunggu', 'pending', 'ambil'])): ?>
            <div class="notif-ambil">
                <i class="fas fa-bell"></i>
                <div>
                    <strong>Pembayaran berhasil!</strong> Silakan datang ke perpustakaan untuk mengambil buku Anda. Buku akan diserahkan setelah admin mengonfirmasi pengambilan.
                </div>
            </div>
            <?php endif; ?>

            <div class="book-section">
                <div class="book-cover-art">
                    <?php if ($gambar_tersedia): ?>
                        <img src="<?php echo htmlspecialchars($path_gambar); ?>" alt="Sampul">
                    <?php else: ?>
                        <i class="fas fa-book" style="font-size: 30px; color: #c5e1a5; margin-bottom: 10px;"></i>
                        <span style="font-size: 10px; font-weight: 900; line-height: 1.2; text-align: center; text-transform: uppercase; padding: 0 10px;">
                            <?php echo htmlspecialchars($display_judul); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="book-details">
                    <h1><?php echo htmlspecialchars($display_judul); ?></h1>
                    <span class="author">Oleh <?php echo htmlspecialchars($buku['penulis'] ?? ($buku['pengarang'] ?? 'Anonim')); ?></span>
                    <div class="meta-table">
                        <span>Kategori</span> <b>:</b> <strong><?php echo htmlspecialchars($buku['kategori'] ?? 'Fiksi'); ?></strong>
                        <span>Penerbit</span> <b>:</b> <strong><?php echo htmlspecialchars($buku['penerbit'] ?? '-'); ?></strong>
                        <span>Stok</span>    <b>:</b> <strong style="color: #1b5e20;"><?php echo htmlspecialchars($buku['stok'] ?? 0); ?></strong>
                    </div>
                    <span class="price-display">Rp <?php echo number_format($display_harga, 0, ',', '.'); ?></span>
                </div>

                <?php if ($current_status == 'berhasil' || $current_status == 'success'): ?>
                    <div class="summary-panel" style="background: var(--success-light); border: 1px solid #c8e6c9;">
                        <div style="text-align: center; margin-bottom: 10px;">
                            <i class="fas fa-check-circle" style="font-size: 1.8rem; color: #1b5e20; margin-bottom: 6px; display: inline-block;"></i>
                        </div>
                        <h4 style="color: #1b5e20; font-size: 13px; font-weight: 800; text-align: center; margin-bottom: 4px;">Buku Berhasil Dimiliki</h4>
                        <p style="font-size: 11px; color: #43a047; text-align: center; margin-bottom: 15px; line-height: 1.4;">Transaksi selesai. Buku fisik resmi menjadi koleksi pribadi Anda.</p>
                        <button class="btn-success-custom" onclick="window.location='user_riwayat_pembelian.php'">
                            <i class="fas fa-history"></i> Buka Riwayat
                        </button>
                        <button type="button" class="btn-receipt-view" id="openReceiptBtn">
                            <i class="fas fa-file-invoice-dollar"></i> Detail Pembayaran
                        </button>
                    </div>

               <?php elseif (in_array($current_status, ['menunggu', 'pending', 'ambil'])): ?>
                    <div class="summary-panel" style="background: var(--theme-krem-warm); border: 1px solid #e6ccb2;">
                        <div style="text-align: center; margin-bottom: 10px;">
                            <i class="fas fa-store" style="font-size: 1.8rem; color: var(--theme-coklat-tua); margin-bottom: 6px; display: inline-block;"></i>
                        </div>
                        <h4 style="color: var(--theme-coklat-tua); font-size: 13px; font-weight: 800; text-align: center; margin-bottom: 4px;">Menunggu Pengambilan</h4>
                        <p style="font-size: 11px; color: var(--theme-coklat-tua); text-align: center; margin-bottom: 15px; line-height: 1.4; opacity: 0.9;">
                            Datang ke perpustakaan dan tunjukkan ID transaksi ke petugas. Admin akan mengonfirmasi setelah buku diambil.
                        </p>
                        <div style="background: #fdfaf7; border: 1px solid #ebd9c8; border-radius: 8px; padding: 8px 10px; margin-bottom: 12px; text-align: center;">
                            <span style="font-size: 10px; color: var(--theme-coklat-tua); font-weight: 700; font-family: monospace; letter-spacing: 1px;">
                                <?php echo htmlspecialchars($active_id_transaksi); ?>
                            </span>
                        </div>
                        <button class="btn-ambil-custom" onclick="window.location='user_riwayat_pembelian.php'">
                            <i class="fas fa-history"></i> Lihat Riwayat
                        </button>
                        <button type="button" class="btn-receipt-view" style="color: var(--theme-coklat-tua) !important; border-color: #d4bc9e !important;" id="openReceiptBtn">
                            <i class="fas fa-file-invoice-dollar"></i> Detail Pembayaran
                        </button>
                    </div>

                <?php else: ?>
                    <form id="formBeli" style="display: block; margin: 0; padding: 0;">
                        <input type="hidden" name="id_buku" value="<?php echo $buku['id_buku']; ?>">
                        <input type="hidden" name="total_harga" value="<?php echo $display_harga; ?>">
                        <div class="summary-panel">
                            <div class="card-header" style="font-size: 12px; margin-bottom: 8px; padding: 0;">
                                <i class="fas fa-receipt"></i> Ringkasan
                            </div>
                            <div class="summary-row"><span>Subtotal</span><strong>Rp <?php echo number_format($display_harga, 0, ',', '.'); ?></strong></div>
                            <div class="summary-row total"><span>Total</span><span style="color: var(--primary-dark);">Rp <?php echo number_format($display_harga, 0, ',', '.'); ?></span></div>
                            <button type="submit" class="btn-confirm"><i class="fas fa-wallet"></i> Bayar Sekarang</button>
                            <div class="secure-note">Pembayaran aman dengan Midtrans</div>
                        </div>
                    </form>
                <?php endif; ?>
            </div>

            <div class="stepper-container">
                <div class="step-item <?php echo $step1_class; ?>">
                    <div class="step-bubble"><i class="fas fa-book"></i></div>
                    <div class="step-text"><b>1. Pilih</b></div>
                </div>
                <div class="step-divider"></div>
                <div class="step-item <?php echo $step2_class; ?>">
                    <div class="step-bubble"><i class="fas fa-credit-card"></i></div>
                    <div class="step-text"><b>2. Bayar</b></div>
                </div>
                <div class="step-divider"></div>
                <div class="step-item <?php echo $step3_class; ?>">
                    <div class="step-bubble"><i class="fas fa-hand-holding"></i></div>
                    <div class="step-text"><b>3. Ambil Buku</b></div>
                </div>
                <div class="step-divider"></div>
                <div class="step-item <?php echo $step4_class; ?>">
                    <div class="step-bubble"><i class="fas fa-check"></i></div>
                    <div class="step-text"><b>4. Selesai</b></div>
                </div>
            </div>
        </div>

        <div class="card" style="background: #ffffff; position: sticky; top: 80px; max-height: calc(100vh - 100px); overflow-y: auto;">
            <h3 style="font-size: 18px; font-weight: 700; color: #3d2b1f; margin-bottom: 20px;">Riwayat Transaksi</h3>
            <div class="history-container">
                <?php
                $query_riwayat = mysqli_query($koneksi, "SELECT t.* FROM transaksi t WHERE t.id_user = '$id_user' ORDER BY t.id_transaksi DESC LIMIT 5");
                if (!$query_riwayat || mysqli_num_rows($query_riwayat) == 0) {
                    echo "<p style='font-size:12px; color:#999; text-align:center; padding-top:20px;'>Belum ada riwayat transaksi.</p>";
                } else {
                    while($row = mysqli_fetch_assoc($query_riwayat)):
                        $id_buku_tx = $row['id_buku'];
                        $buku_tx_q = mysqli_query($koneksi, "SELECT * FROM books WHERE id_buku = '$id_buku_tx'");
                        $buku_tx = mysqli_fetch_assoc($buku_tx_q);
                        $judul_riwayat = isset($buku_tx['judul']) ? $buku_tx['judul'] : ($buku_tx['judul_buku'] ?? 'Buku Terhapus');
                        $img_tx = $buku_tx['cover'] ?? '';
                        $path_img_tx = "img/" . $img_tx;
                        if (!file_exists($path_img_tx) && file_exists("assets/" . $img_tx)) { $path_img_tx = "assets/" . $img_tx; }
                        elseif (!file_exists($path_img_tx) && file_exists("upload/" . $img_tx)) { $path_img_tx = "upload/" . $img_tx; }
                        $bg_style = (!empty($img_tx) && file_exists($path_img_tx)) ? "background-image: url('$path_img_tx');" : "background-color: #795548;";
                        $status_lower = strtolower($row['status']);

                        $st_class = 'status-pending';
                        $status_text = 'MENUNGGU';

                        if ($status_lower == 'berhasil' || $status_lower == 'success') {
                            $st_class = 'status-berhasil';
                            $status_text = 'SELESAI';
                        } elseif ($status_lower == 'menunggu') {
                            $st_class = 'status-ambil';
                            $status_text = 'AMBIL BUKU';
                        } elseif ($status_lower == 'gagal' || $status_lower == 'expire' || $status_lower == 'cancel') {
                            $st_class = 'status-gagal';
                            $status_text = 'GAGAL';
                        }
                ?>
                    <div class="history-card">
                        <div class="history-cover-mini" style="<?php echo $bg_style; ?>"></div>
                        <div class="history-meta" style="min-width: 0;">
                            <span><?php echo htmlspecialchars($row['id_transaksi']); ?></span>
                            <strong style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($judul_riwayat); ?></strong>
                            <span><?php echo date('d M Y • H:i', strtotime($row['tanggal'])); ?> WIB</span>
                        </div>
                        <div class="status-badge <?php echo $st_class; ?>" style="min-width: 85px; text-align: center;">
                            <?php echo $status_text; ?>
                        </div>
                    </div>
                <?php
                    endwhile;
                }
                ?>
            </div>
            <button class="btn-all nav-protected" onclick="window.location='user_riwayat_pembelian.php'">Lihat Semua Transaksi</button>
        </div>
    </div>
</div>

<div id="receiptModal" style="display:none; position:fixed; z-index:999999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); align-items:center; justify-content:center; backdrop-filter: blur(2px);">
    <div style="background-color:white; padding:30px 25px; border-radius:16px; width:350px; box-shadow:0 10px 30px rgba(0,0,0,0.15); position:relative; font-family:'Inter', sans-serif; margin: 0 16px;">
        <span id="closeReceiptBtn" style="position:absolute; right:18px; top:12px; font-size:22px; cursor:pointer; color:#aaa; font-weight:bold;">&times;</span>
        <div style="text-align:center; margin-bottom:20px; border-bottom:1px dashed #e0dbd5; padding-bottom:15px;">
            <h3 style="color:#2c1a0e; font-size:16px; font-weight:800; letter-spacing:1px; margin-bottom:2px;">NOTA PUSTAKARA</h3>
            <span style="font-size:10px; color:#1b5e20; background:#e8f5e9; padding:3px 10px; border-radius:12px; font-weight:700; display:inline-block; margin-top:4px;"><i class="fas fa-check"></i> PEMBAYARAN LUNAS</span>
        </div>
        <div style="font-size:12px; color:#555; display:grid; grid-template-columns: 100px 1fr; gap:8px; margin-bottom:15px;">
            <span style="color:#888;">No. Transaksi</span><strong style="color:#333; text-align:right; font-family:monospace;"><?php echo htmlspecialchars($tx_status_data['id_transaksi'] ?? '-'); ?></strong>
            <span style="color:#888;">Tanggal Bayar</span><span style="color:#333; text-align:right;"><?php echo isset($tx_status_data['tanggal']) ? date('d M Y, H:i', strtotime($tx_status_data['tanggal'])) . ' WIB' : '-'; ?></span>
            <span style="color:#888;">Metode</span><span style="color:#333; text-align:right; font-weight:600; text-transform:uppercase;"><?php echo htmlspecialchars($tx_status_data['metode_pembayaran'] ?? 'Midtrans'); ?></span>
        </div>
        <div style="border-top:1px dashed #e0dbd5; border-bottom:1px dashed #e0dbd5; padding:12px 0; margin-bottom:20px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; font-size:12px;">
                <div style="max-width:200px;">
                    <strong style="color:#2c1a0e; display:block; margin-bottom:2px;"><?php echo htmlspecialchars($display_judul); ?></strong>
                    <span style="font-size:11px; color:#888;">Oleh <?php echo htmlspecialchars($buku['penulis'] ?? 'Anonim'); ?></span>
                </div>
                <span style="color:#333; font-weight:600;">Rp <?php echo number_format($display_harga, 0, ',', '.'); ?></span>
            </div>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <strong style="color:#2c1a0e; font-size:13px;">TOTAL BAYAR</strong>
            <strong style="color:#2c1a0e; font-size:17px; font-weight:800;">Rp <?php echo number_format($display_harga, 0, ',', '.'); ?></strong>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"></script>
<script type="text/javascript">
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    if (menuToggle) {
        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('show');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('active');
            overlay.classList.remove('show');
        });
    }

    let activeOrderId = "<?php echo $active_id_transaksi; ?>";
    let isPaymentInProgress = false;

    function batalkanTransaksiOtomatis() {
        if (activeOrderId && isPaymentInProgress) {
            const data = new FormData();
            data.append('id_transaksi', activeOrderId);
            data.append('status', 'Gagal');
            data.append('metode', 'Midtrans');
            navigator.sendBeacon('update_status_transaksi.php', data);
        }
    }

    history.pushState(null, null, window.location.href);
    window.addEventListener('popstate', function () {
        if (isPaymentInProgress) {
            const tinggalkan = confirm("Apakah Anda yakin ingin meninggalkan halaman pembayaran? Transaksi Anda saat ini akan dianggap GAGAL.");
            if (tinggalkan) {
                batalkanTransaksiOtomatis();
                window.location.href = 'user_katalog.php';
            } else {
                history.pushState(null, null, window.location.href);
            }
        } else {
            window.location.href = 'user_katalog.php';
        }
    });

    window.addEventListener('beforeunload', function (e) {
        if (isPaymentInProgress) {
            batalkanTransaksiOtomatis();
            const message = "Transaksi Anda belum selesai. Jika keluar, transaksi akan dibatalkan.";
            e.returnValue = message;
            return message;
        }
    });

    document.querySelectorAll('.nav-protected').forEach(element => {
        element.addEventListener('click', function(e) {
            if (isPaymentInProgress) {
                e.preventDefault();
                const targetUrl = this.getAttribute('href');
                const yakin = confirm("Apakah Anda yakin ingin mematalkan transaksi ini dan pindah halaman?");
                if (yakin) {
                    batalkanTransaksiOtomatis();
                    window.location.href = targetUrl;
                }
            }
        });
    });

    const receiptModal = document.getElementById('receiptModal');
    const openReceiptBtn = document.getElementById('openReceiptBtn');
    const closeReceiptBtn = document.getElementById('closeReceiptBtn');

    if (openReceiptBtn) { openReceiptBtn.addEventListener('click', function() { receiptModal.style.display = 'flex'; }); }
    if (closeReceiptBtn) { closeReceiptBtn.onclick = function() { receiptModal.style.display = 'none'; } }
    window.addEventListener('click', function(e) { if (e.target === receiptModal) { receiptModal.style.display = 'none'; } });

    const formPembelian = document.getElementById('formBeli');
    if(formPembelian) {
        formPembelian.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('proses_pembelian.php', { method: 'POST', body: formData })
            .then(response => response.text())
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if(data.status === 'ok') {
                        isPaymentInProgress = true;
                        activeOrderId = data.order_id;

                        snap.pay(data.snap_token, {
                            onSuccess: function(result){
    isPaymentInProgress = false;
    // ✅ Arahkan ke beli_callback.php, bukan update_status_transaksi
    const fd = new FormData();
    fd.append('id_transaksi', activeOrderId);
    fd.append('status', 'success');
    fd.append('metode', result.payment_type || 'Midtrans');
    fetch('beli_callback.php', { method: 'POST', body: fd })
    .then(() => {
        alert("Pembayaran Berhasil! Silakan datang ke perpustakaan untuk mengambil buku.");
        window.location.reload();
    });
},

                            onPending: function(result){
                                isPaymentInProgress = false;
                                const pendingData = new FormData();
                                pendingData.append('id_transaksi', activeOrderId);
                                pendingData.append('status', 'Menunggu');
                                pendingData.append('metode', result.payment_type || 'Midtrans');
                                fetch('update_status_transaksi.php', { method: 'POST', body: pendingData })
                                .then(() => {
                                    alert("Invoice Pembayaran Keluar! Silakan lakukan transfer.");
                                    window.location.reload();
                                });
                            },
                            onError: function(result){
                                isPaymentInProgress = false;
                                const failData = new FormData();
                                failData.append('id_transaksi', activeOrderId);
                                failData.append('status', 'Gagal');
                                failData.append('metode', 'Midtrans');
                                fetch('update_status_transaksi.php', { method: 'POST', body: failData })
                                .then(() => {
                                    alert("Pembayaran gagal!");
                                    window.location.reload();
                                });
                            },
                            onClose: function(){
                                const yakinKeluar = confirm("Apakah Anda yakin ingin meninggalkan halaman pembayaran? Transaksi Anda saat ini akan dianggap GAGAL.");
                                if (yakinKeluar) {
                                    isPaymentInProgress = false;
                                    const failData = new FormData();
                                    failData.append('id_transaksi', activeOrderId);
                                    failData.append('status', 'Gagal');
                                    failData.append('metode', 'Midtrans');
                                    fetch('update_status_transaksi.php', { method: 'POST', body: failData })
                                    .then(() => {
                                        alert('Anda menutup halaman pembayaran. Transaksi otomatis dibatalkan.');
                                        window.location.reload();
                                    });
                                }
                            }
                        });
                    } else { alert('Gagal membuat invoice: ' + data.message); }
                } catch(err) { alert("Response: " + text); }
            }).catch(err => { alert('Gagal terhubung ke sistem transaksi.'); });
        });
    }
</script>
</body>
</html>