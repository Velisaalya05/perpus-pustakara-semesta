<?php
session_start();
include 'config.php';
include 'notif_helper.php';

if (!isset($_SESSION['admin'])) {
    header('Location: index.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pinjam = (int)$_POST['id_pinjam'];
    $aksi      = $_POST['aksi'];
    $catatan   = mysqli_real_escape_string($conn, $_POST['catatan'] ?? '');

    if (!in_array($aksi, ['disetujui', 'ditolak', 'dikembalikan'])) {
        header('Location: admin_peminjaman.php?msg=invalid'); exit;
    }

    $res = mysqli_query($conn, "
        SELECT p.id_pinjam, p.id_user, p.id_buku,
               u.username, u.id as uid,
               b.judul, b.stok
        FROM peminjaman p
        JOIN user u ON p.id_user = u.id
        JOIN books b ON p.id_buku = b.id_buku
        WHERE p.id_pinjam = $id_pinjam LIMIT 1
    ");

    if (mysqli_num_rows($res) === 0) {
        header('Location: admin_peminjaman.php?msg=not_found'); exit;
    }

    $data = mysqli_fetch_assoc($res);

    mysqli_query($conn, "UPDATE peminjaman SET status='$aksi', catatan_admin='$catatan' WHERE id_pinjam=$id_pinjam");

    if ($aksi === 'disetujui') {
        mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id_buku={$data['id_buku']} AND stok > 0");
        // kirimNotifUser($koneksi, $id_user, $type, $judul, $pesan, $peminjaman_id)
        kirimNotifUser(
            $conn,
            $data['uid'],
            'acc',
            '✅ Peminjaman Disetujui!',
            "Peminjaman buku <strong>{$data['judul']}</strong> telah disetujui. Silakan ambil bukumu di perpustakaan." . ($catatan ? " Catatan: $catatan" : ""),
            $id_pinjam
        );

    } elseif ($aksi === 'ditolak') {
        $alasan = $catatan ?: 'Tidak ada keterangan dari admin.';
        kirimNotifUser(
            $conn,
            $data['uid'],
            'reject',
            '❌ Peminjaman Ditolak',
            "Peminjaman buku <strong>{$data['judul']}</strong> ditolak. Alasan: $alasan",
            $id_pinjam
        );

    } elseif ($aksi === 'dikembalikan') {
        mysqli_query($conn, "UPDATE books SET stok = stok + 1 WHERE id_buku={$data['id_buku']}");
        kirimNotifUser(
            $conn,
            $data['uid'],
            'pickup',
            '📦 Buku Berhasil Dikembalikan',
            "Terima kasih! Buku <strong>{$data['judul']}</strong> telah tercatat dikembalikan.",
            $id_pinjam
        );
    }

    header('Location: admin_peminjaman.php?msg=sukses'); exit;
}

header('Location: admin_peminjaman.php'); exit;
?>