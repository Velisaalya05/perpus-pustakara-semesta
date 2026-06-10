<?php
// notif_api.php
session_start();
include 'config.php';
include 'notif_helper.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

// Helper: ambil id user dari session
function getUserId($koneksi, $username) {
    $username = mysqli_real_escape_string($koneksi, $username);
    $res = mysqli_query($koneksi, "SELECT id FROM user WHERE username='$username' LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    return $row ? (int)$row['id'] : null;
}

// ── ADMIN: ambil notif ──────────────────────────────────────────
if ($action === 'get_admin' && isset($_SESSION['admin'])) {
    $id_user = getUserId($koneksi, $_SESSION['admin']);
    if (!$id_user) { echo json_encode(['status' => 'error']); exit; }

    $res  = ambilNotifikasi($koneksi, 'admin', $id_user, 15);
    $list = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $list[] = [
            'id'      => $row['id'],
            'judul'   => $row['title'],
            'pesan'   => $row['message'],
            'type'    => $row['type'],
            'is_read' => (bool)$row['is_read'],
            'waktu'   => waktuRelatif($row['created_at']),
            'peminjaman_id' => $row['peminjaman_id'],
        ];
    }
    echo json_encode(['status' => 'ok', 'data' => $list]);
    exit;
}

// ── ADMIN: hitung unread ────────────────────────────────────────
if ($action === 'count_admin' && isset($_SESSION['admin'])) {
    $id_user = getUserId($koneksi, $_SESSION['admin']);
    $total   = $id_user ? hitungNotifBelumDibaca($koneksi, 'admin', $id_user) : 0;
    echo json_encode(['count' => $total]);
    exit;
}

// ── ADMIN: tandai semua dibaca ──────────────────────────────────
if ($action === 'read_admin' && isset($_SESSION['admin'])) {
    $id_user = getUserId($koneksi, $_SESSION['admin']);
    if ($id_user) tandaiSudahDibaca($koneksi, 'admin', $id_user);
    echo json_encode(['status' => 'ok']);
    exit;
}

// ── USER: ambil notif ───────────────────────────────────────────
if ($action === 'get_user' && isset($_SESSION['user'])) {
    $id_user = getUserId($koneksi, $_SESSION['user']);
    if (!$id_user) { echo json_encode(['status' => 'error']); exit; }

    $res  = ambilNotifikasi($koneksi, 'user', $id_user, 15);
    $list = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $list[] = [
            'id'      => $row['id'],
            'judul'   => $row['title'],
            'pesan'   => $row['message'],
            'type'    => $row['type'],
            'is_read' => (bool)$row['is_read'],
            'waktu'   => waktuRelatif($row['created_at']),
            'peminjaman_id' => $row['peminjaman_id'],
        ];
    }
    echo json_encode(['status' => 'ok', 'data' => $list]);
    exit;
}

// ── USER: hitung unread ─────────────────────────────────────────
if ($action === 'count_user' && isset($_SESSION['user'])) {
    $id_user = getUserId($koneksi, $_SESSION['user']);
    $total   = $id_user ? hitungNotifBelumDibaca($koneksi, 'user', $id_user) : 0;
    echo json_encode(['count' => $total]);
    exit;
}

// ── USER: tandai semua dibaca ───────────────────────────────────
if ($action === 'read_user' && isset($_SESSION['user'])) {
    $id_user = getUserId($koneksi, $_SESSION['user']);
    if ($id_user) tandaiSudahDibaca($koneksi, 'user', $id_user);
    echo json_encode(['status' => 'ok']);
    exit;
}

echo json_encode(['status' => 'unauthorized']);
?>