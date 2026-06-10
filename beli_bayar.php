<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header('Location: login.php'); exit();
}

$id_user     = (int)$_SESSION['id_user'];
$id_transaksi = $_GET['id_transaksi'] ?? '';
$snap_token   = $_GET['token'] ?? '';

if (!$id_transaksi || !$snap_token) {
    header('Location: user_dashboard.php'); exit();
}

// Ambil data dari tabel transaksi
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT t.*, b.judul, b.cover, b.penulis
    FROM transaksi t
    JOIN books b ON t.id_buku = b.id_buku
    WHERE t.id_transaksi = '$id_transaksi' AND t.id_user = $id_user
    LIMIT 1
"));

if (!$data) {
    header('Location: user_dashboard.php'); exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .pay-wrap { max-width:480px; margin:60px auto; background:#fff; border-radius:20px; box-shadow:0 8px 32px rgba(61,43,31,0.12); overflow:hidden; }
        .pay-header { background:#3d2b1f; padding:24px; color:#fff; text-align:center; }
        .pay-header h2 { margin:0 0 4px; font-size:1.2rem; }
        .pay-header p  { margin:0; opacity:0.7; font-size:0.85rem; }
        .pay-body { padding:28px; }
        .buku-row { display:flex; gap:16px; align-items:center; margin-bottom:24px; padding:16px; background:#faf7f4; border-radius:12px; }
        .buku-row img { width:60px; height:80px; object-fit:cover; border-radius:8px; }
        .buku-row h4 { margin:0 0 4px; color:#3d2b1f; font-size:0.95rem; }
        .buku-row p  { margin:0; font-size:0.8rem; color:#888; }
        .harga-row { display:flex; justify-content:space-between; padding:12px 0; border-top:1px solid #f0e8e0; font-size:0.9rem; }
        .harga-row.total { font-weight:700; color:#3d2b1f; font-size:1rem; border-top:2px solid #3d2b1f; margin-top:8px; }
        .btn-bayar { width:100%; padding:14px; background:#3d2b1f; color:#fff; border:none; border-radius:12px; font-size:1rem; font-weight:700; cursor:pointer; margin-top:20px; transition:background 0.2s; }
        .btn-bayar:hover { background:#5c3d2e; }
        .btn-batal { width:100%; padding:10px; background:none; color:#888; border:none; font-size:0.85rem; cursor:pointer; margin-top:8px; }
    </style>
</head>
<body style="background:#f5f0eb;">

<div class="pay-wrap">
    <div class="pay-header">
        <h2>Konfirmasi Pembelian</h2>
        <p>Selesaikan pembayaran untuk mendapatkan buku</p>
    </div>
    <div class="pay-body">
        <div class="buku-row">
            <img src="img/<?php echo htmlspecialchars($data['cover']); ?>" onerror="this.src='https://via.placeholder.com/60x80?text=📚'">
            <div>
                <h4><?php echo htmlspecialchars($data['judul']); ?></h4>
                <p><?php echo htmlspecialchars($data['penulis']); ?></p>
            </div>
        </div>

        <div class="harga-row">
            <span>Harga Buku</span>
            <span>Rp <?php echo number_format($data['total_harga'],0,',','.'); ?></span>
        </div>
        <div class="harga-row">
            <span>Biaya Layanan</span>
            <span>Rp 0</span>
        </div>
        <div class="harga-row total">
            <span>Total Pembayaran</span>
            <span>Rp <?php echo number_format($data['total_harga'],0,',','.'); ?></span>
        </div>

        <button class="btn-bayar" id="btnBayar">
            <i class="fas fa-credit-card"></i> Bayar Sekarang
        </button>
        <button class="btn-batal" onclick="window.location.href='user_dashboard.php'">Batalkan</button>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?php echo "ISI_SERVER_KEY_DI_SINI";; // ← GANTI CLIENT KEY ?>"></script>
<script>
document.getElementById('btnBayar').addEventListener('click', function() {
    snap.pay('<?php echo $snap_token; ?>', {
        onSuccess: function(result) {
            fetch('beli_callback.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id_transaksi=<?php echo urlencode($id_transaksi); ?>&status=success&metode=' + (result.payment_type || 'Midtrans')
            }).then(r => r.json()).then(d => {
                window.location.href = 'user_riwayat_pembelian.php?status=sukses';
            });
        },
        onPending: function(result) {
            window.location.href = 'user_riwayat_pembelian.php?status=pending';
        },
        onError: function(result) {
            alert('Pembayaran gagal. Silakan coba lagi.');
        },
        onClose: function() {}
    });
});
</script>
</body>
</html>