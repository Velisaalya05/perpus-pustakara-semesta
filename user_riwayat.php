<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user']) || !isset($_SESSION['id_user'])) {
    header('Location: index.php');
    exit();
}

$id_user = $_SESSION['id_user']; 
$username_display = $_SESSION['user'];
$query_user = mysqli_query($conn, "SELECT foto FROM user WHERE id = '$id_user'");
$data_user = mysqli_fetch_assoc($query_user);
$foto_user = $data_user['foto'] ?? '';

$limit = 10;
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($page > 1) ? ($page * $limit) - $limit : 0;

$query_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE id_user = '$id_user' AND status != 'Dipinjam'");
$total_data = mysqli_fetch_assoc($query_count)['total'] ?? 0;
$total_pages = ceil($total_data / $limit);

$query_str = "SELECT peminjaman.*, books.judul, books.cover, books.kategori, books.penulis 
              FROM peminjaman 
              JOIN books ON peminjaman.id_buku = books.id_buku 
              WHERE peminjaman.id_user = '$id_user' AND peminjaman.status != 'Dipinjam' 
              ORDER BY peminjaman.tanggal_kembali DESC LIMIT $offset, $limit";

$query = mysqli_query($conn, $query_str);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Peminjaman | Pustakara Semesta</title>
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

.main-content{
    margin-left:240px;
    width:calc(100% - 240px);
    transition:0.3s;
}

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
    font-size:0.85rem;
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

/* WARNA STATUS */
.badge.selesai{
    background:#d4edda;
    color:#155724;
}

.badge.pending{
    background:#fff3cd;
    color:#856404;
}

.badge.ditolak{
    background:#fee2e2;
    color:#991b1b;
}

.badge-denda-paid{
    background:#fee2e2;
    color:#991b1b;
    padding:4px 10px;
    border-radius:6px;
    font-weight:bold;
    font-size:0.8rem;
}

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
}

.mobile-cover{
    width:52px;
    height:72px;
    border-radius:8px;
    object-fit:cover;
}

.mobile-title{
    font-size:0.82rem;
    font-weight:600;
    color:#3d2b1f;
    margin-bottom:4px;
    line-height:1.4;
}

.mobile-author{
    font-size:0.7rem;
    color:#777;
}

.mobile-meta{
    display:flex;
    flex-wrap:wrap;
    gap:6px;
    margin-top:10px;
}

.mobile-chip{
    background:#f6f3ef;
    padding:5px 10px;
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
    line-height:1.5;
}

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

@media screen and (max-width:1024px){
    .menu-toggle{ display:flex; }
    .sidebar{ left:-240px; }
    .sidebar.active{ left:0; }
    .main-content{ margin-left:0; width:100%; }
}

@media screen and (max-width:768px){
    .topbar{ height:58px; padding:0 14px; }
    .topbar h3{ font-size:1rem; }
    .content-wrapper{ padding:14px; }
    .search-box input{ width:145px; height:34px; font-size:0.75rem; }
    .profile-pic{ width:32px; height:32px; }
    .history-card{ padding:14px; }
    table{ display:none; }
    .mobile-history{ display:block; }
    .pagination-container{ gap:8px; }
    .btn-pagination{ font-size:0.72rem; padding:7px 12px; }
    .page-info{ width:100%; text-align:center; font-size:0.75rem; }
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
        <a href="user_riwayat.php" class="nav-item active">
            <i class="fas fa-history"></i> Riwayat Peminjaman
        </a>
        <a href="user_pembelian.php" class="nav-item">
            <i class="fas fa-bookmark"></i> Pembelian
        </a>
        <a href="user_riwayat_pembelian.php" class="nav-item">
            <i class="fas fa-history"></i> Riwayat Pembelian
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
            <h3>Riwayat</h3>
        </div>
        <div class="topbar-right">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari di riwayat...">
            </div>
            <div class="profile-pic" style="width:40px; height:40px; border-radius:50%; overflow:hidden;">
                <img src="<?php echo (!empty($foto_user) && file_exists('uploads/' . $foto_user)) ? 'uploads/' . $foto_user : 'https://ui-avatars.com/api/?name=' . urlencode($username_display) . '&background=3d2b1f&color=fff'; ?>" alt="Profile">
            </div>
        </div>
    </div>

    <div class="content-wrapper">
        <div class="history-card">
            <h3 class="section-title">Semua Riwayat Peminjaman</h3>
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query)): 
                        // LOGIKA STATUS & WARNA
                        $status_db = $row['status'];
                        $status_tampil = $status_db;
                        $badge_class = 'selesai'; // Default hijau

                        if ($status_db == 'Pending') {
                            $status_tampil = 'Tertunda';
                            $badge_class = 'pending'; // Kuning
                        } elseif ($status_db == 'Ditolak') {
                            $badge_class = 'ditolak'; // Merah
                        }
                    ?>
                    <tr>
                        <td>
                            <div class="book-info-flex">
                                <img src="img/<?php echo $row['cover']; ?>" class="book-cover-small">
                                <div>
                                    <strong style="color:#3d2b1f; display:block;"><?php echo $row['judul']; ?></strong>
                                    <small style="color:#999;">ID: 0<?php echo $row['id_pinjam']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge-kategori"><?php echo $row['kategori']; ?></span></td>
                        <td><?php echo $row['penulis']; ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_kembali'])); ?></td>
                        <td>
                            <?php if($row['denda_akhir'] > 0): ?>
                                <span class="badge-denda-paid">Rp <?php echo number_format($row['denda_akhir'],0,',','.'); ?></span>
                            <?php else: ?>
                                <span style="color:#ccc;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $badge_class; ?>">
                                <?php echo $status_tampil; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:50px; color:#999;">Belum ada riwayat peminjaman buku.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

            <div class="mobile-history">
            <?php
            mysqli_data_seek($query, 0);
            if(mysqli_num_rows($query) > 0):
                while($row = mysqli_fetch_assoc($query)):
                    // REPETISI LOGIKA STATUS UNTUK MOBILE
                    $status_db = $row['status'];
                    $status_tampil = $status_db;
                    $badge_class = 'selesai';

                    if ($status_db == 'Pending') {
                        $status_tampil = 'Tertunda';
                        $badge_class = 'pending';
                    } elseif ($status_db == 'Ditolak') {
                        $badge_class = 'ditolak';
                    }
            ?>
                <div class="mobile-item">
                    <div class="mobile-top">
                        <img src="img/<?php echo $row['cover']; ?>" class="mobile-cover">
                        <div>
                            <div class="mobile-title"><?php echo $row['judul']; ?></div>
                            <div class="mobile-author"><?php echo $row['penulis']; ?></div>
                            <div class="mobile-meta">
                                <div class="mobile-chip"><?php echo $row['kategori']; ?></div>
                                <div class="mobile-chip">ID: 0<?php echo $row['id_pinjam']; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="mobile-bottom">
                        <div class="mobile-date">
                            Pinjam : <strong><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?></strong><br>
                            Kembali : <strong><?php echo date('d M Y', strtotime($row['tanggal_kembali'])); ?></strong>
                        </div>
                        <div>
                            <?php if($row['denda_akhir'] > 0): ?>
                                <div class="badge-denda-paid" style="margin-bottom:6px;">Rp <?php echo number_format($row['denda_akhir'],0,',','.'); ?></div>
                            <?php endif; ?>
                            <span class="badge <?php echo $badge_class; ?>">
                                <?php echo $status_tampil; ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endwhile; endif; ?>
            </div>

            <div class="pagination-container">
                <a href="?halaman=<?php echo max(1, $page-1); ?>" class="btn-pagination <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                    <i class="fas fa-chevron-left"></i> Kembali
                </a>
                <span class="page-info">
                    Halaman <?php echo ($total_pages > 0) ? $page : 0; ?> dari <?php echo $total_pages; ?>
                </span>
                <a href="?halaman=<?php echo min($total_pages, $page+1); ?>" class="btn-pagination <?php echo ($page >= $total_pages || $total_pages == 0) ? 'disabled' : ''; ?>">
                    Lanjut <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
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
</script>

</body>
</html>