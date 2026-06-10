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

$user_q = mysqli_query($koneksi, "SELECT username FROM user WHERE id = '$id_user'");
$user_data = mysqli_fetch_assoc($user_q);
$username_display = $user_data['username'] ?? 'User';

$search_query = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $search_query = " AND (t.id_transaksi LIKE '%$search%' OR b.judul LIKE '%$search%' OR b.penulis LIKE '%$search%') ";
}

$query_riwayat = mysqli_query($koneksi, "
    SELECT t.*, b.judul, b.penulis, b.cover, u.username
    FROM transaksi t
    JOIN books b ON t.id_buku = b.id_buku
    JOIN user u ON t.id_user = u.id
    WHERE t.id_user = '$id_user' $search_query
    ORDER BY t.id_transaksi DESC
");
$total_rows = mysqli_num_rows($query_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pembelian Buku | Pustakara</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    display:flex;
    background:#f8fafc;
    min-height:100vh;
}

/* =========================
   SIDEBAR
========================= */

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

/* =========================
   MAIN CONTENT
========================= */

.main-content{
    margin-left:240px;
    width:calc(100% - 240px);
    transition:0.3s;
}

/* =========================
   TOPBAR
========================= */

.topbar{
    height:64px;
    background:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 24px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    position:sticky;
    top:0;
    z-index:999;
}

.topbar-left{
    display:flex;
    align-items:center;
    gap:14px;
}

.topbar h3{
    color:#3d2b1f;
}

.menu-toggle{
    width:38px;
    height:38px;
    border:none;
    border-radius:8px;
    background:#3d2b1f;
    color:white;
    cursor:pointer;
    display:none;
    align-items:center;
    justify-content:center;
    font-size:1rem;
}

.topbar-right{
    display:flex;
    align-items:center;
    gap:16px;
}

.search-box{
    position:relative;
}

.search-box input{
    width:220px;
    height:38px;
    border-radius:20px;
    border:1px solid #ddd;
    padding:0 14px 0 38px;
    outline:none;
    font-size:0.85rem;
}

.search-box i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:#999;
}

.profile-pic{
    width:36px;
    height:36px;
    border-radius:50%;
    overflow:hidden;
    border:2px solid #ddd;
}

.profile-pic img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* =========================
   CONTENT
========================= */

.content-wrapper{
    padding:24px;
}

.history-card{
    background:white;
    border-radius:16px;
    padding:20px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.section-title{
    margin-bottom:18px;
    color:#3d2b1f;
    font-weight:600;
}

/* =========================
   TABLE
========================= */

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#f8f9fa;
    padding:12px;
    text-align:left;
    font-size:0.85rem;
    color:#3d2b1f;
}

table td{
    padding:12px;
    border-bottom:1px solid #eee;
    font-size:0.84rem;
    color:#555;
}

.book-info-flex{
    display:flex;
    align-items:center;
    gap:15px;
}

.book-cover-small{
    width:45px;
    height:65px;
    border-radius:6px;
    object-fit:cover;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
    flex-shrink:0;
}

.book-cover-placeholder{
    width:45px;
    height:65px;
    border-radius:6px;
    background:linear-gradient(135deg,#3d2b1f,#6b3f2a);
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.badge-kategori{
    background:#f0e6db;
    color:#8b5e3c;
    padding:3px 8px;
    border-radius:4px;
    font-size:11px;
    font-weight:600;
}

.badge{
    padding:4px 10px;
    border-radius:20px;
    font-size:0.7rem;
    font-weight:600;
}

.badge.selesai{ background:#d4edda; color:#155724; }
.badge.pending{ background:#fef3e2; color:#c07a20; }
.badge.gagal{   background:#fde8e6; color:#c0392b; }
.badge.ambil{   background:#fff3e0; color:#e65100; }

.tx-id-cell{
    font-size:0.78rem;
    font-weight:600;
    color:#2c1a0e;
    letter-spacing:0.02em;
}

.amount-cell{
    font-weight:700;
    font-size:0.88rem;
    color:#2c1a0e;
    white-space:nowrap;
}

.method-cell{
    font-size:0.82rem;
    color:#5c3d2e;
}

/* =========================
   MOBILE CARD
========================= */

.mobile-history{
    display:none;
}

.mobile-item{
    background:#fff;
    border:1px solid #eee;
    border-radius:14px;
    padding:14px;
    margin-bottom:12px;
}

.mobile-top{
    display:flex;
    gap:12px;
    margin-bottom:10px;
    align-items:flex-start;
}

.mobile-cover{
    width:52px;
    height:72px;
    border-radius:8px;
    object-fit:cover;
    flex-shrink:0;
}

.mobile-cover-placeholder{
    width:52px;
    height:72px;
    border-radius:8px;
    background:linear-gradient(135deg,#3d2b1f,#6b3f2a);
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.mobile-title{
    font-size:0.82rem;
    font-weight:600;
    color:#3d2b1f;
    margin-bottom:3px;
    line-height:1.4;
}

.mobile-author{
    font-size:0.7rem;
    color:#777;
    margin-bottom:4px;
}

.mobile-id{
    font-size:0.65rem;
    color:#aaa;
    font-family:monospace;
    letter-spacing:0.03em;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.mobile-meta{
    display:flex;
    flex-wrap:wrap;
    gap:6px;
    margin-top:6px;
}

.mobile-chip{
    background:#f6f3ef;
    padding:4px 10px;
    border-radius:20px;
    font-size:0.65rem;
    color:#555;
}

.mobile-bottom{
    margin-top:12px;
    padding-top:12px;
    border-top:1px solid #eee;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
}

.mobile-date{
    font-size:0.7rem;
    color:#777;
    line-height:1.6;
}

/* =========================
   PAGINATION
========================= */

.pagination-container{
    margin-top:25px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.btn-pagination{
    padding:8px 18px;
    background:#fff;
    border:1px solid #d4a373;
    color:#3d2b1f;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    transition:0.3s;
    font-weight:500;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    min-width:120px;
    height:42px;
}

.btn-pagination:hover:not(.disabled){
    background:#3d2b1f;
    color:#fff;
    border-color:#3d2b1f;
}

.btn-pagination.disabled{
    color:#ccc;
    cursor:not-allowed;
    border-color:#eee;
    background:#fafafa;
}

.page-info{
    font-size:14px;
    color:#666;
    font-weight:500;
    white-space:nowrap;
}

/* =========================
   OVERLAY
========================= */

.overlay{
    position:fixed;
    width:100%;
    height:100vh;
    background:rgba(0,0,0,0.4);
    top:0;
    left:0;
    z-index:998;
    opacity:0;
    visibility:hidden;
    transition:0.3s;
}

.overlay.show{
    opacity:1;
    visibility:visible;
}

/* =========================
   RESPONSIVE
========================= */

@media screen and (max-width:1024px){

    .menu-toggle{
        display:flex;
    }

    .sidebar{
        left:-240px;
    }

    .sidebar.active{
        left:0;
    }

    .main-content{
        margin-left:0;
        width:100%;
    }
}

@media screen and (max-width:768px){

    .topbar{
        height:58px;
        padding:0 14px;
    }

    .topbar h3{
        font-size:1rem;
    }

    .content-wrapper{
        padding:14px;
    }

    .search-box input{
        width:145px;
        height:34px;
        font-size:0.75rem;
    }

    .profile-pic{
        width:32px;
        height:32px;
    }

    .history-card{
        padding:14px;
    }

    table{
        display:none;
    }

    .mobile-history{
        display:block;
    }

    .pagination-container{
        gap:8px;
    }

    .btn-pagination{
        font-size:0.72rem;
        padding:7px 12px;
        min-width:110px;
        height:40px;
    }

    .page-info{
        width:100%;
        text-align:center;
        font-size:0.75rem;
        order:-1;
        margin-bottom:4px;
    }
}

@media screen and (max-width:480px){

    .topbar h3{
        font-size:0.85rem;
    }

    .search-box input{
        width:120px;
    }

    .mobile-title{
        font-size:0.78rem;
    }

    .badge{
        font-size:0.62rem;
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

        <a href="user_riwayat_pembelian.php" class="nav-item active">
            <i class="fas fa-receipt"></i> Riwayat Pembelian
        </a>

        <a href="user_profil.php" class="nav-item">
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

            <h3>Riwayat Pembelian</h3>

        </div>

        <div class="topbar-right">

            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari transaksi...">
            </div>

            <div class="profile-pic" style="width:40px; height:40px; border-radius:50%; overflow:hidden;">
                    <img src="<?php echo (!empty($foto_user) && file_exists('uploads/' . $foto_user)) ? 'uploads/' . $foto_user : 'https://ui-avatars.com/api/?name=' . urlencode($username_display) . '&background=3d2b1f&color=fff'; ?>" alt="Profile">
            </div>

        </div>

    </div>

    <div class="content-wrapper">

        <div class="history-card">

            <h3 class="section-title">Semua Riwayat Transaksi Pembelian</h3>

            <!-- DESKTOP TABLE -->
            <table>

                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Pembeli</th>
                        <th>Buku</th>
                        <th>Tanggal Beli</th>
                        <th>Total Harga</th>
                        <th>Metode</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if($total_rows == 0): ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:50px; color:#999;">
                            <i class="fas fa-receipt" style="font-size:2rem; display:block; margin-bottom:10px; color:#ddd;"></i>
                            Belum ada riwayat transaksi pembelian.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while($row = mysqli_fetch_assoc($query_riwayat)): ?>

                        <?php
                        $cover_file = $row['cover'] ?? '';
                        if (!empty($cover_file) && file_exists("img/" . $cover_file)) {
                            $path_cover = "img/" . $cover_file;
                        } elseif (!empty($cover_file) && file_exists("assets/" . $cover_file)) {
                            $path_cover = "assets/" . $cover_file;
                        } elseif (!empty($cover_file) && file_exists("upload/" . $cover_file)) {
                            $path_cover = "upload/" . $cover_file;
                        } else {
                            $path_cover = "";
                        }

                        $status_db = strtolower($row['status']);
                        if ($status_db == 'berhasil' || $status_db == 'success') {
                            $badge_class = 'selesai'; $status_text = 'SELESAI';
                        } elseif ($status_db == 'ambil') {
                            $badge_class = 'ambil'; $status_text = 'AMBIL BUKU';
                        } elseif ($status_db == 'gagal' || $status_db == 'expire' || $status_db == 'cancel') {
                            $badge_class = 'gagal'; $status_text = 'GAGAL';
                        } else {
                            $badge_class = 'pending'; $status_text = 'PENDING';
                        }
                        ?>

                        <tr>

                            <td><span class="tx-id-cell"><?php echo htmlspecialchars($row['id_transaksi']); ?></span></td>

                            <td style="font-size:0.84rem; color:#5c3d2e;"><?php echo htmlspecialchars($row['username']); ?></td>

                            <td>
                                <div class="book-info-flex">
                                    <?php if (!empty($path_cover)): ?>
                                        <img src="<?php echo $path_cover; ?>" class="book-cover-small">
                                    <?php else: ?>
                                        <div class="book-cover-placeholder">
                                            <i class="fas fa-book" style="color:#fff;font-size:0.85rem;opacity:0.7;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <strong style="color:#3d2b1f; display:block; font-size:0.84rem;">
                                            <?php echo htmlspecialchars($row['judul']); ?>
                                        </strong>
                                        <small style="color:#999;">
                                            Oleh <?php echo htmlspecialchars($row['penulis'] ?? 'Anonim'); ?>
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span style="display:block; font-size:0.83rem; color:#3d2b1f; font-weight:500;">
                                    <?php echo date('d M Y', strtotime($row['tanggal'])); ?>
                                </span>
                                <small style="color:#999;">
                                    <?php echo date('H:i', strtotime($row['tanggal'])); ?> WIB
                                </small>
                            </td>

                            <td><span class="amount-cell">Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></span></td>

                            <td><span class="method-cell"><?php echo htmlspecialchars($row['metode_pembayaran'] ?? 'Midtrans'); ?></span></td>

                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo $status_text; ?></span></td>

                        </tr>

                    <?php endwhile; ?>
                <?php endif; ?>

                </tbody>

            </table>

            <!-- MOBILE CARD -->
            <div class="mobile-history">

            <?php
            mysqli_data_seek($query_riwayat, 0);

            if ($total_rows == 0): ?>

                <div style="text-align:center; color:#999; padding:30px;">
                    <i class="fas fa-receipt" style="font-size:2rem; display:block; margin-bottom:10px; color:#ddd;"></i>
                    Belum ada riwayat transaksi pembelian.
                </div>

            <?php else:
                while($row = mysqli_fetch_assoc($query_riwayat)):

                    $cover_file = $row['cover'] ?? '';
                    if (!empty($cover_file) && file_exists("img/" . $cover_file)) {
                        $path_cover = "img/" . $cover_file;
                    } elseif (!empty($cover_file) && file_exists("assets/" . $cover_file)) {
                        $path_cover = "assets/" . $cover_file;
                    } elseif (!empty($cover_file) && file_exists("upload/" . $cover_file)) {
                        $path_cover = "upload/" . $cover_file;
                    } else {
                        $path_cover = "";
                    }

                    $status_db = strtolower($row['status']);
                    if ($status_db == 'berhasil' || $status_db == 'success') {
                        $badge_class = 'selesai'; $status_text = 'SELESAI';
                    } elseif ($status_db == 'ambil') {
                        $badge_class = 'ambil'; $status_text = 'AMBIL BUKU';
                    } elseif ($status_db == 'gagal' || $status_db == 'expire' || $status_db == 'cancel') {
                        $badge_class = 'gagal'; $status_text = 'GAGAL';
                    } else {
                        $badge_class = 'pending'; $status_text = 'PENDING';
                    }
            ?>

                <div class="mobile-item">

                    <div class="mobile-top">

                        <?php if (!empty($path_cover)): ?>
                            <img src="<?php echo $path_cover; ?>" class="mobile-cover">
                        <?php else: ?>
                            <div class="mobile-cover-placeholder">
                                <i class="fas fa-book" style="color:#fff;font-size:1rem;opacity:0.7;"></i>
                            </div>
                        <?php endif; ?>

                        <div style="flex:1; min-width:0;">
                            <div class="mobile-title"><?php echo htmlspecialchars($row['judul']); ?></div>
                            <div class="mobile-author">Oleh <?php echo htmlspecialchars($row['penulis'] ?? 'Anonim'); ?></div>
                            <div class="mobile-id"><?php echo htmlspecialchars($row['id_transaksi']); ?></div>
                            <div class="mobile-meta">
                                <div class="mobile-chip"><?php echo htmlspecialchars($row['username']); ?></div>
                                <div class="mobile-chip"><?php echo htmlspecialchars($row['metode_pembayaran'] ?? 'Midtrans'); ?></div>
                            </div>
                        </div>

                        <span class="badge <?php echo $badge_class; ?>" style="flex-shrink:0;">
                            <?php echo $status_text; ?>
                        </span>

                    </div>

                    <div class="mobile-bottom">

                        <div class="mobile-date">
                            Tanggal :
                            <strong><?php echo date('d M Y', strtotime($row['tanggal'])); ?></strong>
                            <br>
                            Jam :
                            <strong><?php echo date('H:i', strtotime($row['tanggal'])); ?> WIB</strong>
                        </div>

                        <span style="font-weight:700; font-size:0.88rem; color:#2c1a0e;">
                            Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                        </span>

                    </div>

                </div>

            <?php endwhile; endif; ?>

            </div>

            <!-- PAGINATION -->
            <div class="pagination-container">

                <span class="page-info">
                    Menampilkan <?php echo $total_rows; ?> transaksi
                </span>

            </div>

        </div>

    </div>

</div>

<script>

const menuToggle = document.getElementById('menuToggle');
const sidebar    = document.getElementById('sidebar');
const overlay    = document.getElementById('overlay');

menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('show');
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('show');
});

</script>

</body>
</html> 