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

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

$sql = "SELECT * FROM books WHERE 1=1";

if (!empty($search)) {
    $sql .= " AND (judul LIKE '%$search%' OR penulis LIKE '%$search%')";
}

if (!empty($kategori)) {
    $sql .= " AND kategori = '$kategori'";
}

$sql .= " ORDER BY id_buku DESC";

$query_buku = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Katalog Buku | Pustakara</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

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
    font-size:1.1rem;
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

/* =========================
   SEARCH + FILTER
========================= */

.search-filter-wrapper{
    display:flex;
    align-items:center;
    gap:10px;
}

.search-box{
    position:relative;
}

.search-box input{
    width:230px;
    height:38px;
    border-radius:20px;
    border:1px solid #ddd;
    padding:0 14px 0 38px;
    outline:none;
    font-size:0.85rem;
    background:white;
}

.search-box i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:#999;
}

.filter-box select{
    height:38px;
    border-radius:20px;
    border:1px solid #ddd;
    padding:0 14px;
    outline:none;
    font-size:0.82rem;
    background:white;
    color:#555;
    cursor:pointer;
}

/* =========================
   PROFILE
========================= */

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

.section-title{
    text-align:center;
    margin-bottom:30px;
    color:#3d2b1f;
    font-size:1.5rem;
    font-weight:700;
}

.book-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(210px,1fr));
    gap:20px;
    align-items:stretch; /* PERBAIKAN: kartu sejajar */
}

.book-card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    transition:0.3s;
    display:flex;           /* PERBAIKAN */
    flex-direction:column;  /* PERBAIKAN */
}

.book-card:hover{
    transform:translateY(-4px);
}

.book-cover{
    width:100%;
    height:270px;
    object-fit:cover;
    flex-shrink:0; /* PERBAIKAN: cover tidak menyusut */
}

.book-info{
    padding:16px;
    display:flex;           /* PERBAIKAN */
    flex-direction:column;  /* PERBAIKAN */
    flex:1;                 /* PERBAIKAN: mengisi sisa ruang */
}

.book-info h4{
    color:#3d2b1f;
    font-size:0.95rem;
    margin-bottom:8px;
    line-height:1.4;
    min-height:2.8em;               /* PERBAIKAN: tinggi judul konsisten */
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

.book-info p{
    font-size:0.8rem;
    color:#777;
    margin-bottom:6px;
}

.book-stock{
    color:#d4a373 !important;
    font-size:0.75rem !important;
    font-weight:600;
}

.action-buttons{
    display:flex;
    flex-direction:column;
    gap:8px;
    margin-top:auto; /* PERBAIKAN: tombol selalu di bawah */
}

.btn-action{
    border:none;
    border-radius:8px;
    padding:10px;
    text-align:center;
    text-decoration:none;
    font-size:0.82rem;
    font-weight:600;
    transition:0.3s;
}

.btn-pinjam{
    background:#3d2b1f;
    color:white;
}

.btn-pinjam:hover{
    background:#2b1c12;
}

.btn-beli{
    background:#f1f1f1;
    color:#3d2b1f;
}

.btn-beli:hover{
    background:#ddd;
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

    .topbar-left{
        gap:8px;
    }

    .topbar h3{
        font-size:0.92rem;
    }

    .topbar-right{
        gap:10px;
    }

    .search-filter-wrapper{
        gap:6px;
    }

    .search-box input{
        width:135px;
        height:34px;
        font-size:0.74rem;
        padding-left:34px;
    }

    .search-box i{
        font-size:0.72rem;
        left:12px;
    }

    .filter-box select{
        width:115px;
        height:34px;
        font-size:0.72rem;
        padding:0 10px;
    }

    .profile-pic{
        width:32px;
        height:32px;
    }

    .content-wrapper{
        padding:14px;
    }

    .book-grid{
        grid-template-columns:repeat(2,1fr);
        gap:14px;
    }

    .book-cover{
        height:220px;
    }

    .book-info{
        padding:12px;
    }

    .book-info h4{
        font-size:0.82rem;
        min-height:2.4em; /* PERBAIKAN responsive */
    }

    .book-info p{
        font-size:0.72rem;
    }

    .btn-action{
        font-size:0.72rem;
        padding:8px;
    }

    .section-title{
        font-size:1.2rem;
    }
}

@media screen and (max-width:480px){

    .topbar{
        padding:0 10px;
    }

    .menu-toggle{
        width:34px;
        height:34px;
        font-size:0.9rem;
    }

    .topbar h3{
        font-size:0.84rem;
        white-space:nowrap;
    }

    .search-filter-wrapper{
        gap:5px;
    }

    .search-box input{
        width:115px;
        height:32px;
        font-size:0.68rem;
    }

    .filter-box select{
        width:95px;
        height:32px;
        font-size:0.68rem;
    }

    .profile-pic{
        width:30px;
        height:30px;
    }

    .book-grid{
        gap:12px;
    }

    .book-cover{
        height:190px;
    }
}

</style>
</head>

<body>

<div class="overlay" id="overlay"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <h2>PUSTAKARA</h2>

    <nav>

        <a href="user_dashboard.php" class="nav-item">
            <i class="fas fa-home"></i> Beranda
        </a>

        <a href="user_katalog.php" class="nav-item active">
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

        <a href="user_profil.php" class="nav-item">
            <i class="fas fa-user"></i> Profil
        </a>

        <a href="logout.php" class="nav-item logout-item">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>

    </nav>

</div>

<!-- MAIN -->
<div class="main-content">

    <div class="topbar">

        <div class="topbar-left">

            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>

            <h3>Katalog Buku</h3>

        </div>

        <div class="topbar-right">

            <form action="" method="GET" class="search-filter-wrapper">

                <div class="search-box">

                    <i class="fas fa-search"></i>

                    <input 
                        type="text"
                        name="search"
                        placeholder="Cari buku favoritmu..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>

                <div class="filter-box">

                    <select name="kategori" onchange="this.form.submit()">

                        <option value="">Kategori</option>

                        <?php
                        $q_kat = mysqli_query($conn, "SELECT DISTINCT kategori FROM books");

                        while($k = mysqli_fetch_array($q_kat)):
                        ?>

                        <option 
                            value="<?= $k['kategori'] ?>"
                            <?= ($kategori == $k['kategori']) ? 'selected' : '' ?>
                        >
                            <?= $k['kategori'] ?>
                        </option>

                        <?php endwhile; ?>

                    </select>

                </div>

            </form>

            <div class="profile-pic" style="width:40px; height:40px; border-radius:50%; overflow:hidden;">
                <img src="<?php echo (!empty($foto_user) && file_exists('uploads/' . $foto_user)) ? 'uploads/' . $foto_user : 'https://ui-avatars.com/api/?name=' . urlencode($username_display) . '&background=3d2b1f&color=fff'; ?>" alt="Profile">
            </div>

        </div>

    </div>

    <div class="content-wrapper">

        <h2 class="section-title">
            Semua Koleksi Buku
        </h2>

        <div class="book-grid">

            <?php while($data = mysqli_fetch_array($query_buku)): ?>

            <div class="book-card">

                <img 
                    src="img/<?php echo $data['cover']; ?>"
                    class="book-cover"
                >

                <div class="book-info">

                    <h4>
                        <?php echo $data['judul']; ?>
                    </h4>

                    <p>
                        <?php echo $data['penulis']; ?>
                    </p>

                    <p class="book-stock">
                        Stok: <?php echo $data['stok']; ?>
                    </p>

                    <div class="action-buttons">

                        <?php if($data['stok'] > 0): ?>

                        <a 
                            href="pinjam_proses.php?id_buku=<?php echo $data['id_buku']; ?>"
                            class="btn-action btn-pinjam"
                            onclick="return confirm('Pinjam buku <?php echo $data['judul']; ?>?')"
                        >
                            Pinjam
                        </a>

                        <?php else: ?>

                        <button 
                            class="btn-action btn-pinjam"
                            style="background:#ccc; cursor:not-allowed;"
                            disabled
                        >
                            Habis
                        </button>

                        <?php endif; ?>

                        <a 
                            href="user_pembelian.php?id=<?php echo $data['id_buku']; ?>"
                            class="btn-action btn-beli"
                        >
                            Beli (Rp <?php echo number_format($data['harga_beli'] ?? 0, 0, ',', '.'); ?>)
                        </a>

                    </div>

                </div>

            </div>

            <?php endwhile; ?>

        </div>

    </div>

</div>

<script>

const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const menuToggle = document.getElementById('menuToggle');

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