<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

// Membangun Query SQL Filter Data Cetakan
$where = "WHERE p.status = 'Selesai'";

if ($filter_status === 'denda') {
    $where .= " AND p.denda_akhir > 0";
} elseif ($filter_status === 'nodenda') {
    $where .= " AND p.denda_akhir = 0";
}
if ($tgl_awal && $tgl_akhir) {
    $where .= " AND DATE(p.tanggal_dikembalikan) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$query = mysqli_query($conn, "SELECT p.*, u.username, b.judul, b.penulis 
                              FROM peminjaman p 
                              JOIN user u ON p.id_user = u.id 
                              JOIN books b ON p.id_buku = b.id_buku 
                              $where
                              ORDER BY p.tanggal_dikembalikan DESC");

$total_rows = mysqli_num_rows($query);
$stat_nodenda = 0;
$stat_denda = 0;
$total_denda = 0;

$data_cetak = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data_cetak[] = $row;
    if ((int)$row['denda_akhir'] > 0) {
        $stat_denda++;
        $total_denda += (int)$row['denda_akhir'];
    } else {
        $stat_nodenda++;
    }
}

// Fungsi helper konversi format tanggal ke nama bulan Bahasa Indonesia
function tgl_indo($tanggal) {
    if (empty($tanggal)) return '-';
    $bulan = array (
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'
    );
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pengembalian Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #fff; 
            color: #2D2D2D; 
            padding: 20px; 
            margin: 0; 
        }
        
        .print-container {
            max-width: 820px;
            margin: 0 auto;
        }
        
        /* Area Header Utama */
        .header-cetak {
            text-align: center;
            margin-bottom: 20px;
        }
        .header-cetak h1 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #000;
            letter-spacing: 0.3px;
        }
        .header-cetak .info-periode {
            font-size: 11.5px;
            color: #444;
            margin: 5px 0;
        }
        .header-cetak .info-dicetak {
            font-size: 10.5px;
            color: #666;
        }
        
        .garis-pembatas {
            border-top: 1.5px solid #000000;
            margin-top: 12px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Kotak Ringkasan Atas Tanpa Garis Pembatas Vertikal */
        .box-summary {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1fr;
            border: 1px solid #f3eac2;
            border-radius: 8px;
            background-color: #fffef7;
            margin-bottom: 25px;
        }
        .item-summary {
            padding: 10px 14px;
            border-right: none;
        }
        .item-summary .label {
            font-size: 10.5px;
            color: #7c7661;
            font-weight: 600;
            margin-bottom: 3px;
        }
        .item-summary .value {
            font-size: 13.5px;
            font-weight: 700;
            color: #332d19;
        }

        /* Desain Tabel Utama */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        
        th {
            text-align: left;
            padding: 8px 10px;
            color: #8c8c8c;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            border-bottom: 1px solid #cccccc;
            letter-spacing: 0.3px;
        }
        
        td {
            padding: 10px 10px;
            border-bottom: 1px solid #e8e8e8;
            vertical-align: top;
            line-height: 1.4;
        }
        
        .col-no { width: 4%; text-align: center; color: #8c8c8c; }
        .col-pem { width: 18%; }
        .col-buk { width: 32%; }
        .col-tgl { width: 14%; }
        .col-kem { width: 14%; }
        .col-den { width: 11%; }
        .col-sta { width: 7%; text-align: center; }

        .txt-bold { font-weight: 700; color: #111111; }
        .text-author { font-size: 10px; color: #777777; margin-top: 1px; }

        /* Label Status Badge */
        .badge-status {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
            display: inline-block;
            text-align: center;
        }
        .status-selesai {
            background-color: #ebfbee;
            color: #2b8a3e;
        }
        .status-denda {
            background-color: #ffe3e3;
            color: #c92a2a;
        }
        .txt-denda-aktif {
            color: #c92a2a;
            font-weight: 700;
        }

        @media print {
            body { padding: 0; margin: 0; }
            .print-container { max-width: 100%; }
            .box-summary {
                background-color: #fffef7 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .status-selesai {
                background-color: #ebfbee !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .status-denda {
                background-color: #ffe3e3 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <div class="print-container">
        <div class="header-cetak">
            <h1>PUSTAKARA - Laporan Pengembalian Buku</h1>
            <div class="info-periode">Periode: <?php echo ($tgl_awal && $tgl_akhir) ? tgl_indo($tgl_awal)." s/d ".tgl_indo($tgl_akhir) : 'Semua Data'; ?></div>
            <div class="info-dicetak">Dicetak pada: <?php echo date('d/m/Y H:i'); ?></div>
            <div class="garis-pembatas"></div>
        </div>

        <div class="section-title">
            <span>📋</span> Daftar Riwayat Pengembalian
        </div>

        <div class="box-summary">
            <div class="item-summary">
                <div class="label">Periode</div>
                <div class="value" style="color: #b45309;"><?php echo ($tgl_awal && $tgl_akhir) ? 'Data Terfilter' : 'Semua Data'; ?></div>
            </div>
            <div class="item-summary">
                <div class="label">Total Pengembalian</div>
                <div class="value"><?php echo $total_rows; ?> buku</div>
            </div>
            <div class="item-summary">
                <div class="label">Kena Denda</div>
                <div class="value"><?php echo $stat_denda; ?> buku</div>
            </div>
            <div class="item-summary">
                <div class="label">Total Denda Terkumpul</div>
                <div class="value">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="text-align: center;">No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Dikembalikan</th>
                    <th>Denda Dibayar</th>
                    <th style="text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if (empty($data_cetak)): 
                ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px; color: #777;">Tidak ada data riwayat pengembalian.</td>
                    </tr>
                <?php 
                else: 
                    foreach($data_cetak as $row):
                        $is_denda = (int)$row['denda_akhir'] > 0;
                ?>
                    <tr>
                        <td class="col-no"><?php echo $no++; ?></td>
                        <td class="col-pem txt-bold"><?php echo htmlspecialchars($row['username']); ?></td>
                        <td class="col-buk">
                            <div class="txt-bold"><?php echo htmlspecialchars($row['judul']); ?></div>
                            <div class="text-author"><?php echo htmlspecialchars($row['penulis'] ?? '-'); ?></div>
                        </td>
                        <td class="col-tgl"><?php echo tgl_indo($row['tanggal_pinjam']); ?></td>
                        <td class="col-kem"><?php echo tgl_indo($row['tanggal_dikembalikan']); ?></td>
                        <td class="col-den">
                            <?php if($is_denda): ?>
                                <span class="txt-denda-aktif">Rp <?php echo number_format($row['denda_akhir'], 0, ',', '.'); ?></span>
                            <?php else: ?>
                                <span style="color: #777;">Rp 0</span>
                            <?php endif; ?>
                        </td>
                        <td class="col-sta">
                            <?php if($is_denda): ?>
                                <span class="badge-status status-denda">Denda</span>
                            <?php else: ?>
                                <span class="badge-status status-selesai">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php 
                    endforeach;
                endif; 
                ?>
            </tbody>
        </table>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>