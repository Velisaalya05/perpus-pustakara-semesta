<?php
session_start();
include 'config.php';
include 'notif_helper.php'; // ✅ wajib ada untuk kirimNotifUser()

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

// 1. LOGIKA TAMBAH OFFLINE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $id_user         = (int)$_POST['id_user'];
    $id_buku         = (int)$_POST['id_buku'];
    $tanggal_pinjam  = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $tanggal_kembali = mysqli_real_escape_string($conn, $_POST['tanggal_kembali']);
    
    if ($id_user > 0 && $id_buku > 0) {
        $query = "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                  VALUES ('$id_user', '$id_buku', '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')";
        if (mysqli_query($conn, $query)) {
            mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id_buku = $id_buku");
        }
    }
    header("Location: admin_peminjaman.php");
    exit;
}

// 2. LOGIKA PROSES STATUS (GET)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id_pinjam = (int)$_GET['id'];
    $aksi      = $_GET['aksi'];

    if ($aksi == 'setuju') {
        mysqli_query($conn, "UPDATE peminjaman SET status='Dikonfirmasi' WHERE id_pinjam=$id_pinjam");

    } elseif ($aksi == 'tolak') {
        mysqli_query($conn, "UPDATE peminjaman SET status='Ditolak' WHERE id_pinjam=$id_pinjam");

    } elseif ($aksi == 'serahkan') {
        // Ambil data SEBELUM update
        $d = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id_pinjam, id_user, id_buku FROM peminjaman WHERE id_pinjam=$id_pinjam"));

        if ($d) {
            // Update status & kurangi stok
            mysqli_query($conn, "UPDATE peminjaman SET status='Dipinjam' WHERE id_pinjam=$id_pinjam");
            mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id_buku=" . (int)$d['id_buku']);

            // ✅ Notifikasi serahkan — pakai tabel notifications via notif_helper
            kirimNotifUser($conn, $d['id_user'], 'pickup',
    'Buku Telah Diterima',
    'Buku telah diserahkan oleh admin dan sudah kamu terima. Selamat membaca!',
    $id_pinjam
);
        }
    }

    header("Location: admin_peminjaman.php");
    exit;
}

// 3. LOGIKA KEMBALIKAN (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_kembali'])) {
    $id_pinjam  = (int)$_POST['id_pinjam'];
    $row_pinjam = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT p.*, b.judul FROM peminjaman p JOIN books b ON p.id_buku = b.id_buku WHERE p.id_pinjam = $id_pinjam"));

    if ($row_pinjam) {
        $denda        = 0;
        $tgl_deadline = new DateTime($row_pinjam['tanggal_kembali']);
        $tgl_skrg     = new DateTime();
        if ($tgl_skrg > $tgl_deadline) {
            $denda = $tgl_skrg->diff($tgl_deadline)->days * 1000;
        }

        mysqli_query($conn, "UPDATE peminjaman SET status='Selesai', denda=$denda, tanggal_dikembalikan=NOW() WHERE id_pinjam=$id_pinjam");
        mysqli_query($conn, "UPDATE books SET stok = stok + 1 WHERE id_buku=" . (int)$row_pinjam['id_buku']);

        // ✅ Notifikasi kembali — pakai tabel notifications via notif_helper
        if ($denda > 0) {
            kirimNotifUser($conn, $row_pinjam['id_user'], 'return',
                'Buku Dikembalikan - Ada Denda',
                'Buku "' . $row_pinjam['judul'] . '" telah dikembalikan. Kamu dikenakan denda Rp ' . number_format($denda, 0, ',', '.') . ' karena terlambat.',
                $id_pinjam
            );
        } else {
            kirimNotifUser($conn, $row_pinjam['id_user'], 'return',
                'Buku Berhasil Dikembalikan',
                'Terima kasih! Buku "' . $row_pinjam['judul'] . '" telah berhasil dikembalikan tepat waktu.',
                $id_pinjam
            );
        }
    }

    header("Location: admin_peminjaman.php");
    exit;
}

// 4. LOGIKA EDIT (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_peminjaman'])) {
    $id_pinjam = (int)$_POST['id_pinjam'];
    $id_buku   = (int)$_POST['id_buku'];
    $tgl_p     = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $tgl_k     = mysqli_real_escape_string($conn, $_POST['tanggal_kembali']);
    $stat      = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "UPDATE peminjaman SET id_buku=$id_buku, tanggal_pinjam='$tgl_p', tanggal_kembali='$tgl_k', status='$stat' WHERE id_pinjam=$id_pinjam");
    header("Location: admin_peminjaman.php");
    exit;
}

// ✅ CEK REMINDER H-1 — pakai tabel notifications, anti-duplikat by peminjaman_id + type
$besok = date('Y-m-d', strtotime('+1 day'));
$q_reminder = mysqli_query($conn, "
    SELECT p.id_pinjam, p.id_user, b.judul
    FROM peminjaman p
    JOIN books b ON p.id_buku = b.id_buku
    WHERE p.tanggal_kembali = '$besok'
    AND p.status = 'Dipinjam'
    AND NOT EXISTS (
        SELECT 1 FROM notifications n
        WHERE n.user_id = p.id_user
        AND n.peminjaman_id = p.id_pinjam
        AND n.type = 'reminder'
    )
");
while ($r = mysqli_fetch_assoc($q_reminder)) {
    kirimNotifUser($conn, $r['id_user'], 'reminder',
        'Pengingat Pengembalian Buku',
        'Besok adalah batas pengembalian buku "' . mysqli_real_escape_string($conn, $r['judul']) . '". Kembalikan tepat waktu agar tidak kena denda!',
        $r['id_pinjam']
    );
}

// Query tabel untuk ditampilkan
$query_peminjaman = mysqli_query($conn, "SELECT p.*, u.username, b.judul FROM peminjaman p 
                                        JOIN user u ON p.id_user = u.id 
                                        JOIN books b ON p.id_buku = b.id_buku 
                                        WHERE p.status NOT IN ('Selesai', 'Ditolak') 
                                        ORDER BY p.id_pinjam DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        input[type="date"]::-webkit-calendar-picker-indicator { display: block !important; cursor: pointer; opacity: 1; }
        .table-card { overflow-x: auto; border-radius: 15px; }
        #tabelPinjam { width: 100% !important; border-collapse: collapse; }
        #tabelPinjam th, #tabelPinjam td { padding: 15px 10px; vertical-align: middle; }
        .col-denda { min-width: 130px; font-weight: 700; color: #dc2626; }
        .modal-overlay { display:none; position:fixed; z-index:9999; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; backdrop-filter:blur(3px); }
        .modal-content { background:#fff; border-radius:15px; padding:30px; width:480px; max-width:90vw; position:relative; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .close-x { position:absolute; top:15px; right:20px; background:none; border:none; font-size:24px; cursor:pointer; color:#bbb; }
        .form-group { margin-bottom:15px; }
        .form-group label { display:block; font-size:11px; font-weight:700; color:#9e8e82; text-transform:uppercase; margin-bottom:6px; }
        .form-group input, .form-group select { width:100%; padding:11px 15px; border:1.5px solid #eee; border-radius:10px; font-size:14px; outline:none; box-sizing:border-box; }
        .form-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:15px; }
        .btn-submit-modal { width:100%; padding:13px; background:#3d2b1f; color:white; border:none; border-radius:10px; cursor:pointer; font-weight:700; margin-top:10px; }
        .badge-status { padding:5px 12px; border-radius:20px; font-size:0.7rem; font-weight:700; text-transform:uppercase; }
        .pending { background:#fff7ed; color:#c2410c; }
        .dikonfirmasi { background:#eff6ff; color:#1d4ed8; }
        .dipinjam { background:#f0fdf4; color:#15803d; }
        .btn-action { padding:7px 15px; border-radius:30px; font-size:0.75rem; font-weight:600; display:inline-flex; align-items:center; gap:6px; border:none; cursor:pointer; text-decoration:none; }
        .btn-terima { background: #63c174; color: #0d5728 !important; }
        .btn-tolak { background: #fa2c2c; color: #631212 !important; }
        .btn-serah { background: #f5c685; color: #553100 !important; }
        .btn-kembali { background: #a3c8ef; color: #245dce !important; }
        .btn-edit { background: #e8c35c; color: #854d0e !important; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PUSTAKARA</h2>
    <nav>
        <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-th-large"></i> Beranda</a>
        <a href="admin_manajemen_user.php" class="nav-item"><i class="fas fa-users"></i> Manajemen Pengguna</a>
        <a href="admin_manajemen_buku.php" class="nav-item"><i class="fas fa-book"></i> Manajemen Buku</a>
        <a href="admin_peminjaman.php" class="nav-item active"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
        <a href="admin_pengembalian.php" class="nav-item"><i class="fas fa-history"></i> Pengembalian</a>
        <a href="admin_pembelian.php" class="nav-item"><i class="fas fa-shopping-cart"></i> Pembelian</a>
        <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <h3>Peminjaman Aktif</h3>
        <div class="topbar-right">
            <button class="btn-add" id="btnBukaModal"><i class="fas fa-plus"></i> Tambah Peminjaman</button>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="customSearch" placeholder="Cari data...">
            </div>
        </div>
    </div>

    <div class="content-wrapper">
        <div class="table-card">
            <table id="tabelPinjam">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Status</th>
                        <th>Pinjam</th>
                        <th>Kembali</th>
                        <th class="col-denda">Denda</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_array($query_peminjaman)) { 
                        $denda = 0;
                        if ($row['status'] == 'Dipinjam') {
                            $tgl_deadline = new DateTime($row['tanggal_kembali']);
                            $tgl_skrg = new DateTime();
                            if ($tgl_skrg > $tgl_deadline) { $denda = $tgl_skrg->diff($tgl_deadline)->days * 1000; }
                        }
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><span class="badge-status <?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                        <td class="col-denda"><?= ($denda > 0) ? "Rp ".number_format($denda,0,',','.') : "-" ?></td>
                        <td align="center">
                            <div style="display:flex; gap:8px; justify-content:center;">
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <a href="?aksi=setuju&id=<?= $row['id_pinjam'] ?>" class="btn-action btn-terima"><i class="fas fa-check-circle"></i> Terima</a>
                                    <a href="?aksi=tolak&id=<?= $row['id_pinjam'] ?>" class="btn-action btn-tolak" onclick="return confirm('Tolak?')"><i class="fas fa-times-circle"></i> Tolak</a>
                                <?php elseif ($row['status'] == 'Dikonfirmasi'): ?>
                                    <a href="?aksi=serahkan&id=<?= $row['id_pinjam'] ?>" class="btn-action btn-serah"><i class="fas fa-hand-holding-heart"></i> Serahkan</a>
                                <?php elseif ($row['status'] == 'Dipinjam'): ?>
                                    <form action="" method="POST" style="margin:0;">
                                        <input type="hidden" name="id_pinjam" value="<?= $row['id_pinjam'] ?>">
                                        <button type="submit" name="proses_kembali" class="btn-action btn-kembali" onclick="return confirm('Kembalikan?')"><i class="fas fa-undo"></i> Kembali</button>
                                    </form>
                                    <button class="btn-action btn-edit" onclick="bukaModalEdit(<?= $row['id_pinjam'] ?>, <?= $row['id_user'] ?>, <?= $row['id_buku'] ?>, '<?= $row['tanggal_pinjam'] ?>', '<?= $row['tanggal_kembali'] ?>', '<?= $row['status'] ?>', '<?= htmlspecialchars($row['username']) ?>', '<?= htmlspecialchars($row['judul']) ?>')"><i class="fas fa-edit"></i> Edit</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<datalist id="list_siswa">
    <?php 
    $u = mysqli_query($conn, "SELECT id, username FROM user WHERE role='user' AND status='aktif'");
    while ($user = mysqli_fetch_array($u)) echo "<option data-id='".$user['id']."' value='".$user['username']."'>";
    ?>
</datalist>
<datalist id="list_buku">
    <?php 
    $b = mysqli_query($conn, "SELECT id_buku, judul FROM books WHERE stok > 0");
    while ($buku = mysqli_fetch_array($b)) echo "<option data-id='".$buku['id_buku']."' value='".$buku['judul']."'>";
    ?>
</datalist>

<div class="modal-overlay" id="modalPinjam">
    <div class="modal-content">
        <button class="close-x" onclick="tutupModal('modalPinjam')">&times;</button>
        <h3>Tambah Peminjaman</h3>
        <form action="" method="POST">
            <div class="form-group">
                <label>Cari Siswa</label>
                <input type="text" id="add_siswa_input" placeholder="Nama siswa..." required autocomplete="off">
                <input type="hidden" name="id_user" id="add_id_user">
            </div>
            <div class="form-group">
                <label>Cari Buku</label>
                <input type="text" id="add_buku_input" placeholder="Judul buku..." required autocomplete="off">
                <input type="hidden" name="id_buku" id="add_id_buku">
            </div>
            <div class="form-grid-2">
                <div class="form-group"><label>Tgl Pinjam</label><input type="date" name="tanggal_pinjam" id="tgl_pinjam" required></div>
                <div class="form-group"><label>Tgl Kembali (Otomatis)</label><input type="date" name="tanggal_kembali" id="tgl_kembali" readonly style="background:#f5f5f5; cursor:not-allowed;"></div>
            </div>
            <button type="submit" name="submit" class="btn-submit-modal">Simpan Peminjaman</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalEdit">
    <div class="modal-content">
        <button class="close-x" onclick="tutupModal('modalEdit')">&times;</button>
        <h3>Edit Peminjaman</h3>
        <form action="" method="POST">
            <input type="hidden" name="id_pinjam" id="edit_id_pinjam">
            <div class="form-group">
                <label>Peminjam (Tidak dapat diubah)</label>
                <input type="text" id="edit_nama_display" readonly style="background:#f5f5f5; color:#888; cursor:not-allowed;">
            </div>
            <div class="form-group">
                <label>Ganti Buku</label>
                <input type="text" id="edit_buku_input" placeholder="Judul buku..." required autocomplete="off">
                <input type="hidden" name="id_buku" id="edit_id_buku">
            </div>
            <div class="form-grid-2">
                <div class="form-group"><label>Tgl Pinjam</label><input type="date" name="tanggal_pinjam" id="edit_tgl_pinjam"></div>
                <div class="form-group"><label>Tgl Kembali</label><input type="date" name="tanggal_kembali" id="edit_tgl_kembali" readonly style="background:#f5f5f5; cursor:not-allowed;"></div>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit_status">
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Dikonfirmasi">Dikonfirmasi</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>
            <button type="submit" name="edit_peminjaman" class="btn-submit-modal">Update Data</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script>
    function tutupModal(id) { document.getElementById(id).style.display = 'none'; }
    
    $(document).ready(function(){
        const table = $('#tabelPinjam').DataTable({ "pageLength": 7, "lengthChange": false, "ordering": false, "dom": 'rt<"bottom-wrapper"ip>' });
        $('#customSearch').on('keyup', function() { table.search(this.value).draw(); });
        
        document.getElementById('btnBukaModal').onclick = () => document.getElementById('modalPinjam').style.display = 'flex';

        function hitungTanggalKembali(tglPinjamId, tglKembaliId) {
            const tglP = document.getElementById(tglPinjamId);
            const tglK = document.getElementById(tglKembaliId);
            tglP.addEventListener('change', function() {
                if (this.value) {
                    let d = new Date(this.value);
                    d.setDate(d.getDate() + 3);
                    let month = '' + (d.getMonth() + 1), day = '' + d.getDate(), year = d.getFullYear();
                    if (month.length < 2) month = '0' + month;
                    if (day.length < 2) day = '0' + day;
                    tglK.value = [year, month, day].join('-');
                }
            });
        }

        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tgl_pinjam').value = today;
        let dDefault = new Date();
        dDefault.setDate(dDefault.getDate() + 3);
        let mDef = '' + (dDefault.getMonth() + 1), dDef = '' + dDefault.getDate(), yDef = dDefault.getFullYear();
        if (mDef.length < 2) mDef = '0' + mDef; if (dDef.length < 2) dDef = '0' + dDef;
        document.getElementById('tgl_kembali').value = [yDef, mDef, dDef].join('-');

        hitungTanggalKembali('tgl_pinjam', 'tgl_kembali');
        hitungTanggalKembali('edit_tgl_pinjam', 'edit_tgl_kembali');

        function cleanSearch(inputId, listId, hiddenId) {
            const input = document.getElementById(inputId);
            input.addEventListener('input', function() {
                this.setAttribute('list', this.value.length > 0 ? listId : '');
                const options = document.getElementById(listId).options;
                let foundId = "";
                for (let opt of options) {
                    if (opt.value === this.value) { foundId = opt.getAttribute('data-id'); break; }
                }
                document.getElementById(hiddenId).value = foundId;
            });
        }

        cleanSearch('add_siswa_input', 'list_siswa', 'add_id_user');
        cleanSearch('add_buku_input', 'list_buku', 'add_id_buku');
        cleanSearch('edit_buku_input', 'list_buku', 'edit_id_buku');
    });

    function bukaModalEdit(id, idU, idB, tglP, tglK, stat, nama, buku) {
        document.getElementById('edit_id_pinjam').value = id;
        document.getElementById('edit_nama_display').value = nama;
        document.getElementById('edit_buku_input').value = buku;
        document.getElementById('edit_id_buku').value = idB;
        document.getElementById('edit_tgl_pinjam').value = tglP;
        document.getElementById('edit_tgl_kembali').value = tglK;
        document.getElementById('edit_status').value = stat;
        document.getElementById('modalEdit').style.display = 'flex';
    }
</script>
</body>
</html>