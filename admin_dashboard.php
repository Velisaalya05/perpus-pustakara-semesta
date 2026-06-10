<?php
session_start();  // ← HARUS PALING ATAS
include 'config.php';
include 'notif_helper.php';

// DEBUG SEMENTARA - hapus setelah fix
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['admin'])){
    header('Location: index.php');
    exit();
}


$id_user = $_SESSION['admin']; 
$username_display = $_SESSION['admin'];

$res_user = mysqli_query($conn, "SELECT COUNT(*) as total FROM user WHERE user_type = 'user'");
$total_user = mysqli_fetch_assoc($res_user)['total'] ?? 0;

$res_books = mysqli_query($conn, "SELECT COUNT(*) as total FROM books");
$total_books = mysqli_fetch_assoc($res_books)['total'] ?? 0;

$res_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Dipinjam'");
$total_pinjam = mysqli_fetch_assoc($res_pinjam)['total'] ?? 0;

$tgl_skrg_str = date('Y-m-d');
$res_telat = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman 
                                 WHERE status = 'Dipinjam' AND tanggal_kembali < '$tgl_skrg_str'");
$total_telat = mysqli_fetch_assoc($res_telat)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        /* ===== NOTIFIKASI ADMIN CSS ===== */
        .bell-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .bell-wrap .badge-notif {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #e74c3c;
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            min-width: 16px;
            height: 16px;
            border-radius: 99px;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #fff;
        }
        .notif-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 320px;
            background: #fff;
            border: 1px solid #e2d2c1;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            z-index: 9999;
            overflow: hidden;
        }
        .notif-dropdown.show { display: block; }
        .notif-header {
            padding: 12px 16px;
            border-bottom: 1px solid #e2d2c1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .notif-header span { font-size: 14px; font-weight: 600; color: #3d2b1f; }
        .notif-header a { font-size: 12px; color: #3d2b1f; text-decoration: none; opacity: 0.7; }
        .notif-list-wrap { max-height: 320px; overflow-y: auto; }
        .notif-item {
            padding: 10px 16px;
            border-bottom: 1px solid #f5ede5;
            cursor: pointer;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            transition: background 0.15s;
        }
        .notif-item:hover { background: #fdf8f4; }
        .notif-item.unread { background: #fdf3ec; }
        .notif-icon-wrap {
    width: 34px; height: 34px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
    background: none;
}
.ic-acc, .ic-reject, .ic-pickup, 
.ic-request, .ic-remind, .ic-return { 
    background: none; 
}
        .notif-body { flex: 1; min-width: 0; }
        .notif-title { font-size: 13px; font-weight: 600; color: #3d2b1f; margin-bottom: 2px; line-height: 1.4; }
       .notif-msg { 
    font-size: 12px; 
    color: #7a6055; 
    line-height: 1.5;
    white-space: normal;
    word-break: break-word;
    overflow: visible;
}
        .notif-time { font-size: 11px; color: #b0998f; margin-top: 3px; }
        .notif-empty { padding: 32px 16px; text-align: center; color: #b0998f; font-size: 13px; }
        /* ===== END NOTIFIKASI ADMIN CSS ===== */
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>PUSTAKARA</h2>
        <nav>
            <a href="admin_dashboard.php" class="nav-item active"><i class="fas fa-th-large"></i> Beranda</a>
            <a href="admin_manajemen_user.php" class="nav-item"><i class="fas fa-users"></i> Manajemen Pengguna</a>
            <a href="admin_manajemen_buku.php" class="nav-item"><i class="fas fa-book"></i> Manajemen Buku</a>
            <a href="admin_peminjaman.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
            <a href="admin_pengembalian.php" class="nav-item"><i class="fas fa-history"></i> Pengembalian</a>
            <a href="admin_pembelian.php" class="nav-item"><i class="fas fa-shopping-cart"></i> Pembelian</a>
            <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h3>Tampilan Sistem</h3>
            <div class="topbar-right">
                <a href="#" class="btn-add">+Tambah Buku</a>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search data...">
                </div>

                <!-- ===== BELL NOTIFIKASI ADMIN ===== -->
                <div class="bell-wrap" id="bellWrap">
                    <i class="far fa-bell" style="font-size:1.2rem; cursor:pointer; color:#3d2b1f;" id="bellBtn"></i>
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
                <!-- ===== END BELL NOTIFIKASI ADMIN ===== -->

                <div class="profile-pic">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $username_display; ?>&background=3d2b1f&color=fff" alt="Profile">
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="greeting-card">
                <h1>Halo, <?php echo $username_display; ?>! 👋</h1>
                <p>Selamat datang kembali di Semesta Literasimu. Mau baca apa hari ini?</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card" style="background: #3d2b1f; border: none;">
                    <div class="stat-icon" style="background: 3d2b1f; color: #fff;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-data">
                        <h2 style="color: #fff;"><?php echo number_format($total_user); ?></h2>
                        <p style="color: rgba(255,255,255,0.8); font-weight: 500;">Total Pengguna</p>
                    </div>
                </div>

                <div class="stat-card" style="background: #d4a373; border: none;">
                    <div class="stat-icon" style="background: #d4a373; color: #fff;">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-data">
                        <h2 style="color: #fff;"><?php echo number_format($total_books); ?></h2>
                        <p style="color: rgba(255,255,255,0.9); font-weight: 500;">Total Buku</p>
                    </div>
                </div>

                <div class="stat-card" style="background: #27ae60; border: none;">
                    <div class="stat-icon" style="background: #27ae60; color: #fff;">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <div class="stat-data">
                        <h2 style="color: #fff;"><?php echo number_format($total_pinjam); ?></h2>
                        <p style="color: rgba(255,255,255,0.9); font-weight: 500;">Peminjaman Aktif</p>
                    </div>
                </div>

                <div class="stat-card" style="background: #c0392b; border: none;">
                    <div class="stat-icon" style="background: #c0392b; color: #fff;">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="stat-data">
                        <h2 style="color: #fff;"><?php echo number_format($total_telat); ?></h2>
                        <p style="color: rgba(255,255,255,0.9); font-weight: 500;">Keterlambatan</p>
                    </div>
                </div>
            </div>

            <div class="table-card">
                <h4 style="margin-bottom: 20px; color:#3d2b1f;">Data Peminjaman Terbaru</h4>
                <table width="100%">
                    <thead>
                        <tr>
                            <th>Nama User</th>
                            <th>Judul Buku</th>
                            <th>Pinjam</th>
                            <th>Tenggat Waktu</th>
                            <th>Denda</th> 
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query_dashboard = mysqli_query($conn, "SELECT p.*, u.username, b.judul 
                                                               FROM peminjaman p 
                                                               JOIN user u ON p.id_user = u.id 
                                                               JOIN books b ON p.id_buku = b.id_buku 
                                                               WHERE p.status = 'Dipinjam' 
                                                               ORDER BY p.id_pinjam DESC LIMIT 5");

                        if(mysqli_num_rows($query_dashboard) > 0) {
                            while ($row = mysqli_fetch_array($query_dashboard)) { 
                                $tgl_deadline = new DateTime($row['tanggal_kembali']);
                                $tgl_skrg_obj = new DateTime();
                                $denda = 0;
                                if ($tgl_skrg_obj > $tgl_deadline) {
                                    $diff = $tgl_skrg_obj->diff($tgl_deadline);
                                    $denda = $diff->days * 1000;
                                }
                        ?>
                        <tr>
                            <td><strong><?php echo $row['username']; ?></strong></td>
                            <td><?php echo $row['judul']; ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_kembali'])); ?></td>
                            <td>
                                <?php if($denda > 0) : ?>
                                    <span style="color: #e74c3c; font-weight: bold;">Rp <?php echo number_format($denda,0,',','.'); ?></span>
                                <?php else : echo "Rp 0"; endif; ?>
                            </td>
                            <td style="white-space: nowrap;">
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <a href="admin_peminjaman.php" style="background-color: #f1c40f; color: #333; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px;">
                                       <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="admin_peminjaman.php?hapus=<?php echo $row['id_pinjam']; ?>&id_buku=<?php echo $row['id_buku']; ?>" 
                                       style="background-color: #e74c3c; color: white; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px;"
                                       onclick="return confirm('Hapus data?')">
                                       <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>Belum ada peminjaman aktif.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalTambah">
        <div class="modal-content" style="width: 550px;">
            <div class="modal-header">
                <h2>Tambah Buku Baru</h2>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>
            
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" placeholder="Masukkan judul buku" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" placeholder="Nama penulis" required>
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" placeholder="Nama penerbit" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="role-selection" style="width: 100%; height: 42px; border: 1px solid #e2d2c1; border-radius: 10px; padding: 0 10px;" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Non-Fiksi">Non-Fiksi</option>
                            <option value="Sains">Sains</option>
                            <option value="Sejarah">Sejarah</option>
                            <option value="Teknologi">Teknologi</option>
                            <option value="Komik">Komik</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Stok Buku</label>
                        <input type="number" name="stok" placeholder="Contoh: 10" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" placeholder="Contoh: 50000" required>
                </div>

                <div class="form-group">
                    <label>Cover Buku</label>
                    <input type="file" name="cover" accept="image/*" required>
                </div>

                <button type="submit" name="submit" class="btn-submit">Simpan ke Katalog</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalTambah');
        const btnAdd = document.querySelector('.btn-add');
        const btnClose = document.getElementById('closeModal');

        btnAdd.addEventListener('click', (e) => {
            e.preventDefault();
            modal.style.display = 'flex';
        });

        btnClose.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if (e.target == modal) {
                modal.style.display = 'none';
            }
        });

        // ===== NOTIFIKASI ADMIN JS =====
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
            fetch('get_notif_admin.php')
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

    const icons = { 
    request:     '📋',
    buy:         '🛒',
    buy_request: '🛒',
    buy_paid:    '📦',
    return:      '📥',
    acc:         '📥',
    reject:      '📥'
};
const icClass = { 
    request:     'ic-request', 
    return:      'ic-pickup', 
    late:        'ic-reject', 
    buy:         'ic-acc',
    buy_request: 'ic-acc',
    buy_paid:    'ic-acc',
    acc:         'ic-acc', 
    reject:      'ic-reject' 
};

const redirectUrl = {
    buy:         'admin_pembelian.php',
    buy_request: 'admin_pembelian.php',
    buy_paid:    'admin_pembelian.php',
    request:     'admin_peminjaman.php',
    return:      'admin_pengembalian.php',
    acc:         'admin_peminjaman.php',
    reject:      'admin_peminjaman.php'
};

    notifListWrap.innerHTML = notifs.map(n => {
        const tgl   = new Date(n.created_at);
        const waktu = tgl.toLocaleString('id-ID', { day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit' });

        const actionBtns = (n.type === 'request' && n.peminjaman_id && n.status_pinjam === 'Pending')
            ? `<div style="display:flex;gap:6px;margin-top:6px;">
                <button onclick="aksiBorrowNotif(event,${n.peminjaman_id},'acc',${n.id})"
                    style="flex:1;padding:4px 0;background:#27ae60;color:#fff;border:none;border-radius:6px;font-size:11px;font-weight:600;cursor:pointer;">
                    ✅ Terima
                </button>
                <button onclick="aksiBorrowNotif(event,${n.peminjaman_id},'reject',${n.id})"
                    style="flex:1;padding:4px 0;background:#e74c3c;color:#fff;border:none;border-radius:6px;font-size:11px;font-weight:600;cursor:pointer;">
                    ❌ Tolak
                </button>
               </div>`
            : '';

        const baseUrl = redirectUrl[n.type] || '#';
const url = (baseUrl !== '#' && n.peminjaman_id) 
    ? `${baseUrl}?highlight=${n.peminjaman_id}` 
    : baseUrl;

        return `<div class="notif-item ${n.is_read == 0 ? 'unread' : ''}" id="notif-${n.id}">
            <div class="notif-icon-wrap ${icClass[n.type] || 'ic-request'}">${icons[n.type] || '🔔'}</div>
            <div class="notif-body" onclick="klikNotif(event, ${n.id}, '${url}')" style="cursor:pointer;">
                <div class="notif-title">${n.title}</div>
                <div class="notif-msg">${n.message || ''}</div>
                <div class="notif-time">${waktu}</div>
                ${actionBtns}
            </div>
        </div>`;
    }).join('');
}

        function bacaNotif(id) {
            fetch('baca_notif_admin.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'notif_id=' + id
            }).then(() => {
                const el = document.getElementById('notif-' + id);
                if (el) el.classList.remove('unread');
                fetchNotif();
            });
        }

        function klikNotif(e, id, url) {
    e.stopPropagation();
    fetch('baca_notif_admin.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'notif_id=' + id
    }).then(() => {
        window.location.href = url;
    });
}

        function tandaiSemuaBaca() {
            fetch('get_notif_admin.php')
                .then(r => r.json())
                .then(data => {
                    data.notifications.forEach(n => {
                        if (n.is_read == 0) bacaNotif(n.id);
                    });
                });
        }

        function aksiBorrowNotif(e, peminjaman_id, aksi, notif_id) {
    e.stopPropagation();
    const label = aksi === 'acc' ? 'menerima' : 'menolak';
    if (!confirm('Yakin ' + label + ' peminjaman ini?')) return;

    fetch('aksi_peminjaman_notif.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `peminjaman_id=${peminjaman_id}&aksi=${aksi}&notif_id=${notif_id}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'ok') {
            alert(data.message);
            fetchNotif(); // refresh notif
        } else {
            alert('Gagal: ' + (data.message || 'Error'));
        }
    });
}

        // Polling tiap 10 detik
        fetchNotif();
        setInterval(fetchNotif, 10000);
        // ===== END NOTIFIKASI ADMIN JS =====
    </script>
</body>
</html>