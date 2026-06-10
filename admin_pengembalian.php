<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Menggunakan status 'Selesai' untuk riwayat pengembalian
$where = "WHERE p.status = 'Selesai'";
if ($search !== '') {
    $where .= " AND (u.username LIKE '%$search%' OR b.judul LIKE '%$search%')";
}

// Menyesuaikan filter denda dengan kolom 'denda' (bukan denda_akhir jika di database namanya denda)
if ($filter_status === 'denda') {
    $where .= " AND p.denda > 0";
} elseif ($filter_status === 'nodenda') {
    $where .= " AND p.denda = 0";
}

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman p JOIN user u ON p.id_user = u.id JOIN books b ON p.id_buku = b.id_buku $where");
$total_records = mysqli_fetch_assoc($count_q)['total'] ?? 0;
$total_pages = ceil($total_records / $limit);

// Query utama: Menggunakan p.denda dan pengecekan tanggal
$query_pengembalian = mysqli_query($conn, "SELECT p.*, u.username, b.judul, b.cover, b.penulis 
                                          FROM peminjaman p 
                                          JOIN user u ON p.id_user = u.id 
                                          JOIN books b ON p.id_buku = b.id_buku 
                                          $where
                                          ORDER BY p.id_pinjam DESC
                                          LIMIT $limit OFFSET $offset");

$stat_total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM peminjaman p JOIN user u ON p.id_user = u.id JOIN books b ON p.id_buku = b.id_buku $where"))['c'];
$stat_denda    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM peminjaman p JOIN user u ON p.id_user = u.id JOIN books b ON p.id_buku = b.id_buku $where AND p.denda > 0"))['c'];
$stat_nodenda  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM peminjaman p JOIN user u ON p.id_user = u.id JOIN books b ON p.id_buku = b.id_buku $where AND p.denda = 0"))['c'];
$total_denda_q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(p.denda) s FROM peminjaman p JOIN user u ON p.id_user = u.id JOIN books b ON p.id_buku = b.id_buku $where"));
$total_denda_all = (int)($total_denda_q['s'] ?? 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengembalian | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: #fff; border-radius: 16px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border: 1px solid #ede8e3; display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .stat-icon.total   { background: #f0e8df; color: #3d2b1f; }
        .stat-icon.success { background: #dcfce7; color: #166534; }
        .stat-icon.danger  { background: #fee2e2; color: #991b1b; }
        .stat-icon.revenue { background: #dbeafe; color: #1e40af; }
        .stat-info span    { font-size: 11px; color: #9e8e82; display: block; font-weight: 500; text-transform: uppercase; }
        .stat-info strong  { font-size: 20px; font-weight: 700; color: #3d2b1f; }
        .badge-status { padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: bold; text-transform: uppercase; display: inline-block; }
        .badge-denda-paid { background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 999px; font-weight: bold; font-size: 0.8rem; display: inline-block; }
        .selesai { background: #dcfce7; color: #166534; }
        .filter-pills { display: flex; gap: 8px; align-items: center; }
        .pill { padding: 6px 16px; border-radius: 30px; font-size: 12px; font-weight: 600; border: 1.5px solid #d4a373; background: #fff; cursor: pointer; color: #3d2b1f; text-decoration: none; transition: all .2s; }
        .pill:hover, .pill.active { background: #3d2b1f; color: #fff; border-color: #3d2b1f; }
        .pill.d  { border-color: #991b1b; color: #991b1b; }
        .pill.d:hover, .pill.d.active  { background: #991b1b; color: #fff; border-color: #991b1b; }
        .pill.nd { border-color: #166534; color: #166534; }
        .pill.nd:hover, .pill.nd.active { background: #166534; color: #fff; border-color: #166534; }
        .book-cell { display: flex; align-items: center; gap: 12px; }
        .book-mini-cover { width: 36px; height: 50px; border-radius: 6px; background: #3d2b1f; flex-shrink: 0; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .book-mini-cover img { width: 100%; height: 100%; object-fit: cover; }
        .book-title  { font-weight: 600; font-size: 13px; max-width: 200px; color: #3d2b1f; line-height: 1.4; }
        .book-author { font-size: 11px; color: #9e8e82; margin-top: 2px; }
        .table-footer { display: flex; align-items: center; justify-content: space-between; padding: 14px 0 0 0; font-size: 12px; color: #9e8e82; }
        .pagination-box { display: flex; gap: 4px; }
        .page-link { text-decoration: none; padding: 6px 12px; border-radius: 8px; border: 1px solid #ede8e3; background: #fff; color: #3d2b1f; font-weight: 600; font-size: 12px; }
        .page-link.active   { background: #3d2b1f; color: #fff; border-color: #3d2b1f; }
        .page-link.disabled { opacity: 0.4; pointer-events: none; }
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; }
        .modal-content { background: #fff; border-radius: 16px; padding: 28px; width: 460px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); position: relative; }
        .modal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .modal-header h2 { font-size: 16px; font-weight: 700; color: #3d2b1f; margin: 0; }
        .close-modal { font-size: 22px; cursor: pointer; color: #9e8e82; background: none; border: none; }
        .close-modal:hover { color: #3d2b1f; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 11px; font-weight: 700; color: #9e8e82; text-transform: uppercase; margin-bottom: 6px; }
        .form-group input, .form-group select { width: 100%; padding: 10px 14px; border: 1.5px solid #ede8e3; border-radius: 10px; font-size: 13px; font-family: inherit; color: #3d2b1f; outline: none; box-sizing: border-box; background: #fff; }
        .modal-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .modal-alert { background: #fef3c7; border: 1px solid #fde68a; border-radius: 10px; padding: 10px 14px; font-size: 12px; color: #92400e; margin-bottom: 16px; display: flex; gap: 8px; align-items: flex-start; }
        .btn-submit { width: 100%; padding: 12px; background: #3d2b1f; color: #fff; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-batal { width: 100%; padding: 12px; background: #fff; color: #3d2b1f; border: 1.5px solid #ede8e3; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .modal-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 8px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PUSTAKARA</h2>
    <nav>
        <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-th-large"></i> Beranda</a>
        <a href="admin_manajemen_user.php" class="nav-item"><i class="fas fa-users"></i> Manajemen Pengguna</a>
        <a href="admin_manajemen_buku.php" class="nav-item"><i class="fas fa-book"></i> Manajemen Buku</a>
        <a href="admin_peminjaman.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
        <a href="admin_pengembalian.php" class="nav-item active"><i class="fas fa-history"></i> Pengembalian</a>
        <a href="admin_pembelian.php" class="nav-item"><i class="fas fa-shopping-cart"></i> Pembelian</a>
        <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <h3>Riwayat & Laporan Pengembalian</h3>
        <div class="topbar-right">
            <form method="GET" style="margin:0;">
                <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter_status); ?>">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Cari data..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </form>
        </div>
    </div>

    <div class="content-wrapper">
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon total"><i class="fas fa-history"></i></div>
                <div class="stat-info"><span>Total Pengembalian</span><strong><?php echo $stat_total; ?></strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info"><span>Tanpa Denda</span><strong><?php echo $stat_nodenda; ?></strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon danger"><i class="fas fa-exclamation-circle"></i></div>
                <div class="stat-info"><span>Kena Denda</span><strong><?php echo $stat_denda; ?></strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon revenue"><i class="fas fa-wallet"></i></div>
                <div class="stat-info"><span>Total Denda</span><strong>Rp <?php echo number_format($total_denda_all, 0, ',', '.'); ?></strong></div>
            </div>
        </div>

        <div class="table-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
                <strong style="font-size:14px; color:#3d2b1f;">Daftar Riwayat Pengembalian</strong>
                <div class="filter-pills">
                    <a href="?search=<?php echo urlencode($search); ?>" class="pill <?php echo $filter_status === '' ? 'active' : ''; ?>">Semua</a>
                    <a href="?status=nodenda&search=<?php echo urlencode($search); ?>" class="pill nd <?php echo $filter_status === 'nodenda' ? 'active' : ''; ?>">Tanpa Denda</a>
                    <a href="?status=denda&search=<?php echo urlencode($search); ?>" class="pill d <?php echo $filter_status === 'denda' ? 'active' : ''; ?>">Kena Denda</a>
                    <button class="pill" onclick="document.getElementById('modalCetak').style.display='flex'">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <table id="tabelKembali" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Denda Dibayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = $offset + 1;
                if (!$query_pengembalian || mysqli_num_rows($query_pengembalian) == 0):
                ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:40px; color:#9e8e82;">Data tidak ditemukan.</td>
                    </tr>
                <?php
                else:
                    while ($row = mysqli_fetch_assoc($query_pengembalian)):
                        $ada_denda = isset($row['denda']) && $row['denda'] > 0;
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                        <td>
                            <div class="book-cell">
                                <div class="book-mini-cover">
                                    <img src="img/<?php echo htmlspecialchars($row['cover'] ?? 'default.jpg'); ?>" alt="Cover">
                                </div>
                                <div>
                                    <div class="book-title"><?php echo htmlspecialchars($row['judul']); ?></div>
                                    <div class="book-author"><?php echo htmlspecialchars($row['penulis'] ?? '-'); ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= ($row['tanggal_pinjam']) ? date('d/m/Y', strtotime($row['tanggal_pinjam'])) : '-'; ?></td>
                        <td><?= ($row['tanggal_kembali']) ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-'; ?></td>
                        <td>
                            <?php if ($ada_denda): ?>
                                <span class="badge-denda-paid">Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></span>
                            <?php else: ?>
                                Rp 0
                            <?php endif; ?>
                        </td>
                        <td><span class="badge-status selesai">Selesai</span></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>

            <div class="table-footer">
                <span>Menampilkan <?php echo min($offset + 1, $total_records); ?> - <?php echo min($offset + $limit, $total_records); ?> dari <?php echo $total_records; ?> data</span>
                <?php if ($total_pages > 1): ?>
                <div class="pagination-box">
                    <a href="?page=<?php echo ($page-1); ?>&status=<?php echo urlencode($filter_status); ?>&search=<?php echo urlencode($search); ?>" class="page-link <?php echo ($page <= 1) ? 'disabled' : ''; ?>">Kembali</a>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&status=<?php echo urlencode($filter_status); ?>&search=<?php echo urlencode($search); ?>" class="page-link <?php echo ($page === $i) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <a href="?page=<?php echo ($page+1); ?>&status=<?php echo urlencode($filter_status); ?>&search=<?php echo urlencode($search); ?>" class="page-link <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">Lanjut</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalCetak">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-print"></i> Cetak Laporan</h2>
            <span class="close-modal" onclick="document.getElementById('modalCetak').style.display='none'">&times;</span>
        </div>
        <div class="modal-alert"><span>Kosongkan tanggal untuk mencetak semua data.</span></div>
        <div class="form-group">
            <label>Rentang Tanggal</label>
            <div class="modal-grid-2">
                <input type="date" id="modal_tgl_awal">
                <input type="date" id="modal_tgl_akhir">
            </div>
        </div>
        <div class="form-group">
            <label>Filter Status</label>
            <select id="modal_status">
                <option value="">Semua Data</option>
                <option value="nodenda">Tanpa Denda</option>
                <option value="denda">Kena Denda</option>
            </select>
        </div>
        <div class="modal-actions">
            <button class="btn-batal" onclick="document.getElementById('modalCetak').style.display='none'">Batal</button>
            <button class="btn-submit" onclick="lakukanCetak()">Cetak</button>
        </div>
    </div>
</div>

<script>
    function lakukanCetak() {
        const tglAwal = document.getElementById('modal_tgl_awal').value;
        const tglAkhir = document.getElementById('modal_tgl_akhir').value;
        const status = document.getElementById('modal_status').value;
        let url = `cetak_laporan.php?status=${encodeURIComponent(status)}`;
        if (tglAwal && tglAkhir) url += `&tgl_awal=${encodeURIComponent(tglAwal)}&tgl_akhir=${encodeURIComponent(tglAkhir)}`;
        window.open(url, '_blank');
    }
</script>
</body>
</html>