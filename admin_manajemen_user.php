<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

$list_kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
$list_jurusan = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");

if (isset($_POST['bulk_non_aktif']) && !empty($_POST['pilih_id'])) {
    $all_id = $_POST['pilih_id'];
    $sanitized_ids = array_map('intval', $all_id);
    $extract_id = implode(',' , $sanitized_ids);
    
    $query_bulk = mysqli_query($conn, "UPDATE user SET status = 'non-aktif' WHERE id IN($extract_id)");
    
    if ($query_bulk) {
        echo "<script>alert('Pengguna yang dipilih berhasil dinonaktifkan!'); window.location='admin_manajemen_user.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses data.');</script>";
    }
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $current_status = mysqli_real_escape_string($conn, $_GET['status']);
    $new_status = ($current_status == 'aktif') ? 'non-aktif' : 'aktif';
    
    $update_status = mysqli_query($conn, "UPDATE user SET status = '$new_status' WHERE id = '$id'");
    if ($update_status) {
        header("Location: admin_manajemen_user.php?halaman=" . (isset($_GET['halaman']) ? $_GET['halaman'] : 1));
        exit;
    }
}

$limit = 7;
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($page > 1) ? ($page * $limit) - $limit : 0;

$search        = isset($_GET['search'])      ? mysqli_real_escape_string($conn, $_GET['search'])      : '';
$filter_kelas  = isset($_GET['id_kelas'])    ? (int)$_GET['id_kelas']    : 0;
$filter_jurusan= isset($_GET['id_jurusan'])  ? (int)$_GET['id_jurusan']  : 0;
$filter_status = isset($_GET['filter_status']) ? mysqli_real_escape_string($conn, $_GET['filter_status']) : '';

$where = "WHERE role != 'admin'";
if ($search !== '')        $where .= " AND (username LIKE '%$search%' OR email LIKE '%$search%' OR NISN LIKE '%$search%')";
if ($filter_kelas > 0)    $where .= " AND user.id_kelas = $filter_kelas";
if ($filter_jurusan > 0)  $where .= " AND user.id_jurusan = $filter_jurusan";
if ($filter_status !== '') $where .= " AND status = '$filter_status'";

$query_count = "SELECT COUNT(*) AS total FROM user LEFT JOIN kelas ON user.id_kelas = kelas.id_kelas LEFT JOIN jurusan ON user.id_jurusan = jurusan.id_jurusan $where";
$query_str   = "SELECT user.*, kelas.nama_kelas, jurusan.nama_jurusan 
                FROM user 
                LEFT JOIN kelas ON user.id_kelas = kelas.id_kelas 
                LEFT JOIN jurusan ON user.id_jurusan = jurusan.id_jurusan 
                $where
                ORDER BY updated_at DESC LIMIT $offset, $limit";

$result_count = mysqli_query($conn, $query_count);
$total_data   = mysqli_fetch_assoc($result_count)['total'];
$total_pages  = ceil($total_data / $limit);

$start_number = ($total_data > 0) ? $offset + 1 : 0;
$end_number   = min($offset + $limit, $total_data);

$query = mysqli_query($conn, $query_str);

$stat_total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM user WHERE role != 'admin'"))['c'];
$stat_aktif    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM user WHERE role != 'admin' AND status = 'aktif'"))['c'];
$stat_nonaktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM user WHERE role != 'admin' AND status = 'non-aktif'"))['c'];
$stat_baru     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM user WHERE role != 'admin' AND DATE(updated_at) = CURDATE()"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .badge-role { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .role-admin { background: #3d2b1f; color: #fff; }
        .role-user { background: #d4a373; color: #fff; }
        .status-dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
        .status-aktif { background-color: #28a745; }
        .status-non-aktif { background-color: #dc3545; }
        .user-info-cell { display: flex; align-items: center; gap: 12px; }
        .avatar-circle { width: 45px; height: 45px; border-radius: 50% !important; border: 2px solid #e2d2c1; overflow: hidden; display: flex; justify-content: center; align-items: center; flex-shrink: 0; background: #f0f0f0; }
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }

        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: #fff; border-radius: 16px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border: 1px solid #ede8e3; display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .stat-icon.total   { background: #f0e8df; color: #3d2b1f; }
        .stat-icon.success { background: #dcfce7; color: #166534; }
        .stat-icon.danger  { background: #fee2e2; color: #991b1b; }
        .stat-icon.info    { background: #dbeafe; color: #1e40af; }
        .stat-info span    { font-size: 11px; color: #9e8e82; display: block; font-weight: 500; text-transform: uppercase; }
        .stat-info strong  { font-size: 20px; font-weight: 700; color: #3d2b1f; }

        .filter-pills { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .pill { padding: 6px 16px; border-radius: 30px; font-size: 12px; font-weight: 600; border: 1.5px solid #d4a373; background: #fff; cursor: pointer; color: #3d2b1f; text-decoration: none; transition: all .2s; }
        .pill:hover, .pill.active { background: #3d2b1f; color: #fff; border-color: #3d2b1f; }
        .pill.aktif  { border-color: #166534; color: #166534; }
        .pill.aktif:hover, .pill.aktif.active { background: #166534; color: #fff; border-color: #166534; }
        .pill.nonaktif { border-color: #991b1b; color: #991b1b; }
        .pill.nonaktif:hover, .pill.nonaktif.active { background: #991b1b; color: #fff; border-color: #991b1b; }

        .filter-select { padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 600; border: 1.5px solid #d4a373; background: #fff; color: #3d2b1f; cursor: pointer; outline: none; transition: all .2s; }
        .filter-select:focus { border-color: #3d2b1f; }

        .pagination-wrapper { display: flex; justify-content: space-between; align-items: center; margin-top: 30px; padding: 0 10px; }
        .pagination-info { color: #666; font-size: 14px; }
        .pagination-nav { display: flex; gap: 8px; align-items: center; }
        .btn-page { padding: 8px 18px; border: 1px solid #e2d2c1; background: #fff; color: #3d2b1f; border-radius: 8px; text-decoration: none; font-size: 14px; transition: 0.2s; }
        .num-page { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border: 1px solid #e2d2c1; background: #fff; color: #3d2b1f; border-radius: 8px; text-decoration: none; font-size: 14px; }
        .num-page.active { background: #3d2b1f; color: #fff; border-color: #3d2b1f; }
        .btn-page.disabled { color: #ccc; cursor: not-allowed; border-color: #eee; }
        .btn-page:hover:not(.disabled) { background: #fcf9f6; }

        .btn-toggle-aktif { background: #dcfce7; color: #166534; }
        .btn-toggle-non-aktif { background: #fee2e2; color: #991b1b; }
        .btn-icon { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; text-decoration: none; transition: 0.2s; }
        .btn-icon:hover { transform: translateY(-2px); }

        .selection-mode-bar { background: #fff; padding: 15px 30px; margin: 10px 30px 20px 30px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid #eee; }
        .btn-mode { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; color: #475569; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
        .btn-mode.active { background: #3d2b1f; color: #fff; border-color: #3d2b1f; }
        .bulk-actions { display: none; gap: 15px; align-items: center; }
        .btn-non-aktif-bulk { background: #991b1bc8; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .btn-non-aktif-bulk:hover { background: #991b1b; }
        .col-checkbox { display: none; width: 45px; text-align: center; }
        input[type="checkbox"] { cursor: pointer; width: 18px; height: 18px; }

        .modal-content select { width: 100%; height: 42px; border: 1px solid #e2d2c1; border-radius: 10px; padding: 0 10px; margin-top: 5px; outline: none; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>PUSTAKARA</h2>
        <nav>
            <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-th-large"></i> Beranda</a>
            <a href="admin_manajemen_user.php" class="nav-item active"><i class="fas fa-users"></i> Manajemen Pengguna</a>
            <a href="admin_manajemen_buku.php" class="nav-item"><i class="fas fa-book"></i> Manajemen Buku</a>
            <a href="admin_peminjaman.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
            <a href="admin_pengembalian.php" class="nav-item"><i class="fas fa-history"></i> Pengembalian</a>
            <a href="admin_pembelian.php" class="nav-item"><i class="fas fa-shopping-cart"></i> Pembelian</a>
            <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h3>Daftar Pengguna Sistem</h3>
            <div class="topbar-right">
                <button class="btn-add" id="btnBukaModal">+ Tambah Pengguna</button>
                <form action="" method="GET" class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Cari username, email..." value="<?php echo htmlspecialchars($search); ?>">
                </form>
                <div class="avatar-circle" style="width: 35px; height: 35px; border-width: 1px;">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=3d2b1f&color=fff">
                </div>
            </div>
        </div>

        <div class="content-wrapper">

            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon total"><i class="fas fa-users"></i></div>
                    <div class="stat-info"><span>Total Siswa</span><strong><?php echo $stat_total; ?></strong></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success"><i class="fas fa-user-check"></i></div>
                    <div class="stat-info"><span>Siswa Aktif</span><strong><?php echo $stat_aktif; ?></strong></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon danger"><i class="fas fa-user-slash"></i></div>
                    <div class="stat-info"><span>Siswa Non-Aktif</span><strong><?php echo $stat_nonaktif; ?></strong></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon info"><i class="fas fa-user-plus"></i></div>
                    <div class="stat-info"><span>Daftar Hari Ini</span><strong><?php echo $stat_baru; ?></strong></div>
                </div>
            </div>

            <div class="selection-mode-bar">
                <button class="btn-mode" id="btnToggleMode">
                    <i class="fas fa-check-square"></i> Mode Pilih
                </button>
                <div class="bulk-actions" id="bulkActions">
                    <span id="countSelected" style="font-size: 15px; font-weight: 600; color: #3d2b1f; margin-right: 15px;">0 terpilih</span>
                    <button type="submit" form="formBulk" name="bulk_non_aktif" class="btn-non-aktif-bulk" onclick="return confirm('Non-aktifkan semua user yang dipilih?')">
                        <i class="fas fa-user-slash"></i> Non-aktifkan Terpilih
                    </button>
                </div>
            </div>

            <div class="table-card">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
                    <strong style="font-size:14px; color:#3d2b1f;">Daftar Pengguna</strong>
                    <div class="filter-pills">
                        <a href="?search=<?php echo urlencode($search); ?>" class="pill <?php echo ($filter_status === '' && $filter_kelas === 0 && $filter_jurusan === 0) ? 'active' : ''; ?>">Semua</a>
                        <a href="?filter_status=aktif&search=<?php echo urlencode($search); ?>&id_kelas=<?php echo $filter_kelas; ?>&id_jurusan=<?php echo $filter_jurusan; ?>" class="pill aktif <?php echo $filter_status === 'aktif' ? 'active' : ''; ?>">Aktif</a>
                        <a href="?filter_status=non-aktif&search=<?php echo urlencode($search); ?>&id_kelas=<?php echo $filter_kelas; ?>&id_jurusan=<?php echo $filter_jurusan; ?>" class="pill nonaktif <?php echo $filter_status === 'non-aktif' ? 'active' : ''; ?>">Non-Aktif</a>
                        <form method="GET" style="display:flex; gap:8px; align-items:center; margin:0;">
                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                            <input type="hidden" name="filter_status" value="<?php echo htmlspecialchars($filter_status); ?>">
                            <select name="id_kelas" class="filter-select" onchange="this.form.submit()">
                                <option value="0">Semua Kelas</option>
                                <?php mysqli_data_seek($list_kelas, 0); while($k = mysqli_fetch_array($list_kelas)): ?>
                                    <option value="<?= $k['id_kelas'] ?>" <?= ($filter_kelas == $k['id_kelas']) ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kelas']) ?></option>
                                <?php endwhile; ?>
                            </select>
                            <select name="id_jurusan" class="filter-select" onchange="this.form.submit()">
                                <option value="0">Semua Jurusan</option>
                                <?php mysqli_data_seek($list_jurusan, 0); while($j = mysqli_fetch_array($list_jurusan)): ?>
                                    <option value="<?= $j['id_jurusan'] ?>" <?= ($filter_jurusan == $j['id_jurusan']) ? 'selected' : '' ?>><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </form>
                    </div>
                </div>

                <form action="" method="POST" id="formBulk">
                    <table>
                        <thead>
                            <tr>
                                <th class="col-checkbox"><input type="checkbox" id="selectAll"></th>
                                <th>NAMA</th>
                                <th>EMAIL</th>
                                <th>NISN</th>
                                <th>KELAS</th>
                                <th>JURUSAN</th>
                                <th>PERAN</th>
                                <th>STATUS</th>
                                <th width="100px">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($query) > 0) {
                                while ($row = mysqli_fetch_array($query)) { 
                                    if (!empty($row['foto']) && file_exists('uploads/' . $row['foto'])) {
                                        $foto_user = 'uploads/' . $row['foto'];
                                    } else {
                                        $foto_user = 'https://ui-avatars.com/api/?name=' . urlencode($row['username']) . '&background=3d2b1f&color=fff';
                                    }
                            ?>
                            <tr>
                                <td class="col-checkbox">
                                    <input type="checkbox" name="pilih_id[]" value="<?php echo $row['id']; ?>" class="user-checkbox">
                                </td>
                                <td>
                                    <div class="user-info-cell">
                                        <div class="avatar-circle">
                                            <img src="<?php echo $foto_user; ?>" alt="Foto Profil">
                                        </div>
                                        <div>
                                            <strong style="color: #3d2b1f;"><?php echo $row['username']; ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: #666; font-size: 0.9rem;"><?php echo $row['email']; ?></td>
                                <td style="font-family: monospace; font-size: 0.95rem; color: #555;">
                                    <?php echo $row['NISN'] ?: '<span style="color:#ccc;">-</span>'; ?>
                                </td>
                                <td style="color: #555; font-size: 0.9rem;">
                                    <?php echo $row['nama_kelas'] ?: '-'; ?>
                                </td>
                                <td style="color: #555; font-size: 0.9rem;">
                                    <?php echo $row['nama_jurusan'] ?: '-'; ?>
                                </td>
                                <td>
                                    <span class="badge-role <?php echo ($row['role'] == 'admin') ? 'role-admin' : 'role-user'; ?>">
                                        <?php echo ($row['role'] == 'user') ? 'Siswa' : 'Petugas'; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-dot <?php echo ($row['status'] == 'aktif') ? 'status-aktif' : 'status-non-aktif'; ?>"></span>
                                    <?php echo ucfirst($row['status']); ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="admin_edit_user.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-edit-bg" title="Edit Pengguna"><i class="fas fa-user-edit"></i></a>
                                        
                                        <?php if ($row['status'] == 'aktif') : ?>
                                            <a href="?action=toggle&id=<?php echo $row['id']; ?>&status=aktif&halaman=<?php echo $page; ?>" 
                                               class="btn-icon btn-toggle-non-aktif" 
                                               onclick="return confirm('Non-aktifkan Siswa ini?')" 
                                               title="Non-aktifkan"><i class="fas fa-user-slash"></i></a>
                                        <?php else : ?>
                                            <a href="?action=toggle&id=<?php echo $row['id']; ?>&status=non-aktif&halaman=<?php echo $page; ?>" 
                                               class="btn-icon btn-toggle-aktif" 
                                               onclick="return confirm('Aktifkan Siswa ini kembali?')" 
                                               title="Aktifkan"><i class="fas fa-user-check"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                                } 
                            } else {
                                echo "<tr><td colspan='9' style='text-align:center; padding:30px; color:#888;'>Data pengguna tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </form>

                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Menampilkan <?php echo $start_number; ?> sampai <?php echo $end_number; ?> dari <?php echo $total_data; ?> pengguna
                    </div>
                    <div class="pagination-nav">
                        <?php if($page > 1): ?>
                            <a href="?halaman=<?php echo $page - 1; ?>&search=<?php echo $search; ?>&filter_status=<?php echo $filter_status; ?>&id_kelas=<?php echo $filter_kelas; ?>&id_jurusan=<?php echo $filter_jurusan; ?>" class="btn-page">Kembali</a>
                        <?php else: ?>
                            <a href="#" class="btn-page disabled">Kembali</a>
                        <?php endif; ?>

                        <?php for($i=1; $i<=$total_pages; $i++): ?>
                            <a href="?halaman=<?php echo $i; ?>&search=<?php echo $search; ?>&filter_status=<?php echo $filter_status; ?>&id_kelas=<?php echo $filter_kelas; ?>&id_jurusan=<?php echo $filter_jurusan; ?>" class="num-page <?php echo ($page == $i) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if($page < $total_pages): ?>
                            <a href="?halaman=<?php echo $page + 1; ?>&search=<?php echo $search; ?>&filter_status=<?php echo $filter_status; ?>&id_kelas=<?php echo $filter_kelas; ?>&id_jurusan=<?php echo $filter_jurusan; ?>" class="btn-page">Lanjut</a>
                        <?php else: ?>
                            <a href="#" class="btn-page disabled">Lanjut</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalTambah">
        <div class="modal-content" style="width: 500px;">
            <div class="modal-header">
                <h2>Tambah Pengguna Baru</h2>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>
            <form action="proses_tambah_user.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@gmail.com" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>NISN</label>
                        <input type="text" name="NISN" placeholder="NISN" maxlength="10">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="id_kelas" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php 
                            mysqli_data_seek($list_kelas, 0);
                            while($k = mysqli_fetch_array($list_kelas)) { ?>
                                <option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <select name="id_jurusan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php 
                            mysqli_data_seek($list_jurusan, 0);
                            while($j = mysqli_fetch_array($list_jurusan)) { ?>
                                <option value="<?= $j['id_jurusan'] ?>"><?= $j['nama_jurusan'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="user">Siswa (Pengguna)</option>
                        <option value="admin">Petugas (Admin)</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn-submit">Daftarkan Pengguna</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalTambah');
        const btnBuka = document.getElementById('btnBukaModal');
        const btnTutup = document.getElementById('closeModal');
        btnBuka.onclick = () => modal.style.display = "flex";
        btnTutup.onclick = () => modal.style.display = "none";
        window.onclick = (e) => { if (e.target == modal) modal.style.display = "none"; }

        const btnToggleMode = document.getElementById('btnToggleMode');
        const bulkActions = document.getElementById('bulkActions');
        const colCheckboxes = document.querySelectorAll('.col-checkbox');
        const selectAll = document.getElementById('selectAll');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const countText = document.getElementById('countSelected');

        btnToggleMode.addEventListener('click', function() {
            this.classList.toggle('active');
            const isActive = this.classList.contains('active');
            bulkActions.style.display = isActive ? 'flex' : 'none';
            colCheckboxes.forEach(col => col.style.display = isActive ? 'table-cell' : 'none');
            if(!isActive) {
                selectAll.checked = false;
                userCheckboxes.forEach(cb => cb.checked = false);
                updateCounter();
            }
        });

        selectAll.addEventListener('change', function() {
            userCheckboxes.forEach(cb => cb.checked = this.checked);
            updateCounter();
        });

        userCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateCounter);
        });

        function updateCounter() {
            const checked = document.querySelectorAll('.user-checkbox:checked').length;
            countText.innerText = checked + " terpilih";
        }
    </script>
</body>
</html>