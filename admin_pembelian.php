<?php
include 'config.php';
session_start();
$highlight = isset($_GET['highlight']) ? mysqli_real_escape_string($conn, $_GET['highlight']) : '';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'update_status') {
        $id_transaksi = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
        $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
        mysqli_query($conn, "UPDATE transaksi SET status='$status_baru' WHERE id_transaksi='$id_transaksi'");
        echo json_encode(['success' => true]);
        exit;
    }

    if ($_POST['action'] === 'delete') {
        $id_transaksi = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
        mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi='$id_transaksi'");
        echo json_encode(['success' => true]);
        exit;
    }

    if ($_POST['action'] === 'tambah_offline') {
        $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
        $id_user = mysqli_real_escape_string($conn, $_POST['id_user']);
        $total = (int)$_POST['total_harga'];
        $tanggal_input = !empty($_POST['tanggal_transaksi']) ? $_POST['tanggal_transaksi'] . ' ' . date('H:i:s') : date('Y-m-d H:i:s');
        $order_id = 'OFFLINE-' . time() . '-' . $id_user;
        $query_insert = mysqli_query($conn, "INSERT INTO transaksi (id_transaksi, id_user, id_buku, total_harga, status, tanggal, metode_pembayaran) VALUES ('$order_id', '$id_user', '$id_buku', '$total', 'Menunggu', '$tanggal_input', 'Offline')");
        if ($query_insert) {
            $buku_q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT judul FROM books WHERE id_buku='$id_buku'"));
            $judul = $buku_q['judul'] ?? 'Buku Pustakara';
            $api_key_dummy = "API_KEY";
            $payload = json_encode([
                'transaction_details' => ['order_id' => $order_id, 'gross_amount' => $total],
                'item_details' => [['id' => $id_buku, 'price' => $total, 'quantity' => 1, 'name' => substr($judul, 0, 50)]],
                'customer_details' => ['first_name' => 'Pembeli Offline']
            ]);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://app.sandbox.midtrans.com/snap/v1/transactions');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Authorization: Basic ' . base64_encode($server_key . ':')]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
            $result = json_decode($response, true);
            if (isset($result['token'])) {
                echo json_encode(['success' => true, 'snap_token' => $result['token'], 'order_id' => $order_id]);
            } else {
                echo json_encode(['success' => false, 'message' => $result['error_messages'][0] ?? 'Gagal membuat token Midtrans.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan transaksi awal ke database.']);
        }
        exit;
    }

    if ($_POST['action'] === 'konfirmasi_bayar') {
        $id_transaksi = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
        $metode = mysqli_real_escape_string($conn, $_POST['metode']);
        $tx_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_buku, status FROM transaksi WHERE id_transaksi = '$id_transaksi'"));
        if ($tx_data) {
            $id_buku     = $tx_data['id_buku'];
            $status_lama = strtolower($tx_data['status']);
            mysqli_query($conn, "UPDATE transaksi SET status='Berhasil', metode_pembayaran='$metode' WHERE id_transaksi='$id_transaksi'");
            if (!in_array($status_lama, ['berhasil', 'success'])) {
                mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id_buku = '$id_buku'");
            }
        }
        echo json_encode(['success' => true]);
        exit;
    }
}

$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search        = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$tgl_awal      = isset($_GET['tgl_awal'])  ? $_GET['tgl_awal']  : '';
$tgl_akhir     = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

$where = "WHERE 1=1";
if ($filter_status !== '') {
    if (strtolower($filter_status) === 'berhasil') {
        $where .= " AND LOWER(t.status) IN ('berhasil','success','diserahkan')";
    } elseif (strtolower($filter_status) === 'menunggu') {
    $where .= " AND (LOWER(t.status) IN ('pending','menunggu','sudah_bayar') OR t.status IS NULL OR TRIM(t.status) = '')";
    } elseif (strtolower($filter_status) === 'gagal') {
        $where .= " AND LOWER(t.status) IN ('gagal','expire','cancel','dibatalkan')";
    } else {
        $where .= " AND LOWER(t.status) = LOWER('$filter_status')";
    }
}
if ($search !== '')        $where .= " AND (b.judul LIKE '%$search%' OR t.id_transaksi LIKE '%$search%' OR u.username LIKE '%$search%')";
if ($tgl_awal && $tgl_akhir) {
    $where .= " AND DATE(t.tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
    $label_filter = date('d/m/Y', strtotime($tgl_awal)) . " - " . date('d/m/Y', strtotime($tgl_akhir));
} else {
    $label_filter = "Semua Data";
}

$count_query   = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi t LEFT JOIN books b ON t.id_buku = b.id_buku LEFT JOIN user u ON t.id_user = u.id $where");
$count_data    = mysqli_fetch_assoc($count_query);
$total_records = $count_data['total'] ?? 0;

$limit       = 10;
$page        = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset      = ($page - 1) * $limit;
$total_pages = ceil($total_records / $limit);

$query = mysqli_query($conn, "SELECT t.*, b.judul AS judul_buku, b.cover, b.penulis, u.username
                               FROM transaksi t
                               LEFT JOIN books b ON t.id_buku = b.id_buku
                               LEFT JOIN user u ON t.id_user = u.id
                               $where
                               ORDER BY t.tanggal DESC, t.id_transaksi DESC
                               LIMIT $limit OFFSET $offset");

$query_cetak = mysqli_query($conn, "SELECT t.*, b.judul AS judul_buku, b.penulis, u.username FROM transaksi t LEFT JOIN books b ON t.id_buku = b.id_buku LEFT JOIN user u ON t.id_user = u.id $where ORDER BY t.tanggal DESC");
$rows_cetak = [];
$total_pendapatan_cetak = 0;
while ($r = mysqli_fetch_assoc($query_cetak)) {
    if (in_array(strtolower($r['status']), ['berhasil','success'])) {
        $total_pendapatan_cetak += (int)($r['total_harga'] ?? 0);
    }
    $rows_cetak[] = $r;
}

$stat_total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM transaksi"))['c'];
$stat_berhasil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM transaksi WHERE LOWER(status) IN ('berhasil','success')"))['c'];
$stat_menunggu = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) c FROM transaksi 
     WHERE LOWER(status) IN ('pending','menunggu','sudah_bayar')
     OR status IS NULL 
     OR TRIM(status) = ''"))['c'];
$stat_gagal    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM transaksi WHERE LOWER(status) IN ('gagal','expire','cancel','dibatalkan')"))['c'];
$revenue_q     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) s FROM transaksi WHERE LOWER(status) IN ('berhasil','success')"));
$total_revenue = (int)($revenue_q['s'] ?? 0);

$all_books = mysqli_query($conn, "SELECT id_buku, judul, harga_beli FROM books WHERE stok > 0 ORDER BY judul ASC");
$all_users = mysqli_query($conn, "SELECT id, username FROM user ORDER BY username ASC");
$admin_name = $_SESSION['admin'] ?? 'Admin';

function labelStatus($status) {
    if ($status === null || $status === '') return 'Menunggu'; // tambahkan ini
    $s = strtolower($status);

    if (in_array($s, ['berhasil','success','diserahkan']))
        return 'Berhasil';

    if (in_array($s, ['pending','menunggu','sudah_bayar']))
        return 'Menunggu';

    if (in_array($s, ['gagal','expire']))
        return 'Gagal';

    if (in_array($s, ['cancel','dibatalkan']))
        return 'Dibatalkan';

    return ucfirst($status);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pembelian | Pustakara Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .print-header { display:none; text-align:center; margin-bottom:20px; }
        .print-header h2 { margin:0; font-size:16px; }
        .print-header p  { margin:4px 0; font-size:12px; color:#555; }
        .print-header hr { border:1px solid #000; margin:8px 0; }
        .summary-cetak   { display:none; }

        @media print {
            * { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
            .btn-add, .btn-cetak, .action-group, .table-footer, .filter-area { display:none !important; }
            body { margin:0 !important; padding:0 !important; background:white !important; }
            .main-content { margin-left:0 !important; width:100% !important; padding:0 !important; }
            .content-wrapper { padding:0 !important; }
            .table-card { box-shadow:none !important; border:none !important; border-radius:0 !important; }
            .print-header { display:block !important; margin-bottom:16px; }
            .summary-cetak { display:flex !important; margin-bottom:16px; background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:12px 20px; }
            .summary-cetak .s-item { flex:1; font-size:0.85rem; color:#111827; }
            .summary-cetak .s-item strong { display:block; font-size:1rem; color:#78350f; font-weight:700; margin-top:2px; }
            table { width:100% !important; border-collapse:collapse !important; font-size:11px !important; }
            table th, table td { padding:6px 8px !important; font-size:11px !important; border-bottom:1px solid #e5e7eb !important; }
            .badge-berhasil { background:#bbf7d0 !important; color:#065f46 !important; }
            .badge-menunggu { background:#fef3c7 !important; color:#92400e !important; }
            .badge-gagal    { background:#fee2e2 !important; color:#991b1b !important; }
            .book-mini-cover { display:none !important; }
            @page { size:A4 portrait; margin:15mm; }
        }

        .stats-row { display:grid; grid-template-columns:repeat(5,1fr); gap:16px; margin-bottom:20px; }
        .stat-card { background:#fff; border-radius:16px; padding:16px; box-shadow:0 2px 8px rgba(0,0,0,0.06); border:1px solid #ede8e3; display:flex; align-items:center; gap:14px; }
        .stat-icon { width:46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
        .stat-icon.total   { background:#f0e8df; color:#3d2b1f; }
        .stat-icon.success { background:#dcfce7; color:#166534; }
        .stat-icon.pending { background:#fef3c7; color:#92400e; }
        .stat-icon.danger  { background:#fee2e2; color:#991b1b; }
        .stat-icon.revenue { background:#dbeafe; color:#1e40af; }
        .stat-info span   { font-size:11px; color:#9e8e82; display:block; font-weight:500; text-transform:uppercase; }
        .stat-info strong { font-size:20px; font-weight:700; color:#3d2b1f; }
        .stat-info.sm strong { font-size:15px; }

        .filter-area { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
        .filter-area strong { font-size:14px; color:#3d2b1f; }
        .filter-pills { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
        .pill { padding:6px 16px; border-radius:30px; font-size:12px; font-weight:600; border:1.5px solid #d4a373; background:#fff; cursor:pointer; color:#3d2b1f; text-decoration:none; transition:all .2s; font-family:inherit; }
        .pill:hover, .pill.active { background:#3d2b1f; color:#fff; border-color:#3d2b1f; }
        .pill.s { border-color:#166534; color:#166534; }
        .pill.s:hover, .pill.s.active { background:#166534; color:#fff; border-color:#166534; }
        .pill.w { border-color:#92400e; color:#92400e; }
        .pill.w:hover, .pill.w.active { background:#92400e; color:#fff; border-color:#92400e; }
        .pill.d { border-color:#991b1b; color:#991b1b; }
        .pill.d:hover, .pill.d.active { background:#991b1b; color:#fff; border-color:#991b1b; }

        .btn-cetak { padding:6px 16px; border-radius:30px; font-size:12px; font-weight:600; border:1.5px solid #d4a373; background:#fff; cursor:pointer; color:#3d2b1f; font-family:inherit; transition:all .2s; display:inline-flex; align-items:center; gap:6px; }
        .btn-cetak:hover { background:#3d2b1f; color:#fff; border-color:#3d2b1f; }

        .book-cell { display:flex; align-items:center; gap:12px; }
        .book-mini-cover { width:36px; height:50px; border-radius:6px; background:#3d2b1f; flex-shrink:0; display:flex; align-items:center; justify-content:center; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
        .book-mini-cover img { width:100%; height:100%; object-fit:cover; }
        .book-mini-cover i   { font-size:14px; color:#d4a373; }
        .book-title  { font-weight:600; font-size:13px; max-width:180px; color:#3d2b1f; line-height:1.4; }
        .book-author { font-size:11px; color:#9e8e82; margin-top:2px; }

        .id-cell { font-family:monospace; font-size:11px; font-weight:600; color:#6b5a4e; background:#f4efe9; padding:4px 10px; border-radius:20px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; display:inline-block; max-width:150px; }
        .price-cell { font-weight:700; color:#3d2b1f; white-space:nowrap; }

        .badge-status     { padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; display:inline-block; white-space:nowrap; text-transform:uppercase; }
        .badge-berhasil   { background:#dcfce7; color:#166534; }
        .badge-menunggu   { background:#fef3c7; color:#92400e; }
        .badge-gagal      { background:#fee2e2; color:#991b1b; }
        .badge-dibatalkan { background:#f3f4f6; color:#6b7280; }
        .badge-offline    { background:#dbeafe; color:#1e40af; font-size:9px; padding:2px 8px; border-radius:20px; font-weight:800; }

        .method-tag { background:#f0e8df; color:#5c3d2e; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; }

        .action-group { display:flex; gap:6px; align-items:center; justify-content:center; }
        
        .btn-action {
            width: 34px; height: 34px;
            border-radius: 8px;  
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s;
            border: none;
            font-family: inherit;
            padding: 0;
        }
        .btn-view  { background:#e8edf9; color:#1e40af !important; border:1px solid #c7d4f5; }
        .btn-view:hover  { background:#1e40af !important; color:#fff !important; border-color:#1e40af !important; box-shadow:0 4px 12px rgba(30,64,175,0.25) !important; transform:scale(1.1); }
        .btn-serah { background:#e4f4ec; color:#166534 !important; border:1px solid #bbdeca; }
        .btn-serah:hover { background:#166534 !important; color:#fff !important; border-color:#166534 !important; box-shadow:0 4px 12px rgba(22,101,52,0.25) !important; transform:scale(1.1); }

        .empty-state   { text-align:center; padding:60px 20px; color:#9e8e82; }
        .empty-state i { font-size:42px; margin-bottom:14px; opacity:.4; display:block; color:#d4a373; }
        .empty-state p { font-size:13px; font-weight:500; }

        .table-footer { display:flex; align-items:center; justify-content:space-between; padding:14px 0 0 0; font-size:12px; color:#9e8e82; }
        .pagination-box { display:flex; gap:4px; }
        .page-link {
            text-decoration:none; padding:8px 14px;
            border-radius:8px; border:1px solid #e2d2c1;
            background:#fff; color:#3d2b1f;
            font-weight:600; font-size:12px;
            transition: all 0.2s;
        }
        .page-link:hover:not(.active):not(.disabled) { background:#fcf9f6; border-color:#d4a373; transform:translateY(-2px); }
        .page-link.active   { background:#3d2b1f; color:#fff; border-color:#3d2b1f; }
        .page-link.disabled { opacity:.4; pointer-events:none; }

        .modal-overlay { display:none; position:fixed; z-index:9999; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; }
        .modal-content { background:#fff; border-radius:16px; padding:28px; width:460px; max-width:90vw; box-shadow:0 20px 50px rgba(0,0,0,0.15); position:relative; }
        .modal-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
        .modal-header h2 { font-size:16px; font-weight:700; color:#3d2b1f; margin:0; }
        .close-modal { font-size:22px; cursor:pointer; color:#9e8e82; background:none; border:none; }
        .close-modal:hover { color:#3d2b1f; }

        .form-group { margin-bottom:16px; }
        .form-group label { display:block; font-size:11px; font-weight:700; color:#9e8e82; text-transform:uppercase; margin-bottom:6px; }
        .form-group select,
        .form-group input[type="date"] { width:100%; padding:10px 14px; border:1.5px solid #ede8e3; border-radius:10px; font-size:13px; font-family:inherit; color:#3d2b1f; outline:none; box-sizing:border-box; background:#fff; }
        .form-group select:focus,
        .form-group input:focus { border-color:#d4a373; }

        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }

        .harga-preview { background:#faf7f4; border:1.5px solid #ede8e3; border-radius:10px; padding:12px 14px; font-size:15px; font-weight:700; color:#3d2b1f; margin-bottom:18px; display:flex; align-items:center; gap:6px; }
        .btn-submit { width:100%; padding:12px; background:#3d2b1f; color:#fff; border:none; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer; font-family:inherit; display:flex; align-items:center; justify-content:center; gap:8px; }
        .btn-submit:hover { background:#261b13; }
        .btn-submit.green { background:#166534; }
        .btn-submit.green:hover { background:#14532d; }

        .modal-cetak-actions { display:flex; gap:12px; margin-top:20px; }
        .btn-modal-cetak { flex:1; padding:11px; background:#3d2b1f; color:#fff; border:none; border-radius:10px; font-weight:700; font-size:13px; cursor:pointer; font-family:inherit; display:flex; align-items:center; justify-content:center; gap:8px; }
        .btn-modal-cetak:hover { background:#261b13; }
        .btn-modal-batal { flex:1; padding:11px; background:#fff; color:#3d2b1f; border:1.5px solid #ede8e3; border-radius:10px; font-weight:600; font-size:13px; cursor:pointer; font-family:inherit; }
        .btn-modal-batal:hover { background:#faf9f7; border-color:#3d2b1f; }

        .receipt-wrap   { width:380px; }
        .receipt-header { text-align:center; border-bottom:2px dashed #ede8e3; padding-bottom:16px; margin-bottom:16px; }
        .receipt-logo   { font-size:18px; font-weight:800; letter-spacing:2px; color:#3d2b1f; }
        .receipt-grid   { display:grid; grid-template-columns:120px 1fr; gap:10px; font-size:12.5px; margin-bottom:16px; }
        .receipt-grid .lbl { color:#9e8e82; font-weight:500; }
        .receipt-grid .val { font-weight:600; text-align:right; color:#3d2b1f; }
        .receipt-book   { background:#f8f5f2; border-radius:12px; padding:14px; margin-bottom:16px; border:1px solid #ede8e3; }
        .receipt-total  { display:flex; justify-content:space-between; border-top:2px dashed #ede8e3; padding-top:14px; font-weight:800; font-size:15px; margin-bottom:16px; color:#3d2b1f; }
        .receipt-footer { text-align:center; font-size:11px; color:#9e8e82; line-height:1.6; border-top:1px solid #ede8e3; padding-top:12px; }
    </style>
</head>
<body>

<div class="print-header">
    <h2>PUSTAKARA - Laporan Pembelian Buku</h2>
    <p>Periode: <?php echo $label_filter; ?></p>
    <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?></p>
    <hr>
</div>

<div class="sidebar">
    <h2>PUSTAKARA</h2>
    <nav>
        <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-th-large"></i> Beranda</a>
        <a href="admin_manajemen_user.php" class="nav-item"><i class="fas fa-users"></i> Manajemen Pengguna</a>
        <a href="admin_manajemen_buku.php" class="nav-item"><i class="fas fa-book"></i> Manajemen Buku</a>
        <a href="admin_peminjaman.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
        <a href="admin_pengembalian.php" class="nav-item"><i class="fas fa-history"></i> Pengembalian</a>
        <a href="admin_pembelian.php" class="nav-item active"><i class="fas fa-shopping-cart"></i> Pembelian</a>
        <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">

    <div class="topbar">
        <h3>Manajemen Pembelian Buku</h3>
        <div class="topbar-right">
            <button class="btn-add" onclick="openModal('modalOffline')">
                <i class="fas fa-plus"></i> Tambah Offline
            </button>
            <form method="GET" style="margin:0;">
                <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter_status); ?>">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Cari data..."
                           value="<?php echo htmlspecialchars($search); ?>"
                           onkeydown="if(event.key==='Enter')this.closest('form').submit()">
                </div>
            </form>
        </div>
    </div>

    <div class="content-wrapper">

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon total"><i class="fas fa-receipt"></i></div>
                <div class="stat-info"><span>Total Transaksi</span><strong><?php echo $stat_total; ?></strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info"><span>Berhasil</span><strong><?php echo $stat_berhasil; ?></strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
                <div class="stat-info"><span>Menunggu</span><strong><?php echo $stat_menunggu; ?></strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon danger"><i class="fas fa-times-circle"></i></div>
                <div class="stat-info"><span>Gagal / Batal</span><strong><?php echo $stat_gagal; ?></strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon revenue"><i class="fas fa-wallet"></i></div>
                <div class="stat-info sm"><span>Total Pendapatan</span><strong>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></strong></div>
            </div>
        </div>

        <div class="table-card">

            <div class="filter-area">
                <strong><i class="" style="margin-right:6px;"></i>Daftar Transaksi Pembelian</strong>
                <div class="filter-pills">
                    <a href="?search=<?php echo urlencode($search); ?>" class="pill <?php echo $filter_status==='' ? 'active':''; ?>">Semua</a>
                    <a href="?status=berhasil&search=<?php echo urlencode($search); ?>" class="pill s <?php echo strtolower($filter_status)==='berhasil'?'active':''; ?>">Berhasil</a>
                    <a href="?status=menunggu&search=<?php echo urlencode($search); ?>" class="pill w <?php echo strtolower($filter_status)==='menunggu'?'active':''; ?>">Menunggu</a>
                    <a href="?status=gagal&search=<?php echo urlencode($search); ?>" class="pill d <?php echo strtolower($filter_status)==='gagal'?'active':''; ?>">Gagal</a>
                    <button class="btn-cetak" onclick="document.getElementById('modalCetakPembelian').style.display='flex'">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <div class="summary-cetak">
                <div class="s-item">Periode<strong><?php echo $label_filter; ?></strong></div>
                <div class="s-item">Total Transaksi<strong><?php echo count($rows_cetak); ?> transaksi</strong></div>
                <div class="s-item">Total Berhasil<strong><?php echo $stat_berhasil; ?> transaksi</strong></div>
                <div class="s-item">Total Pendapatan<strong>Rp <?php echo number_format($total_pendapatan_cetak, 0, ',', '.'); ?></strong></div>
            </div>

            <table width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Pembeli</th>
                        <th>Buku</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = $offset + 1;
                if (!$query || mysqli_num_rows($query) == 0):
                ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Belum ada data transaksi yang sesuai filter.</p>
                            </div>
                        </td>
                    </tr>
                <?php
                else:
                    while ($row = mysqli_fetch_assoc($query)):
                        $status_raw   = $row['status'] ?? '';
                        $status_label = labelStatus($status_raw);
                        $status_lower = strtolower($status_raw);
                        
                        
                        $badge_class = 'badge-dibatalkan';

                                if (in_array($status_lower, ['berhasil','success','diserahkan']))
    $badge_class = 'badge-berhasil';

elseif (in_array($status_lower, ['pending','menunggu','sudah_bayar']) || $status_lower === '' || $status_raw === null)
    $badge_class = 'badge-menunggu';

elseif (in_array($status_lower, ['gagal','expire']))
    $badge_class = 'badge-gagal';

                        $cover_file = $row['cover'] ?? '';
                        $cover_path = '';
                        foreach (['img/', 'assets/', 'upload/'] as $dir) {
                            if (!empty($cover_file) && file_exists($dir . $cover_file)) { $cover_path = $dir . $cover_file; break; }
                        }

                        $total_fmt   = 'Rp ' . number_format((int)($row['total_harga'] ?? 0), 0, ',', '.');
                        $metode      = $row['metode_pembayaran'] ?? '-';
                        $tanggal     = isset($row['tanggal']) ? date('d/m/Y', strtotime($row['tanggal'])) : '-';
                        $jam         = isset($row['tanggal']) ? date('H:i', strtotime($row['tanggal'])) : '';
                        $is_offline  = (stripos($row['id_transaksi'], 'OFFLINE') !== false);
                        $is_menunggu = !in_array($status_lower, ['berhasil', 'success', 'diserahkan', 'gagal', 'expire', 'cancel', 'dibatalkan']);
                ?>
                        <tr id="row-<?php echo htmlspecialchars($row['id_transaksi']); ?>"
    class="<?php echo ($highlight === $row['id_transaksi']) ? 'highlight-beli' : ''; ?>">
    <td style="color:#9e8e82;font-size:12px;"><?php echo $no++; ?></td>
                        <td>
                            <div class="id-cell" title="<?php echo htmlspecialchars($row['id_transaksi']); ?>">
                                <?php echo htmlspecialchars($row['id_transaksi']); ?>
                            </div>
                            <?php if ($is_offline): ?>
                                <br><span class="badge-status badge-offline" style="margin-top:4px;">KASIR OFFLINE</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['username'] ?? 'Pelanggan'); ?></strong></td>
                        <td>
                            <div class="book-cell">
                                <div class="book-mini-cover">
                                    <?php if ($cover_path): ?>
                                        <img src="<?php echo htmlspecialchars($cover_path); ?>" alt="">
                                    <?php else: ?>
                                        <i class="fas fa-book"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="book-title"><?php echo htmlspecialchars($row['judul_buku'] ?? 'Buku Terhapus'); ?></div>
                                    <div class="book-author"><?php echo htmlspecialchars($row['penulis'] ?? '-'); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size:12.5px;font-weight:500;"><?php echo $tanggal; ?></div>
                            <span style="color:#9e8e82;font-size:11px;"><?php echo $jam; ?> WIB</span>
                        </td>
                        <td><span class="method-tag"><?php echo htmlspecialchars($metode); ?></span></td>
                        <td class="price-cell"><?php echo $total_fmt; ?></td>
                        <td><span class="badge-status <?php echo $badge_class; ?>"><?php echo $status_label; ?></span></td>
                        <td>
                            <div class="action-group">
                                <button class="btn-action btn-view" title="Lihat Struk"
                                    onclick="openReceipt(
                                        '<?php echo addslashes($row['id_transaksi']); ?>',
                                        '<?php echo addslashes($row['judul_buku'] ?? '-'); ?>',
                                        '<?php echo addslashes($row['penulis'] ?? '-'); ?>',
                                        '<?php echo $tanggal.' '.$jam; ?>',
                                        '<?php echo addslashes($metode); ?>',
                                        '<?php echo $total_fmt; ?>',
                                        '<?php echo $status_label; ?>'
                                    )">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if ($is_menunggu): ?>
                                    <button class="btn-action btn-serah" title="Serahkan Buku"
                                        onclick="openKonfirmasiPenyerahan(
                                            '<?php echo addslashes($row['id_transaksi']); ?>',
                                            '<?php echo addslashes($row['judul_buku'] ?? '-'); ?>',
                                            '<?php echo addslashes($metode); ?>'
                                        )">
                                        <i class="fas fa-check"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php
                    endwhile;
                endif;
                ?>
                </tbody>
            </table>

            <div class="table-footer">
                <span>Menampilkan <?php echo min($offset+1,$total_records); ?> sampai <?php echo min($offset+$limit,$total_records); ?> dari <?php echo $total_records; ?> data</span>
                <?php if ($total_pages > 1): ?>
                <div class="pagination-box">
                    <a href="?page=<?php echo ($page-1); ?>&status=<?php echo urlencode($filter_status); ?>&search=<?php echo urlencode($search); ?>"
                       class="page-link <?php echo ($page<=1)?'disabled':''; ?>">Kembali</a>
                    <?php for ($i=1;$i<=$total_pages;$i++): ?>
                        <a href="?page=<?php echo $i; ?>&status=<?php echo urlencode($filter_status); ?>&search=<?php echo urlencode($search); ?>"
                           class="page-link <?php echo ($page===$i)?'active':''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <a href="?page=<?php echo ($page+1); ?>&status=<?php echo urlencode($filter_status); ?>&search=<?php echo urlencode($search); ?>"
                       class="page-link <?php echo ($page>=$total_pages)?'disabled':''; ?>">Lanjut</a>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<div class="modal-overlay" id="modalOffline" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-store" style="margin-right:8px;color:#d4a373;"></i>Input Pembelian Offline</h2>
            <span class="close-modal" onclick="closeModal('modalOffline')">&times;</span>
        </div>
        <div class="form-group">
            <label>Pengguna / Pembeli</label>
            <select id="off_user">
                <option value="">-- Pilih Pengguna --</option>
                <?php if ($all_users) { mysqli_data_seek($all_users,0); while ($u=mysqli_fetch_assoc($all_users)): ?>
                    <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['username']); ?></option>
                <?php endwhile; } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Buku</label>
            <select id="off_buku" onchange="updateHarga(this)">
                <option value="">-- Pilih Buku --</option>
                <?php if ($all_books) { mysqli_data_seek($all_books,0); while ($b=mysqli_fetch_assoc($all_books)):
                    $harga_buku = (int)($b['harga_beli'] ?? 85000);
                    if ($harga_buku==0) $harga_buku=85000;
                ?>
                    <option value="<?php echo $b['id_buku']; ?>" data-harga="<?php echo $harga_buku; ?>">
                        <?php echo htmlspecialchars($b['judul']); ?>
                    </option>
                <?php endwhile; } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Total Harga</label>
            <div class="harga-preview" id="harga_preview">
                <i class="fas fa-tag" style="color:#9e8e82;font-size:13px;"></i> Pilih buku terlebih dahulu...
            </div>
            <input type="hidden" id="off_total" value="0">
        </div>
        <div class="form-group">
            <label>Tanggal Transaksi</label>
            <input type="date" id="off_tanggal" value="<?php echo date('Y-m-d'); ?>">
        </div>
        <button class="btn-submit" id="btnSubmitOffline" onclick="submitOffline()">
            <i class="fas fa-shopping-bag"></i> Buat Token & Bayar via Midtrans
        </button>
    </div>
</div>

<div class="modal-overlay" id="modalSerahkanBuku" style="display:none;">
    <div class="modal-content" style="text-align:center;">
        <span class="close-modal" onclick="closeModal('modalSerahkanBuku')" style="position:absolute;right:20px;top:16px;">&times;</span>
        <div style="margin-bottom:14px;">
            <i class="fas fa-hand-holding-heart" style="color:#166534;font-size:32px;background:#dcfce7;padding:16px;border-radius:50%;"></i>
        </div>
        <h3 style="font-size:16px;margin-bottom:8px;font-weight:700;color:#3d2b1f;">Konfirmasi Penyerahan Buku</h3>
        <p style="font-size:13px;color:#9e8e82;margin-bottom:24px;line-height:1.6;">
            Serahkan buku <strong id="konf_judul_buku" style="color:#3d2b1f;"></strong>? Status akan jadi <strong>Berhasil</strong> dan stok berkurang.
        </p>
        <input type="hidden" id="konf_id_transaksi">
        <input type="hidden" id="konf_metode">
        <button class="btn-submit green" onclick="prosesSerahkanBuku()">
            <i class="fas fa-check"></i> Ya, Serahkan & Selesaikan
        </button>
    </div>
</div>

<div class="modal-overlay" id="modalReceipt" style="display:none;">
    <div class="modal-content receipt-wrap">
        <span class="close-modal" onclick="closeModal('modalReceipt')" style="position:absolute;right:20px;top:16px;">&times;</span>
        <div class="receipt-header">
            <div class="receipt-logo">PUSTAKARA</div>
            <p style="font-size:11px;color:#9e8e82;margin-top:4px;">Struk Pembelian Buku</p>
        </div>
        <div class="receipt-grid">
            <div class="lbl">ID Transaksi</div><div class="val" id="rec_id"></div>
            <div class="lbl">Tanggal</div><div class="val" id="rec_tgl"></div>
            <div class="lbl">Metode</div><div class="val" id="rec_metode"></div>
            <div class="lbl">Status</div><div class="val" id="rec_status"></div>
        </div>
        <div class="receipt-book">
            <div class="book-title" id="rec_buku_judul" style="max-width:100%;"></div>
            <div class="book-author" id="rec_buku_penulis"></div>
        </div>
        <div class="receipt-total">
            <span>TOTAL BAYAR</span>
            <span id="rec_total"></span>
        </div>
        <div class="receipt-footer">
            <p>Terima kasih telah berbelanja di Pustakara!</p>
            <p style="font-size:10px;margin-top:4px;opacity:0.7;">Simpan struk ini sebagai bukti pembelian yang sah.</p>
        </div>
    </div>
</div>

<!-- MODAL CETAK LAPORAN PEMBELIAN -->
<div class="modal-overlay" id="modalCetakPembelian" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-print" style="margin-right:8px;"></i>Cetak Laporan Pembelian</h2>
            <span class="close-modal" onclick="document.getElementById('modalCetakPembelian').style.display='none'">&times;</span>
        </div>
        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:10px 14px;display:flex;gap:8px;align-items:flex-start;margin-bottom:20px;">
            <i class="fas fa-info-circle" style="color:#d97706;margin-top:2px;"></i>
            <span style="font-size:12px;color:#b45309;">Kosongkan tanggal untuk mencetak seluruh data. Isi tanggal awal dan akhir untuk mencetak data pada rentang waktu tertentu.</span>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Awal</label>
                <input type="date" id="cp_tgl_awal">
            </div>
            <div class="form-group">
                <label>Tanggal Akhir</label>
                <input type="date" id="cp_tgl_akhir">
            </div>
        </div>
        <div class="form-group">
            <label>Filter Status</label>
            <select id="cp_status">
                <option value="">Semua Data</option>
                <option value="berhasil">Hanya Berhasil</option>
                <option value="menunggu">Hanya Menunggu</option>
                <option value="gagal">Hanya Gagal / Expire</option>
                <option value="dibatalkan">Hanya Dibatalkan</option>
            </select>
        </div>
        <div class="modal-cetak-actions">
            <button class="btn-modal-batal" onclick="document.getElementById('modalCetakPembelian').style.display='none'">
                <i class="fas fa-times"></i> Batal
            </button>
            <button class="btn-modal-cetak" onclick="lakukanCetakPembelian()">
                <i class="fas fa-print"></i> Cetak Sekarang
            </button>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="ISI_CLIENT_KEY_DI_SINI"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>
<script>
    function openModal(id)  { document.getElementById(id).style.display = 'flex'; }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }

    document.querySelectorAll('.modal-overlay').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (e.target === this) this.style.display = 'none';
        });
    });

    function lakukanCetakPembelian() {
        const tgl_awal  = document.getElementById('cp_tgl_awal').value;
        const tgl_akhir = document.getElementById('cp_tgl_akhir').value;
        const status    = document.getElementById('cp_status').value;

        if ((tgl_awal && !tgl_akhir) || (!tgl_awal && tgl_akhir)) {
            iziToast.warning({ title: 'Peringatan', message: 'Isi kedua tanggal (awal dan akhir) atau kosongkan keduanya.', position: 'topRight' });
            return;
        }

        let url = `cetak_laporan_pembelian.php?status=${encodeURIComponent(status)}`;
        if (tgl_awal && tgl_akhir) {
            url += `&tgl_awal=${encodeURIComponent(tgl_awal)}&tgl_akhir=${encodeURIComponent(tgl_akhir)}`;
        }
        window.open(url, '_blank');
        document.getElementById('modalCetakPembelian').style.display = 'none';
    }

    function updateHarga(selectElement) {
        const opt     = selectElement.options[selectElement.selectedIndex];
        const harga   = opt.getAttribute('data-harga');
        const preview = document.getElementById('harga_preview');
        const hidden  = document.getElementById('off_total');
        if (harga) {
            const fmt = new Intl.NumberFormat('id-ID', { style:'currency', currency:'IDR', maximumFractionDigits:0 }).format(harga);
            preview.innerHTML = `<i class="fas fa-tag" style="color:#166534;"></i> <span style="color:#166534;font-weight:800;">${fmt}</span>`;
            hidden.value = harga;
        } else {
            preview.innerHTML = `<i class="fas fa-tag" style="color:#9e8e82;font-size:13px;"></i> Pilih buku terlebih dahulu...`;
            hidden.value = 0;
        }
    }

    function submitOffline() {
        const user    = document.getElementById('off_user').value;
        const buku    = document.getElementById('off_buku').value;
        const total   = document.getElementById('off_total').value;
        const tanggal = document.getElementById('off_tanggal').value;
        const btn     = document.getElementById('btnSubmitOffline');
        if (!user || !buku || total == 0) {
            iziToast.warning({ title:'Peringatan', message:'Mohon pilih pengguna dan buku terlebih dahulu.', position:'topRight' });
            return;
        }
        btn.disabled = true;
        let fd = new FormData();
        fd.append('action','tambah_offline');
        fd.append('id_user',user);
        fd.append('id_buku',buku);
        fd.append('total_harga',total);
        fd.append('tanggal_transaksi',tanggal);
        fetch('admin_pembelian.php', { method:'POST', body:fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeModal('modalOffline');
                snap.pay(data.snap_token, {
                    onSuccess: function(result) { selesaikanTransaksi(data.order_id, result.payment_type || 'Midtrans'); },
                    onPending: function() { iziToast.info({ title:'Pembayaran Tertunda', message:'Menunggu konfirmasi.', position:'topRight', timeout:2500, onClosing:()=>location.reload() }); },
                    onError:   function() { iziToast.error({ title:'Gagal', message:'Midtrans menolak pembayaran.', position:'topRight', timeout:2500, onClosing:()=>location.reload() }); },
                    onClose:   function() { iziToast.warning({ title:'Dibatalkan', message:'Jendela pembayaran ditutup.', position:'topRight', timeout:2500, onClosing:()=>location.reload() }); }
                });
            } else {
                iziToast.error({ title:'Error', message:data.message, position:'topRight' });
                btn.disabled = false;
            }
        })
        .catch(() => { iziToast.error({ title:'Koneksi Gagal', message:'Tidak dapat terhubung.', position:'topRight' }); btn.disabled=false; });
    }

    function selesaikanTransaksi(orderId, metode) {
        let fd = new FormData();
        fd.append('action','konfirmasi_bayar');
        fd.append('id_transaksi',orderId);
        fd.append('metode',metode);
        fetch('admin_pembelian.php', { method:'POST', body:fd })
        .then(r=>r.json())
        .then(data => {
            if (data.success) iziToast.success({ title:'Berhasil', message:'Pembayaran dikonfirmasi!', position:'topRight', timeout:2000, onClosing:()=>location.reload() });
        });
    }

    function openKonfirmasiPenyerahan(idTx, judulBuku, metode) {
        document.getElementById('konf_id_transaksi').value   = idTx;
        document.getElementById('konf_judul_buku').innerText = judulBuku;
        document.getElementById('konf_metode').value         = metode;
        openModal('modalSerahkanBuku');
    }

    function prosesSerahkanBuku() {
        const idTx   = document.getElementById('konf_id_transaksi').value;
        const metode = document.getElementById('konf_metode').value;
        let fd = new FormData();
        fd.append('action','konfirmasi_bayar');
        fd.append('id_transaksi',idTx);
        fd.append('metode',(metode==='-'||metode==='Offline')?'Tunai / Offline':metode);
        fetch('admin_pembelian.php', { method:'POST', body:fd })
        .then(r=>r.json())
        .then(data => {
            if (data.success) {
                closeModal('modalSerahkanBuku');
                iziToast.success({ title:'Selesai', message:'Buku diserahkan! Status jadi Berhasil.', position:'topRight', timeout:1500, onClosing:()=>location.reload() });
            }
        });
    }

    function openReceipt(id, judul, penulis, tgl, metode, total, status) {
        document.getElementById('rec_id').innerText           = id;
        document.getElementById('rec_buku_judul').innerText   = judul;
        document.getElementById('rec_buku_penulis').innerText = penulis;
        document.getElementById('rec_tgl').innerText          = tgl;
        document.getElementById('rec_metode').innerText       = metode;
        document.getElementById('rec_total').innerText        = total;
        const statusEl = document.getElementById('rec_status');
        statusEl.innerText = status;
        statusEl.style.color = '#9e8e82';
        if (status==='Berhasil')                        statusEl.style.color='#166534';
        if (status==='Menunggu')                        statusEl.style.color='#92400e';
        if (['Gagal','Dibatalkan'].includes(status))    statusEl.style.color='#991b1b';
        openModal('modalReceipt');
    }

    // Auto buka modal serahkan jika dari notifikasi
const highlightId = '<?php echo addslashes($highlight); ?>';
if (highlightId) {
    const target = document.getElementById('row-' + highlightId);
    if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // Ambil data dari baris tersebut lalu buka modal serahkan
        setTimeout(() => {
            const serahBtn = target.querySelector('.btn-serah');
            if (serahBtn) serahBtn.click(); // otomatis klik tombol serahkan
        }, 800); // delay agar scroll selesai dulu
    }
}
</script>
</body>
</html>