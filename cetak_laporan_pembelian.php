<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

$filter_status  = isset($_GET['status'])    ? $_GET['status']    : '';
$tgl_awal       = isset($_GET['tgl_awal'])  ? $_GET['tgl_awal']  : '';
$tgl_akhir      = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

$where_clauses = ["1=1"];

if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $ta = mysqli_real_escape_string($conn, $tgl_awal);
    $tb = mysqli_real_escape_string($conn, $tgl_akhir);
    $where_clauses[] = "DATE(t.tanggal) BETWEEN '$ta' AND '$tb'";
}

if (!empty($filter_status)) {
    $st = mysqli_real_escape_string($conn, $filter_status);
    $where_clauses[] = "LOWER(t.status) = LOWER('$st')";
}

$where_sql = "WHERE " . implode(" AND ", $where_clauses);

$query = mysqli_query($conn, "SELECT t.*, u.username, b.judul, b.penulis 
                               FROM transaksi t
                               LEFT JOIN user u ON t.id_user = u.id 
                               LEFT JOIN books b ON t.id_buku = b.id_buku 
                               $where_sql
                               ORDER BY t.tanggal DESC");

$total_rows       = 0;
$total_pendapatan = 0;
$stat_berhasil    = 0;
$stat_menunggu    = 0;
$stat_gagal       = 0;
$data_cetak       = [];

if ($query) {
    $total_rows = mysqli_num_rows($query);
    while ($row = mysqli_fetch_assoc($query)) {
        $data_cetak[] = $row;
        $s = strtolower($row['status']);
        if (in_array($s, ['berhasil','success'])) { 
            $stat_berhasil++; 
            $total_pendapatan += (int)($row['total_harga'] ?? 0); 
        } elseif (in_array($s, ['pending','menunggu'])) {
            $stat_menunggu++;
        } elseif (in_array($s, ['gagal','expire','cancel','dibatalkan'])) {
            $stat_gagal++;
        }
    }
}

function tgl_indo($tanggal) {
    if (empty($tanggal)) return '-';
    $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

function labelStatus($status) {
    $s = strtolower($status);
    if (in_array($s, ['berhasil','success']))   return 'Berhasil';
    if (in_array($s, ['pending','menunggu']))    return 'Menunggu';
    if (in_array($s, ['gagal','expire']))        return 'Gagal';
    if (in_array($s, ['cancel','dibatalkan']))   return 'Dibatalkan';
    return ucfirst($status);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pembelian | Pustakara</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #fff; 
            color: #2D2D2D; 
            padding: 24px 28px; 
        }
        .print-container { max-width: 860px; margin: 0 auto; }

        .header-cetak { text-align: center; margin-bottom: 18px; }
        .header-cetak h1 { font-size: 16px; font-weight: 800; color: #000; letter-spacing: 0.3px; }
        .header-cetak .info-periode { font-size: 11.5px; color: #444; margin: 5px 0 2px; }
        .header-cetak .info-dicetak { font-size: 10.5px; color: #888; }
        .garis-pembatas { border-top: 1.5px solid #000; margin: 12px 0 22px; }

        .box-summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border: 1px solid #f3eac2;
            border-radius: 8px;
            background: #fffef7;
            margin-bottom: 22px;
            overflow: hidden;
        }
        .item-summary { padding: 10px 14px; }
        .item-summary .label { font-size: 10px; color: #7c7661; font-weight: 600; margin-bottom: 3px; text-transform: uppercase; }
        .item-summary .value { font-size: 13px; font-weight: 700; color: #332d19; }

        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        thead th {
            text-align: left;
            padding: 8px 10px;
            color: #8c8c8c;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            border-bottom: 1.5px solid #ccc;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        tbody td {
            padding: 9px 10px;
            border-bottom: 1px solid #ebebeb;
            vertical-align: middle;
            line-height: 1.4;
        }
        tbody tr:last-child td { border-bottom: none; }

        .txt-bold   { font-weight: 700; color: #111; }
        .txt-mono   { font-family: monospace; font-size: 10px; color: #5a4e44; background:#f4efe9; padding:2px 5px; border-radius:4px; }
        .txt-muted  { color: #888; font-size: 10px; }
        .txt-center { text-align: center; }

        .badge-status {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 700;
            display: inline-block;
            text-align: center;
            white-space: nowrap;
        }
        .status-berhasil   { background:#ebfbee; color:#2b8a3e; }
        .status-menunggu   { background:#fff9db; color:#f08c00; }
        .status-gagal      { background:#ffe3e3; color:#c92a2a; }
        .status-dibatalkan { background:#f3f4f6; color:#6b7280; }

        .method-tag { background:#f0e8df; color:#5c3d2e; padding:2px 6px; border-radius:4px; font-size:10px; font-weight:700; }

        .tfoot-total td { font-weight: 700; font-size: 11px; border-top: 1.5px solid #ccc; padding-top: 10px; }

        @media print {
            body { padding: 0; }
            .print-container { max-width: 100%; }
            .box-summary, .status-berhasil, .status-menunggu, .status-gagal, .method-tag, .txt-mono {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            @page { size: A4 portrait; margin: 12mm 15mm; }
        }
    </style>
</head>
<body>
<div class="print-container">

    <div class="header-cetak">
        <h1>PUSTAKARA &mdash; Laporan Pembelian Buku</h1>
        <div class="info-periode">
            Periode: <?php echo ($tgl_awal && $tgl_akhir) ? tgl_indo($tgl_awal) . ' s/d ' . tgl_indo($tgl_akhir) : 'Semua Data'; ?>
            <?php if (!empty($filter_status)) echo ' &bull; Status: ' . htmlspecialchars(labelStatus($filter_status)); ?>
        </div>
        <div class="info-dicetak">Dicetak pada: <?php echo date('d/m/Y H:i'); ?> WIB</div>
        <div class="garis-pembatas"></div>
    </div>

    <div class="box-summary">
        <div class="item-summary">
            <div class="label">Total Transaksi</div>
            <div class="value"><?php echo $total_rows; ?> data</div>
        </div>
        <div class="item-summary">
            <div class="label">Berhasil</div>
            <div class="value" style="color:#2b8a3e;"><?php echo $stat_berhasil; ?> transaksi</div>
        </div>
        <div class="item-summary">
            <div class="label">Menunggu / Gagal</div>
            <div class="value" style="color:#b45309;"><?php echo $stat_menunggu; ?> / <?php echo $stat_gagal; ?></div>
        </div>
        <div class="item-summary">
            <div class="label">Total Pendapatan</div>
            <div class="value" style="color:#1e40af;">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="txt-center" style="width:4%;">No</th>
                <th style="width:20%;">ID Transaksi</th>
                <th style="width:13%;">Pembeli</th>
                <th style="width:24%;">Judul Buku</th>
                <th style="width:13%;">Tanggal</th>
                <th style="width:9%;">Metode</th>
                <th style="width:10%;">Total</th>
                <th class="txt-center" style="width:7%;">Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($data_cetak)): ?>
            <tr>
                <td colspan="8" style="text-align:center;padding:30px;color:#999;">
                    Tidak ada data transaksi untuk kriteria yang dipilih.
                </td>
            </tr>
        <?php else: $no = 1; foreach ($data_cetak as $row):
            $s_lower  = strtolower($row['status']);
            $s_label  = labelStatus($row['status']);
            $badge    = 'status-menunggu';
            if (in_array($s_lower, ['berhasil','success']))      $badge = 'status-berhasil';
            elseif (in_array($s_lower, ['gagal','expire']))      $badge = 'status-gagal';
            elseif (in_array($s_lower, ['cancel','dibatalkan'])) $badge = 'status-dibatalkan';
            $tgl_fmt   = isset($row['tanggal']) ? date('d/m/Y', strtotime($row['tanggal'])) : '-';
            $jam_fmt   = isset($row['tanggal']) ? date('H:i', strtotime($row['tanggal'])) : '';
            $total_fmt = 'Rp ' . number_format((int)($row['total_harga'] ?? 0), 0, ',', '.');
        ?>
            <tr>
                <td class="txt-center txt-muted"><?php echo $no++; ?></td>
                <td><span class="txt-mono"><?php echo htmlspecialchars($row['id_transaksi'] ?? '-'); ?></span></td>
                <td class="txt-bold"><?php echo htmlspecialchars($row['username'] ?? '-'); ?></td>
                <td>
                    <div class="txt-bold"><?php echo htmlspecialchars($row['judul'] ?? 'Buku Terhapus'); ?></div>
                    <?php if (!empty($row['penulis'])): ?>
                        <div class="txt-muted"><?php echo htmlspecialchars($row['penulis']); ?></div>
                    <?php endif; ?>
                </td>
                <td>
                    <div><?php echo $tgl_fmt; ?></div>
                    <div class="txt-muted"><?php echo $jam_fmt; ?> WIB</div>
                </td>
                <td><span class="method-tag"><?php echo htmlspecialchars($row['metode_pembayaran'] ?? '-'); ?></span></td>
                <td class="txt-bold"><?php echo $total_fmt; ?></td>
                <td class="txt-center">
                    <span class="badge-status <?php echo $badge; ?>"><?php echo $s_label; ?></span>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
        <?php if (!empty($data_cetak)): ?>
        <tfoot>
            <tr class="tfoot-total">
                <td colspan="6" style="text-align:right;color:#555;">Total Pendapatan (Berhasil):</td>
                <td colspan="2" style="color:#1e40af;">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

</div>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => window.print(), 400);
    });
</script>
</body>
</html>