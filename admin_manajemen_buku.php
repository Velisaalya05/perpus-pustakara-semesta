<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_buku'])) {
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis  = mysqli_real_escape_string($conn, $_POST['penulis']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $harga    = (int)$_POST['harga_beli'];
    $stok     = (int)$_POST['stok'];
    $cover    = 'default.jpg';

    if (isset($_FILES['cover']) && $_FILES['cover']['error'] === 0) {
        $ext   = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
        $cover = 'cover_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['cover']['tmp_name'], 'img/' . $cover);
    }

    mysqli_query($conn, "INSERT INTO books (judul, penulis, kategori, penerbit, harga_beli, stok, cover) 
                         VALUES ('$judul','$penulis','$kategori','$penerbit','$harga','$stok','$cover')");
    header("Location: admin_manajemen_buku.php");
    exit;
}

$search = "";
if (isset($_GET['search'])) {
    $search    = mysqli_real_escape_string($conn, $_GET['search']);
    $query_str = "SELECT * FROM books WHERE judul LIKE '%$search%' OR penulis LIKE '%$search%' OR kategori LIKE '%$search%' OR penerbit LIKE '%$search%' ORDER BY updated_at DESC";
} else {
    $query_str = "SELECT * FROM books ORDER BY updated_at DESC";
}
$query = mysqli_query($conn, $query_str);

$kategori_list = [];
$res_kat = mysqli_query($conn, "SELECT DISTINCT kategori FROM books WHERE kategori != '' ORDER BY kategori ASC");
while ($k = mysqli_fetch_assoc($res_kat)) {
    $kategori_list[] = $k['kategori'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .dataTables_wrapper .dataTables_paginate { margin-top: 20px !important; float: right !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { display: inline-block !important; padding: 8px 14px !important; margin-left: 4px !important; border: 1px solid #e2d2c1 !important; border-radius: 8px !important; background: white !important; color: #3d2b1f !important; text-decoration: none !important; cursor: pointer !important; font-size: 0.85rem !important; font-weight: 600 !important; transition: all 0.2s !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #3d2b1f !important; color: white !important; border-color: #3d2b1f !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) { background: #fcf9f6 !important; border-color: #d4a373 !important; transform: translateY(-2px); }

        .table-card { padding: 20px; overflow: hidden; }
        #tabelBuku { width: 100% !important; margin-bottom: 20px !important; border-collapse: collapse; table-layout: fixed; }
        .dataTables_filter { display: none; }
        #tabelBuku th, #tabelBuku td { text-align: left; padding: 15px 5px; vertical-align: middle; word-wrap: break-word; }
        .td-judul    { padding-left: 40px !important; }
        .td-penulis  { padding-left: 0px !important; }
        .td-penerbit { padding-left: 15px !important; }
        .td-harga    { padding-left: 15px !important; }

        .badge-kategori { display: inline-block; padding: 4px 15px; border: 1px solid #e2d2c1; border-radius: 20px; color: #d4a373; font-size: 0.75rem; white-space: nowrap; }

        .modal-overlay { display: none; position: fixed; z-index: 9999; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-content { background: #fff; border-radius: 16px; padding: 28px; width: 520px; max-width: 90vw; box-shadow: 0 20px 50px rgba(0,0,0,0.15); position: relative; max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; }
        .modal-header h2 { font-size: 16px; font-weight: 700; color: #3d2b1f; margin: 0; }
        .close-modal { font-size: 22px; cursor: pointer; color: #9e8e82; background: none; border: none; line-height: 1; }
        .close-modal:hover { color: #3d2b1f; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-group { margin-bottom: 0; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; font-size: 11px; font-weight: 700; color: #9e8e82; text-transform: uppercase; margin-bottom: 6px; }
        .form-group input,
        .form-group select { width: 100%; padding: 10px 14px; border: 1.5px solid #ede8e3; border-radius: 10px; font-size: 13px; font-family: inherit; color: #3d2b1f; outline: none; box-sizing: border-box; background: #fff; }
        .form-group input:focus,
        .form-group select:focus { border-color: #d4a373; }

        .kategori-wrapper { position: relative; }
        .kategori-input-baru { margin-top: 8px; display: none; }

        .btn-submit { width: 100%; padding: 12px; background: #3d2b1f; color: #fff; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; font-family: inherit; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 18px; transition: 0.2s; }
        .btn-submit:hover { background: #261b13; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>PUSTAKARA</h2>
        <nav>
            <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-th-large"></i> Beranda</a>
            <a href="admin_manajemen_user.php" class="nav-item"><i class="fas fa-users"></i> Manajemen Pengguna</a>
            <a href="admin_manajemen_buku.php" class="nav-item active"><i class="fas fa-book"></i> Manajemen Buku</a>
            <a href="admin_peminjaman.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
            <a href="admin_pengembalian.php" class="nav-item"><i class="fas fa-history"></i> Pengembalian</a>
            <a href="admin_pembelian.php" class="nav-item"><i class="fas fa-shopping-cart"></i> Pembelian</a>
            <a href="logout.php" class="nav-item logout-item"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h3>Manajemen Koleksi Buku</h3>
            <div class="topbar-right">
                <button class="btn-add" id="btnBukaModal">+ Tambah Buku</button>
                <form action="" method="GET" class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="customSearch" name="search" placeholder="Cari judul, penulis, kategori..." value="<?php echo htmlspecialchars($search); ?>">
                </form>
                <img src="https://ui-avatars.com/api/?name=Admin&background=3d2b1f&color=fff" style="width:35px; border-radius:50%;">
            </div>
        </div>

        <div class="content-wrapper">
            <div class="table-card">
                <table id="tabelBuku">
                    <thead>
                        <tr>
                            <th width="60px">COVER</th>
                            <th class="td-judul" width="230px">JUDUL</th>
                            <th class="td-penulis" width="120px">PENULIS</th>
                            <th width="120px">KATEGORI</th>
                            <th class="td-penerbit" width="180px">PENERBIT</th>
                            <th class="td-harga" width="130px">HARGA</th>
                            <th width="70px">STOK</th>
                            <th width="90px">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query) > 0) { while ($row = mysqli_fetch_array($query)) { ?>
                        <tr>
                            <td><img src="img/<?php echo $row['cover']; ?>" alt="Cover" style="width:48px;height:68px;object-fit:cover;border-radius:4px;box-shadow:0 2px 5px rgba(0,0,0,0.1);"></td>
                            <td class="td-judul" style="font-weight:600;color:#3d2b1f;font-size:0.9rem;"><?php echo $row['judul']; ?></td>
                            <td class="td-penulis" style="color:#555;font-size:0.9rem;"><?php echo $row['penulis']; ?></td>
                            <td><span class="badge-kategori"><?php echo $row['kategori']; ?></span></td>
                            <td class="td-penerbit" style="color:#555;font-size:0.9rem;"><?php echo $row['penerbit']; ?></td>
                            <td class="td-harga" style="font-weight:bold;color:#3d2b1f;font-size:0.95rem;">Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                            <td style="font-size:0.9rem;"><?php echo $row['stok']; ?> Unit</td>
                            <td>
                                <div class="action-btns">
                                    <a href="admin_edit_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn-icon btn-edit-bg"><i class="fas fa-edit"></i></a>
                                    <a href="proses_hapus.php?id=<?php echo $row['id_buku']; ?>" class="btn-icon btn-delete-bg" onclick="return confirm('Yakin hapus buku ini?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalTambahBuku">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-book" style="margin-right:8px;color:#d4a373;"></i>Tambah Buku Baru</h2>
                <button class="close-modal" id="btnTutupModal">&times;</button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" placeholder="Masukkan judul buku" required>
                    </div>
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" placeholder="Nama penulis" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <div class="kategori-wrapper">
                            <select id="selectKategori" onchange="handleKategori(this)">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori_list as $kat): ?>
                                    <option value="<?php echo htmlspecialchars($kat); ?>"><?php echo htmlspecialchars($kat); ?></option>
                                <?php endforeach; ?>
                                <option value="__lainnya__">+ Tambah Kategori Baru</option>
                            </select>
                            <input type="text" name="kategori" id="inputKategori" placeholder="Tulis kategori baru..." class="kategori-input-baru">
                        </div>
                    </div>
                    <div class="form-group full">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" placeholder="Nama penerbit">
                    </div>
                    <div class="form-group">
                        <label>Harga Beli (Rp)</label>
                        <input type="number" name="harga_beli" placeholder="85000" min="0">
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" placeholder="10" min="0">
                    </div>
                    <div class="form-group full">
                        <label>Cover Buku</label>
                        <input type="file" name="cover" accept="image/*">
                    </div>
                </div>
                <button type="submit" name="tambah_buku" class="btn-submit">
                    <i class="fas fa-plus"></i> Simpan Buku
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#tabelBuku').DataTable({
                "pageLength": 5,
                "lengthChange": false,
                "ordering": false,
                "dom": 'rtip',
                "language": {
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ buku",
                    "paginate": { "next": "Lanjut", "previous": "Kembali" }
                }
            });
            $('#customSearch').on('keyup', function() { table.search(this.value).draw(); });
        });

        const modal    = document.getElementById('modalTambahBuku');
        const btnBuka  = document.getElementById('btnBukaModal');
        const btnTutup = document.getElementById('btnTutupModal');

        btnBuka.addEventListener('click', function() { modal.style.display = 'flex'; });
        btnTutup.addEventListener('click', function() { modal.style.display = 'none'; });
        modal.addEventListener('click', function(e) { if (e.target === modal) modal.style.display = 'none'; });

        function handleKategori(sel) {
            const inputBaru = document.getElementById('inputKategori');
            if (sel.value === '__lainnya__') {
                inputBaru.style.display = 'block';
                inputBaru.required = true;
                inputBaru.value = '';
            } else {
                inputBaru.style.display = 'none';
                inputBaru.required = false;
                inputBaru.value = sel.value;
            }
        }

        document.querySelector('form').addEventListener('submit', function() {
            const sel = document.getElementById('selectKategori');
            const inp = document.getElementById('inputKategori');
            if (sel.value !== '__lainnya__') {
                inp.value = sel.value;
            }
        });
    </script>
</body>
</html>