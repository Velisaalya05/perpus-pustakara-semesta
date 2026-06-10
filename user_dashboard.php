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

$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_user = '$id_user'");
$data_total = mysqli_fetch_assoc($q_total);
$stat_total_buku = $data_total['total'] ?? 0;

$q_aktif = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_user = '$id_user' AND status = 'Dipinjam'");
$data_aktif = mysqli_fetch_assoc($q_aktif);
$stat_aktif = $data_aktif['total'] ?? 0;

$q_denda = mysqli_query($conn, "SELECT SUM(denda_akhir) as total FROM peminjaman WHERE id_user = '$id_user'");
$data_denda = mysqli_fetch_assoc($q_denda);
$stat_denda = $data_denda['total'] ?? 0;

$stat_riwayat = $stat_total_buku;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User | Pustakara Semesta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');
    *{ margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body{ display:flex; background:#f8fafc; min-height:100vh; }
    .sidebar{ width:240px; height:100vh; background:#1a120b; position:fixed; top:0; left:0; z-index:1000; padding:20px; display:flex; flex-direction:column; overflow-y:auto; transition:0.3s; }
    .sidebar h2{ text-align:center; color:#d4a373; margin-bottom:30px; font-size:1.4rem; font-weight:800; letter-spacing:2px; }
    .sidebar nav{ display:flex; flex-direction:column; gap:10px; }
    .nav-item{ display:flex; align-items:center; padding:14px 16px; border-radius:10px; text-decoration:none; color:rgba(255,255,255,0.7); transition:0.3s; font-size:0.9rem; font-weight:500; }
    .nav-item i{ margin-right:12px; width:20px; text-align:center; }
    .nav-item:hover{ background:#3d2b1f; color:white; }
    .nav-item.active{ background:#3d2b1f; color:white; border-left:4px solid #d4a373; }
    .logout-item{ margin-top:auto; color:#ff7675; }
    .main-content{ margin-left:240px; width:calc(100% - 240px); transition:0.3s; }
    .topbar{ height:64px; background:white; display:flex; align-items:center; justify-content:space-between; padding:0 24px; box-shadow:0 2px 10px rgba(0,0,0,0.05); position:sticky; top:0; z-index:999; }
    .topbar-left{ display:flex; align-items:center; gap:14px; }
    .topbar h3{ color:#3d2b1f; }
    .menu-toggle{ width:38px; height:38px; border:none; border-radius:8px; background:#3d2b1f; color:white; cursor:pointer; display:none; align-items:center; justify-content:center; font-size:1rem; }
    .topbar-right{ display:flex; align-items:center; gap:16px; }
    .search-box{ position:relative; }
    .search-box input{ width:250px; height:38px; border-radius:20px; border:1px solid #ddd; padding:0 14px 0 38px; outline:none; }
    .search-box i{ position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#999; }
    .profile-pic{ width:36px; height:36px; border-radius:50%; overflow:hidden; border:2px solid #ddd; }
    .profile-pic img{ width:100%; height:100%; object-fit:cover; }
    .content-wrapper{ padding:24px; }
    .greeting-card{ background:linear-gradient(135deg,#3d2b1f,#8b5e3c); color:white; border-radius:18px; padding:24px; margin-bottom:24px; }
    .greeting-card h1{ font-size:1.6rem; margin-bottom:6px; }
    .greeting-card p{ font-size:0.9rem; opacity:0.9; }
    .stats-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; margin-bottom:30px; }
    .stat-card{ border-radius:16px; padding:20px; display:flex; align-items:center; justify-content:space-between; color:white; min-height:100px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
    .stat-card.blue{ background:#3d2b1f; }
    .stat-card.yellow{ background:#d4a373; }
    .stat-card.red{ background:#c0392b; }
    .stat-card.green{ background:#27ae60; }
    .stat-info h2{ font-size:1.5rem; }
    .stat-info p{ font-size:0.8rem; opacity:0.85; }
    .stat-card i{ font-size:2rem; opacity:0.3; }
    .section-title{ margin-bottom:16px; color:#3d2b1f; font-weight:600; }
    .book-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:20px; margin-bottom:30px; }
    .book-card{ background:white; border-radius:14px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.06); transition:0.3s; }
    .book-card:hover{ transform:translateY(-4px); }
    .book-cover{ width:100%; height:160px; object-fit:cover; }
    .book-info{ padding:14px; }
    .book-info h4{ font-size:0.9rem; color:#3d2b1f; margin-bottom:4px; }
    .book-info p{ font-size:0.75rem; color:#888; margin-bottom:6px; }
    .action-buttons{ display:flex; flex-direction:column; gap:8px; margin-top:10px; }
    .btn-action{ border:none; padding:8px; border-radius:8px; cursor:pointer; font-size:0.8rem; font-weight:600; transition:0.3s;text-decoration: none; /* tambahkan ini */
    display: block;        /* tambahkan ini agar lebar penuh */
    text-align: center;    /* tambahkan ini agar teks center */ }
    .btn-pinjam{ background:#3d2b1f; color:white; }
    .btn-pinjam:hover{ background:#5a4031; }
    .btn-beli{ background:#f1f1f1; color:#3d2b1f; }
    .btn-beli:hover{ background:#e6d5c3; }
    .history-card{ background:white; border-radius:16px; padding:20px; box-shadow:0 4px 15px rgba(0,0,0,0.05); overflow-x:auto; }
    table{ width:100%; border-collapse:collapse; min-width:600px; }
    table th{ background:#f8f9fa; padding:12px; text-align:left; font-size:0.85rem; color:#3d2b1f; }
    table td{ padding:12px; border-bottom:1px solid #eee; font-size:0.85rem; color:#555; }
    
    /* MODIFIKASI BADGE STATUS */
    .badge{ padding:4px 10px; border-radius:20px; font-size:0.7rem; font-weight:600; }
    .badge.dipinjam{ background:#e3f2fd; color:#1565c0; }
    .badge.selesai{ background:#e8f5e9; color:#2e7d32; }
    .badge.pending{ background:#fff3cd; color:#856404; }
    .badge.ditolak{ background:#fee2e2; color:#991b1b; }

    .borrow-list{ display:none; }
    .borrow-item{ background:white; border-radius:12px; border:0.5px solid #e8e0d8; padding:14px; margin-bottom:10px; }
    .borrow-item:last-child{ margin-bottom:0; }
    .borrow-item-title{ font-size:0.88rem; font-weight:600; color:#3d2b1f; margin-bottom:8px; line-height:1.3; }
    .meta-chip{ display:inline-flex; align-items:center; gap:4px; font-size:0.7rem; color:#888; background:#f8f6f3; padding:3px 8px; border-radius:20px; margin-bottom:6px; }
    .meta-chip span{ color:#3d2b1f; font-weight:500; }
    .borrow-item-footer{ display:flex; justify-content:space-between; align-items:center; margin-top:10px; padding-top:10px; border-top:0.5px solid #f0ebe4; }
    .return-info{ font-size:0.72rem; color:#888; }
    .return-info strong{ color:#3d2b1f; }
    .overlay{ position:fixed; width:100%; height:100vh; background:rgba(0,0,0,0.4); top:0; left:0; z-index:998; opacity:0; visibility:hidden; transition:0.3s; }
    .overlay.show{ opacity:1; visibility:visible; }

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
        .greeting-card{ padding:18px; border-radius:14px; }
        .greeting-card h1{ font-size:1.2rem; }
        .greeting-card p{ font-size:0.75rem; }
        .stats-grid{ grid-template-columns:1fr 1fr; gap:12px; }
        .stat-card{ min-height:80px; padding:14px; }
        .stat-info h2{ font-size:1rem; }
        .stat-info p{ font-size:0.7rem; }
        .stat-card i{ font-size:1.3rem; }
        .book-grid{ grid-template-columns:repeat(2,1fr); gap:12px; }
        .book-cover{ height:110px; }
        .book-info{ padding:10px; }
        .book-info h4{ font-size:0.75rem; }
        .book-info p{ font-size:0.65rem; }
        .btn-action{ font-size:0.68rem; padding:6px; }
        .search-box{ display:none; }
        .history-card{ padding:14px; overflow:hidden; }
        .history-card table,
        .history-card thead,
        .history-card tbody,
        .history-card th,
        .history-card td,
        .history-card tr{ display:none; }
        .borrow-list{ display:block; }
    }

    @media screen and (max-width:480px){
        .stats-grid{ grid-template-columns:1fr 1fr; }
        .stat-card{ min-height:90px; padding:12px; }
        .stat-info h2{ font-size:0.95rem; }
        .stat-info p{ font-size:0.65rem; }
        .stat-card i{ font-size:1.1rem; }
        .book-grid{ grid-template-columns:repeat(2,1fr); }
        .book-cover{ height:95px; }
        .greeting-card h1{ font-size:1rem; }
        .greeting-card p{ font-size:0.7rem; }
    }

    .bell-wrap { position: relative; display: inline-flex; align-items: center; }
    .bell-wrap .badge-notif { position: absolute; top: -6px; right: -6px; background: #e74c3c; color: #fff; font-size: 10px; font-weight: 600; min-width: 16px; height: 16px; border-radius: 99px; display: none; align-items: center; justify-content: center; padding: 0 4px; border: 2px solid #fff; }
    .notif-dropdown { display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 320px; background: #fff; border: 1px solid #e2d2c1; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 9999; overflow: hidden; }
    .notif-dropdown.show { display: block; }
    .notif-header { padding: 12px 16px; border-bottom: 1px solid #e2d2c1; display: flex; justify-content: space-between; align-items: center; }
    .notif-header span { font-size: 14px; font-weight: 600; color: #3d2b1f; }
    .notif-header a { font-size: 12px; color: #3d2b1f; text-decoration: none; opacity: 0.7; }
    .notif-list-wrap { max-height: 320px; overflow-y: auto; }
    .notif-item { padding: 10px 16px; border-bottom: 1px solid #f5ede5; cursor: pointer; display: flex; gap: 10px; align-items: flex-start; transition: background 0.15s; }
    .notif-item:hover { background: #fdf8f4; }
    .notif-item.unread { background: #fdf3ec; }
    .notif-icon-wrap { width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; background: none; }
    .ic-acc, .ic-reject, .ic-pickup, .ic-request, .ic-remind, .ic-return { background: none; }
    .notif-body { flex: 1; min-width: 0; }
    .notif-title { font-size: 13px; font-weight: 600; color: #3d2b1f; margin-bottom: 2px; line-height: 1.4; }
    .notif-msg { font-size: 12px; color: #7a6055; line-height: 1.5; white-space: normal; word-break: break-word; overflow: visible; }
    .notif-time { font-size: 11px; color: #b0998f; margin-top: 3px; }
    .notif-empty { padding: 32px 16px; text-align: center; color: #b0998f; font-size: 13px; }

    @media screen and (max-width: 768px) {
        .notif-dropdown { position: fixed; top: 66px; right: 16px; left: auto; width: 50vw; max-width: 260px; min-width: 200px; }
        .notif-list-wrap { max-height: 260px; }
        .notif-header { padding: 10px 12px; flex-direction: column; align-items: flex-start; gap: 2px; }
        .notif-header span { font-size: 12px; }
        .notif-header a { font-size: 11px; white-space: nowrap; }
        .notif-title { font-size: 12px; }
        .notif-msg { font-size: 11px; }
        .notif-time { font-size: 10px; }
        .notif-icon-wrap { width: 28px; height: 28px; font-size: 13px; }
        .notif-item { padding: 8px 12px; gap: 8px; }
    }
    </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<div class="sidebar" id="sidebar">
    <h2>PUSTAKARA</h2>
    <nav>
        <a href="user_dashboard.php" class="nav-item active"><i class="fas fa-home"></i> Beranda</a>
        <a href="user_katalog.php" class="nav-item"><i class="fas fa-book"></i> Katalog Buku</a>
        <a href="user_peminjaman.php" class="nav-item"><i class="fas fa-bookmark"></i> Peminjaman</a>
        <a href="user_riwayat.php" class="nav-item"><i class="fas fa-history"></i> Riwayat Peminjaman</a>
        <a href="user_pembelian.php" class="nav-item"><i class="fas fa-shopping-cart"></i> Pembelian</a>
        <a href="user_riwayat_pembelian.php" class="nav-item"><i class="fas fa-receipt"></i> Riwayat Pembelian</a>
        <a href="user_profil.php" class="nav-item"><i class="fas fa-user"></i> Profil</a>
        <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <h3>Beranda</h3>
        </div>
        <div class="topbar-right">
            <form action="user_katalog.php" method="GET" style="margin:0;">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Cari buku favoritmu..." onkeydown="if(event.key==='Enter'){this.form.submit();}">
                </div>
            </form>
            <div class="bell-wrap" id="bellWrap">
                <i class="far fa-bell" style="font-size:1.2rem; cursor:pointer;" id="bellBtn"></i>
                <span class="badge-notif" id="badgeNotif">0</span>
                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-header">
                        <span>Notifikasi</span>
                        <a href="#" onclick="tandaiSemuaBaca(); return false;">Tandai semua dibaca</a>
                    </div>
                    <div class="notif-list-wrap" id="notifListWrap">
                        <div class="notif-empty">Belum ada notifikasi</div>
                    </div>
                </div>
            </div>
            <div class="profile-pic" style="width:40px; height:40px; border-radius:50%; overflow:hidden;">
                <img src="<?php echo (!empty($foto_user) && file_exists('uploads/' . $foto_user)) ? 'uploads/' . $foto_user : 'https://ui-avatars.com/api/?name=' . urlencode($username_display) . '&background=3d2b1f&color=fff'; ?>" alt="Profile">
            </div>
        </div>
    </div>

    <div class="content-wrapper">
        <div class="greeting-card">
            <h1>Halo, <?php echo $username_display; ?> 👋</h1>
            <p>Selamat datang kembali di Semesta Literasimu.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-info"><p>Total Dipinjam</p><h2><?php echo $stat_total_buku; ?></h2></div>
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-card yellow">
                <div class="stat-info"><p>Peminjaman Aktif</p><h2><?php echo $stat_aktif; ?></h2></div>
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-card red">
                <div class="stat-info"><p>Denda Saya</p><h2>Rp <?php echo number_format($stat_denda,0,',','.'); ?></h2></div>
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="stat-card green">
                <div class="stat-info"><p>Total Riwayat</p><h2><?php echo $stat_riwayat; ?></h2></div>
                <i class="fas fa-check-double"></i>
            </div>
        </div>

        <h3 class="section-title">Rekomendasi Buku Terbaru</h3>

        <div class="book-grid">
        <?php
        $query_books = mysqli_query($conn, "SELECT * FROM books ORDER BY id_buku DESC LIMIT 5");
        while($data = mysqli_fetch_array($query_books)){
        ?>
            <div class="book-card">
                <img src="img/<?php echo $data['cover']; ?>" class="book-cover">
                <div class="book-info">
                    <h4><?php echo $data['judul']; ?></h4>
                    <p><?php echo $data['penulis']; ?></p>
                    <p style="color:#d4a373;">Stok: <?php echo $data['stok']; ?></p>
                    <div class="action-buttons">
                        <?php if($data['stok'] > 0): ?>
                        <a href="pinjam_proses.php?id_buku=<?php echo $data['id_buku']; ?>" class="btn-action btn-pinjam" style="text-decoration:none;text-align:center;" onclick="return confirm('Pinjam buku <?php echo $data['judul']; ?> ?')">Pinjam</a>
                        <?php else: ?>
                        <button class="btn-action btn-pinjam" style="background:#ccc;cursor:not-allowed;" disabled>Habis</button>
                        <?php endif; ?>
                        <a href="user_pembelian.php?id=<?php echo $data['id_buku']; ?>" class="btn-action btn-beli">
    Beli (Rp <?php echo number_format($data['harga_beli'] ?? 0,0,',','.'); ?>)
</a>
                        
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>

        <div class="history-card">
            <h3 class="section-title">Riwayat Peminjaman Terakhir</h3>
            <?php
            $q_history = mysqli_query($conn,
            "SELECT p.*, b.judul FROM peminjaman p JOIN books b ON p.id_buku = b.id_buku WHERE p.id_user = '$id_user' ORDER BY p.id_pinjam DESC LIMIT 5");
            ?>
            <table>
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(mysqli_num_rows($q_history) > 0):
                    mysqli_data_seek($q_history, 0);
                    while($h = mysqli_fetch_array($q_history)):
                        // LOGIKA STATUS & WARNA
                        $status_db = $h['status'];
                        $status_tampil = $status_db;
                        $class = "selesai";

                        if ($status_db == "Dipinjam") {
                            $class = "dipinjam";
                        } elseif ($status_db == "Pending") {
                            $status_tampil = "Tertunda";
                            $class = "pending";
                        } elseif ($status_db == "Ditolak") {
                            $class = "ditolak";
                        }
                ?>
                    <tr>
                        <td><?php echo $h['judul']; ?></td>
                        <td><?php echo date('d F Y', strtotime($h['tanggal_pinjam'])); ?></td>
                        <td><?php echo date('d F Y', strtotime($h['tanggal_kembali'])); ?></td>
                        <td><span class="badge <?php echo $class; ?>"><?php echo $status_tampil; ?></span></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="4" style="text-align:center;">Belum ada data peminjaman.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>

            <div class="borrow-list">
            <?php
            mysqli_data_seek($q_history, 0);
            if(mysqli_num_rows($q_history) > 0):
                while($hm = mysqli_fetch_array($q_history)):
                    // LOGIKA STATUS & WARNA MOBILE
                    $status_db_m = $hm['status'];
                    $status_tampil_m = $status_db_m;
                    $class_m = "selesai";

                    if ($status_db_m == "Dipinjam") {
                        $class_m = "dipinjam";
                    } elseif ($status_db_m == "Pending") {
                        $status_tampil_m = "Tertunda";
                        $class_m = "pending";
                    } elseif ($status_db_m == "Ditolak") {
                        $class_m = "ditolak";
                    }
            ?>
                <div class="borrow-item">
                    <div class="borrow-item-title"><?php echo $hm['judul']; ?></div>
                    <div class="meta-chip">
                        <i class="fas fa-calendar-alt" style="font-size:0.65rem;"></i>
                        Dipinjam: <span><?php echo date('d M Y', strtotime($hm['tanggal_pinjam'])); ?></span>
                    </div>
                    <div class="borrow-item-footer">
                        <div class="return-info">Batas kembali: <strong><?php echo date('d M Y', strtotime($hm['tanggal_kembali'])); ?></strong></div>
                        <span class="badge <?php echo $class_m; ?>"><?php echo $status_tampil_m; ?></span>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <p style="text-align:center;font-size:0.85rem;color:#888;padding:12px 0;">Belum ada data peminjaman.</p>
            <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
        const bellBtn       = document.getElementById('bellBtn');
        const notifDropdown = document.getElementById('notifDropdown');
        const badgeNotif    = document.getElementById('badgeNotif');
        const notifListWrap = document.getElementById('notifListWrap');

        bellBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notifDropdown.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!document.getElementById('bellWrap').contains(e.target)) {
                notifDropdown.classList.remove('show');
            }
        });

        function fetchNotif() {
            fetch('get_notif.php')
                .then(r => r.json())
                .then(data => {
                    const count = data.unread_count;
                    badgeNotif.textContent = count;
                    badgeNotif.style.display = count > 0 ? 'flex' : 'none';
                    renderNotif(data.notifications);
                })
                .catch(err => console.error('Notif error:', err));
        }

        function renderNotif(notifs) {
            if (!notifs || notifs.length === 0) {
                notifListWrap.innerHTML = '<div class="notif-empty">Belum ada notifikasi</div>';
                return;
            }
            const icons = { acc: '✅', reject: '❌', pickup: '📖', request: '🕐', reminder: '⏰', return: '✨' };
            const icClass = { acc: 'ic-acc', reject: 'ic-reject', pickup: 'ic-pickup', request: 'ic-request', reminder: 'ic-pickup' };
            notifListWrap.innerHTML = notifs.map(n => {
                const tgl   = new Date(n.created_at);
                const waktu = tgl.toLocaleString('id-ID', { day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit' });
                return `<div class="notif-item ${n.is_read == 0 ? 'unread' : ''}" id="notif-${n.id}" onclick="bacaNotif(${n.id})">
                    <div class="notif-icon-wrap ${icClass[n.type] || ''}">${icons[n.type] || '🔔'}</div>
                    <div class="notif-body">
                        <div class="notif-title">${n.title}</div>
                        <div class="notif-msg">${n.message || ''}</div>
                        <div class="notif-time">${waktu}</div>
                    </div>
                </div>`;
            }).join('');
        }

        function bacaNotif(id) {
            fetch('baca_notif.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'notif_id=' + id
            }).then(() => {
                const el = document.getElementById('notif-' + id);
                if (el) el.classList.remove('unread');
                fetchNotif();
            });
        }

        function tandaiSemuaBaca() {
            fetch('get_notif.php')
                .then(r => r.json())
                .then(data => {
                    data.notifications.forEach(n => {
                        if (n.is_read == 0) bacaNotif(n.id);
                    });
                });
        }

        fetchNotif();
        setInterval(fetchNotif, 10000);

        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        menuToggle.addEventListener('click', () => { sidebar.classList.toggle('active'); overlay.classList.toggle('show'); });
        overlay.addEventListener('click', () => { sidebar.classList.remove('active'); overlay.classList.remove('show'); });
</script>
</body>
</html>