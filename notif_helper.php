<?php
// notif_helper.php
// Pastikan config.php sudah di-include sebelum file ini
// Tabel yang dipakai: notifications
// Kolom: id, user_id, role, type, title, message, peminjaman_id, is_read, created_at

/**
 * Kirim notifikasi ke semua admin (role = 'admin')
 */
function kirimNotifAdmin($koneksi, $judul, $pesan, $peminjaman_id = null, $admin_id = null, $type = 'request') {
    $judul      = mysqli_real_escape_string($koneksi, $judul);
    $pesan      = mysqli_real_escape_string($koneksi, $pesan);
    $type       = mysqli_real_escape_string($koneksi, $type);
    $pinjam_val = $peminjaman_id ? (int)$peminjaman_id : "NULL";

    if ($admin_id) {
        $admin_id = (int)$admin_id;
        mysqli_query($koneksi, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id)
                                VALUES ($admin_id, 'admin', '$type', '$judul', '$pesan', $pinjam_val)");
    } else {
        $admins = mysqli_query($koneksi, "SELECT id FROM user WHERE user_type='admin'");
        while ($admin = mysqli_fetch_assoc($admins)) {
            $aid = (int)$admin['id'];
            mysqli_query($koneksi, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id)
                                    VALUES ($aid, 'admin', '$type', '$judul', '$pesan', $pinjam_val)");
        }
    }
}
/**
 * Kirim notifikasi ke user tertentu (role = 'user')
 */
function kirimNotifUser($koneksi, $id_user, $type, $judul, $pesan, $peminjaman_id = null) {
    $id_user      = (int)$id_user;
    $type         = mysqli_real_escape_string($koneksi, $type); // acc, reject, pickup
    $judul        = mysqli_real_escape_string($koneksi, $judul);
    $pesan        = mysqli_real_escape_string($koneksi, $pesan);
    $pinjam_val   = $peminjaman_id ? (int)$peminjaman_id : "NULL";

    mysqli_query($koneksi, "INSERT INTO notifications (user_id, role, type, title, message, peminjaman_id)
                            VALUES ($id_user, 'user', '$type', '$judul', '$pesan', $pinjam_val)");
}

/**
 * Hitung notif yang belum dibaca
 */
function hitungNotifBelumDibaca($koneksi, $role, $id_user = null) {
    if ($role === 'admin') {
        $id_user = (int)$id_user;
        $res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM notifications
                                       WHERE role='admin' AND user_id=$id_user AND is_read=0");
    } else {
        $id_user = (int)$id_user;
        $res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM notifications
                                       WHERE role='user' AND user_id=$id_user AND is_read=0");
    }
    $row = mysqli_fetch_assoc($res);
    return (int)$row['total'];
}

/**
 * Ambil daftar notifikasi
 */
function ambilNotifikasi($koneksi, $role, $id_user = null, $limit = 15) {
    $id_user = (int)$id_user;
    $limit   = (int)$limit;
    $role    = mysqli_real_escape_string($koneksi, $role);

    $res = mysqli_query($koneksi, "SELECT * FROM notifications
                                   WHERE role='$role' AND user_id=$id_user
                                   ORDER BY created_at DESC
                                   LIMIT $limit");
    return $res;
}

/**
 * Tandai semua notif sebagai sudah dibaca
 */
function tandaiSudahDibaca($koneksi, $role, $id_user = null) {
    $id_user = (int)$id_user;
    $role    = mysqli_real_escape_string($koneksi, $role);
    mysqli_query($koneksi, "UPDATE notifications SET is_read=1
                            WHERE role='$role' AND user_id=$id_user");
}

/**
 * Format waktu relatif (misal: "2 menit lalu")
 */
function waktuRelatif($datetime) {
    $sekarang = time();
    $waktu    = strtotime($datetime);
    $selisih  = $sekarang - $waktu;

    if ($selisih < 60)      return "Baru saja";
    if ($selisih < 3600)    return floor($selisih / 60) . " menit lalu";
    if ($selisih < 86400)   return floor($selisih / 3600) . " jam lalu";
    if ($selisih < 2592000) return floor($selisih / 86400) . " hari lalu";
    return date('d M Y', $waktu);
}
?>